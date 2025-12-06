<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Post;
use App\Models\Category;
use App\Models\Status;
use App\Models\Type;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowPost extends Page
{
    protected string $view = 'filament.pers-user.pages.show-post';

    protected static ?string $slug = 'post/{slug}';

    protected static bool $shouldRegisterNavigation = false;

    public $post;
    public $relatedPosts;
    public $randomPosts;

    public function getTitle(): string|Htmlable
    {
        return '';
    }

    public array $data = [];

    public function mount($slug): void
    {
        try {
            // Get current language
            $currentLanguage = app()->getLocale() === 'id' ? 1 : 2; // Assuming 1=ID, 2=EN

            // Find post by slug with translations and relationships
            $this->post = Post::with([
                'postTranslation',
                'category',
                'type',
            ])
                ->where('slug', $slug)
                ->where('status_id', Status::PUBLISHED)
                ->firstOrFail();

            // Get related posts from the same category (excluding current post)
            $this->relatedPosts = Post::with([
                'postTranslation',
                'category',
                'type'
            ])
                ->where('category_id', $this->post->category_id)
                ->where('id', '!=', $this->post->id)
                ->where('status_id', Status::PUBLISHED)
                ->orderBy('published_at', 'desc')
                ->take(3)
                ->get();

            // Get random posts for sidebar
            $this->randomPosts = Post::with([
                'postTranslation',
                'category',
                'type'
            ])
                ->where('id', '!=', $this->post->id)
                ->where('status_id', Status::PUBLISHED)
                ->inRandomOrder()
                ->take(4)
                ->get();

            $this->data['slug'] = $slug;
        } catch (ModelNotFoundException $e) {
            abort(404);
        }
    }

    protected function getViewData(): array
    {
        return [
            'post' => $this->post,
            'relatedPosts' => $this->relatedPosts,
            'randomPosts' => $this->randomPosts,
        ];
    }

    // Helper methods for the view
    public function getReadingTime(): string
    {
        if (!$this->post || !$this->post->postTranslation) {
            return '5 min';
        }

        $content = strip_tags($this->post->postTranslation->content);
        $wordCount = str_word_count($content);
        $readingTime = max(1, ceil($wordCount / 200)); // Average reading speed: 200 words per minute

        return $readingTime . ' min';
    }

    public function getFormattedDate(): string
    {
        return $this->post ? $this->post->published_at->format('F d, Y') : '';
    }

    public function getAuthorName(): string
    {
        return $this->post && $this->post->created_by ? $this->post->creator->name : __('Anonymous');
    }
}
