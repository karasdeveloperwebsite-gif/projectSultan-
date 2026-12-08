@props(['section', 'data'])

@php
    $locale = current_locale();
    $gallery = $data['gallery'] ?? collect();
    $title = $section?->title ?: __('frontend.gallery_title');
    $subtitle = $section?->subtitle ?: __('frontend.gallery_subtitle');
    $siteName = \App\Models\Setting::get('site_name', $locale === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $videoService = app(\App\Services\VideoService::class);
@endphp

@if($gallery->isNotEmpty())
    <section class="py-16 md:py-24 bg-white border-b border-[#E9DDCC]/80"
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
            <div data-motion="reveal" class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 sm:mb-12 gap-4 border-b border-[#E9DDCC]/60 pb-6">
                <div class="max-w-xl text-start space-y-2">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-px bg-[#C5A46D]"></span>
                        <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider">
                            {{ __('frontend.gallery_eyebrow') }}
                        </span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.gallery.index') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#3B3029] hover:text-[#A85F3D] border-b border-[#C5A46D] pb-1 transition-colors group shrink-0">
                    <span>{{ __('frontend.showroom_gallery') }}</span>
                    <x-ui.icon name="chevron-right" class="w-4 h-4 text-[#C5A46D] rtl:rotate-180 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition-transform" />
                </a>
            </div>

            {{-- YouTube / Reels-Inspired Editorial Media Grid --}}
            <div data-motion="stagger-group" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-start">
                @foreach($gallery as $index => $item)
                    @php
                        $isVideo = $item->is_video;
                        $itemTitle = $item->title ?: $siteName;
                        $itemDesc = $item->description ?: '';
                        $itemUrl = $isVideo ? $item->video_url : $item->image_url;
                        $detectedVideoType = $isVideo ? ($videoService->detectType($itemUrl) ?? 'external') : null;
                        $itemEmbed = ($isVideo && in_array($detectedVideoType, ['youtube', 'vimeo'], true))
                            ? $videoService->getEmbedUrl($itemUrl, autoplay: true)
                            : null;
                        $itemThumb = $item->thumbnail_url;
                        $itemMime = $item->video_mime_type;
                        $badgeLabel = match($detectedVideoType) {
                            'youtube' => 'YouTube',
                            'vimeo' => 'Vimeo',
                            'direct' => $locale === 'ar' ? 'فيديو' : 'Video',
                            'external' => $locale === 'ar' ? 'رابط فيديو' : 'Video Link',
                            default => $locale === 'ar' ? 'صورة' : 'Photo',
                        };
                        $payload = [
                            'type' => $isVideo ? 'video' : 'image',
                            'videoType' => $detectedVideoType ?? 'direct',
                            'url' => $itemUrl,
                            'embedUrl' => $itemEmbed,
                            'mimeType' => $itemMime,
                            'title' => $itemTitle,
                            'description' => $itemDesc,
                            'platformLabel' => $badgeLabel,
                            'portrait' => false,
                        ];
                    @endphp

                    <article
                        data-motion="stagger-item"
                        x-data="{
                            isPortrait: false,
                            mediaFailed: false,
                            payload: {{ Js::from($payload) }},
                            launch() {
                                this.payload.portrait = this.isPortrait;
                                openMedia(this.payload);
                            }
                        }"
                        class="group bg-[#FAF7F1] rounded-2xl border border-[#E9DDCC] hover:border-[#C5A46D] overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col"
                    >
                        <button
                            type="button"
                            @click="launch()"
                            class="relative w-full overflow-hidden bg-[#2B231D] text-start focus:outline-none focus:ring-2 focus:ring-[#A85F3D]"
                            :class="isPortrait ? 'aspect-[9/16] max-h-[460px]' : '{{ $isVideo ? 'aspect-video' : 'aspect-[4/3]' }}'"
                        >
                            @if($isVideo)
                                @if(!empty($itemThumb))
                                    <img src="{{ $itemThumb }}"
                                         alt="{{ $itemTitle }}"
                                         loading="lazy"
                                         x-on:load="if ($el.naturalHeight > $el.naturalWidth) isPortrait = true"
                                         x-on:error="mediaFailed = true"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                                @elseif($detectedVideoType === 'direct' && !empty($itemUrl))
                                    <video src="{{ $itemUrl }}#t=0.5"
                                           preload="metadata"
                                           muted
                                           playsinline
                                           x-on:loadedmetadata="if ($el.videoHeight > $el.videoWidth) isPortrait = true"
                                           x-on:error="mediaFailed = true"
                                           class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 pointer-events-none">
                                    </video>
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#242820] flex items-center justify-center">
                                        <span class="text-xs font-bold text-[#E9DDCC]/60">{{ $badgeLabel }}</span>
                                    </div>
                                @endif

                                {{-- Fallback if video thumbnail fails --}}
                                <div x-show="mediaFailed" x-cloak class="absolute inset-0 bg-[#2B231D] flex flex-col items-center justify-center p-4 text-center">
                                    <span class="text-sm font-bold text-[#E9DDCC]">{{ $itemTitle }}</span>
                                </div>

                                {{-- Scrim & Play Button --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent pointer-events-none"></div>

                                <div class="absolute top-3 start-3 end-3 flex items-center justify-between gap-2 pointer-events-none">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#2B231D]/85 backdrop-blur-xs text-[#FAF7F1] border border-white/15">
                                        <svg class="w-2.5 h-2.5 text-[#A85F3D]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                        <span x-text="isPortrait ? '{{ $locale === 'ar' ? 'ريلز' : 'Reel' }}' : '{{ $badgeLabel }}'"></span>
                                    </span>
                                </div>

                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="w-14 h-14 rounded-full bg-[#A85F3D]/95 group-hover:bg-[#A85F3D] group-hover:scale-110 text-white flex items-center justify-center shadow-xl border-2 border-white/50 transition-all duration-300">
                                        <svg class="w-6 h-6 ms-0.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                </div>
                            @else
                                @if(!empty($itemUrl))
                                    <img src="{{ $itemUrl }}"
                                         alt="{{ $itemTitle }}"
                                         loading="lazy"
                                         x-on:load="if ($el.naturalHeight > $el.naturalWidth * 1.15) isPortrait = true"
                                         onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                    <span class="absolute top-3 end-3 w-8 h-8 rounded-full bg-white/90 text-[#3B3029] flex items-center justify-center shadow-sm opacity-0 group-hover:opacity-100 transition-opacity">
                                        <x-ui.icon name="eye" class="w-4 h-4" />
                                    </span>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-[#F5EEE4] to-[#FAF7F1]">
                                        <span class="text-2xl font-bold text-[#A85F3D] mb-1">س</span>
                                    </div>
                                @endif
                            @endif
                        </button>

                        {{-- Clean Editorial Caption Bar (only when title or description exists) --}}
                        @if($item->title || $item->description)
                            <div class="p-4 text-start space-y-1 bg-white border-t border-[#EFE6D9]">
                                @if($item->title)
                                    <h3 class="text-sm font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition-colors line-clamp-1">
                                        {{ $item->title }}
                                    </h3>
                                @endif
                                @if($item->description)
                                    <p class="text-xs text-[#625349] line-clamp-2 leading-relaxed">
                                        {{ $item->description }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
