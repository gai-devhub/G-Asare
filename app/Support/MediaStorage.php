<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    /**
     * Resolve the active public-facing storage disk ('s3' when configured, otherwise 'public').
     */
    public static function diskName(): string
    {
        $default = config('filesystems.default', 'public');

        return $default === 's3' ? 's3' : 'public';
    }

    /**
     * Store an uploaded file on the active disk and return its public URL.
     */
    public static function storeAndGetUrl(UploadedFile $file, string $directory): string
    {
        $disk = self::diskName();
        $path = $file->store($directory, $disk);

        if (!$path) {
            throw new \RuntimeException("Failed to upload file to {$disk} disk.");
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * Store an uploaded file with a specific filename and return its relative path.
     */
    public static function storeAsPath(UploadedFile $file, string $directory, string $filename): string
    {
        $disk = self::diskName();
        $path = $file->storeAs($directory, $filename, $disk);

        if (!$path) {
            throw new \RuntimeException("Failed to upload file to {$disk} disk.");
        }

        return $path;
    }

    /**
     * Resolve a stored path or URL to a public URL.
     */
    public static function url(?string $pathOrUrl): string
    {
        if (empty($pathOrUrl)) {
            return '';
        }

        if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            return $pathOrUrl;
        }

        if (Str::startsWith($pathOrUrl, 'storage/')) {
            return asset($pathOrUrl);
        }

        return Storage::disk(self::diskName())->url($pathOrUrl);
    }

    /**
     * Safely delete a previously stored file given its URL or relative path.
     */
    public static function delete(?string $pathOrUrl): void
    {
        if (empty($pathOrUrl)) {
            return;
        }

        try {
            $disk = self::diskName();
            $relativePath = $pathOrUrl;

            if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
                $baseUrl = rtrim(Storage::disk($disk)->url(''), '/');
                if ($baseUrl !== '' && Str::startsWith($pathOrUrl, $baseUrl)) {
                    $relativePath = ltrim(Str::after($pathOrUrl, $baseUrl), '/');
                } else {
                    return; // External URL, do not attempt to delete
                }
            } elseif (Str::startsWith($pathOrUrl, 'storage/')) {
                $relativePath = substr($pathOrUrl, 8);
            }

            if ($relativePath !== '' && Storage::disk($disk)->exists($relativePath)) {
                Storage::disk($disk)->delete($relativePath);
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to delete stored file: ' . $e->getMessage());
        }
    }
}
