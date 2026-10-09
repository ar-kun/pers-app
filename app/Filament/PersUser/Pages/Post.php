<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Category;
use App\Models\Type;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\WithPagination;

class Post extends Page
{
    use WithPagination;

    protected string $view = 'filament.pers-user.pages.post';

    public $search = '';

    public $selectedCategory = '';

    public $selectedType = '';

    public $sortBy = 'latest';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['except' => ''],
        'selectedType' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        $this->search = \App\Support\PublicPosts::text(request()->get('search', ''));
        $this->selectedCategory = \App\Support\PublicPosts::id(request()->get('selectedCategory', '')) ?? '';
        $this->selectedType = \App\Support\PublicPosts::id(request()->get('selectedType', '')) ?? '';
        $this->sortBy = \App\Support\PublicPosts::sort(request()->get('sortBy', 'latest'));
    }

    public function updatedSearch()
    {
        $this->search = \App\Support\PublicPosts::text($this->search);
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSelectedType()
    {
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
        $this->selectedCategory = '';
        $this->selectedType = '';
        $this->sortBy = 'latest';
        $this->resetPage();
    }

    public function getPosts()
    {
        return \App\Support\PublicPosts::archive(false, $this->search, $this->sortBy, $this->selectedCategory, $this->selectedType)->paginate(9);
    }

    public function getCategories()
    {
        return Category::select('id', 'name', 'name_en')->where('id', '!=', Category::KARYA_TULIS)->orderBy('name')->get();
    }

    public function getTypes()
    {
        return Type::select('id', 'name', 'name_en')->where('id', '!=', Type::WRITTEN_WORK)->orderBy('name')->get();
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
        return 'Post';
    }
}
