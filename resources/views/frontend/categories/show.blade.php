<x-frontend-layout>
    <x-slot:title>{{ $category->name }} — {{ __('frontend.our_collections') }}</x-slot:title>

    <main class="bg-[#FAF7F1] text-[#3B3029]">
        <section class="border-b border-[#E9DDCC] bg-gradient-to-br from-[#F5EEE4] to-[#FAF7F1]">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
                <nav class="mb-7 flex flex-wrap items-center gap-2 text-xs text-[#625349]" aria-label="{{ __('frontend.breadcrumb') }}">
                    <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D]">{{ __('frontend.home') }}</a><span>/</span>
                    <a href="{{ route('frontend.categories.index') }}" class="hover:text-[#A85F3D]">{{ __('frontend.our_collections') }}</a>
                    @if($category->parent)<span>/</span><a href="{{ route('frontend.categories.show', ['slug' => localized_slug($category->parent)]) }}" class="hover:text-[#A85F3D]">{{ $category->parent->name }}</a>@endif
                    <span>/</span><span class="font-bold text-[#A85F3D]">{{ $category->name }}</span>
                </nav>
                <div class="max-w-3xl">
                        <p class="mb-2 text-xs font-bold tracking-[.16em] text-[#A85F3D]">{{ __('frontend.our_collections') }}</p>
                        <h1 class="text-3xl font-black tracking-tight sm:text-4xl lg:text-5xl">{{ $category->name }}</h1>
                        @if($category->description)<p class="mt-3 max-w-2xl text-sm leading-7 text-[#625349] sm:text-base">{{ $category->description }}</p>@endif
                </div>
            </div>
        </section>

        @if($category->children->isNotEmpty())
            <section class="py-10 sm:py-14">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mb-6 flex items-end justify-between gap-4">
                        <div><p class="text-xs font-bold tracking-widest text-[#A85F3D]">{{ __('frontend.subcategories') }}</p><h2 class="mt-1 text-2xl font-bold">{{ $category->name }}</h2></div>
                        <span class="text-sm text-[#625349]">{{ number_format($category->children->count()) }}</span>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($category->children as $sub)
                            @php($subImage = $sub->primaryImage ?? $sub->media->first())
                            <a href="{{ route('frontend.categories.show', ['slug' => localized_slug($sub)]) }}" class="group grid min-h-32 grid-cols-[112px_1fr] overflow-hidden rounded-xl border border-[#E9DDCC] bg-white transition hover:-translate-y-0.5 hover:border-[#C5A46D] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">
                                @if($subImage)<img src="{{ $subImage->url }}" alt="{{ $sub->name }}" loading="lazy" class="h-full min-h-32 w-28 object-cover transition duration-500 group-hover:scale-105">@else<div class="min-h-32 w-28 bg-[#F5EEE4]"></div>@endif
                                <div class="flex min-w-0 flex-col justify-center p-4">
                                    <h3 class="font-bold text-[#3B3029] transition group-hover:text-[#A85F3D]">{{ $sub->name }}</h3>
                                    @if($sub->description)<p class="mt-1 line-clamp-2 text-xs leading-5 text-[#625349]">{{ $sub->description }}</p>@endif
                                    <span class="mt-3 text-xs font-semibold text-[#A85F3D]">{{ __('frontend.published_products_count', ['count' => number_format($sub->products_count)]) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="py-10 sm:py-14 {{ $category->children->isNotEmpty() ? 'border-t border-[#E9DDCC]' : '' }}">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <livewire:frontend.product-catalog :scope-category="$category->slug" :key="'category-catalog-'.$category->id" />
            </div>
        </section>
    </main>
</x-frontend-layout>
