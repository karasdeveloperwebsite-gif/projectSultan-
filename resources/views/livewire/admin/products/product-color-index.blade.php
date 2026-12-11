<div class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-copper">{{ __('admin.products') }}</p>
            <h1 class="mt-1 text-2xl font-bold text-brand-charcoal">{{ __('admin.product_colors') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-brand-charcoal/70">{{ __('admin.product_colors_help') }}</p>
        </div>
        <a href="{{ route('admin.products') }}" class="inline-flex min-h-10 items-center rounded-lg border border-brand-sand px-4 text-sm font-semibold text-brand-charcoal hover:bg-brand-ivory">{{ __('admin.back_to_products') }}</a>
    </header>

    @if(session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(20rem,0.8fr)]">
        <form wire:submit="save" class="admin-card space-y-4 p-6">
            <h2 class="border-b border-brand-sand/60 pb-3 text-sm font-bold text-brand-charcoal">{{ $editingId ? __('admin.edit_product_color') : __('admin.add_product_color') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-xs font-semibold text-brand-charcoal">{{ __('admin.name_ar') }}
                    <input wire:model="name_ar" class="admin-input mt-1 w-full" maxlength="100" dir="rtl">
                    @error('name_ar')<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-xs font-semibold text-brand-charcoal">{{ __('admin.name_en') }}
                    <input wire:model="name_en" class="admin-input mt-1 w-full" maxlength="100" dir="ltr">
                    @error('name_en')<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                </label>
            </div>
            <div class="grid items-end gap-4 sm:grid-cols-3">
                <label class="text-xs font-semibold text-brand-charcoal">{{ __('admin.color_hex') }}
                    <span class="mt-1 flex min-h-10 items-center gap-2 rounded-lg border border-brand-sand bg-white px-2">
                        <input type="color" wire:model.live="hex" class="h-7 w-9 cursor-pointer border-0 bg-transparent p-0">
                        <input wire:model="hex" class="min-w-0 flex-1 border-0 bg-transparent font-mono text-sm" dir="ltr" maxlength="7">
                    </span>
                    @error('hex')<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="text-xs font-semibold text-brand-charcoal">{{ __('admin.sort_order') }}
                    <input type="number" wire:model="sort_order" min="0" class="admin-input mt-1 w-full">
                    @error('sort_order')<span class="mt-1 block text-rose-600">{{ $message }}</span>@enderror
                </label>
                <label class="flex min-h-10 items-center gap-2 text-sm font-semibold text-brand-charcoal">
                    <input type="checkbox" wire:model="is_active" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                    {{ __('admin.active') }}
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-brand-sand/60 pt-4">
                @if($editingId)<button type="button" wire:click="resetForm" class="inline-flex min-h-10 items-center rounded-lg border border-brand-sand px-4 text-sm font-semibold text-brand-charcoal hover:bg-brand-ivory">{{ __('admin.cancel') }}</button>@endif
                <button type="submit" class="admin-btn-primary">{{ __('admin.save') }}</button>
            </div>
        </form>

        <section class="admin-card overflow-hidden">
            <div class="border-b border-brand-sand/60 px-5 py-4">
                <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.product_colors') }}</h2>
                @error('color')<p role="alert" class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <ul class="divide-y divide-brand-sand/60">
                @forelse($colors as $color)
                    <li wire:key="color-{{ $color->id }}" class="flex items-center gap-3 px-5 py-3 {{ $color->is_active ? '' : 'opacity-60' }}">
                        <span class="h-8 w-8 shrink-0 rounded-full border border-black/10" style="background-color: {{ $color->hex }}" aria-hidden="true"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-brand-charcoal">{{ $color->name_ar }} <span class="font-normal text-brand-charcoal/60">/ {{ $color->name_en }}</span></p>
                            <p class="font-mono text-[11px] text-brand-charcoal/60">{{ $color->hex }} · {{ $color->products_count }} {{ __('admin.products') }}</p>
                        </div>
                        <button type="button" wire:click="toggleActive({{ $color->id }})" class="min-h-10 rounded-lg px-2 text-xs font-semibold text-brand-copper hover:bg-brand-ivory" aria-label="{{ $color->is_active ? __('admin.deactivate') : __('admin.activate') }} {{ $color->name_en }}">{{ $color->is_active ? __('admin.active') : __('admin.inactive') }}</button>
                        <button type="button" wire:click="edit({{ $color->id }})" class="min-h-10 rounded-lg px-2 text-xs font-bold text-brand-charcoal hover:bg-brand-ivory">{{ __('admin.edit') }}</button>
                        @if($color->products_count === 0)
                            <button type="button" wire:click="delete({{ $color->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" class="min-h-10 rounded-lg px-2 text-xs font-bold text-rose-700 hover:bg-rose-50">{{ __('admin.delete') }}</button>
                        @endif
                    </li>
                @empty
                    <li class="p-8 text-center text-sm text-brand-charcoal/65">{{ __('admin.no_product_colors') }}</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
