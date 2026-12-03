@props([
    'product',
    'showCategory' => true,
    'showSku' => true,
    'showWhatsApp' => true,
    'aspect' => 'aspect-[4/5]',
])

@php
    $currency = current_locale() === 'ar' ? 'ر.س' : 'SAR';
    
    // Collect all media images for interactive carousel
    $images = $product->media ? $product->media->pluck('url')->filter()->values()->all() : [];
    if (empty($images) && !empty($product->image_url)) {
        $images = [$product->image_url];
    }
    
    $waUrl = $product->whatsAppUrl(current_locale()) ?? whatsapp_url();
    $categoryName = $product->category?->name;
    $detailUrl = route('frontend.products.show', ['locale' => current_locale(), 'slug' => localized_slug($product)]);
@endphp

<article x-data="{
        currentIndex: 0,
        images: {{ Js::from($images) }},
        touchStartX: 0,
        touchEndX: 0,
        next() {
            if (this.images.length > 1) {
                this.currentIndex = (this.currentIndex + 1) % this.images.length;
            }
        },
        prev() {
            if (this.images.length > 1) {
                this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            }
        },
        setIndex(i) {
            this.currentIndex = i;
        },
        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            if (this.touchStartX - this.touchEndX > 40) {
                this.next();
            } else if (this.touchEndX - this.touchStartX > 40) {
                this.prev();
            }
        }
    }"
    @touchstart.passive="handleTouchStart($event)"
    @touchend.passive="handleTouchEnd($event)"
    class="group bg-white rounded-2xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-xl transition-all duration-500 flex flex-col h-full hover:border-[#C5A46D] hover:-translate-y-1.5 relative">

    {{-- Fabric Image Container & Interactive Carousel --}}
    <div class="relative {{ $aspect }} bg-[#F5EEE4] overflow-hidden select-none">
        <a href="{{ $detailUrl }}" class="block w-full h-full focus:outline-none relative">
            <template x-if="images.length > 0">
                <div class="w-full h-full relative">
                    <template x-for="(img, idx) in images" :key="idx">
                        <img :src="img"
                             :alt="'{{ addslashes($product->name) }} - ' + (idx + 1)"
                             loading="lazy"
                             x-show="currentIndex === idx"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                    </template>
                </div>
            </template>

            <template x-if="images.length === 0">
                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC]/50 p-4 text-center">
                    <span class="w-12 h-12 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-lg mb-2 shadow-2xs">
                        س
                    </span>
                    <span class="text-xs text-[#3B3029]/60 font-medium">{{ __('frontend.luxury_textile') }}</span>
                </div>
            </template>
        </a>

        {{-- Top Badges --}}
        <div class="absolute top-3.5 start-3.5 end-3.5 flex items-center justify-between pointer-events-none gap-2 z-10">
            @if($product->is_featured)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#C5A46D] text-[#242820] shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#242820] animate-pulse"></span>
                    <span>{{ __('frontend.featured') }}</span>
                </span>
            @else
                <span></span>
            @endif

            @if($showCategory && $categoryName)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF7F1]/95 backdrop-blur-xs text-[#3B3029] border border-[#E9DDCC] shadow-2xs">
                    {{ $categoryName }}
                </span>
            @endif
        </div>

        {{-- Carousel Arrows (Shown only if product has multiple images) --}}
        <template x-if="images.length > 1">
            <div class="absolute inset-y-0 inset-x-2 flex items-center justify-between pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                <button type="button"
                        @click.stop.prevent="prev()"
                        title="الصورة السابقة"
                        class="pointer-events-auto w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#3B3029] shadow-md flex items-center justify-center transition-all transform hover:scale-110">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button type="button"
                        @click.stop.prevent="next()"
                        title="الصورة التالية"
                        class="pointer-events-auto w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#3B3029] shadow-md flex items-center justify-center transition-all transform hover:scale-110">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </template>

        {{-- Multiple Images Dots Indicator (Shown only if images > 1) --}}
        <template x-if="images.length > 1">
            <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-20 pointer-events-none">
                <div class="px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-sm flex items-center gap-1.5 pointer-events-auto">
                    <template x-for="(img, idx) in images" :key="idx">
                        <button type="button"
                                @click.stop.prevent="setIndex(idx)"
                                :class="currentIndex === idx ? 'w-4 bg-[#C5A46D]' : 'w-1.5 bg-white/60 hover:bg-white'"
                                class="h-1.5 rounded-full transition-all duration-300"></button>
                    </template>
                </div>
            </div>
        </template>
    </div>

    {{-- Fabric Details --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3.5">
        <div>
            @if($showSku && $product->sku)
                <div class="flex items-center justify-between text-[11px] font-mono text-[#3B3029]/60 tracking-wider uppercase mb-1">
                    <span>{{ __('frontend.sku') }}: {{ $product->sku }}</span>
                    @if($product->weight_gsm)
                        <span class="text-[10px] text-[#7C8A72] font-sans font-bold">{{ $product->weight_gsm }} GSM</span>
                    @endif
                </div>
            @endif

            <h3 class="text-sm sm:text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition line-clamp-2 leading-snug">
                <a href="{{ $detailUrl }}" class="focus:outline-none focus:text-[#A85F3D]">
                    {{ $product->name }}
                </a>
            </h3>

            @if($product->short_description)
                <p class="text-xs text-[#3B3029]/70 line-clamp-2 mt-1.5 leading-relaxed">
                    {{ $product->short_description }}
                </p>
            @endif
        </div>

        {{-- Price & Direct Inquire Action --}}
        <div class="pt-3 border-t border-[#E9DDCC]/80 space-y-3">
            @if($product->hasValidPrice())
                <div class="flex items-baseline justify-between">
                    <span class="text-[11px] text-[#3B3029]/60 font-medium">
                        {{ __('frontend.price') }}
                    </span>
                    <div class="text-base sm:text-lg font-black text-[#A85F3D] leading-none">
                        {{ number_format($product->price, 2) }}
                        <span class="text-xs font-bold text-[#3B3029]/75">{{ $currency }}</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-2">
                <a href="{{ $detailUrl }}"
                   class="py-2.5 px-3 text-xs font-bold rounded-xl border border-[#E9DDCC] text-[#3B3029] hover:bg-[#F5EEE4] hover:text-[#A85F3D] hover:border-[#A85F3D] transition text-center flex items-center justify-center">
                    {{ __('frontend.fabric_details') }}
                </a>

                @if($showWhatsApp && $waUrl)
                    <a href="{{ $waUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs font-bold flex items-center justify-center gap-1.5 shadow-xs hover:shadow-md transition">
                        <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                        </svg>
                        <span>واتساب</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
