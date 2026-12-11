@php
    $current = current_locale();
    $targetLocale = $current === 'ar' ? 'en' : 'ar';
    $targetLanguageLabel = $current === 'ar' ? 'English' : 'العربية';
    $switchUrl = alternate_url($targetLocale);
    $customNavPages = \App\Models\Page::published()->inNav()->ordered()->get()->filter(fn($p) => !$p->isSystemPage());
    $primaryCategories = \App\Models\Category::active()->root()
        ->with(['media', 'primaryImage', 'children' => fn ($query) => $query->active()->with(['media', 'primaryImage'])])
        ->ordered()->get();
@endphp

<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 bg-[#FAF7F1]/95 backdrop-blur-md border-b border-[#E9DDCC]/80 transition-all shadow-xs">
    {{-- Main Navbar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 sm:h-22">
            {{-- Brand Logo (Positioned right in RTL / Arabic) --}}
            <a href="{{ route('frontend.home') }}" class="flex items-center shrink-0 focus:outline-none focus:ring-2 focus:ring-[#A85F3D] rounded-lg py-1">
                <x-brand-logo maxHeight="50px" maxWidth="220px" />
            </a>

            {{-- Desktop Navigation Links (Strict Arabic Order: 1. الرئيسية 2. من نحن 3. الأقمشة والمنتجات 4. التصنيفات 5. المجموعات 6. معرض الصور 7. اتصل بنا) --}}
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                {{-- 1. الرئيسية --}}
                <a href="{{ route('frontend.home') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.home') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.home') }}
                </a>

                {{-- 2. من نحن --}}
                <a href="{{ route('frontend.about') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.about') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.our_story') }}
                </a>

                {{-- 3. الأقمشة والمنتجات --}}
                <a href="{{ route('frontend.products.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.products.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.products') }}
                </a>

                {{-- 4. تشكيلاتنا --}}
                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false" class="relative flex items-center rounded-lg {{ request()->routeIs('frontend.categories.*') ? 'bg-[#F5EEE4]' : '' }}">
                    <a href="{{ route('frontend.categories.index') }}" @focus="open = true"
                       class="py-2 ps-3.5 pe-1 text-sm font-semibold transition {{ request()->routeIs('frontend.categories.*') ? 'text-[#A85F3D] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D]' }}">
                        {{ __('frontend.our_collections') }}
                    </a>
                    <button type="button" @click="open = true" :aria-expanded="open.toString()" aria-haspopup="true" aria-label="{{ __('frontend.our_collections') }}"
                            class="me-1 flex h-10 w-8 items-center justify-center rounded-md text-[#625349] hover:text-[#A85F3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">
                        <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                    </button>
                    <div x-show="open" x-cloak x-transition @click.outside="open = false" class="absolute start-0 top-full z-50 mt-2 w-[22rem] rounded-xl border border-[#E9DDCC] bg-white p-2 shadow-xl">
                        @foreach($primaryCategories as $mainCategory)
                            @php
                                $menuImage = $mainCategory->primaryImage ?? $mainCategory->media->first();
                                if (!$menuImage) {
                                    foreach ($mainCategory->children as $menuChild) {
                                        $menuImage = $menuChild->primaryImage ?? $menuChild->media->first();
                                        if ($menuImage) break;
                                    }
                                }
                            @endphp
                            <a href="{{ route('frontend.categories.show', ['slug' => localized_slug($mainCategory)]) }}" @focus="open = true" class="flex min-h-[68px] items-center gap-3 rounded-lg p-2 transition hover:bg-[#FAF7F1] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">
                                @if($menuImage)<img src="{{ $menuImage->url }}" alt="" class="h-12 w-14 shrink-0 rounded-md object-cover">@else<div class="h-12 w-14 shrink-0 rounded-md bg-[#F5EEE4]"></div>@endif
                                <span class="min-w-0 flex-1 text-sm font-bold text-[#3B3029]">{{ $mainCategory->name }}</span>
                                <svg class="h-4 w-4 shrink-0 text-[#A85F3D] rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6" /></svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- 5. المجموعات --}}
                <a href="{{ route('frontend.collections.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.collections.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.sultan_collections') }}
                </a>

                {{-- 6. معرض الصور --}}
                <a href="{{ route('frontend.gallery.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.gallery.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.gallery') }}
                </a>

                {{-- 7. اتصل بنا --}}
                <a href="{{ route('frontend.contact') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.contact') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.contact_us') }}
                </a>

                {{-- Custom Dynamic Pages marked show_in_nav --}}
                @foreach($customNavPages as $navPage)
                    <a href="{{ route('frontend.pages.show', ['locale' => $current, 'slug' => $navPage->slug_ar ?: $navPage->slug_en]) }}"
                       class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->is('*pages/'.$navPage->slug_ar) || request()->is('*pages/'.$navPage->slug_en) ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                        {{ $navPage->title }}
                    </a>
                @endforeach
            </nav>

            {{-- Right Actions (Desktop) --}}
            <div class="hidden md:flex items-center gap-3">
                {{-- Language Switcher Pill --}}
                <a href="{{ $switchUrl }}"
                   class="px-3.5 py-2 text-xs font-bold rounded-full border border-[#E9DDCC] bg-white text-[#3B3029] hover:bg-[#F5EEE4] hover:border-[#A85F3D] hover:text-[#A85F3D] shadow-2xs transition inline-flex items-center gap-1.5"
                   title="{{ __('frontend.switch_language') }}">
                    <svg class="w-3.5 h-3.5 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                    <span>{{ $targetLanguageLabel }}</span>
                </a>
            </div>

            {{-- Mobile Hamburger Button & Quick Switcher --}}
            <div class="flex items-center gap-2 lg:hidden">
                <a href="{{ $switchUrl }}"
                   class="px-2.5 py-1 text-xs font-bold rounded-lg border border-[#E9DDCC] bg-white text-[#3B3029]">
                    {{ $targetLocale === 'ar' ? 'عربي' : 'EN' }}
                </a>

                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="p-2 rounded-xl text-[#3B3029] hover:bg-[#E9DDCC]/50 focus:outline-none focus:ring-2 focus:ring-[#A85F3D]"
                        :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                        aria-label="{{ __('frontend.open_menu') }}">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Dropdown (Strict Arabic Order) --}}
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="mobileMenuOpen = false"
         class="lg:hidden border-t border-[#E9DDCC] bg-[#FAF7F1] px-4 pt-3 pb-6 space-y-1.5 shadow-lg">
        {{-- 1. الرئيسية --}}
        <a href="{{ route('frontend.home') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.home') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.home') }}
        </a>

        {{-- 2. من نحن --}}
        <a href="{{ route('frontend.about') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.about') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.our_story') }}
        </a>

        {{-- 3. الأقمشة والمنتجات --}}
        <a href="{{ route('frontend.products.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.products.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.products') }}
        </a>

        {{-- 4. تشكيلاتنا --}}
        <details class="group rounded-xl {{ request()->routeIs('frontend.categories.*') ? 'bg-[#F5EEE4]' : '' }}">
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold text-[#3B3029] transition hover:bg-[#F5EEE4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">
                <span>{{ __('frontend.our_collections') }}</span>
                <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
            </summary>
            <div class="space-y-1 px-2 pb-2 ps-5">
                <a href="{{ route('frontend.categories.index') }}" class="block min-h-11 rounded-lg px-3 py-3 text-sm font-bold text-[#A85F3D] transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">{{ __('frontend.discover_sultan_collections') }}</a>
                @foreach($primaryCategories as $mainCategory)
                    <a href="{{ route('frontend.categories.show', ['slug' => localized_slug($mainCategory)]) }}" class="block min-h-11 rounded-lg px-3 py-3 text-sm font-semibold text-[#625349] transition hover:bg-white hover:text-[#A85F3D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A85F3D]">{{ $mainCategory->name }}</a>
                @endforeach
            </div>
        </details>

        {{-- 5. المجموعات --}}
        <a href="{{ route('frontend.collections.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.collections.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.sultan_collections') }}
        </a>

        {{-- 6. معرض الصور --}}
        <a href="{{ route('frontend.gallery.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.gallery.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.gallery') }}
        </a>

        {{-- 7. اتصل بنا --}}
        <a href="{{ route('frontend.contact') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.contact') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.contact_us') }}
        </a>

        {{-- Custom Dynamic Pages --}}
        @foreach($customNavPages as $navPage)
            <a href="{{ route('frontend.pages.show', ['locale' => $current, 'slug' => $navPage->slug_ar ?: $navPage->slug_en]) }}"
               class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->is('*pages/'.$navPage->slug_ar) || request()->is('*pages/'.$navPage->slug_en) ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
                {{ $navPage->title }}
            </a>
        @endforeach
    </div>
</header>
