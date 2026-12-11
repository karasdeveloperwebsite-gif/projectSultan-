@php
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $description = \App\Models\Setting::get(
        'site_description', 
        current_locale() === 'ar' 
            ? 'دار سلطان للأقمشة — أصالة الخامات وأرقى منسوجات الجلاليب والأقمشة الفاخرة المصممة بهيبة وإتقان.' 
            : 'Sultan Fabrics — Authentic textiles, bespoke fabrics, and prestigious galabiyas crafted with distinction.'
    );
    $phone = \App\Models\Setting::get('contact_phone', '+20 100 000 0000');
    $email = \App\Models\Setting::get('contact_email', 'contact@sultanfabrics.com');
    $address = \App\Models\Setting::get('address') ?: \App\Models\Setting::get('contact_address', 'جمهورية مصر العربية');
    $whatsAppUrl = whatsapp_url();

    // Actual social links
    $instagram = \App\Models\Setting::get('instagram_url') ?: \App\Models\Setting::get('social_instagram');
    $facebook = \App\Models\Setting::get('facebook_url') ?: \App\Models\Setting::get('social_facebook');
    $tiktok = \App\Models\Setting::get('tiktok_url') ?: \App\Models\Setting::get('social_tiktok');
    $logoUrl = \App\Models\Setting::logoUrl();
@endphp

