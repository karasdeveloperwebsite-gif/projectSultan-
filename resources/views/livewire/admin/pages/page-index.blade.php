<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.pages') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.pages') }}</h2>
            <p class="text-xs text-brand-charcoal/70">{{ __('admin.create_page_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.pages.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_page') }}</span>
            </a>
        </div>
    </div>

    <!-- Pages Table -->
    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.title_en') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar') }}</th>
                    <th class="px-4 py-3">{{ __('admin.slug_en') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($pages as $page)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $page->title_en }}
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $page->title_ar }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-brand-charcoal/60">
                            /pages/{{ $page->slug_en }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-bold {{ $page->status === 'published' ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $page->status === 'published' ? __('admin.published') : __('admin.draft') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button wire:click="deletePage({{ $page->id }})" wire:confirm="{{ __('admin.delete_page_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_pages_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $pages->links() }}
        </div>
    </div>
</div>
