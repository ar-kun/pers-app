<?php

namespace App\Providers;

use BezhanSalleh\LanguageSwitch\LanguageSwitch;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Support\ArticleHtml::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\RateLimiter::for('contact-messages', function (\Illuminate\Http\Request $request) {
            $key = hash_hmac('sha256', $request->ip() ?? '', config('app.key'));

            return [\Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by('contact-minute:'.$key),
                \Illuminate\Cache\RateLimiting\Limit::perHour(30)->by('contact-hour:'.$key)];
        });
        \Illuminate\Support\Facades\RateLimiter::for('instagram-feed', fn (\Illuminate\Http\Request $request) => \Illuminate\Cache\RateLimiting\Limit::perMinute(30)->by(hash_hmac('sha256', $request->ip() ?? '', config('app.key'))));

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['en', 'id']); // also accepts a closure
        });
    }
}
