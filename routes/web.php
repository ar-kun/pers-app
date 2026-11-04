<?php

use App\Http\Controllers\InstagramController;
use Illuminate\Support\Facades\Route;

// Instagram API Routes
Route::prefix('api/instagram')->middleware('throttle:instagram-feed')->group(function () {
    Route::get('/posts', [InstagramController::class, 'getPosts'])->name('instagram.posts');
    Route::get('/profile', [InstagramController::class, 'getProfile'])->name('instagram.profile');
});

Route::post('/contact-messages', [\App\Http\Controllers\ContactMessageController::class, 'store'])->middleware('throttle:contact-messages')->name('contact-messages.store');
