<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.collections') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_collections_placeholder') }}"
                   class="admin-input">

            <select wire:model.live="filterStatus" class="admin-input">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="published">{{ __('admin.published') }}</option>
                <option value="draft">{{ __('admin.draft') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>

        <div>
            <a href="{{ route('admin.collections.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_collection') }}</span>
            </a>
        </div>
    </div>

    <!-- Collections Table -->
    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.image') }}</th>
                    <th class="px-4 py-3 cursor-pointer" wire:click="sortBy('name_en')">
                        {{ __('admin.name_en') }}
                        @if($sortField === 'name_en') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3">{{ __('admin.name_ar') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.products_count') }}</th>
                    <th class="px-4 py-3 text-center cursor-pointer" wire:click="sortBy('sort_order')">
                        {{ __('admin.order') }}
                        @if($sortField === 'sort_order') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3 text-center">{{ __('admin.featured') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($collections as $col)
                    <tr>
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$col->primaryImage" :alt="$col->name" class="w-10 h-10 border-brand-sand" />
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $col->name_en }}
                            <div class="text-xs text-brand-charcoal/50 font-mono">{{ $col->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $col->name_ar }}
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs">
                            {{ $col->products_count }}
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs">
                            {{ $col->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleFeatured({{ $col->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-bold transition {{ $col->is_featured ? 'admin-badge-featured' : 'admin-badge-draft' }}">
                                {{ $col->is_featured ? __('admin.featured') : __('admin.not_featured') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs px-2 py-0.5 rounded-full font-bold {{ $col->status === 'published' ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $col->status === 'published' ? __('admin.published') : ($col->status === 'draft' ? __('admin.draft') : __('admin.archived')) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.collections.edit', $col) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteCollection({{ $col->id }})" wire:confirm="{{ __('admin.delete_collection_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_collections_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $collections->links() }}
        </div>
    </div>
</div>
