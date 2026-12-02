<div>
    <!-- Session Flash Notifications -->
    @if (session()->has('success'))
        <div wire:key="slider-flash-success" class="mb-5 p-4 rounded-xl bg-brand-sage-light border border-brand-sage text-brand-charcoal text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-brand-sage"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-brand-charcoal/60 hover:text-brand-charcoal text-sm leading-none">&times;</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div wire:key="slider-flash-error" class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700/70 hover:text-rose-900 text-sm leading-none">&times;</button>
        </div>
    @endif

    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ __('admin.sliders') }}</span>
    </nav>

    <!-- Top Action Bar & Filters -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="{{ __('admin.search') }}..."
                   class="admin-input">

            <select wire:model.live="filterPage" class="admin-input">
                <option value="">{{ __('admin.all_pages') }}</option>
                <optgroup label="{{ __('admin.core_pages_group') }}">
                    @foreach($groupedTargetPages['core'] ?? [] as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </optgroup>
                @if(!empty($groupedTargetPages['custom']))
                    <optgroup label="{{ __('admin.custom_pages_group') }}">
                        @foreach($groupedTargetPages['custom'] as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </optgroup>
                @endif
            </select>

            <select wire:model.live="filterStatus" class="admin-input">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="active">{{ __('admin.active') }}</option>
                <option value="inactive">{{ __('admin.disabled') }}</option>
            </select>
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
                    <th class="px-4 py-3">{{ __('admin.target_page') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($sliders as $slider)
                    <tr wire:key="slider-row-{{ $slider->id }}">
                        <td class="px-4 py-3">
                            <x-admin.media-thumbnail :media="$slider->primaryImage" :alt="$slider->title_en ?: $slider->title_ar" class="w-16 h-10 border-brand-sand" />
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-brand-sand/40 text-brand-charcoal border border-brand-sand">
                                <span>{{ $targetPages[$slider->page_key] ?? $slider->page_key }}</span>
                            </span>
                            <div class="text-[10px] font-mono text-brand-charcoal/50 mt-0.5">{{ $slider->page_key }}</div>
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $slider->title_en ?: '—' }}
                            @if($slider->description_en ?: $slider->subtitle_en)
                                <div class="text-xs text-brand-charcoal/50">{{ Str::limit($slider->description_en ?: $slider->subtitle_en, 45) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-brand-charcoal">
                            {{ $slider->title_ar ?: '—' }}
                            @if($slider->description_ar ?: $slider->subtitle_ar)
                                <div class="text-xs text-brand-charcoal/50">{{ Str::limit($slider->description_ar ?: $slider->subtitle_ar, 45) }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-brand-charcoal/80 font-mono text-xs whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <button type="button"
                                        wire:click="moveUp({{ $slider->id }})"
                                        class="px-1.5 py-0.5 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded text-xs font-bold transition"
                                        title="{{ __('admin.move_up') }}">&uarr;</button>
                                <span class="px-1.5 font-bold">{{ $slider->sort_order }}</span>
                                <button type="button"
                                        wire:click="moveDown({{ $slider->id }})"
                                        class="px-1.5 py-0.5 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded text-xs font-bold transition"
                                        title="{{ __('admin.move_down') }}">&darr;</button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    wire:click="toggleActive({{ $slider->id }})"
                                    class="text-xs px-2.5 py-0.5 rounded font-bold transition {{ $slider->is_active ? 'admin-badge-published' : 'admin-badge-draft' }}">
                                {{ $slider->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium whitespace-nowrap">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.edit') }}</a>
                            <button type="button"
                                    wire:click="deleteSlider({{ $slider->id }})"
                                    wire:confirm="{{ __('admin.delete_slider_confirm') }}"
                                    class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_sliders_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $sliders->links() }}
        </div>
    </div>
</div>
