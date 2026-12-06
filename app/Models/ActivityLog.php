<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'type',
        'title',
        'message',
        'link',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public static function record(string $type, string $title, ?string $message = null, ?string $link = null): self
    {
        return static::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
        ]);
    }

    public static function recordFromRequest(string $type, string $title, ?string $message = null, ?Request $request = null): self
    {
        $request ??= request();

        return static::record(
            $type,
            \Illuminate\Support\Str::limit($title, 255, ''),
            \Illuminate\Support\Str::limit($message ?? $request->fullUrl(), 1000, ''),
            \Illuminate\Support\Str::limit($request->path(), 255, '')
        );
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
