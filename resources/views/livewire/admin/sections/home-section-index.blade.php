<div>
    <div class="mb-6">
        <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.homepage_dynamic_sections') }}</h2>
        <p class="text-xs text-brand-charcoal/70">{{ __('admin.homepage_sections_subtitle') }}</p>
    </div>

    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.section_identifier') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en_col') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar_col') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @foreach($sections as $section)
                    <tr>
                        <td class="px-4 py-3 font-mono font-bold text-xs text-brand-charcoal">
                            {{ $section->section_key }}
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal font-semibold">
                            {{ $section->title_en ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal font-semibold">
                            {{ $section->title_ar ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="toggleActive({{ $section->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-bold transition {{ $section->is_active ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $section->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center text-xs font-mono text-brand-charcoal/70">
                            {{ $section->sort_order }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-1 rtl:space-x-reverse">
                            <button wire:click="moveUp({{ $section->id }})" class="px-2 py-1 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded text-xs font-bold transition">&uarr; {{ __('admin.move_up') }}</button>
                            <button wire:click="moveDown({{ $section->id }})" class="px-2 py-1 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded text-xs font-bold transition">&darr; {{ __('admin.move_down') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
