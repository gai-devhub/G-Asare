<?php

namespace App\Observers;

use App\Models\Subscriber;
use App\Mail\PortfolioUpdated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PortfolioObserver
{
    /**
     * Handle the model "created" event.
     */
    public function created(object $model): void
    {
        $this->notifySubscribers($model);
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(object $model): void
    {
        // Avoid blasting subscribers on routine edits/typo fixes
    }

    private function notifySubscribers(object $model): void
    {
        if (isset($model->is_active) && !$model->is_active) {
            return;
        }

        try {
            $type = Str::snake(class_basename($model));
            $title = $model->title ?? $model->name ?? $model->role ?? 'New Update';
            $url = url('/');

            Subscriber::where('is_active', true)->chunkById(100, function ($subscribers) use ($type, $title, $url) {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->queue(new PortfolioUpdated($type, $title, $url));
                }
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to queue subscriber notifications: ' . $e->getMessage());
        }
    }
}
