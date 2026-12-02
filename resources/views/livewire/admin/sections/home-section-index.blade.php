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
        <div wire:key="section-flash-success" class="p-4 rounded-xl bg-brand-sage-light border border-brand-sage text-brand-charcoal text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-brand-sage"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-brand-charcoal/60 hover:text-brand-charcoal text-sm leading-none">&times;</button>
        </div>
    @endif

    @if(session()->has('error'))
        <div wire:key="section-flash-error" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700/70 hover:text-rose-900 text-sm leading-none">&times;</button>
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
                    <tr wire:key="section-row-{{ $section->id }}" class="hover:bg-brand-ivory/50 transition">
                        <td class="px-4 py-3 text-center font-mono font-bold text-xs text-brand-charcoal">
                            {{ $section->sort_order }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-brand-sand/40 text-brand-charcoal border border-brand-sand">
                                <span>{{ __('admin.type_' . $section->type) }}</span>
                            </span>
                            @if($section->isSystemRequired())
                                <span class="ms-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    {{ __('admin.system_required_badge') }}
                                </span>
                            @endif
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
        <div wire:key="section-form-modal" class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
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
                                    'why_us' => 'لماذا يختار سلطان؟ (Why Choose Us)',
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
                        <div class="p-5 rounded-2xl bg-brand-ivory/60 border border-brand-sand space-y-5">
                            <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>المحتوى والتصميم الإنشائي والتكوين الفني</span>
                            </h4>

                            {{-- Badge / Category Tag --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">شارة القسم التحريرية (AR)</label>
                                    <input type="text" wire:model="badge_text_ar" placeholder="مثال: حكاية الخامات • THE FABRIC EDIT" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">Editorial Eyebrow / Tag (EN)</label>
                                    <input type="text" wire:model="badge_text_en" placeholder="e.g. THE FABRIC EDIT" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">المحتوى النصي السردي (العربية)</label>
                                    <textarea wire:model="content_ar" rows="3" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2" placeholder="اكتب القصة أو السرد التحريري للقسم..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">Narrative Content (English)</label>
                                    <textarea wire:model="content_en" rows="3" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2" placeholder="Write editorial narrative content..."></textarea>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.bg_style') }}</label>
                                    <select wire:model="background_style" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="charcoal_dark">أسود زيتوني فاخر (Dark Olive Charcoal #242820)</option>
                                        <option value="warm_sand">رملي دافئ (Warm Sand #E9DDCC / #F7F2EA)</option>
                                        <option value="light_ivory">{{ __('admin.bg_light_ivory') }} (#FAF7F1)</option>
                                        <option value="white">{{ __('admin.bg_white') }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.layout_style') }}</label>
                                    <select wire:model="layout" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="editorial_split">تكوين تحريري غير متماثل متداخل (Editorial Asymmetric)</option>
                                        <option value="split_right">صورة يمين / نص يسار</option>
                                        <option value="split_left">صورة يسار / نص يمين</option>
                                        <option value="centered">محتوى متوسط (Centered)</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Primary Media Upload (Local File or External URL) --}}
                            <div>
                                <x-media-upload
                                    source-model="image_source"
                                    file-model="image_file"
                                    url-model="image_url"
                                    remove-model="remove_image"
                                    :source="$image_source"
                                    :file="$image_file"
                                    :url="$image_url"
                                    :existing-url="$existing_image_url"
                                    :is-removing="$remove_image"
                                    title="الصورة الرئيسية المهيمنة (Dominant Primary Image)"
                                    subtitle="الصورة الأساسية الكبرى للقسم (ارفع من جهازك أو ضع رابط مباشر)"
                                />
                            </div>

                            {{-- Secondary Supporting Media Upload (Optional for Asymmetric Composition) --}}
                            <div>
                                <x-media-upload
                                    source-model="secondary_image_source"
                                    file-model="secondary_image_file"
                                    url-model="secondary_image_url"
                                    remove-model="remove_secondary_image"
                                    :source="$secondary_image_source"
                                    :file="$secondary_image_file"
                                    :url="$secondary_image_url"
                                    :existing-url="$existing_secondary_image_url"
                                    :is-removing="$remove_secondary_image"
                                    title="الصورة الثانوية الداعمة (Secondary Supporting Image - اختياري)"
                                    subtitle="صورة تفاصيل مقربة للخامة أو بوكس التغليف لإثراء التكوين الفني المتراكب"
                                />
                            </div>

                            {{-- Highlights / Editorial Pillars Builder --}}
                            <div class="p-4 rounded-xl bg-white border border-brand-sand/80 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h5 class="text-xs font-bold text-brand-charcoal">ركائز ومميزات تحريرية مرقمة (Pillars / Highlights)</h5>
                                        <p class="text-[11px] text-brand-charcoal/60">مثل: 01 دقة الملمس، 02 ثراء اللون (مستوحى من تصميم المجلات العالمية)</p>
                                    </div>
                                    <button type="button"
                                            wire:click="addHighlight"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-xs font-bold text-brand-copper hover:bg-brand-sand/30 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>إضافة ركيزة</span>
                                    </button>
                                </div>

                                @if(!empty($highlights))
                                    <div class="space-y-3 pt-2">
                                        @foreach($highlights as $idx => $hl)
                                            <div class="p-3 rounded-lg bg-brand-ivory/50 border border-brand-sand/60 relative space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-mono font-bold text-brand-copper">0{{ $idx + 1 }}.</span>
                                                    <button type="button"
                                                            wire:click="removeHighlight({{ $idx }})"
                                                            class="text-xs text-rose-500 hover:text-rose-700">
                                                        حذف
                                                    </button>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <input type="text"
                                                           wire:model="highlights.{{ $idx }}.title_ar"
                                                           placeholder="العنوان (مثال: دقة الملمس)"
                                                           class="text-xs rounded-lg border border-brand-sand px-2.5 py-1.5">
                                                    <input type="text"
                                                           wire:model="highlights.{{ $idx }}.title_en"
                                                           placeholder="Title (e.g. Find your feel)"
                                                           class="text-xs rounded-lg border border-brand-sand px-2.5 py-1.5">
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <input type="text"
                                                           wire:model="highlights.{{ $idx }}.desc_ar"
                                                           placeholder="الوصف بالعربية"
                                                           class="text-xs rounded-lg border border-brand-sand px-2.5 py-1.5">
                                                    <input type="text"
                                                           wire:model="highlights.{{ $idx }}.desc_en"
                                                           placeholder="Description in English"
                                                           class="text-xs rounded-lg border border-brand-sand px-2.5 py-1.5">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">نص الزر (AR)</label>
                                    <input type="text" wire:model="button_text_ar" placeholder="مثال: استكشف المجموعة" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">Button Text (EN)</label>
                                    <input type="text" wire:model="button_text_en" placeholder="e.g. EXPLORE THE COLLECTION" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">رابط الزر (URL)</label>
                                    <input type="text" wire:model="button_url" placeholder="/products" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($type === 'why_us')
                        <div class="p-5 rounded-2xl bg-brand-ivory/70 border border-brand-sand space-y-5">
                            <div class="flex items-center justify-between border-b border-brand-sand/60 pb-3">
                                <div>
                                    <h4 class="text-xs font-black text-brand-charcoal uppercase tracking-wider flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <span>إدارة بطاقات قسم: لماذا يختار سلطان؟</span>
                                    </h4>
                                    <p class="text-[11px] text-brand-charcoal/70 mt-0.5">
                                        أضف بطاقات المميزات مع الصور التعبيرية والنصوص المخصصة. يمكنك التعديل والترتيب بسهولة.
                                    </p>
                                </div>

                                <button type="button"
                                        wire:click="openCreateCardModal"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-brand-copper hover:bg-brand-copper-hover shadow-2xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>إضافة بطاقة جديدة</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal mb-1">{{ __('admin.bg_style') }}</label>
                                    <select wire:model="background_style" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2">
                                        <option value="light_ivory">{{ __('admin.bg_light_ivory') }}</option>
                                        <option value="warm_sand">{{ __('admin.bg_warm_sand') }}</option>
                                        <option value="charcoal_dark">{{ __('admin.bg_charcoal_dark') }}</option>
                                        <option value="white">{{ __('admin.bg_white') }}</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Cards Grid in Section Modal --}}
                            @if(count($cards) > 0)
                                <div class="space-y-2.5">
                                    <span class="text-xs font-bold text-brand-charcoal block">البطاقات الحالية ({{ count($cards) }} بطاقة):</span>
                                    <div class="space-y-2">
                                        @foreach($cards as $index => $c)
                                            <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-white border border-brand-sand/80 shadow-2xs">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-12 h-12 rounded-lg bg-black/10 overflow-hidden shrink-0 border border-brand-sand">
                                                        @if(!empty($c['image_url']))
                                                            <img src="{{ $c['image_url'] }}" alt="{{ $c['title_ar'] }}" class="w-full h-full object-cover">
                                                        @else
                                                            <div class="w-full h-full flex items-center justify-center text-brand-charcoal/40 text-xs font-bold">بلا صورة</div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-xs font-bold text-brand-charcoal">{{ $c['title_ar'] }}</span>
                                                            <span class="text-[11px] text-brand-charcoal/60">/ {{ $c['title_en'] }}</span>
                                                            @if(!empty($c['is_active']))
                                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">نشط</span>
                                                            @else
                                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">معطل</span>
                                                            @endif
                                                        </div>
                                                        @if(!empty($c['description_ar']))
                                                            <p class="text-[11px] text-brand-charcoal/70 line-clamp-1 mt-0.5">{{ $c['description_ar'] }}</p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    @if($index > 0)
                                                        <button type="button" wire:click="moveCardUp({{ $index }})" title="تحريك لأعلى" class="p-1 hover:text-brand-charcoal transition text-brand-charcoal/60">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                            </svg>
                                                        </button>
                                                    @endif
                                                    @if($index < count($cards) - 1)
                                                        <button type="button" wire:click="moveCardDown({{ $index }})" title="تحريك لأسفل" class="p-1 hover:text-brand-charcoal transition text-brand-charcoal/60">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                            </svg>
                                                        </button>
                                                    @endif

                                                    <button type="button"
                                                            wire:click="toggleCardActive({{ $index }})"
                                                            title="تبديل التفعيل"
                                                            class="p-1 text-xs font-bold {{ !empty($c['is_active']) ? 'text-emerald-700 hover:text-emerald-900' : 'text-gray-400 hover:text-gray-600' }}">
                                                        {{ !empty($c['is_active']) ? 'تعطيل' : 'تفعيل' }}
                                                    </button>

                                                    <button type="button"
                                                            wire:click="openEditCardModal({{ $index }})"
                                                            class="px-2 py-1 rounded bg-brand-sand/40 hover:bg-brand-sand text-brand-charcoal text-xs font-bold transition">
                                                        تعديل
                                                    </button>

                                                    <button type="button"
                                                            wire:click="deleteCard({{ $index }})"
                                                            class="p-1 text-rose-600 hover:text-rose-800 transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-6 border-2 border-dashed border-brand-sand/70 rounded-2xl">
                                    <p class="text-xs text-brand-charcoal/60">لم تتم إضافة أي بطاقات بعد لهذا القسم.</p>
                                    <button type="button"
                                            wire:click="openCreateCardModal"
                                            class="mt-2 text-xs font-bold text-brand-copper hover:underline">
                                        + انقر هنا لإضافة أول بطاقة
                                    </button>
                                </div>
                            @endif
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
        <div wire:key="section-delete-modal" class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl border border-brand-sand shadow-2xl max-w-md w-full p-6 space-y-4">
                <div class="w-12 h-12 rounded-2xl {{ $deletingSectionProtected ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-600' }} flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="text-center space-y-2">
                    <h3 class="text-base font-black text-brand-charcoal">{{ __('admin.delete_section') }}</h3>
                    @if($deletingSectionTitle)
                        <p class="text-xs font-bold text-brand-copper">{{ $deletingSectionTitle }}</p>
                    @endif
                    <p class="text-xs text-brand-charcoal/70">
                        {{ $deletingSectionProtected ? __('admin.system_section_cannot_be_deleted') : __('admin.confirm_delete_section') }}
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
                            wire:loading.attr="disabled"
                            class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-red-600 hover:bg-red-700 transition disabled:opacity-50">
                        {{ __('admin.delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Why Choose Us Card Create/Edit Sub-Modal --}}
    @if($showCardModal)
        <div wire:key="section-card-modal" class="fixed inset-0 z-[60] overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl border border-brand-sand shadow-2xl max-w-lg w-full overflow-hidden flex flex-col max-h-[90vh]">
                <div class="p-5 border-b border-brand-sand/60 flex items-center justify-between bg-brand-ivory">
                    <h4 class="text-sm font-black text-brand-charcoal">
                        {{ $editingCardIndex !== null ? 'تعديل بطاقة ميزة' : 'إضافة بطاقة ميزة جديدة' }}
                    </h4>
                    <button type="button" wire:click="closeCardModal" class="text-brand-charcoal/60 hover:text-brand-charcoal text-lg font-bold">
                        &times;
                    </button>
                </div>

                <div class="p-5 overflow-y-auto space-y-4 text-start">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                عنوان البطاقة (عربي) <span class="text-brand-copper">*</span>
                            </label>
                            <input type="text" wire:model="card_title_ar" placeholder="مثال: جودة الأنسجة الملكية" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal">
                            @error('card_title_ar') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">
                                Card Title (English) <span class="text-brand-copper">*</span>
                            </label>
                            <input type="text" wire:model="card_title_en" placeholder="e.g. Royal Textile Quality" class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal">
                            @error('card_title_en') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">الوصف (عربي)</label>
                            <textarea wire:model="card_description_ar" rows="3" placeholder="وصف موجز للميزة..." class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal"></textarea>
                            @error('card_description_ar') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-brand-charcoal mb-1">Description (English)</label>
                            <textarea wire:model="card_description_en" rows="3" placeholder="Brief description..." class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal"></textarea>
                            @error('card_description_en') <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Image Upload / Source for Card --}}
                    <div class="p-3.5 rounded-2xl bg-brand-ivory/50 border border-brand-sand space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-brand-charcoal">صورة البطاقة التعبيرية</label>
                            <div class="inline-flex p-0.5 bg-brand-sand/40 rounded-lg text-xs">
                                <button type="button"
                                        wire:click="$set('card_image_source', 'local')"
                                        class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $card_image_source === 'local' ? 'bg-white text-brand-charcoal shadow-2xs' : 'text-brand-charcoal/70' }}">
                                    رفع محلي
                                </button>
                                <button type="button"
                                        wire:click="$set('card_image_source', 'external')"
                                        class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $card_image_source === 'external' ? 'bg-white text-brand-charcoal shadow-2xs' : 'text-brand-charcoal/70' }}">
                                    رابط خارجي
                                </button>
                            </div>
                        </div>

                        @if($card_image_source === 'local')
                            <div class="space-y-2">
                                <input type="file" wire:model="card_image_file" accept="image/*" class="w-full text-xs file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-copper file:text-white hover:file:bg-brand-copper-hover cursor-pointer">
                                
                                <div wire:loading wire:target="card_image_file" class="text-xs text-brand-copper font-bold flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                    <span>جارٍ رفع الصورة...</span>
                                </div>

                                @if($card_image_file)
                                    <div class="w-20 h-20 rounded-xl overflow-hidden border border-brand-sand bg-black/5 mt-2">
                                        <img src="{{ $card_image_file->temporaryUrl() }}" alt="Card Preview" class="w-full h-full object-cover">
                                    </div>
                                @elseif($card_existing_image_url)
                                    <div class="flex items-center gap-2 mt-2">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden border border-brand-sand bg-black/5">
                                            <img src="{{ $card_existing_image_url }}" alt="Existing Card" class="w-full h-full object-cover">
                                        </div>
                                        <span class="text-[11px] text-brand-charcoal/60">الصورة الحالية للبطاقة</span>
                                    </div>
                                @endif
                                @error('card_image_file') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                            </div>
                        @else
                            <div class="space-y-2">
                                <input type="url" wire:model="card_image_url" placeholder="https://..." class="w-full text-xs rounded-xl border border-brand-sand px-3 py-2 text-brand-charcoal">
                                @if($card_image_url)
                                    <div class="w-20 h-20 rounded-xl overflow-hidden border border-brand-sand bg-black/5 mt-2">
                                        <img src="{{ $card_image_url }}" alt="External Preview" class="w-full h-full object-cover">
                                    </div>
                                @endif
                                @error('card_image_url') <span class="text-[11px] text-red-600 block">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center pt-2">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="card_active_cb" wire:model="card_is_active" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                            <label for="card_active_cb" class="text-xs font-bold text-brand-charcoal cursor-pointer">تفعيل ظهور البطاقة (Active)</label>
                        </div>

                        <div class="flex items-center gap-2 justify-end">
                            <label class="text-xs font-bold text-brand-charcoal">ترتيب العرض:</label>
                            <input type="number" wire:model="card_sort_order" min="0" class="w-16 text-xs font-mono rounded-xl border border-brand-sand px-2 py-1 text-center">
                        </div>
                    </div>
                </div>

                <div class="p-4 border-t border-brand-sand/60 flex items-center justify-end gap-2 bg-brand-ivory/40">
                    <button type="button" wire:click="closeCardModal" class="px-4 py-2 rounded-xl text-xs font-bold text-brand-charcoal bg-brand-sand/30 hover:bg-brand-sand/60 transition">
                        إلغاء
                    </button>
                    <button type="button" wire:click="saveCard" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-brand-copper hover:bg-brand-copper-hover shadow-xs transition">
                        حفظ البطاقة
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
