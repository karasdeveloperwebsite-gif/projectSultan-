<x-frontend-layout>
    <x-slot:title>
        {{ $product->name }} — {{ $product->category?->name ?? __('frontend.luxury_textile') }}
    </x-slot:title>

    @php
        $locale = current_locale();
        $currency = $locale === 'ar' ? 'ر.س' : 'SAR';
        $waUrl = $product->whatsAppUrl($locale);
        $contactPhone = \App\Models\Setting::get('contact_phone');
        $galleryImages = $product->media->filter(fn ($media) => $media->is_image)->values();
        $primaryImage = $product->primaryImage;
        if ($primaryImage?->is_image) {
            $galleryImages = $galleryImages->reject(fn ($media) => $media->id === $primaryImage->id)->prepend($primaryImage)->values();
        }
        $imageUrls = $galleryImages->pluck('url')->values()->all();
        $fallbackImage = asset('images/placeholder-fabric.webp');
        $productColors = $product->colors->where('is_active', true)->sortBy('sort_order')->values();
        $heroFeatures = $product->features->take(2);
        $remainingFeatures = $product->features->skip(2);
        $publishedCollection = $product->collections->firstWhere('status', 'published');
    @endphp

    <div class="bg-[#FAF7F1] pb-16 pt-6 sm:pb-20 sm:pt-8">
        <div class="mx-auto max-w-7xl space-y-12 px-4 sm:px-6 lg:space-y-16 lg:px-8">
            <nav aria-label="{{ __('frontend.breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-xs text-[#625349]">
                <a href="{{ route('frontend.home') }}" class="transition-colors hover:text-[#A85F3D]">{{ __('frontend.home') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('frontend.products.index') }}" class="transition-colors hover:text-[#A85F3D]">{{ __('frontend.products') }}</a>
                @if($product->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('frontend.products.index', ['category' => $product->category->id]) }}" class="transition-colors hover:text-[#A85F3D]">{{ $product->category->name }}</a>
                @endif
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="line-clamp-1 font-semibold text-[#3B3029]">{{ $product->name }}</span>
            </nav>

            <section class="grid items-start gap-8 lg:grid-cols-12 lg:gap-12" aria-labelledby="product-title">
                {{-- Gallery comes first so it sits on the right in RTL and left in LTR. --}}
                <div class="min-w-0 space-y-4 lg:col-span-7" x-data="{ images: {{ Js::from($imageUrls) }}, activeImage: 0, lightboxOpen: false }">
                    <div class="group relative aspect-[4/5] overflow-hidden rounded-[1.5rem] border border-[#E2D5C4] bg-gradient-to-br from-white via-[#F5EEE4] to-[#E9DDCC] shadow-[0_12px_34px_rgba(59,48,41,0.11)] sm:rounded-[2rem]">
                        @forelse($galleryImages as $index => $image)
                            <img
                                src="{{ $image->url }}"
                                alt="{{ $image->alt_text ?: $product->name }}"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                @if($index === 0) fetchpriority="high" @endif
                                onerror="this.onerror=null;this.src='{{ $fallbackImage }}'"
                                x-show="activeImage === {{ $index }}"
                                @if($index > 0) x-cloak @endif
                                x-transition.opacity.duration.300ms
                                class="absolute inset-0 h-full w-full object-contain p-2 sm:p-4"
                            >
                        @empty
                            <img src="{{ $fallbackImage }}" alt="{{ $product->name }}" class="absolute inset-0 h-full w-full object-contain p-8">
                        @endforelse

                        @if($product->is_featured)
                            <span class="absolute start-4 top-4 z-10 rounded-full border border-[#C5A46D]/50 bg-[#FAF7F1]/95 px-3.5 py-2 text-xs font-bold text-[#725A2E] shadow-sm">
                                {{ __('frontend.featured') }}
                            </span>
                        @endif

                        @if($galleryImages->isNotEmpty())
                            <button type="button" @click="lightboxOpen = true" aria-label="{{ __('frontend.open_product_image') }}" class="absolute bottom-4 end-4 z-10 grid h-12 w-12 place-items-center rounded-full border border-white/70 bg-[#FAF7F1]/95 text-[#3B3029] shadow-md transition hover:scale-105 hover:text-[#A85F3D] motion-reduce:transform-none motion-reduce:transition-none">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5M10.8 7.8v6M7.8 10.8h6" stroke-linecap="round"/></svg>
                            </button>
                        @endif
                    </div>

                    @if($galleryImages->count() > 1)
                        <div class="flex gap-3 overflow-x-auto pb-2" aria-label="{{ __('frontend.product_gallery') }}">
                            @foreach($galleryImages as $index => $image)
                                <button
                                    type="button"
                                    wire:key="product-gallery-{{ $image->id }}"
                                    @click="activeImage = {{ $index }}"
                                    :aria-pressed="activeImage === {{ $index }}"
                                    aria-label="{{ __('frontend.product_image_number', ['number' => $index + 1]) }}"
                                    class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border-2 bg-[#F5EEE4] transition sm:h-24 sm:w-24 motion-reduce:transition-none"
                                    :class="activeImage === {{ $index }} ? 'border-[#A85F3D] ring-2 ring-[#C5A46D]/40' : 'border-[#E2D5C4] hover:border-[#C5A46D]'"
                                >
                                    <img src="{{ $image->url }}" alt="{{ $image->alt_text ?: $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImage }}'" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    @if($galleryImages->isNotEmpty())
                        <div x-show="lightboxOpen" x-cloak x-transition.opacity @keydown.escape.window="lightboxOpen = false" @click.self="lightboxOpen = false" role="dialog" aria-modal="true" aria-label="{{ __('frontend.product_gallery') }}" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#211A15]/95 p-4 backdrop-blur-sm">
                            <button type="button" @click="lightboxOpen = false" aria-label="{{ __('frontend.close_product_image') }}" class="absolute end-4 top-4 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:end-8 sm:top-8">
                                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/></svg>
                            </button>
                            <img :src="images[activeImage]" alt="{{ $product->name }}" class="max-h-[88vh] max-w-full object-contain">
                        </div>
                    @endif
                </div>

                <div class="min-w-0 text-start lg:col-span-5 lg:sticky lg:top-28" data-motion="hero-content">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->category)
                            <a href="{{ route('frontend.products.index', ['category' => $product->category->id]) }}" class="rounded-full bg-[#F5EEE4] px-3 py-1.5 text-xs font-bold text-[#8D4A30] transition hover:bg-[#E9DDCC]">{{ $product->category->name }}</a>
                        @endif
                        @if($publishedCollection)
                            <span class="rounded-full border border-[#C5A46D]/45 px-3 py-1.5 text-xs font-semibold text-[#725A2E]">{{ $publishedCollection->name }}</span>
                        @endif
                    </div>

                    @if($product->sku)
                        <p class="mt-5 font-mono text-xs font-semibold uppercase tracking-[0.14em] text-[#8A7769]">{{ __('frontend.sku') }}: {{ $product->sku }}</p>
                    @endif
                    <h1 id="product-title" class="mt-2 text-3xl font-bold leading-tight tracking-tight text-[#3B3029] sm:text-4xl lg:text-[2.65rem]">{{ $product->name }}</h1>

                    @if($product->short_description)
                        <p class="mt-5 max-w-xl text-base leading-8 text-[#625349]">{{ $product->short_description }}</p>
                    @endif

                    @if($product->hasValidPrice())
                        <p class="mt-5 flex items-baseline gap-2 border-b border-[#E2D5C4] pb-5 text-[#3B3029]">
                            <span class="text-2xl font-bold tabular-nums text-[#A85F3D]">{{ number_format($product->price, 2) }}</span>
                            <span class="text-sm font-semibold text-[#625349]">{{ $currency }}</span>
                        </p>
                    @endif

                    @if($heroFeatures->isNotEmpty())
                        <dl class="mt-6 divide-y divide-[#E2D5C4]/80 border-y border-[#E2D5C4]/80">
                            @foreach($heroFeatures as $feature)
                                <div class="grid grid-cols-[minmax(6rem,0.7fr)_minmax(0,1.3fr)] gap-4 py-3.5 text-sm">
                                    <dt class="font-semibold text-[#8A7769]">{{ $feature->key }}</dt>
                                    <dd class="font-semibold text-[#3B3029]">{{ $feature->value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif

                    @if($productColors->isNotEmpty())
                        <div class="mt-6">
                            <h2 class="text-sm font-bold text-[#3B3029]">{{ __('frontend.available_colors') }}</h2>
                            <ul class="mt-3 flex flex-wrap gap-3" aria-label="{{ __('frontend.available_colors') }}">
                                @foreach($productColors as $color)
                                    <li class="flex min-h-11 items-center gap-2 rounded-full border border-[#E2D5C4] bg-white/75 py-1 pe-3 ps-1" title="{{ $color->name }}">
                                        <span class="h-8 w-8 rounded-full border border-black/15 shadow-inner" style="background-color: {{ $color->hex }}" role="img" aria-label="{{ $color->name }}"></span>
                                        <span class="text-xs font-semibold text-[#3B3029]">{{ $color->name }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        @if($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-14 flex-1 items-center justify-center gap-3 rounded-xl bg-[#A85F3D] px-5 text-sm font-bold text-white shadow-[0_8px_20px_rgba(168,95,61,0.2)] transition hover:-translate-y-0.5 hover:bg-[#935133] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D] motion-reduce:transform-none motion-reduce:transition-none">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true"><path d="M12.04 2a9.92 9.92 0 0 0-8.5 15.03L2.2 22l5.1-1.3A10 10 0 1 0 12.04 2Zm0 18.2a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.02.78.8-2.94-.2-.31a8.18 8.18 0 1 1 6.9 3.79Zm4.49-6.13c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.57.12-.17.25-.65.81-.8.98-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.14-.25-.01-.38.11-.5.11-.1.25-.27.37-.41.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.57-1.37-.78-1.88-.2-.49-.41-.42-.57-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05s.88 2.38 1 2.55c.12.16 1.73 2.64 4.19 3.7.58.25 1.03.4 1.38.51.58.18 1.1.16 1.51.1.47-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.11-.23-.17-.48-.29Z"/></svg>
                                {{ __('frontend.inquire_about_product') }}
                            </a>
                        @endif
                        @if($contactPhone)
                            <a href="tel:{{ $contactPhone }}" dir="ltr" class="inline-flex min-h-14 items-center justify-center rounded-xl border border-[#D8C8B5] px-5 text-sm font-semibold text-[#3B3029] transition hover:border-[#A85F3D] hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">{{ $contactPhone }}</a>
                        @endif
                    </div>
                </div>
            </section>

            @if($product->description)
                <section data-motion="reveal" aria-labelledby="product-description-title" class="grid gap-4 border-t border-[#E2D5C4] pt-9 sm:grid-cols-[minmax(12rem,0.65fr)_minmax(0,1.35fr)] sm:gap-10 sm:pt-12">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#A85F3D]">{{ __('frontend.fabric_details') }}</p>
                        <h2 id="product-description-title" class="mt-2 text-2xl font-bold text-[#3B3029]">{{ __('frontend.about_this_product') }}</h2>
                    </div>
                    <div class="max-w-3xl text-base leading-8 text-[#625349]">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </section>
            @endif

            @if($remainingFeatures->isNotEmpty())
                <section data-motion="reveal" aria-labelledby="product-specifications-title" class="border-t border-[#E2D5C4] pt-9 sm:pt-12">
                    <div class="max-w-2xl">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#A85F3D]">{{ __('frontend.specifications') }}</p>
                        <h2 id="product-specifications-title" class="mt-2 text-2xl font-bold text-[#3B3029]">{{ __('frontend.product_highlights') }}</h2>
                    </div>
                    <dl class="mt-6 grid gap-x-12 sm:grid-cols-2">
                        @foreach($remainingFeatures as $feature)
                            <div class="grid grid-cols-[minmax(6rem,0.7fr)_minmax(0,1.3fr)] gap-4 border-b border-[#E2D5C4]/80 py-4 text-sm sm:py-5">
                                <dt class="font-semibold text-[#8A7769]">{{ $feature->key }}</dt>
                                <dd class="font-medium leading-6 text-[#3B3029]">{{ $feature->value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            @if($relatedProducts->isNotEmpty())
                <section data-motion="reveal" aria-labelledby="related-products-title" class="border-t border-[#E2D5C4] pt-9 sm:pt-12">
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#A85F3D]">{{ __('frontend.related_fabrics') }}</p>
                            <h2 id="related-products-title" class="mt-2 text-2xl font-bold text-[#3B3029]">{{ __('frontend.related_fabrics') }}</h2>
                        </div>
                        <a href="{{ route('frontend.products.index') }}" class="inline-flex min-h-11 items-center text-sm font-bold text-[#A85F3D] transition hover:text-[#935133]">{{ __('frontend.view_all_fabrics') }} <span class="ms-2 rtl:rotate-180" aria-hidden="true">→</span></a>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($relatedProducts as $related)
                            <x-frontend.product-card :product="$related" />
                        @endforeach
                    </div>
                </section>
            @endif

            @if($waUrl)
                <section data-motion="reveal" class="overflow-hidden rounded-2xl bg-gradient-to-br from-[#3B3029] via-[#342820] to-[#4A382E] px-6 py-8 text-center text-[#FAF7F1] sm:px-10 sm:py-10">
                    <p class="text-sm leading-7 text-[#F5EEE4]/80">{{ $product->name }}</p>
                    <h2 class="mt-1 text-xl font-bold sm:text-2xl">{{ __('frontend.inquire_about_product') }}</h2>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-[#A85F3D] px-6 text-sm font-bold text-white transition hover:bg-[#935133] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                        <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true"><path d="M12.04 2a9.92 9.92 0 0 0-8.5 15.03L2.2 22l5.1-1.3A10 10 0 1 0 12.04 2Zm0 18.2a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.02.78.8-2.94-.2-.31a8.18 8.18 0 1 1 6.9 3.79Zm4.49-6.13c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.57.12-.17.25-.65.81-.8.98-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.14-.25-.01-.38.11-.5.11-.1.25-.27.37-.41.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.57-1.37-.78-1.88-.2-.49-.41-.42-.57-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05s.88 2.38 1 2.55c.12.16 1.73 2.64 4.19 3.7.58.25 1.03.16 1.51.1.47-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.11-.23-.17-.48-.29Z"/></svg>
                        {{ __('frontend.inquire_about_product') }}
                    </a>
                </section>
            @endif
        </div>
    </div>
</x-frontend-layout>
