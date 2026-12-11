@props(['section' => null, 'data' => []])

@php
    $sliders = $data['sliders'] ?? collect();
    $autoplay = $data['autoplay'] ?? true;
    $intervalMs = (int) ($data['interval_ms'] ?? 7000);
    if ($intervalMs < 4000) $intervalMs = 7000;
    $variant = $data['variant'] ?? 'hero';
    $showFallback = $data['show_fallback'] ?? ($variant === 'hero');
    $isPageVariant = $variant === 'page';
    $firstLayout = $sliders->first()?->display_layout ?? \App\Models\Slider::LAYOUT_DEFAULT;
    $effectiveLayout = $firstLayout !== \App\Models\Slider::LAYOUT_DEFAULT
        ? $firstLayout
        : ($isPageVariant ? \App\Models\Slider::LAYOUT_BANNER_1440_490 : \App\Models\Slider::LAYOUT_HERO_FULLSCREEN);

    $containerClasses = match ($effectiveLayout) {
        \App\Models\Slider::LAYOUT_BANNER_1440_490 => 'relative w-full aspect-[16/9] sm:aspect-[21/9] lg:aspect-[1440/490] min-h-[240px] sm:min-h-[320px] max-h-[520px]',
        \App\Models\Slider::LAYOUT_COMPACT => 'relative w-full h-[240px] sm:h-[300px] lg:h-[340px]',
        default => 'sultan-hero-container relative w-full h-[380px] sm:h-[460px] lg:h-[540px] xl:h-[580px]',
    };

    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($sliders->isNotEmpty())
    {{-- ========================================================================= --}}
    {{-- CINEMATIC HERO / PAGE SLIDER — KEN BURNS ZOOM & LUXURY SIZING             --}}
    {{-- ========================================================================= --}}
    <section x-data="{
                activeSlide: 0,
                prevSlideIndex: null,
                totalSlides: {{ $sliders->count() }},
                intervalMs: {{ $intervalMs }},
                timer: null,
                isTransitioning: false,
                touchStartX: 0,

                init() {
                    this.startAutoplay();
                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden) {
                            this.stopAutoplay();
                        } else {
                            this.startAutoplay();
                        }
                    });
                },
                startAutoplay() {
                    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        return;
                    }
                    if ({{ $autoplay ? 'true' : 'false' }} && this.totalSlides > 1) {
                        this.stopAutoplay();
                        this.timer = setInterval(() => {
                            this.nextSlide();
                        }, this.intervalMs);
                    }
                },
                stopAutoplay() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                resetTimer() {
                    this.stopAutoplay();
                    this.startAutoplay();
                },
                goToSlide(index) {
                    if (this.isTransitioning || this.activeSlide === index) return;
                    this.isTransitioning = true;
                    this.prevSlideIndex = this.activeSlide;
                    this.activeSlide = index;
                    this.resetTimer();
                    setTimeout(() => {
                        this.prevSlideIndex = null;
                        this.isTransitioning = false;
                    }, 1000);
                },
                nextSlide() {
                    if (this.isTransitioning) return;
                    this.isTransitioning = true;
                    this.prevSlideIndex = this.activeSlide;
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    this.resetTimer();
                    setTimeout(() => {
                        this.prevSlideIndex = null;
                        this.isTransitioning = false;
                    }, 1000);
                },
                prevSlide() {
                    if (this.isTransitioning) return;
                    this.isTransitioning = true;
                    this.prevSlideIndex = this.activeSlide;
                    this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    this.resetTimer();
                    setTimeout(() => {
                        this.prevSlideIndex = null;
                        this.isTransitioning = false;
                    }, 1000);
                },
                handleTouchStart(e) {
                    this.touchStartX = e.touches[0].clientX;
                },
                handleTouchEnd(e) {
                    let diff = this.touchStartX - e.changedTouches[0].clientX;
                    if (Math.abs(diff) > 40) {
                        {{ current_locale() === 'ar' ? 'diff < 0 ? this.nextSlide() : this.prevSlide()' : 'diff > 0 ? this.nextSlide() : this.prevSlide()' }};
                    }
                }
             }"
             @mouseenter="stopAutoplay()"
             @mouseleave="startAutoplay()"
             @touchstart.passive="handleTouchStart($event)"
             @touchend.passive="handleTouchEnd($event)"
             @keydown.left.prevent="{{ current_locale() === 'ar' ? 'nextSlide()' : 'prevSlide()' }}"
             @keydown.right.prevent="{{ current_locale() === 'ar' ? 'prevSlide()' : 'nextSlide()' }}"
             role="region"
             aria-roledescription="carousel"
             aria-label="{{ $siteName }}"
             tabindex="0"
             class="relative w-full max-w-full overflow-hidden bg-[#1A1410] text-white select-none border-b border-[#E9DDCC]/60 isolate focus:outline-none">

        {{-- Scoped Styles for Guaranteed Ken Burns Zoom Performance & Full Screen Viewport Fit --}}
        <style>
            @keyframes heroKenBurnsIn {
                0% { transform: scale(1.00); }
                100% { transform: scale(1.08); }
            }
            @keyframes heroKenBurnsInAlt {
                0% { transform: scale(1.00); }
                100% { transform: scale(1.08); }
            }
            .sultan-hero-container {
                height: 380px;
            }
            @media (min-width: 640px) {
                .sultan-hero-container {
                    height: 460px;
                }
            }
            @media (min-width: 1024px) {
                .sultan-hero-container {
                    height: 540px;
                }
            }
            @media (min-width: 1280px) {
                .sultan-hero-container {
                    height: 580px;
                }
            }
            .sultan-hero-img {
                transform: scale(1.00);
                transition: transform 1.2s cubic-bezier(0.25, 1, 0.5, 1);
                will-change: transform;
                transform-origin: center center;
            }
            .slide-active .sultan-hero-img {
                animation: heroKenBurnsIn {{ $intervalMs + 500 }}ms cubic-bezier(0.25, 1, 0.5, 1) forwards;
            }
            .slide-active.slide-alt .sultan-hero-img {
                animation: heroKenBurnsInAlt {{ $intervalMs + 500 }}ms cubic-bezier(0.25, 1, 0.5, 1) forwards;
            }
            @media (prefers-reduced-motion: reduce) {
                .sultan-hero-img,
                .slide-active .sultan-hero-img,
                .slide-active.slide-alt .sultan-hero-img {
                    animation: none !important;
                    transition: none !important;
                    transform: none !important;
                }
            }
        </style>

        {{-- Full Screen or Page-Banner Responsive Hero Sizing Container (1440x490 desktop reference for page banners) --}}
        <div class="{{ $containerClasses }} overflow-hidden">
            @foreach($sliders as $index => $slider)
                @php
                    $hasDedicatedDesc = !empty($slider->description_ar) || !empty($slider->description_en);
                    $descriptionText = $slider->description;
                    $hasContent = !empty($slider->title) || !empty($descriptionText) || !empty($slider->button_text);
                    $isAlt = $index % 2 === 1;
                    $sliderImageUrl = $slider->image_url;
                    if (request()->routeIs('frontend.about') && $slider->primaryImage?->source === 'local' && $slider->primaryImage?->path) {
                        $diskUrl = \Illuminate\Support\Facades\Storage::disk($slider->primaryImage->disk ?: 'public')->url($slider->primaryImage->path);
                        $sliderImageUrl = parse_url($diskUrl, PHP_URL_PATH) ?: $diskUrl;
                    }
                @endphp

                <div x-show="activeSlide === {{ $index }}"
                     x-transition:enter="transition-opacity duration-1000 ease-out"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-1000 ease-in"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 w-full h-full"
                     :class="{
                         'slide-active': activeSlide === {{ $index }},
                         'slide-alt': {{ $isAlt ? 'true' : 'false' }}
                     }"
                     style="{{ $index === 0 ? '' : 'display: none;' }}">

                    {{-- 1. Image Background Layer with Ken Burns Zoom In Animation --}}
                    @php
                        $objectPos = $slider->object_position ?? 'center center';
                    @endphp
                    <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none select-none"
                         @if($index === 0) data-motion="hero-image" @endif>
                        @if($sliderImageUrl)
                            <img src="{{ $sliderImageUrl }}"
                                 alt="{{ $slider->title ?? $siteName }}"
                                 style="object-position: {{ $objectPos }};"
                                 class="sultan-hero-img w-full h-full object-cover select-none"
                                 loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                        @else
                            {{-- Luxury Fabric Texture Fallback --}}
                            <div class="sultan-hero-img w-full h-full bg-gradient-to-br from-[#2B231D] via-[#3B3029] to-[#1C1613]"></div>
                        @endif
                    </div>

                    {{-- 2. Very Subtle Overlay (0.08 Base Veil — Preserves Vibrant Fabric Colors) --}}
                    <div class="absolute inset-0 bg-black/[0.08] pointer-events-none"></div>

                    {{-- Soft Directional Text-Support Gradient ONLY when HTML text exists --}}
                    @if($hasContent)
                        <div class="absolute inset-0 pointer-events-none
                                    rtl:bg-gradient-to-l rtl:from-black/35 rtl:via-black/15 rtl:to-transparent
                                    ltr:bg-gradient-to-r ltr:from-black/35 ltr:via-black/15 ltr:to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>
                    @endif

                    {{-- 3. Slide Content Layer (Stable, Never Scales or Jitters) --}}
                    @if($hasContent)
                        <div class="relative z-10 w-full h-full flex items-center pointer-events-none">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6 sm:py-10">
                                <div @if($index === 0) data-motion="hero-content" @endif
                                     class="max-w-2xl space-y-3.5 sm:space-y-4 text-start pointer-events-auto">

                                    {{-- Brand Identity Tag --}}
                                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-black/30 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold tracking-wider shadow-sm">
                                        <span class="w-2 h-2 rounded-full bg-[#A85F3D] animate-pulse"></span>
                                        <span class="font-bold text-white">{{ $siteName }}</span>
                                    </div>

                                    {{-- Main Headline from Backend --}}
                                    @if(!empty($slider->title))
                                        @if($isPageVariant)
                                            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-[#FAF7F1] leading-[1.2] tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.7)]">
                                                {{ $slider->title }}
                                            </h2>
                                        @else
                                            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.2] tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.7)]">
                                                {{ $slider->title }}
                                            </h1>
                                        @endif
                                    @endif

                                    {{-- Subtitle if distinct description also exists --}}
                                    @if($hasDedicatedDesc && !empty($slider->subtitle))
                                        <p class="text-xs sm:text-sm uppercase tracking-widest text-[#E9DDCC] font-bold drop-shadow-[0_1px_6px_rgba(0,0,0,0.6)]">
                                            {{ $slider->subtitle }}
                                        </p>
                                    @endif

                                    {{-- Description / Subtitle from Backend --}}
                                    @if(!empty($descriptionText))
                                        <p class="text-sm sm:text-base lg:text-lg text-[#FAF7F1]/95 leading-relaxed max-w-xl font-normal drop-shadow-[0_1px_8px_rgba(0,0,0,0.6)]">
                                            {{ $descriptionText }}
                                        </p>
                                    @endif

                                    {{-- Action Button from Backend --}}
                                    @if(!empty($slider->button_text))
                                        <div class="pt-2">
                                            <a href="{{ $slider->button_url ?: route('frontend.products.index') }}"
                                               class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                                                <span>{{ $slider->button_text }}</span>
                                                <span class="rtl:rotate-180">&rarr;</span>
                                            </a>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>

        {{-- Minimal & Refined Navigation Arrows (Circular Glassmorphism) --}}
        @if($sliders->count() > 1)
            <button type="button"
                    @click="prevSlide()"
                    :disabled="isTransitioning"
                    class="absolute start-3 sm:start-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/25 hover:bg-[#A85F3D] hover:border-[#A85F3D] text-white/90 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 shadow-lg group focus:outline-none focus:ring-2 focus:ring-[#A85F3D]/50 active:scale-95"
                    aria-label="Previous Slide">
                <svg class="w-5 h-5 rtl:rotate-180 transform group-hover:-translate-x-0.5 rtl:group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                    @click="nextSlide()"
                    :disabled="isTransitioning"
                    class="absolute end-3 sm:end-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/25 hover:bg-[#A85F3D] hover:border-[#A85F3D] text-white/90 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 shadow-lg group focus:outline-none focus:ring-2 focus:ring-[#A85F3D]/50 active:scale-95"
                    aria-label="Next Slide">
                <svg class="w-5 h-5 rtl:rotate-180 transform group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        {{-- Refined Slide Indicators (Modern Capsule with Expansion) --}}
        @if($sliders->count() > 1)
            <div class="absolute bottom-5 sm:bottom-7 inset-x-0 flex justify-center z-20 pointer-events-none">
                <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-black/30 backdrop-blur-md border border-white/15 shadow-md pointer-events-auto">
                    @foreach($sliders as $idx => $s)
                        <button type="button"
                                @click="goToSlide({{ $idx }})"
                                :class="activeSlide === {{ $idx }} ? 'bg-[#A85F3D] w-8' : 'bg-white/40 hover:bg-white/80 w-2.5'"
                                :aria-current="activeSlide === {{ $idx }} ? 'true' : 'false'"
                                class="h-1.5 rounded-full transition-all duration-400 focus:outline-none focus:ring-1 focus:ring-white/50"
                                aria-label="Slide {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Subtle Hairline Progress Indicator at Bottom --}}
        @if($sliders->count() > 1 && $autoplay)
            <div class="absolute bottom-0 inset-x-0 h-0.5 bg-white/10 z-20 overflow-hidden pointer-events-none">
                <div class="h-full bg-[#A85F3D] transition-all"
                     :style="'width: ' + ((activeSlide + 1) / totalSlides * 100) + '%; transition: width 0.6s cubic-bezier(0.25, 1, 0.5, 1);'"></div>
            </div>
        @endif

    </section>
