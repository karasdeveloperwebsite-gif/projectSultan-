@props(['section'])

@php
    $locale = app()->getLocale();
    $config = is_array($section->configuration) ? $section->configuration : [];
    $title = $section->title;
    $subtitle = $section->subtitle;
    $content = $section->content;

    // Resolve dynamic primary image from HasMedia or configuration fallback
    $primaryImage = $section->primaryImage;
    $imageUrl = $primaryImage?->url ?? $config['image_url'] ?? null;
    $imageAlt = $locale === 'ar' 
        ? ($primaryImage?->alt_text_ar ?: $title) 
        : ($primaryImage?->alt_text_en ?: $title);
@endphp

@switch($section->type)
    {{-- =========================================================================
         1. INTRODUCTION SECTION — Luxury Editorial Opening
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_INTRODUCTION)
        @php
            $bgStyle = $config['background_style'] ?? 'ivory';
            $bgClasses = match($bgStyle) {
                'white' => 'bg-white',
                'sand' => 'bg-[#E9DDCC]/40',
                'olive' => 'bg-[#424936] text-[#FAF7F1]',
                'charcoal' => 'bg-[#3B3029] text-[#FAF7F1]',
                default => 'bg-[#FAF7F1]',
            };
            $isDark = in_array($bgStyle, ['olive', 'charcoal']);
            $layout = $config['layout'] ?? 'image_right';
            $btnText = $locale === 'ar' ? ($config['button_text_ar'] ?? null) : ($config['button_text_en'] ?? null);
            $btnUrl = $config['button_url'] ?? route('frontend.products.index', ['locale' => $locale]);
            $effectiveImage = $imageUrl ?: asset('images/why-us/cashmere-gold.webp');
        @endphp
        <section class="relative py-16 sm:py-24 {{ $bgClasses }} border-b border-[#E9DDCC]/70 overflow-hidden">
            {{-- Subtle textile weave decorative background lines --}}
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#3B3029 1px, transparent 1px); background-size: 24px 24px;"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center {{ $layout === 'image_left' ? 'lg:flex-row-reverse' : '' }}">
                    
                    {{-- Textual Narrative Column --}}
                    <div class="lg:col-span-7 space-y-6 text-start">
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full {{ $isDark ? 'bg-white/10 text-[#C5A46D] border border-white/15' : 'bg-[#E9DDCC]/60 text-[#A85F3D] border border-[#E9DDCC]' }} text-xs font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D]"></span>
                            <span>{{ $subtitle ?: ($locale === 'ar' ? 'سلطان الأقمشة &bull; ريادة النسيج الفاخر' : 'Sultan Fabrics &bull; Royal Textile Heritage') }}</span>
                        </div>

                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black {{ $isDark ? 'text-white' : 'text-[#3B3029]' }} tracking-tight leading-[1.25]">
                            {{ $title }}
                        </h2>

                        @if($content)
                            <div class="text-sm sm:text-base leading-relaxed {{ $isDark ? 'text-[#FAF7F1]/85' : 'text-[#3B3029]/80' }} space-y-4 font-normal">
                                {!! nl2br(e($content)) !!}
                            </div>
                        @endif

                        {{-- Action Button & VIP Indicator --}}
                        <div class="pt-4 flex flex-wrap items-center gap-4">
                            @if($btnText && $btnUrl)
                                <a href="{{ $btnUrl }}"
                                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                    <span>{{ $btnText }}</span>
                                    <span class="rtl:rotate-180">&rarr;</span>
                                </a>
                            @endif
                            <div class="flex items-center gap-2 text-xs {{ $isDark ? 'text-[#FAF7F1]/70' : 'text-[#3B3029]/60' }} font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#C5A46D]"></span>
                                <span>{{ $locale === 'ar' ? 'أقمشة مختارة بعناية من أعرق المصانع' : 'Masterfully curated from world-renowned mills' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Large Editorial Image Composition --}}
                    <div class="lg:col-span-5">
                        <div class="relative group">
                            {{-- Decorative offset accent frame --}}
                            <div class="absolute -inset-2 rounded-3xl border border-[#C5A46D]/40 transform {{ $layout === 'image_left' ? '-rotate-1' : 'rotate-1' }} group-hover:rotate-0 transition duration-500 pointer-events-none"></div>
                            
                            <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-4/5 bg-[#E9DDCC]">
                                <img src="{{ $effectiveImage }}" alt="{{ $imageAlt }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>

                                {{-- Editorial Floating Badge --}}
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
        @break

    {{-- =========================================================================
         2. THE SULTAN STORY SECTION — Dedicated Founder Portrait & Storytelling
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_OUR_STORY)
        @php
            $badges = $config['badges'] ?? $config['sourcing'] ?? [];
            $sultanQuote = $locale === 'ar' 
                ? ($config['sultan_quote_ar'] ?? 'الأناقة الحقيقية تبدأ من ملمس الخيط قبل أن تراه العين.') 
                : ($config['sultan_quote_en'] ?? 'True distinction begins at the weave, long before the eye perceives it.');
            $historyYear = $config['history_year'] ?? '1998';
            $sultanPortrait = $imageUrl ?: asset('images/placeholder-avatar.webp');
        @endphp
        <section class="py-16 sm:py-24 bg-[#E9DDCC]/30 border-b border-[#E9DDCC] relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                {{-- Editorial Section Header --}}
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">
                        {{ $subtitle ?: ($locale === 'ar' ? 'قصة المعلم سلطان &bull; أصالة وريادة' : 'The Sultan Legacy &bull; A Journey of Excellence') }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-tight">
                        {{ $title }}
                    </h2>
                </div>

                {{-- Two-Column Asymmetric Storytelling Layout --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    
                    {{-- Column A: Dedicated Sultan Portrait with Luxury Framing --}}
                    <div class="lg:col-span-5 order-2 lg:order-1">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            {{-- Champagne Gold Accent Offset Box --}}
                            <div class="absolute -top-3 -start-3 w-full h-full rounded-3xl border-2 border-[#C5A46D]/60 pointer-events-none"></div>

                            {{-- Portrait Container --}}
                            <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-2xl bg-white aspect-[3/4] group">
                                <img src="{{ $sultanPortrait }}" alt="{{ $imageAlt ?: 'المعلم سلطان' }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-top group-hover:scale-102 transition duration-700">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-[#2B231D]/80 via-transparent to-transparent pointer-events-none"></div>

                                {{-- Founder Seal Plaque --}}
                                <div class="absolute bottom-4 start-4 end-4 p-4 rounded-2xl bg-white/95 backdrop-blur-md border border-[#E9DDCC] text-start shadow-md">
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <div>
                                            <span class="text-xs font-black text-[#3B3029] block">
                                                {{ $locale === 'ar' ? 'المعلم سلطان' : 'Al-Sultan' }}
                                            </span>
                                            <span class="text-[10px] text-[#A85F3D] font-bold uppercase tracking-wider">
                                                {{ $locale === 'ar' ? 'مؤسس الدار وخبير الأقمشة' : 'Founder & Master Clothier' }}
                                            </span>
                                        </div>
                                        <span class="text-xs font-mono font-bold text-[#C5A46D] px-2 py-0.5 rounded bg-[#FAF7F1] border border-[#E9DDCC]">
                                            {{ $locale === 'ar' ? 'منذ ' . $historyYear : 'Est. ' . $historyYear }}
                                        </span>
                                    </div>
                                    @if($sultanQuote)
                                        <p class="text-[11px] text-[#3B3029]/80 italic border-t border-[#E9DDCC]/60 pt-2 leading-relaxed">
                                            "{{ $sultanQuote }}"
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Column B: Rich Story Narrative & Sourcing Heritage --}}
                    <div class="lg:col-span-7 order-1 lg:order-2 space-y-6 text-start">
                        <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-10 shadow-xs space-y-6">
                            @if($content)
                                <div class="text-sm sm:text-base text-[#3B3029]/85 leading-relaxed space-y-4 font-normal">
                                    {!! nl2br(e($content)) !!}
                                </div>
                            @endif

                            {{-- Heritage Sourcing Badges: Japan, Switzerland, Italy, England --}}
                            @if(count($badges) > 0)
                                <div class="pt-6 border-t border-[#E9DDCC]/70">
                                    <div class="flex items-center gap-2 mb-4">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B3029]">
                                            {{ $locale === 'ar' ? 'سلاسل التوريد والاعتماد الدولي' : 'Global Heritage Mill Partnerships' }}
                                        </h4>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        @foreach($badges as $badge)
                                            @php
                                                $cName = $locale === 'ar' ? ($badge['country_ar'] ?? $badge['country_en'] ?? '') : ($badge['country_en'] ?? $badge['country_ar'] ?? '');
                                                $cDesc = $locale === 'ar' ? ($badge['desc_ar'] ?? $badge['desc_en'] ?? $badge['note_ar'] ?? '') : ($badge['desc_en'] ?? $badge['desc_ar'] ?? $badge['note_ar'] ?? '');
                                            @endphp
                                            <div class="p-3.5 rounded-2xl bg-[#FAF7F1] border border-[#E9DDCC]/80 hover:border-[#A85F3D]/40 transition text-center group">
                                                <span class="block text-xl mb-1 group-hover:scale-110 transition">{{ $badge['flag'] ?? '🌐' }}</span>
                                                <h5 class="text-xs font-bold text-[#3B3029]">{{ $cName }}</h5>
                                                @if($cDesc)
                                                    <span class="text-[10px] text-[#3B3029]/65 font-medium block mt-0.5 leading-snug">{{ $cDesc }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </section>
        @break

    {{-- =========================================================================
         3. CRAFTSMANSHIP SECTION — Fabric Mastery & Pure Natural Fibers
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_CRAFTSMANSHIP)
        @php
            $features = $config['features'] ?? [];
            $quote = $locale === 'ar' 
                ? ($config['quote_ar'] ?? 'الجودة في سلطان الأقمشة ليست مجرد ادعاء، بل ملمس يُدرك باليد قبل أن تراه العين.') 
                : ($config['quote_en'] ?? 'At Sultan Fabrics, quality is an unmistakable tactile reality.');
            $craftsmanshipImage = $imageUrl ?: asset('images/why-us/tailor-cut.webp');
        @endphp
        <section class="py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC] relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                {{-- Section Title --}}
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                        {{ $subtitle ?: ($locale === 'ar' ? 'أسرار الحرفية والنقاء النسيجي' : 'Textile Mastery & Natural Fibers') }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 max-w-xl mx-auto leading-relaxed">
                            {{ $content }}
                        </p>
                    @endif
                </div>

                {{-- Craftsmanship Composition --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    
                    {{-- Visual Column --}}
                    <div class="lg:col-span-5">
                        <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-4/3 bg-[#E9DDCC] group">
                            <img src="{{ $craftsmanshipImage }}" alt="{{ $imageAlt ?: $title }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                            
                            <div class="absolute bottom-4 start-4 end-4 p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-white/60">
                                <span class="text-[10px] font-bold text-[#A85F3D] uppercase tracking-wider block mb-0.5">
                                    {{ $locale === 'ar' ? 'فلسفة الجودة' : 'QUALITY PHILOSOPHY' }}
                                </span>
                                <p class="text-xs font-bold text-[#3B3029] italic leading-snug">
                                    "{{ $quote }}"
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Features Stack --}}
                    <div class="lg:col-span-7 space-y-4">
                        @foreach($features as $feat)
                            @php
                                $fTitle = $locale === 'ar' ? ($feat['title_ar'] ?? $feat['title_en'] ?? '') : ($feat['title_en'] ?? $feat['title_ar'] ?? '');
                                $fDesc = $locale === 'ar' ? ($feat['desc_ar'] ?? $feat['desc_en'] ?? '') : ($feat['desc_en'] ?? $feat['desc_ar'] ?? '');
                                $fBadge = $feat['badge'] ?? null;
                            @endphp
                            <div class="bg-white rounded-2xl p-5 border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/50 hover:shadow-md transition group">
                                <div class="flex items-center justify-between gap-3 mb-1.5">
                                    <h3 class="text-sm font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                        {{ $fTitle }}
                                    </h3>
                                    @if($fBadge)
                                        <span class="text-[10px] font-mono font-bold text-[#A85F3D] px-2.5 py-0.5 rounded-full bg-[#FAF7F1] border border-[#E9DDCC]">
                                            {{ $fBadge }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                    {{ $fDesc }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>
        @break

    {{-- =========================================================================
         4. COUNTERS & STATISTICS REDESIGN — Minimal, Typographic, Viewport Subtle
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_COUNTER)
        @php
            $items = $config['items'] ?? [];
        @endphp
        <section class="py-14 sm:py-20 bg-white border-b border-[#E9DDCC] relative overflow-hidden"
                 x-data="{ visible: false }"
                 x-intersect.once="visible = true">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                @if($title)
                    <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                        @if($subtitle)
                            <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                                {{ $subtitle }}
                            </span>
                        @endif
                        <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                            {{ $title }}
                        </h2>
                        @if($content)
                            <p class="text-xs sm:text-sm text-[#3B3029]/70 leading-relaxed">
                                {{ $content }}
                            </p>
                        @endif
                    </div>
                @endif

                {{-- Editorial Clean Counter Columns with Fine Vertical Rules --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x rtl:sm:divide-x-reverse divide-[#E9DDCC]">
                    @foreach($items as $index => $stat)
                        @php
                            $statLabel = $locale === 'ar' ? ($stat['label_ar'] ?? $stat['label_en'] ?? '') : ($stat['label_en'] ?? $stat['label_ar'] ?? '');
                            $statNumber = $stat['number'] ?? '0';
                        @endphp
                        <div class="py-6 px-4 sm:px-8 text-center transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                             style="transition-delay: {{ $index * 120 }}ms;">
                            
                            {{-- Number in Grand Typographic Prestige --}}
                            <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-2 font-sans select-none">
                                <span class="text-[#A85F3D]">{{ $statNumber }}</span>
                            </div>

                            {{-- Clean Minimal Label --}}
                            <div class="text-xs sm:text-sm font-bold text-[#625349] leading-snug max-w-[200px] mx-auto">
                                {{ $statLabel }}
                            </div>

                            @if(!empty($stat['icon']))
                                <span class="inline-block text-xs text-[#A85F3D]/60 mt-2 font-mono">
                                    {{ $stat['icon'] }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
        @break

    {{-- =========================================================================
         5. OUR IDENTITY & VALUE PILLARS (WHY CHOOSE US)
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_WHY_CHOOSE_US)
        @php
            $pillars = $config['pillars'] ?? [];
        @endphp
        <section class="py-16 sm:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                        {{ $subtitle ?: ($locale === 'ar' ? 'ركائز هويتنا ومعايير اختيارنا' : 'Our Identity & Distinctions') }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                            {{ $content }}
                        </p>
                    @endif
                </div>

                {{-- Asymmetric Editorial Multi-Column Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($pillars as $pIdx => $pillar)
                        @php
                            $pTitle = $locale === 'ar' ? ($pillar['title_ar'] ?? $pillar['title_en'] ?? '') : ($pillar['title_en'] ?? $pillar['title_ar'] ?? '');
                            $pDesc = $locale === 'ar' ? ($pillar['desc_ar'] ?? $pillar['desc_en'] ?? '') : ($pillar['desc_en'] ?? $pillar['desc_ar'] ?? '');
                            $numStr = str_pad($pIdx + 1, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="bg-white rounded-3xl border border-[#E9DDCC] p-7 shadow-xs hover:border-[#A85F3D]/60 hover:shadow-lg transition duration-300 flex flex-col justify-between group">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-black font-mono text-[#C5A46D] group-hover:text-[#A85F3D] transition">
                                        {{ $numStr }}
                                    </span>
                                    <span class="text-lg opacity-70 group-hover:scale-110 transition">
                                        {{ $pillar['icon'] ?? '🛡️' }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition leading-snug">
                                    {{ $pTitle }}
                                </h3>
                                <p class="text-xs text-[#3B3029]/75 leading-relaxed">
                                    {{ $pDesc }}
                                </p>
                            </div>
                            <div class="pt-6 mt-4 border-t border-[#E9DDCC]/50">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#A85F3D]">
                                    {{ $locale === 'ar' ? 'معيار معتمد' : 'Verified Standard' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
        @break

    {{-- =========================================================================
         6. OUR VISION, MISSION, VALUES & GOALS — Deep Olive Statement Manifesto
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_VISION_MISSION)
        @php
            $visionActive = array_key_exists('vision_active', $config) ? (bool) $config['vision_active'] : true;
            $visionTitle = $locale === 'ar'
                ? ($config['vision_title_ar'] ?? 'رؤيتنا')
                : ($config['vision_title_en'] ?? 'Our Vision');
            $vision = $locale === 'ar'
                ? ($config['vision_ar'] ?? $config['vision_en'] ?? '')
                : ($config['vision_en'] ?? $config['vision_ar'] ?? '');
            $visionIcon = $config['vision_icon'] ?? '👁️';
            $visionImage = $config['vision_image_url'] ?? '';
            $showVision = $visionActive && trim((string) $vision) !== '';

            $missionActive = array_key_exists('mission_active', $config) ? (bool) $config['mission_active'] : true;
            $missionTitle = $locale === 'ar'
                ? ($config['mission_title_ar'] ?? 'رسالتنا')
                : ($config['mission_title_en'] ?? 'Our Mission');
            $mission = $locale === 'ar'
                ? ($config['mission_ar'] ?? $config['mission_en'] ?? '')
                : ($config['mission_en'] ?? $config['mission_ar'] ?? '');
            $missionIcon = $config['mission_icon'] ?? '🏛️';
            $missionImage = $config['mission_image_url'] ?? '';
            $showMission = $missionActive && trim((string) $mission) !== '';

            $rawValues = $config['values'] ?? [];
            if (is_string($rawValues) && trim($rawValues) !== '') {
                $rawValues = [[
                    'title_ar' => 'قيمنا الجوهرية',
                    'title_en' => 'Core Values',
                    'desc_ar' => $rawValues,
                    'desc_en' => $rawValues,
                    'is_active' => true,
                    'sort_order' => 1,
                ]];
            } elseif (! is_array($rawValues)) {
                $rawValues = [];
            }

            $activeValues = collect($rawValues)
                ->filter(fn ($v) => ! array_key_exists('is_active', $v) || (bool) $v['is_active'])
                ->sortBy(fn ($v, $idx) => (int) ($v['sort_order'] ?? $idx))
                ->values();

            $rawGoals = is_array($config['goals'] ?? null) ? $config['goals'] : [];
            $activeGoals = collect($rawGoals)
                ->filter(fn ($g) => ! array_key_exists('is_active', $g) || (bool) $g['is_active'])
                ->sortBy(fn ($g, $idx) => (int) ($g['sort_order'] ?? $idx))
                ->values();

            $hasAnyContent = $showVision || $showMission || $activeValues->isNotEmpty() || $activeGoals->isNotEmpty();
        @endphp
        @if($hasAnyContent)
        <section class="py-16 sm:py-24 bg-[#424936] text-[#FAF7F1] border-b border-[#E9DDCC]/30 relative overflow-hidden">
            {{-- Decorative Subtle Watermark --}}
            <div class="absolute -end-16 -top-16 w-96 h-96 rounded-full bg-white/5 blur-3xl pointer-events-none"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

                {{-- Header --}}
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#C5A46D] block">
                        {{ $subtitle ?: ($locale === 'ar' ? 'دستور الجودة والرؤية المستقبلية' : 'Manifesto of Distinction') }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#FAF7F1]/80 leading-relaxed">
                            {{ $content }}
                        </p>
                    @endif
                </div>

                {{-- Vision & Mission --}}
                @if($showVision || $showMission)
                    <div class="grid grid-cols-1 {{ ($showVision && $showMission) ? 'md:grid-cols-2' : '' }} gap-8">
                        @if($showVision)
                            <div class="rounded-3xl p-8 bg-white/5 border border-white/10 backdrop-blur-sm space-y-4 hover:border-[#C5A46D]/60 transition duration-300 text-start">
                                @if(!empty($visionImage))
                                    <img src="{{ $visionImage }}" alt="{{ $visionTitle }}" class="w-14 h-14 rounded-2xl object-cover border border-white/15">
                                @elseif(!empty($visionIcon))
                                    <div class="w-12 h-12 rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D] flex items-center justify-center text-xl font-bold">
                                        {{ $visionIcon }}
                                    </div>
                                @endif
                                <h3 class="text-xl font-black text-white">{{ $visionTitle }}</h3>
                                <p class="text-xs sm:text-sm text-[#FAF7F1]/85 leading-relaxed">{{ $vision }}</p>
                            </div>
                        @endif

                        @if($showMission)
                            <div class="rounded-3xl p-8 bg-white/5 border border-white/10 backdrop-blur-sm space-y-4 hover:border-[#C5A46D]/60 transition duration-300 text-start">
                                @if(!empty($missionImage))
                                    <img src="{{ $missionImage }}" alt="{{ $missionTitle }}" class="w-14 h-14 rounded-2xl object-cover border border-white/15">
                                @elseif(!empty($missionIcon))
                                    <div class="w-12 h-12 rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D] flex items-center justify-center text-xl font-bold">
                                        {{ $missionIcon }}
                                    </div>
                                @endif
                                <h3 class="text-xl font-black text-white">{{ $missionTitle }}</h3>
                                <p class="text-xs sm:text-sm text-[#FAF7F1]/85 leading-relaxed">{{ $mission }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Core Values Grid --}}
                @if($activeValues->isNotEmpty())
                    <div class="pt-6 border-t border-white/10">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-[#C5A46D] text-center mb-6">
                            {{ $locale === 'ar' ? 'القيم الجوهرية' : 'Core Values' }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach($activeValues as $val)
                                @php
                                    $vTitle = $locale === 'ar' ? ($val['title_ar'] ?? $val['title_en'] ?? '') : ($val['title_en'] ?? $val['title_ar'] ?? '');
                                    $vDesc = $locale === 'ar' ? ($val['desc_ar'] ?? $val['desc_en'] ?? '') : ($val['desc_en'] ?? $val['desc_ar'] ?? '');
                                    $vIcon = $val['icon'] ?? '';
                                @endphp
                                <div class="p-6 rounded-2xl bg-black/15 border border-white/5 space-y-2 text-start">
                                    <div class="flex items-center gap-2">
                                        @if(!empty($vIcon))
                                            <span class="text-base">{{ $vIcon }}</span>
                                        @else
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D]"></span>
                                        @endif
                                        <h5 class="text-sm font-bold text-white">{{ $vTitle }}</h5>
                                    </div>
                                    @if(!empty($vDesc))
                                        <p class="text-xs text-[#FAF7F1]/75 leading-relaxed">{{ $vDesc }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Strategic Goals Grid --}}
                @if($activeGoals->isNotEmpty())
                    <div class="pt-6 border-t border-white/10">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-[#C5A46D] text-center mb-6">
                            {{ $locale === 'ar' ? 'أهدافنا الاستراتيجية' : 'Our Goals' }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach($activeGoals as $goal)
                                @php
                                    $gTitle = $locale === 'ar' ? ($goal['title_ar'] ?? $goal['title_en'] ?? '') : ($goal['title_en'] ?? $goal['title_ar'] ?? '');
                                    $gDesc = $locale === 'ar' ? ($goal['desc_ar'] ?? $goal['desc_en'] ?? '') : ($goal['desc_en'] ?? $goal['desc_ar'] ?? '');
                                    $gIcon = $goal['icon'] ?? '';
                                    $gImage = $goal['image_url'] ?? '';
                                @endphp
                                <div class="p-6 rounded-2xl bg-white/5 border border-white/10 space-y-3 text-start hover:border-[#C5A46D]/50 transition">
                                    @if(!empty($gImage))
                                        <img src="{{ $gImage }}" alt="{{ $gTitle }}" class="w-full h-32 rounded-xl object-cover border border-white/10">
                                    @elseif(!empty($gIcon))
                                        <div class="w-10 h-10 rounded-xl bg-[#C5A46D]/20 text-[#C5A46D] flex items-center justify-center text-lg">
                                            {{ $gIcon }}
                                        </div>
                                    @endif
                                    <h5 class="text-sm font-bold text-white">{{ $gTitle }}</h5>
                                    @if(!empty($gDesc))
                                        <p class="text-xs text-[#FAF7F1]/75 leading-relaxed">{{ $gDesc }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </section>
        @endif
        @break

    {{-- =========================================================================
         7. CALL TO ACTION (CTA) — Editorial Invitation & WhatsApp Concierge
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_CTA)
        @php
            $whatsBtnText = $locale === 'ar' ? ($config['button_text_ar'] ?? null) : ($config['button_text_en'] ?? null);
            $whatsBtnText = $whatsBtnText ?: ($locale === 'ar' ? 'استشر خبير النسيج عبر واتساب' : 'Consult Fabric Expert on WhatsApp');
            $whatsMsg = $config['whatsapp_message'] ?? 'مرحباً، أود استشارة خبير الأقمشة لدى سلطان الأقمشة.';
            $whatsNumber = \App\Models\Setting::get('whatsapp_number', '201000000000');
            $whatsUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsNumber) . '?text=' . urlencode($whatsMsg);
            $catalogUrl = route('frontend.products.index', ['locale' => $locale]);
            $catalogText = $locale === 'ar' ? 'استكشف كتالوج الأقمشة' : 'Explore Fabric Catalog';
        @endphp
        <section class="py-16 sm:py-24 bg-[#3B3029] text-white border-b border-[#E9DDCC] relative overflow-hidden">
            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
                
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#C5A46D] text-xs font-bold uppercase tracking-wider border border-white/15">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                    <span>{{ $subtitle ?: ($locale === 'ar' ? 'استشارات النسيج والتفصيل الملكي' : 'Bespoke Fabric Consultation') }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ $title }}
                </h2>

                @if($content)
                    <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                        {{ $content }}
                    </p>
                @endif

                <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ $whatsUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2.5 px-8 py-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.769.815 2.791.815 3.182 0 5.77-2.587 5.77-5.768 0-3.181-2.588-5.767-5.77-5.77zm0 10.455c-.887 0-1.745-.245-2.484-.71l-.178-.113-1.844.483.492-1.796-.123-.197c-.506-.807-.773-1.745-.773-2.709 0-2.617 2.129-4.746 4.746-4.746 2.617 0 4.746 2.129 4.746 4.746 0 2.617-2.129 4.746-4.746 4.746z"/></svg>
                        <span>{{ $whatsBtnText }}</span>
                    </a>

                    <a href="{{ $catalogUrl }}"
                       class="inline-flex items-center gap-2 px-8 py-4 rounded-xl text-xs sm:text-sm font-bold text-[#3B3029] bg-[#FAF7F1] hover:bg-white border border-[#E9DDCC] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <span>{{ $catalogText }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>

            </div>
        </section>
        @break

    {{-- =========================================================================
         8. HERO SLIDER BANNER
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_HERO_SLIDER)
        @php
            $sliderId = $config['slider_id'] ?? null;
            $slider = $sliderId ? \App\Models\Slider::find($sliderId) : null;
        @endphp
        @if($slider && $slider->image_url)
            <section class="relative bg-[#3B3029] text-white overflow-hidden py-16 sm:py-24 border-b border-[#E9DDCC]">
                <div class="absolute inset-0 z-0 opacity-40">
                    <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" class="w-full h-full object-cover">
                </div>
                <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-4">
                    <span class="inline-block text-xs uppercase tracking-widest text-[#E9DDCC] font-bold">
                        {{ $subtitle ?: ($locale === 'ar' ? 'سلطان الأقمشة' : 'The Sultan Fabrics') }}
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
                        {{ $title ?: $slider->title }}
                    </h2>
                    @if($content || $slider->description)
                        <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                            {{ $content ?: $slider->description }}
                        </p>
                    @endif
                </div>
            </section>
        @endif
        @break

    {{-- =========================================================================
         9. GALLERY SECTION
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_GALLERY)
        @php
            $limit = (int) ($config['limit'] ?? 6);
            $galleryItems = \App\Models\GalleryItem::active()->ordered()->take($limit)->get();
        @endphp
        @if($galleryItems->count() > 0)
            <section class="py-16 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            @if($subtitle)
                                <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block mb-1">{{ $subtitle }}</span>
                            @endif
                            <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                        </div>
                        <a href="{{ route('frontend.gallery.index', ['locale' => $locale]) }}" class="text-xs font-bold text-[#A85F3D] hover:underline flex items-center gap-1">
                            <span>{{ $locale === 'ar' ? 'استعراض كامل المعرض' : 'View Full Gallery' }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($galleryItems as $item)
                            <div class="group relative rounded-2xl overflow-hidden border border-[#E9DDCC] bg-white aspect-4/3">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-4">
                                    <span class="text-xs font-bold text-white">{{ $item->title }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        @break

    {{-- =========================================================================
         10. FEATURED CATEGORIES
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_FEATURED_CATEGORIES)
        @php
            $catLimit = (int) ($config['limit'] ?? 6);
            $categories = \App\Models\Category::active()->root()->ordered()->take($catLimit)->get();
        @endphp
        @if($categories->count() > 0)
            <section class="py-16 sm:py-20 bg-[#F5EEE4]/50 border-b border-[#E9DDCC]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            @if($subtitle)
                                <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block mb-1">{{ $subtitle }}</span>
                            @endif
                            <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                        </div>
                        <a href="{{ route('frontend.categories.index', ['locale' => $locale]) }}" class="text-xs font-bold text-[#A85F3D] hover:underline flex items-center gap-1">
                            <span>{{ $locale === 'ar' ? 'جميع التصنيفات' : 'All Categories' }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach($categories as $cat)
                            <a href="{{ route('frontend.categories.show', ['locale' => $locale, 'slug' => $cat->slug_ar ?: $cat->slug_en]) }}"
                               class="group block bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden p-5 sm:p-6 text-center hover:shadow-md hover:border-[#A85F3D]/50 transition">
                                <h3 class="text-sm sm:text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                    {{ $cat->name }}
                                </h3>
                                @if($cat->description)
                                    <p class="text-xs text-[#3B3029]/60 line-clamp-2 mt-1">{{ $cat->description }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        @break

    {{-- =========================================================================
         11. FEATURED PRODUCTS
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_FEATURED_PRODUCTS)
        @php
            $prodLimit = (int) ($config['limit'] ?? 8);
            $products = \App\Models\Product::published()->featured()->with(['category', 'media'])->take($prodLimit)->get();
        @endphp
        @if($products->count() > 0)
            <section class="py-16 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            @if($subtitle)
                                <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block mb-1">{{ $subtitle }}</span>
                            @endif
                            <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                        </div>
                        <a href="{{ route('frontend.products.index', ['locale' => $locale]) }}" class="text-xs font-bold text-[#A85F3D] hover:underline flex items-center gap-1">
                            <span>{{ $locale === 'ar' ? 'استعراض كل الأقمشة' : 'View All Fabrics' }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach($products as $prod)
                            <x-frontend.product-card :product="$prod" />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        @break

    {{-- =========================================================================
         12. CUSTOM CONTENT SECTION
         ========================================================================= --}}
    @case(\App\Models\PageSection::TYPE_CUSTOM_CONTENT)
    @default
        @php
            $html = $config['html'] ?? null;
        @endphp
        <section class="py-16 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <article class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-12 shadow-xs space-y-6">
                    @if($title)
                        <div class="space-y-1">
                            @if($subtitle)
                                <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">{{ $subtitle }}</span>
                            @endif
                            <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                        </div>
                    @endif

                    @if($content)
                        <div class="prose prose-stone max-w-none text-sm sm:text-base leading-relaxed text-[#3B3029]/85">
                            {!! nl2br(e($content)) !!}
                        </div>
                    @endif

                    @if($html)
                        <div class="prose prose-stone max-w-none text-sm sm:text-base leading-relaxed">
                            {!! $html !!}
                        </div>
                    @endif
                </article>
            </div>
        </section>
        @break
@endswitch
