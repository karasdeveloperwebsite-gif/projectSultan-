<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.categories') }}" class="hover:text-gray-800 transition">{{ __('admin.categories') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $isEditing ? __('admin.edit_category') : __('admin.create_category') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $isEditing ? __('admin.edit_category') : __('admin.create_category') }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $isEditing ? __('admin.edit_category_desc') : __('admin.create_category_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.categories') }}"
               class="px-3.5 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition inline-flex items-center gap-1">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- Section 1: Basic Information -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.category_name_en') }}</label>
                    <input type="text" wire:model="form.name_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.name_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.category_name_ar') }}</label>
                    <input type="text" wire:model="form.name_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.name_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.slug_en') }}</label>
                    <input type="text" wire:model="form.slug_en" dir="ltr" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.slug_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.slug_ar') }}</label>
                    <input type="text" wire:model="form.slug_ar" dir="rtl" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.slug_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.description_en') }}</label>
                    <textarea wire:model="form.description_en" rows="3" dir="ltr"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.description_ar') }}</label>
                    <textarea wire:model="form.description_ar" rows="3" dir="rtl"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Hierarchy & Status -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.relationships_and_collections') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.parent_category') }}</label>
                    <select wire:model="form.parent_id" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="">{{ __('admin.no_parent_root') }}</option>
                        @foreach($categories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @foreach($parent->children as $child)
                                @if(!$isEditing || $child->id !== $category->id)
                                    <option value="{{ $child->id }}">&nbsp;&nbsp;&mdash; {{ $child->name }}</option>
                                @endif
                            @endforeach
                        @endforeach
                    </select>
                    @error('form.parent_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="form.is_active" class="rounded border-gray-300 text-slate-900 focus:ring-slate-900 h-4 w-4">
                        <span class="ms-2 text-sm text-gray-700 font-medium">{{ __('admin.active') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 3: Reusable Media Upload Component (TASK 1) -->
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
            <a href="{{ route('admin.categories') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50 transition">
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
