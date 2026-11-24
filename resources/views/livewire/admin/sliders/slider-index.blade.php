<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.sliders') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.sliders') }}</h2>
            <p class="text-xs text-brand-charcoal/70">{{ __('admin.create_slider_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.sliders.create') }}"
               class="admin-btn-primary shadow-xs">
                <span>{{ __('admin.add_slider') }}</span>
            </a>
        </div>
    </div>

    <!-- Sliders Table -->
    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.image') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($sliders as $slider)
                    <tr>
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$slider->primaryImage" :alt="$slider->title_en" class="w-16 h-10 border-brand-sand" />
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $slider->title_en ?: '—' }}
                            @if($slider->subtitle_en)
                                <div class="text-xs text-brand-charcoal/50">{{ Str::limit($slider->subtitle_en, 40) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $slider->title_ar ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs">
                            {{ $slider->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $slider->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-bold transition {{ $slider->is_active ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $slider->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteSlider({{ $slider->id }})" wire:confirm="{{ __('admin.delete_slider_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_sliders_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $sliders->links() }}
        </div>
    </div>
</div>
