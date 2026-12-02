<x-filament-panels::page>
    @include('blog::components.styles')

    <div>
        {{-- Reading Progress Bar --}}
        <div class="reading-progress" id="reading-progress"></div>

        @if($post)
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    {{-- Main Content --}}
                    <div class="lg:col-span-3">
                        <x-filament::section class="mb-8">
                            {{-- Hero Section --}}
                            <div class="relative overflow-hidden rounded-2xl mb-8">
                                @if($post->image)
                                    <div class="aspect-[21/9] bg-gray-100 dark:bg-gray-700">
                                        <img 
                                            src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                            alt="{{ $post->title }}"
                                            class="w-full h-full object-cover"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-[21/9] hero-image flex items-center justify-center">
                                        <div class="text-center text-white">
                                            <x-heroicon-o-document-text class="w-20 h-20 mx-auto mb-4 opacity-80" />
                                            <h3 class="text-2xl font-bold opacity-90">Blog Article</h3>
                                        </div>
                                    </div>
                                @endif

                                {{-- Overlay Content --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/20 flex items-end">
                                    <div class="p-8 text-white w-full">
                                        <div class="flex items-center gap-4 mb-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-black/60 backdrop-blur-sm border border-white/30 shadow-lg">
                                                <x-heroicon-o-calendar class="w-4 h-4 mr-2" />
                                                {{ $post->created_at->format('d M Y') }}
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-black/60 backdrop-blur-sm border border-white/30 shadow-lg">
                                                <x-heroicon-o-clock class="w-4 h-4 mr-2" />
                                                {{ $post->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight" style="text-shadow: 3px 3px 6px rgba(0,0,0,0.9), 0 0 12px rgba(0,0,0,0.8), 0 0 20px rgba(0,0,0,0.6);">
                                            {{ $post->title }}
                                        </h1>
                                        <p class="text-xl opacity-95 max-w-3xl" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.9), 0 0 8px rgba(0,0,0,0.7);">
                                            {{ $post->description }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Article Meta --}}
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-8 p-6 bg-gray-50 dark:bg-gray-800 rounded-xl">
                                <div class="flex items-center gap-6">
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <x-heroicon-o-eye class="w-5 h-5" />
                                        <span class="font-medium">1,234 views</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <x-heroicon-o-heart class="w-5 h-5" />
                                        <span class="font-medium">89 likes</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                        <x-heroicon-o-chat-bubble-left class="w-5 h-5" />
                                        <span class="font-medium">12 comments</span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3">
                                    <button class="flex items-center gap-2 px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950 rounded-lg transition-all">
                                        <x-heroicon-o-heart class="w-5 h-5" />
                                        <span>Like</span>
                                    </button>
                                    <button class="flex items-center gap-2 px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950 rounded-lg transition-all">
                                        <x-heroicon-o-share class="w-5 h-5" />
                                        <span>Share</span>
                                    </button>
                                    <button class="flex items-center gap-2 px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-yellow-500 dark:hover:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-950 rounded-lg transition-all">
                                        <x-heroicon-o-bookmark class="w-5 h-5" />
                                        <span>Save</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Article Content --}}
                            <div class="blog-content prose prose-lg max-w-none dark:prose-invert" id="article-content">
                                <p>{{ $post->description }}</p>
                                
                            </div>

                            {{-- Tags --}}
                            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tags</h3>
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                        Laravel
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                        Filament
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">
                                        PHP
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200">
                                        Web Development
                                    </span>
                                </div>
                            </div>
                        </x-filament::section>

                        {{-- Related Posts --}}
                        @if($relatedPosts && $relatedPosts->count() > 0)
                            <x-filament::section>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Artikel Terkait</h2>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    @foreach($relatedPosts as $relatedPost)
                                        <article class="related-post-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden cursor-pointer"
                                                 wire:click="loadPost({{ $relatedPost->id }})">
                                            <div class="aspect-video bg-gray-100 dark:bg-gray-700">
                                                @if($relatedPost->image)
                                                    <img 
                                                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                                        alt="{{ $relatedPost->title }}"
                                                        class="w-full h-full object-cover"
                                                    >
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center">
                                                        <x-heroicon-o-document-text class="w-12 h-12 text-white opacity-50" />
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="p-4">
                                                <h3 class="font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                                    {{ $relatedPost->title }}
                                                </h3>
                                                <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                                                    {{ $relatedPost->description }}
                                                </p>
                                                <div class="mt-3 text-xs text-gray-500 dark:text-gray-500">
                                                    {{ $relatedPost->created_at->format('d M Y') }}
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </x-filament::section>
                        @endif
                    </div>

                    {{-- Sidebar --}}
                    <div class="lg:col-span-1">
                        <div class="floating-toc">

                            {{-- Recent Posts --}}
                            <x-filament::section class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Artikel Terbaru</h3>
                                <div class="space-y-4">
                                    @foreach($this->postsForSidebar as $sidebarPost)
                                        <div class="flex gap-3 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 p-2 rounded-lg transition-colors"
                                             wire:click="loadPost({{ $sidebarPost->id }})">
                                            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-lg flex-shrink-0 overflow-hidden">
                                                @if($sidebarPost->image)
                                                    <img 
                                                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                                        alt="{{ $sidebarPost->title }}"
                                                        class="w-full h-full object-cover"
                                                    >
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                                        <x-heroicon-o-document-text class="w-6 h-6 text-white" />
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-sm font-medium text-gray-900 dark:text-white line-clamp-2 mb-1">
                                                    {{ $sidebarPost->title }}
                                                </h4>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $sidebarPost->created_at->format('d M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </x-filament::section>

                            {{-- Post Selector --}}
                            <x-filament::section>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pilih Artikel</h3>
                                <select 
                                    wire:model.live="postId"
                                    wire:change="loadPost($event.target.value)"
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                >
                                    @foreach(\Modules\Blog\Models\Post::latest()->get() as $postOption)
                                        <option value="{{ $postOption->id }}" {{ $postOption->id == $postId ? 'selected' : '' }}>
                                            {{ Str::limit($postOption->title, 50) }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-filament::section>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- No Post Found --}}
            <x-filament::section>
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <x-heroicon-o-document-magnifying-glass class="w-10 h-10 text-gray-400 dark:text-gray-500" />
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                        Artikel Tidak Ditemukan
                    </h3>
                    
                    <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">
                        Artikel yang Anda cari tidak ditemukan atau belum tersedia.
                    </p>
                    
                    <x-filament::button 
                        tag="a" 
                        href="{{ route('filament.admin.resources.posts.create') }}"
                        icon="heroicon-o-plus"
                        size="lg"
                    >
                        Buat Artikel Baru
                    </x-filament::button>
                </div>
            </x-filament::section>
        @endif
    </div>

    @push('scripts')
        <script>
            // Reading Progress Bar
            window.addEventListener('scroll', function() {
                const article = document.getElementById('article-content');
                const progressBar = document.getElementById('reading-progress');
                
                if (article && progressBar) {
                    const articleTop = article.offsetTop;
                    const articleHeight = article.offsetHeight;
                    const windowHeight = window.innerHeight;
                    const scrollTop = window.pageYOffset;
                    
                    const articleBottom = articleTop + articleHeight - windowHeight;
                    const progress = Math.min(Math.max((scrollTop - articleTop) / (articleBottom - articleTop), 0), 1);
                    
                    progressBar.style.width = (progress * 100) + '%';
                }
            });
        </script>
    @endpush
</x-filament-panels::page>