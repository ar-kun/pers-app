<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;
use UnexpectedValueException;

class InstagramService
{
    public function isConfigured(): bool
    {
        return in_array(config('instagram.auth_mode'), ['instagram', 'facebook'], true)
            && is_string(config('instagram.access_token')) && config('instagram.access_token') !== ''
            && (is_string(config('instagram.user_id')) || is_int(config('instagram.user_id')))
            && preg_match('/^[1-9][0-9]{0,29}$/', (string) config('instagram.user_id')) === 1
            && is_string(config('instagram.api_version'))
            && preg_match('/^v[0-9]{1,3}\.[0-9]{1,2}$/', config('instagram.api_version')) === 1;
    }

    public function feed(int $limit = 10): array
    {
        if ($limit < 1 || $limit > 50) {
            throw new \InvalidArgumentException('Limit must be between 1 and 50.');
        }
        if (! $this->isConfigured()) {
            return $this->result('unavailable', [], $limit);
        }
        try {
            $prefix = $this->prefix();
            $snapshot = Cache::get($prefix.':snapshot');
            if ($snapshot && $snapshot['fresh_until'] > now()->timestamp) {
                return $this->fromSnapshot($snapshot, $limit);
            }
            if (Cache::has($prefix.':failure')) {
                return $this->fallback($snapshot, $limit);
            }
            $lock = Cache::lock($prefix.':refresh', 15);
            if (! $lock->get()) {
                return $this->fallback($snapshot, $limit);
            }
            try {
                // Another worker may have refreshed between the initial read and lock acquisition.
                $snapshot = Cache::get($prefix.':snapshot');
                if ($snapshot && $snapshot['fresh_until'] > now()->timestamp) {
                    return $this->fromSnapshot($snapshot, $limit);
                }
                if (Cache::has($prefix.':failure')) {
                    return $this->fallback($snapshot, $limit);
                }
                $host = config('instagram.auth_mode') === 'facebook' ? 'https://graph.facebook.com' : 'https://graph.instagram.com';
                $response = Http::withToken(config('instagram.access_token'))->acceptJson()->connectTimeout(3)->timeout(8)
                    ->withOptions(['allow_redirects' => false])->get($host.'/'.config('instagram.api_version').'/'.config('instagram.user_id').'/media', [
                        'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username', 'limit' => 50,
                    ]);
                if (! $response->successful()) {
                    $auth = in_array($response->status(), [401, 403], true) || in_array($response->json('error.code'), [10, 190, 200], true);
                    if ($auth) {
                        Cache::forget($prefix.':snapshot');
                        $snapshot = null;
                    }
                    $reason = $auth ? 'authorization' : 'upstream_http';

                    return $this->failed($prefix, $snapshot, $limit, $reason, $response->status());
                }
                $data = $response->json('data');
                if (! is_array($data) || ! array_is_list($data)) {
                    throw new UnexpectedValueException('Invalid media list');
                }
                $posts = array_values(array_column(array_map(fn ($item) => $this->normalize($item), array_slice($data, 0, 50)), null, 'id'));
                $fresh = max(60, min(3600, (int) config('instagram.cache_duration', 900)));
                $stale = max($fresh, min(86400, (int) config('instagram.stale_duration', 21600)));
                $snapshot = ['data' => $posts, 'fetched_at' => now()->toIso8601String(), 'fresh_until' => now()->timestamp + $fresh];
                Cache::put($prefix.':snapshot', $snapshot, $stale);
                Cache::forget($prefix.':failure');

                return $this->fromSnapshot($snapshot, $limit);
            } catch (Throwable) {
                return $this->failed($prefix, $snapshot, $limit, 'request_or_payload');
            } finally {
                $lock->release();
            }
        } catch (Throwable) {
            // Cache/configuration failures also must not expose secrets or become a public 500.
            Log::warning('Instagram feed unavailable', ['reason' => 'cache_unavailable']);

            return $this->result('unavailable', [], $limit);
        }
    }

