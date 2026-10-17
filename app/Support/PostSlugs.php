<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class PostSlugs
{
    public static function create(array $attributes, string $seed): Post
    {
        $base = Str::limit(Str::slug($seed) ?: 'post', 220, '');
        $candidate = $base;
        for ($attempt = 0; $attempt < 6; $attempt++) {
            if (Post::withTrashed()->where('slug', $candidate)->exists()) {
                $candidate = $base.'-'.Str::lower(Str::random(12));
            }
            try {
                // Savepoint also recovers PostgreSQL transactions after a unique collision.
                return DB::transaction(fn () => Post::create([...$attributes, 'slug' => $candidate]));
            } catch (UniqueConstraintViolationException $exception) {
                if (! str_contains($exception->getMessage(), 'posts_slug_unique') && ! str_contains($exception->getMessage(), 'posts.slug')) {
                    throw $exception;
                }
                $candidate = $base.'-'.Str::lower(Str::random(12));
            }
        }
        throw ValidationException::withMessages(['slug' => __('public_data.slug_retry')]);
    }
}
