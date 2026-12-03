<x-frontend-layout>
    <x-slot:title>
        {{ $product->name }} — {{ $product->category?->name ?? __('frontend.luxury_textile') }}
    </x-slot:title>

    @php
        $currency = current_locale() === 'ar' ? 'ر.س' : 'SAR';
        $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
        $contactPhone = \App\Models\Setting::get('contact_phone');
        $waUrl = $product->whatsAppUrl(current_locale()) ?? whatsapp_url();
        $mediaItems = $product->media;
        $primaryImageUrl = $product->image_url;
    @endphp

    <div class="py-8 sm:py-12 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Breadcrumb Navigation --}}
            <nav class="flex items-center flex-wrap gap-2 text-xs text-[#3B3029]/60">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <a href="{{ route('frontend.products.index') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.products') }}</a>
                @if($product->category)
                    <span>/</span>
                    <a href="{{ route('frontend.products.index', ['category' => $product->category->id]) }}" class="hover:text-[#A85F3D] transition">
                        {{ $product->category->name }}
                    </a>
                @endif
                <span>/</span>
                <span class="text-[#A85F3D] font-bold line-clamp-1">{{ $product->name }}</span>
            </nav>

            {{-- Main Product Showcase Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start"
                 x-data="{
                     activeImage: '{{ $primaryImageUrl }}',
                     lightboxOpen: false
                 }">

                {{-- Left: Interactive Media Gallery (7 Cols) --}}
                <div class="lg:col-span-7 space-y-4">
                    {{-- Main Visual Display Container --}}
                    <div class="relative aspect-[4/5] rounded-3xl overflow-hidden bg-[#F5EEE4] border border-[#E9DDCC] shadow-xs group">
                        <img :src="activeImage"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover transition-all duration-300">

                        {{-- Badges --}}
                        <div class="absolute top-4 start-4 end-4 flex items-center justify-between pointer-events-none">
                            @if($product->is_featured)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#A85F3D] text-white shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <span>{{ __('frontend.featured') }}</span>
                                </span>
                            @else
                                <span></span>
                            @endif

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#7C8A72] border border-[#E9DDCC] shadow-xs">
                                <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                                <span>{{ __('frontend.in_stock_badge') }}</span>
                            </span>
                        </div>

                        {{-- Zoom Lightbox Trigger Button --}}
                        <button type="button"
                                @click="lightboxOpen = true"
                                class="absolute bottom-4 end-4 p-3 rounded-2xl bg-white/90 hover:bg-white text-[#3B3029] shadow-md transition transform hover:scale-105"
                                title="{{ __('frontend.click_to_zoom') }}">
                            <svg class="w-5 h-5 text-[#3B3029]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Multi-Image Thumbnails Strip --}}
                    @if($mediaItems->count() > 1)
                        <div class="flex items-center gap-3 overflow-x-auto pb-2 custom-scrollbar">
                            @foreach($mediaItems as $media)
                                <button type="button"
                                        @click="activeImage = '{{ $media->url }}'"
                                        :class="activeImage === '{{ $media->url }}' ? 'border-[#A85F3D] ring-2 ring-[#A85F3D]/20' : 'border-[#E9DDCC] hover:border-[#A85F3D]/50'"
                                        class="w-20 h-20 rounded-2xl overflow-hidden border-2 bg-[#F5EEE4] shrink-0 transition-all duration-200">
                                    <img src="{{ $media->url }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    {{-- Lightbox Fullscreen Modal --}}
                    <div x-show="lightboxOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @keydown.escape.window="lightboxOpen = false"
                         class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4">
                        <button type="button"
                                @click="lightboxOpen = false"
                                class="absolute top-6 end-6 text-white hover:text-[#A85F3D] p-2 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <div class="max-w-4xl max-h-[90vh] overflow-hidden rounded-2xl">
                            <img :src="activeImage"
                                 alt="{{ $product->name }}"
                                 class="max-w-full max-h-[85vh] object-contain mx-auto">
                        </div>
                    </div>
                </div>

                {{-- Right: Product Details, Pricing & VIP Consultation Card (5 Cols) --}}
                <div class="lg:col-span-5 space-y-6 text-start">
                    {{-- Header Meta --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            @if($product->category)
                                <a href="{{ route('frontend.products.index', ['category' => $product->category->id]) }}"
                                   class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-[#F5EEE4] text-[#A85F3D] border border-[#E9DDCC] hover:bg-[#E9DDCC] transition">
                                    {{ $product->category->name }}
                                </a>
                            @endif

                            @if($product->sku)
                                <span class="text-xs font-mono font-bold text-[#3B3029]/60 uppercase">
                                    {{ __('frontend.sku') }}: {{ $product->sku }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#3B3029] leading-tight">
                            {{ $product->name }}
                        </h1>

                        {{-- Price Block --}}
                        @if($product->hasValidPrice())
                            <div class="pt-2 flex items-baseline gap-2">
                                <div class="text-3xl sm:text-4xl font-black text-[#A85F3D]">
                                    {{ number_format($product->price, 2) }}
                                </div>
                                <span class="text-base font-bold text-[#3B3029]/75">{{ $currency }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Short Description --}}
                    @if($product->short_description)
                        <div class="p-4 rounded-2xl bg-white border border-[#E9DDCC] text-xs sm:text-sm text-[#3B3029]/80 leading-relaxed shadow-2xs">
                            {{ $product->short_description }}
                        </div>
                    @endif

                    {{-- Dedicated WhatsApp Consultation Card --}}
                    <div class="bg-gradient-to-br from-[#25D366]/10 via-[#FAF7F1] to-[#F5EEE4] rounded-3xl border-2 border-[#25D366]/30 p-5 sm:p-6 shadow-xs space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-[#25D366] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-[#3B3029]">
                                    {{ __('frontend.order_consultation') }}
                                </h3>
                                <p class="text-xs text-[#3B3029]/70 mt-0.5 leading-relaxed">
                                    {{ __('frontend.order_consultation_desc') }}
                                </p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2 pt-1">
                            <a href="{{ $waUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full py-3.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                                </svg>
                                <span>{{ __('frontend.inquire_whatsapp_now') }}</span>
                            </a>

                            @if($contactPhone)
                                <a href="tel:{{ $contactPhone }}"
                                   dir="ltr"
                                   class="w-full py-2.5 px-4 rounded-xl bg-white border border-[#E9DDCC] hover:border-[#A85F3D] text-[#3B3029] text-xs font-bold flex items-center justify-center gap-2 shadow-2xs transition">
                                    <svg class="w-4 h-4 text-[#A85F3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>{{ $contactPhone }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Fabric Guarantee Badges --}}
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] flex items-center gap-2.5 shadow-2xs">
                            <span class="text-base text-[#A85F3D]">★</span>
                            <span class="text-xs font-bold text-[#3B3029]">{{ __('frontend.trust_natural_fibers') }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-[#E9DDCC] flex items-center gap-2.5 shadow-2xs">
                            <span class="text-base text-[#7C8A72]">✓</span>
                            <span class="text-xs font-bold text-[#3B3029]">{{ __('frontend.guarantee_title') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Technical Specifications & Full Description Tabs / Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-6">
                {{-- Specifications Table (7 Cols) --}}
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-2xs space-y-6 text-start">
                    <div>
                        <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                            {{ __('frontend.specifications') }}
                        </span>
                        <h2 class="text-xl font-black text-[#3B3029]">
                            {{ __('frontend.specifications') }}
                        </h2>
                        <p class="text-xs text-[#3B3029]/70 mt-1">
                            {{ __('frontend.specifications_desc') }}
                        </p>
                    </div>

                    @if($product->features->isNotEmpty())
                        <div class="divide-y divide-[#E9DDCC]/70 border border-[#E9DDCC] rounded-2xl overflow-hidden text-xs sm:text-sm">
                            @foreach($product->features as $feature)
                                <div class="grid grid-cols-3 p-3.5 bg-[#FAF7F1]/40 odd:bg-white">
                                    <span class="font-bold text-[#3B3029] col-span-1">{{ $feature->key }}</span>
                                    <span class="text-[#3B3029]/80 col-span-2">{{ $feature->value }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-[#FAF7F1] border border-[#E9DDCC] text-xs text-[#3B3029]/70">
                            {{ __('frontend.no_specifications') }}
                        </div>
                    @endif

                    {{-- Fabric Care Guidance --}}
                    <div class="pt-4 border-t border-[#E9DDCC]/70 space-y-3">
                        <h4 class="text-xs font-bold text-[#3B3029] uppercase tracking-wider">
                            {{ __('frontend.fabric_care') }}
                        </h4>
                        <ul class="space-y-2 text-xs text-[#3B3029]/80">
                            <li class="flex items-start gap-2">
                                <span class="text-[#A85F3D] font-bold">•</span>
                                <span>{{ __('frontend.fabric_care_dry_clean') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-[#A85F3D] font-bold">•</span>
                                <span>{{ __('frontend.fabric_care_iron') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-[#A85F3D] font-bold">•</span>
                                <span>{{ __('frontend.fabric_care_storage') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Full Description / Narrative (5 Cols) --}}
                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-8 shadow-2xs space-y-4 text-start">
                    <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1">
                        {{ __('frontend.fabric_details') }}
                    </span>
                    <h2 class="text-xl font-black text-[#3B3029]">
                        {{ $product->name }}
                    </h2>

                    <div class="prose prose-sm text-[#3B3029]/80 leading-relaxed max-w-none">
                        @if($product->description)
                            {!! nl2br(e($product->description)) !!}
                        @else
                            <p>{{ $product->short_description ?: __('frontend.crafted_with_elegance') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Related Fabrics Section --}}
            @if($relatedProducts->isNotEmpty())
                <div class="pt-10 border-t border-[#E9DDCC]/70 space-y-8">
                    <div class="flex items-end justify-between gap-4 text-start">
                        <div>
                            <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1">
                                {{ __('frontend.related_fabrics') }}
                            </span>
                            <h2 class="text-2xl font-black text-[#3B3029]">
                                {{ __('frontend.related_fabrics') }}
                            </h2>
                            <p class="text-xs text-[#3B3029]/70 mt-1">
                                {{ __('frontend.related_fabrics_desc') }}
                            </p>
                        </div>

                        <a href="{{ route('frontend.products.index') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                            <span>{{ __('frontend.view_all_fabrics') }}</span>
                            <span class="rtl:rotate-180">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedProducts as $related)
                            <x-frontend.product-card :product="$related" />
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-frontend-layout>
