@props([
    'product',
    'showCategory' => true,
    'showSku' => true,
    'showWhatsApp' => true,
])

@php
    $currency = current_locale() === 'ar' ? 'ر.س' : 'SAR';
    $imageUrl = $product->image_url;
    $waUrl = $product->whatsAppUrl(current_locale()) ?? whatsapp_url();
    $categoryName = $product->category?->name;
    $detailUrl = route('frontend.products.show', ['locale' => current_locale(), 'slug' => localized_slug($product)]);
@endphp

<article class="group bg-white rounded-2xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-md transition-all duration-300 flex flex-col h-full hover:border-[#A85F3D]/50">
    {{-- Fabric Image Container --}}
    <div class="relative aspect-[4/5] bg-[#F5EEE4] overflow-hidden">
        <a href="{{ $detailUrl }}" class="block w-full h-full focus:outline-none">
            @if(!empty($imageUrl))
                <img src="{{ $imageUrl }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC]/50 p-4 text-center">
                    <span class="w-12 h-12 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-lg mb-2">
                        س
                    </span>
                    <span class="text-xs text-[#3B3029]/60 font-medium">{{ __('frontend.luxury_textile') }}</span>
                </div>
            @endif
        </a>

        {{-- Top Badges --}}
        <div class="absolute top-3 start-3 end-3 flex items-center justify-between pointer-events-none">
            @if($product->is_featured)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#A85F3D] text-white shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    <span>{{ __('frontend.featured') }}</span>
                </span>
            @else
                <span></span>
            @endif

            @if($showCategory && $categoryName)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/90 backdrop-blur-xs text-[#3B3029] border border-[#E9DDCC] shadow-2xs">
                    {{ $categoryName }}
                </span>
            @endif
        </div>

        {{-- Quick WhatsApp Consultation Overlay Trigger --}}
        @if($showWhatsApp && $waUrl)
            <div class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-auto">
                <a href="{{ $waUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                    <span>{{ __('frontend.inquire_on_whatsapp') }}</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Fabric Details --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
        <div>
            @if($showSku && $product->sku)
                <span class="text-[11px] font-mono text-[#3B3029]/60 tracking-wider uppercase block mb-1">
                    {{ __('frontend.sku') }}: {{ $product->sku }}
                </span>
            @endif

            <h3 class="text-sm sm:text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition line-clamp-2 leading-snug">
                <a href="{{ $detailUrl }}" class="hover:underline focus:outline-none focus:text-[#A85F3D]">
                    {{ $product->name }}
                </a>
            </h3>

            @if($product->short_description)
                <p class="text-xs text-[#3B3029]/70 line-clamp-2 mt-1 leading-relaxed">
                    {{ $product->short_description }}
                </p>
            @endif
        </div>

        {{-- Price & Direct Inquire Action --}}
        <div class="pt-3 border-t border-[#E9DDCC]/70 flex items-center justify-between gap-2">
            <div>
                <span class="text-[10px] text-[#3B3029]/60 block leading-none mb-0.5">
                    {{ __('frontend.price') }}
                </span>
                <div class="text-base sm:text-lg font-black text-[#A85F3D] leading-none">
                    {{ number_format($product->price, 2) }}
                    <span class="text-xs font-bold text-[#3B3029]/75">{{ $currency }}</span>
                </div>
            </div>

            @if($showWhatsApp && $waUrl)
                <a href="{{ $waUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="sm:hidden p-2 rounded-xl bg-[#25D366] text-white"
                   title="{{ __('frontend.inquire_on_whatsapp') }}">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</article>
