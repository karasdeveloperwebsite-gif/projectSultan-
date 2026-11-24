@php
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
    $tagline = \App\Models\Setting::get('site_tagline');
    $description = \App\Models\Setting::get('site_description', __('frontend.brand_description'));
    $phone = \App\Models\Setting::get('contact_phone');
    $email = \App\Models\Setting::get('contact_email');
    $address = \App\Models\Setting::get('contact_address', current_locale() === 'ar' ? 'المملكة العربية السعودية — الرياض' : 'Riyadh, Kingdom of Saudi Arabia');
    $whatsAppUrl = whatsapp_url();

    // Social accounts
    $instagram = \App\Models\Setting::get('social_instagram');
    $twitter = \App\Models\Setting::get('social_twitter');
    $facebook = \App\Models\Setting::get('social_facebook');
    $tiktok = \App\Models\Setting::get('social_tiktok');
    $snapchat = \App\Models\Setting::get('social_snapchat');
@endphp

<footer class="bg-[#3B3029] text-[#FAF7F1] mt-auto border-t border-[#4A3E36]">
    {{-- Main Footer Columns --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            {{-- Column 1: Brand Identity & About --}}
            <div class="space-y-4">
                <a href="{{ route('frontend.home') }}" class="inline-block focus:outline-none">
                    <x-brand-logo maxHeight="44px" maxWidth="200px" :dark="true" />
                </a>

                <p class="text-xs sm:text-sm text-[#E9DDCC] leading-relaxed">
                    {{ $description }}
                </p>

                {{-- Social Icons --}}
                <div class="flex items-center gap-2 pt-2">
                    @if($instagram)
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition" title="Instagram">
                            <span class="sr-only">Instagram</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($twitter)
                        <a href="{{ $twitter }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition" title="X / Twitter">
                            <span class="sr-only">X / Twitter</span>
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                    @if($facebook)
                        <a href="{{ $facebook }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition" title="Facebook">
                            <span class="sr-only">Facebook</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.667 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/></svg>
                        </a>
                    @endif
                    @if($tiktok)
                        <a href="{{ $tiktok }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition" title="TikTok">
                            <span class="sr-only">TikTok</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.27 1.76-.23.99-.04 2.09.6 2.89.65.84 1.67 1.34 2.72 1.34.88-.02 1.73-.39 2.34-1.01.62-.64.95-1.52.96-2.41V.02z"/></svg>
                        </a>
                    @endif
                    @if($snapchat)
                        <a href="{{ $snapchat }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-[#FAF7F1]/10 hover:bg-[#A85F3D] text-[#FAF7F1] flex items-center justify-center transition" title="Snapchat">
                            <span class="sr-only">Snapchat</span>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.001 2c3.083 0 5.483 1.914 5.483 5.372 0 .809-.07 1.745-.333 2.502.825.214 1.76.621 1.83 1.318.067.669-.738 1.092-1.365 1.258.077.584.28 1.157.65 1.58.463.53 1.151.789 1.734 1.045.241.107.505.223.639.462.247.439-.062 1.002-.57 1.32-.782.49-1.758.627-2.73.684-.668.04-1.363.024-1.942.348-.567.316-.928.938-1.581 1.282-.54.285-1.189.375-1.805.375s-1.266-.09-1.806-.375c-.653-.344-1.014-.966-1.581-1.282-.579-.324-1.274-.308-1.942-.348-.972-.057-1.948-.194-2.73-.684-.508-.318-.817-.881-.57-1.32.134-.239.398-.355.639-.462.583-.256 1.271-.515 1.734-1.045.37-.423.573-.996.65-1.58-.627-.166-1.432-.589-1.365-1.258.07-.697 1.005-1.104 1.83-1.318-.263-.757-.333-1.693-.333-2.502C6.518 3.914 8.918 2 12.001 2z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-[#E9DDCC] uppercase tracking-wider">
                    {{ __('frontend.quick_links') }}
                </h4>
                <ul class="space-y-2 text-xs sm:text-sm">
                    <li>
                        <a href="{{ route('frontend.home') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.about') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.gallery.index') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.gallery') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.contact') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.contact') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Fabric Catalog --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-[#E9DDCC] uppercase tracking-wider">
                    {{ __('frontend.explore') }}
                </h4>
                <ul class="space-y-2 text-xs sm:text-sm">
                    <li>
                        <a href="{{ route('frontend.products.index') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.products') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.categories.index') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.categories') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.collections.index') }}" class="text-[#FAF7F1]/80 hover:text-[#A85F3D] transition">
                            {{ __('frontend.collections') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 4: Contact & Inquiries --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-[#E9DDCC] uppercase tracking-wider">
                    {{ __('frontend.contact_info') }}
                </h4>
                <ul class="space-y-2.5 text-xs sm:text-sm text-[#FAF7F1]/80">
                    @if($address)
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-[#A85F3D] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $address }}</span>
                        </li>
                    @endif

                    @if($phone)
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#A85F3D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:{{ $phone }}" dir="ltr" class="hover:text-[#A85F3D] transition">{{ $phone }}</a>
                        </li>
                    @endif

                    @if($email)
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#A85F3D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:{{ $email }}" class="hover:text-[#A85F3D] transition">{{ $email }}</a>
                        </li>
                    @endif
                </ul>

                @if($whatsAppUrl)
                    <div class="pt-2">
                        <a href="{{ $whatsAppUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-3.5 py-1.5 text-xs font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] rounded-full transition">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                            </svg>
                            <span>{{ __('frontend.whatsapp_chat') }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-[#4A3E36] py-5 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#E9DDCC]/70 text-center sm:text-start">
            <p>
                &copy; {{ date('Y') }} <span class="font-bold text-[#FAF7F1]">{{ $siteName }}</span>. {{ __('frontend.all_rights_reserved') }}
            </p>
            <p class="text-[11px] text-[#E9DDCC]/50">
                {{ __('frontend.crafted_with_elegance') }}
            </p>
        </div>
    </div>
</footer>
