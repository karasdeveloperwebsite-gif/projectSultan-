@props(['categories', 'collections', 'availableColors', 'selectedCategory', 'selectedCollection', 'featuredOnly', 'selectedColors', 'search' => ''])

<div class="space-y-3">
    <details open class="group rounded-xl border border-[#E2D5C4] bg-white/80 shadow-[0_2px_8px_rgba(59,48,41,0.035)]">
        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-sm font-bold text-[#3B3029] [&::-webkit-details-marker]:hidden">
            {{ __('frontend.filter_category') }}
            <x-ui.icon name="chevron-down" class="h-4 w-4 text-[#A85F3D] transition-transform group-open:rotate-180" aria-hidden="true" />
        </summary>
        <div class="space-y-1 border-t border-[#EFE6D9] p-2">
            <button type="button" wire:click="$set('category', '')" aria-pressed="{{ $selectedCategory ? 'false' : 'true' }}" class="flex min-h-10 w-full items-center justify-between gap-2 rounded-lg px-3 text-start text-sm transition {{ $selectedCategory ? 'text-[#625349] hover:bg-[#F5EEE4]' : 'bg-[#F5EEE4] font-semibold text-[#A85F3D]' }}">
                <span>{{ __('frontend.filter_all_categories') }}</span>
            </button>
            @foreach($categories as $category)
                <button type="button" wire:key="catalog-category-{{ $category->id }}" wire:click="$set('category', '{{ $category->id }}')" aria-pressed="{{ $selectedCategory?->id === $category->id ? 'true' : 'false' }}" style="padding-inline-start: {{ 0.75 + min(2, (int) $category->depth) * 0.875 }}rem" class="flex min-h-10 w-full items-center justify-between gap-2 rounded-lg pe-3 text-start text-sm transition {{ $selectedCategory?->id === $category->id ? 'bg-[#F5EEE4] font-semibold text-[#A85F3D]' : 'text-[#625349] hover:bg-[#F5EEE4]' }}">
                    <span class="truncate">{{ $category->name }}</span>
                    <span class="shrink-0 text-xs text-[#8A7769]">{{ $category->products_count }}</span>
                </button>
            @endforeach
        </div>
    </details>

    <details open class="group rounded-xl border border-[#E2D5C4] bg-white/80 shadow-[0_2px_8px_rgba(59,48,41,0.035)]">
        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-sm font-bold text-[#3B3029] [&::-webkit-details-marker]:hidden">
            {{ __('frontend.filter_collection') }}
            <x-ui.icon name="chevron-down" class="h-4 w-4 text-[#A85F3D] transition-transform group-open:rotate-180" aria-hidden="true" />
        </summary>
        <div class="space-y-1 border-t border-[#EFE6D9] p-2">
            <button type="button" wire:click="$set('collection', '')" aria-pressed="{{ $selectedCollection ? 'false' : 'true' }}" class="flex min-h-10 w-full items-center rounded-lg px-3 text-start text-sm text-[#625349] transition hover:bg-[#F5EEE4]">
                {{ __('frontend.filter_all_collections') }}
            </button>
            @foreach($collections as $collection)
                <button type="button" wire:key="catalog-collection-{{ $collection->id }}" wire:click="$set('collection', '{{ $collection->id }}')" aria-pressed="{{ $selectedCollection?->id === $collection->id ? 'true' : 'false' }}" class="flex min-h-10 w-full items-center justify-between gap-2 rounded-lg px-3 text-start text-sm transition {{ $selectedCollection?->id === $collection->id ? 'bg-[#F5EEE4] font-semibold text-[#A85F3D]' : 'text-[#625349] hover:bg-[#F5EEE4]' }}">
                    <span class="truncate">{{ $collection->name }}</span>
                    <span class="shrink-0 text-xs text-[#8A7769]">{{ $collection->products_count }}</span>
                </button>
            @endforeach
        </div>
    </details>

    <details open class="group rounded-xl border border-[#E2D5C4] bg-white/80 shadow-[0_2px_8px_rgba(59,48,41,0.035)]">
        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-sm font-bold text-[#3B3029] [&::-webkit-details-marker]:hidden">
            {{ __('frontend.filter_colors') }}
            <x-ui.icon name="chevron-down" class="h-4 w-4 text-[#A85F3D] transition-transform group-open:rotate-180" aria-hidden="true" />
        </summary>
        <div class="grid grid-cols-2 gap-2 border-t border-[#EFE6D9] p-3">
            @forelse($availableColors as $color)
                <label wire:key="catalog-color-{{ $color->id }}" title="{{ $color->name }}" class="group/color relative flex min-h-11 cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-[#3B3029] transition hover:bg-[#F5EEE4] focus-within:ring-2 focus-within:ring-[#A85F3D] has-[:checked]:bg-[#F5EEE4] has-[:checked]:ring-1 has-[:checked]:ring-[#C5A46D]">
                    <input type="checkbox" wire:model.live="selectedColors" value="{{ $color->id }}" aria-label="{{ $color->name }}" class="peer sr-only">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-black/15 shadow-[0_2px_5px_rgba(59,48,41,0.12)]" style="background-color: {{ $color->hex }}" aria-hidden="true">
                        <x-ui.icon name="check" class="h-3.5 w-3.5 text-white opacity-0 drop-shadow-[0_1px_1px_rgba(0,0,0,0.8)] peer-checked:opacity-100" aria-hidden="true" />
                    </span>
                    <span class="min-w-0 truncate">{{ $color->name }}</span>
                </label>
            @empty
                <p class="col-span-2 px-1 py-2 text-xs leading-5 text-[#625349]">{{ __('frontend.no_product_colors') }}</p>
            @endforelse
        </div>
    </details>

    <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border border-[#E2D5C4] bg-white/80 px-4 py-3 text-sm font-semibold text-[#3B3029] shadow-[0_2px_8px_rgba(59,48,41,0.035)] transition hover:border-[#C5A46D]">
        <input type="checkbox" wire:model.live="featuredOnly" class="rounded border-[#BBAA96] text-[#A85F3D] focus:ring-[#A85F3D]">
        <span>{{ __('frontend.filter_featured') }}</span>
    </label>

    @if($selectedCategory || $selectedCollection || $selectedColors->isNotEmpty() || $featuredOnly || trim($search ?? '') !== '')
        <button type="button" wire:click="clearFilters" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-[#A85F3D]/35 px-4 text-sm font-semibold text-[#A85F3D] transition hover:bg-[#A85F3D] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#A85F3D]">
            {{ __('frontend.clear_all_filters') }}
        </button>
    @endif
</div>
