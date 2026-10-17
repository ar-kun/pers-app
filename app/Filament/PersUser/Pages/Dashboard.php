<?php

namespace App\Filament\PersUser\Pages;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends Page
{
    protected string $view = 'filament.pers-user.pages.dashboard';

    protected static ?string $slug = 'home';

    public function getLatestNews(): array
    {
        return \App\Support\PublicPosts::archive(false, '', 'latest')->where('posts.type_id', \App\Models\Type::NEWS)
            ->limit(6)->get()->map(fn (\App\Models\Post $post) => [
                'id' => $post->id, 'title' => $post->postTranslation->title,
                'excerpt' => \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($post->postTranslation->safe_content), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 150),
                'language' => $post->postTranslation->language_id === \App\Models\Language::ID ? 'id' : 'en',
                'published_at' => $post->published_at->toDateString(),
                'date' => $post->published_at->locale(app()->getLocale())->translatedFormat('d M Y'),
                'image' => \App\Support\MediaStorage::url($post->image),
                'url' => ShowPost::getUrl(['slug' => $post->slug], panel: 'persUser'),
            ])->all();
    }

    public static function getNavigationIcon(): ?string
    {
        return null;
    }

    public function getTitle(): string|Htmlable
    {
        return __('');
    }

    public static function getNavigationLabel(): string
    {
        return 'Home';
    }
}
