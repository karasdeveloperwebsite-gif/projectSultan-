@props(['product', 'index' => 0])

@php
    $locale = current_locale();
    $isLead = $index === 0;
    $images = $product->media ? $product->media->pluck('url')->filter()->values()->all() : [];
    if (empty($images) && $product->image_url) {
        $images = [$product->image_url];
    }
    $whatsAppUrl = $product->whatsAppUrl($locale) ?? whatsapp_url();
    $detailUrl = route('frontend.products.show', ['locale' => $locale, 'slug' => localized_slug($product)]);
    $currency = $locale === 'ar' ? 'ر.س' : 'SAR';
@endphp

<article data-motion="stagger-item"
         x-data="{ index: 0, images: {{ Js::from($images) }}, next() { this.index = (this.index + 1) % this.images.length }, previous() { this.index = (this.index - 1 + this.images.length) % this.images.length } }"
         class="group relative flex h-full flex-col overflow-hidden rounded-[1.35rem] border border-[#E2D5C4] bg-white shadow-[0_8px_24px_-18px_rgba(59,48,41,.45)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_22px_44px_-28px_rgba(59,48,41,.55)] {{ $isLead ? 'xl:col-span-2 xl:flex-row xl:min-h-[420px]' : '' }}">
    <div class="relative isolate aspect-[4/5] overflow-hidden bg-[#E7DED1] {{ $isLead ? 'xl:aspect-auto xl:min-h-[420px] xl:w-1/2 xl:shrink-0' : '' }}">
        <template x-if="images.length">
            <template x-for="(image, imageIndex) in images" :key="imageIndex">
                <img :src="image" :alt="@js($product->name) + ' ' + (imageIndex + 1)" loading="lazy"
                     x-show="index === imageIndex"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-fabric.webp') }}'"
                     class="absolute inset-0 h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.035]">
            </template>
        </template>
        <template x-if="!images.length">
            <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#F5EEE4] to-[#D9C8AE] text-4xl font-bold text-[#A85F3D]/50">س</div>
        </template>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#201A15]/70 via-transparent to-[#201A15]/10"></div>
        <div class="absolute inset-x-4 top-4 flex items-start justify-between gap-2">
            @if($product->is_featured)
                <span class="rounded-full border border-[#E8D4A9]/60 bg-[#242820]/85 px-3 py-1.5 text-[10px] font-bold tracking-wider text-[#F1D9A7]">{{ __('frontend.featured') }}</span>
            @else
                <span></span>
            @endif
            @if($product->category?->name)
                <span class="max-w-[65%] truncate rounded-full bg-[#FAF7F1]/95 px-3 py-1.5 text-[10px] font-semibold text-[#3B3029]">{{ $product->category->name }}</span>
            @endif
        </div>
        <div class="pointer-events-none absolute inset-x-5 bottom-4 flex items-end justify-between text-white/90">
            <span class="font-mono text-[10px] tracking-[0.2em]">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} <span class="text-[#C5A46D]">/ SULTAN ARCHIVE</span></span>
            @if($product->sku)<span class="font-mono text-[10px] tracking-wider">{{ $product->sku }}</span>@endif
        </div>
        <template x-if="images.length > 1">
            <div class="absolute inset-x-3 top-1/2 flex -translate-y-1/2 justify-between opacity-0 transition group-hover:opacity-100 focus-within:opacity-100">
                <button type="button" @click.stop.prevent="previous()" aria-label="{{ $locale === 'ar' ? 'الصورة السابقة' : 'Previous image' }}" class="grid h-10 w-10 place-items-center rounded-full bg-[#FAF7F1]/95 text-[#3B3029] shadow">‹</button>
                <button type="button" @click.stop.prevent="next()" aria-label="{{ $locale === 'ar' ? 'الصورة التالية' : 'Next image' }}" class="grid h-10 w-10 place-items-center rounded-full bg-[#FAF7F1]/95 text-[#3B3029] shadow">›</button>
            </div>
        </template>
    </div>

        <div class="flex min-w-0 flex-1 flex-col p-5 sm:p-6 {{ $isLead ? 'xl:p-8' : '' }}">
        <div>
            <div class="mb-3 flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9A8056]">
                <span class="h-px w-7 bg-[#C5A46D]"></span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
            </div>
            <h3 class="text-lg font-bold leading-snug text-[#30271F] sm:text-xl {{ $isLead ? 'xl:text-2xl' : '' }}">
                <a href="{{ $detailUrl }}" class="after:absolute after:inset-0 focus-visible:rounded-xl">{{ $product->name }}</a>
            </h3>
            @if($product->short_description)
                <p class="mt-2 line-clamp-3 text-xs leading-6 text-[#625349] sm:text-sm">{{ $product->short_description }}</p>
            @endif

            @if($product->category?->name || $product->sku)
                <div class="mt-4 flex min-h-14 items-center gap-3 border-y border-[#E8E0D5] py-2.5">
                    <span aria-hidden="true" class="h-9 w-10 shrink-0 rounded-md border border-[#D8C8B1] bg-[#F5EEE4]" style="background-image: repeating-linear-gradient(0deg, transparent 0 4px, rgba(168,95,61,.22) 4px 5px), repeating-linear-gradient(90deg, transparent 0 5px, rgba(197,164,109,.3) 5px 6px)"></span>
                    <div class="min-w-0 space-y-0.5">
                        @if($product->category?->name)
                            <div class="truncate text-xs font-semibold text-[#3B3029]">{{ $product->category->name }}</div>
                        @endif
                        @if($product->sku)
                            <div class="font-mono text-[10px] tracking-wide text-[#76685B]" dir="ltr">{{ __('frontend.sku') }} · {{ $product->sku }}</div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-auto pt-4">
            @if($product->hasValidPrice())
                <div class="mb-4 flex items-end justify-between gap-3">
                    <span class="text-[11px] text-[#76685B]">{{ __('frontend.price') }}</span>
                    <span class="font-semibold tabular-nums text-[#8C4F34]">{{ number_format($product->price, 2) }} <small class="text-xs text-[#625349]">{{ $currency }}</small></span>
                </div>
            @endif
            @if($whatsAppUrl)
                <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener noreferrer"
                   class="relative z-10 flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#242820] px-4 text-sm font-semibold text-[#FAF7F1] transition hover:bg-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">
                    <svg class="h-4 w-4 fill-[#8FD4A4]" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771z"/></svg>
                    {{ $locale === 'ar' ? 'استفسر عبر واتساب' : 'Inquire on WhatsApp' }}
                </a>
            @endif
        </div>
    </div>
</article>
