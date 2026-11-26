<x-frontend-layout>
    <x-slot:title>
        {{ ($page?->meta_title ?: $page?->title) ?: __('frontend.about_brand') }}
    </x-slot:title>

    @if($page && $page->show_slider && $page->slider && $page->slider->image_url)
        {{-- Optional Hero Slider for About Page --}}
        <section class="relative bg-[#3B3029] text-white overflow-hidden py-16 sm:py-24 border-b border-[#E9DDCC]">
            <div class="absolute inset-0 z-0 opacity-40">
                <img src="{{ $page->slider->image_url }}" alt="{{ $page->slider->title }}" class="w-full h-full object-cover">
            </div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-4">
                <span class="inline-block text-xs uppercase tracking-widest text-[#E9DDCC] font-bold">
                    {{ __('frontend.about_brand') }}
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
                    {{ $page->slider->title }}
                </h1>
                @if($page->slider->description)
                    <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                        {{ $page->slider->description }}
                    </p>
                @endif
            </div>
        </section>
    @endif

    @if($page && $page->activeSections->isNotEmpty())
        {{-- Dynamic Page Sections (Builder) --}}
        @foreach($page->activeSections as $section)
            <x-frontend.page-section :section="$section" />
        @endforeach
    @else
        {{-- Default Static Layout Fallback --}}
        {{-- About Header --}}
        <section class="py-12 sm:py-20 bg-gradient-to-b from-[#F5EEE4] via-[#FAF7F1] to-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <nav class="flex items-center justify-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                    <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                    <span>/</span>
                    <span class="text-[#A85F3D] font-bold">{{ __('frontend.about') }}</span>
                </nav>

                <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] mb-2 block">
                    {{ __('frontend.about_brand') }}
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-4">
                    {{ __('frontend.about_story_title') }}
                </h1>
                <p class="text-sm sm:text-base text-[#3B3029]/80 max-w-2xl mx-auto leading-relaxed">
                    {{ __('frontend.brand_description') }}
                </p>
            </div>
        </section>

        {{-- Brand Narrative Section --}}
        <section class="py-12 sm:py-20 bg-[#FAF7F1]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <article class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-12 shadow-xs space-y-6">
                    <div class="space-y-4 text-sm sm:text-base text-[#3B3029]/85 leading-relaxed">
                        <p>
                            {{ __('frontend.about_story_p1') }}
                        </p>
                        <p>
                            {{ __('frontend.about_story_p2') }}
                        </p>
                    </div>

                    {{-- Sourcing Highlights --}}
                    <div class="pt-8 border-t border-[#E9DDCC] grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                        <div class="p-4 rounded-2xl bg-[#F5EEE4]/60 border border-[#E9DDCC]/70">
                            <span class="block text-xl mb-1">🇯🇵</span>
                            <h4 class="text-xs font-bold text-[#3B3029]">اليابان | Japan</h4>
                            <span class="text-[11px] text-[#3B3029]/60 font-medium">أقطان وتترون فاخر</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#F5EEE4]/60 border border-[#E9DDCC]/70">
                            <span class="block text-xl mb-1">🇨🇭</span>
                            <h4 class="text-xs font-bold text-[#3B3029]">سويسرا | Switzerland</h4>
                            <span class="text-[11px] text-[#3B3029]/60 font-medium">قطن ناعم معالج</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#F5EEE4]/60 border border-[#E9DDCC]/70">
                            <span class="block text-xl mb-1">🇮🇹</span>
                            <h4 class="text-xs font-bold text-[#3B3029]">إيطاليا | Italy</h4>
                            <span class="text-[11px] text-[#3B3029]/60 font-medium">كتان وصوف ملكي</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#F5EEE4]/60 border border-[#E9DDCC]/70">
                            <span class="block text-xl mb-1">🇬🇧</span>
                            <h4 class="text-xs font-bold text-[#3B3029]">إنجلترا | England</h4>
                            <span class="text-[11px] text-[#3B3029]/60 font-medium">أصواف شتوية راقية</span>
                        </div>
                    </div>
                </article>

                {{-- Brand Value Pillars --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Pillar 1 --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">
                            {{ __('frontend.values_authenticity') }}
                        </h3>
                        <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                            {{ __('frontend.values_authenticity_desc') }}
                        </p>
                    </div>

                    {{-- Pillar 2 --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">
                            {{ __('frontend.values_craftsmanship') }}
                        </h3>
                        <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                            {{ __('frontend.values_craftsmanship_desc') }}
                        </p>
                    </div>

                    {{-- Pillar 3 --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">
                            {{ __('frontend.values_service') }}
                        </h3>
                        <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                            {{ __('frontend.values_service_desc') }}
                        </p>
                    </div>
                </div>

                {{-- Action CTAs --}}
                <div class="pt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('frontend.products.index') }}"
                       class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs w-full sm:w-auto">
                        {{ __('frontend.explore_catalog') }}
                    </a>
                    <a href="{{ route('frontend.contact') }}"
                       class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl text-xs font-bold text-[#3B3029] bg-white hover:bg-[#F5EEE4] border border-[#E9DDCC] transition shadow-xs w-full sm:w-auto">
                        {{ __('frontend.contact') }}
                    </a>
                </div>
            </div>
        </section>
    @endif
</x-frontend-layout>
