@props(['section', 'data'])

@php
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $title = $section?->title ?: (current_locale() === 'ar' ? 'الأناقة تبدأ من اختيار القماش.' : 'Elegance Begins with the Choice of Fabric.');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'أكثر من ربع قرن في استيراد وانتقاء أنفس الخامات العالمية' : 'Over a Quarter-Century Curating Premier Global Weaves');
    $content = $section?->content ?: (current_locale() === 'ar' 
        ? 'في سلطان الأقمشة، نؤمن بأن الثوب الفاخر ليس مجرد مظهر، بل تجربة متكاملة من الملمس والراحة والأصالة. نختار بدقة خيوط الصوف الإنجليزي الخالص، والحرير الطبيعي الإيطالي، والقطن المصري فائق النعومة، لتلائم ذوقك الرفيع في كافة المناسبات والأوقات.' 
        : 'At Sultan Fabrics, we believe that true luxury begins at the weave. We meticulously source pure English wools, Italian silks, and long-staple cottons directly from heritage European and Japanese mills, offering discerning clients uncompromising drape and durability.');
    $buttonText = $section?->button_text ?: __('frontend.about');
    $buttonUrl = $section?->button_url ?: route('frontend.about');
    $imageUrl = $data['image_url'] ?? 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1000&auto=format&fit=crop&q=80';
@endphp

<section class="py-20 md:py-28 bg-[#FAF7F1] border-b border-[#E9DDCC]/80 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            {{-- Content Column --}}
            <div class="lg:col-span-7 space-y-7 text-start">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#E9DDCC]/60 text-[#A85F3D] text-xs font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                    <span>{{ $siteName }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-[1.2]">
                    {{ $title }}
                </h2>

                @if($subtitle)
                    <p class="text-base sm:text-lg font-bold text-[#A85F3D] leading-snug">
                        {{ $subtitle }}
                    </p>
                @endif

                <div class="text-sm sm:text-base text-[#3B3029]/80 leading-relaxed space-y-4 font-normal">
                    {!! nl2br(e($content)) !!}
                </div>

                {{-- Global Sourcing Origin Badges --}}
                <div class="pt-2 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/40 transition text-center">
                        <span class="text-lg mb-1 block">🇯🇵</span>
                        <span class="text-xs font-bold text-[#3B3029] block">اليابان</span>
                        <span class="text-[10px] text-[#3B3029]/60">ألياف نقية</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/40 transition text-center">
                        <span class="text-lg mb-1 block">🇬🇧</span>
                        <span class="text-xs font-bold text-[#3B3029] block">إنجلترا</span>
                        <span class="text-[10px] text-[#3B3029]/60">أصواف ملكية</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/40 transition text-center">
                        <span class="text-lg mb-1 block">🇮🇹</span>
                        <span class="text-xs font-bold text-[#3B3029] block">إيطاليا</span>
                        <span class="text-[10px] text-[#3B3029]/60">أنسجة راقية</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs hover:border-[#A85F3D]/40 transition text-center">
                        <span class="text-lg mb-1 block">🇨🇭</span>
                        <span class="text-xs font-bold text-[#3B3029] block">سويسرا</span>
                        <span class="text-[10px] text-[#3B3029]/60">قطن فاخر</span>
                    </div>
                </div>

                <div class="pt-3">
                    <a href="{{ $buttonUrl }}"
                       class="inline-flex items-center gap-2.5 px-8 py-4 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                        <span>{{ $buttonText }}</span>
                        <span class="rtl:rotate-180">&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Editorial Image Column --}}
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-xl aspect-[4/5] bg-[#E9DDCC] group">
                    <img src="{{ $imageUrl }}"
                         alt="{{ $title }}"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 start-5 end-5 p-4 rounded-2xl bg-white/90 backdrop-blur-md border border-white/40 text-start shadow-sm">
                        <span class="text-[10px] font-bold text-[#A85F3D] uppercase tracking-wider block mb-0.5">THE SULTAN ARCHIVE</span>
                        <p class="text-xs text-[#3B3029] font-bold leading-snug">
                            {{ current_locale() === 'ar' ? 'فحص خيوط الغزل بدقة للتأكد من كثافة النسيج وثبات لونه ومرونته' : 'Hand-inspected yarn density ensuring optimal drape, color fastness, and longevity.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
