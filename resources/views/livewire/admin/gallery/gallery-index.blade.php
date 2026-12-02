<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.gallery') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.gallery') }}</h2>
            <p class="text-xs text-brand-charcoal/70">{{ __('admin.create_gallery_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.gallery.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_gallery_item') }}</span>
            </a>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($items as $item)
            <div class="admin-card overflow-hidden hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="aspect-video w-full bg-brand-sand/30 relative">
                        <x-admin.media-thumbnail :media="$item->primaryImage" :alt="$item->title_en" class="w-full h-full" rounded="rounded-none" />
                        <button wire:click="toggleActive({{ $item->id }})"
                                class="absolute top-2 right-2 rtl:right-auto rtl:left-2 text-[10px] px-2 py-0.5 rounded font-bold shadow-xs {{ $item->is_active ? 'bg-brand-sage text-white' : 'bg-brand-charcoal text-brand-sand' }}">
                            {{ $item->is_active ? __('admin.active') : __('admin.disabled') }}
                        </button>
                    </div>

                    <div class="p-3">
                        <div class="flex items-center justify-between gap-1">
                            <div class="font-bold text-sm text-brand-charcoal truncate">{{ $item->title_en ?: 'Untitled' }}</div>
                            @if($item->is_video)
                                <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase text-brand-copper bg-brand-copper/10 px-1.5 py-0.5 rounded shrink-0">
                                    <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    {{ $item->video_type ?? 'Video' }}
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-brand-charcoal/80 font-medium truncate">{{ $item->title_ar ?: 'بدون عنوان' }}</div>
                        @if($item->description_en)
                            <p class="text-xs text-brand-charcoal/60 mt-1 line-clamp-2">{{ $item->description_en }}</p>
                        @endif
                    </div>
                </div>

                <div class="px-3 py-2 bg-brand-sand/20 border-t border-brand-sand/60 flex items-center justify-between text-xs font-medium">
                    <span class="text-brand-charcoal/60 font-mono">{{ __('admin.order') }}: {{ $item->sort_order }}</span>
                    <div class="space-x-2 rtl:space-x-reverse">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                        <button wire:click="deleteItem({{ $item->id }})" wire:confirm="{{ __('admin.delete_gallery_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full admin-card p-8 text-center text-brand-charcoal/50 text-sm">
                {{ __('admin.no_gallery_found') }}
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>
</div>
