@props([
    'product',
    'showCategory' => true,
    'showSku' => true,
    'showWhatsApp' => true,
    'aspect' => 'aspect-[4/5]',
])

@php
    $locale = current_locale();
    $currency = $locale === 'ar' ? 'ر.س' : 'SAR';

    // Collect all media images for interactive carousel
    $images = $product->media ? $product->media->pluck('url')->filter()->values()->all() : [];
    if (empty($images) && !empty($product->image_url)) {
        $images = [$product->image_url];
    }

    $waUrl = $product->whatsAppUrl($locale) ?? whatsapp_url();
    $categoryName = $product->category?->name;
    $detailUrl = route('frontend.products.show', ['locale' => $locale, 'slug' => localized_slug($product)]);
@endphp

<article
    data-motion="stagger-item"
    x-data="{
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
    class="group bg-white rounded-2xl border border-[#E9DDCC] overflow-hidden shadow-xs hover:shadow-xl hover:border-[#C5A46D] transition-all duration-300 flex flex-col h-full hover:-translate-y-1 relative"
>
    {{-- Dominant Fabric Image Frame & Multi-Image Carousel --}}
    <div class="relative {{ $aspect }} bg-[#F5EEE4] overflow-hidden select-none">
        <a href="{{ $detailUrl }}" class="block w-full h-full focus:outline-none relative" aria-label="{{ $product->name }}">
            <template x-if="images.length > 0">
                <div class="w-full h-full relative">
                    <template x-for="(img, idx) in images" :key="idx">
                        <img :src="img"
                             :alt="'{{ addslashes($product->name) }} - ' + (idx + 1)"
                             loading="lazy"
                             x-show="currentIndex === idx"
                             x-transition:enter="transition ease-out duration-250"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                             class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out">
                    </template>
                </div>
            </template>

            <template x-if="images.length === 0">
                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC]/60 p-6 text-center">
                    <span class="w-12 h-12 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-lg mb-2">
                        س
                    </span>
                    <span class="text-xs text-[#625349] font-medium">{{ __('frontend.luxury_textile') }}</span>
                </div>
            </template>
        </a>

        {{-- Subtle Bottom Vignette for Image Depth --}}
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        {{-- Top Badges --}}
        <div class="absolute top-3 start-3 end-3 flex items-center justify-between pointer-events-none gap-2 z-10">
            @if($product->is_featured)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#C5A46D] text-[#242820] shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#242820]"></span>
                    <span>{{ __('frontend.featured') }}</span>
                </span>
            @else
                <span></span>
            @endif

            @if($showCategory && $categoryName)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF7F1]/95 backdrop-blur-xs text-[#3B3029] border border-[#E9DDCC] shadow-xs truncate max-w-[60%]">
                    {{ $categoryName }}
                </span>
            @endif
        </div>

        {{-- Carousel Arrows (Shown on hover when product has multiple images) --}}
        <template x-if="images.length > 1">
            <div class="absolute inset-y-0 inset-x-2 flex items-center justify-between pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-20">
                <button type="button"
                        @click.stop.prevent="prev()"
                        aria-label="{{ $locale === 'ar' ? 'الصورة السابقة' : 'Previous image' }}"
                        class="pointer-events-auto w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#3B3029] shadow-md flex items-center justify-center transition-transform hover:scale-105">
                    <x-ui.icon name="chevron-left" class="w-4 h-4 rtl:rotate-180" />
                </button>

                <button type="button"
                        @click.stop.prevent="next()"
                        aria-label="{{ $locale === 'ar' ? 'الصورة التالية' : 'Next image' }}"
                        class="pointer-events-auto w-9 h-9 rounded-full bg-white/95 hover:bg-white text-[#3B3029] shadow-md flex items-center justify-center transition-transform hover:scale-105">
                    <x-ui.icon name="chevron-right" class="w-4 h-4 rtl:rotate-180" />
                </button>
            </div>
        </template>

        {{-- Multiple Images Dots Indicator --}}
        <template x-if="images.length > 1">
            <div class="absolute bottom-3 inset-x-0 flex items-center justify-center z-20 pointer-events-none">
                <div class="px-2.5 py-1 rounded-full bg-black/45 backdrop-blur-xs flex items-center gap-1.5 pointer-events-auto">
                    <template x-for="(img, idx) in images" :key="idx">
                        <button type="button"
                                @click.stop.prevent="setIndex(idx)"
                                :aria-label="'Image ' + (idx + 1)"
                                :class="currentIndex === idx ? 'w-4 bg-[#C5A46D]' : 'w-1.5 bg-white/65 hover:bg-white'"
                                class="h-1.5 rounded-full transition-all duration-200"></button>
                    </template>
                </div>
            </div>
        </template>
    </div>

    {{-- Fabric Details --}}
    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-4">
        <div class="space-y-1.5">
            @if(($showSku && $product->sku) || $product->weight_gsm)
                <div class="flex items-center justify-between text-[11px] font-medium text-[#625349] tabular-nums">
                    @if($showSku && $product->sku)
                        <span class="font-mono uppercase tracking-wider">{{ __('frontend.sku') }}: {{ $product->sku }}</span>
                    @else
                        <span></span>
                    @endif
                    @if($product->weight_gsm)
                        <span class="px-2 py-0.5 rounded bg-[#EFF3ED] text-[#2E4E2C] font-bold text-[10px]">{{ $product->weight_gsm }} GSM</span>
                    @endif
                </div>
            @endif

            <h3 class="text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition-colors line-clamp-2 leading-snug">
                <a href="{{ $detailUrl }}" class="focus:outline-none focus:text-[#A85F3D]">
                    {{ $product->name }}
                </a>
            </h3>

            @if($product->short_description)
                <p class="text-xs text-[#625349] line-clamp-2 leading-relaxed">
                    {{ $product->short_description }}
                </p>
            @endif
        </div>

        {{-- Valid Price (Hidden completely if missing/zero) & Actions --}}
        <div class="pt-3 border-t border-[#EFE6D9] space-y-3">
            @if($product->hasValidPrice())
                <div class="flex items-baseline justify-between">
                    <span class="text-xs text-[#625349] font-medium">
                        {{ __('frontend.price') }}
                    </span>
                    <div class="text-lg font-black text-[#A85F3D] leading-none tabular-nums">
                        {{ number_format($product->price, 2) }}
                        <span class="text-xs font-bold text-[#3B3029]/80 ms-0.5">{{ $currency }}</span>
                    </div>
                </div>
            @endif

            <div class="grid {{ ($showWhatsApp && $waUrl) ? 'grid-cols-2' : 'grid-cols-1' }} gap-2">
                <a href="{{ $detailUrl }}"
                   class="min-h-[44px] py-2.5 px-3 text-xs font-bold rounded-xl border border-[#E2D5C4] text-[#3B3029] hover:bg-[#F5EEE4] hover:text-[#A85F3D] hover:border-[#A85F3D] transition-colors text-center inline-flex items-center justify-center">
                    {{ __('frontend.fabric_details') }}
                </a>

                @if($showWhatsApp && $waUrl)
                    <a href="{{ $waUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="min-h-[44px] py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shadow-xs hover:shadow-md transition-all">
                        <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                        </svg>
                        <span>{{ $locale === 'ar' ? 'واتساب' : 'WhatsApp' }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
