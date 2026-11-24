<div>
    <div class="mb-6">
        <h2 class="text-base font-semibold text-gray-900">{{ __('admin.homepage_dynamic_sections') }}</h2>
        <p class="text-xs text-gray-500">{{ __('admin.homepage_sections_subtitle') }}</p>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.section_identifier') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en_col') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar_col') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($sections as $section)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-4 py-3 font-mono font-medium text-xs text-slate-800">
                            {{ $section->section_key }}
                        </td>
                        <td class="px-4 py-3 text-gray-900 font-medium">
                            {{ $section->title_en ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $section->title_ar ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $section->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-semibold transition {{ $section->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $section->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center text-xs font-mono text-gray-500">
                            {{ $section->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-1 rtl:space-x-reverse">
                            <button wire:click="moveUp({{ $section->id }})" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 rounded text-xs">&uarr; {{ __('admin.move_up') }}</button>
                            <button wire:click="moveDown({{ $section->id }})" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 rounded text-xs">&darr; {{ __('admin.move_down') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
