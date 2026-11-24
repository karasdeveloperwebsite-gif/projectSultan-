<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.products') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_products_placeholder') }}"
                   class="admin-input">

            <select wire:model.live="filterCategory" class="admin-input">
                <option value="">{{ __('admin.all_categories') }}</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="filterStatus" class="admin-input">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="published">{{ __('admin.published') }}</option>
                <option value="draft">{{ __('admin.draft') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>

        <div>
            <a href="{{ route('admin.products.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_product') }}</span>
            </a>
        </div>
    </div>

    <!-- Products Table -->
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
                    <th class="px-4 py-3">{{ __('admin.sku') }}</th>
                    <th class="px-4 py-3">{{ __('admin.category') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left cursor-pointer" wire:click="sortBy('price')">
                        {{ __('admin.price') }}
                        @if($sortField === 'price') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($products as $prod)
                    <tr>
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$prod->primaryImage" :alt="$prod->name" class="w-10 h-10 border-brand-sand" />
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            <div class="flex items-center space-x-1.5 rtl:space-x-reverse">
                                <span>{{ $prod->name_en }}</span>
                                @if($prod->is_featured)
                                    <span class="text-amber-500 font-bold" title="{{ __('admin.featured') }}">★</span>
                                @endif
                            </div>
                            <div class="text-xs text-brand-charcoal/50 font-mono">{{ $prod->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $prod->name_ar }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-brand-charcoal/80">
                            {{ $prod->sku ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal/80">
                            {{ $prod->category?->name ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left font-mono text-brand-charcoal font-bold">
                            {{ $prod->price !== null ? number_format($prod->price, 2) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <select wire:change="updateStatus({{ $prod->id }}, $event.target.value)"
                                    class="text-xs py-1 px-2 border rounded font-bold {{ $prod->status === 'published' ? 'admin-badge-published' : ($prod->status === 'draft' ? 'admin-badge-draft' : 'bg-brand-sand/30 text-brand-charcoal border-brand-sand') }}">
                                <option value="draft" {{ $prod->status === 'draft' ? 'selected' : '' }}>{{ __('admin.draft') }}</option>
                                <option value="published" {{ $prod->status === 'published' ? 'selected' : '' }}>{{ __('admin.published') }}</option>
                                <option value="archived" {{ $prod->status === 'archived' ? 'selected' : '' }}>{{ __('admin.archived') }}</option>
                            </select>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.products.edit', $prod) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteProduct({{ $prod->id }})" wire:confirm="{{ __('admin.delete_product_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_products_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $products->links() }}
        </div>
    </div>
</div>
