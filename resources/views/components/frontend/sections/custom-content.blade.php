@props(['section', 'data'])

@php
    $title = $section?->title;
    $subtitle = $data['subtitle'] ?? $section?->subtitle;
    $content = $data['content'] ?? $section?->content;
    
    $rawPrimary = $data['image_url'] ?? $section?->image_url;
    $imageUrl = null;
    if (!empty($rawPrimary)) {
        $imageUrl = \Illuminate\Support\Str::startsWith($rawPrimary, ['http://', 'https://', '/'])
            ? $rawPrimary
            : asset('storage/' . ltrim($rawPrimary, '/'));
    }

    $rawSecondary = $data['secondary_image_url'] ?? $section?->configuration['secondary_image_url'] ?? null;
    $secondaryImageUrl = null;
    if (!empty($rawSecondary)) {
        $secondaryImageUrl = \Illuminate\Support\Str::startsWith($rawSecondary, ['http://', 'https://', '/'])
            ? $rawSecondary
            : asset('storage/' . ltrim($rawSecondary, '/'));
    }

    $badgeText = current_locale() === 'ar'
        ? ($data['badge_text_ar'] ?? $section?->configuration['badge_text_ar'] ?? null)
        : ($data['badge_text_en'] ?? $section?->configuration['badge_text_en'] ?? null);

    $highlights = $data['highlights'] ?? $section?->configuration['highlights'] ?? null;
    $buttonText = $data['button_text'] ?? $section?->button_text;
    $buttonUrl = $data['button_url'] ?? $section?->button_url;
    $bgStyle = $data['background_style'] ?? $section?->background_style ?? 'charcoal_dark';
    $layout = $data['layout'] ?? $section?->configuration['layout'] ?? 'editorial_split';

    $bgClass = match ($bgStyle) {
        'light_ivory' => 'bg-[#FAF7F1] text-[#3B3029] border-[#E9DDCC]',
        'warm_sand' => 'bg-[#F7F2EA] text-[#3B3029] border-[#E9DDCC]',
        'white' => 'bg-white text-[#3B3029] border-[#E9DDCC]',
        default => 'bg-[#242820] text-[#FAF7F1] border-[#37302A]',
    };

    $isDark = ($bgStyle !== 'light_ivory' && $bgStyle !== 'warm_sand' && $bgStyle !== 'white');
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $whatsAppUrl = whatsapp_url();

    // Detect video media
    $isVideo = !empty($imageUrl) && (
        preg_match('/\.(mp4|webm|ogg|mov)(\?.*)?$/i', $imageUrl) ||
        str_contains($imageUrl, 'video')
    );
@endphp

