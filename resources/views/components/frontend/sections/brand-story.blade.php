@props(['section', 'data'])

@php
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    
    // Resolve dynamic content directly from backend
    $title = $section?->title;
    $subtitle = $section?->subtitle;
    $content = $section?->content;
    
    // Fallback only if no section exists at all
    if (!$section) {
        $title = current_locale() === 'ar' ? 'الأناقة تبدأ من اختيار القماش.' : 'Elegance Begins with the Choice of Fabric.';
        $subtitle = current_locale() === 'ar' ? 'أكثر من ربع قرن في استيراد وانتقاء أنفس الخامات العالمية' : 'Over a Quarter-Century Curating Premier Global Weaves';
        $content = current_locale() === 'ar' 
            ? 'في سلطان الأقمشة، نؤمن بأن الثوب الفاخر ليس مجرد مظهر، بل تجربة متكاملة من الملمس والراحة والأصالة.' 
            : 'At Sultan Fabrics, we believe that true luxury begins at the weave.';
    }

    $buttonText = $section?->button_text ?: __('frontend.about');
    $buttonUrl = $section?->button_url ?: route('frontend.about');
    $imageUrl = $data['image_url'] ?? $section?->image_url ?? 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1000&auto=format&fit=crop&q=80';
    
    // Sourcing Cards / Badges: ONLY displayed if provided from backend configuration
    $badges = $section?->configuration['badges'] ?? $section?->configuration['cards'] ?? [];
    
    // Image caption overlay: ONLY displayed if provided from backend configuration
    $imageCaption = $section?->configuration['image_caption'] ?? null;
@endphp

<section class="py-16 md:py-24 bg-[#FAF7F1] border-b border-[#E9DDCC]/80 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            
            {{-- Content Column --}}
            <div class="lg:col-span-7 space-y-6 text-start">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#E9DDCC]/60 text-[#A85F3D] text-xs font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                    <span>{{ $siteName }}</span>
                </div>

                @if($title)
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-[1.2]">
                        {{ $title }}
                    </h2>
                @endif

                @if($subtitle)
                    <p class="text-base sm:text-lg font-bold text-[#A85F3D] leading-snug">
                        {{ $subtitle }}
                    </p>
                @endif

                @if($content)
                    <div class="text-sm sm:text-base text-[#3B3029]/80 leading-relaxed space-y-4 font-normal">
                        {!! nl2br(e($content)) !!}
                    </div>
                @endif

                {{-- Dynamic Cards / Badges: Rendered ONLY if configured from backend --}}
                @if(!empty($badges) && is_array($badges) && count($badges) > 0)
                    <div class="pt-2 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($badges as $badge)
                            <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/40 transition text-center">
                                @if(!empty($badge['flag'] ?? $badge['icon']))
                                    <span class="text-lg mb-1 block">{{ $badge['flag'] ?? $badge['icon'] }}</span>
                                @endif
                                <span class="text-xs font-bold text-[#3B3029] block">{{ $badge['title'] ?? $badge['country'] ?? '' }}</span>
                                @if(!empty($badge['desc'] ?? $badge['subtitle']))
                                    <span class="text-[10px] text-[#3B3029]/60">{{ $badge['desc'] ?? $badge['subtitle'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Action Button --}}
                @if($buttonText && $buttonUrl)
                    <div class="pt-2">
                        <a href="{{ $buttonUrl }}"
                           class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                            <span>{{ $buttonText }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Editorial Image Column (Clean, No Obstructive Overlays) --}}
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-[4/5] bg-[#2B231D] group">
                    @php
                        $isBrandVideo = !empty($imageUrl) && (
                            preg_match('/\.(mp4|webm|ogg|mov)(\?.*)?$/i', $imageUrl) ||
                            str_contains($imageUrl, 'video')
                        );
                    @endphp

                    @if($isBrandVideo)
                        <video autoplay muted loop playsinline class="w-full h-full object-cover">
                            <source src="{{ $imageUrl }}" type="video/mp4">
                        </video>
                    @else
                        <img src="{{ $imageUrl }}"
                             alt="{{ $title ?? $siteName }}"
                             loading="lazy"
                             class="w-full h-full object-contain object-center transition-transform duration-700 group-hover:scale-[1.015]">
                    @endif
                    
                    {{-- Optional image caption ONLY if defined from backend --}}
                    @if($imageCaption)
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute bottom-5 start-5 end-5 p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-white/40 text-start shadow-sm">
                            <span class="text-[10px] font-bold text-[#A85F3D] uppercase tracking-wider block mb-0.5">THE SULTAN ARCHIVE</span>
                            <p class="text-xs text-[#3B3029] font-bold leading-snug">
                                {{ $imageCaption }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
