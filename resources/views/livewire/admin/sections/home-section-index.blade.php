<div class="space-y-6">
    {{-- Top Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl border border-brand-sand shadow-2xs">
        <div>
            <h2 class="text-lg font-black text-brand-charcoal">{{ __('admin.homepage_dynamic_sections') }}</h2>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.homepage_sections_subtitle') }}</p>
        </div>

        <button type="button"
                wire:click="openCreateModal"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-brand-copper hover:bg-brand-copper-hover transition shadow-2xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('admin.add_new_section') }}</span>
        </button>
    </div>

    {{-- Flash Notifications --}}
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-brand-sage/15 border border-brand-sage text-brand-charcoal text-xs font-bold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-brand-charcoal/60 hover:text-brand-charcoal">&times;</button>
        </div>
    @endif

    {{-- Sections Table --}}
    <div class="admin-table-container bg-white rounded-2xl border border-brand-sand overflow-hidden shadow-2xs">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="bg-brand-ivory text-xs uppercase tracking-wider text-brand-charcoal/70 text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3 text-center w-16">{{ __('admin.order') }}</th>
                    <th class="px-4 py-3">{{ __('admin.section_type') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_ar_col') }}</th>
                    <th class="px-4 py-3">{{ __('admin.title_en_col') }}</th>
                    <th class="px-4 py-3 font-mono text-xs">{{ __('admin.section_identifier') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($sections as $section)
                    <tr class="hover:bg-brand-ivory/50 transition">
                        <td class="px-4 py-3 text-center font-mono font-bold text-xs text-brand-charcoal">
                            {{ $section->sort_order }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-brand-sand/40 text-brand-charcoal border border-brand-sand">
                                <span>{{ __('admin.type_' . $section->type) }}</span>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal font-semibold">
                            {{ $section->title_ar ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal font-semibold">
                            {{ $section->title_en ?: '—' }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-brand-charcoal/70">
                            {{ $section->section_key }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button"
                                    wire:click="toggleActive({{ $section->id }})"
                                    class="text-xs px-2.5 py-1 rounded-full font-bold transition {{ $section->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                {{ $section->is_active ? __('admin.active') : __('admin.disabled') }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-1 rtl:space-x-reverse whitespace-nowrap">
                            <button type="button"
                                    wire:click="openEditModal({{ $section->id }})"
                                    class="px-2.5 py-1 bg-brand-ivory hover:bg-brand-sand text-brand-copper border border-brand-sand rounded-lg text-xs font-bold transition">
                                {{ __('admin.edit') }}
                            </button>
                            <button type="button"
                                    wire:click="moveUp({{ $section->id }})"
                                    class="px-2 py-1 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded-lg text-xs font-bold transition"
                                    title="{{ __('admin.move_up') }}">&uarr;</button>
                            <button type="button"
                                    wire:click="moveDown({{ $section->id }})"
                                    class="px-2 py-1 bg-brand-sand/30 hover:bg-brand-sand/60 text-brand-charcoal rounded-lg text-xs font-bold transition"
                                    title="{{ __('admin.move_down') }}">&darr;</button>
                            <button type="button"
                                    wire:click="confirmDelete({{ $section->id }})"
                                    class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold transition">
                                {{ __('admin.delete') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-xs text-brand-charcoal/60">
                            {{ __('admin.no_sections_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Create / Edit Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl border border-brand-sand shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden">
                {{-- Modal Header --}}
                <div class="p-6 border-b border-brand-sand/60 flex items-center justify-between bg-brand-ivory">
                    <h3 class="text-base font-black text-brand-charcoal">
                        {{ $editingSectionId ? __('admin.edit_section') : __('admin.add_new_section') }}
                    </h3>
                    <button type="button" wire:click="closeModal" class="text-brand-charcoal/60 hover:text-brand-charcoal text-lg font-bold">
                        &times;
                    </button>
                </div>

                {{-- Modal Form Body --}}
                <form wire:submit="save" class="p-6 overflow-y-auto space-y-6 flex-1">
                    {{-- Section Type Selector --}}
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-brand-charcoal">
                            {{ __('admin.section_type') }} <span class="text-brand-copper">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            @php
                                $types = [
                                    'hero_slider' => __('admin.type_hero_slider'),
                                    'brand_story' => __('admin.type_brand_story'),
                                    'featured_collections' => __('admin.type_featured_collections'),
                                    'featured_products' => __('admin.type_featured_products'),
                                    'latest_products' => __('admin.type_latest_products'),
                                    'categories' => __('admin.type_categories'),
                                    'gallery' => __('admin.type_gallery'),
                                    'custom_content' => __('admin.type_custom_content'),
                                ];
                            @endphp
                            @foreach($types as $k => $label)
                                <label class="border rounded-xl p-3 cursor-pointer transition flex flex-col justify-between text-xs font-bold {{ $type === $k ? 'border-brand-copper bg-brand-copper/10 text-brand-copper' : 'border-brand-sand bg-white text-brand-charcoal hover:bg-brand-ivory' }}">
                                    <input type="radio" wire:model.live="type" value="{{ $k }}" class="sr-only">
                                    <span>{{ $label }}</span>
                                    <span class="text-[10px] opacity-60 font-mono mt-1">{{ $k }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('type') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Identification & Titles --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-brand-sand/50">
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                {{ __('admin.section_key') }} <span class="text-brand-copper">*</span>
                            </label>
                            <input type="text"
                                   wire:model="section_key"
                                   class="w-full text-xs font-mono rounded-xl border border-brand-sand px-3 py-2 bg-brand-ivory/50 text-brand-charcoal focus:bg-white focus:border-brand-copper">
                            @error('section_key') <p class="text-[11px] text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                {{ __('admin.title_ar_col') }} <span class="text-brand-copper">*</span>
                            </label>
                            <input type="text"
                                   wire:model="title_ar"
                                   class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal focus:border-brand-copper"
                                   placeholder="مثال: أحدث الأقمشة المختارة">
                            @error('title_ar') <p class="text-[11px] text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                {{ __('admin.title_en_col') }} <span class="text-brand-copper">*</span>
                            </label>
                            <input type="text"
                                   wire:model="title_en"
                                   class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal focus:border-brand-copper"
                                   placeholder="e.g. Featured Royal Fabrics">
                            @error('title_en') <p class="text-[11px] text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Subtitles --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                العنوان الفرعي (العربية)
                            </label>
                            <input type="text"
                                   wire:model="subtitle_ar"
                                   class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal focus:border-brand-copper">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                Subtitle (English)
                            </label>
                            <input type="text"
                                   wire:model="subtitle_en"
                                   class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal focus:border-brand-copper">
                        </div>
                    </div>

                    {{-- Dynamic Configuration Fields Depending on Type --}}
                    @if(in_array($type, ['featured_products', 'latest_products']))
                        <div class="p-4 rounded-2xl bg-brand-ivory/60 border border-brand-sand space-y-4">
                            <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider">إعدادات عرض الأقمشة والمنتجات</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.items_count') }}</label>
                                    <input type="number" wire:model="limit" min="1" max="24" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.filter_by_category') }}</label>
                                    <select wire:model="category_id" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="">{{ __('admin.all_categories') }}</option>
                                        @foreach($categories as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.sort_direction') }}</label>
                                    <select wire:model="sort_by" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="newest">الأحدث أولاً (Newest)</option>
                                        <option value="featured">المميز أولاً (Featured)</option>
                                        <option value="price_asc">السعر من الأقل للأعلى</option>
                                        <option value="price_desc">السعر من الأعلى للأقل</option>
                                        <option value="ordered">الترتيب الافتراضي</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(in_array($type, ['featured_collections', 'categories', 'gallery']))
                        <div class="p-4 rounded-2xl bg-brand-ivory/60 border border-brand-sand space-y-4">
                            <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider">إعدادات العرض والأعمدة</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.items_count') }}</label>
                                    <input type="number" wire:model="limit" min="1" max="24" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.columns_count') }}</label>
                                    <select wire:model="columns" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="2">2 أعمدة</option>
                                        <option value="3">3 أعمدة</option>
                                        <option value="4">4 أعمدة</option>
                                        <option value="6">6 أعمدة (للمعرض)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(in_array($type, ['brand_story', 'custom_content']))
                        <div class="p-4 rounded-2xl bg-brand-ivory/60 border border-brand-sand space-y-4">
                            <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider">المحتوى والتصميم المخصص</h4>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">المحتوى النصي (العربية)</label>
                                    <textarea wire:model="content_ar" rows="3" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">Content (English)</label>
                                    <textarea wire:model="content_en" rows="3" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2"></textarea>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">رابط الصورة (Image URL)</label>
                                    <input type="text" wire:model="image_url" placeholder="https://..." class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.bg_style') }}</label>
                                    <select wire:model="background_style" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="light_ivory">{{ __('admin.bg_light_ivory') }}</option>
                                        <option value="warm_sand">{{ __('admin.bg_warm_sand') }}</option>
                                        <option value="charcoal_dark">{{ __('admin.bg_charcoal_dark') }}</option>
                                        <option value="white">{{ __('admin.bg_white') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.layout_style') }}</label>
                                    <select wire:model="layout" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="split_right">صورة يمين / نص يسار</option>
                                        <option value="split_left">صورة يسار / نص يمين</option>
                                        <option value="centered">محتوى متوسط (Centered)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">نص الزر (AR)</label>
                                    <input type="text" wire:model="button_text_ar" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">Button Text (EN)</label>
                                    <input type="text" wire:model="button_text_en" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">رابط الزر (URL)</label>
                                    <input type="text" wire:model="button_url" placeholder="/products" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($type === 'hero_slider')
                        <div class="p-4 rounded-2xl bg-brand-ivory/60 border border-brand-sand space-y-4">
                            <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider">إعدادات شريط البانر والسلايدر</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center gap-2 pt-2">
                                    <input type="checkbox" id="autoplay_cb" wire:model="autoplay" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                                    <label for="autoplay_cb" class="text-xs font-bold text-brand-charcoal cursor-pointer">تشغيل تلقائي للشرائح (Autoplay)</label>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">مدة الانتقال (بالمللي ثانية)</label>
                                    <input type="number" wire:model="interval_ms" min="1000" max="20000" step="500" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Visibility & Order --}}
                    <div class="pt-4 border-t border-brand-sand/50 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="is_active_cb" wire:model="is_active" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                            <label for="is_active_cb" class="text-xs font-bold text-brand-charcoal cursor-pointer">
                                تفعيل وظهور القسم في الصفحة الرئيسية (Active)
                            </label>
                        </div>

                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-brand-charcoal">{{ __('admin.order') }}:</label>
                            <input type="number" wire:model="sort_order" min="0" class="w-20 text-xs font-mono rounded-xl border border-brand-sand px-3 py-1.5 text-center">
                        </div>
                    </div>

                    {{-- Modal Actions --}}
                    <div class="pt-4 border-t border-brand-sand/50 flex items-center justify-end gap-3">
                        <button type="button"
                                wire:click="closeModal"
                                class="px-5 py-2.5 rounded-xl text-xs font-bold text-brand-charcoal bg-brand-sand/30 hover:bg-brand-sand/60 transition">
                            {{ __('admin.cancel') }}
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-brand-copper hover:bg-brand-copper-hover transition shadow-xs">
                            {{ __('admin.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl border border-brand-sand shadow-2xl max-w-md w-full p-6 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="text-center space-y-2">
                    <h3 class="text-base font-black text-brand-charcoal">{{ __('admin.delete_section') }}</h3>
                    <p class="text-xs text-brand-charcoal/70">
                        {{ __('admin.confirm_delete_section') }}
                    </p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button type="button"
                            wire:click="cancelDelete"
                            class="px-5 py-2 rounded-xl text-xs font-bold text-brand-charcoal bg-brand-sand/40 hover:bg-brand-sand/70 transition">
                        {{ __('admin.cancel') }}
                    </button>
                    <button type="button"
                            wire:click="delete"
                            class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-red-600 hover:bg-red-700 transition">
                        {{ __('admin.delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
