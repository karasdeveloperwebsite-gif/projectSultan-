@props(['section', 'data'])

@php
    $cards = $data['cards'] ?? collect();
    $title = $section?->title ?: (current_locale() === 'ar' ? 'لماذا يختار النخبة سلطان الأقمشة؟' : 'Why Connoisseurs Choose Sultan Fabrics?');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'معايير ملكية في انتقاء أنفس الخامات العالمية، وحرفية تهتم بأدق تفاصيل مظهرك' : 'Royal standards in raw textile curation and uncompromising bespoke tailoring precision');
    $bgStyle = $data['background_style'] ?? $section?->background_style ?? 'warm_sand';

    $bgClass = match ($bgStyle) {
        'charcoal_dark' => 'bg-[#242820] text-[#FAF7F1] border-[#37302A]',
        'light_ivory' => 'bg-[#FAF7F1] text-[#3B3029] border-[#E9DDCC]',
        'white' => 'bg-white text-[#3B3029] border-[#E9DDCC]',
        default => 'bg-[#F7F2EA] text-[#3B3029] border-[#E9DDCC]',
    };

    $isDark = ($bgStyle === 'charcoal_dark');
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($cards->isNotEmpty())
    <section class="py-20 md:py-28 {{ $bgClass }} border-b overflow-hidden relative">
        {{-- Subtle ambient gold ornament in dark mode --}}
        @if($isDark)
            <div class="absolute -top-32 start-1/2 -translate-x-1/2 w-96 h-96 bg-[#C5A46D]/10 rounded-full blur-3xl pointer-events-none"></div>
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            {{-- Section Header --}}
            <div data-motion="reveal" class="text-center max-w-3xl mx-auto mb-12 sm:mb-14 space-y-3">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full {{ $isDark ? 'bg-[#C5A46D]/15 text-[#C5A46D] border border-[#C5A46D]/30' : 'bg-[#E9DDCC]/80 text-[#A85F3D] border border-[#E9DDCC]' }} text-xs font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isDark ? 'bg-[#C5A46D]' : 'bg-[#A85F3D]' }}"></span>
                    <span>{{ $siteName }} — {{ current_locale() === 'ar' ? 'المعايير المعتمدة' : 'THE SULTAN PROMISE' }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.2] {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">
                    {{ $title }}
                </h2>

                @if($subtitle)
                    <p class="text-sm sm:text-base leading-relaxed font-normal {{ $isDark ? 'text-[#E9DDCC]/80' : 'text-[#3B3029]/75' }}">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            {{-- Editorial Bento / Staggered Cards Grid --}}
            <div data-motion="stagger-group" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($cards as $index => $card)
                    @php
                        $cardTitle = current_locale() === 'ar' 
                            ? ($card['title_ar'] ?: $card['title_en']) 
                            : ($card['title_en'] ?: $card['title_ar']);
                        $cardDesc = current_locale() === 'ar' 
                            ? ($card['description_ar'] ?: $card['description_en']) 
                            : ($card['description_en'] ?: $card['description_ar']);
                        $rawImg = $card['image_url'] ?? null;
                        $cardImg = null;
                        if (!empty($rawImg)) {
                            $cardImg = \Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', '/']) 
                                ? $rawImg 
                                : asset('storage/' . ltrim($rawImg, '/'));
                        }
                        $cardAlt = current_locale() === 'ar' ? ($card['alt_text_ar'] ?? $cardTitle) : ($card['alt_text_en'] ?? $cardTitle);
                        $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <div data-motion="stagger-item" class="group relative rounded-2xl overflow-hidden {{ $isDark ? 'bg-[#2B231D]/90 border border-[#C5A46D]/25 shadow-lg' : 'bg-white border border-[#E9DDCC] shadow-xs hover:shadow-xl hover:border-[#C5A46D]' }} transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                        {{-- Image Frame --}}
                        <div class="relative aspect-[4/5] bg-black/10 overflow-hidden">
                            @if(!empty($cardImg))
                                <img src="{{ $cardImg }}"
                                     alt="{{ $cardAlt }}"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center {{ $isDark ? 'bg-black/30' : 'bg-[#FAF7F1]' }}">
                                    <span class="w-12 h-12 rounded-full bg-[#C5A46D]/15 text-[#C5A46D] flex items-center justify-center font-bold text-lg mb-2">
                                        {{ $num }}
                                    </span>
                                    <span class="text-xs text-brand-charcoal/60 font-semibold">{{ $cardTitle }}</span>
                                </div>
                            @endif

                            {{-- Subtle Vignette & Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent pointer-events-none"></div>

                            {{-- Corner Gold Numeral Badge --}}
                            <div class="absolute top-4 start-4 px-3 py-1 rounded-full bg-black/60 backdrop-blur-md border border-[#C5A46D]/40 text-[#C5A46D] text-xs font-mono font-bold shadow-sm">
                                <span>{{ $num }}</span>
                            </div>
                        </div>

                        {{-- Card Details --}}
                        <div class="p-6 space-y-3 flex-1 flex flex-col justify-between text-start">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold tracking-tight leading-snug {{ $isDark ? 'text-white group-hover:text-[#C5A46D]' : 'text-[#3B3029] group-hover:text-[#A85F3D]' }} transition-colors duration-300">
                                    {{ $cardTitle }}
                                </h3>

                                @if($cardDesc)
                                    <p class="text-xs sm:text-sm mt-2 leading-relaxed font-normal {{ $isDark ? 'text-[#E9DDCC]/75' : 'text-[#3B3029]/70' }}">
                                        {!! nl2br(e($cardDesc)) !!}
                                    </p>
                                @endif
                            </div>

                            {{-- Subtle decorative gold divider on hover --}}
                            <div class="pt-2">
                                <div class="h-0.5 w-10 bg-[#C5A46D]/50 group-hover:w-full transition-all duration-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
