<?php

namespace App\Support;

use App\Models\Type;
use App\Models\Written;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

final class MediaStorage
{
    public const PUBLIC_DISK = 'public';

    public const WRITTEN_DISK = 'local';

    public static function validPath(?string $path): bool
    {
        return is_string($path) && $path !== '' && ! str_starts_with($path, '/')
            && ! str_contains($path, '\\') && ! str_contains($path, '..')
            && ! preg_match('/[:\x00-\x1f]/', $path);
    }

    public static function url(?string $path): ?string
    {
        return self::validPath($path) ? Storage::disk(self::PUBLIC_DISK)->url($path) : null;
    }

    public static function postDirectory(mixed $type): string
    {
        return match ((int) $type) {
            Type::NEWS => 'post-news',
            Type::ANNOUNCEMENT => 'post-announcement',
            Type::WRITTEN_WORK => 'post-written-work',
            default => 'post-other',
        };
    }

    public static function writtenDirectory(int $userId): string
    {
        return 'writtens/featured-images/'.$userId;
    }

    public static function validateWrittenPath(mixed $path, int $userId, ?string $previous = null): void
    {
        if ($path === null || $path === '') {
            return;
        }
        $owned = is_string($path) && str_starts_with($path, self::writtenDirectory($userId).'/');
        if (! is_string($path) || ! self::validPath($path) || (! $owned && $path !== $previous)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['featured_image' => __('public_data.private_image_owner')]);
        }
    }

    public static function downloadWritten(Written $record)
    {
        $record = Written::findOrFail($record->id);
        Gate::authorize('view', $record);
        $path = $record->featured_image;
        abort_unless(self::validPath($path), 404);
        // Legacy public uploads remain readable until the owner migrates them.
        $disk = Storage::disk(self::WRITTEN_DISK)->exists($path) ? self::WRITTEN_DISK : self::PUBLIC_DISK;
        abort_unless(Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->download($path);
    }
}
