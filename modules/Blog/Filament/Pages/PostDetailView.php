<?php

namespace Modules\Blog\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\Blog\Models\Post;

class PostDetailView extends Page
{
    protected string $view = 'blog::filament.pages.post-detail-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentMagnifyingGlass;

    protected static ?string $navigationLabel = 'Detail Blog View';

    protected static string | UnitEnum | null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 3;

    public $postId = 1; // Default post ID
    public $post;
    public $relatedPosts;

    public function mount($postId = null)
    {
        // Jika ada parameter postId dari URL, gunakan itu
        if ($postId) {
            $this->postId = $postId;
        }

        // Load post berdasarkan ID
        $this->post = Post::find($this->postId);
        
        // Jika post tidak ditemukan, ambil post pertama yang tersedia
        if (!$this->post) {
            $this->post = Post::first();
            if ($this->post) {
                $this->postId = $this->post->id;
            }
        }

        // Load related posts (exclude current post)
        if ($this->post) {
            $this->relatedPosts = Post::where('id', '!=', $this->post->id)
                ->latest()
                ->limit(3)
                ->get();
        }
    }

    public function loadPost($postId)
    {
        $this->postId = $postId;
        $this->post = Post::find($postId);
        
        if ($this->post) {
            // Update related posts
            $this->relatedPosts = Post::where('id', '!=', $this->post->id)
                ->latest()
                ->limit(3)
                ->get();
        }
    }

    public function getPostsForSidebarProperty()
    {
        return Post::latest()->limit(5)->get();
    }
}