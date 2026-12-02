<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ __('admin.customer_reviews') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.customer_reviews_desc') }}</p>
        </div>
        <a href="{{ route('admin.customer-reviews.create') }}" wire:navigate class="admin-btn-primary shadow-xs">
            {{ __('admin.add_review') }}
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card p-4 mb-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" wire:model.live.debounce.300ms="search"
               placeholder="{{ __('admin.search') }}..."
               class="admin-input text-xs">
        <select wire:model.live="filterType" class="admin-input text-xs">
            <option value="">{{ __('admin.all_types') }}</option>
            <option value="screenshot">{{ __('admin.review_type_screenshot') }}</option>
            <option value="video">{{ __('admin.review_type_video') }}</option>
        </select>
        <select wire:model.live="filterStatus" class="admin-input text-xs">
            <option value="">{{ __('admin.all_statuses') }}</option>
            <option value="active">{{ __('admin.active') }}</option>
            <option value="inactive">{{ __('admin.inactive') }}</option>
        </select>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-brand-sand/60 text-xs">
                <thead class="bg-brand-ivory/70 text-brand-charcoal font-bold">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ __('admin.preview') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('admin.customer_name') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('admin.media_type') }}</th>
                        <th class="px-4 py-3 text-start">{{ __('admin.platform') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('admin.featured') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('admin.sort_order') }}</th>
                        <th class="px-4 py-3 text-end">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-sand/40 bg-white">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-brand-ivory/30 transition">
                            <td class="px-4 py-3">
                                @if($review->isVideo())
                                    @if($review->poster_url)
                                        <div class="relative w-14 h-14 rounded-lg overflow-hidden border border-brand-sand bg-brand-charcoal">
                                            <img src="{{ $review->poster_url }}" alt="" class="w-full h-full object-cover">
                                            <span class="absolute inset-0 flex items-center justify-center bg-black/35 text-white text-xs">▶</span>
                                        </div>
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-brand-charcoal text-white flex items-center justify-center text-sm">▶</div>
                                    @endif
                                @else
                                    <x-admin.media-thumbnail :url="$review->screenshot_url" type="gallery" class="w-14 h-14" />
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-brand-charcoal">{{ $review->customer_name ?: '—' }}</div>
                                <div class="text-brand-charcoal/70 line-clamp-1 max-w-xs">{{ $review->description }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold {{ $review->isVideo() ? 'bg-brand-copper/15 text-brand-copper' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $review->isVideo() ? __('admin.review_type_video') : __('admin.review_type_screenshot') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-brand-charcoal/80">
                                {{ $review->platform_label ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" wire:click="toggleFeatured({{ $review->id }})"
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold transition {{ $review->is_featured ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $review->is_featured ? __('admin.featured') : __('admin.standard') }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" wire:click="toggleActive({{ $review->id }})"
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold transition {{ $review->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $review->is_active ? __('admin.active') : __('admin.inactive') }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="moveUp({{ $review->id }})" class="px-1.5 py-0.5 border border-brand-sand rounded hover:bg-brand-ivory">&uarr;</button>
                                    <span class="font-mono font-bold px-1">{{ $review->sort_order }}</span>
                                    <button type="button" wire:click="moveDown({{ $review->id }})" class="px-1.5 py-0.5 border border-brand-sand rounded hover:bg-brand-ivory">&darr;</button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-end space-x-2 rtl:space-x-reverse whitespace-nowrap">
                                <a href="{{ route('admin.customer-reviews.edit', $review) }}" wire:navigate
                                   class="text-brand-copper font-bold hover:underline">{{ __('admin.edit') }}</a>
                                <button type="button" wire:click="deleteReview({{ $review->id }})"
                                        wire:confirm="{{ __('admin.delete_review_confirm') }}"
                                        class="text-rose-600 font-bold hover:underline">{{ __('admin.delete') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-brand-charcoal/60">
                                {{ __('admin.no_reviews_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-brand-sand/40">
            {{ $reviews->links() }}
        </div>
    </div>
</div>
