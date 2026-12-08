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
    <section class="py-12 sm:py-16 bg-[#FAF7F1] border-t border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-motion="reveal" class="group relative isolate min-h-[520px] overflow-hidden rounded-2xl border border-[#E2D5C4] bg-[#2B231D] shadow-xl sm:rounded-3xl sm:min-h-[560px] lg:min-h-[600px]">
                {{-- Full-bleed editorial portrait: no side gutters around the photograph. --}}
                <div class="pointer-events-none absolute inset-0 select-none">
                    <img src="https://res.cloudinary.com/uyy2g9kj/image/upload/v1795719413/Crowned_Sultan_Fabrics_Portrait.png"
                         alt="{{ current_locale() === 'ar' ? 'سلطان الأقمشة — أصالة وحرفية' : 'Sultan Fabrics Editorial Portrait' }}"
                         class="absolute inset-0 h-full w-full object-cover object-[center_18%] transition-transform duration-700 group-hover:scale-[1.015]"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1A1410]/90 via-[#1A1410]/15 to-[#1A1410]/20 md:ltr:bg-gradient-to-r md:ltr:from-[#1A1410]/95 md:ltr:via-[#1A1410]/65 md:ltr:to-transparent md:rtl:bg-gradient-to-l md:rtl:from-[#1A1410]/95 md:rtl:via-[#1A1410]/65 md:rtl:to-transparent"></div>
                </div>

                {{-- Copy is placed directly over the photograph, as in the earlier CTA. --}}
                <div class="relative z-10 flex min-h-[520px] items-end px-6 py-8 sm:min-h-[560px] sm:px-10 sm:py-10 lg:min-h-[600px] lg:items-center lg:px-16">
                    <div class="max-w-xl space-y-5 text-start sm:space-y-6">
                        <div class="flex items-center gap-2 select-none">
                            <span class="h-px w-6 bg-[#C4A482]"></span>
                            <span class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#E0C48F] sm:text-xs">
                            {{ current_locale() === 'ar' ? 'حكاية سلطان • A SULTAN STORY' : 'A SULTAN STORY' }}
                            </span>
                        </div>

                        <h2 class="text-3xl font-black leading-[1.25] tracking-tight text-[#FAF7F1] sm:text-4xl lg:text-5xl">
                            @if(current_locale() === 'ar')
                                أناقة تليق بك... <span class="text-[#E0A37D]">وتفاصيل تصنع الفرق</span>
                            @else
                                Made to move <span class="text-[#E0A37D]">with you.</span>
                            @endif
                        </h2>

                        <p class="max-w-lg text-sm font-normal leading-relaxed text-[#FAF7F1]/85 sm:text-base">
                            {{ current_locale() === 'ar'
                                ? 'اكتشف عالم سلطان الأقمشة، حيث تلتقي جودة الخامات مع أصالة التصميم، لتمنحك حضوراً يفيض بالفخامة والتميز.'
                                : 'Discover the world of Sultan Fabrics, where exquisite material quality meets authentic design, crafted to elevate your bespoke wardrobe.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-1 sm:gap-4">
                            <a href="{{ route('frontend.collections.index', ['locale' => current_locale()]) }}"
                               class="group/btn inline-flex min-h-12 items-center gap-3 rounded-lg bg-[#A85F3D] px-6 py-3.5 text-xs font-bold tracking-[0.08em] text-white shadow-sm transition duration-300 hover:bg-[#935133] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <span>{{ current_locale() === 'ar' ? 'اكتشف مجموعتنا' : 'EXPLORE THE COLLECTION' }}</span>
                                <span class="inline-block transition-transform duration-300 group-hover/btn:translate-x-1 rtl:group-hover/btn:-translate-x-1 rtl:rotate-180">&rarr;</span>
                            </a>

                            @if($whatsAppUrl)
                                <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex min-h-12 items-center gap-2 rounded-lg px-4 py-3 text-xs font-semibold text-[#FAF7F1] transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    <svg class="h-4 w-4 shrink-0 fill-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                    </svg>
                                    <span>{{ current_locale() === 'ar' ? 'استشارة فورية عبر واتساب' : 'WhatsApp Concierge' }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
