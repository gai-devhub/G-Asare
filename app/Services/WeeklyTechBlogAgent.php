<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BlogPost;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WeeklyTechBlogAgent
{
    private const CATEGORY = 'Weekly Tech Digest';

    /**
     * Curated fallback tech/cloud cover images when Unsplash API key is not configured.
     *
     * @var array<int, string>
     */
    private const FALLBACK_COVER_URLS = [
        'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=1200&q=80',
    ];

    public function generateAndPublish(bool $force = false): ?BlogPost
    {
        if (!$force && $this->alreadyPublishedThisWeek()) {
            Log::info('WeeklyTechBlogAgent: Digest already published within the last 6 days. Skipping.');
            return null;
        }

        $stories = $this->fetchWeeklyTechStories();
        if (empty($stories)) {
            Log::warning('WeeklyTechBlogAgent: No tech stories could be fetched.');
            return null;
        }

        $article = $this->synthesizeArticle($stories);
        $imageUrl = $this->fetchAndStoreCoverImage($article['image_query'] ?? 'cloud computing software engineering');

        $slug = $this->uniqueSlug($article['title']);

        $post = BlogPost::create([
            'title' => $article['title'],
            'slug' => $slug,
            'category' => self::CATEGORY,
            'excerpt' => $article['excerpt'],
            'content' => $article['content'],
            'image_path' => $imageUrl,
            'author_name' => 'AI Tech Digest',
            'signature' => "Curated automatically by Gilbert's Weekly AI Tech Agent",
            'published_at' => now(),
            'sort_order' => 0,
            'is_active' => true,
        ]);

        try {
            ActivityLog::record('AI Agent', 'Published weekly tech digest', $post->title, 'news/' . $post->slug);
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: Failed to record ActivityLog: ' . $e->getMessage());
        }

        return $post;
    }

    private function alreadyPublishedThisWeek(): bool
    {
        return BlogPost::where('category', self::CATEGORY)
            ->where('published_at', '>=', now()->subDays(6))
            ->exists();
    }

    /**
     * Fetch top software engineering and cloud computing stories from public feeds.
     *
     * @return array<int, array{source: string, title: string, url: string}>
     */
    private function fetchWeeklyTechStories(): array
    {
        $stories = [];

        // 1. AWS What's New RSS
        try {
            $awsResponse = Http::timeout(6)->get('https://aws.amazon.com/about-aws/whats-new/recent/feed/');
            if ($awsResponse->successful()) {
                $xml = @simplexml_load_string($awsResponse->body());
                if ($xml && isset($xml->channel->item)) {
                    $count = 0;
                    foreach ($xml->channel->item as $item) {
                        if ($count >= 5) {
                            break;
                        }
                        $title = trim((string) $item->title);
                        $link = trim((string) $item->link);
                        if ($title !== '') {
                            $stories[] = [
                                'source' => 'AWS Cloud',
                                'title' => $title,
                                'url' => $link,
                            ];
                            $count++;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: AWS RSS fetch failed: ' . $e->getMessage());
        }

        // 2. Hacker News Top Stories
        try {
            $idsResponse = Http::timeout(6)->get('https://hacker-news.firebaseio.com/v0/topstories.json');
            if ($idsResponse->successful()) {
                $ids = array_slice((array) $idsResponse->json(), 0, 10);
                foreach ($ids as $id) {
                    $itemResp = Http::timeout(4)->get("https://hacker-news.firebaseio.com/v0/item/{$id}.json");
                    if ($itemResp->successful()) {
                        $item = $itemResp->json();
                        $title = trim((string) ($item['title'] ?? ''));
                        $url = trim((string) ($item['url'] ?? "https://news.ycombinator.com/item?id={$id}"));
                        if ($title !== '') {
                            $stories[] = [
                                'source' => 'Hacker News',
                                'title' => $title,
                                'url' => $url,
                            ];
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: Hacker News fetch failed: ' . $e->getMessage());
        }

        return $stories;
    }

    /**
     * Synthesize a structured blog post using Gemini or OpenAI, with a clean fallback.
     *
     * @param  array<int, array{source: string, title: string, url: string}>  $stories
     * @return array{title: string, excerpt: string, content: string, image_query: string}
     */
    private function synthesizeArticle(array $stories): array
    {
        $provider = config('services.ai_blog.provider', 'gemini');
        $storyList = collect($stories)
            ->map(fn ($s, $i) => ($i + 1) . ". [{$s['source']}] {$s['title']} ({$s['url']})")
            ->implode("\n");

        $prompt = "You are a senior Software Engineer and AWS Cloud Practitioner writing a weekly tech news digest for your portfolio blog.\n"
            . "Summarize the most important themes and takeaways from this week's tech & cloud stories below.\n\n"
            . "Stories:\n{$storyList}\n\n"
            . "Return ONLY valid JSON with these exact keys:\n"
            . "- title: compelling headline (max 90 chars)\n"
            . "- excerpt: 1-2 sentence summary (max 200 chars)\n"
            . "- content: clean semantic HTML using <h2>, <p>, <ul>, <li>, <strong>, <a> (target=\"_blank\" rel=\"noopener\"), and <blockquote>. Do NOT include <html> or <body> tags.\n"
            . "- image_query: 2-4 word search query for a cover photo (e.g. 'cloud server architecture').";

        $aiResult = null;
        if ($provider === 'openai' && config('services.ai_blog.openai_api_key')) {
            $aiResult = $this->callOpenAI($prompt);
        } elseif (config('services.ai_blog.gemini_api_key')) {
            $aiResult = $this->callGemini($prompt);
        } elseif (config('services.ai_blog.openai_api_key')) {
            $aiResult = $this->callOpenAI($prompt);
        }

        if ($aiResult && !empty($aiResult['title']) && !empty($aiResult['content'])) {
            return [
                'title' => Str::limit(strip_tags($aiResult['title']), 120, ''),
                'excerpt' => Str::limit(strip_tags($aiResult['excerpt'] ?? ''), 250, ''),
                'content' => $aiResult['content'],
                'image_query' => $aiResult['image_query'] ?? 'cloud computing technology',
            ];
        }

        return $this->buildFallbackDigest($stories);
    }

    private function callGemini(string $prompt): ?array
    {
        try {
            $apiKey = config('services.ai_blog.gemini_api_key');
            $model = config('services.ai_blog.gemini_model', 'gemini-2.5-flash');
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

            $response = Http::timeout(25)->post($endpoint, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.6,
                ],
            ]);

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');
                $decoded = json_decode((string) $text, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } else {
                Log::warning('WeeklyTechBlogAgent: Gemini API error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: Gemini exception: ' . $e->getMessage());
        }

        return null;
    }

    private function callOpenAI(string $prompt): ?array
    {
        try {
            $apiKey = config('services.ai_blog.openai_api_key');
            $model = config('services.ai_blog.openai_model', 'gpt-4o-mini');

            $response = Http::withToken($apiKey)
                ->timeout(25)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => 'You output only valid JSON.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.6,
                ]);

            if ($response->successful()) {
                $text = $response->json('choices.0.message.content');
                $decoded = json_decode((string) $text, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            } else {
                Log::warning('WeeklyTechBlogAgent: OpenAI API error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: OpenAI exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Fallback digest builder when no AI key is set or the API is temporarily unavailable.
     *
     * @param  array<int, array{source: string, title: string, url: string}>  $stories
     * @return array{title: string, excerpt: string, content: string, image_query: string}
     */
    private function buildFallbackDigest(array $stories): array
    {
        $weekLabel = now()->startOfWeek()->format('M j') . ' – ' . now()->endOfWeek()->format('M j, Y');
        $awsStories = array_values(array_filter($stories, fn ($s) => $s['source'] === 'AWS Cloud'));
        $hnStories = array_values(array_filter($stories, fn ($s) => $s['source'] === 'Hacker News'));

        $html = '<p>Here is your weekly roundup of notable updates across cloud infrastructure, backend engineering, and the broader software ecosystem for <strong>' . e($weekLabel) . '</strong>.</p>';

        if (!empty($awsStories)) {
            $html .= '<h2>Cloud &amp; AWS Highlights</h2><ul>';
            foreach ($awsStories as $s) {
                $html .= '<li><a href="' . e($s['url']) . '" target="_blank" rel="noopener">' . e($s['title']) . '</a></li>';
            }
            $html .= '</ul>';
        }

        if (!empty($hnStories)) {
            $html .= '<h2>Software Engineering &amp; Industry Trends</h2><ul>';
            foreach ($hnStories as $s) {
                $html .= '<li><a href="' . e($s['url']) . '" target="_blank" rel="noopener">' . e($s['title']) . '</a></li>';
            }
            $html .= '</ul>';
        }

        $html .= '<blockquote>Staying sharp as a Software Engineer and AWS Cloud Practitioner means tracking both infrastructure evolution and developer tooling every week.</blockquote>';

        return [
            'title' => 'Weekly Tech & Cloud Digest: ' . $weekLabel,
            'excerpt' => 'Key AWS cloud announcements and top software engineering stories from ' . $weekLabel . '.',
            'content' => $html,
            'image_query' => 'cloud computing server',
        ];
    }

    private function fetchAndStoreCoverImage(string $query): string
    {
        $remoteUrl = null;
        $unsplashKey = config('services.ai_blog.unsplash_access_key');

        if ($unsplashKey) {
            try {
                $resp = Http::timeout(6)
                    ->withHeaders(['Authorization' => 'Client-ID ' . $unsplashKey])
                    ->get('https://api.unsplash.com/search/photos', [
                        'query' => $query,
                        'orientation' => 'landscape',
                        'per_page' => 5,
                    ]);

                if ($resp->successful()) {
                    $results = $resp->json('results', []);
                    if (!empty($results)) {
                        $pick = $results[array_rand($results)];
                        $remoteUrl = $pick['urls']['regular'] ?? null;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('WeeklyTechBlogAgent: Unsplash search failed: ' . $e->getMessage());
            }
        }

        if (!$remoteUrl) {
            $remoteUrl = self::FALLBACK_COVER_URLS[array_rand(self::FALLBACK_COVER_URLS)];
        }

        try {
            $imageResp = Http::timeout(10)->get($remoteUrl);
            if ($imageResp->successful() && strlen($imageResp->body()) > 1000) {
                $disk = MediaStorage::diskName();
                $path = 'blog_posts/weekly-' . now()->format('Y-W') . '-' . Str::random(6) . '.jpg';
                Storage::disk($disk)->put($path, $imageResp->body(), 'public');
                return Storage::disk($disk)->url($path);
            }
        } catch (\Throwable $e) {
            Log::warning('WeeklyTechBlogAgent: Cover image download failed: ' . $e->getMessage());
        }

        return asset('images/gilly.jpeg');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'weekly-tech-digest';
        $slug = $base;
        $counter = 2;

        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
