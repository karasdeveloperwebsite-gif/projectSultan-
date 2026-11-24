<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.gallery') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-semibold text-gray-900">{{ __('admin.gallery') }}</h2>
            <p class="text-xs text-gray-500">{{ __('admin.create_gallery_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.gallery.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_gallery_item') }}</span>
            </a>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($items as $item)
            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-xs hover:shadow transition flex flex-col justify-between">
                <div>
                    <div class="aspect-video w-full bg-gray-100 relative">
                        <x-admin.media-thumbnail :media="$item->primaryImage" :alt="$item->title_en" class="w-full h-full" rounded="rounded-none" />
                        <button wire:click="toggleActive({{ $item->id }})"
                                class="absolute top-2 right-2 rtl:right-auto rtl:left-2 text-[10px] px-2 py-0.5 rounded font-bold shadow-xs {{ $item->is_active ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-200' }}">
                            {{ $item->is_active ? __('admin.active') : __('admin.disabled') }}
                        </button>
                    </div>

                    <div class="p-3">
                        <div class="font-semibold text-sm text-gray-900 truncate">{{ $item->title_en ?: 'Untitled' }}</div>
                        <div class="text-xs text-gray-700 font-medium truncate">{{ $item->title_ar ?: 'بدون عنوان' }}</div>
                        @if($item->description_en)
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $item->description_en }}</p>
                        @endif
                    </div>
                </div>

                <div class="px-3 py-2 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-xs font-medium">
                    <span class="text-gray-400 font-mono">{{ __('admin.order') }}: {{ $item->sort_order }}</span>
                    <div class="space-x-2 rtl:space-x-reverse">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                        <button wire:click="deleteItem({{ $item->id }})" wire:confirm="{{ __('admin.delete_gallery_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-lg border text-center text-gray-400 text-sm">
                {{ __('admin.no_gallery_found') }}
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>
</div>
