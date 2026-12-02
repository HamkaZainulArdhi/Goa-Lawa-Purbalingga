<x-filament-panels::page>
    @include('blog::components.styles')
    <div>
        <x-filament::section>
            {{-- Search and Filter Section --}}
            <div class="mb-8">
                <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
                    {{-- Search Input --}}
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <x-heroicon-o-magnifying-glass class="h-5 w-5 text-gray-400" />
                            </div>
                            <input 
                                type="text" 
                                wire:model.live.debounce.300ms="search"
                                placeholder="Cari artikel..."
                                class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                            >
                        </div>
                    </div>

                    {{-- Filter and Actions --}}
                    <div class="flex items-center gap-3">
                        {{-- Date Filter --}}
                        <select 
                            wire:model.live="dateFilter"
                            class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                        >
                            <option value="">Semua Tanggal</option>
                            <option value="today">Hari Ini</option>
                            <option value="week">Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                            <option value="year">Tahun Ini</option>
                        </select>

                        {{-- Clear Filters Button --}}
                        @if($search || $dateFilter)
                            <button 
                                wire:click="clearFilters"
                                class="px-4 py-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors flex items-center gap-2"
                            >
                                <x-heroicon-o-x-mark class="w-4 h-4" />
                                <span>Reset</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Results Info --}}
                @if($search || $dateFilter)
                    <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                        Menampilkan {{ $this->posts->total() }} artikel
                        @if($search)
                            untuk "<span class="font-semibold text-gray-900 dark:text-white">{{ $search }}</span>"
                        @endif
                        @if($dateFilter)
                            @php
                                $filterLabels = [
                                    'today' => 'hari ini',
                                    'week' => 'minggu ini', 
                                    'month' => 'bulan ini',
                                    'year' => 'tahun ini'
                                ];
                            @endphp
                            {{ $search ? 'pada' : 'untuk' }} {{ $filterLabels[$dateFilter] ?? $dateFilter }}
                        @endif
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($this->posts as $post)
                        <article class="group bg-white dark:bg-gray-800 rounded-xl shadow-sm hover:shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700 transition-all duration-300 hover:-translate-y-1">
                            {{-- Post Image --}}
                            <div class="relative overflow-hidden">
                                @if($post->image)
                                    <div class="aspect-video bg-gray-100 dark:bg-gray-700">
                                        <img 
                                            src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/Museum_Fatahillah_Jakarta_2018_pas.jpg/2880px-Museum_Fatahillah_Jakarta_2018_pas.jpg" 
                                            alt="{{ $post->title }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        >
                                    </div>
                                @else
                                    <div class="aspect-video bg-gradient-to-br from-blue-400 via-purple-400 to-pink-400 dark:from-blue-600 dark:via-purple-600 dark:to-pink-600 flex items-center justify-center">
                                        <x-heroicon-o-photo class="w-16 h-16 text-white opacity-50" />
                                    </div>
                                @endif
                                
                                {{-- Overlay Badge --}}
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 dark:bg-gray-900/90 text-gray-900 dark:text-white backdrop-blur-sm">
                                        <x-heroicon-o-clock class="w-3 h-3 mr-1" />
                                        {{ $post->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            {{-- Post Content --}}
                            <div class="p-6">
                                {{-- Post Date --}}
                                <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-3">
                                    <x-heroicon-o-calendar class="w-4 h-4 mr-1.5" />
                                    <span>{{ $post->created_at->format('d M Y') }}</span>
                                </div>

                                {{-- Post Title --}}
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $post->title }}
                                </h3>

                                {{-- Post Description --}}
                                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-4 line-clamp-3">
                                    {{ $post->description }}
                                </p>

                                {{-- Divider --}}
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                    {{-- Action Buttons --}}
                                    <div class="flex items-center gap-2">
                                        <button class="modern-button flex-1 text-sm font-semibold py-2.5 px-4 flex items-center justify-center gap-2">
                                            <span>Baca Selengkapnya</span>
                                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                                        </button>
                                        
                                        <button class="p-2.5 text-gray-400 hover:text-red-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950 rounded-lg transition-all duration-200">
                                            <x-heroicon-o-heart class="w-5 h-5" />
                                        </button>
                                        
                                        <button class="p-2.5 text-gray-400 hover:text-blue-500 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950 rounded-lg transition-all duration-200">
                                            <x-heroicon-o-share class="w-5 h-5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        {{-- Empty State --}}
                        <div class="col-span-full">
                            <div class="bg-white dark:bg-gray-800 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700 p-12">
                                <div class="text-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                                        <x-heroicon-o-document-text class="w-10 h-10 text-gray-400 dark:text-gray-500" />
                                    </div>
                                    
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                                        Belum ada blog post
                                    </h3>
                                    
                                    <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">
                                        Mulai bagikan cerita dan pengetahuan Anda dengan membuat blog post pertama.
                                    </p>
                                    
                                    <x-filament::button 
                                        tag="a" 
                                        href="{{ route('filament.admin.resources.posts.create') }}"
                                        icon="heroicon-o-plus"
                                        size="lg"
                                        class="shadow-lg hover:shadow-xl transition-shadow"
                                    >
                                        Buat Blog Post Pertama
                                    </x-filament::button>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination (if needed) --}}
                @if($this->posts->hasPages())
                    <div class="mt-8">
                        {{ $this->posts->links() }}
                    </div>
                @endif

                {{-- Results Summary --}}
                @if($this->posts->total() > 0)
                    <div class="mt-6 flex justify-center">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            Menampilkan {{ $this->posts->firstItem() }} - {{ $this->posts->lastItem() }} dari {{ $this->posts->total() }} artikel
                        </div>
                    </div>
                @endif

            {{-- Custom Styles --}}
           
        </x-filament::section>
     </div>
</x-filament-panels::page>