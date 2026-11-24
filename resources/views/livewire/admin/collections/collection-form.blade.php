<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.collections') }}" class="hover:text-brand-copper transition">{{ __('admin.collections') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ $isEditing ? __('admin.edit_collection') : __('admin.create_collection') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ $isEditing ? __('admin.edit_collection') : __('admin.create_collection') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ $isEditing ? __('admin.edit_collection_desc') : __('admin.create_collection_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.collections') }}"
               class="px-3.5 py-1.5 border border-brand-sand rounded-lg text-xs font-bold text-brand-charcoal bg-white hover:bg-brand-ivory transition inline-flex items-center gap-1 shadow-xs">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: Basic Information -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.name_en') }} *</label>
                    <input type="text" wire:model="form.name_en" dir="ltr"
                           class="admin-input mt-1 block w-full">
                    @error('form.name_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.name_ar') }} *</label>
                    <input type="text" wire:model="form.name_ar" dir="rtl"
                           class="admin-input mt-1 block w-full">
                    @error('form.name_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.slug_en') }} *</label>
                    <input type="text" wire:model="form.slug_en" dir="ltr" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="admin-input mt-1 block w-full font-mono text-xs">
                    @error('form.slug_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.slug_ar') }} *</label>
                    <input type="text" wire:model="form.slug_ar" dir="rtl" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="admin-input mt-1 block w-full font-mono text-xs">
                    @error('form.slug_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_en') }}</label>
                    <textarea wire:model="form.description_en" rows="3" dir="ltr"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_ar') }}</label>
                    <textarea wire:model="form.description_ar" rows="3" dir="rtl"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Visibility & Status -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.visibility_and_status') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.status') }} *</label>
                    <select wire:model="form.status" class="admin-input mt-1 block w-full">
                        <option value="draft">{{ __('admin.draft') }}</option>
                        <option value="published">{{ __('admin.published') }}</option>
                        <option value="archived">{{ __('admin.archived') }}</option>
                    </select>
                    @error('form.status') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" class="admin-input mt-1 block w-full">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-5">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="form.is_featured" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper h-4 w-4">
                        <span class="ms-2 text-sm text-brand-charcoal font-bold">{{ __('admin.featured') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 3: Product Assignment -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.assign_products') }}</h2>

            <div class="max-h-60 overflow-y-auto p-4 border border-brand-sand rounded-lg bg-brand-ivory text-xs grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($products as $prod)
                    <label class="flex items-center space-x-2 rtl:space-x-reverse cursor-pointer p-2 bg-white rounded-lg border border-brand-sand/80 hover:border-brand-copper transition">
                        <input type="checkbox" wire:model="form.product_ids" value="{{ $prod->id }}"
                               class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                        <span class="truncate text-brand-charcoal font-medium">{{ $prod->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Section 4: Reusable Media Upload Component -->
        <x-media-upload
            source-model="form.image_source"
            file-model="form.image_file"
            url-model="form.image_url"
            remove-model="form.remove_image"
            :source="$form->image_source"
            :file="$form->image_file"
            :url="$form->image_url"
            :existing-url="$form->existing_image_url"
            :is-removing="$form->remove_image"
            :title="__('admin.media_and_images')"
        />

        <!-- Section 5: Page Actions -->
        <div class="flex items-center justify-between border-t border-brand-sand/60 pt-4">
            <a href="{{ route('admin.collections') }}" class="px-4 py-2 border border-brand-sand rounded-lg text-sm text-brand-charcoal hover:bg-brand-ivory font-bold transition">
                {{ __('admin.cancel') }}
            </a>

            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                <button type="button" wire:click="save(true)" wire:loading.attr="disabled"
                        class="px-4 py-2 border border-brand-copper text-brand-copper hover:bg-brand-copper/10 rounded-lg text-sm font-bold transition disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save_and_continue') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>

                <button type="submit" wire:loading.attr="disabled"
                        class="admin-btn-primary shadow-xs">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
