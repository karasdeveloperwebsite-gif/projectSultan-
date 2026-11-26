@props(['section', 'data'])

@php
    $bgStyle = $section?->background_style ?? 'charcoal_dark';
    $bgClass = match ($bgStyle) {
        'light_ivory' => 'bg-[#FAF7F1] text-[#3B3029] border-[#E9DDCC]',
        'warm_sand' => 'bg-[#E9DDCC] text-[#3B3029] border-[#D8C7B0]',
        'white' => 'bg-white text-[#3B3029] border-[#E9DDCC]',
        default => 'bg-[#2B231D] text-[#FAF7F1] border-[#3B3029]',
    };
    $isDark = ($bgStyle !== 'light_ivory' && $bgStyle !== 'warm_sand' && $bgStyle !== 'white');
    $title = $section?->title ?: (current_locale() === 'ar' ? 'من النول إلى حياكة الثوب' : 'From Loom to Tailor');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'أسرار الحرفية والاعتناء بالنسيج الملكي' : 'The Secrets of Bespoke Craftsmanship & Royal Fabric Care');
    $content = $section?->content ?: (current_locale() === 'ar' 
        ? 'كل قطعة قماش في سلطان الأقمشة تبدأ رحلتها من خيوط مغزولة بعناية تحت إشراف نخبة الحرفيين العالميين. نحن نوثق ونحدد بدقة كثافة الخيوط، الوزن بالمتر المربع (GSM)، وخصائص الانسيابية والمرونة، لنمكنك أنت وخياطك الخاص من تنفيذ الثوب المثالي الذي يدوم لسنوات بثبات لا يتغير.' 
        : 'Every textile at Sultan Fabrics begins its journey with hand-selected filaments crafted by generational weavers. We document exact yarn count, fabric weight (GSM), breathability, and natural elasticity, empowering you and your master tailor to create a bespoke garment with impeccable silhouette and enduring comfort.');
    $buttonText = $section?->button_text ?: __('frontend.fabric_details');
    $buttonUrl = $section?->button_url ?: route('frontend.products.index');
    $imageUrl = $data['image_url'] ?? 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=1000&auto=format&fit=crop&q=80';
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

<section class="py-20 md:py-28 {{ $bgClass }} border-b overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            {{-- Text Content --}}
            <div class="lg:col-span-7 space-y-6 text-start">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full {{ $isDark ? 'bg-white/10 text-[#E9DDCC] border border-white/15' : 'bg-[#E9DDCC]/70 text-[#A85F3D]' }} text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                    <span>{{ $siteName }} — {{ current_locale() === 'ar' ? 'معايير الحرفية' : 'CRAFTSMANSHIP' }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.2] {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">
                    {{ $title }}
                </h2>

                @if($subtitle)
                    <p class="text-base sm:text-lg font-bold {{ $isDark ? 'text-[#E9DDCC]' : 'text-[#A85F3D]' }}">
                        {{ $subtitle }}
                    </p>
                @endif

                <div class="text-sm sm:text-base leading-relaxed space-y-4 font-normal {{ $isDark ? 'text-[#E9DDCC]/85' : 'text-[#3B3029]/80' }}">
                    {!! nl2br(e($content)) !!}
                </div>

                {{-- Craftsmanship Technical Specs Pillars --}}
                <div class="pt-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl {{ $isDark ? 'bg-white/5 border border-white/10' : 'bg-white border border-[#E9DDCC]' }}">
                        <span class="text-xs font-mono font-bold {{ $isDark ? 'text-[#A85F3D]' : 'text-[#A85F3D]' }} block mb-1">01. DENSITY</span>
                        <h4 class="text-sm font-bold {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">{{ current_locale() === 'ar' ? 'كثافة الغزل' : 'Yarn Density' }}</h4>
                        <p class="text-xs {{ $isDark ? 'text-[#E9DDCC]/70' : 'text-[#3B3029]/60' }} mt-1">{{ current_locale() === 'ar' ? 'حياكة متراصة تمنع التجعد وتدعم انسيابية الثوب' : 'Tight weaves ensuring wrinkle resistance and fluid drape.' }}</p>
                    </div>

                    <div class="p-4 rounded-2xl {{ $isDark ? 'bg-white/5 border border-white/10' : 'bg-white border border-[#E9DDCC]' }}">
                        <span class="text-xs font-mono font-bold {{ $isDark ? 'text-[#A85F3D]' : 'text-[#A85F3D]' }} block mb-1">02. WEIGHT</span>
                        <h4 class="text-sm font-bold {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">{{ current_locale() === 'ar' ? 'توازن الوزن' : 'Seasonal GSM' }}</h4>
                        <p class="text-xs {{ $isDark ? 'text-[#E9DDCC]/70' : 'text-[#3B3029]/60' }} mt-1">{{ current_locale() === 'ar' ? 'أوزان صيفية خفيفة وشتوية دافئة ومدروسة' : 'Lightweight breathable summer & warm winter weights.' }}</p>
                    </div>

                    <div class="p-4 rounded-2xl {{ $isDark ? 'bg-white/5 border border-white/10' : 'bg-white border border-[#E9DDCC]' }}">
                        <span class="text-xs font-mono font-bold {{ $isDark ? 'text-[#A85F3D]' : 'text-[#A85F3D]' }} block mb-1">03. BESPOKE</span>
                        <h4 class="text-sm font-bold {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">{{ current_locale() === 'ar' ? 'استشارة الخياط' : 'Tailor Sizing' }}</h4>
                        <p class="text-xs {{ $isDark ? 'text-[#E9DDCC]/70' : 'text-[#3B3029]/60' }} mt-1">{{ current_locale() === 'ar' ? 'حساب دقيق للأمتار لقص احترافي بلا هدر' : 'Precise meterage calculations for zero-waste tailoring.' }}</p>
                    </div>
                </div>

                @if($buttonText && $buttonUrl)
                    <div class="pt-4">
                        <a href="{{ $buttonUrl }}"
                           class="inline-flex items-center gap-2.5 px-8 py-4 rounded-xl text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5 {{ $isDark ? 'bg-[#A85F3D] hover:bg-[#935133] text-white' : 'bg-[#3B3029] hover:bg-[#2B231D] text-white' }}">
                            <span>{{ $buttonText }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Image --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl overflow-hidden border {{ $isDark ? 'border-white/15' : 'border-[#E9DDCC]' }} aspect-[4/5] bg-black/20 shadow-2xl relative group">
                    <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>
