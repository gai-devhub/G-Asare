<?php

namespace App\Console\Commands;

use App\Services\WeeklyTechBlogAgent;
use Illuminate\Console\Command;

class GenerateWeeklyTechBlog extends Command
{
    protected $signature = 'blog:generate-weekly-digest {--force : Generate even if a digest was already published this week}';

    protected $description = 'Fetch the week\'s tech & cloud news, synthesize a blog post with a cover image, and publish it.';

    public function handle(WeeklyTechBlogAgent $agent): int
    {
        $this->info('Running Weekly Tech Blog Agent...');

        $post = $agent->generateAndPublish((bool) $this->option('force'));

        if (!$post) {
            $this->warn('No post was published (either already published this week or feeds were unavailable).');
            return self::SUCCESS;
        }

        $this->info("Published: {$post->title} (slug: {$post->slug})");
        return self::SUCCESS;
    }
}
