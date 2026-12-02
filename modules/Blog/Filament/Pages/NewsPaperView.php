<?php

namespace Modules\Blog\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\Blog\Models\Post;
use Livewire\WithPagination;

class NewsPaperView extends Page
{
    use WithPagination;

    protected string $view = 'blog::filament.pages.news-paper-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Newspaper;

    protected static ?string $navigationLabel = 'News Paper View';

    protected static string | UnitEnum | null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 4;

    public $search = '';
    public $categoryFilter = '';
    public $dateFilter = '';
    public $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'dateFilter' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function getPostsProperty()
    {
        $query = Post::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            // Assuming you have categories, adjust as needed
            $query->where('category', $this->categoryFilter);
        }

        if ($this->dateFilter) {
            switch ($this->dateFilter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
                case 'year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }

        return $query->latest()->paginate($this->perPage);
    }

    public function getFeaturedPostProperty()
    {
        return Post::latest()->first();
    }

    public function getTopStoriesProperty()
    {
        return Post::latest()->limit(4)->get();
    }

    public function getBreakingNewsProperty()
    {
        return Post::whereDate('created_at', today())->latest()->limit(3)->get();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->dateFilter = '';
        $this->resetPage();
    }
}