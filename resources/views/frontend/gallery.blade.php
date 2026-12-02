<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.gallery') }}
    </x-slot:title>

    @php
        $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
        $videoCount = $galleryItems->filter(fn($i) => $i->is_video)->count();
        $imageCount = $galleryItems->filter(fn($i) => !$i->is_video)->count();
        $totalCount = $galleryItems->total();

        // On first page, select the first video as the featured showcase piece if available
        $featuredItem = ($galleryItems->currentPage() === 1)
            ? ($galleryItems->first(fn($i) => $i->is_video) ?? $galleryItems->first())
            : null;

        // Remaining items for the grid
        $gridItems = $featuredItem
            ? $galleryItems->filter(fn($i) => $i->id !== $featuredItem->id)
            : $galleryItems;
    @endphp

    {{-- ========================================================================= --}}
    {{-- 0. DYNAMIC PAGE SLIDERS (IF ASSIGNED TO GALLERY)                          --}}
    {{-- ========================================================================= --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_GALLERY" variant="page" />

    {{-- ========================================================================= --}}
    {{-- 1. LUXURY EDITORIAL HERO SECTION                                          --}}
    {{-- ========================================================================= --}}
    <section class="relative pt-12 pb-16 sm:pt-16 sm:pb-20 bg-gradient-to-b from-[#F5EEE4] via-[#FAF7F1] to-[#FAF7F1] border-b border-[#E9DDCC]">
        {{-- Subtle Luxury Pattern Background --}}
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[radial-gradient(#3B3029_1px,transparent_1px)] [background-size:16px_16px]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            {{-- Breadcrumb Navigation --}}
            <nav class="inline-flex items-center justify-center gap-2 px-4 py-1.5 rounded-full bg-white/80 border border-[#E9DDCC] text-xs text-[#3B3029]/70 mb-6 shadow-2xs">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition font-medium">{{ __('frontend.breadcrumb_home') }}</a>
                <span class="text-[#3B3029]/30">/</span>
                <span class="text-[#A85F3D] font-bold">{{ __('frontend.gallery') }}</span>
            </nav>

            {{-- Eyebrow & Main Title --}}
            <div class="max-w-3xl mx-auto space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#A85F3D]/10 border border-[#A85F3D]/20 text-[#A85F3D] text-xs font-bold uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D] animate-pulse"></span>
                    <span>{{ __('frontend.gallery_eyebrow') }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-tight">
                    {{ __('frontend.gallery_full_title') }}
                </h1>

                <p class="text-sm sm:text-base text-[#3B3029]/75 max-w-2xl mx-auto leading-relaxed pt-1">
                    {{ __('frontend.gallery_full_subtitle') }}
                </p>
            </div>

            {{-- Stats Badges --}}
            <div class="flex items-center justify-center gap-3 sm:gap-6 mt-8 text-xs font-semibold text-[#3B3029]/80">
                <div class="flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#A85F3D]"></span>
                    <span>{{ $totalCount }} {{ __('frontend.all_media') }}</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-[#A85F3D]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <span>{{ $videoCount }} {{ __('frontend.videos') }}</span>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-[#7C8A72]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $imageCount }} {{ __('frontend.photos') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 2. GALLERY INTERACTIVE WORKSPACE (ALPINE FILTERING & MEDIA VIEWING)       --}}
    {{-- ========================================================================= --}}
    <section class="py-12 sm:py-20 bg-[#FAF7F1]"
             x-data="{
                 filter: 'all',
                 triggerModal(type, videoType, url, embedUrl, mimeType, title, desc) {
                     const detail = {
                         type: type,
                         videoType: videoType,
                         url: url,
                         embedUrl: embedUrl,
                         mimeType: mimeType,
                         title: title,
                         description: desc
                     };
                     if (window.openSultanMediaModal) {
                         window.openSultanMediaModal(detail);
                     } else {
                         $dispatch('open-media-modal', detail);
                     }
                 }
             }">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
            
            {{-- Filter Tabs --}}
            <div class="flex items-center justify-center">
                <div class="inline-flex p-1.5 bg-white rounded-2xl border border-[#E9DDCC] shadow-2xs gap-1">
                    <button type="button"
                            @click="filter = 'all'"
                            :class="filter === 'all' ? 'bg-[#3B3029] text-white shadow-xs font-bold' : 'text-[#3B3029]/70 hover:text-[#3B3029] font-medium'"
                            class="px-5 py-2 rounded-xl text-xs transition-all duration-200">
                        {{ __('frontend.all_media') }}
                    </button>
                    <button type="button"
                            @click="filter = 'videos'"
                            :class="filter === 'videos' ? 'bg-[#A85F3D] text-white shadow-xs font-bold' : 'text-[#3B3029]/70 hover:text-[#3B3029] font-medium'"
                            class="px-5 py-2 rounded-xl text-xs transition-all duration-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>{{ __('frontend.videos') }}</span>
                    </button>
                    <button type="button"
                            @click="filter = 'photos'"
                            :class="filter === 'photos' ? 'bg-[#7C8A72] text-white shadow-xs font-bold' : 'text-[#3B3029]/70 hover:text-[#3B3029] font-medium'"
                            class="px-5 py-2 rounded-xl text-xs transition-all duration-200 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ __('frontend.photos') }}</span>
                    </button>
                </div>
            </div>

            @if($galleryItems->isNotEmpty())

                {{-- ========================================================================= --}}
                {{-- A. FEATURED VIDEO SHOWCASE (CINEMATIC HERO CARD)                          --}}
                {{-- ========================================================================= --}}
                @if($featuredItem)
                    @php
                        $featIsVideo = $featuredItem->is_video;
                        $featTitle = $featuredItem->title ?: __('frontend.showroom_gallery');
                        $featDesc = $featuredItem->description ?: '';
                        $featUrl = $featIsVideo ? $featuredItem->video_url : $featuredItem->image_url;
                        $featEmbed = $featuredItem->video_embed_url;
                        $featThumb = $featuredItem->thumbnail_url;
                        $featMime = $featuredItem->video_mime_type;
                        $featType = $featuredItem->video_type ?? 'video';
                    @endphp

                    <div x-show="filter === 'all' || (filter === 'videos' && {{ $featIsVideo ? 'true' : 'false' }}) || (filter === 'photos' && {{ !$featIsVideo ? 'true' : 'false' }})"
                         class="relative rounded-3xl bg-white border border-[#E9DDCC] overflow-hidden shadow-md hover:shadow-xl transition-all duration-500 group">
                        
                        <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                            
                            {{-- Visual Frame (7 cols on desktop) --}}
                            <div class="lg:col-span-7 relative aspect-[16/10] sm:aspect-video lg:aspect-auto lg:h-[460px] bg-black overflow-hidden cursor-pointer"
                                 @click="triggerModal('{{ $featIsVideo ? 'video' : 'image' }}', '{{ $featType }}', '{{ $featUrl }}', '{{ $featEmbed }}', '{{ $featMime }}', '{{ addslashes($featTitle) }}', '{{ addslashes($featDesc) }}')">
                                
                                @if($featIsVideo)
                                    @if(!empty($featThumb))
                                        <img src="{{ $featThumb }}"
                                             alt="{{ $featTitle }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 pointer-events-none">
                                    @else
                                        <video src="{{ $featUrl }}#t=0.5"
                                               preload="metadata"
                                               muted
                                               playsinline
                                               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 pointer-events-none">
                                        </video>
                                    @endif

                                    {{-- Cinematic Overlay Gradient --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent pointer-events-none"></div>

                                    {{-- Large Pulsing Play Button --}}
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <div class="relative flex items-center justify-center">
                                            <span class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-[#A85F3D]/30 animate-ping"></span>
                                            <span class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/95 text-[#A85F3D] shadow-2xl flex items-center justify-center transform group-hover:scale-110 group-hover:bg-[#A85F3D] group-hover:text-white transition-all duration-300">
                                                <svg class="w-7 h-7 sm:w-8 sm:h-8 ms-1" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M8 5v14l11-7z"/>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Type Badge --}}
                                    <div class="absolute top-4 start-4 pointer-events-none">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-black/60 backdrop-blur-md text-white border border-white/20">
                                            <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                                            {{ __('frontend.featured_video') }}
                                        </span>
                                    </div>
                                @else
                                    <img src="{{ $featUrl }}"
                                         alt="{{ $featTitle }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 pointer-events-none">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                        <span class="w-14 h-14 rounded-full bg-white/90 text-[#A85F3D] flex items-center justify-center shadow-lg">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                            </svg>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Editorial Narrative Details (5 cols on desktop) --}}
                            <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between h-full space-y-6">
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#A85F3D]/10 text-[#A85F3D]">
                                            {{ $featIsVideo ? ($featType ?: 'Video') : __('frontend.photos') }}
                                        </span>
                                        <span class="text-xs text-[#3B3029]/50 font-mono">
                                            #{{ $featuredItem->sort_order }}
                                        </span>
                                    </div>

                                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#3B3029] leading-snug group-hover:text-[#A85F3D] transition">
                                        {{ $featTitle }}
                                    </h2>

                                    @if(!empty($featDesc))
                                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                                            {{ $featDesc }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-[#E9DDCC]/70 flex flex-wrap items-center justify-between gap-4">
                                    <button type="button"
                                            @click="triggerModal('{{ $featIsVideo ? 'video' : 'image' }}', '{{ $featType }}', '{{ $featUrl }}', '{{ $featEmbed }}', '{{ $featMime }}', '{{ addslashes($featTitle) }}', '{{ addslashes($featDesc) }}')"
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs font-bold transition shadow-xs">
                                        @if($featIsVideo)
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            <span>{{ __('frontend.watch_video') }}</span>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>{{ __('frontend.view_details') }}</span>
                                        @endif
                                    </button>

                                    <a href="{{ whatsapp_url() }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3B3029]/75 hover:text-[#25D366] transition">
                                        <svg class="w-4 h-4 fill-current text-[#25D366]" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/></svg>
                                        <span>{{ __('frontend.inquire_on_whatsapp') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ========================================================================= --}}
                {{-- B. EDITORIAL MEDIA GRID (REMAINING ITEMS)                                 --}}
                {{-- ========================================================================= --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($gridItems as $item)
                        @php
                            $isVideo = $item->is_video;
                            $title = $item->title ?: __('frontend.showroom_gallery');
                            $desc = $item->description ?: '';
                            $url = $isVideo ? $item->video_url : $item->image_url;
                            $embed = $item->video_embed_url;
                            $thumb = $item->thumbnail_url;
                            $mime = $item->video_mime_type;
                            $type = $item->video_type ?? 'video';
                        @endphp

                        <article x-show="filter === 'all' || (filter === 'videos' && {{ $isVideo ? 'true' : 'false' }}) || (filter === 'photos' && {{ !$isVideo ? 'true' : 'false' }})"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="group bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-xl hover:border-[#A85F3D]/50 transition-all duration-300 flex flex-col justify-between">
                            
                            {{-- Card Media Frame --}}
                            <div class="relative aspect-[16/10] bg-[#3B3029] overflow-hidden cursor-pointer"
                                 @click="triggerModal('{{ $isVideo ? 'video' : 'image' }}', '{{ $type }}', '{{ $url }}', '{{ $embed }}', '{{ $mime }}', '{{ addslashes($title) }}', '{{ addslashes($desc) }}')">
                                
                                @if($isVideo)
                                    @if(!empty($thumb))
                                        <img src="{{ $thumb }}"
                                             alt="{{ $title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 pointer-events-none">
                                    @else
                                        <video src="{{ $url }}#t=0.5"
                                               preload="metadata"
                                               muted
                                               playsinline
                                               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 pointer-events-none">
                                        </video>
                                    @endif

                                    {{-- Dark Vignette & Play Overlay --}}
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent pointer-events-none"></div>

                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <span class="w-12 h-12 rounded-full bg-white/90 text-[#A85F3D] flex items-center justify-center shadow-lg transform group-hover:scale-110 group-hover:bg-[#A85F3D] group-hover:text-white transition-all duration-300">
                                            <svg class="w-5 h-5 ms-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </span>
                                    </div>

                                    {{-- Video Badge --}}
                                    <div class="absolute top-3 start-3 pointer-events-none">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 backdrop-blur-md text-white border border-white/20">
                                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            {{ $type }}
                                        </span>
                                    </div>
                                @else
                                    @if(!empty($url))
                                        <img src="{{ $url }}"
                                             alt="{{ $title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 pointer-events-none">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] to-[#E9DDCC]/50 p-6 text-center pointer-events-none">
                                            <span class="w-12 h-12 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-xl mb-2">س</span>
                                            <span class="text-xs text-[#3B3029]/60 font-medium">{{ $title }}</span>
                                        </div>
                                    @endif

                                    {{-- Zoom Overlay Icon --}}
                                    <div class="absolute inset-0 bg-[#3B3029]/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                                        <span class="w-11 h-11 rounded-full bg-white text-[#A85F3D] flex items-center justify-center shadow-md transform scale-75 group-hover:scale-100 transition-transform">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                            </svg>
                                        </span>
                                    </div>

                                    {{-- Photo Badge --}}
                                    <div class="absolute top-3 start-3 pointer-events-none">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 backdrop-blur-md text-white border border-white/20">
                                            {{ __('frontend.photos') }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Card Details --}}
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition line-clamp-1">
                                        {{ $title }}
                                    </h3>
                                    @if(!empty($desc))
                                        <p class="text-xs sm:text-sm text-[#3B3029]/75 mt-1.5 leading-relaxed line-clamp-2">
                                            {{ $desc }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-[#E9DDCC]/50 flex items-center justify-between">
                                    <button type="button"
                                            @click="triggerModal('{{ $isVideo ? 'video' : 'image' }}', '{{ $type }}', '{{ $url }}', '{{ $embed }}', '{{ $mime }}', '{{ addslashes($title) }}', '{{ addslashes($desc) }}')"
                                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                                        @if($isVideo)
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            <span>{{ __('frontend.watch_video') }}</span>
                                        @else
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>{{ __('frontend.view_details') }}</span>
                                        @endif
                                    </button>

                                    <span class="text-[11px] text-[#3B3029]/40 font-mono">
                                        #{{ $item->sort_order }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                <div class="mt-12 flex justify-center">
                    {{ $galleryItems->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-16 bg-white rounded-3xl border border-[#E9DDCC] p-8 max-w-lg mx-auto shadow-2xs">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#3B3029] mb-1">{{ __('frontend.showroom_gallery') }}</h3>
                    <p class="text-xs sm:text-sm text-[#3B3029]/70 mb-5">{{ __('frontend.page_placeholder_desc') }}</p>
                    <a href="{{ route('frontend.home') }}" class="inline-flex items-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs">
                        {{ __('frontend.back_to_home') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 3. WHATSAPP FABRIC CONSULTATION STRIP                                     --}}
    {{-- ========================================================================= --}}
    <section class="py-14 sm:py-16 bg-white border-t border-[#E9DDCC]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#25D366]/10 text-[#1EBE5D]">
                {{ __('frontend.contact_direct_whatsapp') }}
            </span>
            <h3 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                {{ __('frontend.cta_banner_title') }}
            </h3>
            <p class="text-xs sm:text-sm text-[#3B3029]/75 max-w-xl mx-auto leading-relaxed">
                {{ __('frontend.cta_banner_subtitle') }}
            </p>
            <div class="pt-3">
                <a href="{{ whatsapp_url() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                    <span>{{ __('frontend.start_whatsapp_consult') }}</span>
                </a>
            </div>
        </div>
    </section>
</x-frontend-layout>
