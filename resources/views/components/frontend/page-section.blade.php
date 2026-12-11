@props(['section', 'featuredProducts' => null])

@php
    $locale = app()->getLocale();
    $config = is_array($section->configuration) ? $section->configuration : [];
    $title = $section->title;
    $subtitle = $section->subtitle;
    $content = $section->content;

    // Resolve local About media to a same-origin path so a stale APP_URL host cannot break it.
    $resolveMediaUrl = static function ($media): ?string {
        if (! $media) return null;
        if ($media->source === 'local' && $media->path) {
            $diskUrl = \Illuminate\Support\Facades\Storage::disk($media->disk ?: 'public')->url($media->path);
            return parse_url($diskUrl, PHP_URL_PATH) ?: $diskUrl;
        }
        return $media->url;
    };

    // Resolve dynamic primary image from HasMedia or configuration fallback
    $primaryImage = $section->primaryImage;
    $imageUrl = $primaryImage ? $resolveMediaUrl($primaryImage) : ($config['image_url'] ?? null);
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
            $effectiveImage = $imageUrl;
        @endphp
        <section data-motion="reveal" class="relative overflow-hidden border-b border-[#E9DDCC]/70 py-16 sm:py-24 {{ $bgClasses }}">
            {{-- Subtle textile weave decorative background lines --}}
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#3B3029 1px, transparent 1px); background-size: 24px 24px;"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center {{ $layout === 'image_left' ? 'lg:flex-row-reverse' : '' }}">
                    
                    {{-- Textual Narrative Column --}}
                    <div class="space-y-6 text-start {{ $effectiveImage ? 'lg:col-span-7' : 'lg:col-span-12 lg:max-w-4xl' }} {{ $layout === 'image_left' ? 'lg:order-2' : 'lg:order-1' }}">
                        @if($subtitle)
                            <div class="inline-flex items-center gap-2.5 rounded-full border border-[#E9DDCC] bg-[#E9DDCC]/60 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider {{ $isDark ? 'border-white/15 bg-white/10 text-[#C5A46D]' : 'text-[#A85F3D]' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#C5A46D]"></span>
                                <span>{{ $subtitle }}</span>
                            </div>
                        @endif

                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black {{ $isDark ? 'text-white' : 'text-[#3B3029]' }} tracking-tight leading-[1.25]">
                            {{ $title }}
                        </h2>

                        @if($content)
                            <div class="text-sm sm:text-base leading-relaxed {{ $isDark ? 'text-[#FAF7F1]/85' : 'text-[#3B3029]/80' }} space-y-4 font-normal">
                                {!! nl2br(e($content)) !!}
                            </div>
                        @endif

                        {{-- Action Button & VIP Indicator --}}
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            @if($btnText && $btnUrl)
                                <a href="{{ $btnUrl }}"
                                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                    <span>{{ $btnText }}</span>
                                    <span class="rtl:rotate-180">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Large Editorial Image Composition --}}
                    @if($effectiveImage)
                    <div class="lg:col-span-5 {{ $layout === 'image_left' ? 'lg:order-1' : 'lg:order-2' }}">
                        <div class="relative group">
                            {{-- Decorative offset accent frame --}}
                            <div class="absolute -inset-2 rounded-3xl border border-[#C5A46D]/40 transform {{ $layout === 'image_left' ? '-rotate-1' : 'rotate-1' }} group-hover:rotate-0 transition duration-500 pointer-events-none"></div>
                            
                            <div class="relative aspect-[4/5] overflow-hidden rounded-2xl border border-[#E9DDCC] bg-[#E9DDCC] shadow-md sm:rounded-xl">
                                <img src="{{ $effectiveImage }}" alt="{{ $imageAlt }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-fabric.webp') }}'"
                                     class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.025]">
                            </div>
                        </div>
                    </div>
                    @endif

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
            $sultanQuote = $locale === 'ar' ? ($config['sultan_quote_ar'] ?? null) : ($config['sultan_quote_en'] ?? null);
            $historyYear = $config['history_year'] ?? null;
            $sultanPortrait = $imageUrl;
        @endphp
        <section data-motion="reveal" class="relative overflow-hidden border-b border-[#E9DDCC] bg-[#F5EEE4]/60 py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                {{-- Editorial Section Header --}}
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    @if($subtitle)
                        <span class="inline-block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">{{ $subtitle }}</span>
                    @endif
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-tight">
                        {{ $title }}
                    </h2>
                </div>

                {{-- Two-Column Asymmetric Storytelling Layout --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    
                    {{-- Column A: Dedicated Sultan Portrait with Luxury Framing --}}
                    <div class="order-2 lg:order-1 lg:col-span-5">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            {{-- Champagne Gold Accent Offset Box --}}
                            <div class="absolute -top-3 -start-3 w-full h-full rounded-3xl border-2 border-[#C5A46D]/60 pointer-events-none"></div>

                            <div class="relative overflow-hidden rounded-xl border border-[#E2D5C4] bg-[#2B231D] shadow-md">
                                @if($sultanPortrait)
                                    <div class="flex aspect-[4/5] items-center justify-center bg-[#2B231D] p-3 sm:p-5">
                                        <img src="{{ $sultanPortrait }}" alt="{{ $imageAlt ?: ($locale === 'ar' ? 'المعلم سلطان' : 'Sultan, founder of the brand') }}"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('images/placeholder-fabric.webp') }}'"
                                             class="h-full w-full object-contain object-center">
                                    </div>
                                @endif
                                <div class="border-t border-[#C5A46D]/25 bg-white p-5 text-start sm:p-6">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-base font-bold text-[#3B3029]">{{ $locale === 'ar' ? 'المعلم سلطان' : 'Sultan' }}</span>
                                            <span class="text-xs font-medium text-[#A85F3D]">{{ $locale === 'ar' ? 'مؤسس الدار' : 'Founder' }}</span>
                                        </div>
                                        @if($historyYear)
                                            <span class="border-s border-[#E2D5C4] ps-3 text-xs font-semibold tabular-nums text-[#76685B]">
                                                {{ $locale === 'ar' ? 'منذ ' . $historyYear : 'Since ' . $historyYear }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($sultanQuote)
                                        <blockquote class="mt-4 border-t border-[#E8E0D5] pt-3 text-sm leading-6 text-[#625349]">{{ $sultanQuote }}</blockquote>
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
                            @if(is_array($badges) && count($badges) > 0)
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
                                                <span aria-hidden="true" class="mx-auto mb-2 block h-px w-7 bg-[#C5A46D]"></span>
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
            $quote = $locale === 'ar' ? ($config['quote_ar'] ?? null) : ($config['quote_en'] ?? null);
            $craftsmanshipImage = $imageUrl;
            $craftsmanshipPosition = $config['image_object_position'] ?? 'center center';
        @endphp
        <section data-motion="reveal" class="relative border-b border-[#E9DDCC] bg-white py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                {{-- Section Title --}}
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    @if($subtitle)<span class="block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">{{ $subtitle }}</span>@endif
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
                    
                    <div class="lg:col-span-5">
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-[#E9DDCC] bg-[linear-gradient(135deg,#F5EEE4_0%,#E9DDCC_48%,#FAF7F1_100%)] shadow-lg sm:aspect-[5/4] lg:aspect-[4/5]">
                            @if($craftsmanshipImage)
                            <img src="{{ $craftsmanshipImage }}" alt="{{ $imageAlt ?: $title }}"
                                 loading="lazy" style="object-position: {{ $craftsmanshipPosition }};"
                                 onerror="this.remove()"
                                 class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.025]">
                            @else
                            <div aria-hidden="true" class="absolute inset-0 opacity-40" style="background-image: repeating-linear-gradient(135deg, transparent 0 18px, rgba(59,48,41,.08) 19px 20px), repeating-linear-gradient(45deg, transparent 0 22px, rgba(168,95,61,.06) 23px 24px);"></div>
                            @endif
                            @if($quote)
                                <div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/70 bg-[#FAF7F1]/95 p-4 shadow-sm">
                                    <p class="text-sm font-semibold leading-6 text-[#3B3029]">{{ $quote }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Features Stack --}}
                    <div data-motion="stagger-group" class="space-y-4 lg:col-span-7">
                        @foreach($features as $featureIndex => $feat)
                            @php
                                $fTitle = $locale === 'ar' ? ($feat['title_ar'] ?? $feat['title_en'] ?? '') : ($feat['title_en'] ?? $feat['title_ar'] ?? '');
                                $fDesc = $locale === 'ar' ? ($feat['desc_ar'] ?? $feat['desc_en'] ?? '') : ($feat['desc_en'] ?? $feat['desc_ar'] ?? '');
                                $fBadge = $feat['badge'] ?? null;
                            @endphp
                            <article data-motion="stagger-item" class="group border-s-2 border-[#C5A46D]/60 bg-[#FAF7F1] p-5 transition-colors hover:border-[#A85F3D]">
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
                            </article>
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
        <section data-motion="reveal" class="relative overflow-hidden border-b border-[#E9DDCC] bg-[#F5EEE4]/60 py-14 sm:py-20">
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

                {{-- Independent statistic cards, retaining the configured values and labels. --}}
                @php
                    $counterIcons = ['award', 'layers', 'users', 'sprout'];
                @endphp
                <div data-motion="stagger-group" class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-5">
                    @foreach($items as $index => $stat)
                        @php
                            $statLabel = $locale === 'ar' ? ($stat['label_ar'] ?? $stat['label_en'] ?? '') : ($stat['label_en'] ?? $stat['label_ar'] ?? '');
                            $statNumber = trim((string) ($stat['number'] ?? ''));
                            preg_match('/^([\d,]+(?:\.\d+)?)(.*)$/u', $statNumber, $numberParts);
                            $counterTarget = isset($numberParts[1]) ? (float) str_replace(',', '', $numberParts[1]) : null;
                            $counterSuffix = $numberParts[2] ?? '';
                            $counterDecimals = isset($numberParts[1]) && str_contains($numberParts[1], '.') ? strlen(substr(strrchr($numberParts[1], '.'), 1)) : 0;
                        @endphp
                        @if($statNumber !== '' && $statLabel !== '')
                        <article data-motion="stagger-item" class="group relative flex min-h-40 flex-col items-center justify-center overflow-hidden rounded-xl border border-[#E9DDCC] bg-white px-3 py-6 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#C5A46D] hover:shadow-lg motion-reduce:transform-none motion-reduce:transition-none sm:min-h-48 sm:px-6 sm:py-7">
                            <span aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#C5A46D] via-[#A85F3D] to-[#7C8A72] opacity-70 transition-opacity group-hover:opacity-100"></span>
                            <span class="mb-4 grid h-10 w-10 place-items-center rounded-lg bg-[#F5EEE4] text-[#A85F3D] transition-colors group-hover:bg-[#A85F3D] group-hover:text-white">
                                <x-ui.icon :name="$counterIcons[$index % count($counterIcons)]" class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" />
                            </span>
                            <div class="mb-2 font-sans text-3xl font-bold tracking-tight text-[#3B3029] sm:text-4xl lg:text-5xl">
                                @if($counterTarget !== null)
                                    <bdi dir="ltr" data-motion-counter data-counter-target="{{ $counterTarget }}" data-counter-suffix="{{ $counterSuffix }}" data-counter-decimals="{{ $counterDecimals }}" data-counter-final="{{ $statNumber }}" class="tabular-nums text-[#A85F3D]">{{ $statNumber }}</bdi>
                                @else
                                    <bdi dir="ltr" class="text-[#A85F3D]">{{ $statNumber }}</bdi>
                                @endif
                            </div>
                            <div class="mx-auto max-w-[220px] text-[11px] font-semibold leading-relaxed text-[#625349] sm:text-sm">
                                {{ $statLabel }}
                            </div>
                        </article>
                        @endif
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
            $pillars = collect($config['pillars'] ?? [])->filter(function ($pillar) use ($locale) {
                return trim((string) ($pillar[$locale === 'ar' ? 'title_ar' : 'title_en'] ?? $pillar['title_ar'] ?? $pillar['title_en'] ?? '')) !== '';
            })->values();
        @endphp
        <section data-motion="reveal" class="border-b border-[#E9DDCC] bg-[#FAF7F1] py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    @if($subtitle)<span class="block text-xs font-bold uppercase tracking-widest text-[#A85F3D]">{{ $subtitle }}</span>@endif
                    <h2 class="text-3xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($content)
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 leading-relaxed">
                            {{ $content }}
                        </p>
                    @endif
                </div>

                @php
                    $pillarCardStyles = [
                        'border-[#E2D5C4] bg-gradient-to-br from-white via-[#FAF7F1] to-[#F5EEE4] shadow-sm',
                        'border-[#E9DDCC] bg-gradient-to-br from-[#FAF7F1] via-[#F5EEE4] to-[#E9DDCC]/70 shadow-sm',
                        'border-[#DCE1D8] bg-gradient-to-br from-white via-[#FAF7F1] to-[#7C8A72]/10 shadow-sm',
                        'border-[#E8D6C9] bg-gradient-to-br from-white via-[#FAF7F1] to-[#A85F3D]/10 shadow-sm',
                    ];
                    $pillarIconTones = ['text-[#A85F3D]', 'text-[#8E7446]', 'text-[#5D6E55]', 'text-[#A85F3D]'];
                @endphp
                {{-- Distinct editorial cards in the Sultan palette. --}}
                <div data-motion="stagger-group" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                    @foreach($pillars as $pIdx => $pillar)
                        @php
                            $pTitle = $locale === 'ar' ? ($pillar['title_ar'] ?? $pillar['title_en'] ?? '') : ($pillar['title_en'] ?? $pillar['title_ar'] ?? '');
                            $pDesc = $locale === 'ar' ? ($pillar['desc_ar'] ?? $pillar['desc_en'] ?? '') : ($pillar['desc_en'] ?? $pillar['desc_ar'] ?? '');
                            $numStr = str_pad($pIdx + 1, 2, '0', STR_PAD_LEFT);
                            $pillarIcon = ['sprout', 'landmark', 'scissors', 'shield-check'][$pIdx % 4];
                        @endphp
                        <article data-motion="stagger-item" class="group relative flex min-h-60 flex-col justify-between overflow-hidden rounded-xl border p-6 transition duration-300 hover:-translate-y-1 hover:border-[#C5A46D] hover:shadow-lg motion-reduce:transform-none motion-reduce:transition-none sm:p-7 {{ $pillarCardStyles[$pIdx % count($pillarCardStyles)] }}">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-bold text-[#B89A62] transition-colors group-hover:text-[#A85F3D]">
                                        {{ $numStr }}
                                    </span>
                                    <span class="grid h-11 w-11 place-items-center rounded-lg border border-[#E9DDCC]/80 bg-white/80 {{ $pillarIconTones[$pIdx % count($pillarIconTones)] }} transition-transform duration-300 group-hover:scale-105">
                                        <x-ui.icon :name="$pillarIcon" class="h-5 w-5" aria-hidden="true" />
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition leading-snug">
                                    {{ $pTitle }}
                                </h3>
                                    @if($pDesc)<p class="text-xs leading-relaxed text-[#625349] sm:text-sm">
                                    {{ $pDesc }}
                                    </p>@endif
                            </div>
                                <div class="mt-6 h-px w-10 bg-gradient-to-r from-[#C5A46D] to-[#A85F3D] transition-all duration-300 group-hover:w-full"></div>
                        </article>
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
            $visionImage = $config['vision_image_url'] ?? '';
            $showVision = $visionActive && trim((string) $vision) !== '';

            $missionActive = array_key_exists('mission_active', $config) ? (bool) $config['mission_active'] : true;
            $missionTitle = $locale === 'ar'
                ? ($config['mission_title_ar'] ?? 'رسالتنا')
                : ($config['mission_title_en'] ?? 'Our Mission');
            $mission = $locale === 'ar'
                ? ($config['mission_ar'] ?? $config['mission_en'] ?? '')
                : ($config['mission_en'] ?? $config['mission_ar'] ?? '');
            $missionImage = $config['mission_image_url'] ?? '';
            $showMission = $missionActive && trim((string) $mission) !== '';

            $rawValues = $config['values'] ?? [];
            if (! is_array($rawValues)) $rawValues = [];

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
        <section data-motion="reveal" class="relative overflow-hidden border-b border-[#E9DDCC]/30 bg-[#424936] py-16 text-[#FAF7F1] sm:py-24">
            <div class="mx-auto max-w-7xl space-y-9 px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl space-y-3 text-center">
                    @if($subtitle)<p class="text-xs font-bold uppercase tracking-widest text-[#C5A46D]">{{ $subtitle }}</p>@endif
                    <h2 class="text-3xl font-black tracking-tight text-white sm:text-4xl">{{ $title }}</h2>
                    @if($content)<p class="text-sm leading-7 text-[#FAF7F1]/80 sm:text-base">{{ $content }}</p>@endif
                </header>

                @if($showVision || $showMission || $activeGoals->isNotEmpty())
                    <div data-motion="stagger-group" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8">
                        @if($showVision)
                            <article data-motion="stagger-item" class="min-h-64 space-y-4 rounded-3xl border border-white/10 bg-white/5 p-7 transition duration-300 hover:border-[#C5A46D]/60 sm:p-8">
                                <div class="mb-6 flex items-center justify-between gap-4">
                                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D]"><x-ui.icon name="eye" class="h-5 w-5" aria-hidden="true" /></span>
                                    @if($visionImage)<img src="{{ $visionImage }}" alt="" loading="lazy" class="h-12 w-12 rounded-md object-cover" onerror="this.remove()">@endif
                                </div>
                                <h3 class="text-xl font-black text-white">{{ $visionTitle }}</h3>
                                <p class="text-sm leading-7 text-[#FAF7F1]/85">{{ $vision }}</p>
                            </article>
                        @endif
                        @if($showMission)
                            <article data-motion="stagger-item" class="min-h-64 space-y-4 rounded-3xl border border-white/10 bg-white/5 p-7 transition duration-300 hover:border-[#C5A46D]/60 sm:p-8">
                                <div class="mb-6 flex items-center justify-between gap-4">
                                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D]"><x-ui.icon name="file-text" class="h-5 w-5" aria-hidden="true" /></span>
                                    @if($missionImage)<img src="{{ $missionImage }}" alt="" loading="lazy" class="h-12 w-12 rounded-md object-cover" onerror="this.remove()">@endif
                                </div>
                                <h3 class="text-xl font-black text-white">{{ $missionTitle }}</h3>
                                <p class="text-sm leading-7 text-[#FAF7F1]/85">{{ $mission }}</p>
                            </article>
                        @endif
                        @if($activeGoals->isNotEmpty())
                            <div class="space-y-5 md:col-span-2">
                                <div class="mb-5 flex items-center gap-3">
                                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-[#C5A46D]/20 text-[#C5A46D]"><x-ui.icon name="check-circle-2" class="h-5 w-5" aria-hidden="true" /></span>
                                    <h3 class="text-xl font-black text-white">{{ $locale === 'ar' ? 'أهدافنا الاستراتيجية' : 'Our Goals' }}</h3>
                                </div>
                                <ol data-motion="stagger-group" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach($activeGoals as $goalIndex => $goal)
                                        @php
                                            $gTitle = $locale === 'ar' ? ($goal['title_ar'] ?? $goal['title_en'] ?? '') : ($goal['title_en'] ?? $goal['title_ar'] ?? '');
                                            $gDesc = $locale === 'ar' ? ($goal['desc_ar'] ?? $goal['desc_en'] ?? '') : ($goal['desc_en'] ?? $goal['desc_ar'] ?? '');
                                            $gImage = $goal['image_url'] ?? '';
                                        @endphp
                                        @if($gTitle)
                                            <li data-motion="stagger-item" class="overflow-hidden rounded-2xl border border-white/15 bg-white/5 text-start transition-colors duration-200 hover:border-[#C5A46D]/60">
                                                @if($gImage)
                                                    <div class="flex aspect-[4/3] items-center justify-center overflow-hidden border-b border-white/10 bg-black/10 p-3">
                                                        <img src="{{ $gImage }}" alt="{{ $gTitle }}" loading="lazy" class="h-full w-full object-contain" onerror="this.closest('div').remove()">
                                                    </div>
                                                @elseif(!empty($goal['icon']))
                                                    <div class="flex aspect-[4/3] items-center justify-center border-b border-white/10 bg-black/10 text-3xl text-[#C5A46D]" aria-hidden="true">{{ $goal['icon'] }}</div>
                                                @endif
                                                <div class="p-5">
                                                    <div class="mb-2 flex items-center gap-2">
                                                        <span class="font-mono text-xs text-[#C5A46D]">{{ str_pad((string) ($goalIndex + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                                        <h4 class="text-base font-semibold text-white">{{ $gTitle }}</h4>
                                                    </div>
                                                    @if($gDesc)<p class="text-sm leading-6 text-[#FAF7F1]/80">{{ $gDesc }}</p>@endif
                                                </div>
                                            </li>
                                        @endif
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                    </div>
                @endif

                @if($activeValues->isNotEmpty())
                    <div class="border-t border-white/15 pt-7">
                        <h3 class="mb-5 text-center text-xs font-bold uppercase tracking-widest text-[#C5A46D]">{{ $locale === 'ar' ? 'القيم الجوهرية الثابتة' : 'Core Enduring Principles' }}</h3>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach($activeValues as $val)
                                @php
                                    $vTitle = $locale === 'ar' ? ($val['title_ar'] ?? $val['title_en'] ?? '') : ($val['title_en'] ?? $val['title_ar'] ?? '');
                                    $vDesc = $locale === 'ar' ? ($val['desc_ar'] ?? $val['desc_en'] ?? '') : ($val['desc_en'] ?? $val['desc_ar'] ?? '');
                                @endphp
                                @if($vTitle)
                                    <article data-motion="stagger-item" class="rounded-2xl border border-white/5 bg-black/15 p-6 text-start transition hover:border-[#C5A46D]/40">
                                        <h4 class="text-sm font-semibold text-white">{{ $vTitle }}</h4>
                                        @if($vDesc)<p class="mt-1 text-xs leading-5 text-[#FAF7F1]/75">{{ $vDesc }}</p>@endif
                                    </article>
                                @endif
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
            $whatsBtnText = $whatsBtnText ?: __('frontend.whatsapp_chat');
            $whatsUrl = !empty($config['whatsapp_message'])
                ? app(\App\Services\WhatsAppService::class)->chatUrl($config['whatsapp_message'])
                : whatsapp_url($locale);
            $secondaryUrl = $config['showroom_url'] ?? route('frontend.products.index', ['locale' => $locale]);
            $secondaryText = $locale === 'ar' ? ($config['showroom_text_ar'] ?? __('frontend.explore_fabrics')) : ($config['showroom_text_en'] ?? __('frontend.explore_fabrics'));
        @endphp
        <section data-motion="reveal" class="relative isolate overflow-hidden border-t border-[#E2D5C4] bg-[#2B231D] text-white shadow-inner">
            <div aria-hidden="true" class="absolute inset-0 -z-20 bg-cover bg-center sm:bg-[position:58%_48%]" style="background-image: url('https://res.cloudinary.com/uyy2g9kj/image/upload/v1797005026/Elegant_Traditional_Robe_and_Textiles_Display.png');"></div>
            <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-[#1A1410]/90 via-[#1A1410]/72 to-[#A85F3D]/45 rtl:bg-gradient-to-l"></div>
            <div class="mx-auto flex min-h-[25rem] max-w-7xl items-center px-4 py-16 sm:min-h-[29rem] sm:px-6 sm:py-20 lg:min-h-[34rem] lg:px-8 lg:py-24">
                <div class="max-w-3xl space-y-5 text-start">
                    @if($subtitle)<p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#E0C48F]">{{ $subtitle }}</p>@endif
                    <h2 class="text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">{{ $title }}</h2>
                    @if($content)<p class="max-w-2xl text-sm leading-7 text-white/80 sm:text-base">{{ $content }}</p>@endif
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if($whatsUrl)
                            <a href="{{ $whatsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center gap-2.5 rounded-lg bg-[#A85F3D] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#935133] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <x-ui.icon name="message-square-quote" class="h-4 w-4" aria-hidden="true" />
                                <span>{{ $whatsBtnText }}</span>
                            </a>
                        @endif
                        @if($secondaryUrl && $secondaryText)
                            <a href="{{ $secondaryUrl }}" class="inline-flex min-h-12 items-center gap-2 rounded-lg border border-white/40 px-5 py-3 text-sm font-semibold text-white transition-colors hover:border-[#E0C48F] hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <span>{{ $secondaryText }}</span><x-ui.icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" aria-hidden="true" />
                            </a>
                        @endif
                    </div>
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
            $galleryItems = \App\Models\GalleryItem::active()->ordered()->with(['media', 'primaryImage'])->take($limit)->get();
            $galleryEntries = $galleryItems->flatMap(function ($item) use ($resolveMediaUrl) {
                $mediaItems = $item->media->sortByDesc('is_primary')->values();
                return $mediaItems->map(function ($media) use ($item, $resolveMediaUrl) {
                    $url = $resolveMediaUrl($media);
                    $isVideo = $media->is_video;
                    $videoType = $media->video_type ?: 'external';
                    $poster = $media->thumbnail_url;
                    if ($isVideo && !$poster && str_contains($url, '/video/upload/')) {
                        $poster = preg_replace('~/video/upload/~', '/video/upload/so_0,w_1200,f_jpg/', $url, 1);
                        $poster = preg_replace('/\.(mp4|mov|webm|m4v)(\?.*)?$/i', '.jpg$2', $poster);
                    }
                    return [
                        'item' => $item,
                        'media' => $media,
                        'url' => $url,
                        'poster' => $poster,
                        'isVideo' => $isVideo,
                        'videoType' => $videoType,
                        'embedUrl' => $media->video_embed_url,
                        'mimeType' => $media->video_mime_type,
                        'title' => $item->title ?: ($media->alt_text ?: __('frontend.gallery')),
                        'description' => $item->description ?: $media->caption,
                    ];
                });
            })->values();
            $galleryPayload = $galleryEntries->map(fn ($entry) => [
                'type' => $entry['isVideo'] ? 'video' : 'image',
                'videoType' => $entry['videoType'],
                'url' => $entry['url'],
                'embedUrl' => $entry['embedUrl'],
                'mimeType' => $entry['mimeType'],
                'title' => $entry['title'],
                'description' => $entry['description'],
                'platformLabel' => $entry['videoType'] === 'youtube' ? 'YouTube' : ($entry['videoType'] === 'vimeo' ? 'Vimeo' : ''),
            ])->values()->all();
        @endphp
        @if($galleryEntries->isNotEmpty())
            <section data-motion="reveal" class="border-b border-[#E2D5C4] bg-[#FAF7F1] py-16 sm:py-20">
                <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                    <header class="flex flex-col gap-4 border-b border-[#E2D5C4] pb-5 sm:flex-row sm:items-end sm:justify-between">
                        <div class="space-y-2">
                            @if($subtitle)<p class="text-xs font-semibold uppercase tracking-wider text-[#A85F3D]">{{ $subtitle }}</p>@endif
                            <h2 class="text-2xl font-bold tracking-tight text-[#3B3029] sm:text-3xl">{{ $title }}</h2>
                            @if($content)<p class="max-w-2xl text-sm leading-6 text-[#625349]">{{ $content }}</p>@endif
                        </div>
                        <a href="{{ route('frontend.gallery.index', ['locale' => $locale]) }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 text-sm font-semibold text-[#A85F3D] hover:text-[#854528]">
                            <span>{{ $locale === 'ar' ? 'استعراض كامل المعرض' : 'View Full Gallery' }}</span>
                            <x-ui.icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" aria-hidden="true" />
                        </a>
                    </header>

                    <div data-motion="stagger-group" class="grid auto-rows-[10rem] grid-cols-2 gap-3 sm:auto-rows-[14rem] sm:gap-4 lg:auto-rows-[15rem] lg:grid-cols-12">
                        @foreach($galleryEntries as $entryIndex => $entry)
                            @php
                                $sizeClass = match($entryIndex % 6) {
                                    0 => 'col-span-2 row-span-2 lg:col-span-7',
                                    1, 2 => 'col-span-1 row-span-1 lg:col-span-5',
                                    default => 'col-span-1 row-span-1 lg:col-span-4',
                                };
                            @endphp
                            <button type="button"
                                    data-motion="stagger-item"
                                    aria-label="{{ $entry['isVideo'] ? ($locale === 'ar' ? 'تشغيل الفيديو: ' : 'Play video: ') : ($locale === 'ar' ? 'عرض الصورة: ' : 'View image: ') }}{{ $entry['title'] }}"
                                    onclick="window.openSultanMediaModal && window.openSultanMediaModal({ type: '{{ $entry['isVideo'] ? 'video' : 'image' }}', videoType: '{{ $entry['videoType'] }}', url: @js($entry['url']), embedUrl: @js($entry['embedUrl']), mimeType: '{{ $entry['mimeType'] }}', title: @js($entry['title']), description: @js($entry['description']), platformLabel: '{{ $entry['videoType'] === 'youtube' ? 'YouTube' : ($entry['videoType'] === 'vimeo' ? 'Vimeo' : '') }}', items: @js($galleryPayload), index: {{ $entryIndex }} })"
                                    class="group relative isolate overflow-hidden rounded-lg border border-[#E2D5C4] bg-[#2B231D] text-start shadow-sm transition hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D] {{ $sizeClass }}">
                                @if($entry['poster'])
                                    <img src="{{ $entry['poster'] }}" alt="{{ $entry['media']->alt_text ?: $entry['title'] }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.025]">
                                @else
                                    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-br from-[#3B3029] via-[#2B231D] to-[#625349]"></div>
                                @endif
                                <span aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#1A1410]/85 via-transparent to-transparent"></span>
                                @if($entry['isVideo'])
                                    <span aria-hidden="true" class="absolute inset-0 grid place-items-center"><span class="grid h-14 w-14 place-items-center rounded-full border border-white/70 bg-[#1A1410]/45 text-white backdrop-blur-sm transition group-hover:scale-105"><x-ui.icon name="play" class="h-5 w-5" /></span></span>
                                @endif
                                <span class="absolute inset-x-4 bottom-4 line-clamp-2 text-sm font-semibold text-white">{{ $entry['title'] }}</span>
                            </button>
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
            $prodLimit = max(1, min(24, (int) ($config['limit'] ?? 8)));
            $productQuery = \App\Models\Product::published()->featured()->with(['category', 'media', 'primaryImage'])->ordered();
            if (!empty($config['category_id'])) $productQuery->where('category_id', (int) $config['category_id']);
            $products = $featuredProducts ?? $productQuery->take($prodLimit)->get();
        @endphp
        @if($products->count() > 0)
            <section data-motion="reveal" class="border-b border-[#E2D5C4] bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                    <header class="flex flex-col gap-4 border-b border-[#E2D5C4] pb-5 sm:flex-row sm:items-end sm:justify-between">
                        <div class="space-y-2">
                            @if($subtitle)<p class="text-xs font-semibold uppercase tracking-wider text-[#A85F3D]">{{ $subtitle }}</p>@endif
                            <h2 class="text-2xl font-bold tracking-tight text-[#3B3029] sm:text-3xl">{{ $title }}</h2>
                            @if($content)<p class="max-w-2xl text-sm leading-6 text-[#625349]">{{ $content }}</p>@endif
                        </div>
                        <a href="{{ route('frontend.products.index', ['locale' => $locale]) }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 text-sm font-semibold text-[#A85F3D] hover:text-[#854528]">
                            <span>{{ $locale === 'ar' ? 'استعراض كل المنتجات' : 'View All Products' }}</span>
                            <x-ui.icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" aria-hidden="true" />
                        </a>
                    </header>

                    <div data-motion="stagger-group" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
                        @foreach($products as $productIndex => $prod)
                            @php
                                $productMedia = $prod->primaryImage ?? $prod->media->first();
                                $productImage = $resolveMediaUrl($productMedia);
                                $productUrl = route('frontend.products.show', ['locale' => $locale, 'slug' => localized_slug($prod, $locale)]);
                                $productWhatsApp = $prod->whatsAppUrl($locale) ?? whatsapp_url($locale);
                            @endphp
                            <article data-motion="stagger-item" class="group relative flex min-h-full flex-col overflow-hidden rounded-xl border border-[#E2D5C4] bg-white shadow-[0_1px_3px_rgba(59,48,41,0.06)] transition duration-300 hover:-translate-y-1 hover:border-[#C5A46D] hover:shadow-[0_12px_28px_rgba(59,48,41,0.12)]">
                                <a href="{{ $productUrl }}" class="flex flex-1 flex-col focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-[#A85F3D]" aria-label="{{ $prod->name }}">
                                <div class="relative aspect-[4/3] overflow-hidden bg-[#E9DDCC]">
                                    <img src="{{ $productImage ?: asset('images/placeholder-fabric.webp') }}" alt="{{ $prod->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder-fabric.webp') }}'" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.035]">
                                    <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1A1410]/35 to-transparent"></span>
                                </div>
                                <div class="flex flex-1 flex-col p-5 sm:p-6">
                                    <div>
                                        @if($prod->category?->name)<p class="mb-2 text-xs font-semibold uppercase tracking-wider text-[#A85F3D]">{{ $prod->category->name }}</p>@endif
                                        <h3 class="text-lg font-bold leading-snug text-[#3B3029] transition-colors group-hover:text-[#A85F3D]">{{ $prod->name }}</h3>
                                        @if($prod->short_description)<p class="mt-2 line-clamp-3 text-sm leading-6 text-[#625349]">{{ $prod->short_description }}</p>@endif
                                    </div>
                                    @if($prod->hasValidPrice())
                                        <p class="mt-4 border-t border-[#EFE6D9] pt-3 text-sm"><span class="text-[#625349]">{{ __('frontend.price') }}</span><span class="ms-2 font-semibold tabular-nums text-[#A85F3D]">{{ number_format($prod->price, 2) }} <small>{{ $locale === 'ar' ? 'ر.س' : 'SAR' }}</small></span></p>
                                    @endif
                                </div>
                                </a>
                                <div class="px-5 pb-5 sm:px-6 sm:pb-6">
                                        @if($productWhatsApp)
                                            <a href="{{ $productWhatsApp }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#3B3029] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">
                                                <x-ui.icon name="message-square-quote" class="h-4 w-4" aria-hidden="true" />{{ $locale === 'ar' ? 'استفسر عبر واتساب' : 'Ask on WhatsApp' }}
                                            </a>
                                        @endif
                                </div>
                            </article>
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
