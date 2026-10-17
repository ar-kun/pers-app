<?php

namespace App\Http\Controllers;

use App\Services\InstagramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstagramController extends Controller
{
    public function getPosts(Request $request, InstagramService $service): JsonResponse
    {
        $data = $request->validate(['limit' => ['sometimes', 'required', function ($attribute, $value, $fail): void {
            if ((! is_int($value) && ! is_string($value)) || ! preg_match('/^[0-9]+$/', (string) $value)) {
                $fail('Limit must be an integer.');
            }
        }, 'integer', 'min:1', 'max:50']]);
        $feed = $service->feed((int) ($data['limit'] ?? 10));

        return response()->json($feed, $feed['status'] === 'unavailable' ? 503 : 200)->header('Cache-Control', 'no-store');
    }

    public function getProfile(InstagramService $service): JsonResponse
    {
        return response()->json(['profile_url' => $service->getProfileUrl(), 'username' => $service->getUsername(), 'configured' => $service->isConfigured()]);
    }
}
