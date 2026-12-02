<x-frontend-layout>
    <x-slot:title>
        {{ $page->meta_title ?: $page->title }} — {{ __('frontend.hero_title') }}
    </x-slot:title>

    {{-- Dynamic Sliders assigned to this CMS Page --}}
    @php
        $dynamicPageKey = \App\Models\Slider::resolvePageKey($page);
    @endphp
    <livewire:frontend.dynamic-slider :page-key="$dynamicPageKey" variant="page" />

    {{-- Legacy Hero Slider for Dynamic Page --}}
    @if($page->show_slider && $page->slider && $page->slider->image_url && $page->slider->page_key !== $dynamicPageKey)
        <section class="relative bg-[#3B3029] text-white overflow-hidden py-16 sm:py-24 border-b border-[#E9DDCC]">
            <div class="absolute inset-0 z-0 opacity-40">
                <img src="{{ $page->slider->image_url }}" alt="{{ $page->slider->title }}" class="w-full h-full object-cover">
            </div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-4">
                <span class="inline-block text-xs uppercase tracking-widest text-[#E9DDCC] font-bold">
                    {{ $page->title }}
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

    @if($page->activeSections->isNotEmpty())
        {{-- Render Dynamic Page Sections (Section Builder) --}}
        @foreach($page->activeSections as $section)
            <x-frontend.page-section :section="$section" />
        @endforeach
    @else
        {{-- Standard Page Header --}}
        <section class="py-12 sm:py-16 bg-gradient-to-b from-[#F5EEE4] to-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <nav class="flex items-center justify-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                    <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                    <span>/</span>
                    <span class="text-[#A85F3D] font-bold">{{ $page->title }}</span>
                </nav>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-4">
                    {{ $page->title }}
                </h1>

                @if($page->published_at)
                    <p class="text-xs text-[#3B3029]/60 font-medium">
                        {{ __('frontend.page_last_updated', ['date' => $page->published_at->translatedFormat('d F Y')]) }}
                    </p>
                @endif
            </div>
        </section>

        {{-- Page Content Body --}}
        <section class="py-12 sm:py-20 bg-[#FAF7F1]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <article class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-12 shadow-xs">
                    @if($page->image_url)
                        <div class="mb-8 rounded-2xl overflow-hidden border border-[#E9DDCC]">
                            <img src="{{ $page->image_url }}" alt="{{ $page->title }}" class="w-full h-auto object-cover max-h-96">
                        </div>
                    @endif

                    <div class="prose prose-stone max-w-none text-sm sm:text-base leading-relaxed text-[#3B3029]/90 space-y-6">
                        {!! nl2br(e($page->content)) !!}
                    </div>

                    {{-- Footer Navigation inside page --}}
                    <div class="mt-12 pt-8 border-t border-[#E9DDCC] flex flex-wrap items-center justify-between gap-4">
                        <a href="{{ route('frontend.home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>{{ __('frontend.back_to_home') }}</span>
                        </a>

                        <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs">
                            <span>{{ __('frontend.explore_catalog') }}</span>
                        </a>
                    </div>
                </article>
            </div>
        </section>
    @endif
</x-frontend-layout>
