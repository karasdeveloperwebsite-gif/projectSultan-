<div class="space-y-8">
    {{-- Filter & Search Control Panel --}}
    <div class="bg-white rounded-2xl border border-[#E9DDCC] p-4 sm:p-6 shadow-2xs space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-center">
            {{-- Search Bar --}}
            <div class="md:col-span-4 relative">
                <div class="absolute inset-y-0 start-0 ps-3.5 flex items-center pointer-events-none text-[#3B3029]/50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <input type="text"
                       wire:model.live.debounce.350ms="search"
                       placeholder="{{ __('frontend.search_placeholder') }}"
                       class="w-full ps-10 pe-9 py-2.5 rounded-xl border border-[#E9DDCC] bg-[#FAF7F1]/60 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] text-xs sm:text-sm text-[#3B3029] transition placeholder:text-[#3B3029]/40">

                @if(!empty($search))
                    <button type="button"
                            wire:click="clearSearch"
                            class="absolute inset-y-0 end-0 pe-3 flex items-center text-[#3B3029]/50 hover:text-[#A85F3D]"
                            title="{{ __('frontend.reset_filters') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                @endif
            </div>

            {{-- Category Select --}}
            <div class="md:col-span-3">
                <select wire:model.live="category"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-[#E9DDCC] bg-[#FAF7F1]/60 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] text-xs sm:text-sm text-[#3B3029] font-medium transition cursor-pointer">
                    <option value="">{{ __('frontend.filter_all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }} ({{ $cat->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Collection Select --}}
            <div class="md:col-span-3">
                <select wire:model.live="collection"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-[#E9DDCC] bg-[#FAF7F1]/60 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] text-xs sm:text-sm text-[#3B3029] font-medium transition cursor-pointer">
                    <option value="">{{ __('frontend.filter_all_collections') }}</option>
                    @foreach($collections as $col)
                        <option value="{{ $col->id }}">
                            {{ $col->name }} ({{ $col->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sort By --}}
            <div class="md:col-span-2">
                <select wire:model.live="sort"
                        class="w-full py-2.5 px-3 rounded-xl border border-[#E9DDCC] bg-[#FAF7F1]/60 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] text-xs sm:text-sm text-[#3B3029] font-medium transition cursor-pointer">
                    <option value="newest">{{ __('frontend.sort_newest') }}</option>
                    <option value="featured">{{ __('frontend.sort_featured_first') }}</option>
                    <option value="price_asc">{{ __('frontend.sort_price_asc') }}</option>
                    <option value="price_desc">{{ __('frontend.sort_price_desc') }}</option>
                </select>
            </div>
        </div>

        {{-- Secondary Bar: Featured Toggle & Active Chips --}}
        <div class="pt-3 border-t border-[#E9DDCC]/70 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-3">
                {{-- Featured Only Toggle Button --}}
                <button type="button"
                        wire:click="$toggle('featuredOnly')"
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border transition font-bold {{ $featuredOnly ? 'bg-[#A85F3D] text-white border-[#A85F3D]' : 'bg-[#FAF7F1] text-[#3B3029] border-[#E9DDCC] hover:border-[#A85F3D]' }}">
                    <span class="w-2 h-2 rounded-full {{ $featuredOnly ? 'bg-white' : 'bg-[#A85F3D]' }}"></span>
                    <span>{{ __('frontend.featured_only') }}</span>
                </button>
            </div>

            {{-- Active Filter Pills --}}
            @php
                $hasActiveFilters = !empty($search) || !empty($category) || !empty($collection) || $featuredOnly || $sort !== 'newest';
            @endphp

            @if($hasActiveFilters)
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[#3B3029]/60 font-semibold">{{ __('frontend.active_filters') }}:</span>

                    @if(!empty($search))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5EEE4] text-[#A85F3D] border border-[#E9DDCC] font-medium">
                            <span>"{{ $search }}"</span>
                            <button type="button" wire:click="clearSearch" class="hover:text-black">&times;</button>
                        </span>
                    @endif

                    @if($selectedCategory)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5EEE4] text-[#A85F3D] border border-[#E9DDCC] font-medium">
                            <span>{{ $selectedCategory->name }}</span>
                            <button type="button" wire:click="clearCategory" class="hover:text-black">&times;</button>
                        </span>
                    @endif

                    @if($selectedCollection)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5EEE4] text-[#A85F3D] border border-[#E9DDCC] font-medium">
                            <span>{{ $selectedCollection->name }}</span>
                            <button type="button" wire:click="clearCollection" class="hover:text-black">&times;</button>
                        </span>
                    @endif

                    @if($featuredOnly)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#F5EEE4] text-[#A85F3D] border border-[#E9DDCC] font-medium">
                            <span>{{ __('frontend.featured') }}</span>
                            <button type="button" wire:click="$set('featuredOnly', false)" class="hover:text-black">&times;</button>
                        </span>
                    @endif

                    <button type="button"
                            wire:click="clearFilters"
                            class="text-xs text-[#A85F3D] hover:underline font-bold ms-1">
                        {{ __('frontend.clear_all_filters') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Livewire Loading Indicator --}}
    <div wire:loading.delay class="w-full">
        <div class="py-2 px-4 rounded-xl bg-[#F5EEE4] border border-[#E9DDCC] text-xs font-bold text-[#A85F3D] flex items-center justify-center gap-2">
            <svg class="animate-spin w-4 h-4 text-[#A85F3D]" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>جاري تحديث الأقمشة...</span>
        </div>
    </div>

    {{-- Results Counter Bar --}}
    <div class="flex items-center justify-between text-xs text-[#3B3029]/70 px-1">
        <p class="font-bold">
            {{ __('frontend.showing_results', ['count' => $products->count(), 'total' => $products->total()]) }}
        </p>
    </div>

    {{-- Products Grid --}}
    @if($products->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <x-frontend.product-card :product="$product" />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pt-6">
            {{ $products->links() }}
        </div>
    @else
        {{-- Empty Results State --}}
        <div class="bg-white rounded-2xl border border-[#E9DDCC] p-12 text-center max-w-md mx-auto shadow-2xs space-y-4">
            <div class="w-16 h-16 rounded-full bg-[#F5EEE4] text-[#A85F3D] mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="space-y-1">
                <h3 class="text-base font-bold text-[#3B3029]">
                    {{ __('frontend.no_results_found') }}
                </h3>
                <p class="text-xs text-[#3B3029]/70 leading-relaxed">
                    {{ __('frontend.no_results_suggestion') }}
                </p>
            </div>

            <button type="button"
                    wire:click="clearFilters"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs font-bold transition shadow-xs">
                <span>{{ __('frontend.clear_all_filters') }}</span>
            </button>
        </div>
    @endif
</div>
