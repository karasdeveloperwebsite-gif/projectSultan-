<div>
    <!-- Session Flash Notifications -->
    @if (session()->has('success'))
        <div class="mb-5 p-4 rounded-xl bg-brand-sage-light border border-brand-sage text-brand-charcoal text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-brand-sage"></span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.categories') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_categories_placeholder') }}"
                   class="admin-input">

            <select wire:model.live="filterParent" class="admin-input">
                <option value="">{{ __('admin.all_categories') }}</option>
                <option value="root">{{ __('admin.no_parent_root') }}</option>
                @foreach($parentCategories as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <a href="{{ route('admin.categories.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_category') }}</span>
            </a>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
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
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($categories as $cat)
                    <tr>
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$cat->primaryImage" :alt="$cat->name" class="w-10 h-10 border-brand-sand" />
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $cat->name_en }}
                            <div class="text-xs text-brand-charcoal/50 font-mono">{{ $cat->slug_en }}</div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $cat->name_ar }}
                            <div class="text-xs text-brand-charcoal/50 font-mono">{{ $cat->slug_ar }}</div>
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal/80">
                            {{ $cat->parent?->name ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs">
                            {{ $cat->products_count }}
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs">
                            {{ $cat->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $cat->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-bold transition {{ $cat->is_active ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $cat->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteCategory({{ $cat->id }})" wire:confirm="{{ __('admin.delete_category_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_categories_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $categories->links() }}
        </div>
    </div>
</div>
