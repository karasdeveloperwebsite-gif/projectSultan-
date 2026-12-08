@props(['reviews' => collect()])

@php
    $locale = current_locale();
    $reviews = $reviews instanceof \Illuminate\Support\Collection ? $reviews : collect($reviews);
    $videoService = app(\App\Services\VideoService::class);
@endphp

@if($reviews->isNotEmpty())
<section x-data="{
            openReviewMedia(detail) {
                if (window.openSultanMediaModal) {
                    window.openSultanMediaModal(detail);
                } else {
                    $dispatch('open-media-modal', detail);
                }
            }
         }"
         class="py-16 sm:py-24 bg-[#FAF7F1] border-t border-[#E9DDCC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div data-motion="reveal" class="text-center max-w-3xl mx-auto mb-12 sm:mb-14 space-y-3">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#E9DDCC]/70 text-[#A85F3D] border border-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#7C8A72]"></span>
                <span>{{ $locale === 'ar' ? 'آراء عملائنا' : 'Customer Reviews' }}</span>
            </div>

            <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight leading-snug">
                {{ $locale === 'ar' ? 'ثقة عملائنا… حكايات تستحق أن تُروى' : "Our Customers' Trust — Stories Worth Sharing" }}
            </h2>

            <p class="text-sm sm:text-base text-[#625349] leading-relaxed">
                {{ $locale === 'ar'
                    ? 'نعتز بثقة عملائنا وتجاربهم مع سلطان الأقمشة. اكتشف آراء وتجارب حقيقية تعكس علاقتنا بعملائنا واهتمامنا بتقديم تجربة مميزة.'
                    : "We value our customers' trust and their experiences with Sultan Fabrics. Discover genuine feedback and stories that reflect our commitment to a distinctive customer experience." }}
            </p>
        </div>

        {{-- Responsive Curated Customer Stories Grid --}}
        <div data-motion="stagger-group" class="grid grid-cols-1 items-start gap-5 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
            @foreach($reviews as $review)
                @php
                    $isVideo = $review->isVideo();
                    $videoUrl = $isVideo ? $review->resolved_video_url : null;
                    $detectedVideoType = $videoUrl ? ($videoService->detectType($videoUrl) ?? 'external') : null;
                    $embedUrl = ($videoUrl && in_array($detectedVideoType, ['youtube', 'vimeo'], true))
                        ? $videoService->getEmbedUrl($videoUrl, autoplay: true)
                        : null;
                    $mimeType = $videoUrl ? $videoService->getMimeType($videoUrl) : 'video/mp4';
                    $posterUrl = $isVideo ? $review->poster_url : null;
                    $screenshotUrl = !$isVideo ? $review->screenshot_url : null;
                    $title = $review->customer_name ?: ($review->platform_label ?: ($locale === 'ar' ? 'تجربة عميل' : 'Customer Story'));
                    $desc = $review->description;
                    $hasFooter = !empty($review->customer_name) || !empty($desc);
                    $isLead = $loop->first;

                    $payload = [
                        'type' => ($isVideo && $videoUrl) ? 'video' : 'image',
                        'videoType' => $detectedVideoType ?? 'direct',
                        'url' => ($isVideo && $videoUrl) ? $videoUrl : $screenshotUrl,
                        'embedUrl' => $embedUrl,
                        'mimeType' => $mimeType,
                        'title' => $title,
                        'description' => $desc ?: '',
                        'sourceUrl' => $review->source_url ?: '',
                        'platformLabel' => $review->platform_label ?: '',
                        'portrait' => false,
                    ];
                @endphp

                <article
                    data-motion="stagger-item"
                    x-data="{
                        isPortrait: {{ $isVideo ? 'true' : 'false' }},
                        mediaFailed: false,
                        payload: {{ Js::from($payload) }},
                        launch() {
                            this.payload.portrait = this.isPortrait;
                            openReviewMedia(this.payload);
                        }
                    }"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-[#E2D5C4] bg-white shadow-xs transition duration-300 hover:border-[#C5A46D] hover:shadow-xl {{ $isLead ? 'sm:col-span-2' : '' }}"
                >
                    @if($isVideo && $videoUrl)
                        {{-- VIDEO REVIEW CARD (Supports Poster Image, Live Video Frame, & Portrait/Landscape Detection) --}}
                        <button type="button"
                                @click="launch()"
                                :class="isPortrait ? 'aspect-[9/16] max-h-[440px]' : '{{ $isLead ? 'aspect-video' : 'aspect-[4/5]' }}'"
                                class="relative w-full bg-[#2B231D] overflow-hidden text-start focus:outline-none focus:ring-2 focus:ring-[#A85F3D]">
                            @if($posterUrl)
                                <img src="{{ $posterUrl }}"
                                     alt="{{ $title }}"
                                     loading="lazy"
                                     x-on:load="isPortrait = ($el.naturalHeight >= $el.naturalWidth)"
                                     x-on:error="mediaFailed = true"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            @elseif($detectedVideoType === 'direct')
                                <video src="{{ $videoUrl }}#t=0.5"
                                       preload="metadata"
                                       muted
                                       playsinline
                                       x-on:loadedmetadata="isPortrait = ($el.videoHeight >= $el.videoWidth)"
                                       x-on:error="mediaFailed = true"
                                       class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 pointer-events-none">
                                </video>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#1A1410] flex flex-col items-center justify-center p-6 text-center">
                                    <span class="text-xs font-bold text-[#E9DDCC]/75">{{ $review->platform_label ?: ($locale === 'ar' ? 'قصة عميل' : 'Customer Story') }}</span>
                                </div>
                            @endif

                            {{-- Fallback if video thumbnail fails --}}
                            <div x-show="mediaFailed" x-cloak class="absolute inset-0 bg-[#2B231D] flex flex-col items-center justify-center p-4 text-center">
                                <span class="text-xs font-semibold text-[#E9DDCC]">{{ $title }}</span>
                            </div>

                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent pointer-events-none"></div>

                            {{-- Type & Platform Badges --}}
                            <div class="absolute top-3.5 start-3.5 end-3.5 flex items-center justify-between gap-2 pointer-events-none">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#A85F3D] text-white text-[10px] font-bold uppercase tracking-wider shadow-xs">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                    <span>{{ $locale === 'ar' ? 'فيديو' : 'Video' }}</span>
                                </span>
                                @if($review->platform_label)
                                    <span class="px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-sm text-[#FAF7F1] text-[10px] font-bold border border-white/15">
                                        {{ $review->platform_label }}
                                    </span>
                                @endif
                            </div>

                            {{-- Play Button --}}
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <span class="w-14 h-14 rounded-full bg-[#A85F3D]/95 group-hover:bg-[#A85F3D] group-hover:scale-110 text-white flex items-center justify-center shadow-xl border-2 border-white/50 transition-all duration-300">
                                    <svg class="w-6 h-6 ms-0.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </div>
                        </button>
                    @elseif(!$isVideo && $screenshotUrl)
                        {{-- SCREENSHOT REVIEW CARD (Preserves full screenshot readability without cropping) --}}
                        <button type="button"
                                @click="launch()"
                                class="relative flex w-full items-center justify-center overflow-hidden bg-[#F5EEE4]/55 p-3 {{ $isLead ? 'aspect-video' : 'aspect-[4/5]' }} focus:outline-none focus:ring-2 focus:ring-[#A85F3D]">
                            <img src="{{ $screenshotUrl }}"
                                 alt="{{ $title }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                 class="max-w-full max-h-full w-auto h-auto object-contain rounded-xl shadow-xs group-hover:scale-[1.03] transition-transform duration-500">

                            {{-- Type & Platform Badges --}}
                            <div class="absolute top-3.5 start-3.5 end-3.5 flex items-center justify-between gap-2 pointer-events-none">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#7C8A72] text-white text-[10px] font-bold uppercase tracking-wider shadow-xs">
                                    <span>{{ $locale === 'ar' ? 'توثيق رأي' : 'Review' }}</span>
                                </span>
                                @if($review->platform_label)
                                    <span class="px-2.5 py-1 rounded-full bg-[#3B3029]/85 text-[#FAF7F1] text-[10px] font-bold">
                                        {{ $review->platform_label }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    @else
                        <div class="aspect-[4/5] bg-[#E9DDCC]/40 flex items-center justify-center text-[#625349] text-xs font-semibold">
                            {{ $locale === 'ar' ? 'تجربة عميل' : 'Customer Story' }}
                        </div>
                    @endif

                    {{-- Card Footer (Rendered ONLY when customer name or description exists — no empty white bar) --}}
                    @if($hasFooter)
                        <div class="p-4 sm:p-5 text-start space-y-1.5 border-t border-[#EFE6D9] bg-white">
                            @if($review->customer_name)
                                <h3 class="text-sm font-bold text-[#3B3029] line-clamp-1">
                                    {{ $review->customer_name }}
                                </h3>
                            @endif
                            @if($desc)
                                <p class="text-xs text-[#625349] leading-relaxed line-clamp-2">
                                    {{ $desc }}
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
