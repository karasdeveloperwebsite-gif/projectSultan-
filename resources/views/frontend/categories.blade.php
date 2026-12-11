<x-frontend-layout>
    <x-slot:title>{{ __('frontend.our_collections') }}</x-slot:title>

    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_CATEGORIES" variant="page" />

    <main class="bg-[#FAF7F1] text-[#3B3029]">
        <section class="relative overflow-hidden border-b border-[#E9DDCC]">
            <div class="pointer-events-none absolute inset-y-0 end-0 w-1/3 bg-gradient-to-l from-[#F0E4D5] to-transparent opacity-70"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
                <nav class="mb-8 flex items-center gap-2 text-xs text-[#625349]" aria-label="{{ __('frontend.breadcrumb') }}">
                    <a href="{{ route('frontend.home') }}" class="transition hover:text-[#A85F3D]">{{ __('frontend.home') }}</a>
                    <span aria-hidden="true">/</span>
                    <span class="font-semibold text-[#A85F3D]">{{ __('frontend.our_collections') }}</span>
                </nav>
                <div class="max-w-3xl">
                    <span class="mb-3 inline-flex items-center gap-2 text-xs font-bold tracking-[.18em] text-[#A85F3D]">
                        <span class="h-px w-8 bg-[#C5A46D]"></span>{{ __('frontend.our_collections') }}
                    </span>
                    <h1 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl lg:text-5xl">{{ __('frontend.discover_sultan_collections') }}</h1>
                    <p class="mt-4 max-w-2xl text-sm leading-7 text-[#625349] sm:text-base">{{ __('frontend.discover_sultan_collections_description') }}</p>
                </div>
            </div>
        </section>

        <section class="py-10 sm:py-14 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if($categories->isNotEmpty())
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-12 lg:gap-6">
                        @foreach($categories as $index => $category)
                            @php
                                $categoryUrl = route('frontend.categories.show', ['slug' => localized_slug($category)]);
                                $isFeature = $index === 0;
                                $imageUrl = $category->showcase_image_url;
                            @endphp
                            <article class="group relative isolate min-h-[350px] overflow-hidden rounded-2xl border border-[#E9DDCC] bg-[#2B231D] shadow-sm transition duration-500 hover:-translate-y-1 hover:shadow-xl {{ $isFeature ? 'md:col-span-2 lg:col-span-7 lg:row-span-2 lg:min-h-[590px]' : 'md:min-h-[300px] lg:col-span-5 lg:min-h-[282px]' }}">
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $category->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#625349] via-[#3B3029] to-[#242820]"></div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1D1916]/95 via-[#1D1916]/35 to-[#1D1916]/5"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7 {{ $isFeature ? 'lg:p-10' : '' }}">
                                    <div class="mb-3 flex flex-wrap items-center gap-2 text-[11px] font-semibold text-white/85">
                                        <span class="rounded-full border border-white/25 bg-black/20 px-3 py-1 backdrop-blur-sm">{{ __('frontend.published_products_count', ['count' => number_format($category->published_products_count_total ?? 0)]) }}</span>
                                        @if($category->children->isNotEmpty())
                                            <span class="rounded-full border border-white/25 bg-black/20 px-3 py-1 backdrop-blur-sm">{{ __('frontend.subcategories_count', ['count' => $category->children->count()]) }}</span>
                                        @endif
                                    </div>
                                    <h2 class="text-2xl font-bold text-white sm:text-3xl {{ $isFeature ? 'lg:text-4xl' : '' }}">{{ $category->name }}</h2>
                                    @if($category->description)
                                        <p class="mt-2 max-w-xl text-sm leading-6 text-white/80 {{ $isFeature ? 'lg:text-base lg:leading-7' : '' }}">{{ $category->description }}</p>
                                    @endif
                                    <a href="{{ $categoryUrl }}" class="mt-5 inline-flex min-h-11 items-center gap-3 rounded-lg bg-[#FAF7F1] px-4 py-2.5 text-sm font-bold text-[#3B3029] transition hover:bg-[#C5A46D] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#3B3029]">
                                        {{ __('frontend.discover_category') }}
                                        <svg class="h-4 w-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                                    </a>
                                </div>
                                <span class="pointer-events-none absolute end-5 top-5 h-10 w-10 rounded-full border border-white/25" aria-hidden="true"></span>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="mx-auto max-w-xl border border-[#E9DDCC] bg-white px-6 py-14 text-center">
                        <p class="text-sm text-[#625349]">{{ __('frontend.no_categories_yet') }}</p>
                        <a href="{{ route('frontend.home') }}" class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-[#A85F3D] px-5 text-sm font-bold text-white hover:bg-[#935133]">{{ __('frontend.back_to_home') }}</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
</x-frontend-layout>
