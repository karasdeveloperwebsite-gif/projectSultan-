<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.pages') }}" class="hover:text-gray-800 transition">{{ __('admin.pages') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $isEditing ? __('admin.edit_page') : __('admin.create_page') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $isEditing ? __('admin.edit_page') : __('admin.create_page') }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $isEditing ? __('admin.edit_page_desc') : __('admin.create_page_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.pages') }}"
               class="px-3.5 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition inline-flex items-center gap-1">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: Basic Information & Slugs -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.title_en') }} *</label>
                    <input type="text" wire:model="form.title_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.title_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.title_ar') }} *</label>
                    <input type="text" wire:model="form.title_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.title_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.slug_en') }} *</label>
                    <input type="text" wire:model="form.slug_en" dir="ltr" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.slug_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.slug_ar') }} *</label>
                    <input type="text" wire:model="form.slug_ar" dir="rtl" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.slug_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.publishing_status') }}</label>
                    <select wire:model="form.status" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="published">{{ __('admin.published') }}</option>
                        <option value="draft">{{ __('admin.draft') }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Page Body Content -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.content') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.content_en') }}</label>
                    <textarea wire:model="form.content_en" rows="8" dir="ltr"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-sans focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.content_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.content_ar') }}</label>
                    <textarea wire:model="form.content_ar" rows="8" dir="rtl"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-sans focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.content_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 3: Bilingual SEO Metadata -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.seo_metadata') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.meta_title_en') }}</label>
                    <input type="text" wire:model="form.meta_title_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.meta_title_ar') }}</label>
                    <input type="text" wire:model="form.meta_title_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.meta_description_en') }}</label>
                    <textarea wire:model="form.meta_description_en" rows="3" dir="ltr"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.meta_description_ar') }}</label>
                    <textarea wire:model="form.meta_description_ar" rows="3" dir="rtl"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                </div>
            </div>
        </div>

        <!-- Section 4: Page Actions -->
        <div class="flex items-center justify-between border-t border-gray-200 pt-4">
            <a href="{{ route('admin.pages') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50 transition">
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
