@props(['reviews' => collect()])

@php
    $locale = current_locale();
    $reviews = $reviews instanceof \Illuminate\Support\Collection ? $reviews : collect($reviews);
@endphp

@if($reviews->isNotEmpty())
<section x-data="{
            videoModalOpen: false,
            videoSrc: '',
            videoEmbedUrl: '',
            videoTitle: '',
            videoDescription: '',
            imageModalOpen: false,
            imageSrc: '',
            imageTitle: '',
            imageDescription: '',
            imageSourceUrl: '',

            openVideo(src, embedUrl, title, description) {
                this.videoSrc = src || '';
                this.videoEmbedUrl = embedUrl || '';
                this.videoTitle = title || '';
                this.videoDescription = description || '';
                this.videoModalOpen = true;
                document.body.style.overflow = 'hidden';
            },
            closeVideo() {
                this.videoModalOpen = false;
                if (this.$refs.reviewVideoPlayer) {
                    this.$refs.reviewVideoPlayer.pause();
                    this.$refs.reviewVideoPlayer.currentTime = 0;
                }
                this.videoSrc = '';
                this.videoEmbedUrl = '';
                document.body.style.overflow = '';
            },
            openImage(src, title, description, sourceUrl) {
                this.imageSrc = src || '';
                this.imageTitle = title || '';
                this.imageDescription = description || '';
                this.imageSourceUrl = sourceUrl || '';
                this.imageModalOpen = true;
                document.body.style.overflow = 'hidden';
            },
            closeImage() {
                this.imageModalOpen = false;
                this.imageSrc = '';
                document.body.style.overflow = '';
            },
            closeAll() {
                if (this.videoModalOpen) this.closeVideo();
                if (this.imageModalOpen) this.closeImage();
            }
         }"
         @keydown.escape.window="closeAll()"
         class="py-16 sm:py-24 bg-[#FAF7F1] border-t border-[#E9DDCC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16 space-y-3">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#E9DDCC]/70 text-[#A85F3D] border border-[#E9DDCC] text-xs font-bold uppercase tracking-widest">
                <span class="w-1.5 h-1.5 rounded-full bg-[#7C8A72]"></span>
                <span>{{ $locale === 'ar' ? 'آراء عملائنا' : 'Customer Reviews' }}</span>
            </div>

            <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight leading-snug">
                {{ $locale === 'ar' ? 'ثقة عملائنا… حكايات تستحق أن تُروى' : "Our Customers' Trust — Stories Worth Sharing" }}
            </h2>

            <p class="text-sm sm:text-base text-[#3B3029]/75 leading-relaxed">
                {{ $locale === 'ar'
                    ? 'نعتز بثقة عملائنا وتجاربهم مع سلطان الأقمشة. اكتشف آراء وتجارب حقيقية تعكس علاقتنا بعملائنا واهتمامنا بتقديم تجربة مميزة.'
                    : "We value our customers' trust and their experiences with Sultan Fabrics. Discover genuine feedback and stories that reflect our commitment to a distinctive customer experience." }}
            </p>
        </div>

        {{-- Responsive Curated Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($reviews as $review)
                @php
                    $isVideo = $review->isVideo();
                    $videoUrl = $isVideo ? $review->resolved_video_url : null;
                    $embedUrl = $videoUrl ? app(\App\Services\VideoService::class)->getEmbedUrl($videoUrl, autoplay: false) : null;
                    $directVideoUrl = ($videoUrl && !$embedUrl) ? $videoUrl : null;
                    $posterUrl = $isVideo ? $review->poster_url : null;
                    $screenshotUrl = !$isVideo ? $review->screenshot_url : null;
                    $title = $review->customer_name ?: ($review->platform_label ?: ($locale === 'ar' ? 'عميل سلطان الأقمشة' : 'Sultan Fabrics Client'));
                    $desc = $review->description;
                @endphp

                <article class="group bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden shadow-xs hover:shadow-xl hover:border-[#A85F3D]/50 transition-all duration-300 flex flex-col">
                    @if($isVideo && $videoUrl)
                        {{-- VIDEO REVIEW CARD --}}
                        <button type="button"
                                @click="openVideo(@js($directVideoUrl), @js($embedUrl), @js($title), @js($desc))"
                                class="relative aspect-[4/5] w-full bg-[#3B3029] overflow-hidden text-start focus:outline-none focus:ring-2 focus:ring-[#A85F3D]">
                            @if($posterUrl)
                                <img src="{{ $posterUrl }}"
                                     alt="{{ $title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#1A1410] flex items-center justify-center">
                                    <span class="text-4xl text-[#E9DDCC]/25 font-black">▶</span>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>

                            {{-- Type & Platform Badges --}}
                            <div class="absolute top-3.5 start-3.5 end-3.5 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#A85F3D] text-white text-[10px] font-bold uppercase tracking-wider shadow-xs">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>{{ $locale === 'ar' ? 'فيديو' : 'Video' }}</span>
                                </span>
                                @if($review->platform_label)
                                    <span class="px-2.5 py-1 rounded-full bg-black/50 backdrop-blur-sm text-[#FAF7F1] text-[10px] font-bold border border-white/15">
                                        {{ $review->platform_label }}
                                    </span>
                                @endif
                            </div>

                            {{-- Play Button --}}
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="w-14 h-14 rounded-full bg-[#A85F3D]/95 group-hover:bg-[#A85F3D] group-hover:scale-110 text-white flex items-center justify-center shadow-xl border-2 border-white/40 transition-all duration-300">
                                    <svg class="w-6 h-6 ms-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </div>
                        </button>
                    @elseif(!$isVideo && $screenshotUrl)
                        {{-- SCREENSHOT REVIEW CARD (Preserves aspect ratio without cropping text) --}}
                        <button type="button"
                                @click="openImage(@js($screenshotUrl), @js($title), @js($desc), @js($review->source_url))"
                                class="relative bg-[#FAF7F1] p-3 aspect-[4/5] w-full flex items-center justify-center overflow-hidden border-b border-[#E9DDCC]/70 focus:outline-none focus:ring-2 focus:ring-[#A85F3D]">
                            <img src="{{ $screenshotUrl }}"
                                 alt="{{ $title }}"
                                 loading="lazy"
                                 class="max-w-full max-h-full w-auto h-auto object-contain rounded-xl shadow-xs group-hover:scale-[1.03] transition-transform duration-500">

                            {{-- Type & Platform Badges --}}
                            <div class="absolute top-3.5 start-3.5 end-3.5 flex items-center justify-between gap-2 pointer-events-none">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#7C8A72] text-white text-[10px] font-bold uppercase tracking-wider shadow-xs">
                                    <span>{{ $locale === 'ar' ? 'توثيق رأي' : 'Screenshot' }}</span>
                                </span>
                                @if($review->platform_label)
                                    <span class="px-2.5 py-1 rounded-full bg-[#3B3029]/85 text-[#FAF7F1] text-[10px] font-bold">
                                        {{ $review->platform_label }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    @else
                        <div class="aspect-[4/5] bg-[#E9DDCC]/40 flex items-center justify-center text-[#3B3029]/40 text-xs font-semibold">
                            {{ $locale === 'ar' ? 'تجربة عميل' : 'Customer Story' }}
                        </div>
                    @endif

                    {{-- Card Footer Content --}}
                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3 text-start">
                        <div class="space-y-1.5">
                            @if($review->customer_name)
                                <h3 class="text-sm font-bold text-[#3B3029]">{{ $review->customer_name }}</h3>
                            @endif
                            @if($desc)
                                <p class="text-xs text-[#3B3029]/75 leading-relaxed line-clamp-3">{{ $desc }}</p>
                            @endif
                        </div>

                        @if($review->source_url)
                            <div class="pt-2 border-t border-[#E9DDCC]/60">
                                <a href="{{ $review->source_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#A85F3D] hover:underline">
                                    <span>{{ $locale === 'ar' ? 'عرض المصدر' : 'View Source' }}</span>
                                    <span class="rtl:rotate-180">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{-- VIDEO PLAYER MODAL --}}
    <div x-show="videoModalOpen"
         x-cloak
         x-transition.opacity.duration.200ms
         @click.self="closeVideo()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 backdrop-blur-sm p-4"
         role="dialog"
         aria-modal="true"
         aria-label="{{ $locale === 'ar' ? 'مشغل فيديو رأي العميل' : 'Customer Review Video Player' }}">
        <div class="relative w-full max-w-3xl bg-[#1A1410] rounded-3xl overflow-hidden border border-[#E9DDCC]/20 shadow-2xl">
            <button type="button"
                    @click="closeVideo()"
                    aria-label="{{ $locale === 'ar' ? 'إغلاق' : 'Close' }}"
                    class="absolute top-3 end-3 z-20 w-10 h-10 rounded-full bg-black/60 hover:bg-[#A85F3D] text-white flex items-center justify-center transition">
                &times;
            </button>

            <div class="aspect-video w-full bg-black flex items-center justify-center">
                <template x-if="videoModalOpen && videoSrc">
                    <video x-ref="reviewVideoPlayer"
                           :src="videoSrc"
                           controls
                           playsinline
                           class="w-full h-full max-h-[75vh] object-contain"></video>
                </template>
                <template x-if="videoModalOpen && !videoSrc && videoEmbedUrl">
                    <iframe :src="videoEmbedUrl"
                            class="w-full h-full border-0"
                            allow="encrypted-media; picture-in-picture; fullscreen"
                            allowfullscreen></iframe>
                </template>
            </div>

            <div class="p-4 sm:p-5 bg-[#3B3029] text-[#FAF7F1] text-start border-t border-white/10" x-show="videoTitle || videoDescription">
                <h4 class="text-sm font-bold" x-text="videoTitle"></h4>
                <p class="text-xs text-[#E9DDCC]/80 mt-1" x-show="videoDescription" x-text="videoDescription"></p>
            </div>
        </div>
    </div>

    {{-- SCREENSHOT LIGHTBOX MODAL --}}
    <div x-show="imageModalOpen"
         x-cloak
         x-transition.opacity.duration.200ms
         @click.self="closeImage()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 backdrop-blur-sm p-4"
         role="dialog"
         aria-modal="true"
         aria-label="{{ $locale === 'ar' ? 'عرض صورة رأي العميل' : 'Customer Review Screenshot Lightbox' }}">
        <div class="relative max-w-3xl w-full bg-[#FAF7F1] rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-2xl">
            <button type="button"
                    @click="closeImage()"
                    aria-label="{{ $locale === 'ar' ? 'إغلاق' : 'Close' }}"
                    class="absolute top-3 end-3 z-20 w-10 h-10 rounded-full bg-[#3B3029] hover:bg-[#A85F3D] text-white flex items-center justify-center transition shadow-md">
                &times;
            </button>

            <div class="p-4 sm:p-6 bg-[#FAF7F1] flex items-center justify-center max-h-[78vh]">
                <template x-if="imageModalOpen && imageSrc">
                    <img :src="imageSrc" :alt="imageTitle" class="max-w-full max-h-[70vh] w-auto h-auto object-contain rounded-xl shadow-sm">
                </template>
            </div>

            <div class="px-5 py-4 bg-white border-t border-[#E9DDCC] flex items-center justify-between gap-4 text-start" x-show="imageTitle || imageDescription || imageSourceUrl">
                <div>
                    <h4 class="text-sm font-bold text-[#3B3029]" x-text="imageTitle"></h4>
                    <p class="text-xs text-[#3B3029]/75 mt-0.5" x-show="imageDescription" x-text="imageDescription"></p>
                </div>
                <template x-if="imageSourceUrl">
                    <a :href="imageSourceUrl" target="_blank" rel="noopener noreferrer"
                       class="shrink-0 px-3 py-1.5 rounded-lg bg-[#A85F3D] text-white text-xs font-bold hover:bg-[#935133] transition">
                        {{ $locale === 'ar' ? 'المصدر' : 'Source' }}
                    </a>
                </template>
            </div>
        </div>
    </div>
</section>
@endif
