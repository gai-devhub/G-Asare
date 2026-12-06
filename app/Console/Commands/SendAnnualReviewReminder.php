<?php

namespace App\Console\Commands;

use App\Mail\AnnualSystemReviewMail;
use App\Models\Project;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendAnnualReviewReminder extends Command
{
    protected $signature = 'system:annual-review-reminder
                            {--force : Send even outside the Dec 15–30 review window}
                            {--email= : Override recipient email address}';

    protected $description = 'Send the annual system maintenance and per-project code update reminder (Dec 15–30, 3x/year).';

    public function handle(): int
    {
        $now = now();
        $inWindow = $now->month === 12 && $now->day >= 15 && $now->day <= 30;

        if (! $inWindow && ! $this->option('force')) {
            $this->info('Outside the Dec 15–30 annual review window. Use --force to send now.');

            return self::SUCCESS;
        }

        $reminderNumber = match (true) {
            $now->day >= 26 => 3,
            $now->day >= 20 => 2,
            default => 1,
        };

        $recipients = $this->resolveRecipients();

        if ($recipients->isEmpty()) {
            $this->warn('No recipient email address configured.');

            return self::FAILURE;
        }

        $projects = Project::ordered()->get();

        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new AnnualSystemReviewMail($projects, $reminderNumber, $now->year));
                $this->info("Sent annual review reminder ({$reminderNumber}/3) to {$email} covering {$projects->count()} project(s).");
            } catch (Throwable $e) {
                Log::error("Annual review reminder failed for {$email}: {$e->getMessage()}");
                $this->error("Failed to send to {$email}: {$e->getMessage()}");

                return self::FAILURE;
            }
        }

        return self::SUCCESS;
    }

    protected function resolveRecipients()
    {
        if ($override = $this->option('email')) {
            return collect([$override]);
        }

        $userEmails = User::query()->pluck('email')->filter()->unique()->values();

        if ($userEmails->isNotEmpty()) {
            return $userEmails;
        }

        $fallback = config('mail.from.address');

        return $fallback ? collect([$fallback]) : collect();
    }
}
