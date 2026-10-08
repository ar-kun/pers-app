<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Category;
use App\Models\Post as PostModel;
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
        $this->search = request()->get('search', '');
        $this->selectedCategory = request()->get('selectedCategory', '');
        $this->selectedType = request()->get('selectedType', '');
        $this->sortBy = request()->get('sortBy', 'latest');
    }

    public function updatedSearch()
    {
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
        $query = PostModel::with(['postTranslation', 'category', 'type'])
            ->publiclyVisible()
            ->where('category_id', '!=', Category::KARYA_TULIS)
            ->where('type_id', '!=', Type::WRITTEN_WORK);

        // Search functionality
        if ($this->search) {
            $query->whereHas('postTranslation', function ($q) {
                $q->where(fn ($searchQuery) => $searchQuery->where('title', 'like', '%'.$this->search.'%')->orWhere('content', 'like', '%'.$this->search.'%'));
            });
        }

        // Filter by category
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Filter by type
        if ($this->selectedType) {
            $query->where('type_id', $this->selectedType);
        }

        // Sorting
        switch ($this->sortBy) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'title':
                $query->orderBy(\App\Models\PostTranslation::select('title')->whereColumn('post_id', 'posts.id')->where('language_id', app()->getLocale() === 'id' ? \App\Models\Language::ID : \App\Models\Language::EN)->orderBy('id')->limit(1));
                break;
            default: // latest
                $query->orderBy('published_at', 'desc');
                break;
        }

        return $query->paginate(9);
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
