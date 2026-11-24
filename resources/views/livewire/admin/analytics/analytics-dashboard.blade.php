<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.analytics') }}</span>
    </nav>

    <!-- Page Header & Period Selector -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ __('admin.analytics') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.analytics_desc') }}</p>
        </div>

        <!-- Date Range Filter -->
        <div class="inline-flex p-1 bg-white border border-brand-sand rounded-lg text-xs font-medium shadow-xs">
            <button type="button" wire:click="setPeriod('7d')"
                    class="px-3 py-1.5 rounded-md transition {{ $period === '7d' ? 'bg-brand-copper text-white shadow-xs font-bold' : 'text-brand-charcoal/80 hover:text-brand-charcoal hover:bg-brand-ivory' }}">
                {{ __('admin.last_7_days') }}
            </button>
            <button type="button" wire:click="setPeriod('30d')"
                    class="px-3 py-1.5 rounded-md transition {{ $period === '30d' ? 'bg-brand-copper text-white shadow-xs font-bold' : 'text-brand-charcoal/80 hover:text-brand-charcoal hover:bg-brand-ivory' }}">
                {{ __('admin.last_30_days') }}
            </button>
            <button type="button" wire:click="setPeriod('90d')"
                    class="px-3 py-1.5 rounded-md transition {{ $period === '90d' ? 'bg-brand-copper text-white shadow-xs font-bold' : 'text-brand-charcoal/80 hover:text-brand-charcoal hover:bg-brand-ivory' }}">
                {{ __('admin.last_90_days') }}
            </button>
            <button type="button" wire:click="setPeriod('year')"
                    class="px-3 py-1.5 rounded-md transition {{ $period === 'year' ? 'bg-brand-copper text-white shadow-xs font-bold' : 'text-brand-charcoal/80 hover:text-brand-charcoal hover:bg-brand-ivory' }}">
                {{ __('admin.this_year') }}
            </button>
            <button type="button" wire:click="setPeriod('all')"
                    class="px-3 py-1.5 rounded-md transition {{ $period === 'all' ? 'bg-brand-copper text-white shadow-xs font-bold' : 'text-brand-charcoal/80 hover:text-brand-charcoal hover:bg-brand-ivory' }}">
                {{ __('admin.all_time') }}
            </button>
        </div>
    </div>

    <!-- Section 1: Executive KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Inquiries in Period -->
        <div class="admin-card p-5">
            <div class="flex items-center justify-between text-xs font-bold text-brand-charcoal/70 uppercase tracking-wider">
                <span>{{ __('admin.period_inquiries') }}</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-brand-sand-light text-brand-charcoal font-mono border border-brand-sand">{{ strtoupper($period) }}</span>
            </div>
            <div class="mt-2 text-2xl font-bold text-brand-charcoal">{{ $periodInquiriesTotal }}</div>
            <div class="mt-2 flex items-center justify-between text-xs">
                <span class="text-brand-copper font-semibold">{{ $statusNew }} {{ __('admin.new_status') }}</span>
                <span class="text-brand-sage font-semibold">{{ $statusReplied }} {{ __('admin.replied_status') }}</span>
            </div>
        </div>

        <!-- Unique Customers -->
        <div class="admin-card p-5">
            <div class="text-xs font-bold text-brand-charcoal/70 uppercase tracking-wider">{{ __('admin.unique_customers') }}</div>
            <div class="mt-2 text-2xl font-bold text-brand-charcoal">{{ $uniqueCustomersCount }}</div>
            <p class="mt-2 text-[11px] text-brand-charcoal/60 truncate" title="{{ __('admin.unique_customers_hint') }}">
                {{ __('admin.unique_customers_hint') }}
            </p>
        </div>

        <!-- Products Status -->
        <div class="admin-card p-5">
            <div class="text-xs font-bold text-brand-charcoal/70 uppercase tracking-wider">{{ __('admin.total_products') }}</div>
            <div class="mt-2 flex items-baseline justify-between">
                <div class="text-2xl font-bold text-brand-charcoal">{{ $totalProducts }}</div>
                <span class="text-xs px-2 py-0.5 rounded-full bg-brand-sage-light text-brand-sage font-bold">{{ $publishedProducts }} {{ __('admin.published') }}</span>
            </div>
            <div class="mt-2 flex items-center justify-between text-xs text-brand-charcoal/70">
                <span>{{ $draftProducts }} {{ __('admin.draft') }}</span>
                <span>{{ $featuredProducts }} {{ __('admin.featured') }}</span>
            </div>
        </div>

        <!-- Categories & Collections -->
        <div class="admin-card p-5">
            <div class="text-xs font-bold text-brand-charcoal/70 uppercase tracking-wider">{{ __('admin.categories_and_collections') }}</div>
            <div class="mt-2 flex items-baseline justify-between">
                <div class="text-2xl font-bold text-brand-charcoal">{{ $totalCategories }} <span class="text-xs font-normal text-brand-charcoal/70">{{ __('admin.categories') }}</span></div>
                <div class="text-xl font-bold text-brand-charcoal">{{ $totalCollections }} <span class="text-xs font-normal text-brand-charcoal/70">{{ __('admin.collections') }}</span></div>
            </div>
            <div class="mt-2 text-xs text-brand-charcoal/70">
                <span>{{ $activeCategories }} {{ __('admin.active') }}</span> &bull;
                <span>{{ $featuredCollections }} {{ __('admin.featured_collections') }}</span>
            </div>
        </div>
    </div>

    <!-- Section 2: Inquiries Trend Visualization -->
    <div class="admin-card p-6 mb-6">
        <div class="flex items-center justify-between border-b border-brand-sand/60 pb-3 mb-4">
            <div>
                <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.inquiries_over_time') }}</h2>
                <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.inquiries_chart_desc') }}</p>
            </div>
            <span class="text-xs text-brand-charcoal/60 font-mono">{{ __('admin.period_total') }}: {{ $periodInquiriesTotal }}</span>
        </div>

        @php
            $maxCount = max(1, ...array_column($chartPoints, 'count'));
        @endphp

        @if($periodInquiriesTotal === 0)
            <div class="py-12 text-center text-brand-charcoal/50 text-xs">
                <svg class="w-10 h-10 mx-auto text-brand-sand mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                </svg>
                <p>{{ __('admin.no_inquiries_in_period') }}</p>
            </div>
        @else
            <!-- Responsive Bar Chart -->
            <div class="h-48 flex items-end gap-1 sm:gap-2 pt-6 pb-2 px-2 border-b border-brand-sand/60">
                @foreach($chartPoints as $pt)
                    @php
                        $heightPercent = $pt['count'] > 0 ? max(8, round(($pt['count'] / $maxCount) * 100)) : 0;
                    @endphp
                    <div class="flex-1 flex flex-col items-center h-full justify-end group relative" title="{{ $pt['date'] }}: {{ $pt['count'] }} {{ __('admin.inquiries') }}">
                        <!-- Tooltip -->
                        <div class="absolute -top-7 opacity-0 group-hover:opacity-100 transition-opacity bg-brand-copper text-white text-[10px] px-1.5 py-0.5 rounded shadow pointer-events-none whitespace-nowrap z-10">
                            {{ $pt['count'] }}
                        </div>
                        <!-- Bar -->
                        <div class="w-full rounded-t transition-all duration-300 {{ $pt['count'] > 0 ? 'bg-brand-charcoal group-hover:bg-brand-copper' : 'bg-brand-sand/40' }}"
                             style="height: {{ $heightPercent }}%;"></div>
                    </div>
                @endforeach
            </div>

            <!-- X-axis Labels -->
            <div class="flex items-center justify-between text-[10px] text-brand-charcoal/60 pt-2 px-1">
                <span>{{ $chartPoints[0]['label'] ?? '' }}</span>
                @if(count($chartPoints) > 2)
                    <span>{{ $chartPoints[intdiv(count($chartPoints), 2)]['label'] ?? '' }}</span>
                @endif
                <span>{{ end($chartPoints)['label'] ?? '' }}</span>
            </div>
        @endif
    </div>

    <!-- Section 3: Two-Column Detailed Breakdowns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Inquiry Status Breakdown -->
        <div class="admin-card p-6">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-3 mb-4">
                {{ __('admin.inquiry_status_distribution') }}
            </h2>

            <!-- Segmented Progress Bar -->
            @php
                $denom = max(1, $periodInquiriesTotal);
                $pctNew = round(($statusNew / $denom) * 100);
                $pctRead = round(($statusRead / $denom) * 100);
                $pctReplied = round(($statusReplied / $denom) * 100);
                $pctArchived = round(($statusArchived / $denom) * 100);
            @endphp
            <div class="h-3 w-full bg-brand-sand/40 rounded-full overflow-hidden flex mb-5">
                <div style="width: {{ $pctNew }}%" class="bg-amber-500" title="{{ __('admin.new_status') }}: {{ $statusNew }}"></div>
                <div style="width: {{ $pctRead }}%" class="bg-brand-copper" title="{{ __('admin.read_status') }}: {{ $statusRead }}"></div>
                <div style="width: {{ $pctReplied }}%" class="bg-emerald-500" title="{{ __('admin.replied_status') }}: {{ $statusReplied }}"></div>
                <div style="width: {{ $pctArchived }}%" class="bg-brand-charcoal-muted" title="{{ __('admin.archived_status') }}: {{ $statusArchived }}"></div>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-lg">
                    <span class="text-amber-800 font-semibold block">{{ __('admin.new_status') }}</span>
                    <span class="text-lg font-bold text-amber-900">{{ $statusNew }}</span>
                    <span class="text-[10px] text-amber-700 block">{{ $pctNew }}%</span>
                </div>
                <div class="p-3 bg-brand-copper-light border border-brand-copper/30 rounded-lg">
                    <span class="text-brand-copper font-semibold block">{{ __('admin.read_status') }}</span>
                    <span class="text-lg font-bold text-brand-copper">{{ $statusRead }}</span>
                    <span class="text-[10px] text-brand-copper/80 block">{{ $pctRead }}%</span>
                </div>
                <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-lg">
                    <span class="text-emerald-800 font-semibold block">{{ __('admin.replied_status') }}</span>
                    <span class="text-lg font-bold text-emerald-900">{{ $statusReplied }}</span>
                    <span class="text-[10px] text-emerald-700 block">{{ $pctReplied }}%</span>
                </div>
                <div class="p-3 bg-brand-ivory border border-brand-sand rounded-lg">
                    <span class="text-brand-charcoal font-semibold block">{{ __('admin.archived_status') }}</span>
                    <span class="text-lg font-bold text-brand-charcoal">{{ $statusArchived }}</span>
                    <span class="text-[10px] text-brand-charcoal/60 block">{{ $pctArchived }}%</span>
                </div>
            </div>
        </div>

        <!-- Catalog Health & Media Presence -->
        <div class="admin-card p-6">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-3 mb-4">
                {{ __('admin.catalog_health') }}
            </h2>

            <div class="space-y-4 text-xs">
                <!-- Products with media -->
                <div>
                    <div class="flex justify-between font-medium mb-1">
                        <span class="text-brand-charcoal/80">{{ __('admin.products_with_images') }}</span>
                        <span class="font-bold text-brand-charcoal">{{ $productsWithImages }} / {{ $totalProducts }}</span>
                    </div>
                    @php $mediaPct = $totalProducts > 0 ? round(($productsWithImages / $totalProducts) * 100) : 0; @endphp
                    <div class="h-2 w-full bg-brand-sand/40 rounded-full overflow-hidden">
                        <div style="width: {{ $mediaPct }}%" class="h-full bg-emerald-500"></div>
                    </div>
                </div>

                <!-- Products without media -->
                <div>
                    <div class="flex justify-between font-medium mb-1">
                        <span class="text-brand-charcoal/80">{{ __('admin.products_without_images') }}</span>
                        <span class="font-bold text-amber-600">{{ $productsWithoutImages }}</span>
                    </div>
                    @php $noMediaPct = $totalProducts > 0 ? round(($productsWithoutImages / $totalProducts) * 100) : 0; @endphp
                    <div class="h-2 w-full bg-brand-sand/40 rounded-full overflow-hidden">
                        <div style="width: {{ $noMediaPct }}%" class="h-full bg-amber-400"></div>
                    </div>
                </div>

                <!-- Publishing Ratio -->
                <div>
                    <div class="flex justify-between font-medium mb-1">
                        <span class="text-brand-charcoal/80">{{ __('admin.published_ratio') }}</span>
                        <span class="font-bold text-brand-charcoal">{{ $publishedProducts }} / {{ $totalProducts }}</span>
                    </div>
                    @php $pubPct = $totalProducts > 0 ? round(($publishedProducts / $totalProducts) * 100) : 0; @endphp
                    <div class="h-2 w-full bg-brand-sand/40 rounded-full overflow-hidden">
                        <div style="width: {{ $pubPct }}%" class="h-full bg-brand-charcoal"></div>
                    </div>
                </div>

                <!-- Collection Products Coverage -->
                <div>
                    <div class="flex justify-between font-medium mb-1">
                        <span class="text-brand-charcoal/80">{{ __('admin.collection_assignments') }}</span>
                        <span class="font-bold text-brand-charcoal">{{ $totalCollectionAssignments }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Top Categories Breakdown -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between border-b border-brand-sand/60 pb-3 mb-4">
            <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.products_by_category') }}</h2>
            <a href="{{ route('admin.categories') }}" class="text-xs text-brand-copper hover:underline font-semibold">{{ __('admin.view_all') }}</a>
        </div>

        @if($categoriesBreakdown->isEmpty())
            <p class="text-xs text-brand-charcoal/50 py-6 text-center">{{ __('admin.no_categories_found') }}</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($categoriesBreakdown as $cat)
                    @php
                        $catPct = $totalProducts > 0 ? round(($cat->products_count / $totalProducts) * 100) : 0;
                    @endphp
                    <div class="p-3 bg-brand-ivory border border-brand-sand rounded-lg">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-brand-charcoal truncate">{{ $cat->name }}</span>
                            <span class="text-brand-charcoal/70 font-mono">{{ $cat->products_count }} ({{ $catPct }}%)</span>
                        </div>
                        <div class="h-1.5 w-full bg-brand-sand/60 rounded-full overflow-hidden">
                            <div style="width: {{ $catPct }}%" class="h-full bg-brand-charcoal"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
