@props(['section', 'data'])

@php
    $products = $data['products'] ?? collect();
    $title = $section?->title ?: (current_locale() === 'ar' ? 'أحدث وأرقى الأقمشة الفاخرة' : 'Latest & Finest Luxury Fabrics');
    $subtitle = $section?->subtitle ?: (current_locale() === 'ar' ? 'تشكيلة مختارة من أرقى الصوف، الكتان، والحرير الطبيعي تناسب كافة فصول السنة' : 'A handpicked curation of natural wools, linens, and silks tailored for every season');
    
    $whatsAppService = app(\App\Services\WhatsAppService::class);
    $ctaMessage = current_locale() === 'ar' 
        ? 'مرحباً، أود استشارة فريق سلطان للمساعدة في اختيار القماش وتفصيل الثوب المناسب.' 
        : 'Hello, I would like consultation from the Sultan team to help choose the right fabric.';
    $ctaWaUrl = $whatsAppService->chatUrl($ctaMessage) ?? whatsapp_url();
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($products->isNotEmpty())
    <section class="py-20 md:py-28 bg-gradient-to-b from-[#FAF7F1] via-[#F7F2EA] to-[#FAF7F1] border-b border-[#E9DDCC]/80 relative overflow-hidden">
        {{-- Subtle decorative ambient glow --}}
        <div class="absolute -top-32 start-1/2 -translate-x-1/2 w-96 h-96 bg-[#C5A46D]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            {{-- Section Header --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-6">
                <div class="max-w-2xl text-start">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#E9DDCC]/70 border border-[#E9DDCC] text-[#A85F3D] text-xs font-bold uppercase tracking-wider mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D]"></span>
                        <span>{{ $siteName }} — {{ current_locale() === 'ar' ? 'الأرشيف الملكي' : 'THE SULTAN ARCHIVE' }}</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight leading-[1.2]">
                        {{ $title }}
                    </h2>

                    @if($subtitle)
                        <p class="text-sm sm:text-base text-[#3B3029]/75 mt-2.5 leading-relaxed font-normal">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.products.index') }}"
                   class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl border border-[#C5A46D] text-[#3B3029] hover:bg-[#C5A46D] hover:text-[#242820] font-bold text-xs sm:text-sm transition-all duration-300 shadow-2xs group shrink-0">
                    <span>{{ __('frontend.view_all_fabrics') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            {{-- 4-Column Fabric Cards Grid with Image Carousel inside each --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <x-frontend.product-card :product="$product" />
                @endforeach
            </div>

            {{-- PART 4: Homepage WhatsApp Fabric Advisory & Consultation CTA --}}
            <div class="mt-16 bg-[#242820] rounded-3xl p-8 sm:p-10 border border-[#C5A46D]/30 shadow-2xl relative overflow-hidden">
                {{-- Decorative gold ambient gradient --}}
                <div class="absolute -end-16 -top-16 w-64 h-64 bg-[#C5A46D]/15 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-start">
                    <div class="max-w-2xl space-y-2">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C5A46D]/20 text-[#C5A46D] text-[11px] font-bold tracking-wider uppercase mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#25D366] animate-ping"></span>
                            <span>{{ current_locale() === 'ar' ? 'استشارة فورية من خبير النسيج' : 'Instant Fabric Consultation' }}</span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                            {{ current_locale() === 'ar' ? 'هل تبحث عن القماش المناسب لك؟' : 'Looking for the Perfect Fabric for You?' }}
                        </h3>

                        <p class="text-sm sm:text-base text-[#E9DDCC]/80 font-normal leading-relaxed">
                            {{ current_locale() === 'ar' 
                                ? 'تواصل مع فريق السلطان وسنساعدك في اختيار ما يناسب ذوقك وتفصيل ثوبك من بين أفخر المنسوجات.' 
                                : 'Connect with the Sultan team and we will assist you in selecting the ideal textile tailored to your personal bespoke standard.' }}
                        </p>
                    </div>

                    <div class="shrink-0 flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                        <a href="{{ $ctaWaUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white font-bold text-sm shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                            </svg>
                            <span>{{ current_locale() === 'ar' ? 'تواصل معنا عبر واتساب' : 'Chat with Us on WhatsApp' }}</span>
                        </a>

                        <a href="{{ route('frontend.products.index') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl border border-white/20 hover:border-white/40 text-white font-bold text-sm transition-all duration-300">
                            <span>{{ __('frontend.view_all_fabrics') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
