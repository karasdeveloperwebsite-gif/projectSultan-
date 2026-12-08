@props(['section', 'data'])

@php
    $products = $data['products'] ?? collect();
    $title = $section?->title ?: (current_locale() === 'ar' ? 'أحدث الأقمشة المضافة' : 'Latest Fabric Arrivals');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'أحدث ما وصل إلى صالة العرض والمخزون الملكي' : 'Recently added fine fabrics and seasonal arrivals');
@endphp

@if($products->isNotEmpty())
    <section class="py-20 md:py-28 bg-[#FAF7F1] border-b border-[#E9DDCC]/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-motion="reveal" class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 sm:mb-12 gap-4 border-b border-[#E9DDCC]/60 pb-6">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1.5">
                        {{ current_locale() === 'ar' ? 'وصل حديثاً' : 'NEW ARRIVALS' }}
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

            <div data-motion="stagger-group" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-6 xl:auto-rows-fr">
                @foreach($products as $index => $product)
                    <x-frontend.home-product-card :product="$product" :index="$index" />
                @endforeach
            </div>

            <div class="text-center mt-14">
                <a href="{{ route('frontend.products.index') }}"
                   class="inline-flex items-center gap-2.5 px-9 py-4 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                    <span>{{ __('frontend.view_all_fabrics') }}</span>
                    <span class="rtl:rotate-180">&rarr;</span>
                </a>
            </div>
        </div>
    </section>
@endif
