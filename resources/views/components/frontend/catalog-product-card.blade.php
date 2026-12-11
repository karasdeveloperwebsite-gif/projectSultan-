@props(['product'])

@php
    $locale = current_locale();
    $currency = $locale === 'ar' ? 'ر.س' : 'SAR';
    $detailUrl = route('frontend.products.show', ['locale' => $locale, 'slug' => localized_slug($product, $locale)]);
    $whatsAppUrl = $product->whatsAppUrl($locale) ?? whatsapp_url($locale);
    $images = $product->media->filter(fn ($media) => $media->is_image)->values();
    $primary = $product->primaryImage;
    if ($primary && $primary->is_image) {
        $images = $images->reject(fn ($media) => $media->id === $primary->id)->prepend($primary)->values();
    }
    $imageUrls = $images->pluck('url')->filter()->values();
    $colors = $product->colors->where('is_active', true);
@endphp

<article data-motion="stagger-item" class="group flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-[#E2D5C4] bg-[#FAF7F1] shadow-[0_3px_10px_rgba(59,48,41,0.07),0_1px_3px_rgba(197,164,109,0.08)] transition duration-300 hover:-translate-y-1 hover:border-[#C5A46D] hover:shadow-[0_16px_36px_rgba(59,48,41,0.15),0_4px_12px_rgba(197,164,109,0.12)] motion-reduce:transform-none motion-reduce:transition-none">
    <div class="relative aspect-[4/5] overflow-hidden bg-[#E9DDCC] shadow-[inset_0_0_0_1px_rgba(250,247,241,0.35)] after:pointer-events-none after:absolute after:inset-2 after:rounded-xl after:border after:border-white/25 after:content-['']" x-data="{index:0, images:{{ Js::from($imageUrls) }}}">
        <a href="{{ $detailUrl }}" aria-label="{{ $product->name }}" class="absolute inset-0 z-0 block focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-[#A85F3D]">
            @if($imageUrls->isNotEmpty())
                @foreach($imageUrls as $index => $imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}{{ $imageUrls->count() > 1 ? ' — ' . ($index + 1) : '' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder-fabric.webp') }}'" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]" x-show="index === {{ $index }}" @if($index > 0) x-cloak @endif>
                @endforeach
            @else
                <img src="{{ asset('images/placeholder-fabric.webp') }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover">
            @endif
        </a>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#1A1410]/40 to-transparent"></div>
        <div class="pointer-events-none absolute inset-x-4 top-4 z-10 flex items-start justify-between gap-2">
            @if($product->is_featured)
                <span class="rounded-full border border-[#C5A46D]/70 bg-[#FAF7F1]/95 px-3 py-1.5 text-[11px] font-semibold text-[#725A2E]">{{ __('frontend.featured') }}</span>
            @elseif($product->created_at?->gte(now()->subDays(30)))
                <span class="rounded-full border border-white/40 bg-[#3B3029]/80 px-3 py-1.5 text-[11px] font-semibold text-white">{{ __('frontend.new_product') }}</span>
            @else
                <span></span>
            @endif
            @if($product->category)
                <a href="{{ route('frontend.categories.show', ['locale' => $locale, 'slug' => localized_slug($product->category, $locale)]) }}" class="pointer-events-auto max-w-[65%] truncate rounded-full bg-[#FAF7F1]/95 px-3 py-1.5 text-[11px] font-semibold text-[#3B3029] shadow-sm">{{ $product->category->name }}</a>
            @endif
        </div>
        @if($imageUrls->count() > 1)
            <div class="absolute inset-x-0 bottom-3 z-20 flex justify-center gap-1.5">
                @foreach($imageUrls as $index => $imageUrl)
                    <button type="button" x-on:click="index={{ $index }}" aria-label="{{ $locale === 'ar' ? 'الصورة ' : 'Image ' }}{{ $index + 1 }}" class="h-2 min-w-2 rounded-full border border-white/80 bg-white/55 transition hover:bg-white focus-visible:outline-2 focus-visible:outline-white" :class="index === {{ $index }} ? 'w-6 bg-[#C5A46D]' : 'w-2'"></button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col border-t border-[#C5A46D]/40 bg-gradient-to-br from-[#FAF7F1] via-[#F5EEE4] to-[#E9DDCC]/55 p-4 sm:p-5">
        @if($product->sku)<p class="font-mono text-[10px] font-medium uppercase tracking-wider text-[#8A7769]">{{ $product->sku }}</p>@endif
        <h2 class="mt-1 text-base font-bold leading-snug text-[#3B3029] transition-colors group-hover:text-[#A85F3D] sm:text-lg">
            <a href="{{ $detailUrl }}" class="rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">{{ $product->name }}</a>
        </h2>
        @if($product->short_description)
            <p class="mt-2 line-clamp-2 text-xs leading-5 text-[#625349] sm:text-sm">{{ $product->short_description }}</p>
        @endif
        @if($colors->isNotEmpty())
            <ul class="mt-3 flex flex-wrap items-center gap-1.5" aria-label="{{ __('frontend.filter_colors') }}">
                @foreach($colors as $color)
                    <li title="{{ $color->name }}" class="h-4 w-4 rounded-full border border-black/15" style="background-color: {{ $color->hex }}" aria-label="{{ $color->name }}"></li>
                @endforeach
            </ul>
        @endif
        <div class="mt-auto border-t border-[#C5A46D]/25 pt-4">
            @if($product->hasValidPrice())
                <p class="mb-3 border-t border-[#E9DDCC] pt-3 text-sm font-bold tabular-nums text-[#3B3029]">{{ number_format($product->price, 2) }} <span class="text-xs font-medium text-[#625349]">{{ $currency }}</span></p>
            @endif
            <div class="grid grid-cols-1 gap-2 {{ $whatsAppUrl ? 'sm:grid-cols-2' : '' }}">
                <a href="{{ $detailUrl }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#A85F3D] px-3 text-xs font-bold text-white transition-colors hover:bg-[#8D4A30] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">{{ __('frontend.view_product_details') }}</a>
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-[#D4C5B3] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029] transition-colors hover:border-[#A85F3D] hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 fill-[#25A35A]" aria-hidden="true"><path d="M12.04 2a9.92 9.92 0 0 0-8.5 15.03L2.2 22l5.1-1.3A10 10 0 1 0 12.04 2Zm0 18.2a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.02.78.8-2.94-.2-.31a8.18 8.18 0 1 1 6.9 3.79Zm4.49-6.13c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.57.12-.17.25-.65.81-.8.98-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.14-.25-.01-.38.11-.5.11-.1.25-.27.37-.41.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.57-1.37-.78-1.88-.2-.49-.41-.42-.57-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05s.88 2.38 1 2.55c.12.16 1.73 2.64 4.19 3.7.58.25 1.03.4 1.38.51.58.18 1.1.16 1.51.1.47-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.11-.23-.17-.48-.29Z"/></svg>
                        {{ __('frontend.inquire_product') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