{{-- ========================================================================= --}}
{{-- SULTAN FABRICS — PROFESSIONAL COMPACT FOOTER                              --}}
{{-- Exact Background: #242820 (Dark Olive Charcoal)                           --}}
{{-- Clean 3-Column Layout | Only Real Pages | Prominent Visible Logo          --}}
{{-- ========================================================================= --}}
<footer class="bg-[#242820] text-[#FAF7F1] mt-auto border-t border-[#FAF7F1]/10 selection:bg-[#A85F3D] selection:text-white" dir="{{ current_direction() }}">
    
    {{-- Main Compact Content Container --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 pt-24 sm:py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            {{-- ============================================================= --}}
            {{-- COLUMN 1: PROMINENT BRAND LOGO & IDENTITY (Col Span 5)        --}}
            {{-- ============================================================= --}}
            <div class="md:col-span-5 space-y-4">
                {{-- Prominent Logo Presentation with High Contrast & Crisp Visibility --}}
                <a href="{{ route('frontend.home', ['locale' => current_locale()]) }}" 
                   class="inline-flex max-w-full items-center justify-center p-3 rounded-2xl bg-[#FAF7F1] hover:bg-white shadow-md border border-[#FAF7F1]/20 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#A85F3D]"
                   title="{{ $siteName }}">
                    @if(!empty($logoUrl))
                        <img src="{{ $logoUrl }}"
                             alt="{{ $siteName }}"
                             loading="eager"
                             class="block h-12 w-auto max-w-full object-contain sm:h-16 sm:max-w-[260px]"
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                        <div class="hidden flex-col items-center justify-center">
                            <span class="text-lg font-bold text-[#3B3029]">{{ $siteName }}</span>
                            <span class="text-[10px] text-[#A85F3D] font-semibold tracking-wider">سلطان الأقمشة</span>
                        </div>
                    @else
                        <div class="flex items-center gap-2.5 px-2">
                            <div class="w-10 h-10 rounded-xl bg-[#A85F3D] text-[#FAF7F1] font-bold text-base flex items-center justify-center shadow-xs">
                                س
                            </div>
                            <div class="flex flex-col text-start">
                                <span class="text-base font-bold text-[#3B3029]">{{ $siteName }}</span>
                                <span class="text-[10px] text-[#A85F3D] font-semibold tracking-wider">سلطان الأقمشة</span>
                            </div>
                        </div>
                    @endif
                </a>

                {{-- Concise Brand Description --}}
                <p class="text-xs sm:text-sm text-[#E9DDCC]/80 leading-relaxed max-w-sm pt-1">
                    {{ $description }}
                </p>

                {{-- Social Media Channels (Configured Accounts Only) --}}
                @if($instagram || $facebook || $tiktok || $whatsAppUrl)
                    <div class="pt-1 flex items-center gap-2.5">
                        @if($instagram)
                            <a href="{{ $instagram }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition-colors duration-200 focus:outline-none" 
                               title="إنستغرام سلطان الأقمشة">
                                <span class="sr-only">Instagram</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.449-1.44z"/></svg>
                            </a>
                        @endif

                        @if($facebook)
                            <a href="{{ $facebook }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition-colors duration-200 focus:outline-none" 
                               title="فيسبوك سلطان الأقمشة">
                                <span class="sr-only">Facebook</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.667 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/></svg>
                            </a>
                        @endif

                        @if($tiktok)
                            <a href="{{ $tiktok }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition-colors duration-200 focus:outline-none" 
                               title="تيك توك سلطان الأقمشة">
                                <span class="sr-only">TikTok</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.27 1.76-.23.99-.04 2.09.6 2.89.65.84 1.67 1.34 2.72 1.34.88-.02 1.73-.39 2.34-1.01.62-.64.95-1.52.96-2.41V.02z"/></svg>
                            </a>
                        @endif

                        @if($whatsAppUrl)
                            <a href="{{ $whatsAppUrl }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#25D366] text-[#FAF7F1] flex items-center justify-center transition-colors duration-200 focus:outline-none" 
                               title="واتساب سلطان الأقمشة">
                                <span class="sr-only">WhatsApp</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/></svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- ============================================================= --}}
            {{-- COLUMN 2: REAL PUBLIC WEBSITE PAGES ONLY (Col Span 3)         --}}
            {{-- Matches the exact pages present in the Header Navigation     --}}
            {{-- ============================================================= --}}
            <div class="md:col-span-3 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#A85F3D]"></span>
                    <h4 class="text-xs sm:text-sm font-bold text-[#FAF7F1] tracking-wider">
                        روابط الموقع
                    </h4>
                </div>

                <ul class="space-y-2 text-xs sm:text-sm">
                    <li>
                        <a href="{{ route('frontend.home', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            الرئيسية
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.about', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            {{ __('frontend.our_story') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.products.index', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            الأقمشة والمنتجات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.categories.index', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            {{ __('frontend.our_collections') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.collections.index', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            {{ __('frontend.sultan_collections') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.gallery.index', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            معرض الصور
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.contact', ['locale' => current_locale()]) }}" 
                           class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition-colors duration-150 inline-block">
                            {{ __('frontend.contact_us') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ============================================================= --}}
            {{-- COLUMN 3: REAL CONTACT INFORMATION ONLY (Col Span 4)         --}}
            {{-- ============================================================= --}}
            <div class="md:col-span-4 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#7C8A72]"></span>
                    <h4 class="text-xs sm:text-sm font-bold text-[#FAF7F1] tracking-wider">
                        معلومات التواصل
                    </h4>
                </div>

                <ul class="space-y-3 text-xs sm:text-sm text-[#E9DDCC]/85">
                    {{-- Actual Address --}}
                    @if($address)
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#7C8A72] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="leading-relaxed">{{ $address }}</span>
                        </li>
                    @endif

                    {{-- Actual Phone Number --}}
                    @if($phone)
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#A85F3D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:{{ $phone }}" dir="ltr" class="hover:text-[#A85F3D] font-mono transition">
                                {{ $phone }}
                            </a>
                        </li>
                    @endif

                    {{-- Actual Email --}}
                    @if($email)
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#7C8A72] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:{{ $email }}" class="hover:text-[#A85F3D] transition truncate">
                                {{ $email }}
                            </a>
                        </li>
                    @endif

                    {{-- WhatsApp Direct Chat Button --}}
                    @if($whatsAppUrl)
                        <li class="pt-1.5">
                            <a href="{{ $whatsAppUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-3.5 py-1.5 text-xs font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] rounded-lg transition-colors shadow-xs">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                </svg>
                                <span>تواصل عبر واتساب</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- BOTTOM BAR: MINIMAL COPYRIGHT & HERITAGE ACCENT                       --}}
    {{-- ===================================================================== --}}
    <div class="border-t border-[#FAF7F1]/10 py-5 px-4 sm:px-6 lg:px-8 bg-[#1E211A]">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#E9DDCC]/70 text-center sm:text-start">
            <p>
                &copy; {{ date('Y') }} 
                <span class="font-bold text-[#FAF7F1]">{{ $siteName }}</span>. 
                جميع الحقوق محفوظة.
            </p>
            <p class="text-[11px] text-[#E9DDCC]/50">
                أصالة النسيج وفخامة المظهر
            </p>
        </div>
    </div>

</footer>
