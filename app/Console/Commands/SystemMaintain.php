<?php

namespace App\Console\Commands;

use App\Models\LoginCode;
use Illuminate\Console\Command;

class SystemMaintain extends Command
{
    protected $signature = 'system:maintain
                            {--warm : Re-cache config, routes, and views after clearing}
                            {--notify : Also send the annual system review & project code reminder email}';

    protected $description = 'Clear loaded routes, caches, config, compiled views, events, and expired tokens for annual system maintenance.';

    public function handle(): int
    {
        $this->info('Starting G-ASARE backend maintenance...');

        $this->call('optimize:clear');
        $this->call('auth:clear-resets');

        $expiredCodes = LoginCode::where('expires_at', '<', now())->delete();
        $this->line("  • Purged {$expiredCodes} expired login access code(s).");

        if ($this->option('warm')) {
            $this->info('Re-caching config, routes, and views...');
            $this->call('config:cache');
            $this->call('route:cache');
            $this->call('view:cache');
        }

        if ($this->option('notify')) {
            $this->call('system:annual-review-reminder', ['--force' => true]);
        }

        $this->info('System maintenance complete.');

        return self::SUCCESS;
    }
}
