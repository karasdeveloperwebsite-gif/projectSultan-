<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.pages') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-semibold text-gray-900">{{ __('admin.pages') }}</h2>
            <p class="text-xs text-gray-500">{{ __('admin.create_page_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.pages.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_page') }}</span>
            </a>
        </div>
    </div>

    <!-- Pages Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-xs overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.title_en') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar') }}</th>
                    <th class="px-4 py-3">{{ __('admin.slug_en') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pages as $page)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $page->title_en }}
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $page->title_ar }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">
                            /pages/{{ $page->slug_en }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $page->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                {{ $page->status === 'published' ? __('admin.published') : __('admin.draft') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                            <button wire:click="deletePage({{ $page->id }})" wire:confirm="{{ __('admin.delete_page_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_pages_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $pages->links() }}
        </div>
    </div>
</div>
