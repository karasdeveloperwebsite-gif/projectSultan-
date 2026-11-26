@props(['section', 'data'])

@php
    $sliders = $data['sliders'] ?? collect();
    $autoplay = $data['autoplay'] ?? true;
    $intervalMs = $data['interval_ms'] ?? 6000;
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $whatsAppUrl = whatsapp_url();
@endphp

@if($sliders->isNotEmpty())
    <section x-data="{
                activeSlide: 0,
                totalSlides: {{ $sliders->count() }},
                interval: null,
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
                }
             }"
             x-init="startAutoPlay()"
             @mouseenter="stopAutoPlay()"
             @mouseleave="startAutoPlay()"
             class="relative overflow-hidden bg-[#2B231D] text-white">

        {{-- Slides Wrapper (Flush below header) --}}
        <div class="relative min-h-[520px] md:min-h-[620px] lg:min-h-[680px] flex items-center">
            @foreach($sliders as $index => $slider)
                <div x-show="activeSlide === {{ $index }}"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-102"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-98"
                     class="absolute inset-0 w-full h-full"
                     style="{{ $index === 0 ? '' : 'display: none;' }}">

                    {{-- Background Image with Luxury Vignette --}}
                    @if($slider->image_url)
                        <img src="{{ $slider->image_url }}"
                             alt="{{ $slider->title ?? $siteName }}"
                             class="w-full h-full object-cover select-none">
                        <div class="absolute inset-0 bg-gradient-to-r rtl:bg-gradient-to-l from-[#2B231D]/95 via-[#2B231D]/80 to-[#2B231D]/30"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#2B231D] via-transparent to-black/30"></div>
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#2B231D] via-[#3B3029] to-[#1C1613]"></div>
                    @endif

                    {{-- Slide Content --}}
                    <div class="absolute inset-0 flex items-center">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16">
                            <div class="max-w-2xl space-y-6 text-start">
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                                    <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                                    <span>{{ __('frontend.hero_badge') }}</span>
                                </div>

                                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.15] tracking-tight drop-shadow-sm">
                                    {{ $slider->title ?: __('frontend.hero_headline_1') }}
                                </h1>

                                @if($slider->subtitle)
                                    <p class="text-sm sm:text-lg text-[#E9DDCC] leading-relaxed max-w-xl font-normal">
                                        {{ $slider->subtitle }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap items-center gap-3.5 pt-3">
                                    <a href="{{ $slider->button_url ?: route('frontend.products.index') }}"
                                       class="px-8 py-4 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                                        {{ $slider->button_text ?: __('frontend.explore_fabrics') }}
                                    </a>

                                    @if($whatsAppUrl)
                                        <a href="{{ $whatsAppUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="px-7 py-4 rounded-xl bg-white/95 hover:bg-white text-[#3B3029] text-xs sm:text-sm font-bold shadow-md transition flex items-center gap-2 hover:text-[#A85F3D]">
                                            <svg class="w-4 h-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24">
                                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                            </svg>
                                            <span>{{ __('frontend.consult_whatsapp') }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Next / Prev Slide Arrows --}}
        @if($sliders->count() > 1)
            <button type="button"
                    @click="prevSlide()"
                    class="absolute start-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/40 hover:bg-[#A85F3D] text-white backdrop-blur-xs flex items-center justify-center transition"
                    aria-label="Previous Slide">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                    @click="nextSlide()"
                    class="absolute end-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/40 hover:bg-[#A85F3D] text-white backdrop-blur-xs flex items-center justify-center transition"
                    aria-label="Next Slide">
                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        {{-- Slide Dots --}}
        @if($sliders->count() > 1)
            <div class="absolute bottom-6 start-1/2 transform -translate-x-1/2 flex items-center gap-2 z-20">
                @foreach($sliders as $idx => $s)
                    <button type="button"
                            @click="activeSlide = {{ $idx }}"
                            :class="activeSlide === {{ $idx }} ? 'bg-[#A85F3D] w-8' : 'bg-white/40 hover:bg-white/70 w-2.5'"
                            class="h-2 rounded-full transition-all duration-300"
                            aria-label="Slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </section>
@else
    {{-- Fallback Editorial Hero Banner (Dark Textile Archive Style) --}}
    <section class="relative overflow-hidden py-20 md:py-28 bg-[#2B231D] text-white border-b border-[#3B3029]">
        <div class="absolute inset-0 bg-gradient-to-r rtl:bg-gradient-to-l from-[#2B231D] via-[#3B3029]/80 to-[#2B231D]/40"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6 text-start">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                        <span>{{ __('frontend.hero_badge') }}</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-[1.15] tracking-tight">
                        {{ __('frontend.hero_headline_1') }} <br>
                        <span class="text-[#A85F3D]">{{ __('frontend.hero_headline_2') }}</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#E9DDCC] leading-relaxed max-w-2xl font-normal">
                        {{ __('frontend.hero_subheadline') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-3">
                        <a href="{{ route('frontend.products.index') }}"
                           class="px-8 py-4 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                            {{ __('frontend.explore_fabrics') }}
                        </a>

                        @if($whatsAppUrl)
                            <a href="{{ $whatsAppUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="px-7 py-4 rounded-xl bg-white/95 hover:bg-white text-[#3B3029] text-xs sm:text-sm font-bold shadow-md transition flex items-center gap-2 hover:text-[#A85F3D]">
                                <svg class="w-4 h-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                </svg>
                                <span>{{ __('frontend.consult_whatsapp') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl overflow-hidden border border-[#4A3E36] shadow-2xl aspect-[4/3] bg-[#3B3029]">
                        <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1200&auto=format&fit=crop&q=80"
                             alt="{{ $siteName }}"
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
