<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.sliders') }}</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-base font-semibold text-gray-900">{{ __('admin.sliders') }}</h2>
            <p class="text-xs text-gray-500">{{ __('admin.create_slider_desc') }}</p>
        </div>

        <div>
            <a href="{{ route('admin.sliders.create') }}"
               class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-md shadow-xs transition inline-flex items-center gap-1.5">
                <span>{{ __('admin.add_slider') }}</span>
            </a>
        </div>
    </div>

    <!-- Sliders Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-xs overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.image') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($sliders as $slider)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$slider->primaryImage" :alt="$slider->title_en" class="w-16 h-10" />
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $slider->title_en ?: '—' }}
                            @if($slider->subtitle_en)
                                <div class="text-xs text-gray-400">{{ Str::limit($slider->subtitle_en, 40) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $slider->title_ar ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ $slider->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $slider->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-semibold transition {{ $slider->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $slider->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-slate-600 hover:text-slate-900">{{ __('admin.edit') }}</a>
                            <button wire:click="deleteSlider({{ $slider->id }})" wire:confirm="{{ __('admin.delete_slider_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_sliders_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $sliders->links() }}
        </div>
    </div>
</div>
