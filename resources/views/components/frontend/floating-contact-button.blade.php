@php
    $whatsAppUrl = whatsapp_url();
    $contactPhone = \App\Models\Setting::get('contact_phone');
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

<div x-data="{ open: false }"
     class="fixed bottom-6 right-6 z-50 select-none"
     dir="{{ current_direction() }}">

    {{-- Interactive Popup Menu Sheet (Opens above button) --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         @click.away="open = false"
         class="absolute bottom-18 right-0 w-76 sm:w-84 bg-[#FAF7F1] rounded-3xl border border-[#E9DDCC] shadow-2xl overflow-hidden p-4 space-y-3">

        {{-- Header of Popup --}}
        <div class="flex items-center justify-between pb-3 border-b border-[#E9DDCC]/70 px-1">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#A85F3D] text-white flex items-center justify-center font-bold text-xs shadow-2xs">
                    س
                </span>
                <div class="leading-tight text-start">
                    <h4 class="text-xs font-black text-[#3B3029]">{{ $siteName }}</h4>
                    <p class="text-[10px] text-[#A85F3D] font-bold">{{ current_locale() === 'ar' ? 'خدمة العملاء والاستشارات' : 'Customer Care & Consultation' }}</p>
                </div>
            </div>

            <button type="button"
                    @click="open = false"
                    class="p-1 rounded-full text-[#3B3029]/60 hover:text-[#3B3029] hover:bg-[#E9DDCC]/50 transition"
                    aria-label="{{ __('frontend.close') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Contact Options List --}}
        <div class="space-y-2">
            {{-- 1. WhatsApp Action --}}
            @if($whatsAppUrl)
                <a href="{{ $whatsAppUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   @click="open = false"
                   class="group flex items-center gap-3 p-3 rounded-2xl bg-white border border-[#E9DDCC] hover:border-[#25D366] hover:bg-[#F5EEE4]/60 transition shadow-2xs">
                    <div class="w-10 h-10 rounded-xl bg-[#25D366]/15 group-hover:bg-[#25D366] text-[#25D366] group-hover:text-white flex items-center justify-center transition shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                        </svg>
                    </div>
                    <div class="flex-1 text-start">
                        <span class="text-xs font-bold text-[#3B3029] group-hover:text-[#25D366] transition block">
                            {{ current_locale() === 'ar' ? 'محادثة فورية عبر واتساب' : 'Chat on WhatsApp' }}
                        </span>
                        <span class="text-[11px] text-[#3B3029]/60 block leading-tight">
                            {{ current_locale() === 'ar' ? 'رد سريع وتحديد أمتار وتفصيل' : 'Instant meterage & fabric consultation' }}
                        </span>
                    </div>
                    <span class="text-xs text-[#25D366] rtl:rotate-180">&rarr;</span>
                </a>
            @endif

            {{-- 2. Direct Phone Call --}}
            @if($contactPhone)
                <a href="tel:{{ $contactPhone }}"
                   @click="open = false"
                   class="group flex items-center gap-3 p-3 rounded-2xl bg-white border border-[#E9DDCC] hover:border-[#A85F3D] hover:bg-[#F5EEE4]/60 transition shadow-2xs">
                    <div class="w-10 h-10 rounded-xl bg-[#A85F3D]/10 group-hover:bg-[#A85F3D] text-[#A85F3D] group-hover:text-white flex items-center justify-center transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div class="flex-1 text-start">
                        <span class="text-xs font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition block">
                            {{ current_locale() === 'ar' ? 'اتصال هاتفي مباشر' : 'Call Us Directly' }}
                        </span>
                        <span class="text-[11px] font-mono text-[#3B3029]/60 block leading-tight" dir="ltr">
                            {{ $contactPhone }}
                        </span>
                    </div>
                    <span class="text-xs text-[#A85F3D] rtl:rotate-180">&rarr;</span>
                </a>
            @endif

            {{-- 3. Contact Us Page Link --}}
            <a href="{{ route('frontend.contact') }}"
               @click="open = false"
               class="group flex items-center gap-3 p-3 rounded-2xl bg-white border border-[#E9DDCC] hover:border-[#7C8A72] hover:bg-[#F5EEE4]/60 transition shadow-2xs">
                <div class="w-10 h-10 rounded-xl bg-[#7C8A72]/15 group-hover:bg-[#7C8A72] text-[#7C8A72] group-hover:text-white flex items-center justify-center transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex-1 text-start">
                    <span class="text-xs font-bold text-[#3B3029] group-hover:text-[#7C8A72] transition block">
                        {{ __('frontend.contact') }}
                    </span>
                    <span class="text-[11px] text-[#3B3029]/60 block leading-tight">
                        {{ current_locale() === 'ar' ? 'العنوان وساعات العمل ونموذج الرسائل' : 'Location, showroom hours & inquiry form' }}
                    </span>
                </div>
                <span class="text-xs text-[#7C8A72] rtl:rotate-180">&rarr;</span>
            </a>
        </div>
    </div>

    {{-- Main Circular Floating Button --}}
    <button @click="open = !open"
            type="button"
            class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#A85F3D] hover:bg-[#935133] text-white flex items-center justify-center shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 active:scale-95 focus:outline-none focus:ring-4 focus:ring-[#A85F3D]/30"
            :aria-expanded="open ? 'true' : 'false'"
            aria-label="{{ current_locale() === 'ar' ? 'زر التواصل السريع' : 'Quick Contact Button' }}">

        {{-- Ambient Soft Pulse Ring --}}
        <span class="absolute -inset-1 rounded-full bg-[#A85F3D]/25 animate-ping opacity-60 pointer-events-none"></span>

        {{-- Icon Toggle: Chat Icon when closed, Close Icon when open --}}
        <div class="relative z-10 transition-transform duration-300" :class="open ? 'rotate-90' : 'rotate-0'">
            <svg x-show="!open" class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <svg x-show="open" x-cloak class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        {{-- Online Status Indicator Dot --}}
        <span class="absolute top-1 end-1 w-3.5 h-3.5 rounded-full bg-[#25D366] border-2 border-white shadow-2xs"></span>
    </button>
</div>
