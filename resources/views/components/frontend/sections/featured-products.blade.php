@props(['section', 'data'])

@php
    $products = $data['products'] ?? collect();
    $title = $section?->title ?: __('frontend.featured_title');
    $subtitle = $section?->subtitle ?: __('frontend.featured_subtitle');
@endphp

@if($products->isNotEmpty())
    <section class="py-20 md:py-28 bg-[#FAF7F1] border-b border-[#E9DDCC]/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1.5">
                        {{ __('frontend.featured_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-2 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.products.index') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#A85F3D] hover:text-[#935133] transition group">
                    <span>{{ __('frontend.view_all_fabrics') }}</span>
                    <span class="group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            {{-- 4-Column Specimen Fabric Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <x-frontend.product-card :product="$product" />
                @endforeach
            </div>

            <div class="text-center mt-14">
                <a href="{{ route('frontend.products.index') }}"
                   class="inline-flex items-center gap-2.5 px-9 py-4 rounded-xl bg-[#3B3029] hover:bg-[#2B231D] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                    <span>{{ __('frontend.view_all_fabrics') }}</span>
                    <span class="rtl:rotate-180">&rarr;</span>
                </a>
            </div>
        </div>
    </section>
@endif
