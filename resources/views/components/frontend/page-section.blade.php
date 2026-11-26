@props(['section'])

@php
    $locale = app()->getLocale();
    $config = is_array($section->configuration) ? $section->configuration : [];
    $title = $section->title;
    $subtitle = $section->subtitle;
    $content = $section->content;
@endphp

@switch($section->type)
    {{-- 1. INTRODUCTION SECTION --}}
    @case(\App\Models\PageSection::TYPE_INTRODUCTION)
        @php
            $bgStyle = $config['background_style'] ?? 'ivory';
            $bgClasses = match($bgStyle) {
                'white' => 'bg-white',
                'sand' => 'bg-[#F5EEE4]',
                'charcoal' => 'bg-[#3B3029] text-white',
                default => 'bg-[#FAF7F1]',
            };
            $isCharcoal = $bgStyle === 'charcoal';
            $layout = $config['layout'] ?? 'image_right';
            $imageUrl = $config['image_url'] ?? null;
            $btnText = $locale === 'ar' ? ($config['button_text_ar'] ?? null) : ($config['button_text_en'] ?? null);
            $btnUrl = $config['button_url'] ?? '#';
        @endphp
        <section class="py-12 sm:py-20 {{ $bgClasses }} border-b border-[#E9DDCC]/70 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center {{ $layout === 'image_left' ? 'lg:flex-row-reverse' : '' }}">
                    <div class="{{ $imageUrl ? 'lg:col-span-7' : 'lg:col-span-12 max-w-3xl mx-auto text-center' }} space-y-5">
                        @if($subtitle)
                            <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">
                                {{ $subtitle }}
                            </span>
                        @endif

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black {{ $isCharcoal ? 'text-white' : 'text-[#3B3029]' }} tracking-tight leading-tight">
                            {{ $title }}
                        </h2>

                        @if($content)
                            <div class="text-sm sm:text-base leading-relaxed {{ $isCharcoal ? 'text-[#FAF7F1]/80' : 'text-[#3B3029]/80' }} space-y-4">
                                {!! nl2br(e($content)) !!}
                            </div>
                        @endif

                        @if($btnText && $btnUrl)
                            <div class="pt-2">
                                <a href="{{ $btnUrl }}"
                                   class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl text-xs sm:text-sm font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs">
                                    <span>{{ $btnText }}</span>
                                    <span class="rtl:rotate-180">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($imageUrl)
                        <div class="lg:col-span-5">
                            <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-md group">
                                <img src="{{ $imageUrl }}" alt="{{ $title }}"
                                     class="w-full h-80 sm:h-96 object-cover transform group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        @break

    {{-- 2. COUNTER SECTION --}}
    @case(\App\Models\PageSection::TYPE_COUNTER)
        @php
            $items = $config['items'] ?? [];
        @endphp
        <section class="py-12 sm:py-16 bg-[#F5EEE4]/60 border-b border-[#E9DDCC] relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if($title)
                    <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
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

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($items as $stat)
                        @php
                            $statLabel = $locale === 'ar' ? ($stat['label_ar'] ?? $stat['label_en'] ?? '') : ($stat['label_en'] ?? $stat['label_ar'] ?? '');
                        @endphp
                        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E9DDCC] text-center shadow-xs hover:border-[#A85F3D]/50 hover:shadow-md transition group">
                            @if(!empty($stat['icon']))
                                <span class="block text-2xl mb-2">{{ $stat['icon'] }}</span>
                            @endif
                            <div class="text-3xl sm:text-4xl font-black text-[#A85F3D] tracking-tight mb-2 font-mono group-hover:scale-105 transition">
                                {{ $stat['number'] ?? '0' }}
                            </div>
                            <div class="text-xs sm:text-sm font-bold text-[#3B3029] leading-snug">
                                {{ $statLabel }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    {{-- 3. OUR STORY SECTION --}}
    @case(\App\Models\PageSection::TYPE_OUR_STORY)
        @php
            $badges = $config['badges'] ?? [];
        @endphp
        <section class="py-12 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    @if($subtitle)
                        <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">
                            {{ $subtitle }}
                        </span>
                    @endif
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                </div>

                <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-12 shadow-xs space-y-6">
                    @if($content)
                        <div class="prose prose-stone max-w-none text-sm sm:text-base text-[#3B3029]/85 leading-relaxed space-y-4">
                            {!! nl2br(e($content)) !!}
                        </div>
                    @endif

                    @if(count($badges) > 0)
                        <div class="pt-8 border-t border-[#E9DDCC]">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B3029]/70 text-center mb-6">
                                {{ $locale === 'ar' ? 'سلاسل التوريد والاعتماد الدولي' : 'Global Sourcing & Textile Heritage' }}
                            </h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                                @foreach($badges as $badge)
                                    @php
                                        $cName = $locale === 'ar' ? ($badge['country_ar'] ?? $badge['country_en'] ?? '') : ($badge['country_en'] ?? $badge['country_ar'] ?? '');
                                        $cDesc = $locale === 'ar' ? ($badge['desc_ar'] ?? $badge['desc_en'] ?? '') : ($badge['desc_en'] ?? $badge['desc_ar'] ?? '');
                                    @endphp
                                    <div class="p-4 rounded-2xl bg-[#F5EEE4]/60 border border-[#E9DDCC]/70 hover:border-[#A85F3D]/40 transition">
                                        <span class="block text-2xl mb-1">{{ $badge['flag'] ?? '🌐' }}</span>
                                        <h5 class="text-xs font-bold text-[#3B3029]">{{ $cName }}</h5>
                                        <span class="text-[11px] text-[#3B3029]/60 font-medium block mt-0.5">{{ $cDesc }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        @break

    {{-- 4. VISION, MISSION & VALUES --}}
    @case(\App\Models\PageSection::TYPE_VISION_MISSION)
        @php
            $vision = $locale === 'ar' ? ($config['vision_ar'] ?? '') : ($config['vision_en'] ?? '');
            $mission = $locale === 'ar' ? ($config['mission_ar'] ?? '') : ($config['mission_en'] ?? '');
            $values = $locale === 'ar' ? ($config['values_ar'] ?? '') : ($config['values_en'] ?? '');
        @endphp
        <section class="py-12 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                    @if($subtitle)
                        <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">{{ $subtitle }}</span>
                    @endif
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70">{{ $content }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Vision --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-4 hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center text-2xl">
                            🎯
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'رؤيتنا' : 'Our Vision' }}</h3>
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                            {{ $vision ?: ($locale === 'ar' ? 'أن نكون المرجع الأول والوجهة الأكثر ثقة للأقمشة الفاخرة في العالم العربي.' : 'To be the ultimate benchmark for fine fabrics across the Arab region.') }}
                        </p>
                    </div>

                    {{-- Mission --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-4 hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center text-2xl">
                            🏛️
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'رسالتنا' : 'Our Mission' }}</h3>
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                            {{ $mission ?: ($locale === 'ar' ? 'تقديم تجربة اقتناء استثنائية تمزج بين أصالة التراث وحداثة الأناقة الرجالية.' : 'Delivering an extraordinary acquisition experience honoring textile heritage and bespoke elegance.') }}
                        </p>
                    </div>

                    {{-- Values --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-4 hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-2xl bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center text-2xl">
                            💎
                        </div>
                        <h3 class="text-base font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'قيمنا الجوهرية' : 'Core Values' }}</h3>
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                            {{ $values ?: ($locale === 'ar' ? 'الأصالة، الإتقان، الشفافية، وخدمة النخبة بما يليق بتطلعاتهم.' : 'Authenticity, meticulous mastery, transparency, and VIP concierge commitment.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
        @break

    {{-- 5. WHY CHOOSE US / PILLARS --}}
    @case(\App\Models\PageSection::TYPE_WHY_CHOOSE_US)
        @php
            $pillars = $config['pillars'] ?? [];
        @endphp
        <section class="py-12 sm:py-20 bg-[#F5EEE4]/40 border-b border-[#E9DDCC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                    @if($subtitle)
                        <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] block">{{ $subtitle }}</span>
                    @endif
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">{{ $title }}</h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70">{{ $content }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($pillars as $pillar)
                        @php
                            $pTitle = $locale === 'ar' ? ($pillar['title_ar'] ?? $pillar['title_en'] ?? '') : ($pillar['title_en'] ?? $pillar['title_ar'] ?? '');
                            $pDesc = $locale === 'ar' ? ($pillar['desc_ar'] ?? $pillar['desc_en'] ?? '') : ($pillar['desc_en'] ?? $pillar['desc_ar'] ?? '');
                        @endphp
                        <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs text-center space-y-3 hover:shadow-md transition group">
                            <div class="w-12 h-12 rounded-2xl bg-[#F5EEE4] text-xl mx-auto flex items-center justify-center group-hover:scale-110 transition">
                                {{ $pillar['icon'] ?? '🛡️' }}
                            </div>
                            <h3 class="text-base font-bold text-[#3B3029]">{{ $pTitle }}</h3>
                            <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">{{ $pDesc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @break

    {{-- 6. HERO SLIDER --}}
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

    {{-- 7. GALLERY SECTION --}}
    @case(\App\Models\PageSection::TYPE_GALLERY)
        @php
            $limit = (int) ($config['limit'] ?? 6);
            $galleryItems = \App\Models\GalleryItem::active()->ordered()->take($limit)->get();
        @endphp
        @if($galleryItems->count() > 0)
            <section class="py-12 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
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

    {{-- 8. FEATURED CATEGORIES --}}
    @case(\App\Models\PageSection::TYPE_FEATURED_CATEGORIES)
        @php
            $catLimit = (int) ($config['limit'] ?? 6);
            $categories = \App\Models\Category::active()->root()->ordered()->take($catLimit)->get();
        @endphp
        @if($categories->count() > 0)
            <section class="py-12 sm:py-20 bg-[#F5EEE4]/50 border-b border-[#E9DDCC]">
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
                               class="group block bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden p-4 sm:p-6 text-center hover:shadow-md hover:border-[#A85F3D]/50 transition">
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

    {{-- 9. FEATURED PRODUCTS --}}
    @case(\App\Models\PageSection::TYPE_FEATURED_PRODUCTS)
        @php
            $prodLimit = (int) ($config['limit'] ?? 8);
            $products = \App\Models\Product::published()->featured()->with(['category', 'media'])->take($prodLimit)->get();
        @endphp
        @if($products->count() > 0)
            <section class="py-12 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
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

    {{-- 10. CTA SECTION --}}
    @case(\App\Models\PageSection::TYPE_CTA)
        @php
            $whatsBtnText = $locale === 'ar' ? ($config['button_text_ar'] ?? null) : ($config['button_text_en'] ?? null);
            $whatsBtnText = $whatsBtnText ?: ($locale === 'ar' ? 'استشر خبير النسيج عبر واتساب' : 'Consult Fabric Expert on WhatsApp');
            $whatsMsg = $config['whatsapp_message'] ?? 'مرحباً، أود استشارة خبير الأقمشة لدى سلطان الأقمشة.';
            $whatsUrl = 'https://wa.me/201000000000?text=' . urlencode($whatsMsg);
            $showroomUrl = $config['showroom_url'] ?? route('frontend.contact', ['locale' => $locale]);
            $showroomText = $locale === 'ar' ? ($config['showroom_text_ar'] ?? 'زيارة المعرض') : ($config['showroom_text_en'] ?? 'Visit Showroom');
        @endphp
        <section class="py-16 sm:py-20 bg-[#3B3029] text-white border-b border-[#E9DDCC] relative overflow-hidden">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
                @if($subtitle)
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#E9DDCC]">
                        {{ $subtitle }}
                    </span>
                @endif
                <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                    {{ $title }}
                </h2>
                @if($content)
                    <p class="text-sm sm:text-base text-white/80 max-w-2xl mx-auto leading-relaxed">
                        {{ $content }}
                    </p>
                @endif
                <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ $whatsUrl }}" target="_blank"
                       class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] transition shadow-md">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.769.815 2.791.815 3.182 0 5.77-2.587 5.77-5.768 0-3.181-2.588-5.767-5.77-5.767zm0 10.455c-.887 0-1.745-.245-2.484-.71l-.178-.113-1.844.483.492-1.796-.123-.197c-.506-.807-.773-1.745-.773-2.709 0-2.617 2.129-4.746 4.746-4.746 2.617 0 4.746 2.129 4.746 4.746 0 2.617-2.129 4.746-4.746 4.746z"/></svg>
                        <span>{{ $whatsBtnText }}</span>
                    </a>
                    @if($showroomUrl)
                        <a href="{{ $showroomUrl }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold text-[#3B3029] bg-[#FAF7F1] hover:bg-white transition shadow-sm">
                            <span>{{ $showroomText }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
        @break

    {{-- 11. CUSTOM CONTENT SECTION --}}
    @case(\App\Models\PageSection::TYPE_CUSTOM_CONTENT)
    @default
        @php
            $html = $config['html'] ?? null;
        @endphp
        <section class="py-12 sm:py-20 bg-[#FAF7F1] border-b border-[#E9DDCC]">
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
