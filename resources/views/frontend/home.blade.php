<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.home') }}
    </x-slot:title>

    @php
        $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
        $siteTagline = \App\Models\Setting::get('site_tagline');
        $contactPhone = \App\Models\Setting::get('contact_phone');
        $contactAddress = \App\Models\Setting::get('contact_address', current_locale() === 'ar' ? 'المملكة العربية السعودية — الرياض' : 'Riyadh, Kingdom of Saudi Arabia');
        $whatsAppUrl = whatsapp_url();
    @endphp

    @if(!empty($renderableSections) && $renderableSections->isNotEmpty())
        {{-- ========================================================================= --}}
        {{-- 1. DYNAMIC HOMEPAGE BUILDER SECTIONS (RESOLVED AND ORDERED FROM DATABASE) --}}
        {{-- ========================================================================= --}}
        @foreach($renderableSections as $item)
            @php
                $section = $item['section'];
                $data = $item['data'];
            @endphp
            <x-dynamic-component :component="'frontend.sections.' . $section->view_component" :section="$section" :data="$data" />
        @endforeach
    @else
        {{-- ========================================================================= --}}
        {{-- 2. CURATED LUXURY FALLBACK (SECTIONS 01 - 08)                             --}}
        {{-- ========================================================================= --}}
        {{-- Section 01: Hero Slider --}}
        <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_HOME" variant="hero" :show-fallback="true" />

        {{-- Section 02: Brand Introduction --}}
        <x-frontend.sections.brand-story :section="null" :data="[]" />

        {{-- Section 03: Fabric Library / Categories --}}
        @if($categories->isNotEmpty())
            <x-frontend.sections.categories :section="null" :data="['categories' => $categories]" />
        @endif

        {{-- Section 04: Featured Collections --}}
        @if($collections->isNotEmpty())
            <x-frontend.sections.featured-collections :section="null" :data="['collections' => $collections]" />
        @endif

        {{-- Section 05: Featured Fabrics Specimen Grid --}}
        @if($featuredProducts->isNotEmpty())
            <x-frontend.sections.featured-products :section="null" :data="['products' => $featuredProducts]" />
        @endif

        {{-- Section 07: Latest Arrivals --}}
        @if(isset($latestProducts) && $latestProducts->isNotEmpty())
            <x-frontend.sections.latest-products :section="null" :data="['products' => $latestProducts]" />
        @endif

        {{-- Showroom Gallery (Fallback) --}}
        @if(isset($gallery) && $gallery->isNotEmpty())
            <x-frontend.sections.gallery :section="null" :data="['gallery' => $gallery]" />
        @endif

        {{-- Section 08: Why Sultan (Brand Advantages) --}}
        <x-frontend.sections.why-sultan />
    @endif

    {{-- Customer Reviews — آراء عملائنا --}}
    @if(isset($customerReviews) && $customerReviews->isNotEmpty())
        <x-frontend.sections.customer-reviews :reviews="$customerReviews" />
    @endif

    {{-- ========================================================================= --}}
    {{-- SECTION 09: EDITORIAL CTA BANNER — FIGMA REFERENCE / SULTAN STORY          --}}
    {{-- "أناقة تليق بك... وتفاصيل تصنع الفرق"                                        --}}
    {{-- ========================================================================= --}}
    <section class="py-12 sm:py-20 bg-[#FAF7F1] border-t border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-[#1A1410] border border-[#3B3029]/80 shadow-2xl min-h-[460px] sm:min-h-[500px] lg:min-h-[540px] flex items-center group isolate [transform:translateZ(0)] outline-none focus:outline-none focus:ring-0">
                
                {{-- Background Atmosphere / Ambient Glow --}}
                <div class="absolute -start-20 -top-20 w-80 h-80 rounded-full bg-[#A85F3D]/10 blur-3xl pointer-events-none select-none"></div>
                <div class="absolute -end-20 -bottom-20 w-80 h-80 rounded-full bg-[#C4A482]/10 blur-3xl pointer-events-none select-none"></div>

                {{-- Editorial Portrait Photography (Official Crowned Sultan Fabrics Portrait) --}}
                <div class="absolute inset-y-0 end-0 w-full md:w-3/5 lg:w-[55%] overflow-hidden pointer-events-none select-none">
                    <img src="https://res.cloudinary.com/uyy2g9kj/image/upload/v1795719413/Crowned_Sultan_Fabrics_Portrait.png"
                         alt="{{ current_locale() === 'ar' ? 'سلطان الأقمشة — أصالة وحرفية' : 'Sultan Fabrics Editorial Portrait' }}"
                         class="w-full h-full object-cover object-top sm:object-[center_15%] transform scale-100 group-hover:scale-105 transition-transform duration-1000 ease-out select-none pointer-events-none"
                         loading="lazy">

                    {{-- Horizontal Seamless Gradient Blend into Dark Backdrop --}}
                    {{-- In LTR: photo is on the right, fades to solid dark on the left --}}
                    <div class="absolute inset-0 hidden md:block ltr:bg-gradient-to-r ltr:from-[#1A1410] ltr:via-[#1A1410]/50 ltr:to-transparent pointer-events-none"></div>
                    {{-- In RTL: photo is on the left, fades to solid dark on the right --}}
                    <div class="absolute inset-0 hidden md:block rtl:bg-gradient-to-l rtl:from-[#1A1410] rtl:via-[#1A1410]/50 rtl:to-transparent pointer-events-none"></div>

                    {{-- Vertical Edge Vignettes (Top & Bottom subtle fade) --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1A1410] via-transparent to-[#1A1410]/40 pointer-events-none"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-[#1A1410]/30 via-transparent to-[#1A1410]/70 pointer-events-none"></div>

                    {{-- Mobile/Tablet Dark Wash for Guaranteed Text Contrast --}}
                    <div class="absolute inset-0 md:hidden bg-[#1A1410]/80 backdrop-blur-[1px] pointer-events-none"></div>
                </div>

                {{-- Editorial Typography & Call-To-Action Content Layer --}}
                <div class="relative z-10 w-full md:w-3/5 lg:w-1/2 p-6 sm:p-10 lg:p-16 space-y-6">
                    {{-- Eyebrow / Category Tag (Matching Figma "A SULTAN STORY") --}}
                    <div class="flex items-center gap-2 select-none">
                        <span class="w-6 h-px bg-[#C4A482]/60 inline-block"></span>
                        <span class="text-[11px] sm:text-xs font-semibold tracking-[0.25em] text-[#C4A482] uppercase">
                            {{ current_locale() === 'ar' ? 'حكاية سلطان • A SULTAN STORY' : 'A SULTAN STORY' }}
                        </span>
                    </div>

                    {{-- Main Editorial Headline --}}
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#FAF7F1] leading-[1.25] tracking-tight">
                        {{ current_locale() === 'ar' ? 'أناقة تليق بك... وتفاصيل تصنع الفرق' : 'Made to move with you.' }}
                    </h2>

                    {{-- Supporting Narrative Text --}}
                    <p class="text-sm sm:text-base text-[#E9DDCC]/80 font-normal leading-relaxed max-w-lg">
                        {{ current_locale() === 'ar' 
                            ? 'اكتشف عالم سلطان الأقمشة، حيث تلتقي جودة الخامات مع أصالة التصميم، لتمنحك حضوراً يفيض بالفخامة والتميز.' 
                            : 'Discover the world of Sultan Fabrics, where exquisite material quality meets authentic design, crafted to elevate your bespoke wardrobe.' }}
                    </p>

                    {{-- Primary & Secondary Actions (Matching Figma Reference Outline Style) --}}
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        {{-- Primary Editorial Button --}}
                        <a href="{{ route('frontend.collections.index', ['locale' => current_locale()]) }}"
                           class="inline-flex items-center gap-3 px-8 py-3.5 border border-[#E9DDCC]/50 hover:border-[#A85F3D] text-[#FAF7F1] hover:text-white bg-white/5 hover:bg-[#A85F3D] text-xs font-bold tracking-[0.15em] uppercase transition duration-300 shadow-sm group/btn outline-none focus:outline-none focus-visible:outline-none focus:ring-0 active:outline-none select-none">
                            <span>{{ current_locale() === 'ar' ? 'اكتشف مجموعتنا' : 'EXPLORE THE COLLECTION' }}</span>
                            <span class="inline-block transition-transform duration-300 group-hover/btn:translate-x-1 rtl:group-hover/btn:-translate-x-1 rtl:rotate-180">&rarr;</span>
                        </a>

                        {{-- Secondary WhatsApp Concierge Link --}}
                        @if($whatsAppUrl)
                            <a href="{{ $whatsAppUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-4 py-3 rounded-lg text-xs font-semibold text-[#E9DDCC]/80 hover:text-white hover:bg-white/10 transition outline-none focus:outline-none focus-visible:outline-none focus:ring-0 active:outline-none select-none">
                                <svg class="w-4 h-4 fill-[#25D366] shrink-0" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                </svg>
                                <span>{{ current_locale() === 'ar' ? 'استشارة فورية عبر واتساب' : 'WhatsApp Concierge' }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
