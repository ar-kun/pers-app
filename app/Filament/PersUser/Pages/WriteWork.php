<?php

namespace App\Filament\PersUser\Pages;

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
        $this->search = \App\Support\PublicPosts::text(request()->get('search', ''));
        $this->sortBy = \App\Support\PublicPosts::sort(request()->get('sortBy', 'latest'));
    }

    public function updatedSearch()
    {
        $this->search = \App\Support\PublicPosts::text($this->search);
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->sortBy = \App\Support\PublicPosts::sort($this->sortBy);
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
        return \App\Support\PublicPosts::archive(true, $this->search, $this->sortBy)->paginate(9);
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
