@props(['section', 'data'])

@php
    $sliders = $data['sliders'] ?? collect();
    $autoplay = $data['autoplay'] ?? true;
    $intervalMs = $data['interval_ms'] ?? 6000;
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($sliders->isNotEmpty())
    {{-- ========================================================================= --}}
    {{-- 1. PREMIUM HERO SLIDER (CRYSTAL-CLEAR IMAGES, BACKEND-ONLY TEXT)           --}}
    {{-- ========================================================================= --}}
    <section x-data="{
                activeSlide: 0,
                totalSlides: {{ $sliders->count() }},
                interval: null,
                touchStartX: 0,
                startAutoPlay() {
                    if ({{ $autoplay ? 'true' : 'false' }} && this.totalSlides > 1) {
                        this.interval = setInterval(() => { this.nextSlide(); }, {{ $intervalMs }});
                    }
                },
                stopAutoPlay() {
                    if (this.interval) clearInterval(this.interval);
                },
                nextSlide() {
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                },
                prevSlide() {
                    this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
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
             x-init="startAutoPlay()"
             @mouseenter="stopAutoPlay()"
             @mouseleave="startAutoPlay()"
             @touchstart.passive="handleTouchStart($event)"
             @touchend.passive="handleTouchEnd($event)"
             class="relative overflow-hidden bg-[#1A1410] text-white select-none">

        {{-- Slides Carousel Container --}}
        <div class="relative min-h-[500px] sm:min-h-[580px] lg:min-h-[660px] xl:min-h-[720px] flex items-center">
            @foreach($sliders as $index => $slider)
                @php
                    $hasContent = !empty($slider->title) || !empty($slider->subtitle) || !empty($slider->button_text);
                @endphp
                <div x-show="activeSlide === {{ $index }}"
                     x-transition:enter="transition ease-out duration-800"
                     x-transition:enter-start="opacity-0 scale-[1.02]"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-600"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-[0.99]"
                     class="absolute inset-0 w-full h-full"
                     style="{{ $index === 0 ? '' : 'display: none;' }}">

                    {{-- Original Image Display (100% Unobscured & Crystal Clear) --}}
                    @if($slider->image_url)
                        <img src="{{ $slider->image_url }}"
                             alt="{{ $slider->title ?? $siteName }}"
                             class="w-full h-full object-cover object-center md:object-[center_20%] select-none"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}">

                        {{-- Subtle Directional Gradient ONLY when backend text actually exists --}}
                        @if($hasContent)
                            <div class="absolute inset-0 ltr:bg-gradient-to-r ltr:from-black/55 ltr:via-black/20 ltr:to-transparent rtl:bg-gradient-to-l rtl:from-black/55 rtl:via-black/20 rtl:to-transparent pointer-events-none"></div>
                            <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                        @endif
                    @else
                        {{-- Luxury Texture Fallback --}}
                        <div class="w-full h-full bg-gradient-to-br from-[#2B231D] via-[#3B3029] to-[#1C1613]"></div>
                    @endif

                    {{-- Slide Content: ONLY Rendered if Provided by Backend (No Hardcoded Fallback Text) --}}
                    @if($hasContent)
                        <div class="absolute inset-0 flex items-center pointer-events-none">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 sm:py-16">
                                <div class="max-w-2xl space-y-4 sm:space-y-5 text-start pointer-events-auto">
                                    
                                    {{-- Brand Identity Tag --}}
                                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-black/25 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold tracking-wider shadow-sm">
                                        <span class="w-2 h-2 rounded-full bg-[#A85F3D] animate-pulse"></span>
                                        <span class="font-bold text-white">{{ $siteName }}</span>
                                    </div>

                                    {{-- Main Headline from Backend --}}
                                    @if(!empty($slider->title))
                                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.2] tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.6)]">
                                            {{ $slider->title }}
                                        </h1>
                                    @endif

                                    {{-- Subtitle from Backend --}}
                                    @if(!empty($slider->subtitle))
                                        <p class="text-sm sm:text-base lg:text-lg text-[#FAF7F1]/90 leading-relaxed max-w-xl font-normal drop-shadow-[0_1px_6px_rgba(0,0,0,0.5)]">
                                            {{ $slider->subtitle }}
                                        </p>
                                    @endif

                                    {{-- Button from Backend --}}
                                    @if(!empty($slider->button_text))
                                        <div class="pt-2">
                                            <a href="{{ $slider->button_url ?: route('frontend.products.index') }}"
                                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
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

        {{-- Minimal & Subtle Slide Arrows (Hover/Glass Style) --}}
        @if($sliders->count() > 1)
            <button type="button"
                    @click="prevSlide()"
                    class="absolute start-3 sm:start-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/20 hover:bg-[#A85F3D] hover:border-[#A85F3D] text-white/80 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 shadow-md opacity-70 hover:opacity-100"
                    aria-label="Previous Slide">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                    @click="nextSlide()"
                    class="absolute end-3 sm:end-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/20 hover:bg-[#A85F3D] hover:border-[#A85F3D] text-white/80 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 shadow-md opacity-70 hover:opacity-100"
                    aria-label="Next Slide">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        {{-- Minimal Slide Indicators (Sleek Modern Lines) --}}
        @if($sliders->count() > 1)
            <div class="absolute bottom-6 sm:bottom-8 start-1/2 -translate-x-1/2 flex items-center gap-2 z-20 px-4 py-2 rounded-full bg-black/20 backdrop-blur-sm border border-white/10">
                @foreach($sliders as $idx => $s)
                    <button type="button"
                            @click="activeSlide = {{ $idx }}"
                            :class="activeSlide === {{ $idx }} ? 'bg-[#A85F3D] w-7' : 'bg-white/40 hover:bg-white/70 w-2'"
                            class="h-1.5 rounded-full transition-all duration-300"
                            aria-label="Slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </section>
@else
    {{-- ========================================================================= --}}
    {{-- 2. EDITORIAL FALLBACK HERO BANNER (WHEN ZERO SLIDERS IN DATABASE)         --}}
    {{-- ========================================================================= --}}
    <section class="relative overflow-hidden min-h-[500px] sm:min-h-[580px] lg:min-h-[640px] flex items-center bg-[#1A1410] text-white">
        {{-- High-end Background Image --}}
        <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1600&auto=format&fit=crop&q=85"
             alt="{{ $siteName }}"
             class="absolute inset-0 w-full h-full object-cover object-center select-none"
             loading="eager">

        {{-- Soft Directional Shading --}}
        <div class="absolute inset-0 ltr:bg-gradient-to-r ltr:from-black/60 ltr:via-black/25 ltr:to-transparent rtl:bg-gradient-to-l rtl:from-black/60 rtl:via-black/25 rtl:to-transparent pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>

        {{-- Fallback Content --}}
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16">
            <div class="max-w-2xl space-y-4 sm:space-y-5 text-start">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-black/30 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                    <span class="text-white font-bold">{{ $siteName }}</span>
                    <span class="opacity-60">&bull;</span>
                    <span>{{ __('frontend.hero_badge') }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.2] tracking-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.6)]">
                    {{ __('frontend.hero_headline_1') }} <br class="hidden sm:inline">
                    <span class="text-[#E9DDCC]">{{ __('frontend.hero_headline_2') }}</span>
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-[#FAF7F1]/90 leading-relaxed max-w-xl font-normal drop-shadow-[0_1px_6px_rgba(0,0,0,0.5)]">
                    {{ __('frontend.hero_subheadline') }}
                </p>
            </div>
        </div>
    </section>
@endif
