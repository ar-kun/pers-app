<?php

namespace App\Http\Controllers;

use App\Services\InstagramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstagramController extends Controller
{
    protected InstagramService $instagramService;

    public function __construct(InstagramService $instagramService)
    {
        $this->instagramService = $instagramService;
    }

    /**
     * Get Instagram posts
     */
    public function getPosts(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);

        // Validate limit
        if ($limit < 1 || $limit > 50) {
            return response()->json([
                'error' => 'Limit must be between 1 and 50',
            ], 400);
        }

        $posts = $this->instagramService->getPosts($limit);

        return response()->json([
            'success' => true,
            'data' => $posts,
            'profile_url' => $this->instagramService->getProfileUrl(),
            'username' => $this->instagramService->getUsername(),
            'limit' => $limit,
            'count' => count($posts),
        ]);
    }

    /**
     * Get Instagram profile info
     */
    public function getProfile(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'profile_url' => $this->instagramService->getProfileUrl(),
            'username' => $this->instagramService->getUsername(),
        ]);
    }
}
