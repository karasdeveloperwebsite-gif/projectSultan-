<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.collections') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_collections_placeholder') }}"
                   class="px-3 py-1.5 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">

            <select wire:model.live="filterStatus" class="py-1.5 px-3 border rounded-md text-sm">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="published">{{ __('admin.published') }}</option>
                <option value="draft">{{ __('admin.draft') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>

        <div>
            <a href="{{ route('admin.collections.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_collection') }}</span>
            </a>
        </div>
    </div>

    <!-- Collections Table -->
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
            <tbody class="divide-y divide-gray-200">
                @forelse($collections as $col)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$col->primaryImage" :alt="$col->name" class="w-10 h-10" />
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $col->name_en }}
                            <div class="text-xs text-gray-400 font-mono">{{ $col->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $col->name_ar }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ $col->products_count }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ $col->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleFeatured({{ $col->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-semibold transition {{ $col->is_featured ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-500' }}">
                                {{ $col->is_featured ? __('admin.featured') : __('admin.not_featured') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $col->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                {{ $col->status === 'published' ? __('admin.published') : ($col->status === 'draft' ? __('admin.draft') : __('admin.archived')) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.collections.edit', $col) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteCollection({{ $col->id }})" wire:confirm="{{ __('admin.delete_collection_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_collections_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $collections->links() }}
        </div>
    </div>
</div>