@elseif($showFallback)
    {{-- ========================================================================= --}}
    {{-- EDITORIAL FALLBACK HERO BANNER (WHEN ZERO SLIDERS IN DATABASE)           --}}
    {{-- ========================================================================= --}}
    <section class="relative w-full max-w-full overflow-hidden bg-[#1A1410] text-white select-none border-b border-[#E9DDCC]/60 isolate">
        <style>
            @keyframes fallbackKenBurns {
                0% { transform: scale(1.00); }
                100% { transform: scale(1.10); }
            }
            .sultan-fallback-container {
                height: 380px;
            }
            @media (min-width: 640px) {
                .sultan-fallback-container {
                    height: 460px;
                }
            }
            @media (min-width: 1024px) {
                .sultan-fallback-container {
                    height: 540px;
                }
            }
            @media (min-width: 1280px) {
                .sultan-fallback-container {
                    height: 580px;
                }
            }
            .sultan-fallback-img {
                animation: fallbackKenBurns 12s cubic-bezier(0.25, 1, 0.5, 1) infinite alternate;
                will-change: transform;
                transform-origin: center center;
            }
            @media (prefers-reduced-motion: reduce) {
                .sultan-fallback-img {
                    animation: none !important;
                    transform: none !important;
                }
            }
        </style>

        <div class="sultan-fallback-container relative w-full h-[380px] sm:h-[460px] lg:h-[540px] xl:h-[580px] overflow-hidden flex items-center">
            {{-- Image Layer with Slow Ken Burns Animation --}}
            <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none select-none" data-motion="hero-image">
                <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1600&auto=format&fit=crop&q=85"
                     alt="{{ $siteName }}"
                     class="sultan-fallback-img w-full h-full object-cover object-center select-none"
                     loading="eager">
            </div>

            {{-- Subtle Overlay --}}
            <div class="absolute inset-0 bg-black/[0.10] pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none
                        rtl:bg-gradient-to-l rtl:from-black/40 rtl:via-black/15 rtl:to-transparent
                        ltr:bg-gradient-to-r ltr:from-black/40 ltr:via-black/15 ltr:to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>

            {{-- Fallback Content --}}
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12">
                <div class="max-w-2xl space-y-4 sm:space-y-5 text-start">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-black/30 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                        <span class="text-white font-bold">{{ $siteName }}</span>
                        <span class="opacity-60">&bull;</span>
                        <span>{{ __('frontend.hero_badge') }}</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.2] tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.7)]">
                        {{ __('frontend.hero_headline_1') }} <br class="hidden sm:inline">
                        <span class="text-[#E9DDCC]">{{ __('frontend.hero_headline_2') }}</span>
                    </h1>

                    <p class="text-sm sm:text-base lg:text-lg text-[#FAF7F1]/95 leading-relaxed max-w-xl font-normal drop-shadow-[0_1px_8px_rgba(0,0,0,0.6)]">
                        {{ __('frontend.hero_subheadline') }}
                    </p>

                    <div class="pt-2">
                        <a href="{{ route('frontend.products.index') }}"
                           class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                            <span>{{ __('frontend.explore_fabrics') }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
