<?php

use App\Http\Controllers\InstagramController;
use Illuminate\Support\Facades\Route;

// Instagram API Routes
Route::prefix('api/instagram')->group(function () {
    Route::get('/posts', [InstagramController::class, 'getPosts'])->name('instagram.posts');
    Route::get('/profile', [InstagramController::class, 'getProfile'])->name('instagram.profile');
});
