@props(['section', 'data'])

@php
    $categories = $data['categories'] ?? collect();
    $title = $section?->title ?: (current_locale() === 'ar' ? 'اكتشف عالم الجلاليب' : 'Discover the Galabiya Collection');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'تشكيلات متنوعة تجمع بين أصالة التراث وأناقة التفاصيل.' : 'Curated varieties marrying heritage authenticity with contemporary elegance.');
    
    $firstCategory = $categories->first();
    $otherCategories = $categories->slice(1);
@endphp

@if($categories->isNotEmpty())
    {{-- ========================================================================= --}}
    {{-- TRENDING GALABIYAS / CATEGORIES SECTION                                  --}}
    {{-- Architectural Editorial Asymmetry | Sultan Palette & Champagne Gold Touch--}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]/80 relative overflow-hidden" dir="{{ current_direction() }}">
        
        {{-- Subtle Ambient Gold Glow --}}
        <div class="absolute -start-32 top-1/4 w-96 h-96 rounded-full bg-[#C5A46D]/5 blur-3xl pointer-events-none select-none"></div>
        <div class="absolute -end-32 bottom-1/4 w-96 h-96 rounded-full bg-[#7C8A72]/5 blur-3xl pointer-events-none select-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            {{-- Section Header --}}
            <div data-motion="reveal" class="flex flex-col md:flex-row items-start md:items-end justify-between mb-10 sm:mb-14 gap-6 border-b border-[#E9DDCC]/60 pb-6">
                <div class="max-w-2xl text-start space-y-2">
                    {{-- Eyebrow with Champagne Gold Accent Line --}}
                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-8 h-px bg-[#C5A46D]"></span>
                        <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] text-[#B89A62] uppercase">
                            {{ current_locale() === 'ar' ? 'خزانة الجلاليب الفاخرة • THE SULTAN ARCHIVE' : 'THE CONSIDERED WARDROBE' }}
                        </span>
                    </div>

                    {{-- Main Editorial Heading --}}
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-tight">
                        {{ $title }}
                    </h2>

                    {{-- Narrative Subtitle --}}
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed max-w-xl">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                {{-- Direct Category Catalog Link --}}
                <a href="{{ route('frontend.categories.index', ['locale' => current_locale()]) }}"
                   class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-bold text-[#3B3029] hover:text-[#A85F3D] border-b border-[#C5A46D] pb-1 transition-all duration-300 group shrink-0">
                    <span>{{ current_locale() === 'ar' ? 'استعراض كافة التصنيفات' : 'VIEW ALL CATEGORIES' }}</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 rtl:rotate-180 text-[#C5A46D]">&rarr;</span>
                </a>
            </div>

            {{-- ================================================================= --}}
            {{-- EDITORIAL ASYMMETRIC GRID                                         --}}
            {{-- Dominant Feature Card + Balanced Complementary Gallery Cards      --}}
            {{-- ================================================================= --}}
            @if($categories->count() >= 4 && $firstCategory)
                <div data-motion="stagger-group" class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">
                    
                    {{-- ========================================================= --}}
                    {{-- DOMINANT HERO CATEGORY CARD (Col Span 5)                  --}}
                    {{-- ========================================================= --}}
                    @php
                        $heroSlug = localized_slug($firstCategory);
                        $heroUrl = route('frontend.categories.show', ['locale' => current_locale(), 'slug' => $heroSlug]);
                        $heroImage = $firstCategory->image_url;
                    @endphp

                    <div data-motion="stagger-item" class="lg:col-span-5 flex flex-col">
                        <a href="{{ $heroUrl }}"
                           class="group relative h-full min-h-[460px] sm:min-h-[540px] rounded-3xl overflow-hidden bg-[#242820] border border-[#C5A46D]/30 hover:border-[#C5A46D] shadow-md hover:shadow-xl transition-all duration-500 flex flex-col justify-between p-6 sm:p-8">
                            
                            {{-- Background Garment Photography --}}
                            <div class="absolute inset-0 overflow-hidden">
                                @if(!empty($heroImage))
                                    <img src="{{ $heroImage }}"
                                         alt="{{ $firstCategory->name }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out select-none">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#242820]"></div>
                                @endif
                                
                                {{-- Layered Gradients for High Readability --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-[#1A1410] via-[#1A1410]/40 to-black/20 group-hover:via-[#1A1410]/30 transition-all duration-500"></div>
                            </div>

                            {{-- Top Header Badges --}}
                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="px-3 py-1 rounded-full text-[10px] sm:text-[11px] font-bold tracking-wider uppercase bg-[#C5A46D]/20 text-[#FAF7F1] border border-[#C5A46D]/40 backdrop-blur-md shadow-xs">
                                    {{ $firstCategory->name }}
                                </span>

                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold text-[#FAF7F1]/80 bg-black/40 backdrop-blur-md">
                                    {{ current_locale() === 'ar' ? ($firstCategory->products_count . ' تصاميم') : ($firstCategory->products_count . ' pieces') }}
                                </span>
                            </div>

                            {{-- Bottom Content Card --}}
                            <div class="relative z-10 space-y-4 pt-20">
                                {{-- Palette Swatches --}}
                                <div>
                                    <h3 class="text-2xl sm:text-3xl font-black text-[#FAF7F1] group-hover:text-[#C5A46D] transition duration-300">
                                        {{ $firstCategory->name }}
                                    </h3>
                                    
                                    @if($firstCategory->description)
                                        <p class="text-xs sm:text-sm text-[#E9DDCC]/80 mt-1.5 line-clamp-2 leading-relaxed">
                                            {{ $firstCategory->description }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Gold CTA Button --}}
                                <div class="pt-2">
                                    <span class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-[#FAF7F1] hover:bg-[#C5A46D] text-[#3B3029] hover:text-white text-xs font-bold transition-all duration-300 shadow-sm group/btn">
                                        <span>{{ current_locale() === 'ar' ? 'استكشف التشكيلة الكاملة' : 'Explore Category' }}</span>
                                        <span class="transition-transform duration-300 group-hover/btn:translate-x-1 rtl:group-hover/btn:-translate-x-1 rtl:rotate-180">&rarr;</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- ========================================================= --}}
                    {{-- COMPLEMENTARY CATEGORIES (Col Span 7 — 3 Elegant Cards)   --}}
                    {{-- ========================================================= --}}
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                        @foreach($otherCategories as $index => $category)
                            @php
                                $cardSlug = localized_slug($category);
                                $cardUrl = route('frontend.categories.show', ['locale' => current_locale(), 'slug' => $cardSlug]);
                                $cardImage = $category->image_url;
                                $isFullWidth = ($index === 0 && $otherCategories->count() % 2 === 1);
                            @endphp

                            <div data-motion="stagger-item" class="{{ $isFullWidth ? 'sm:col-span-2' : 'sm:col-span-1' }}">
                                <a href="{{ $cardUrl }}"
                                   class="group h-full bg-white rounded-3xl border border-[#E9DDCC] hover:border-[#C5A46D] shadow-2xs hover:shadow-xl transition-all duration-500 overflow-hidden flex flex-col justify-between">
                                    
                                    {{-- Image Showcase Container --}}
                                    <div class="relative {{ $isFullWidth ? 'aspect-[16/9] sm:aspect-[21/9]' : 'aspect-[4/3] sm:aspect-[1/1]' }} bg-[#E9DDCC]/30 overflow-hidden">
                                        @if(!empty($cardImage))
                                            <img src="{{ $cardImage }}"
                                                 alt="{{ $category->name }}"
                                                 loading="lazy"
                                                 onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out select-none">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-[#F5EEE4] to-[#E9DDCC] flex items-center justify-center">
                                                <span class="text-2xl font-bold text-[#A85F3D]/50">س</span>
                                            </div>
                                        @endif
                                        
                                        {{-- Subtle vignette & top badge --}}
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                                        
                                        <div class="absolute top-4 start-4">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-[#FAF7F1]/90 text-[#3B3029] border border-[#C5A46D]/30 backdrop-blur-xs shadow-xs">
                                                {{ $category->name }}
                                            </span>
                                        </div>

                                        <div class="absolute bottom-3 end-3">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold text-white bg-black/50 backdrop-blur-xs">
                                                {{ $category->products_count }} {{ current_locale() === 'ar' ? 'قطع' : 'items' }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Card Meta & Call to Action --}}
                                    <div class="p-5 sm:p-6 flex items-center justify-between gap-3 bg-white border-t border-[#E9DDCC]/50">
                                        <div class="space-y-1">
                                            <h3 class="text-base sm:text-lg font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition duration-200">
                                                {{ $category->name }}
                                            </h3>

                                            @if($category->description)
                                                <p class="text-[11px] text-[#3B3029]/65 line-clamp-1">
                                                    {{ $category->description }}
                                                </p>
                                            @endif
                                        </div>

                                        {{-- Gold Hover Action Pill --}}
                                        <span class="w-9 h-9 rounded-full bg-[#FAF7F1] border border-[#E9DDCC] group-hover:border-[#C5A46D] group-hover:bg-[#C5A46D] text-[#3B3029] group-hover:text-white flex items-center justify-center text-sm font-bold transition-all duration-300 shrink-0 rtl:rotate-180 shadow-2xs">
                                            &rarr;
                                        </span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>
            @else
                {{-- Fallback Balanced Grid (if less than 4 categories) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($categories as $index => $category)
                        @php
                            $catSlug = localized_slug($category);
                            $catUrl = route('frontend.categories.show', ['locale' => current_locale(), 'slug' => $catSlug]);
                            $imageUrl = $category->image_url;
                        @endphp
                        <a href="{{ $catUrl }}"
                           class="group bg-white rounded-3xl border border-[#E9DDCC] hover:border-[#C5A46D] overflow-hidden shadow-2xs hover:shadow-xl transition-all duration-500 flex flex-col justify-between">
                            <div class="relative aspect-[4/3] bg-[#E9DDCC] overflow-hidden">
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $category->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                
                                <div class="absolute top-4 start-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#FAF7F1]/90 text-[#3B3029] border border-[#C5A46D]/40">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 flex items-center justify-between">
                                <div>
                                    <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                        {{ $category->name }}
                                    </h3>
                                    <span class="text-xs text-[#3B3029]/60">
                                        {{ $category->products_count }} {{ current_locale() === 'ar' ? 'تصاميم متوفرة' : 'designs' }}
                                    </span>
                                </div>
                                <span class="w-8 h-8 rounded-full bg-[#FAF7F1] group-hover:bg-[#C5A46D] text-[#3B3029] group-hover:text-white flex items-center justify-center text-xs transition rtl:rotate-180">
                                    &rarr;
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endif
