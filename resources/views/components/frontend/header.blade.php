@php
    $current = current_locale();
    $targetLocale = $current === 'ar' ? 'en' : 'ar';
    $targetLanguageLabel = $current === 'ar' ? 'English' : 'العربية';
    $switchUrl = alternate_url($targetLocale);
    $customNavPages = \App\Models\Page::published()->inNav()->ordered()->get()->filter(fn($p) => !$p->isSystemPage());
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
                    {{ __('frontend.about') }}
                </a>

                {{-- 3. الأقمشة والمنتجات --}}
                <a href="{{ route('frontend.products.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.products.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.products') }}
                </a>

                {{-- 4. التصنيفات --}}
                <a href="{{ route('frontend.categories.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.categories.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.categories') }}
                </a>

                {{-- 5. المجموعات --}}
                <a href="{{ route('frontend.collections.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.collections.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.collections') }}
                </a>

                {{-- 6. معرض الصور --}}
                <a href="{{ route('frontend.gallery.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.gallery.*') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.gallery') }}
                </a>

                {{-- 7. اتصل بنا --}}
                <a href="{{ route('frontend.contact') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.contact') ? 'text-[#A85F3D] bg-[#F5EEE4] font-bold' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#F5EEE4]/60' }}">
                    {{ __('frontend.contact') }}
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
            {{ __('frontend.about') }}
        </a>

        {{-- 3. الأقمشة والمنتجات --}}
        <a href="{{ route('frontend.products.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.products.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.products') }}
        </a>

        {{-- 4. التصنيفات --}}
        <a href="{{ route('frontend.categories.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.categories.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.categories') }}
        </a>

        {{-- 5. المجموعات --}}
        <a href="{{ route('frontend.collections.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.collections.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.collections') }}
        </a>

        {{-- 6. معرض الصور --}}
        <a href="{{ route('frontend.gallery.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.gallery.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.gallery') }}
        </a>

        {{-- 7. اتصل بنا --}}
        <a href="{{ route('frontend.contact') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.contact') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.contact') }}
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
