<x-frontend-layout>
    <x-slot:title>
        {{ ($page?->meta_title ?: $page?->title) ?: __('frontend.about_brand') }}
    </x-slot:title>

    @php
        $locale = app()->getLocale();
    @endphp

    {{-- Dynamic Page Sliders (assigned to "about") - Starts immediately below navigation --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_ABOUT" variant="page" />

    {{-- Breadcrumb Ribbon --}}
    <nav class="bg-[#FAF7F1] border-b border-[#E9DDCC]/60 py-3.5" aria-label="Breadcrumb">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-xs">
            <ol class="flex items-center gap-2 text-[#3B3029]/70 font-medium">
                <li>
                    <a href="{{ route('frontend.home', ['locale' => $locale]) }}" class="hover:text-[#A85F3D] transition">
                        {{ __('frontend.home') }}
                    </a>
                </li>
                <li class="opacity-40">/</li>
                <li class="text-[#A85F3D] font-bold" aria-current="page">
                    {{ __('frontend.about') }}
                </li>
            </ol>
            <span class="text-[11px] font-mono tracking-wider text-[#A85F3D] uppercase hidden sm:inline-block">
                {{ $locale === 'ar' ? 'سلطان الأقمشة &bull; قصة نسيج' : 'SULTAN FABRICS &bull; THE STORY' }}
            </span>
        </div>
    </nav>

    {{-- Legacy Page-Linked Hero Slider if configured on a different page_key --}}
    @if($page && $page->show_slider && $page->slider && $page->slider->image_url && $page->slider->page_key !== \App\Models\Slider::PAGE_ABOUT)
        <section class="relative bg-[#3B3029] text-white overflow-hidden py-16 sm:py-24 border-b border-[#E9DDCC]">
            <div class="absolute inset-0 z-0 opacity-40">
                <img src="{{ $page->slider->image_url }}" alt="{{ $page->slider->title }}" class="w-full h-full object-cover">
            </div>
            <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-4">
                <span class="inline-block text-xs uppercase tracking-widest text-[#E9DDCC] font-bold">
                    {{ __('frontend.about_brand') }}
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
                    {{ $page->slider->title }}
                </h1>
                @if($page->slider->description)
                    <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                        {{ $page->slider->description }}
                    </p>
                @endif
            </div>
        </section>
    @endif

    {{-- Render Dynamic Page Sections (Builder) --}}
    @if($page && $page->activeSections->isNotEmpty())
        @foreach($page->activeSections as $section)
            <x-frontend.page-section :section="$section" />
        @endforeach
    @else
        {{-- =========================================================================
             PREMIUM EDITORIAL FALLBACK (When no active builder sections are stored)
             ========================================================================= --}}
        
        {{-- Section 01: Cinematic Editorial Hero --}}
        <section class="relative py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]/70 overflow-hidden">
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    <div class="lg:col-span-7 space-y-6 text-start">
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#E9DDCC]/60 text-[#A85F3D] border border-[#E9DDCC] text-xs font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D]"></span>
                            <span>{{ $locale === 'ar' ? 'سلطان الأقمشة &bull; ريادة النسيج الفاخر' : 'Sultan Fabrics &bull; Royal Textile Heritage' }}</span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-[1.25]">
                            {{ $locale === 'ar' ? 'الأناقة تبدأ من خيوط الأصالة' : 'Elegance Begins with Heritage Weaves' }}
                        </h1>

                        <p class="text-sm sm:text-base text-[#3B3029]/80 leading-relaxed font-normal">
                            {{ $locale === 'ar' 
                                ? 'منذ انطلاقتنا في عالم المنسوجات الراقية، وضعنا نصب أعيننا غاية واحدة: تقديم أقمشة استثنائية ترتقي بمظهر الرجل الشرقي وتمنحه حضوراً مهيباً. نتعاون مع أعرق مصانع النسيج في اليابان وإنجلترا وإيطاليا وسويسرا لتوفير خامات لا تضاهى.'
                                : 'Since our inception, Sultan Fabrics has pursued a singular vision: offering discerning gentlemen fabrics of incomparable drape, breathability, and distinction, sourced from heritage European and Japanese mills.' }}
                        </p>

                        <div class="pt-4 flex flex-wrap items-center gap-4">
                            <a href="{{ route('frontend.products.index', ['locale' => $locale]) }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                <span>{{ __('frontend.explore_fabrics') }}</span>
                                <span class="rtl:rotate-180">&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="relative group">
                            <div class="absolute -inset-2 rounded-3xl border border-[#C5A46D]/40 transform rotate-1 group-hover:rotate-0 transition duration-500 pointer-events-none"></div>
                            <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-4/5 bg-[#E9DDCC]">
                                <img src="{{ asset('images/why-us/cashmere-gold.webp') }}" 
                                     alt="{{ __('frontend.about_brand') }}" 
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
                                <div class="absolute bottom-5 start-5 end-5 p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-white/60 shadow-md">
                                    <span class="text-[10px] font-black tracking-widest text-[#A85F3D] uppercase block mb-1">
                                        {{ $locale === 'ar' ? 'أصالة الحياكة المصرية' : 'EGYPTIAN TEXTILE HERITAGE' }}
                                    </span>
                                    <p class="text-xs font-bold text-[#3B3029] leading-snug">
                                        {{ $locale === 'ar' ? 'خيوط طبيعية مختارة بعناية لأصحاب الذوق الرفيع' : 'Fine natural fibers selected for distinguished gentlemen' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 02: The Sultan Story --}}
        <section class="py-16 sm:py-24 bg-[#E9DDCC]/30 border-b border-[#E9DDCC] relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">
                        {{ $locale === 'ar' ? 'قصة المعلم سلطان &bull; أصالة وريادة' : 'The Sultan Legacy &bull; A Journey of Excellence' }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-tight">
                        {{ $locale === 'ar' ? 'قصة شغف وأصالة تمتد لعقود' : 'A Legacy of Craftsmanship & Heritage' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    <div class="lg:col-span-5 order-2 lg:order-1">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            <div class="absolute -top-3 -start-3 w-full h-full rounded-3xl border-2 border-[#C5A46D]/60 pointer-events-none"></div>
                            <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-2xl bg-white aspect-[3/4]">
                                <img src="{{ asset('images/placeholder-avatar.webp') }}" alt="المعلم سلطان" class="w-full h-full object-cover object-top">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#2B231D]/80 via-transparent to-transparent pointer-events-none"></div>
                                <div class="absolute bottom-4 start-4 end-4 p-4 rounded-2xl bg-white/95 backdrop-blur-md border border-[#E9DDCC] text-start shadow-md">
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <div>
                                            <span class="text-xs font-black text-[#3B3029] block">{{ $locale === 'ar' ? 'المعلم سلطان' : 'Al-Sultan' }}</span>
                                            <span class="text-[10px] text-[#A85F3D] font-bold uppercase tracking-wider">{{ $locale === 'ar' ? 'مؤسس الدار وخبير الأقمشة' : 'Founder & Master Clothier' }}</span>
                                        </div>
                                        <span class="text-xs font-mono font-bold text-[#C5A46D] px-2 py-0.5 rounded bg-[#FAF7F1] border border-[#E9DDCC]">
                                            {{ $locale === 'ar' ? 'منذ 1998' : 'Est. 1998' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-[#3B3029]/80 italic border-t border-[#E9DDCC]/60 pt-2 leading-relaxed">
                                        "{{ $locale === 'ar' ? 'الأناقة الحقيقية تبدأ من ملمس الخيط قبل أن تراه العين.' : 'True distinction begins at the weave, long before the eye perceives it.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 order-1 lg:order-2 space-y-6 text-start">
                        <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-10 shadow-xs space-y-6">
                            <div class="text-sm sm:text-base text-[#3B3029]/85 leading-relaxed space-y-4 font-normal">
                                <p>
                                    {{ $locale === 'ar'
                                        ? 'في سلطان للأقمشة، نؤمن بأن الثوب ليس مجرد رداء، بل هو هوية وأناقة وانعكاس لشخصية ترتقي فوق العادي. ننتقي كل طاقة قماش بعناية فائقة، مع مراعاة أدق معايير النعومة ومقاومة التجعد وثبات اللون، لنقدم لعملائنا تجربة لا تُضاهى.'
                                        : 'We believe luxury fabric is an authentic statement of prestige. Every bolt is rigorously inspected for texture, drape, and enduring color fastness.' }}
                                </p>
                            </div>

                            <div class="pt-6 border-t border-[#E9DDCC]/70">
                                <div class="flex items-center gap-2 mb-4">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B3029]">
                                        {{ $locale === 'ar' ? 'سلاسل التوريد والاعتماد الدولي' : 'Global Heritage Mill Partnerships' }}
                                    </h4>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <div class="p-3.5 rounded-2xl bg-[#FAF7F1] border border-[#E9DDCC]/80 text-center">
                                        <span class="block text-xl mb-1">🇯🇵</span>
                                        <h5 class="text-xs font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'اليابان' : 'Japan' }}</h5>
                                        <span class="text-[10px] text-[#3B3029]/65 font-medium block mt-0.5">{{ $locale === 'ar' ? 'أقطان وتترون فاخر' : 'Cotton & Tetron' }}</span>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#FAF7F1] border border-[#E9DDCC]/80 text-center">
                                        <span class="block text-xl mb-1">🇨🇭</span>
                                        <h5 class="text-xs font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'سويسرا' : 'Switzerland' }}</h5>
                                        <span class="text-[10px] text-[#3B3029]/65 font-medium block mt-0.5">{{ $locale === 'ar' ? 'قطن معالج فائق النعومة' : 'Treated Soft Cottons' }}</span>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#FAF7F1] border border-[#E9DDCC]/80 text-center">
                                        <span class="block text-xl mb-1">🇮🇹</span>
                                        <h5 class="text-xs font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'إيطاليا' : 'Italy' }}</h5>
                                        <span class="text-[10px] text-[#3B3029]/65 font-medium block mt-0.5">{{ $locale === 'ar' ? 'كتان وصوف ملكي' : 'Royal Wool & Linen' }}</span>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-[#FAF7F1] border border-[#E9DDCC]/80 text-center">
                                        <span class="block text-xl mb-1">🇬🇧</span>
                                        <h5 class="text-xs font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'إنجلترا' : 'England' }}</h5>
                                        <span class="text-[10px] text-[#3B3029]/65 font-medium block mt-0.5">{{ $locale === 'ar' ? 'أصواف شتوية راقية' : 'Classic Winter Wool' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 03: Our Identity (Value Pillars) --}}
        <section class="py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                        {{ $locale === 'ar' ? 'ركائز هويتنا ومعايير اختيارنا' : 'Our Identity & Distinctions' }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $locale === 'ar' ? 'لماذا يختار النخبة سلطان الأقمشة؟' : 'Why Discerning Clients Choose Sultan' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-7 shadow-xs hover:border-[#A85F3D]/60 hover:shadow-lg transition flex flex-col justify-between group">
                        <div class="space-y-4">
                            <span class="text-2xl font-black font-mono text-[#C5A46D] group-hover:text-[#A85F3D] transition">01</span>
                            <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                {{ $locale === 'ar' ? 'ألياف طبيعية 100%' : '100% Natural Fibers' }}
                            </h3>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'قطن مصري ناعم، صوف إنجليزي فخم، وحرير ياباني خالص خالٍ من الخلطات غير المطابقة للمواصفات.' : 'Pure Egyptian cotton, fine English wool, and Japanese silks free from substandard blends.' }}
                            </p>
                        </div>
                        <div class="pt-6 mt-4 border-t border-[#E9DDCC]/50">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A85F3D]">{{ $locale === 'ar' ? 'معيار معتمد' : 'Verified Standard' }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-7 shadow-xs hover:border-[#A85F3D]/60 hover:shadow-lg transition flex flex-col justify-between group">
                        <div class="space-y-4">
                            <span class="text-2xl font-black font-mono text-[#C5A46D] group-hover:text-[#A85F3D] transition">02</span>
                            <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                {{ $locale === 'ar' ? 'استيراد حصري مباشر' : 'Direct Heritage Mills' }}
                            </h3>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'شراكات وثيقة ومباشرة مع أشهر دور النسيج العالمية العريقة دون وسطاء لضمان الأصالة.' : 'Close direct partnerships with renowned historical mills in Europe and Asia without intermediaries.' }}
                            </p>
                        </div>
                        <div class="pt-6 mt-4 border-t border-[#E9DDCC]/50">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A85F3D]">{{ $locale === 'ar' ? 'معيار معتمد' : 'Verified Standard' }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-7 shadow-xs hover:border-[#A85F3D]/60 hover:shadow-lg transition flex flex-col justify-between group">
                        <div class="space-y-4">
                            <span class="text-2xl font-black font-mono text-[#C5A46D] group-hover:text-[#A85F3D] transition">03</span>
                            <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                {{ $locale === 'ar' ? 'استشارات الأمتار والتفصيل' : 'Bespoke Sizing Consultation' }}
                            </h3>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'توجيه دقيق لحساب الأمتار والوزن الأنسب لكل ثوب وخياط دون أي هدر في الطاقة النسيجية.' : 'Precision guidance calculating ideal meterage and fabric weight tailored to every silhouette.' }}
                            </p>
                        </div>
                        <div class="pt-6 mt-4 border-t border-[#E9DDCC]/50">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A85F3D]">{{ $locale === 'ar' ? 'معيار معتمد' : 'Verified Standard' }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-7 shadow-xs hover:border-[#A85F3D]/60 hover:shadow-lg transition flex flex-col justify-between group">
                        <div class="space-y-4">
                            <span class="text-2xl font-black font-mono text-[#C5A46D] group-hover:text-[#A85F3D] transition">04</span>
                            <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                {{ $locale === 'ar' ? 'ضمان الجودة الملكي' : 'Royal Quality Guarantee' }}
                            </h3>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'ضمان كامل ضد التنميش أو تغير الألوان مع الاستخدام، ليدوم ثوبك رونقاً وهيبة على الدوام.' : 'Complete guarantee against pilling and color fading, preserving majesty across seasons.' }}
                            </p>
                        </div>
                        <div class="pt-6 mt-4 border-t border-[#E9DDCC]/50">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A85F3D]">{{ $locale === 'ar' ? 'معيار معتمد' : 'Verified Standard' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 04: Our Craftsmanship --}}
        <section class="py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC] relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                        {{ $locale === 'ar' ? 'أسرار الحرفية والنقاء النسيجي' : 'Textile Mastery & Natural Fibers' }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $locale === 'ar' ? 'حرفية النسيج وجودة الخامات' : 'Masterful Weave Artistry' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <div class="lg:col-span-5">
                        <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-4/3 bg-[#E9DDCC] group">
                            <img src="{{ asset('images/why-us/tailor-cut.webp') }}" alt="حرفية النسيج" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                            <div class="absolute bottom-4 start-4 end-4 p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-white/60">
                                <span class="text-[10px] font-bold text-[#A85F3D] uppercase tracking-wider block mb-0.5">
                                    {{ $locale === 'ar' ? 'فلسفة الجودة' : 'QUALITY PHILOSOPHY' }}
                                </span>
                                <p class="text-xs font-bold text-[#3B3029] italic leading-snug">
                                    "{{ $locale === 'ar' ? 'الجودة في سلطان الأقمشة ليست مجرد ادعاء، بل ملمس يُدرك باليد قبل أن تراه العين.' : 'At Sultan Fabrics, quality is an unmistakable tactile reality.' }}"
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-4">
                        <div class="bg-white rounded-2xl p-5 border border-[#E9DDCC] shadow-2xs">
                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                <h3 class="text-sm font-bold text-[#3B3029]">
                                    {{ $locale === 'ar' ? 'أقطان الجيزة المصرية فائقة الطول' : 'Extra-Long Staple Giza Cotton' }}
                                </h3>
                                <span class="text-[10px] font-mono font-bold text-[#A85F3D] px-2.5 py-0.5 rounded-full bg-[#FAF7F1] border border-[#E9DDCC]">
                                    Giza 45 / 87
                                </span>
                            </div>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'نعومة حريرية طبيعية ومتانة استثنائية تقاوم الغسيل المتكرر وتمنح الثوب رونقاً ملكياً.' : 'Unrivaled natural silkiness and enduring weave strength.' }}
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-[#E9DDCC] shadow-2xs">
                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                <h3 class="text-sm font-bold text-[#3B3029]">
                                    {{ $locale === 'ar' ? 'أصواف إنجليزية وأسترالية فاخرة' : 'English & Australian Super Wools' }}
                                </h3>
                                <span class="text-[10px] font-mono font-bold text-[#A85F3D] px-2.5 py-0.5 rounded-full bg-[#FAF7F1] border border-[#E9DDCC]">
                                    Super 120s - 160s
                                </span>
                            </div>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'عزل حراري متوازن وانسدال مهيب للثوب والبدلة الشتوية مع لمسة ملمس راقية.' : 'Optimal thermal balance and stately silhouette drape.' }}
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-[#E9DDCC] shadow-2xs">
                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                <h3 class="text-sm font-bold text-[#3B3029]">
                                    {{ $locale === 'ar' ? 'تترون وحرير ياباني خالص' : 'Pure Japanese Silk & Tetron' }}
                                </h3>
                                <span class="text-[10px] font-mono font-bold text-[#A85F3D] px-2.5 py-0.5 rounded-full bg-[#FAF7F1] border border-[#E9DDCC]">
                                    Kurabo / Toyobo
                                </span>
                            </div>
                            <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                {{ $locale === 'ar' ? 'برودة صيفية فائقة وثبات ناصع للبياض طوال اليوم ومقاومة التجعد.' : 'Crisp summer cooling with lasting pure white radiance.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 05: Counters Redesign --}}
        <section class="py-14 sm:py-20 bg-white border-b border-[#E9DDCC] relative overflow-hidden"
                 x-data="{ visible: false }"
                 x-intersect.once="visible = true">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                        {{ $locale === 'ar' ? 'أرقام تعكس مكانتنا وريادتنا' : 'Metrics Reflecting Our Distinction' }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                        {{ $locale === 'ar' ? 'إنجازات بنيت على مدار عقود' : 'Milestones Built on Decades of Excellence' }}
                    </h2>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x rtl:sm:divide-x-reverse divide-[#E9DDCC]">
                    <div class="py-6 px-4 sm:px-8 text-center transition-all duration-700" :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#A85F3D] tracking-tight mb-2">25+</div>
                        <div class="text-xs sm:text-sm font-bold text-[#625349] leading-snug">{{ $locale === 'ar' ? 'سنة من الخبرة العريقة' : 'Years Heritage' }}</div>
                    </div>
                    <div class="py-6 px-4 sm:px-8 text-center transition-all duration-700" :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 120ms;">
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#A85F3D] tracking-tight mb-2">500+</div>
                        <div class="text-xs sm:text-sm font-bold text-[#625349] leading-snug">{{ $locale === 'ar' ? 'طاقة قماش ملكي حصري' : 'Exclusive Weaves' }}</div>
                    </div>
                    <div class="py-6 px-4 sm:px-8 text-center transition-all duration-700" :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 240ms;">
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#A85F3D] tracking-tight mb-2">10,000+</div>
                        <div class="text-xs sm:text-sm font-bold text-[#625349] leading-snug">{{ $locale === 'ar' ? 'عميل نخبة واستشارات VIP' : 'VIP Clients' }}</div>
                    </div>
                    <div class="py-6 px-4 sm:px-8 text-center transition-all duration-700" :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'" style="transition-delay: 360ms;">
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#A85F3D] tracking-tight mb-2">100%</div>
                        <div class="text-xs sm:text-sm font-bold text-[#625349] leading-snug">{{ $locale === 'ar' ? 'خامات وألياف طبيعية موثقة' : 'Pure Natural Fibers' }}</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 06: Vision & Mission (Deep Olive) --}}
        <section class="py-16 sm:py-24 bg-[#424936] text-[#FAF7F1] border-b border-[#E9DDCC]/30 relative overflow-hidden">
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#C5A46D] block">
                        {{ $locale === 'ar' ? 'دستور الجودة والرؤية المستقبلية' : 'Manifesto of Distinction' }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        {{ $locale === 'ar' ? 'رؤيتنا ورسالتنا وقيمنا' : 'Vision, Mission & Core Values' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="rounded-3xl p-8 bg-white/5 border border-white/10 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D] flex items-center justify-center text-xl font-bold">👁️</div>
                        <h3 class="text-xl font-black text-white">{{ $locale === 'ar' ? 'رؤيتنا' : 'Our Vision' }}</h3>
                        <p class="text-xs sm:text-sm text-[#FAF7F1]/85 leading-relaxed">
                            {{ $locale === 'ar' ? 'أن نكون الوجهة الأولى والمرجع الأوثق لعشاق الأقمشة الملكية الراقية في العالم العربي.' : 'To be the preeminent destination and benchmark for royal menswear fabrics in the region.' }}
                        </p>
                    </div>

                    <div class="rounded-3xl p-8 bg-white/5 border border-white/10 space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D] flex items-center justify-center text-xl font-bold">🏛️</div>
                        <h3 class="text-xl font-black text-white">{{ $locale === 'ar' ? 'رسالتنا' : 'Our Mission' }}</h3>
                        <p class="text-xs sm:text-sm text-[#FAF7F1]/85 leading-relaxed">
                            {{ $locale === 'ar' ? 'تزويد عملائنا بأفخر المنسوجات الطبيعية مباشرة من مصانعها العالمية مع تقديم استشارات تفصيل دقيقة واحترافية.' : 'Supplying clients with elite natural fabrics direct from global mills accompanied by bespoke tailoring guidance.' }}
                        </p>
                    </div>
                </div>

                <div class="pt-6 border-t border-white/10">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-[#C5A46D] text-center mb-6">
                        {{ $locale === 'ar' ? 'القيم الجوهرية الثابتة' : 'Core Enduring Principles' }}
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-6 rounded-2xl bg-black/15 border border-white/5 space-y-2 text-start">
                            <h5 class="text-sm font-bold text-white">{{ $locale === 'ar' ? 'الأصالة المطلقة' : 'Absolute Authenticity' }}</h5>
                            <p class="text-xs text-[#FAF7F1]/75 leading-relaxed">{{ $locale === 'ar' ? 'خامات طبيعية 100% مع شهادات المنشأ الأصلية.' : '100% natural weaves with certified mill provenance.' }}</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-black/15 border border-white/5 space-y-2 text-start">
                            <h5 class="text-sm font-bold text-white">{{ $locale === 'ar' ? 'دقة الانتقاء' : 'Masterful Curation' }}</h5>
                            <p class="text-xs text-[#FAF7F1]/75 leading-relaxed">{{ $locale === 'ar' ? 'فحص دقيق لكثافة النسيج وثبات الألوان والملمس.' : 'Meticulous verification of yarn count, drape, and colorfastness.' }}</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-black/15 border border-white/5 space-y-2 text-start">
                            <h5 class="text-sm font-bold text-white">{{ $locale === 'ar' ? 'الخدمة الملكية' : 'Royal Service' }}</h5>
                            <p class="text-xs text-[#FAF7F1]/75 leading-relaxed">{{ $locale === 'ar' ? 'استشارات مخصصة لتحديد الأمتار والوزن المناسب.' : 'Bespoke meterage recommendations for distinguished clients.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 07: Final Brand CTA --}}
        @php
            $whatsNumber = \App\Models\Setting::get('whatsapp_number', '201000000000');
            $whatsUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsNumber) . '?text=' . urlencode('مرحباً، أود استشارة خبير الأقمشة لدى سلطان الأقمشة.');
        @endphp
        <section class="py-16 sm:py-24 bg-[#3B3029] text-white border-b border-[#E9DDCC] relative overflow-hidden">
            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#C5A46D] text-xs font-bold uppercase tracking-wider border border-white/15">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                    <span>{{ $locale === 'ar' ? 'استشارات النسيج والتفصيل الملكي' : 'Bespoke Fabric Consultation' }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ $locale === 'ar' ? 'هل ترغب في استشارة خبير النسيج الخاص بنا؟' : 'Would You Like to Consult Our Fabric Specialist?' }}
                </h2>

                <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                    {{ $locale === 'ar' ? 'تواصل معنا فورياً لتحديد الأمتار الدقيقة لقص ثوبك ومعاينة العينات في المعرض.' : 'Connect immediately to verify meterage and review swatch samples in our showroom.' }}
                </p>

                <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ $whatsUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2.5 px-8 py-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.769.815 2.791.815 3.182 0 5.77-2.587 5.77-5.768 0-3.181-2.588-5.767-5.77-5.77zm0 10.455c-.887 0-1.745-.245-2.484-.71l-.178-.113-1.844.483.492-1.796-.123-.197c-.506-.807-.773-1.745-.773-2.709 0-2.617 2.129-4.746 4.746-4.746 2.617 0 4.746 2.129 4.746 4.746 0 2.617-2.129 4.746-4.746 4.746z"/></svg>
                        <span>{{ $locale === 'ar' ? 'محادثة فورية عبر واتساب' : 'Chat on WhatsApp' }}</span>
                    </a>

                    <a href="{{ route('frontend.products.index', ['locale' => $locale]) }}"
                       class="inline-flex items-center gap-2 px-8 py-4 rounded-xl text-xs sm:text-sm font-bold text-[#3B3029] bg-[#FAF7F1] hover:bg-white border border-[#E9DDCC] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <span>{{ __('frontend.explore_catalog') }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>
    @endif
</x-frontend-layout>
