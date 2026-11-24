@php
    $current = current_locale();
    $targetLocale = $current === 'ar' ? 'en' : 'ar';
    $targetLanguageLabel = $current === 'ar' ? 'English' : 'العربية';
    $switchUrl = alternate_url($targetLocale);
    $contactPhone = \App\Models\Setting::get('contact_phone');
    $whatsAppUrl = whatsapp_url();
@endphp

<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 bg-[#FAF7F1]/95 backdrop-blur-md border-b border-[#E9DDCC]/70 transition-all">
    {{-- Top Utility Bar --}}
    <div class="bg-[#3B3029] text-[#FAF7F1] text-xs py-2 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-xs text-[#E9DDCC]">
                    <svg class="w-3.5 h-3.5 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    {{ __('frontend.phone_inquiries') }}
                </span>
                @if($contactPhone)
                    <a href="tel:{{ $contactPhone }}" dir="ltr" class="font-medium hover:text-[#A85F3D] transition">
                        {{ $contactPhone }}
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-3">
                {{-- Language Switcher Quick Link in Topbar --}}
                <a href="{{ $switchUrl }}"
                   class="inline-flex items-center gap-1.5 text-[#E9DDCC] hover:text-white transition font-medium text-xs">
                    <svg class="w-3.5 h-3.5 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                    <span>{{ $targetLanguageLabel }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Brand Logo --}}
            <a href="{{ route('frontend.home') }}" class="flex items-center shrink-0 focus:outline-none focus:ring-2 focus:ring-[#A85F3D] rounded-lg">
                <x-brand-logo maxHeight="44px" maxWidth="200px" />
            </a>

            {{-- Desktop Navigation Links --}}
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('frontend.home') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.home') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.home') }}
                </a>

                <a href="{{ route('frontend.products.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.products.*') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.products') }}
                </a>

                <a href="{{ route('frontend.categories.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.categories.*') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.categories') }}
                </a>

                <a href="{{ route('frontend.collections.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.collections.*') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.collections') }}
                </a>

                <a href="{{ route('frontend.gallery.index') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.gallery.*') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.gallery') }}
                </a>

                <a href="{{ route('frontend.about') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.about') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.about') }}
                </a>

                <a href="{{ route('frontend.contact') }}"
                   class="px-3.5 py-2 text-sm font-semibold rounded-lg transition {{ request()->routeIs('frontend.contact') ? 'text-[#A85F3D] bg-[#F5EEE4]' : 'text-[#3B3029] hover:text-[#A85F3D] hover:bg-[#FAF7F1]' }}">
                    {{ __('frontend.contact') }}
                </a>
            </nav>

            {{-- Right Actions (Desktop) --}}
            <div class="hidden md:flex items-center gap-3">
                {{-- Language Switcher Pill --}}
                <a href="{{ $switchUrl }}"
                   class="px-3 py-1.5 text-xs font-bold rounded-full border border-[#E9DDCC] bg-white text-[#3B3029] hover:bg-[#F5EEE4] hover:border-[#A85F3D] hover:text-[#A85F3D] shadow-2xs transition inline-flex items-center gap-1.5"
                   title="{{ __('frontend.switch_language') }}">
                    <svg class="w-3.5 h-3.5 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                    <span>{{ $targetLanguageLabel }}</span>
                </a>

                {{-- WhatsApp Direct Chat Button --}}
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] rounded-full shadow-xs hover:shadow-sm transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                        </svg>
                        <span>{{ __('frontend.whatsapp_chat') }}</span>
                    </a>
                @endif
            </div>

            {{-- Mobile Hamburger Button --}}
            <div class="flex items-center gap-2 md:hidden">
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

    {{-- Mobile Navigation Dropdown --}}
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="mobileMenuOpen = false"
         class="md:hidden border-t border-[#E9DDCC] bg-[#FAF7F1] px-4 pt-3 pb-6 space-y-2 shadow-lg">
        <a href="{{ route('frontend.home') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.home') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.home') }}
        </a>

        <a href="{{ route('frontend.products.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.products.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.products') }}
        </a>

        <a href="{{ route('frontend.categories.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.categories.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.categories') }}
        </a>

        <a href="{{ route('frontend.collections.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.collections.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.collections') }}
        </a>

        <a href="{{ route('frontend.gallery.index') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.gallery.*') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.gallery') }}
        </a>

        <a href="{{ route('frontend.about') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.about') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.about') }}
        </a>

        <a href="{{ route('frontend.contact') }}"
           class="block px-3.5 py-2.5 rounded-xl font-bold text-sm transition {{ request()->routeIs('frontend.contact') ? 'bg-[#F5EEE4] text-[#A85F3D]' : 'text-[#3B3029] hover:bg-[#F5EEE4]' }}">
            {{ __('frontend.contact') }}
        </a>

        @if($whatsAppUrl)
            <div class="pt-3 border-t border-[#E9DDCC]">
                <a href="{{ $whatsAppUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full py-2.5 text-sm font-bold text-white bg-[#25D366] rounded-xl shadow-xs">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                    <span>{{ __('frontend.whatsapp_chat') }}</span>
                </a>
            </div>
        @endif
    </div>
</header>
