<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.products') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_products_placeholder') }}"
                   class="px-3 py-1.5 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">

            <select wire:model.live="filterCategory" class="py-1.5 px-3 border rounded-md text-sm">
                <option value="">{{ __('admin.all_categories') }}</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="filterStatus" class="py-1.5 px-3 border rounded-md text-sm">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="published">{{ __('admin.published') }}</option>
                <option value="draft">{{ __('admin.draft') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>

        <div>
            <a href="{{ route('admin.products.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_product') }}</span>
            </a>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-xs overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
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
            <tbody class="divide-y divide-gray-200">
                @forelse($products as $prod)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$prod->primaryImage" :alt="$prod->name" class="w-10 h-10" />
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            <div class="flex items-center space-x-1.5 rtl:space-x-reverse">
                                <span>{{ $prod->name_en }}</span>
                                @if($prod->is_featured)
                                    <span class="text-amber-500 font-bold" title="{{ __('admin.featured') }}">★</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 font-mono">{{ $prod->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $prod->name_ar }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-600">
                            {{ $prod->sku ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $prod->category?->name ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left font-mono text-gray-900 font-medium">
                            {{ $prod->price !== null ? number_format($prod->price, 2) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <select wire:change="updateStatus({{ $prod->id }}, $event.target.value)"
                                    class="text-xs py-1 px-2 border rounded font-semibold {{ $prod->status === 'published' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : ($prod->status === 'draft' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-gray-100 text-gray-700 border-gray-300') }}">
                                <option value="draft" {{ $prod->status === 'draft' ? 'selected' : '' }}>{{ __('admin.draft') }}</option>
                                <option value="published" {{ $prod->status === 'published' ? 'selected' : '' }}>{{ __('admin.published') }}</option>
                                <option value="archived" {{ $prod->status === 'archived' ? 'selected' : '' }}>{{ __('admin.archived') }}</option>
                            </select>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.products.edit', $prod) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteProduct({{ $prod->id }})" wire:confirm="{{ __('admin.delete_product_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_products_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $products->links() }}
        </div>
    </div>
</div>