{{-- Do not render if completely unconfigured or empty --}}
@if(!empty($title) || !empty($content) || !empty($imageUrl))
    <section class="py-20 md:py-28 {{ $bgClass }} border-b overflow-hidden relative isolate">
        {{-- Subtle Luxury Atmosphere / Ambient Radial Gradients --}}
        @if($isDark)
            <div class="absolute -top-40 start-1/4 w-[500px] h-[500px] bg-[#C5A46D]/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-40 end-1/4 w-[500px] h-[500px] bg-[#A85F3D]/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none opacity-15 bg-[radial-gradient(#C5A46D_1px,transparent_1px)] [background-size:28px_28px]"></div>
        @else
            <div class="absolute -top-40 end-1/4 w-[500px] h-[500px] bg-[#E9DDCC]/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-40 start-1/4 w-[500px] h-[500px] bg-[#C5A46D]/10 rounded-full blur-3xl pointer-events-none"></div>
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            @if($layout === 'centered')
                {{-- Centered Editorial Layout --}}
                <div class="max-w-3xl mx-auto text-center space-y-6">
                    {{-- Eyebrow Tag --}}
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full {{ $isDark ? 'bg-[#C5A46D]/15 text-[#C5A46D] border border-[#C5A46D]/30' : 'bg-[#E9DDCC]/80 text-[#A85F3D] border border-[#E9DDCC]' }} text-xs font-bold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isDark ? 'bg-[#C5A46D]' : 'bg-[#A85F3D]' }}"></span>
                        <span>{{ $badgeText ?: ($subtitle ?: ($siteName . ' • ' . (current_locale() === 'ar' ? 'فلسفة النسيج' : 'THE FABRIC EDIT'))) }}</span>
                    </div>

                    @if($title)
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.2] {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">
                            {{ $title }}
                        </h2>
                    @endif

                    @if($subtitle && $badgeText)
                        <p class="text-base sm:text-lg font-bold {{ $isDark ? 'text-[#C5A46D]' : 'text-[#A85F3D]' }}">
                            {{ $subtitle }}
                        </p>
                    @endif

                    @if($content)
                        <div class="text-sm sm:text-base leading-relaxed font-normal {{ $isDark ? 'text-[#E9DDCC]/85' : 'text-[#3B3029]/80' }}">
                            {!! nl2br(e($content)) !!}
                        </div>
                    @endif

                    @if($buttonText && $buttonUrl)
                        <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                            <a href="{{ $buttonUrl }}"
                               class="inline-flex items-center gap-3 px-8 py-3.5 rounded-xl text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 {{ $isDark ? 'bg-[#C5A46D] hover:bg-[#B89A62] text-[#242820]' : 'bg-[#3B3029] hover:bg-[#2B231D] text-white' }}">
                                <span>{{ $buttonText }}</span>
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    @endif

                    @if($imageUrl)
                        <div class="pt-8 max-w-5xl mx-auto">
                            <div class="rounded-3xl overflow-hidden border {{ $isDark ? 'border-white/15' : 'border-[#E9DDCC]' }} aspect-[16/9] shadow-2xl relative bg-black/40">
                                @if($isVideo)
                                    <video autoplay muted loop playsinline class="w-full h-full object-cover">
                                        <source src="{{ $imageUrl }}" type="video/mp4">
                                    </video>
                                @else
                                    <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                {{-- Editorial Asymmetric / Split Layout (Inspired by Reference Images) --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    {{-- ------------------------------------------------------------- --}}
                    {{-- COLUMN 1: Visual Composition with Color Blocks & Layers       --}}
                    {{-- ------------------------------------------------------------- --}}
                    @if($imageUrl)
                        <div @class([
                            'lg:col-span-6 relative',
                            'lg:order-2' => $layout === 'split_left',
                            'lg:order-1' => $layout !== 'split_left',
                        ])>
                            {{-- Geometric Colored Background Panels (Asymmetric Offset Blocks) --}}
                            <div class="absolute -top-5 -start-5 sm:-top-8 sm:-start-8 w-4/5 h-4/5 rounded-3xl {{ $isDark ? 'bg-[#2E362A] border border-[#C5A46D]/20' : 'bg-[#E9DDCC] border border-[#D8C7B0]' }} -z-10 transition-transform duration-700 ease-out"></div>
                            <div class="absolute -bottom-6 -end-6 sm:-bottom-8 sm:-end-8 w-3/5 h-3/5 rounded-3xl {{ $isDark ? 'bg-[#1C2018] border border-white/5' : 'bg-[#FAF7F1] border border-[#E9DDCC]' }} -z-10"></div>

                            {{-- Main Dominant Image Frame --}}
                            <div class="group relative rounded-3xl overflow-hidden {{ $isDark ? 'border border-[#C5A46D]/25 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.7)]' : 'border border-[#E9DDCC] shadow-2xl' }} aspect-[4/5] bg-black/20">
                                @if($isVideo)
                                    <video autoplay muted loop playsinline class="w-full h-full object-cover">
                                        <source src="{{ $imageUrl }}" type="video/mp4">
                                    </video>
                                @else
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                @endif

                                {{-- Subtle Editorial Gradient Overlay --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10 pointer-events-none"></div>

                                {{-- Corner Sultan Fabrics Watermark / Seal --}}
                                <div class="absolute top-4 start-4 px-3.5 py-1.5 rounded-full bg-black/60 backdrop-blur-md border border-[#C5A46D]/40 text-[#C5A46D] text-[11px] font-bold tracking-wider uppercase select-none flex items-center gap-1.5 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D] animate-pulse"></span>
                                    <span>{{ $siteName }}</span>
                                </div>
                            </div>

                            {{-- Secondary Supporting Image / Detail Overlay (If Available) --}}
                            @if($secondaryImageUrl)
                                <div class="absolute -bottom-6 -end-4 sm:-bottom-8 sm:-end-6 w-2/5 sm:w-1/2 aspect-square rounded-2xl overflow-hidden shadow-2xl border-2 {{ $isDark ? 'border-[#C5A46D]/40 bg-[#1E221A]' : 'border-white bg-[#FAF7F1]' }} z-20 group/sec hover:scale-105 transition-transform duration-500">
                                    <img src="{{ $secondaryImageUrl }}"
                                         alt="{{ $title }} - Detail"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- ------------------------------------------------------------- --}}
                    {{-- COLUMN 2: Editorial Typography, Narrative Story & Highlights --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div @class([
                        'space-y-6 text-start',
                        'lg:col-span-6' => !empty($imageUrl),
                        'lg:col-span-10 lg:col-start-2 max-w-3xl mx-auto' => empty($imageUrl),
                        'lg:order-1' => $layout === 'split_left' && !empty($imageUrl),
                        'lg:order-2' => $layout !== 'split_left' || empty($imageUrl),
                    ])>
                        {{-- Eyebrow / Category Tag (Inspired by "THE FABRIC EDIT" / "A SULTAN STORY") --}}
                        <div class="flex items-center gap-2.5 select-none">
                            <span class="w-6 h-px {{ $isDark ? 'bg-[#C5A46D]' : 'bg-[#A85F3D]' }} inline-block"></span>
                            <span class="text-xs font-bold tracking-[0.2em] uppercase {{ $isDark ? 'text-[#C5A46D]' : 'text-[#A85F3D]' }}">
                                {{ $badgeText ?: ($subtitle ?: ($siteName . ' • ' . (current_locale() === 'ar' ? 'فلسفة النسيج' : 'THE FABRIC EDIT'))) }}
                            </span>
                        </div>

                        {{-- Stately Editorial Headline --}}
                        @if($title)
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.2] {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">
                                {{ $title }}
                            </h2>
                        @endif

                        {{-- Subtitle Narrative if distinct from badge --}}
                        @if($subtitle && $badgeText)
                            <p class="text-base sm:text-lg font-bold {{ $isDark ? 'text-[#C5A46D]' : 'text-[#A85F3D]' }}">
                                {{ $subtitle }}
                            </p>
                        @endif

                        {{-- Main Editorial Narrative Text --}}
                        @if($content)
                            <div class="text-sm sm:text-base leading-relaxed font-normal {{ $isDark ? 'text-[#E9DDCC]/85' : 'text-[#3B3029]/80' }}">
                                {!! nl2br(e($content)) !!}
                            </div>
                        @endif

                        {{-- Dynamic Numbered Highlights / Pillars (Inspired by Reference 2) --}}
                        @if(!empty($highlights) && is_array($highlights))
                            <div class="pt-4 space-y-4 border-t {{ $isDark ? 'border-white/10' : 'border-[#E9DDCC]' }}">
                                @foreach($highlights as $hIndex => $hl)
                                    @php
                                        $hlTitle = current_locale() === 'ar' 
                                            ? ($hl['title_ar'] ?? ($hl['title_en'] ?? '')) 
                                            : ($hl['title_en'] ?? ($hl['title_ar'] ?? ''));
                                        $hlDesc = current_locale() === 'ar' 
                                            ? ($hl['desc_ar'] ?? ($hl['desc_en'] ?? '')) 
                                            : ($hl['desc_en'] ?? ($hl['desc_ar'] ?? ''));
                                        $num = str_pad($hIndex + 1, 2, '0', STR_PAD_LEFT);
                                    @endphp

                                    @if(!empty($hlTitle))
                                        <div class="flex items-start gap-4">
                                            <span class="font-mono text-xs font-bold {{ $isDark ? 'text-[#C5A46D]' : 'text-[#A85F3D]' }} mt-0.5 shrink-0">
                                                {{ $num }}
                                            </span>
                                            <div class="space-y-0.5">
                                                <h4 class="text-sm sm:text-base font-bold {{ $isDark ? 'text-white' : 'text-[#3B3029]' }}">
                                                    {{ $hlTitle }}
                                                </h4>
                                                @if(!empty($hlDesc))
                                                    <p class="text-xs sm:text-sm font-normal {{ $isDark ? 'text-[#E9DDCC]/70' : 'text-[#3B3029]/70' }} leading-relaxed">
                                                        {{ $hlDesc }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        {{-- Action Buttons (Primary CTA & WhatsApp Concierge) --}}
                        <div class="pt-4 flex flex-wrap items-center gap-4">
                            @if($buttonText && $buttonUrl)
                                <a href="{{ $buttonUrl }}"
                                   class="inline-flex items-center gap-3 px-8 py-3.5 rounded-xl text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 {{ $isDark ? 'bg-[#C5A46D] hover:bg-[#B89A62] text-[#242820]' : 'bg-[#3B3029] hover:bg-[#2B231D] text-white' }}">
                                    <span>{{ $buttonText }}</span>
                                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            @endif

                            @if($whatsAppUrl)
                                <a href="{{ $whatsAppUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-xs font-bold transition-all {{ $isDark ? 'bg-white/5 hover:bg-white/10 text-[#E9DDCC] border border-white/10' : 'bg-[#E9DDCC]/60 hover:bg-[#E9DDCC] text-[#3B3029] border border-[#E9DDCC]' }}">
                                    <svg class="w-4 h-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                    </svg>
                                    <span>{{ current_locale() === 'ar' ? 'استشارة الخبير عبر واتساب' : 'Fabric Advisory' }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
