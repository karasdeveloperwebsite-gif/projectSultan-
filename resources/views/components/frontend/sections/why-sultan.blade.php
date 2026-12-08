@props(['section' => null, 'data' => []])

@php
    $locale = current_locale();
    $title = $section?->title ?: ($locale === 'ar' ? 'لماذا يختار النخبة سلطان الأقمشة' : 'Why Connoisseurs Choose Sultan Fabrics');
    $subtitle = $section?->subtitle ?: ($locale === 'ar' ? 'معايير ملكية صارمة في اختيار الألياف والمنسوجات الرجالية' : 'Uncompromising Royal Standards in Curating Premier Textiles');

    $pillars = [
        [
            'icon' => 'sprout',
            'title' => __('frontend.trust_natural_fibers'),
            'desc' => __('frontend.trust_natural_desc'),
            'num' => '01',
        ],
        [
            'icon' => 'landmark',
            'title' => __('frontend.trust_heritage'),
            'desc' => __('frontend.trust_heritage_desc'),
            'num' => '02',
        ],
        [
            'icon' => 'scissors',
            'title' => __('frontend.trust_tailoring'),
            'desc' => __('frontend.trust_tailoring_desc'),
            'num' => '03',
        ],
        [
            'icon' => 'shield-check',
            'title' => __('frontend.guarantee_title'),
            'desc' => __('frontend.guarantee_desc'),
            'num' => '04',
        ],
    ];
@endphp

<section class="py-16 md:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div data-motion="reveal" class="max-w-2xl mx-auto text-center mb-12 sm:mb-14 space-y-3">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#E9DDCC]/70 text-[#A85F3D] border border-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                <span>{{ $locale === 'ar' ? 'المعايير السلطانية' : 'THE SULTAN STANDARD' }}</span>
            </div>
            <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight leading-snug">
                {{ $title }}
            </h2>
            <p class="text-sm sm:text-base text-[#625349] leading-relaxed font-normal">
                {{ $subtitle }}
            </p>
        </div>

        {{-- 4 Pillar Cards --}}
        <div data-motion="stagger-group" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($pillars as $pillar)
                <article data-motion="stagger-item"
                         class="group p-6 sm:p-7 rounded-2xl bg-white border border-[#E9DDCC] hover:border-[#C5A46D] shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-start flex flex-col justify-between gap-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-xl bg-[#F5EEE4] text-[#A85F3D] group-hover:bg-[#A85F3D] group-hover:text-white flex items-center justify-center transition-colors duration-200">
                                <x-ui.icon :name="$pillar['icon']" class="w-6 h-6" />
                            </div>
                            <span class="text-xs font-mono font-bold text-[#C5A46D] tabular-nums">{{ $pillar['num'] }}</span>
                        </div>

                        <h3 class="text-lg font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition-colors leading-snug">
                            {{ $pillar['title'] }}
                        </h3>

                        <p class="text-xs sm:text-sm text-[#625349] leading-relaxed font-normal">
                            {{ $pillar['desc'] }}
                        </p>
                    </div>

                    <div class="h-px w-10 bg-[#C5A46D]/50 group-hover:w-full transition-all duration-500"></div>
                </article>
            @endforeach
        </div>
    </div>
</section>
