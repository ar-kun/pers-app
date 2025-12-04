<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InstagramService
{
    protected string $accessToken;

    protected string $userId;

    protected string $apiBaseUrl;

    protected bool $cacheEnabled;

    protected int $cacheDuration;

    public function __construct()
    {
        $this->accessToken = config('instagram.access_token');
        $this->userId = config('instagram.user_id');
        $this->apiBaseUrl = config('instagram.api_base_url');
        $this->cacheEnabled = config('instagram.cache_enabled');
        $this->cacheDuration = config('instagram.cache_duration');
    }

    /**
     * Get Instagram posts
     */
    public function getPosts(int $limit = 10): array
    {
        if (empty($this->accessToken) || empty($this->userId)) {
            Log::warning('Instagram API credentials not configured');

            return $this->getMockData($limit);
        }

        $cacheKey = "instagram_posts_{$limit}";

        if ($this->cacheEnabled && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::timeout(10)->get("{$this->apiBaseUrl}/me/media", [
                'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,username',
                'limit' => $limit,
                'access_token' => $this->accessToken,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $posts = $data['data'] ?? [];

                if ($this->cacheEnabled) {
                    Cache::put($cacheKey, $posts, $this->cacheDuration);
                }

                return $posts;
            }

            Log::error('Instagram API error: '.$response->body());

            return $this->getMockData($limit);
        } catch (\Exception $e) {
            Log::error('Instagram API exception: '.$e->getMessage());

            return $this->getMockData($limit);
        }
    }

    /**
     * Get mock data for development/fallback
     */
    protected function getMockData(int $limit): array
    {
        $mockPosts = [];
        $images = [
            'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1611162616305-c69b3fa7fbe0?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1611162618071-b39a2ec055fb?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1611162616475-46b635cb6868?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=400&h=400&fit=crop',
        ];

        for ($i = 0; $i < $limit; $i++) {
            $mockPosts[] = [
                'id' => 'mock_'.($i + 1),
                'caption' => 'Ini adalah contoh postingan Instagram #'.($i + 1).'. Konten menarik yang kami bagikan untuk Anda! 📸✨',
                'media_type' => 'IMAGE',
                'media_url' => $images[$i % count($images)],
                'permalink' => config('instagram.profile_url'),
                'timestamp' => now()->subDays(rand(1, 30))->toIso8601String(),
                'username' => config('instagram.username', 'your_instagram'),
            ];
        }

        return $mockPosts;
    }

    /**
     * Get Instagram profile URL
     */
    public function getProfileUrl(): string
    {
        $username = config('instagram.username');

        return $username ? "https://www.instagram.com/{$username}/" : config('instagram.profile_url');
    }

    /**
     * Get Instagram username
     */
    public function getUsername(): string
    {
        return config('instagram.username', 'your_instagram');
    }

    /**
     * Clear cache
     */
    public function clearCache(): void
    {
        $limits = [10, 20, 30, 40, 50];
        foreach ($limits as $limit) {
            Cache::forget("instagram_posts_{$limit}");
        }
    }
}
