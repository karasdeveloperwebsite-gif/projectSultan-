<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.categories') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_categories_placeholder') }}"
                   class="px-3 py-1.5 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">

            <select wire:model.live="filterParent" class="py-1.5 px-3 border rounded-md text-sm">
                <option value="">{{ __('admin.all_categories') }}</option>
                <option value="root">{{ __('admin.no_parent_root') }}</option>
                @foreach($parentCategories as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <a href="{{ route('admin.categories.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_category') }}</span>
            </a>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-xs overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.image') }}</th>
                    <th class="px-4 py-3 cursor-pointer" wire:click="sortBy('name_en')">
                        {{ __('admin.name_en') }}
                        @if($sortField === 'name_en') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3 cursor-pointer" wire:click="sortBy('name_ar')">
                        {{ __('admin.name_ar') }}
                        @if($sortField === 'name_ar') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3">{{ __('admin.parent_category') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.products_count') }}</th>
                    <th class="px-4 py-3 text-center cursor-pointer" wire:click="sortBy('sort_order')">
                        {{ __('admin.order') }}
                        @if($sortField === 'sort_order') <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                    </th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($categories as $cat)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$cat->primaryImage" :alt="$cat->name" class="w-10 h-10" />
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $cat->name_en }}
                            <div class="text-xs text-gray-400 font-mono">{{ $cat->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $cat->name_ar }}
                            <div class="text-xs text-gray-400 font-mono">{{ $cat->slug_ar }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $cat->parent?->name ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ $cat->products_count }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ $cat->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $cat->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-semibold transition {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $cat->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteCategory({{ $cat->id }})" wire:confirm="{{ __('admin.delete_category_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_categories_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $categories->links() }}
        </div>
    </div>
</div>
