<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.sliders') }}" class="hover:text-brand-copper transition">{{ __('admin.sliders') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ $isEditing ? __('admin.edit_slider') : __('admin.create_slider') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ $isEditing ? __('admin.edit_slider') : __('admin.create_slider') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ $isEditing ? __('admin.edit_slider_desc') : __('admin.create_slider_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.sliders') }}"
               class="px-3.5 py-1.5 border border-brand-sand rounded-lg text-xs font-bold text-brand-charcoal bg-white hover:bg-brand-ivory transition inline-flex items-center gap-1 shadow-xs">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: Target Page & Slide Content -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">
                        {{ __('admin.target_page') }} <span class="text-rose-600">*</span>
                    </label>
                    <select wire:model="form.page_key" class="admin-input mt-1 block w-full">
                        <optgroup label="{{ __('admin.core_pages_group') }}">
                            @foreach($groupedTargetPages['core'] ?? [] as $key => $label)
                                <option value="{{ $key }}">{{ $label }} ({{ $key }})</option>
                            @endforeach
                        </optgroup>
                        @if(!empty($groupedTargetPages['custom']))
                            <optgroup label="{{ __('admin.custom_pages_group') }}">
                                @foreach($groupedTargetPages['custom'] as $key => $label)
                                    <option value="{{ $key }}">{{ $label }} ({{ $key }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                    <p class="text-[11px] text-brand-charcoal/60 mt-1">{{ __('admin.target_page_hint') }}</p>
                    @error('form.page_key') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">
                        {{ __('admin.display_layout') }}
                    </label>
                    <select wire:model="form.display_layout" class="admin-input mt-1 block w-full">
                        @foreach(\App\Models\Slider::displayLayouts() as $layoutKey => $layoutLabel)
                            <option value="{{ $layoutKey }}">{{ $layoutLabel }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-brand-charcoal/60 mt-1">{{ __('admin.display_layout_hint') }}</p>
                    @error('form.display_layout') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.title_en') }}</label>
                    <input type="text" wire:model="form.title_en" dir="ltr"
                           class="admin-input mt-1 block w-full">
                    @error('form.title_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.title_ar') }}</label>
                    <input type="text" wire:model="form.title_ar" dir="rtl"
                           class="admin-input mt-1 block w-full">
                    @error('form.title_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.subtitle_en') }}</label>
                    <input type="text" wire:model="form.subtitle_en" dir="ltr"
                           class="admin-input mt-1 block w-full">
                    @error('form.subtitle_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.subtitle_ar') }}</label>
                    <input type="text" wire:model="form.subtitle_ar" dir="rtl"
                           class="admin-input mt-1 block w-full">
                    @error('form.subtitle_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.button_text_en') }}</label>
                    <input type="text" wire:model="form.button_text_en" dir="ltr"
                           class="admin-input mt-1 block w-full">
                    @error('form.button_text_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.button_text_ar') }}</label>
                    <input type="text" wire:model="form.button_text_ar" dir="rtl"
                           class="admin-input mt-1 block w-full">
                    @error('form.button_text_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.button_url') }}</label>
                    <input type="text" wire:model="form.button_url" placeholder="/fabrics/wool" dir="ltr"
                           class="admin-input mt-1 block w-full font-mono text-xs">
                    @error('form.button_url') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Visibility & Order -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.visibility_and_status') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" class="admin-input mt-1 block w-full">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-5">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="form.is_active" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper h-4 w-4">
                        <span class="ms-2 text-sm text-brand-charcoal font-bold">{{ __('admin.active') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 3: Reusable Media Upload Component -->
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

        <!-- Section 4: Page Actions -->
        <div class="flex items-center justify-between border-t border-brand-sand/60 pt-4">
            <a href="{{ route('admin.sliders') }}" class="px-4 py-2 border border-brand-sand rounded-lg text-sm text-brand-charcoal hover:bg-brand-ivory font-bold transition">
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
