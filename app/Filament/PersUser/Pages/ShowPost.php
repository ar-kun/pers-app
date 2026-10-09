<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Category;
use App\Models\Post;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowPost extends Page
{
    protected string $view = 'filament.pers-user.pages.show-post';

    protected static ?string $slug = 'post/{slug}';

    protected static bool $shouldRegisterNavigation = false;

    #[\Livewire\Attributes\Locked]
    public $post;

    #[\Livewire\Attributes\Locked]
    public $relatedPosts;

    #[\Livewire\Attributes\Locked]
    public $randomPosts;

    public function getTitle(): string|Htmlable
    {
        return '';
    }

    #[\Livewire\Attributes\Locked]
    public array $data = [];

    public function mount($slug): void
    {
        try {
            // Find post by slug with translations and relationships
            $this->post = Post::with([
                'postTranslation',
                'category',
                'type',
            ])
                ->where('slug', $slug)
                ->publiclyVisible()
                ->firstOrFail();

            // Get related posts from the same category (excluding current post)
            $this->relatedPosts = Post::with([
                'postTranslation',
                'category',
                'type',
            ])
                ->where('category_id', $this->post->category_id)
                ->where('id', '!=', $this->post->id)
                ->publiclyVisible()
                ->orderBy('published_at', 'desc')->orderBy('posts.id')
                ->take(3)
                ->get();

            // Get random posts for sidebar
            $this->randomPosts = Post::with([
                'postTranslation',
                'category',
                'type',
            ])
                ->where('id', '!=', $this->post->id)
                ->publiclyVisible()
                ->inRandomOrder()
                ->take(4)
                ->get();

            $this->data['slug'] = $slug;
        } catch (ModelNotFoundException $e) {
            abort(404);
        }
    }

    public function hydrate(): void
    {
        // Re-check eligibility after publication changes between Livewire requests.
        $this->mount($this->data['slug']);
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
        if (! $this->post || ! $this->post->postTranslation) {
            return '5 min';
        }

        $content = strip_tags($this->post->postTranslation->content);
        $wordCount = str_word_count($content);
        $readingTime = max(1, ceil($wordCount / 200)); // Average reading speed: 200 words per minute

        return $readingTime.' min';
    }

    public function getFormattedDate(): string
    {
        return $this->post ? $this->post->published_at->format('F d, Y') : '';
    }

    public function getAuthorName(): string
    {
        return $this->post && $this->post->created_by ? $this->post->creator?->name ?? __('Anonymous') : __('Anonymous');
    }
}
