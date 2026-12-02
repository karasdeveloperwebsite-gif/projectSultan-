<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.contact') }}
    </x-slot:title>

    {{-- Dynamic Page Sliders --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_CONTACT" variant="page" />

    {{-- Contact Header --}}
    <section class="py-12 sm:py-16 bg-gradient-to-b from-[#F5EEE4] to-[#FAF7F1] border-b border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <nav class="flex items-center justify-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <span class="text-[#A85F3D] font-bold">{{ __('frontend.contact') }}</span>
            </nav>

            <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] mb-2 block">
                {{ __('frontend.contact_info') }}
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-4">
                {{ __('frontend.contact_us_title') }}
            </h1>
            <p class="text-sm sm:text-base text-[#3B3029]/75 max-w-2xl mx-auto leading-relaxed">
                {{ __('frontend.contact_us_subtitle') }}
            </p>
        </div>
    </section>

    {{-- Main Contact Section --}}
    <section class="py-12 sm:py-20 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                {{-- Left: Showroom Information & Direct WhatsApp --}}
                <div class="lg:col-span-5 space-y-6">
                    {{-- Direct WhatsApp VIP Card --}}
                    <div class="bg-gradient-to-br from-[#25D366]/10 via-[#FAF7F1] to-[#F5EEE4] rounded-3xl border-2 border-[#25D366]/40 p-6 sm:p-8 shadow-xs space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#25D366] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-[#3B3029]">
                                {{ __('frontend.contact_direct_whatsapp') }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#3B3029]/75 mt-1 leading-relaxed">
                                {{ __('frontend.contact_direct_whatsapp_desc') }}
                            </p>
                        </div>
                        <div class="pt-2">
                            <a href="{{ whatsapp_url() }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] transition shadow-xs w-full justify-center">
                                <span>{{ __('frontend.start_whatsapp_consult') }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- Store Location & Working Hours Cards --}}
                    <div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-xs space-y-6">
                        {{-- Address --}}
                        @php
                            $address = current_locale() === 'ar' ? setting('store_address_ar', setting('store_address')) : setting('store_address_en', setting('store_address'));
                            $phone = setting('contact_phone');
                            $email = setting('contact_email');
                        @endphp
                        @if($address)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B3029]/60">{{ __('frontend.store_location') }}</h4>
                                    <p class="text-sm font-semibold text-[#3B3029] mt-0.5">{{ $address }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Working Hours --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#F5EEE4] text-[#A85F3D] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B3029]/60">{{ __('frontend.store_working_hours') }}</h4>
                                <p class="text-xs sm:text-sm font-medium text-[#3B3029] mt-0.5">{{ __('frontend.working_hours_details') }}</p>
                            </div>
                        </div>

                        {{-- Phone & Email --}}
                        @if($phone || $email)
                            <div class="pt-4 border-t border-[#E9DDCC]/70 space-y-3">
                                @if($phone)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <a href="tel:{{ $phone }}" class="text-xs sm:text-sm font-semibold text-[#3B3029] hover:text-[#A85F3D] transition dir-ltr inline-block">
                                            {{ $phone }}
                                        </a>
                                    </div>
                                @endif

                                @if($email)
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <a href="mailto:{{ $email }}" class="text-xs sm:text-sm font-semibold text-[#3B3029] hover:text-[#A85F3D] transition">
                                            {{ $email }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right: Livewire Contact Inquiry Form --}}
                <div class="lg:col-span-7">
                    <livewire:frontend.contact-form />
                </div>
            </div>
        </div>
    </section>
</x-frontend-layout>
