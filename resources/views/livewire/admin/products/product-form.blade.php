<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.products') }}" class="hover:text-brand-copper transition">{{ __('admin.products') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ $isEditing ? __('admin.edit_product') : __('admin.create_product') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ $isEditing ? __('admin.edit_product') : __('admin.create_product') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ $isEditing ? __('admin.edit_product_desc') : __('admin.create_product_desc') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.products') }}"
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
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.short_description_en') }}</label>
                    <textarea wire:model="form.short_description_en" rows="2" dir="ltr"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.short_description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.short_description_ar') }}</label>
                    <textarea wire:model="form.short_description_ar" rows="2" dir="rtl"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.short_description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_en') }}</label>
                    <textarea wire:model="form.description_en" rows="4" dir="ltr"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_ar') }}</label>
                    <textarea wire:model="form.description_ar" rows="4" dir="rtl"
                              class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Category & Collections Assignment -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.relationships_and_collections') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.category') }} *</label>
                    <select wire:model="form.category_id" class="admin-input mt-1 block w-full">
                        <option value="">{{ __('admin.select_category') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('form.category_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal mb-2">{{ __('admin.collections_optional') }}</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-3 border border-brand-sand rounded-lg bg-brand-ivory text-xs">
                        @foreach($collections as $col)
                            <label class="flex items-center space-x-2 rtl:space-x-reverse cursor-pointer">
                                <input type="checkbox" wire:model="form.collection_ids" value="{{ $col->id }}"
                                       class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                                <span class="text-brand-charcoal font-medium">{{ $col->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Verified product colors -->
        <div class="admin-card space-y-4 p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-sand/60 pb-3">
                <div>
                    <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.product_colors') }}</h2>
                    <p class="mt-1 text-xs text-brand-charcoal/70">{{ __('admin.product_colors_help') }}</p>
                </div>
                <a href="{{ route('admin.product-colors') }}" class="text-xs font-bold text-brand-copper hover:underline">{{ __('admin.manage_product_colors') }}</a>
            </div>
            @if($colors->isNotEmpty())
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach($colors as $color)
                        <label wire:key="product-color-{{ $color->id }}" class="flex min-h-12 cursor-pointer items-center gap-2 rounded-xl border border-brand-sand bg-brand-ivory/50 p-2.5 transition hover:border-brand-copper has-[:checked]:border-brand-copper has-[:checked]:bg-brand-copper/5">
                            <input type="checkbox" wire:model="form.color_ids" value="{{ $color->id }}" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                            <span class="h-6 w-6 shrink-0 rounded-full border border-black/10" style="background-color: {{ $color->hex }}"></span>
                            <span class="min-w-0 truncate text-xs font-semibold text-brand-charcoal">{{ $color->name }}</span>
                        </label>
                    @endforeach
                </div>
            @else
                <p class="rounded-xl border border-dashed border-brand-sand p-4 text-sm text-brand-charcoal/70">{{ __('admin.no_product_colors') }}</p>
            @endif
            @error('form.color_ids.*') <span class="block text-xs text-rose-600">{{ $message }}</span> @enderror
        </div>

        <!-- Section 3: Pricing & SKU -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.pricing_and_sku') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.price') }}</label>
                    <input type="number" step="0.01" wire:model="form.price" placeholder="0.00"
                           class="admin-input mt-1 block w-full font-mono">
                    @error('form.price') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.sku') }}</label>
                    <input type="text" wire:model="form.sku" placeholder="SLT-WOL-001" dir="ltr"
                           class="admin-input mt-1 block w-full font-mono text-xs">
                    @error('form.sku') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Section 4: Dynamic Product Features (TASK 4) -->
        <div class="admin-card p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-brand-sand/60 pb-2">
                <div>
                    <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.product_features') }}</h2>
                    <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.product_features_desc') }}</p>
                </div>
                <button type="button"
                        wire:click="addFeature"
                        class="admin-btn-primary shadow-xs text-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>{{ __('admin.add_feature') }}</span>
                </button>
            </div>

            @if(empty($form->features))
                <div class="p-6 text-center border-2 border-dashed border-brand-sand rounded-xl bg-brand-ivory/50">
                    <svg class="mx-auto h-8 w-8 text-brand-copper/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-xs text-brand-charcoal/70 max-w-md mx-auto">{{ __('admin.no_features_yet') }}</p>
                    <button type="button"
                            wire:click="addFeature"
                            class="mt-3 px-3 py-1.5 bg-white border border-brand-sand hover:border-brand-copper rounded-lg text-xs font-bold text-brand-charcoal transition shadow-xs">
                        {{ __('admin.add_feature') }}
                    </button>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($form->features as $index => $feature)
                        <div class="p-4 bg-brand-ivory rounded-xl border border-brand-sand relative group" wire:key="feature-{{ $index }}">
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-brand-sand/60">
                                <span class="text-xs font-bold text-brand-charcoal">#{{ $index + 1 }}</span>
                                <button type="button"
                                        wire:click="removeFeature({{ $index }})"
                                        class="text-rose-600 hover:text-rose-800 text-xs font-bold inline-flex items-center gap-1 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <span>{{ __('admin.remove_feature') }}</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-brand-charcoal/80 uppercase mb-1">{{ __('admin.feature_key_ar') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.key_ar"
                                           dir="rtl"
                                           placeholder="مثال: نوع النسيج"
                                           class="admin-input w-full text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-brand-charcoal/80 uppercase mb-1">{{ __('admin.feature_key_en') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.key_en"
                                           dir="ltr"
                                           placeholder="e.g. Fabric Type"
                                           class="admin-input w-full text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-brand-charcoal/80 uppercase mb-1">{{ __('admin.feature_value_ar') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.value_ar"
                                           dir="rtl"
                                           placeholder="مثال: 100% صوف إنجليزي فاخر"
                                           class="admin-input w-full text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-brand-charcoal/80 uppercase mb-1">{{ __('admin.feature_value_en') }}</label>
                                    <input type="text"
                                           wire:model="form.features.{{ $index }}.value_en"
                                           dir="ltr"
                                           placeholder="e.g. 100% English Super Wool"
                                           class="admin-input w-full text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-brand-charcoal/80 uppercase mb-1">{{ __('admin.sort_order') }}</label>
                                    <input type="number"
                                           wire:model="form.features.{{ $index }}.sort_order"
                                           class="admin-input w-full text-xs">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Section 5: Visibility & Status -->
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.visibility_and_status') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.publish_status') }} *</label>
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
                        <span class="ms-2 text-sm text-brand-charcoal font-bold">{{ __('admin.featured_fabric') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 6: Comprehensive Multi-Image Gallery Management -->
        <div class="bg-white p-6 rounded-xl border border-brand-sand/80 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-brand-sand/50 pb-4">
                <div>
                    <h3 class="text-sm font-bold text-brand-charcoal flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ __('admin.media_and_images') }} — صور ومعرض المنتج</span>
                    </h3>
                    <p class="text-xs text-brand-charcoal/70 mt-0.5">
                        يمكنك رفع صور متعددة للمنتج دفعة واحدة، تحديد الصورة الرئيسية، إعادة ترتيب الصور، وإضافة روابط خارجية.
                    </p>
                </div>

                @if(!empty($form->existing_media))
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-brand-sand/40 text-brand-charcoal">
                        {{ count($form->existing_media) }} {{ count($form->existing_media) === 1 ? 'صورة مرفوعة' : 'صور مرفوعة' }}
                    </span>
                @endif
            </div>

            <!-- Existing Images Grid -->
            @if(!empty($form->existing_media))
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-brand-charcoal uppercase tracking-wider">الصور الحالية للمنتج</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($form->existing_media as $index => $media)
                            <div class="relative group rounded-xl border-2 {{ $media['is_primary'] ? 'border-brand-copper bg-brand-copper/5 shadow-xs' : 'border-brand-sand/80 bg-brand-ivory/30' }} overflow-hidden p-2 transition flex flex-col justify-between">
                                <div class="aspect-square rounded-lg overflow-hidden bg-black/10 relative">
                                    <img src="{{ $media['url'] }}" alt="Product Image" class="w-full h-full object-cover">
                                    
                                    @if($media['is_primary'])
                                        <div class="absolute top-1.5 start-1.5 px-2 py-0.5 rounded-md text-[10px] font-black bg-brand-copper text-white shadow-xs flex items-center gap-1">
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span>الرئيسية</span>
                                        </div>
                                    @endif

                                    <div class="absolute top-1.5 end-1.5">
                                        <button type="button"
                                                wire:click="removeExistingMedia({{ $media['id'] }})"
                                                title="حذف هذه الصورة"
                                                class="w-6 h-6 rounded-md bg-rose-600/90 hover:bg-rose-700 text-white flex items-center justify-center transition shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-2.5 flex items-center justify-between gap-1 text-[11px]">
                                    @if(!$media['is_primary'])
                                        <button type="button"
                                                wire:click="setPrimaryMedia({{ $media['id'] }})"
                                                class="text-brand-copper hover:text-brand-copper-hover font-bold transition">
                                            تعيين كرئيسية
                                        </button>
                                    @else
                                        <span class="text-xs font-bold text-brand-copper">الصورة الأساسية</span>
                                    @endif

                                    <div class="flex items-center gap-0.5 text-brand-charcoal/60">
                                        @if($index > 0)
                                            <button type="button" wire:click="moveMediaUp({{ $index }})" title="تحريك للأمام" class="p-1 hover:text-brand-charcoal transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                        @endif
                                        @if($index < count($form->existing_media) - 1)
                                            <button type="button" wire:click="moveMediaDown({{ $index }})" title="تحريك للخلف" class="p-1 hover:text-brand-charcoal transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                @if(($media['source'] ?? '') === 'external')
                                    <div class="mt-2 pt-2 border-t border-brand-sand/50">
                                        <input type="url"
                                               wire:model.blur="form.existing_media.{{ $index }}.external_url"
                                               dir="ltr"
                                               placeholder="https://..."
                                               class="admin-input w-full text-[11px] font-mono py-1 px-2">
                                        @error("form.existing_media.{$index}.external_url")
                                            <span class="text-[10px] text-rose-600 block mt-0.5">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Multiple Files Upload Zone -->
            <div class="space-y-3">
                <label class="block text-xs font-bold text-brand-charcoal uppercase tracking-wider">
                    رفع صور جديدة (يمكنك تحديد عدة صور معًا)
                </label>
                
                <div class="relative border-2 border-dashed border-brand-sand hover:border-brand-copper rounded-xl p-6 text-center transition bg-brand-ivory/40 hover:bg-brand-ivory">
                    <input type="file"
                           wire:model="form.new_images"
                           multiple
                           accept="image/png,image/jpeg,image/webp,image/jpg"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                    <div class="space-y-2 pointer-events-none">
                        <div class="w-12 h-12 mx-auto rounded-full bg-brand-copper/10 text-brand-copper flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <div class="text-xs text-brand-charcoal">
                            <span class="font-bold text-brand-copper">اضغط لاختيار صور</span> أو اسحب الصور وأفلتها هنا
                        </div>
                        <p class="text-[11px] text-brand-charcoal/60">
                            يدعم PNG, JPG, WEBP حتى 8 ميجابايت لكل صورة. يمكنك تحديد صور متعددة في المرة الواحدة.
                        </p>
                    </div>
                </div>

                <div wire:loading wire:target="form.new_images" class="text-xs text-brand-copper font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>جارٍ معالجة ورفع الصور...</span>
                </div>

                @error('form.new_images') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
                @error('form.new_images.*') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>

            <!-- New Images Preview -->
            @if(!empty($form->new_images))
                <div class="space-y-3 pt-2">
                    <h4 class="text-xs font-bold text-brand-copper uppercase tracking-wider">
                        الصور المحددة للرفع حديثًا (معاينة قبل الحفظ)
                    </h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                        @foreach($form->new_images as $i => $newFile)
                            @if(is_object($newFile) && method_exists($newFile, 'temporaryUrl'))
                                <div class="relative rounded-xl border border-brand-copper/60 overflow-hidden bg-white shadow-xs p-1.5 flex flex-col justify-between">
                                    <div class="aspect-square rounded-lg overflow-hidden bg-black/5 relative">
                                        <img src="{{ $newFile->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                                        <button type="button"
                                                wire:click="removeNewImage({{ $i }})"
                                                class="absolute top-1 end-1 w-5 h-5 rounded-md bg-rose-600 text-white flex items-center justify-center text-xs shadow-xs hover:bg-rose-700 transition">
                                            &times;
                                        </button>
                                    </div>
                                    <span class="text-[10px] text-brand-charcoal/70 truncate mt-1 block text-center">
                                        {{ $newFile->getClientOriginalName() }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Multiple External CDN / URLs Option -->
            <div class="border-t border-brand-sand/50 pt-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-bold text-brand-charcoal">
                        {{ current_locale() === 'ar' ? 'روابط الصور الخارجية (اختياري)' : 'External Image URLs (Optional)' }}
                    </label>
                    <button type="button"
                            wire:click="addExternalUrl"
                            class="px-3 py-1.5 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition inline-flex items-center gap-1">
                        <span>+</span>
                        <span>{{ current_locale() === 'ar' ? 'إضافة رابط آخر' : 'Add Another URL' }}</span>
                    </button>
                </div>

                <div class="space-y-2.5">
                    @foreach($form->new_external_urls as $urlIdx => $extUrl)
                        <div class="space-y-1.5" wire:key="external-url-row-{{ $urlIdx }}">
                            <div class="flex items-center gap-2">
                                @if(!empty($extUrl) && filter_var(trim($extUrl), FILTER_VALIDATE_URL))
                                    <img src="{{ trim($extUrl) }}" alt="Preview" class="w-9 h-9 rounded-lg object-cover border border-brand-sand shrink-0 bg-brand-ivory">
                                @endif
                                <input type="url"
                                       wire:model.live.debounce.400ms="form.new_external_urls.{{ $urlIdx }}"
                                       dir="ltr"
                                       placeholder="https://images.unsplash.com/photo-..."
                                       class="admin-input text-xs font-mono flex-1">
                                <button type="button"
                                        wire:click="removeExternalUrl({{ $urlIdx }})"
                                        title="{{ __('admin.remove') }}"
                                        class="px-2.5 py-2 rounded-lg border border-brand-sand text-rose-600 hover:bg-rose-50 hover:border-rose-300 text-xs font-bold transition shrink-0">
                                    {{ __('admin.remove') }}
                                </button>
                            </div>
                            @error("form.new_external_urls.{$urlIdx}")
                                <span class="text-xs text-rose-600 block">{{ $message }}</span>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-brand-charcoal/60">
                    {{ current_locale() === 'ar' ? 'سيتم حفظ جميع الروابط الخارجية الصالحة وإدراجها في معرض صور المنتج عند النقر على حفظ.' : 'All valid external URLs will be saved and added to the product gallery on save.' }}
                </p>
            </div>
        </div>

        <!-- Section 7: Page Actions -->
        <div class="flex items-center justify-between border-t border-brand-sand/60 pt-4">
            <a href="{{ route('admin.products') }}" class="px-4 py-2 border border-brand-sand rounded-lg text-sm text-brand-charcoal hover:bg-brand-ivory font-bold transition">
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
