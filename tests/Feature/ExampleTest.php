<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Subscriber;
use App\Services\WeeklyTechBlogAgent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_successful_response(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/projects')->assertStatus(200);
        $this->get('/gallery')->assertStatus(200);
        $this->get('/connect')->assertStatus(200);
        $this->get('/news')->assertRedirect(route('about') . '#blog');
        $this->get('/edu&certs')->assertRedirect(route('about') . '#education');
        $this->get('/skills')->assertRedirect(route('about') . '#skills');
        $this->get('/journey')->assertRedirect(route('about') . '#experience');
        $this->get('/sitemap.xml')->assertStatus(200);
    }

    public function test_fix_storage_route_is_not_publicly_accessible(): void
    {
        $this->get('/fix-storage')->assertStatus(404);
    }

    public function test_draft_or_inactive_blog_post_is_not_publicly_accessible(): void
    {
        BlogPost::create([
            'title' => 'Hidden Draft',
            'slug' => 'hidden-draft',
            'is_active' => false,
            'published_at' => null,
        ]);

        $this->get('/news/hidden-draft')->assertStatus(404);
    }

    public function test_unsubscribe_requires_valid_signature(): void
    {
        $subscriber = Subscriber::create([
            'email' => 'reader@example.com',
            'is_active' => true,
        ]);

        $this->get('/unsubscribe/reader@example.com')->assertStatus(403);
        $this->assertTrue((bool) $subscriber->fresh()->is_active);

        $signedUrl = URL::signedRoute('unsubscribe', ['email' => 'reader@example.com']);
        $this->get($signedUrl)->assertStatus(200);
        $this->assertFalse((bool) $subscriber->fresh()->is_active);
    }

    public function test_weekly_tech_blog_agent_publishes_post_with_image_and_respects_weekly_guard(): void
    {
        Storage::fake('public');
        config()->set('filesystems.default', 'public');
        config()->set('services.ai_blog.provider', 'gemini');
        config()->set('services.ai_blog.gemini_api_key', 'test-key');

        $fakeRss = '<?xml version="1.0"?><rss><channel><item><title>AWS Lambda Adds Faster Cold Starts</title><link>https://aws.amazon.com/about-aws/whats-new/example</link></item></channel></rss>';
        $fakeGeminiJson = json_encode([
            'title' => 'Cloud & Code Weekly: Faster Serverless Cold Starts',
            'excerpt' => 'A look at this week in AWS serverless updates and software engineering.',
            'content' => '<h2>Cloud Highlights</h2><p>AWS Lambda improved cold start latency.</p>',
            'image_query' => 'cloud server',
        ]);

        Http::fake([
            'aws.amazon.com/*' => Http::response($fakeRss, 200),
            'hacker-news.firebaseio.com/v0/topstories.json' => Http::response([101], 200),
            'hacker-news.firebaseio.com/v0/item/101.json' => Http::response(['title' => 'Laravel 12 Released', 'url' => 'https://laravel.com'], 200),
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $fakeGeminiJson]]]]],
            ], 200),
            'images.unsplash.com/*' => Http::response(str_repeat('a', 1500), 200),
        ]);

        $agent = app(WeeklyTechBlogAgent::class);
        $post = $agent->generateAndPublish();

        $this->assertNotNull($post);
        $this->assertSame('Weekly Tech Digest', $post->category);
        $this->assertTrue($post->is_active);
        $this->assertStringContainsString('/storage/blog_posts/weekly-', $post->image_path);

        // Second run within the same week without --force should skip
        $secondPost = $agent->generateAndPublish();
        $this->assertNull($secondPost);
    }
}