    private function normalize(mixed $item): array
    {
        if (! is_array($item) || ! isset($item['id'], $item['media_type'], $item['permalink'], $item['timestamp'])
            || (! is_string($item['id']) && ! is_int($item['id']))
            || ! preg_match('/^[0-9]{1,30}$/', (string) $item['id'])
            || ! in_array($item['media_type'], ['IMAGE', 'VIDEO', 'CAROUSEL_ALBUM'], true)
            || ! is_string($item['timestamp']) || ! preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:?\d{2})$/', $item['timestamp'])) {
            throw new UnexpectedValueException('Invalid media entry');
        }
        $image = $this->safeUrl($item['media_type'] === 'VIDEO' ? ($item['thumbnail_url'] ?? null) : ($item['media_url'] ?? null));
        $link = $this->safeUrl($item['permalink'], true);
        if (! $image || ! $link) {
            throw new UnexpectedValueException('Invalid media URL');
        }

        return ['id' => (string) $item['id'], 'caption' => is_string($item['caption'] ?? null) ? mb_substr($item['caption'], 0, 2200) : '',
            'media_type' => $item['media_type'], 'media_url' => $image, 'permalink' => $link,
            'timestamp' => \Illuminate\Support\Carbon::parse($item['timestamp'])->toIso8601String(), 'username' => $this->getUsername()];
    }

    private function safeUrl(mixed $value, bool $permalink = false): ?string
    {
        if (! is_string($value) || ! filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }
        $parts = parse_url($value);
        if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }
        $host = strtolower($parts['host'] ?? '');
        if ($permalink) {
            return in_array($host, ['www.instagram.com', 'instagram.com'], true) ? 'https://www.instagram.com'.($parts['path'] ?? '/') : null;
        }

        return ($host === 'cdninstagram.com' || str_ends_with($host, '.cdninstagram.com') || $host === 'fbcdn.net' || str_ends_with($host, '.fbcdn.net')) ? $value : null;
    }

    private function failed(string $prefix, ?array $snapshot, int $limit, string $reason, ?int $status = null): array
    {
        Log::warning('Instagram feed refresh failed', ['reason' => $reason, 'http_status' => $status]);
        Cache::put($prefix.':failure', true, max(30, min(900, (int) config('instagram.failure_cooldown', 60))));

        return $this->fallback($snapshot, $limit);
    }

    private function fallback(?array $snapshot, int $limit): array
    {
        return $snapshot ? $this->result('stale', $snapshot['data'], $limit, $snapshot['fetched_at']) : $this->result('unavailable', [], $limit);
    }

    private function fromSnapshot(array $snapshot, int $limit): array
    {
        return $this->result($snapshot['data'] ? 'ok' : 'empty', $snapshot['data'], $limit, $snapshot['fetched_at']);
    }

    private function result(string $status, array $posts, int $limit, ?string $fetchedAt = null): array
    {
        return ['success' => in_array($status, ['ok', 'empty'], true), 'status' => $status, 'is_stale' => $status === 'stale',
            'data' => array_slice($posts, 0, $limit), 'count' => min(count($posts), $limit), 'limit' => $limit,
            'has_more' => count($posts) > $limit, 'fetched_at' => $fetchedAt, 'profile_url' => $this->getProfileUrl(), 'username' => $this->getUsername(),
            'message' => __('instagram.'.$status)];
    }

    private function accountKey(): string
    {
        return 'instagram:v2:'.hash('sha256', implode('|', [(string) config('instagram.auth_mode'), (string) config('instagram.api_version'),
            (string) config('instagram.user_id'), $this->getUsername(), hash('sha256', (string) config('instagram.access_token'))]));
    }

    private function prefix(): string
    {
        $key = $this->accountKey().':generation';
        Cache::add($key, (string) Str::uuid(), 2592000);

        return $this->accountKey().':'.Cache::get($key);
    }

    public function clearCache(): void
    {
        // Rotation invalidates every requested limit, including in-flight writes to the old generation.
        Cache::put($this->accountKey().':generation', (string) Str::uuid(), 2592000);
        for ($limit = 1; $limit <= 50; $limit++) {
            Cache::forget('instagram_posts_'.$limit);
        }
    }

    public function getProfileUrl(): string
    {
        $username = $this->getUsername();

        return $username !== '' ? 'https://www.instagram.com/'.$username.'/' : 'https://www.instagram.com/';
    }

    public function getUsername(): string
    {
        $username = config('instagram.username', '');

        return is_string($username) && preg_match('/^[A-Za-z0-9._]{1,30}$/', $username) ? $username : '';
    }
}
