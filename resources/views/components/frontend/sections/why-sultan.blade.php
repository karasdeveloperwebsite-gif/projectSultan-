@props(['section' => null, 'data' => []])

@php
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $title = current_locale() === 'ar' ? 'لماذا يختار النخبة سلطان الأقمشة' : 'Why The Connoisseurs Choose Sultan Fabrics';
    $subtitle = current_locale() === 'ar' ? 'معايير ملكية صارمة في اختيار الألياف والمنسوجات الرجالية' : 'Uncompromising Royal Standards in Curating Premier Textiles';
@endphp

<section class="py-20 md:py-28 bg-[#FAF7F1] border-b border-[#E9DDCC]/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="max-w-2xl mx-auto text-center mb-16 space-y-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#E9DDCC]/70 text-[#A85F3D] text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                <span>{{ current_locale() === 'ar' ? 'المعايير السلطانية' : 'THE SULTAN STANDARD' }}</span>
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight">
                {{ $title }}
            </h2>
            <p class="text-xs sm:text-base text-[#3B3029]/70 leading-relaxed font-normal">
                {{ $subtitle }}
            </p>
        </div>

        {{-- 4 Pillar Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Pillar 1 --}}
            <div class="p-8 rounded-3xl bg-white border border-[#E9DDCC] shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 hover:-translate-y-1 transition-all duration-300 text-start space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center font-bold text-xl shadow-2xs">
                    🌱
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#3B3029]">
                    {{ __('frontend.trust_natural_fibers') }}
                </h3>
                <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed font-normal">
                    {{ __('frontend.trust_natural_desc') }}
                </p>
            </div>

            {{-- Pillar 2 --}}
            <div class="p-8 rounded-3xl bg-white border border-[#E9DDCC] shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 hover:-translate-y-1 transition-all duration-300 text-start space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center font-bold text-xl shadow-2xs">
                    🏛️
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#3B3029]">
                    {{ __('frontend.trust_heritage') }}
                </h3>
                <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed font-normal">
                    {{ __('frontend.trust_heritage_desc') }}
                </p>
            </div>

            {{-- Pillar 3 --}}
            <div class="p-8 rounded-3xl bg-white border border-[#E9DDCC] shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 hover:-translate-y-1 transition-all duration-300 text-start space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center font-bold text-xl shadow-2xs">
                    ✂️
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#3B3029]">
                    {{ __('frontend.trust_tailoring') }}
                </h3>
                <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed font-normal">
                    {{ __('frontend.trust_tailoring_desc') }}
                </p>
            </div>

            {{-- Pillar 4 --}}
            <div class="p-8 rounded-3xl bg-white border border-[#E9DDCC] shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 hover:-translate-y-1 transition-all duration-300 text-start space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center font-bold text-xl shadow-2xs">
                    🛡️
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#3B3029]">
                    {{ __('frontend.guarantee_title') }}
                </h3>
                <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed font-normal">
                    {{ __('frontend.guarantee_desc') }}
                </p>
            </div>
        </div>
    </div>
</section>
