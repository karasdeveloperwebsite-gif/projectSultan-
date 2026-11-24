<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.products') }}" class="hover:text-gray-800 transition">{{ __('admin.products') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ $isEditing ? __('admin.edit_product') : __('admin.create_product') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $isEditing ? __('admin.edit_product') : __('admin.create_product') }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">{{ $isEditing ? __('admin.edit_product_desc') : __('admin.create_product_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.products') }}"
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
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.name_en') }} *</label>
                    <input type="text" wire:model="form.name_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.name_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.name_ar') }} *</label>
                    <input type="text" wire:model="form.name_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.name_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.short_description_en') }}</label>
                    <textarea wire:model="form.short_description_en" rows="2" dir="ltr"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.short_description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.short_description_ar') }}</label>
                    <textarea wire:model="form.short_description_ar" rows="2" dir="rtl"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.short_description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.description_en') }}</label>
                    <textarea wire:model="form.description_en" rows="4" dir="ltr"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.description_ar') }}</label>
                    <textarea wire:model="form.description_ar" rows="4" dir="rtl"
                              class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                    @error('form.description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Category & Collections Assignment -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.relationships_and_collections') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.category') }} *</label>
                    <select wire:model="form.category_id" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="">{{ __('admin.select_category') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('form.category_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700 mb-2">{{ __('admin.collections_optional') }}</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-3 border rounded-md bg-gray-50 text-xs">
                        @foreach($collections as $col)
                            <label class="flex items-center space-x-2 rtl:space-x-reverse cursor-pointer">
                                <input type="checkbox" wire:model="form.collection_ids" value="{{ $col->id }}"
                                       class="rounded border-gray-300 text-slate-900 focus:ring-slate-900">
                                <span class="text-gray-800">{{ $col->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Pricing & SKU -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.pricing_and_sku') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.price') }}</label>
                    <input type="number" step="0.01" wire:model="form.price" placeholder="0.00"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.price') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.sku') }}</label>
                    <input type="text" wire:model="form.sku" placeholder="SLT-WOL-001" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border rounded-md text-sm font-mono text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.sku') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 4: Dynamic Product Features (TASK 4) -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">{{ __('admin.product_features') }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.product_features_desc') }}</p>
                </div>
                <button type="button"
                        wire:click="addFeature"
                        class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-md text-xs font-medium transition inline-flex items-center gap-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>{{ __('admin.add_feature') }}</span>
                </button>
            </div>

            @if(empty($form->features))
                <div class="p-6 text-center border-2 border-dashed border-gray-200 rounded-lg bg-gray-50/50">
                    <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">{{ __('admin.no_features_yet') }}</p>
                    <button type="button"
                            wire:click="addFeature"
                            class="mt-3 px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-50 rounded-md text-xs font-medium text-gray-700 transition">
                        {{ __('admin.add_feature') }}
                    </button>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($form->features as $index => $feature)
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 relative group" wire:key="feature-{{ $index }}">
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-200">
                                <span class="text-xs font-bold text-gray-700">#{{ $index + 1 }}</span>
                                <button type="button"
                                        wire:click="removeFeature({{ $index }})"
                                        class="text-rose-600 hover:text-rose-800 text-xs font-medium inline-flex items-center gap-1 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <span>{{ __('admin.remove_feature') }}</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-600 uppercase mb-1">{{ __('admin.feature_key_ar') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.key_ar"
                                           dir="rtl"
                                           placeholder="مثال: نوع النسيج"
                                           class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-600 uppercase mb-1">{{ __('admin.feature_key_en') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.key_en"
                                           dir="ltr"
                                           placeholder="e.g. Fabric Type"
                                           class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-600 uppercase mb-1">{{ __('admin.feature_value_ar') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.value_ar"
                                           dir="rtl"
                                           placeholder="مثال: 100% صوف إنجليزي فاخر"
                                           class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-600 uppercase mb-1">{{ __('admin.feature_value_en') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.value_en"
                                           dir="ltr"
                                           placeholder="e.g. 100% English Super Wool"
                                           class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-600 uppercase mb-1">{{ __('admin.sort_order') }}</label>
                                    <input type="number"
                                           wire:model="form.features.{{ $index }}.sort_order"
                                           class="w-full px-2.5 py-1.5 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-slate-900">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Section 5: Visibility & Status -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2">{{ __('admin.visibility_and_status') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.publish_status') }} *</label>
                    <select wire:model="form.status" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="draft">{{ __('admin.draft') }}</option>
                        <option value="published">{{ __('admin.published') }}</option>
                        <option value="archived">{{ __('admin.archived') }}</option>
                    </select>
                    @error('form.status') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-700">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" class="mt-1 block w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-5">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="form.is_featured" class="rounded border-gray-300 text-amber-500 focus:ring-amber-500 h-4 w-4">
                        <span class="ms-2 text-sm text-gray-700 font-medium">{{ __('admin.featured_fabric') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 6: Reusable Media Upload Component (TASK 1) -->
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

        <!-- Section 7: Page Actions -->
        <div class="flex items-center justify-between border-t border-gray-200 pt-4">
            <a href="{{ route('admin.products') }}" class="px-4 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50 transition">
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
