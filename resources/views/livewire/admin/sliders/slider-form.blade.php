<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.sliders') }}" class="hover:text-gray-800 transition">{{ __('admin.sliders') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $isEditing ? __('admin.edit_slider') : __('admin.create_slider') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $isEditing ? __('admin.edit_slider') : __('admin.create_slider') }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $isEditing ? __('admin.edit_slider_desc') : __('admin.create_slider_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.sliders') }}"
               class="px-3.5 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition inline-flex items-center gap-1">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: Slide Content -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.title_en') }}</label>
                    <input type="text" wire:model="form.title_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.title_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.title_ar') }}</label>
                    <input type="text" wire:model="form.title_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.title_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.subtitle_en') }}</label>
                    <input type="text" wire:model="form.subtitle_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.subtitle_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.subtitle_ar') }}</label>
                    <input type="text" wire:model="form.subtitle_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.subtitle_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.button_text_en') }}</label>
                    <input type="text" wire:model="form.button_text_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.button_text_ar') }}</label>
                    <input type="text" wire:model="form.button_text_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.button_url') }}</label>
                    <input type="text" wire:model="form.button_url" placeholder="/fabrics/wool" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
            </div>
        </div>

        <!-- Section 2: Visibility & Order -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.visibility_and_status') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-5">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="form.is_active" class="rounded border-gray-300 text-slate-900 focus:ring-slate-900 h-4 w-4">
                        <span class="ms-2 text-sm text-gray-700 font-medium">{{ __('admin.active') }}</span>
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
        <div class="flex items-center justify-between border-t border-gray-200 pt-4">
            <a href="{{ route('admin.sliders') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50 transition">
                {{ __('admin.cancel') }}
            </a>

            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                <button type="button" wire:click="save(true)" wire:loading.attr="disabled"
                        class="px-4 py-2 border border-slate-900 text-slate-900 hover:bg-slate-100 rounded-md text-sm font-medium transition disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save_and_continue') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>

                <button type="submit" wire:loading.attr="disabled"
                        class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-md text-sm font-medium shadow-xs transition disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
