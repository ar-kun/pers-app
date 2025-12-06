<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Category;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\WithPagination;

class WriteWork extends Page
{
    use WithPagination;

    protected string $view = 'filament.pers-user.pages.write-work';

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
        return 'Write Work';
    }

    public $search = '';

    public $sortBy = 'latest';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        $this->search = request()->get('search', '');
        $this->sortBy = request()->get('sortBy', 'latest');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->sortBy = 'latest';
        $this->resetPage();
    }

    public function getPosts()
    {
        $query = Post::with(['postTranslation', 'category', 'type'])
            ->where('status_id', Status::PUBLISHED)
            ->where('category_id', Category::KARYA_TULIS)
            ->where('type_id', Type::WRITTEN_WORK)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        // Search functionality
        if ($this->search) {
            $query->whereHas('postTranslation', function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        // Sorting
        switch ($this->sortBy) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title_asc':
                $query->whereHas('postTranslation', function ($q) {
                    $q->orderBy('title', 'asc');
                });
                break;
            case 'title_desc':
                $query->whereHas('postTranslation', function ($q) {
                    $q->orderBy('title', 'desc');
                });
                break;
            case 'popular':
                $query->orderBy('views', 'desc')->orderBy('published_at', 'desc');
                break;
            default: // latest
                $query->orderBy('published_at', 'desc');
                break;
        }

        return $query->paginate(9);
    }

    public function getReadingTime($content): int
    {
        $wordCount = str_word_count(strip_tags($content ?? ''));
        return max(1, ceil($wordCount / 200)); // Average reading speed: 200 words per minute
    }

    public function getFormattedDate($date): string
    {
        return $date ? $date->format('d M Y') : '';
    }
}
