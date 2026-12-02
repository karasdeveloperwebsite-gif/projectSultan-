@props(['section', 'data'])

@php
    $gallery = $data['gallery'] ?? collect();
    $title = $section?->title ?: __('frontend.gallery_title');
    $subtitle = $section?->subtitle ?: __('frontend.gallery_subtitle');
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($gallery->isNotEmpty())
    <section class="py-16 md:py-20 bg-white border-b border-[#E9DDCC]/70"
             x-data="{
                 openMedia(detail) {
                     if (window.openSultanMediaModal) {
                         window.openSultanMediaModal(detail);
                     } else {
                         $dispatch('open-media-modal', detail);
                     }
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header Row --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                        {{ __('frontend.gallery_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.gallery.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition group">
                    <span>{{ __('frontend.showroom_gallery') }}</span>
                    <span class="rtl:rotate-180 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            {{-- Grid of Curated Items (Responsive 2 / 3 / 6 Columns) --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                @foreach($gallery as $item)
                    @php
                        $isVideo = $item->is_video;
                        $itemTitle = $item->title ?: $siteName;
                        $itemDesc = $item->description ?: '';
                        $itemUrl = $isVideo ? $item->video_url : $item->image_url;
                        $itemEmbed = $item->video_embed_url;
                        $itemThumb = $item->thumbnail_url;
                        $itemMime = $item->video_mime_type;
                        $itemType = $item->video_type ?? 'video';
                        $payload = [
                            'type' => $isVideo ? 'video' : 'image',
                            'videoType' => $itemType,
                            'url' => $itemUrl,
                            'embedUrl' => $itemEmbed,
                            'mimeType' => $itemMime,
                            'title' => $itemTitle,
                            'description' => $itemDesc,
                        ];
                        $jsonPayload = json_encode($payload);
                    @endphp

                    <div class="group relative rounded-2xl overflow-hidden aspect-square bg-[#3B3029] border border-[#E9DDCC] shadow-2xs hover:shadow-lg transition-all duration-300 cursor-pointer select-none"
                         x-on:click="openMedia({{ $jsonPayload }})"
                         onclick="if(window.openSultanMediaModal){ window.openSultanMediaModal({{ $jsonPayload }}); } else { window.dispatchEvent(new CustomEvent('open-media-modal', { detail: {{ $jsonPayload }} })); }">

                        @if($isVideo)
                            {{-- Video Item Display --}}
                            @if(!empty($itemThumb))
                                <img src="{{ $itemThumb }}"
                                     alt="{{ $itemTitle }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 pointer-events-none">
                            @else
                                <video src="{{ $itemUrl }}#t=0.5"
                                       preload="metadata"
                                       muted
                                       playsinline
                                       class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 pointer-events-none">
                                </video>
                            @endif

                            {{-- Dark Gradient & Play Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent pointer-events-none"></div>

                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <span class="w-10 h-10 rounded-full bg-white/90 text-[#A85F3D] flex items-center justify-center shadow-md transform group-hover:scale-110 group-hover:bg-[#A85F3D] group-hover:text-white transition-all duration-300">
                                    <svg class="w-4 h-4 ms-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </div>

                            {{-- Video Badge --}}
                            <div class="absolute top-2 start-2 pointer-events-none">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-black/60 backdrop-blur-xs text-white border border-white/20">
                                    <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    {{ $itemType }}
                                </span>
                            </div>

                            @if($item->title)
                                <div class="absolute bottom-0 inset-x-0 p-2.5 flex items-end pointer-events-none">
                                    <span class="text-[11px] font-bold text-white line-clamp-1 drop-shadow-xs">{{ $item->title }}</span>
                                </div>
                            @endif
                        @else
                            {{-- Image Item Display --}}
                            @if(!empty($itemUrl))
                                <img src="{{ $itemUrl }}"
                                     alt="{{ $itemTitle }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 pointer-events-none"
                                     onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2.5 flex items-end justify-between pointer-events-none">
                                    @if($item->title)
                                        <span class="text-[11px] font-bold text-white line-clamp-1">{{ $item->title }}</span>
                                    @endif
                                    <span class="w-6 h-6 rounded-full bg-white/90 text-[#A85F3D] flex items-center justify-center shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                        </svg>
                                    </span>
                                </div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-3 text-center bg-gradient-to-br from-[#F5EEE4] to-[#FAF7F1] pointer-events-none">
                                    <span class="text-xl font-bold text-[#A85F3D] mb-1">س</span>
                                    @if($item->title)
                                        <span class="text-[11px] font-bold text-[#3B3029] line-clamp-2">{{ $item->title }}</span>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
