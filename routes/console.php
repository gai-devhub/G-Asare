<?php

use App\Models\ActivityLog;
use App\Models\LoginCode;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    ActivityLog::where('created_at', '<', now()->subDays(90))->delete();
    LoginCode::where('expires_at', '<', now())->delete();
})->daily();

Schedule::command('blog:generate-weekly-digest')
    ->weeklyOn(1, '08:00')
    ->withoutOverlapping();

Schedule::command('system:maintain')
    ->yearlyOn(12, 15, '03:00')
    ->withoutOverlapping();

Schedule::command('system:annual-review-reminder')
    ->cron('0 9 15,21,27 12 *')
    ->withoutOverlapping();
