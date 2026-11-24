<x-frontend-layout>
    <x-slot:title>
        {{ $category->name }} — {{ __('frontend.categories') }}
    </x-slot:title>

    {{-- Category Header --}}
    <section class="py-12 sm:py-16 bg-gradient-to-b from-[#F5EEE4] to-[#FAF7F1] border-b border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <a href="{{ route('frontend.categories.index') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.categories') }}</a>
                @if($category->parent)
                    <span>/</span>
                    <a href="{{ route('frontend.categories.show', ['slug' => localized_slug($category->parent)]) }}" class="hover:text-[#A85F3D] transition">
                        {{ $category->parent->name }}
                    </a>
                @endif
                <span>/</span>
                <span class="text-[#A85F3D] font-bold">{{ $category->name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#A85F3D] mb-2">
                        {{ __('frontend.filter_category') }}
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-3">
                        {{ $category->name }}
                    </h1>
                    @if($category->description)
                        <p class="text-sm sm:text-base text-[#3B3029]/75 max-w-2xl leading-relaxed">
                            {{ $category->description }}
                        </p>
                    @endif
                </div>

                {{-- Total Fabrics Count Badge --}}
                <div class="shrink-0 bg-white px-5 py-3 rounded-2xl border border-[#E9DDCC] shadow-2xs">
                    <span class="text-xs text-[#3B3029]/60 block font-medium">{{ __('frontend.showing_results', ['count' => $products->count(), 'total' => $products->total()]) }}</span>
                </div>
            </div>

            {{-- Subcategories pills if any --}}
            @if($category->children && $category->children->isNotEmpty())
                <div class="mt-8 pt-6 border-t border-[#E9DDCC]/70 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-[#3B3029]/70 me-1">{{ __('frontend.subcategories') }}:</span>
                    @foreach($category->children as $sub)
                        <a href="{{ route('frontend.categories.show', ['slug' => localized_slug($sub)]) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-white text-[#3B3029] hover:bg-[#A85F3D] hover:text-white border border-[#E9DDCC] transition shadow-2xs">
                            <span>{{ $sub->name }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Category Products Grid --}}
    <section class="py-12 sm:py-16 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    @foreach($products as $product)
                        <x-frontend.product-card :product="$product" :showCategory="false" />
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-[#E9DDCC] p-8 max-w-lg mx-auto shadow-2xs">
                    <div class="w-14 h-14 rounded-full bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#3B3029] mb-2">{{ __('frontend.no_products_in_category') }}</h3>
                    <p class="text-xs text-[#3B3029]/70 mb-6">{{ __('frontend.no_results_suggestion') }}</p>
                    <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition">
                        {{ __('frontend.view_all_fabrics') }}
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-frontend-layout>
