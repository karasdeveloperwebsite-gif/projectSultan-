<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.sultan_story') }}
    </x-slot:title>

    @if($page?->meta_description)
        <x-slot:description>{{ $page->meta_description }}</x-slot:description>
    @endif

    @php($locale = current_locale())

    {{-- Keep the CMS-managed About slider, with story copy layered over its real image. --}}
    <section class="relative isolate overflow-hidden bg-[#2B231D]">
        <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_ABOUT" variant="page" :show-fallback="true" />
        <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-[#1A1410]/75 via-transparent to-[#1A1410]/10"></div>
        <div class="pointer-events-none absolute inset-0 z-10 rtl:bg-gradient-to-l rtl:from-[#1A1410]/45 rtl:via-transparent rtl:to-transparent ltr:bg-gradient-to-r ltr:from-[#1A1410]/45 ltr:via-transparent ltr:to-transparent"></div>
        <div class="pointer-events-none absolute inset-0 z-20 flex items-center">
            <div class="mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div data-motion="hero-content" class="pointer-events-auto max-w-2xl space-y-5 text-start">
                    <span class="inline-flex items-center gap-2 border-s-2 border-[#C5A46D] ps-3 text-xs font-semibold uppercase tracking-[0.18em] text-[#F1D9A7]">
                        {{ __('frontend.sultan_story') }}
                    </span>
                    <h1 class="text-4xl font-bold leading-[1.18] tracking-tight text-white drop-shadow sm:text-5xl lg:text-6xl">
                        {{ __('frontend.about_story_hero') }}
                    </h1>
                    <a href="{{ route('frontend.products.index', ['locale' => $locale]) }}"
                       class="inline-flex min-h-12 items-center gap-3 rounded-lg bg-[#A85F3D] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#935133] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        {{ __('frontend.explore_fabrics') }}
                        <x-ui.icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Legacy page-linked banner remains supported when configured by an administrator. --}}
    @if($page && $page->show_slider && $page->slider && $page->slider->image_url && $page->slider->page_key !== \App\Models\Slider::PAGE_ABOUT)
        <section class="relative min-h-72 overflow-hidden bg-[#2B231D] text-white sm:min-h-96">
            <img src="{{ $page->slider->image_url }}" alt="{{ $page->slider->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A1410]/85 via-[#1A1410]/35 to-transparent"></div>
            <div class="relative mx-auto flex min-h-72 max-w-7xl items-end px-4 py-10 sm:min-h-96 sm:px-6 lg:px-8">
                <div class="max-w-3xl space-y-3 text-start">
                    <h2 class="text-3xl font-bold sm:text-4xl">{{ $page->slider->title }}</h2>
                    @if($page->slider->description)
                        <p class="max-w-2xl text-sm leading-7 text-white/85 sm:text-base">{{ $page->slider->description }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Section order and content are controlled by the existing Page Builder. --}}
    @if($page && $page->activeSections->isNotEmpty())
        @foreach($page->activeSections as $section)
            <x-frontend.page-section :section="$section" :featured-products="$aboutProducts" />
        @endforeach
    @elseif($page?->content)
        {{-- Content-only fallback for installations that have not configured sections. --}}
        <section class="bg-[#FAF7F1] py-16 sm:py-24">
            <article class="mx-auto max-w-4xl px-4 text-start text-base leading-8 text-[#625349] sm:px-6 lg:px-8">
                {!! $page->content !!}
            </article>
        </section>
    @endif
</x-frontend-layout>
