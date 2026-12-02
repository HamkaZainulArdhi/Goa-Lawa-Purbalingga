<x-filament-panels::page>
    @include('blog::components.styles')

    <div class="max-w-7xl mx-auto space-y-8">
        {{-- Breaking News Ticker --}}
        @if($this->breakingNews && $this->breakingNews->count() > 0)
            <div class="breaking-news-modern">
                <div class="breaking-news-content text-white font-semibold">
                    <span class="pulse-dot"></span>
                    <strong>BREAKING NEWS:</strong>
                    @foreach($this->breakingNews as $news)
                        {{ $news->title }} • 
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Modern Header --}}
        <header class="modern-header text-center py-12 relative z-10">
            <h1 class="modern-title text-4xl md:text-6xl mb-4">
                MODERN NEWS PORTAL
            </h1>
            <div class="modern-subtitle text-lg mb-2">
                {{ now()->format('l, F j, Y') }} • {{ now()->format('g:i A') }}
            </div>
            <div class="text-sm text-white/80">
                "Breaking News, Modern Style" • Volume {{ now()->year }} • Edition {{ now()->dayOfYear }}
            </div>
        </header>

        {{-- Search and Filters --}}
        <div class="modern-card p-6">
            <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
                {{-- Search Input --}}
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <x-heroicon-o-magnifying-glass class="h-5 w-5 text-gray-400" />
                        </div>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari berita terkini..."
                            class="block w-full pl-12 pr-4 py-3 border-0 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all duration-300"
                        >
                    </div>
                </div>

                {{-- Filters --}}
                <div class="flex items-center gap-4">
                    {{-- Category Filter --}}
                    <select 
                        wire:model.live="categoryFilter"
                        class="px-4 py-3 border-0 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all duration-300"
                    >
                        <option value="">Semua Kategori</option>
                        <option value="teknologi">🔧 Teknologi</option>
                        <option value="bisnis">💼 Bisnis</option>
                        <option value="olahraga">⚽ Olahraga</option>
                        <option value="hiburan">🎭 Hiburan</option>
                        <option value="politik">🏛️ Politik</option>
                    </select>

                    {{-- Date Filter --}}
                    <select 
                        wire:model.live="dateFilter"
                        class="px-4 py-3 border-0 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 transition-all duration-300"
                    >
                        <option value="">Semua Tanggal</option>
                        <option value="today">📅 Hari Ini</option>
                        <option value="week">📆 Minggu Ini</option>
                        <option value="month">🗓️ Bulan Ini</option>
                        <option value="year">📊 Tahun Ini</option>
                    </select>

                    {{-- Clear Filters --}}
                    @if($search || $categoryFilter || $dateFilter)
                        <button 
                            wire:click="clearFilters"
                            class="px-4 py-3 text-gray-600 dark:text-gray-400 hover:text-white bg-gray-100 dark:bg-gray-700 hover:bg-red-500 dark:hover:bg-red-600 rounded-xl transition-all duration-300 flex items-center gap-2"
                        >
                            <x-heroicon-o-x-mark class="w-4 h-4" />
                            <span>Reset</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Search Results Info --}}
            @if($search || $categoryFilter || $dateFilter)
                <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                    <div class="flex items-center gap-2 text-blue-800 dark:text-blue-200">
                        <x-heroicon-o-information-circle class="w-5 h-5" />
                        <span class="font-medium">
                            Menampilkan {{ $this->posts->count() }} dari {{ $this->posts->total() }} artikel
                            @if($search) untuk "{{ $search }}" @endif
                            @if($categoryFilter) dalam kategori "{{ $categoryFilter }}" @endif
                            @if($dateFilter) untuk periode "{{ $dateFilter }}" @endif
                        </span>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
            {{-- Main Content Area --}}
            <div class="xl:col-span-3 space-y-8">
                {{-- Featured Story --}}
                @if($this->featuredPost)
                    <div class="featured-modern">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 relative z-10">
                            <div>
                                <div class="aspect-video bg-white/10 rounded-xl overflow-hidden mb-6 backdrop-blur-sm">
                                    @if($this->featuredPost->image)
                                        <img 
                                            src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                            alt="{{ $this->featuredPost->title }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-white/20 to-white/5 flex items-center justify-center">
                                            <x-heroicon-o-newspaper class="w-16 h-16 text-white/50" />
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <div class="inline-block px-3 py-1 bg-white/20 rounded-full text-sm font-medium text-white mb-4">
                                    ⭐ FEATURED STORY
                                </div>
                                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4 leading-tight">
                                    {{ $this->featuredPost->title }}
                                </h2>
                                <div class="text-white/80 mb-4 flex items-center gap-2">
                                    <x-heroicon-o-user class="w-4 h-4" />
                                    <span>Staff Reporter</span>
                                    <span>•</span>
                                    <x-heroicon-o-clock class="w-4 h-4" />
                                    <span>{{ $this->featuredPost->created_at->format('M j, Y') }}</span>
                                </div>
                                <p class="text-white/90 text-lg leading-relaxed mb-6">
                                    {{ $this->featuredPost->description }}
                                </p>
                                <button class="modern-button">
                                    Baca Selengkapnya
                                    <x-heroicon-o-arrow-right class="w-4 h-4 ml-2 inline" />
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Top Stories Section --}}
                <div class="modern-section-header">
                    <div class="flex items-center gap-3">
                        <x-heroicon-o-fire class="w-6 h-6" />
                        <h2 class="text-xl">TOP STORIES</h2>
                    </div>
                </div>

                @if($this->topStories && $this->topStories->count() > 0)
                    <div class="modern-article-grid">
                        @foreach($this->topStories->take(4) as $story)
                            <article class="modern-article group">
                                <div class="aspect-video bg-gray-100 dark:bg-gray-700 overflow-hidden">
                                    @if($story->image)
                                        <img 
                                            src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                            alt="{{ $story->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        >
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-orange-400 to-red-400 flex items-center justify-center">
                                            <x-heroicon-o-document-text class="w-12 h-12 text-white" />
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        <x-heroicon-o-calendar class="w-4 h-4" />
                                        <span>{{ $story->created_at->format('M j') }}</span>
                                        <span>•</span>
                                        <span>{{ $story->created_at->diffForHumans() }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">
                                        {{ $story->title }}
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-300 line-clamp-3 leading-relaxed">
                                        {{ Str::limit($story->description, 120) }}
                                    </p>
                                    <div class="mt-4">
                                        <button class="text-orange-600 dark:text-orange-400 hover:text-orange-800 dark:hover:text-orange-300 font-medium flex items-center gap-2 transition-colors">
                                            Baca Selengkapnya
                                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                {{-- All Articles Section --}}
                <div class="modern-section-header">
                    <div class="flex items-center gap-3">
                        <x-heroicon-o-newspaper class="w-6 h-6" />
                        <h2 class="text-xl">ALL ARTICLES</h2>
                    </div>
                </div>

                <div class="modern-article-grid">
                    @forelse($this->posts as $post)
                        <article class="modern-article group">
                            <div class="aspect-video bg-gray-100 dark:bg-gray-700 overflow-hidden">
                                @if($post->image)
                                    <img 
                                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    >
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center">
                                        <x-heroicon-o-document-text class="w-12 h-12 text-white" />
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-3">
                                    <x-heroicon-o-user class="w-4 h-4" />
                                    <span>Reporter</span>
                                    <span>•</span>
                                    <x-heroicon-o-calendar class="w-4 h-4" />
                                    <span>{{ $post->created_at->format('M j, Y') }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">
                                    {{ $post->title }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-300 line-clamp-3 leading-relaxed">
                                    {{ $post->description }}
                                </p>
                                <div class="mt-4">
                                    <button class="text-orange-600 dark:text-orange-400 hover:text-orange-800 dark:hover:text-orange-300 font-medium flex items-center gap-2 transition-colors">
                                        Continue reading
                                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                                <x-heroicon-o-newspaper class="w-12 h-12 text-gray-400 dark:text-gray-500" />
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                                No News Available
                            </h3>
                            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                                Tidak ada berita yang ditemukan untuk kriteria pencarian Anda. Coba ubah filter atau kata kunci pencarian.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($this->posts->hasPages())
                    <div class="modern-card p-6">
                        {{ $this->posts->links() }}
                        
                        {{-- Results Summary --}}
                        <div class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
                            Menampilkan {{ $this->posts->firstItem() ?? 0 }} - {{ $this->posts->lastItem() ?? 0 }} 
                            dari {{ $this->posts->total() }} artikel
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Weather Widget --}}
                <div class="modern-weather">
                    <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                        <x-heroicon-o-sun class="w-5 h-5" />
                        WEATHER
                    </h3>
                    <div class="text-center relative z-10">
                        <div class="text-4xl mb-3">☀️</div>
                        <div class="text-3xl font-bold text-white mb-1">28°C</div>
                        <div class="text-white/80 mb-2">Sunny & Clear</div>
                        <div class="text-sm text-white/60">
                            📍 Jakarta, Indonesia
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                            <div class="bg-white/10 rounded-lg p-2">
                                <div class="text-white/60">Humidity</div>
                                <div class="font-semibold">65%</div>
                            </div>
                            <div class="bg-white/10 rounded-lg p-2">
                                <div class="text-white/60">Wind</div>
                                <div class="font-semibold">12 km/h</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Stats --}}
                <x-filament::section>
                    <h3 class="font-bold text-gray-900 dark:text-white mb-4">TODAY'S EDITION</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Total Articles</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $this->posts->total() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Breaking News</span>
                            <span class="font-semibold text-red-600 dark:text-red-400">{{ $this->breakingNews->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Last Updated</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ now()->format('H:i') }}</span>
                        </div>
                    </div>
                </x-filament::section>

                {{-- Classified Ads --}}
                <div class="space-y-3">
                    <h3 class="font-bold text-gray-900 dark:text-white">CLASSIFIED</h3>
                    
                    <div class="classified-ad">
                        <div class="font-bold text-xs mb-1">DEVELOPER WANTED</div>
                        <div class="text-xs">
                            Laravel expert needed for exciting project. Remote work available.
                            Contact: jobs@example.com
                        </div>
                    </div>

                    <div class="classified-ad">
                        <div class="font-bold text-xs mb-1">HOSTING SALE</div>
                        <div class="text-xs">
                            50% OFF premium hosting plans. Perfect for your next Laravel app!
                            Use code: LARAVEL50
                        </div>
                    </div>

                    <div class="classified-ad">
                        <div class="font-bold text-xs mb-1">COURSE PROMO</div>
                        <div class="text-xs">
                            Learn Filament 4 from scratch. Early bird discount available.
                            Visit: learn.filament.com
                        </div>
                    </div>
                </div>

                {{-- Stock Ticker (Mock) --}}
                <x-filament::section>
                    <h3 class="font-bold text-gray-900 dark:text-white mb-4">TECH STOCKS</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>AAPL</span>
                            <span class="text-green-600">↗ $175.43</span>
                        </div>
                        <div class="flex justify-between">
                            <span>GOOGL</span>
                            <span class="text-red-600">↘ $142.56</span>
                        </div>
                        <div class="flex justify-between">
                            <span>MSFT</span>
                            <span class="text-green-600">↗ $378.91</span>
                        </div>
                        <div class="flex justify-between">
                            <span>TSLA</span>
                            <span class="text-green-600">↗ $248.42</span>
                        </div>
                    </div>
                </x-filament::section>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="mt-12 pt-6 border-t-4 border-double border-gray-900 dark:border-white text-center">
            <div class="newspaper-date text-sm text-gray-600 dark:text-gray-400">
                © {{ now()->year }} The Daily Blog • Published by DewaKoding • All rights reserved
            </div>
        </footer>
    </div>

    @push('scripts')
        <script>
            // Auto-refresh breaking news every 30 seconds
            setInterval(function() {
                // You can add Livewire refresh logic here if needed
                console.log('Checking for breaking news updates...');
            }, 30000);

            // Print functionality
            function printNewspaper() {
                window.print();
            }

            // Add print button functionality if needed
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.key === 'p') {
                    e.preventDefault();
                    printNewspaper();
                }
            });
        </script>
    @endpush
</x-filament-panels::page>