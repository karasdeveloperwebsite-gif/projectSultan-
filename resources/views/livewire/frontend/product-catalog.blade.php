<div class="space-y-7" wire:keydown.escape="$set('filtersOpen', false)">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[18rem_minmax(0,1fr)] lg:gap-8 xl:grid-cols-[19rem_minmax(0,1fr)]">
        {{-- Filters: first in DOM so it sits on the right in RTL and on the left in LTR. --}}
        <aside class="hidden lg:block">
            <div class="sticky top-28 space-y-4 rounded-2xl border border-[#E2D5C4] bg-gradient-to-br from-[#FAF7F1] via-[#F5EEE4] to-[#E9DDCC]/70 p-4 shadow-[0_10px_30px_rgba(59,48,41,0.08)]">
                <div class="flex items-center justify-between gap-3 px-1">
                    <h2 class="text-base font-bold text-[#3B3029]">{{ __('frontend.catalog_filters') }}</h2>
                    @if($activeFilterCount > 0)<span class="rounded-full bg-[#A85F3D] px-2.5 py-1 text-[11px] font-bold text-white">{{ $activeFilterCount }}</span>@endif
                </div>
                <x-frontend.catalog-filters :categories="$categories" :collections="$collections" :available-colors="$availableColors" :selected-category="$selectedCategory" :selected-collection="$selectedCollection" :featured-only="$featuredOnly" :selected-colors="$selectedColorOptions" :search="$search" />
            </div>
        </aside>

        <main class="min-w-0 space-y-6">
            <header class="overflow-hidden rounded-2xl border border-[#E2D5C4] bg-gradient-to-br from-white via-[#FAF7F1] to-[#F2E7D8] p-5 shadow-[0_3px_14px_rgba(59,48,41,0.05)] sm:p-7 lg:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="max-w-2xl space-y-2">
                        <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#A85F3D]"><span class="h-px w-7 bg-[#C5A46D]"></span>Sultan Fabrics</p>
                        <h1 class="text-2xl font-bold tracking-tight text-[#3B3029] sm:text-3xl">{{ __('frontend.catalog_title') }}</h1>
                        <p class="text-sm leading-6 text-[#625349]">{{ __('frontend.catalog_subtitle') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="$set('filtersOpen', true)" aria-haspopup="dialog" aria-expanded="{{ $filtersOpen ? 'true' : 'false' }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#D8C8B5] bg-[#FAF7F1] px-3.5 text-sm font-semibold text-[#3B3029] transition hover:border-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D] lg:hidden">
                            <x-ui.icon name="sliders-horizontal" class="h-4 w-4 text-[#A85F3D]" aria-hidden="true" />
                            {{ __('frontend.open_filters') }}
                            @if($activeFilterCount > 0)<span class="grid h-5 min-w-5 place-items-center rounded-full bg-[#A85F3D] px-1 text-[10px] text-white">{{ $activeFilterCount }}</span>@endif
                        </button>
                    </div>
                </div>

                <div class="mt-6 grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">
                    <label class="relative block">
                        <span class="sr-only">{{ __('frontend.search_catalog') }}</span>
                        <x-ui.icon name="search" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#8A7769]" aria-hidden="true" />
                        <input type="search" wire:model.live.debounce.350ms="search" placeholder="{{ __('frontend.search_catalog') }}" class="min-h-12 w-full rounded-xl border border-[#D8C8B5] bg-white/85 ps-10 pe-4 text-sm text-[#3B3029] outline-none transition placeholder:text-[#8A7769] focus:border-[#A85F3D] focus:ring-2 focus:ring-[#A85F3D]/15">
                    </label>
                    <label class="flex min-h-12 items-center gap-2 rounded-xl border border-[#D8C8B5] bg-white/85 px-3.5 text-xs font-semibold text-[#625349]">
                        <span class="shrink-0">{{ __('frontend.sort_by') }}</span>
                        <select wire:model.live="sort" class="min-w-32 border-0 bg-transparent py-1 text-sm font-bold text-[#3B3029] outline-none focus:ring-0">
                            <option value="newest">{{ __('frontend.sort_newest') }}</option>
                            <option value="featured">{{ __('frontend.sort_featured_first') }}</option>
                            <option value="custom">{{ __('frontend.sort_custom') }}</option>
                        </select>
                    </label>
                </div>
            </header>

            @if($activeFilterCount > 0)
                <div class="flex flex-wrap items-center gap-2" aria-label="{{ __('frontend.active_filters') }}">
                    <span class="me-1 text-xs font-semibold text-[#625349]">{{ __('frontend.active_filters') }}</span>
                    @if(trim($search) !== '')
                        <button type="button" wire:click="clearSearch" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-[#DCCBB7] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029]">{{ $search }}<span aria-hidden="true">×</span><span class="sr-only">{{ __('frontend.remove_filter', ['name' => $search]) }}</span></button>
                    @endif
                    @if($selectedCategory)
                        <button type="button" wire:click="clearCategory" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-[#DCCBB7] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029]">{{ $selectedCategory->name }}<span aria-hidden="true">×</span></button>
                    @endif
                    @if($selectedCollection)
                        <button type="button" wire:click="clearCollection" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-[#DCCBB7] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029]">{{ $selectedCollection->name }}<span aria-hidden="true">×</span></button>
                    @endif
                    @foreach($selectedColorOptions as $color)
                        <button type="button" wire:key="selected-color-{{ $color->id }}" wire:click="clearColor({{ $color->id }})" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-[#DCCBB7] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029]">
                            <span class="h-3.5 w-3.5 rounded-full border border-black/15" style="background-color: {{ $color->hex }}" aria-hidden="true"></span>{{ $color->name }}<span aria-hidden="true">×</span>
                        </button>
                    @endforeach
                    @if($featuredOnly)<button type="button" wire:click="$set('featuredOnly', false)" class="inline-flex min-h-9 items-center gap-2 rounded-full border border-[#DCCBB7] bg-[#F5EEE4] px-3 text-xs font-semibold text-[#3B3029]">{{ __('frontend.filter_featured') }}<span aria-hidden="true">×</span></button>@endif
                    <button type="button" wire:click="clearFilters" class="min-h-9 px-2 text-xs font-bold text-[#A85F3D] underline-offset-4 hover:underline">{{ __('frontend.clear_all_filters') }}</button>
                </div>
            @endif

            <div class="flex flex-wrap items-end justify-between gap-3 border-b border-[#E2D5C4] pb-3">
                <h2 class="text-sm font-bold text-[#3B3029]">{{ __('frontend.catalog_count', ['count' => $products->total()]) }}</h2>
                <p class="text-xs tabular-nums text-[#625349]">{{ __('frontend.showing_results', ['count' => $products->count(), 'total' => $products->total()]) }}</p>
            </div>

            <div wire:loading class="rounded-lg border border-[#E2D5C4] bg-[#F5EEE4] px-4 py-3 text-center text-sm font-semibold text-[#A85F3D]" role="status">{{ __('frontend.filters_loading') }}</div>

            @if($products->isNotEmpty())
                <div data-motion="stagger-group" wire:loading.class="opacity-50" wire:target="search,category,collection,selectedColors,featuredOnly,sort" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3 min-[1680px]:grid-cols-4">
                    @foreach($products as $product)
                        <x-frontend.catalog-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="pt-2">{{ $products->links() }}</div>
            @else
                <div class="mx-auto max-w-xl rounded-2xl border border-[#E2D5C4] bg-[#F5EEE4] px-6 py-12 text-center sm:px-10">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-full border border-[#C5A46D]/50 bg-[#FAF7F1] text-[#A85F3D]"><x-ui.icon name="search-x" class="h-6 w-6" aria-hidden="true" /></span>
                    <h2 class="mt-5 text-lg font-bold text-[#3B3029]">{{ __('frontend.no_products_for_filters') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-[#625349]">{{ __('frontend.no_products_for_filters_desc') }}</p>
                    <button type="button" wire:click="clearFilters" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-[#A85F3D] px-5 text-sm font-bold text-white transition hover:bg-[#8D4A30]">{{ __('frontend.clear_all_filters') }}</button>
                </div>
            @endif
        </main>
    </div>

    @if($filtersOpen)
        <div class="fixed inset-0 z-[70] lg:hidden" role="presentation">
            <button type="button" wire:click="$set('filtersOpen', false)" class="absolute inset-0 h-full w-full bg-[#1A1410]/55 backdrop-blur-[2px]" aria-label="{{ __('frontend.close_menu') }}"></button>
            <section role="dialog" aria-modal="true" aria-labelledby="catalog-filter-title" class="absolute inset-y-0 end-0 flex w-full max-w-md flex-col bg-[#FAF7F1] shadow-2xl">
                <header class="flex min-h-16 items-center justify-between border-b border-[#E2D5C4] px-5">
                    <h2 id="catalog-filter-title" class="text-lg font-bold text-[#3B3029]">{{ __('frontend.catalog_filters') }}</h2>
                    <button type="button" wire:click="$set('filtersOpen', false)" class="grid h-11 w-11 place-items-center rounded-lg text-[#3B3029] hover:bg-[#F5EEE4] focus-visible:outline-2 focus-visible:outline-[#A85F3D]" aria-label="{{ __('frontend.close_menu') }}"><x-ui.icon name="x" class="h-5 w-5" aria-hidden="true" /></button>
                </header>
                <div class="flex-1 overflow-y-auto p-4">
                    <x-frontend.catalog-filters :categories="$categories" :collections="$collections" :available-colors="$availableColors" :selected-category="$selectedCategory" :selected-collection="$selectedCollection" :featured-only="$featuredOnly" :selected-colors="$selectedColorOptions" :search="$search" />
                </div>
                <footer class="border-t border-[#E2D5C4] p-4">
                    <button type="button" wire:click="$set('filtersOpen', false)" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-[#A85F3D] px-4 text-sm font-bold text-white transition hover:bg-[#8D4A30]">{{ __('frontend.apply_filters') }} ({{ $products->total() }})</button>
                </footer>
            </section>
        </div>
    @endif
</div>
