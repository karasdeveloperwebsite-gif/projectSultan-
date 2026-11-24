<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.home') }}
    </x-slot:title>

    @php
        $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
        $siteTagline = \App\Models\Setting::get('site_tagline');
        $whatsAppUrl = whatsapp_url();
    @endphp

    {{-- ========================================================================= --}}
    {{-- 1. HERO SLIDER / BANNER SECTION                                           --}}
    {{-- ========================================================================= --}}
    @if($sliders->isNotEmpty())
        <section x-data="{
                    activeSlide: 0,
                    totalSlides: {{ $sliders->count() }},
                    interval: null,
                    startAutoPlay() {
                        if (this.totalSlides > 1) {
                            this.interval = setInterval(() => { this.nextSlide(); }, 6000);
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
                 class="relative overflow-hidden bg-[#3B3029] text-white">

            {{-- Slides Wrapper --}}
            <div class="relative min-h-[500px] md:min-h-[600px] flex items-center">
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

                        {{-- Slide Background Image with Luxury Tinted Overlay --}}
                        @if($slider->image_url)
                            <img src="{{ $slider->image_url }}"
                                 alt="{{ $slider->title ?? $siteName }}"
                                 class="w-full h-full object-cover select-none">
                            <div class="absolute inset-0 bg-gradient-to-r rtl:bg-gradient-to-l from-[#2B231D]/90 via-[#3B3029]/75 to-transparent"></div>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#4A3E36]"></div>
                        @endif

                        {{-- Slide Content --}}
                        <div class="absolute inset-0 flex items-center">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                                <div class="max-w-2xl space-y-5 text-start">
                                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                                        <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                                        <span>{{ __('frontend.hero_badge') }}</span>
                                    </div>

                                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#FAF7F1] leading-tight tracking-tight drop-shadow-xs">
                                        {{ $slider->title ?: __('frontend.hero_headline_1') }}
                                    </h1>

                                    @if($slider->subtitle)
                                        <p class="text-sm sm:text-lg text-[#E9DDCC] leading-relaxed max-w-xl">
                                            {{ $slider->subtitle }}
                                        </p>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-4 pt-3">
                                        <a href="{{ $slider->button_url ?: route('frontend.products.index') }}"
                                           class="px-7 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                            {{ $slider->button_text ?: __('frontend.explore_fabrics') }}
                                        </a>

                                        @if($whatsAppUrl)
                                            <a href="{{ $whatsAppUrl }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="px-6 py-3.5 rounded-xl bg-white/95 hover:bg-white text-[#3B3029] text-xs sm:text-sm font-bold shadow-sm transition flex items-center gap-2 hover:text-[#A85F3D]">
                                                <svg class="w-4 h-4 fill-[#25D366]" viewBox="0 0 24 24">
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

            {{-- Slider Controls (Only if > 1 slide) --}}
            @if($sliders->count() > 1)
                <div class="absolute bottom-6 start-0 end-0 z-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        {{-- Dots --}}
                        <div class="flex items-center gap-2">
                            @foreach($sliders as $index => $slider)
                                <button type="button"
                                        @click="activeSlide = {{ $index }}"
                                        :class="activeSlide === {{ $index }} ? 'w-8 bg-[#A85F3D]' : 'w-2 bg-white/40 hover:bg-white/70'"
                                        class="h-2 rounded-full transition-all duration-300"
                                        aria-label="Slide {{ $index + 1 }}"></button>
                            @endforeach
                        </div>

                        {{-- Arrows --}}
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="prevSlide()"
                                    class="w-9 h-9 rounded-full bg-black/30 hover:bg-[#A85F3D] text-white flex items-center justify-center backdrop-blur-xs transition"
                                    aria-label="Previous">
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button type="button"
                                    @click="nextSlide()"
                                    class="w-9 h-9 rounded-full bg-black/30 hover:bg-[#A85F3D] text-white flex items-center justify-center backdrop-blur-xs transition"
                                    aria-label="Next">
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @else
        {{-- Fallback Editorial Hero Banner --}}
        <section class="relative overflow-hidden py-16 md:py-24 border-b border-[#E9DDCC]/70 bg-gradient-to-b from-[#FAF7F1] via-[#F5EEE4]/40 to-[#FAF7F1]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6 text-start">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EEE4] border border-[#E9DDCC] text-[#A85F3D] text-xs font-bold uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                            <span>{{ __('frontend.hero_badge') }}</span>
                        </div>

                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#3B3029] leading-[1.15] tracking-tight">
                            {{ __('frontend.hero_headline_1') }} <br>
                            <span class="text-[#A85F3D]">{{ __('frontend.hero_headline_2') }}</span>
                        </h1>

                        <p class="text-base sm:text-lg text-[#3B3029]/80 leading-relaxed max-w-2xl">
                            {{ __('frontend.hero_subheadline') }}
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <a href="{{ route('frontend.products.index') }}"
                               class="px-7 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                {{ __('frontend.explore_fabrics') }}
                            </a>

                            @if($whatsAppUrl)
                                <a href="{{ $whatsAppUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="px-6 py-3.5 rounded-xl bg-white border border-[#E9DDCC] hover:border-[#A85F3D] text-[#3B3029] text-xs sm:text-sm font-bold shadow-2xs hover:shadow-xs transition flex items-center gap-2">
                                    <svg class="w-4 h-4 fill-[#25D366]" viewBox="0 0 24 24">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                    </svg>
                                    <span>{{ __('frontend.consult_whatsapp') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Visual Brand Plate --}}
                    <div class="lg:col-span-5 relative">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            <div class="absolute -inset-4 rounded-3xl bg-[#E9DDCC]/50 rotate-2 -z-10"></div>
                            <div class="rounded-2xl overflow-hidden border border-[#E9DDCC] bg-white shadow-xl p-3">
                                <div class="aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC]/60 flex flex-col items-center justify-center p-8 text-center">
                                    <div class="w-20 h-20 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center text-3xl font-bold mb-3 border border-[#A85F3D]/20 shadow-xs">
                                        س
                                    </div>
                                    <h3 class="text-xl font-bold text-[#3B3029]">{{ $siteName }}</h3>
                                    <p class="text-xs text-[#3B3029]/70 mt-1 max-w-xs">{{ $siteTagline ?: __('frontend.crafted_with_elegance') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 2. VALUE PROPS & TRUST STRIP                                              --}}
    {{-- ========================================================================= --}}
    <section class="py-10 bg-white border-b border-[#E9DDCC]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Feature 1 --}}
                <div class="flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF7F1]/80 border border-[#E9DDCC]/50">
                    <div class="w-10 h-10 rounded-xl bg-[#F7EDE7] text-[#A85F3D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#3B3029]">{{ __('frontend.trust_natural_fibers') }}</h4>
                        <p class="text-[11px] text-[#3B3029]/70 mt-0.5 leading-relaxed">{{ __('frontend.trust_natural_desc') }}</p>
                    </div>
                </div>

                {{-- Feature 2 --}}
                <div class="flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF7F1]/80 border border-[#E9DDCC]/50">
                    <div class="w-10 h-10 rounded-xl bg-[#EFF3ED] text-[#7C8A72] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#3B3029]">{{ __('frontend.trust_heritage') }}</h4>
                        <p class="text-[11px] text-[#3B3029]/70 mt-0.5 leading-relaxed">{{ __('frontend.trust_heritage_desc') }}</p>
                    </div>
                </div>

                {{-- Feature 3 --}}
                <div class="flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF7F1]/80 border border-[#E9DDCC]/50">
                    <div class="w-10 h-10 rounded-xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242L9.758 9.758"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#3B3029]">{{ __('frontend.trust_tailoring') }}</h4>
                        <p class="text-[11px] text-[#3B3029]/70 mt-0.5 leading-relaxed">{{ __('frontend.trust_tailoring_desc') }}</p>
                    </div>
                </div>

                {{-- Feature 4 --}}
                <div class="flex items-start gap-3.5 p-4 rounded-xl bg-[#FAF7F1]/80 border border-[#E9DDCC]/50">
                    <div class="w-10 h-10 rounded-xl bg-[#EFF3ED] text-[#7C8A72] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#3B3029]">{{ __('frontend.trust_delivery') }}</h4>
                        <p class="text-[11px] text-[#3B3029]/70 mt-0.5 leading-relaxed">{{ __('frontend.trust_delivery_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 3. FEATURED CATEGORIES                                                    --}}
    {{-- ========================================================================= --}}
    <section class="py-16 md:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                        {{ __('frontend.categories_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                        {{ __('frontend.categories_title') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                        {{ __('frontend.categories_subtitle') }}
                    </p>
                </div>

                <a href="{{ route('frontend.categories.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                    <span>{{ __('frontend.view_all_categories') }}</span>
                    <span class="rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            @if($categories->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($categories as $category)
                        <a href="{{ route('frontend.products.index') }}"
                           class="group p-5 rounded-2xl bg-white border border-[#E9DDCC] hover:border-[#A85F3D] shadow-2xs hover:shadow-md transition-all duration-300 text-center flex flex-col items-center">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden bg-[#F5EEE4] border border-[#E9DDCC] mb-4 shadow-2xs group-hover:scale-105 transition-transform duration-300">
                                @if($category->image_url)
                                    <img src="{{ $category->image_url }}"
                                         alt="{{ $category->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-bold text-xl text-[#A85F3D]">
                                        {{ mb_substr($category->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>

                            <h3 class="text-xs sm:text-sm font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition line-clamp-1">
                                {{ $category->name }}
                            </h3>

                            @if($category->products_count !== null)
                                <span class="text-[11px] text-[#3B3029]/50 mt-1">
                                    {{ __('frontend.fabrics_count', ['count' => $category->products_count]) }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-xs text-[#3B3029]/60 bg-white rounded-2xl border border-[#E9DDCC]">
                    {{ __('frontend.no_categories_yet') }}
                </div>
            @endif
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 4. CURATED COLLECTIONS                                                    --}}
    {{-- ========================================================================= --}}
    @if($collections->isNotEmpty())
        <section class="py-16 md:py-20 bg-white border-b border-[#E9DDCC]/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                    <div class="max-w-xl text-start">
                        <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1">
                            {{ __('frontend.collections_eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                            {{ __('frontend.collections_title') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                            {{ __('frontend.collections_subtitle') }}
                        </p>
                    </div>

                    <a href="{{ route('frontend.collections.index') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                        <span>{{ __('frontend.explore') }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                    @foreach($collections as $collection)
                        <div class="group relative rounded-2xl overflow-hidden border border-[#E9DDCC] bg-[#3B3029] text-white aspect-[16/9] shadow-sm hover:shadow-lg transition-all duration-300">
                            @if($collection->image_url)
                                <img src="{{ $collection->image_url }}"
                                     alt="{{ $collection->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#2B231D]/90 via-[#3B3029]/50 to-transparent"></div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#4A3E36] to-[#2B231D]"></div>
                            @endif

                            <div class="absolute inset-0 p-6 sm:p-8 flex flex-col justify-end text-start">
                                <span class="text-[11px] font-bold text-[#E9DDCC] uppercase tracking-wider mb-1">
                                    {{ __('frontend.collections_eyebrow') }}
                                </span>
                                <h3 class="text-xl sm:text-2xl font-black text-[#FAF7F1] leading-tight mb-2">
                                    {{ $collection->name }}
                                </h3>
                                @if($collection->description)
                                    <p class="text-xs text-[#E9DDCC] line-clamp-2 max-w-md mb-4 leading-relaxed">
                                        {{ $collection->description }}
                                    </p>
                                @endif
                                <div>
                                    <a href="{{ route('frontend.products.index') }}"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/95 hover:bg-white text-[#3B3029] text-xs font-bold shadow-xs transition">
                                        <span>{{ __('frontend.view_collection') }}</span>
                                        <span class="rtl:rotate-180">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 5. FEATURED ROYAL FABRICS (PRODUCTS GRID)                                 --}}
    {{-- ========================================================================= --}}
    <section class="py-16 md:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1">
                        {{ __('frontend.featured_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                        {{ __('frontend.featured_title') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                        {{ __('frontend.featured_subtitle') }}
                    </p>
                </div>

                <a href="{{ route('frontend.products.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                    <span>{{ __('frontend.view_all_fabrics') }}</span>
                    <span class="rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            @if($featuredProducts->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <x-frontend.product-card :product="$product" />
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('frontend.products.index') }}"
                       class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-[#3B3029] hover:bg-[#2B231D] text-white text-xs sm:text-sm font-bold shadow-sm hover:shadow transition">
                        <span>{{ __('frontend.view_all_fabrics') }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>
            @else
                <div class="p-12 text-center text-xs sm:text-sm text-[#3B3029]/60 bg-white rounded-2xl border border-[#E9DDCC] max-w-md mx-auto">
                    <svg class="w-10 h-10 text-[#A85F3D]/50 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p class="font-bold text-[#3B3029] mb-1">{{ __('frontend.no_products_yet') }}</p>
                    <a href="{{ route('frontend.products.index') }}" class="text-xs text-[#A85F3D] hover:underline font-semibold mt-2 inline-block">
                        {{ __('frontend.explore_catalog') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 6. DYNAMIC HOME SECTIONS (FROM DATABASE)                                  --}}
    {{-- ========================================================================= --}}
    @if($sections->isNotEmpty())
        @foreach($sections as $section)
            <section class="py-14 bg-white border-b border-[#E9DDCC]/70">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                        {{ $siteName }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight mb-4">
                        {{ $section->title }}
                    </h2>
                    @if(!empty($section->configuration['subtitle']))
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 max-w-2xl mx-auto leading-relaxed">
                            {{ $section->configuration['subtitle'] }}
                        </p>
                    @endif
                </div>
            </section>
        @endforeach
    @endif

    {{-- ========================================================================= --}}
    {{-- 7. SHOWROOM GALLERY PREVIEW                                               --}}
    {{-- ========================================================================= --}}
    @if($gallery->isNotEmpty())
        <section class="py-16 md:py-20 bg-white border-b border-[#E9DDCC]/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                    <div class="max-w-xl text-start">
                        <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                            {{ __('frontend.gallery_eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                            {{ __('frontend.gallery_title') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                            {{ __('frontend.gallery_subtitle') }}
                        </p>
                    </div>

                    <a href="{{ route('frontend.gallery.index') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                        <span>{{ __('frontend.showroom_gallery') }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                    @foreach($gallery as $item)
                        <div class="group relative rounded-xl overflow-hidden aspect-square bg-[#F5EEE4] border border-[#E9DDCC]">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}"
                                     alt="{{ $item->title ?: $siteName }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @if($item->title)
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex items-end">
                                        <span class="text-[10px] font-bold text-white line-clamp-1">{{ $item->title }}</span>
                                    </div>
                                @endif
                            @else
                                <div class="w-full h-full flex items-center justify-center font-bold text-lg text-[#A85F3D]/60">
                                    س
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 8. BESPOKE VIP CONSULTATION CALLOUT (WHATSAPP CTA)                        --}}
    {{-- ========================================================================= --}}
    <section class="py-16 md:py-20 bg-[#3B3029] text-[#FAF7F1] relative overflow-hidden">
        <div class="absolute -end-16 -bottom-16 w-64 h-64 rounded-full bg-[#A85F3D]/10 pointer-events-none"></div>
        <div class="absolute -start-16 -top-16 w-64 h-64 rounded-full bg-[#7C8A72]/10 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                <span>{{ __('frontend.phone_inquiries') }}</span>
            </span>

            <h2 class="text-2xl sm:text-4xl font-black text-[#FAF7F1] tracking-tight leading-snug">
                {{ __('frontend.cta_banner_title') }}
            </h2>

            <p class="text-xs sm:text-base text-[#E9DDCC] max-w-xl mx-auto leading-relaxed">
                {{ __('frontend.cta_banner_subtitle') }}
            </p>

            @if($whatsAppUrl)
                <div class="pt-2">
                    <a href="{{ $whatsAppUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs sm:text-sm font-bold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                        </svg>
                        <span>{{ __('frontend.start_whatsapp_consult') }}</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-frontend-layout>
