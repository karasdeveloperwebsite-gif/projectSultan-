<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.pages') }}" class="hover:text-brand-copper transition">{{ __('admin.pages') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ $isEditing ? __('admin.edit_page') : __('admin.create_page') }}</span>
        @if($isEditing && $page)
            <span>/</span>
            <span class="text-brand-copper font-medium">{{ $page->title }}</span>
        @endif
    </nav>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-black text-brand-charcoal">
                    {{ $isEditing ? ($page->title ?: __('admin.edit_page')) : __('admin.create_page') }}
                </h1>
                @if($isEditing && $page?->isSystemPage())
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>صفحة نظام أساسية / System Page</span>
                    </span>
                @endif
            </div>
            <p class="text-xs text-brand-charcoal/70 mt-1">
                {{ $isEditing ? 'إدارة محتوى وأقسام وإعدادات الصفحة وسلايدر العرض وسيو محركات البحث.' : __('admin.create_page_desc') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            @if($isEditing && $page)
                @php
                    $curLocale = app()->getLocale();
                    $previewUrl = $page->system_key === \App\Models\Page::SYSTEM_HOME 
                        ? route('frontend.home', ['locale' => $curLocale]) 
                        : ($page->system_key === \App\Models\Page::SYSTEM_ABOUT 
                            ? route('frontend.about', ['locale' => $curLocale]) 
                            : ($page->system_key === \App\Models\Page::SYSTEM_CONTACT 
                                ? route('frontend.contact', ['locale' => $curLocale]) 
                                : route('frontend.pages.show', ['locale' => $curLocale, 'slug' => $page->slug_ar ?: $page->slug_en])));
                @endphp
                <a href="{{ $previewUrl }}" target="_blank"
                   class="px-3.5 py-2 border border-brand-sand rounded-xl text-xs font-bold text-brand-charcoal bg-white hover:bg-brand-ivory transition inline-flex items-center gap-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>معاينة في الموقع</span>
                </a>
            @endif
            <a href="{{ route('admin.pages') }}"
               class="px-3.5 py-2 border border-brand-sand rounded-xl text-xs font-bold text-brand-charcoal bg-white hover:bg-brand-ivory transition inline-flex items-center gap-1.5 shadow-xs">
                <span class="inline-block rtl:rotate-180">&larr;</span>
                <span>{{ __('admin.back_to_list') }}</span>
            </a>
        </div>
    </div>

    @if (session()->has('section_message'))
        <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('section_message') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
        </div>
    @endif

    <!-- Tabs Navigation Bar -->
    <div class="flex flex-wrap items-center gap-2 mb-6 border-b border-brand-sand/70 pb-3">
        @if($isEditing)
            <button type="button" wire:click="setTab('builder')"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $activeTab === 'builder' ? 'bg-brand-copper text-white shadow-xs' : 'bg-white text-brand-charcoal/80 hover:bg-brand-sand/30 border border-brand-sand/60' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>منشئ الأقسام الديناميكية (Section Builder)</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab === 'builder' ? 'bg-white/20 text-white' : 'bg-brand-sand/50 text-brand-charcoal' }}">
                    {{ count($sections) }}
                </span>
            </button>
        @endif

        <button type="button" wire:click="setTab('settings')"
                class="px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $activeTab === 'settings' ? 'bg-brand-copper text-white shadow-xs' : 'bg-white text-brand-charcoal/80 hover:bg-brand-sand/30 border border-brand-sand/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>بيانات الصفحة والسلايدر</span>
        </button>

        <button type="button" wire:click="setTab('seo')"
                class="px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $activeTab === 'seo' ? 'bg-brand-copper text-white shadow-xs' : 'bg-white text-brand-charcoal/80 hover:bg-brand-sand/30 border border-brand-sand/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>بيانات السيو (SEO)</span>
        </button>

        <button type="button" wire:click="setTab('content')"
                class="px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $activeTab === 'content' ? 'bg-brand-copper text-white shadow-xs' : 'bg-white text-brand-charcoal/80 hover:bg-brand-sand/30 border border-brand-sand/60' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>المحتوى النصي الافتراضي</span>
        </button>
    </div>

    <!-- TAB 1: SECTION BUILDER (Only in Edit mode) -->
    @if($isEditing && $activeTab === 'builder')
        <div class="space-y-6">
            <!-- Builder Control Header -->
            <div class="admin-card p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-white via-brand-ivory/50 to-white">
                <div>
                    <h2 class="text-base font-bold text-brand-charcoal flex items-center gap-2">
                        <span>أقسام محتوى صفحة:</span>
                        <span class="text-brand-copper underline decoration-brand-copper/30">{{ $page->title }}</span>
                    </h2>
                    <p class="text-xs text-brand-charcoal/70 mt-1">
                        يمكنك إضافة أقسام تعريفية، عدادات إحصائيات، قصة الحرفية، الركائز، أو استدعاء سلايدر خاص بهذه الصفحة.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="openAddSectionModal"
                            class="admin-btn-primary text-xs shadow-sm flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>+ إضافة قسم جديد للصفحة</span>
                    </button>
                </div>
            </div>

            <!-- Sections List -->
            @if(count($sections) === 0)
                <div class="admin-card p-12 text-center space-y-4">
                    <div class="w-16 h-16 rounded-3xl bg-brand-sand/30 text-brand-copper mx-auto flex items-center justify-center text-2xl">
                        🧩
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-brand-charcoal">لا توجد أقسام ديناميكية مضافة لهذه الصفحة بعد</h3>
                        <p class="text-xs text-brand-charcoal/60 max-w-md mx-auto mt-1">
                            الصفحة تعرض حالياً المحتوى النصي الافتراضي. يمكنك البدء بإضافة أول قسم لجعل الصفحة غنية وتفاعلية.
                        </p>
                    </div>
                    <div class="pt-2 flex flex-wrap justify-center gap-2">
                        <button type="button" wire:click="openAddSectionModal('{{ \App\Models\PageSection::TYPE_INTRODUCTION }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-sand hover:bg-brand-ivory text-brand-charcoal transition">
                            + قسم تعريفي
                        </button>
                        <button type="button" wire:click="openAddSectionModal('{{ \App\Models\PageSection::TYPE_COUNTER }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-sand hover:bg-brand-ivory text-brand-charcoal transition">
                            + عداد إحصائيات
                        </button>
                        <button type="button" wire:click="openAddSectionModal('{{ \App\Models\PageSection::TYPE_OUR_STORY }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-sand hover:bg-brand-ivory text-brand-charcoal transition">
                            + قصة الحرفية والتوريد
                        </button>
                        <button type="button" wire:click="openAddSectionModal('{{ \App\Models\PageSection::TYPE_CTA }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-sand hover:bg-brand-ivory text-brand-charcoal transition">
                            + بانر تواصل واتساب
                        </button>
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($sections as $index => $sec)
                        @php
                            $typeInfo = $typeLabels[$sec->type] ?? [
                                'name_ar' => $sec->type,
                                'name_en' => $sec->type,
                                'icon' => '📄',
                            ];
                        @endphp
                        <div wire:key="page-section-{{ $sec->id }}" class="admin-card p-4 transition-all duration-200 border-s-4 {{ $sec->is_active ? 'border-s-emerald-600' : 'border-s-slate-300 opacity-75' }} hover:shadow-md">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <!-- Section Details -->
                                <div class="flex items-start sm:items-center gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-brand-sand/30 text-brand-charcoal text-xs font-black flex items-center justify-center shrink-0">
                                        #{{ $sec->sort_order }}
                                    </span>
                                    <div class="w-10 h-10 rounded-xl bg-brand-ivory border border-brand-sand/80 text-xl flex items-center justify-center shrink-0">
                                        {{ $typeInfo['icon'] ?? '📄' }}
                                    </div>
                                    <div class="space-y-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="text-sm font-bold text-brand-charcoal">
                                                {{ $sec->title_ar ?: $sec->title_en }}
                                            </h4>
                                            @if($sec->title_en && $sec->title_ar)
                                                <span class="text-xs text-brand-charcoal/50 font-medium">({{ $sec->title_en }})</span>
                                            @endif
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-brand-sand/40 text-brand-charcoal/80 border border-brand-sand/60">
                                                {{ $typeInfo['name_ar'] ?? $sec->type }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-brand-charcoal/60">
                                            <span class="font-mono text-[11px] text-brand-charcoal/50">{{ $sec->section_key }}</span>
                                            @if($sec->subtitle_ar || $sec->subtitle_en)
                                                <span>&bull;</span>
                                                <span class="line-clamp-1 text-[11px]">{{ $sec->subtitle_ar ?: $sec->subtitle_en }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions & Controls -->
                                <div class="flex items-center gap-2 shrink-0 self-end md:self-center">
                                    <!-- Active Toggle -->
                                    <button type="button" wire:click="toggleSectionActive({{ $sec->id }})"
                                            class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1 {{ $sec->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border border-slate-300 hover:bg-slate-200' }}">
                                        <span class="w-2 h-2 rounded-full {{ $sec->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        <span>{{ $sec->is_active ? 'مفعل' : 'معطل' }}</span>
                                    </button>

                                    <!-- Reorder -->
                                    <div class="inline-flex rounded-lg border border-brand-sand overflow-hidden">
                                        <button type="button" wire:click="moveSectionUp({{ $sec->id }})" title="تحريك لأعلى"
                                                class="px-2 py-1 bg-white hover:bg-brand-ivory text-brand-charcoal text-xs font-bold border-e border-brand-sand transition">
                                            &uarr;
                                        </button>
                                        <button type="button" wire:click="moveSectionDown({{ $sec->id }})" title="تحريك لأسفل"
                                                class="px-2 py-1 bg-white hover:bg-brand-ivory text-brand-charcoal text-xs font-bold transition">
                                            &darr;
                                        </button>
                                    </div>

                                    <!-- Edit Button -->
                                    <button type="button" wire:click="editSection({{ $sec->id }})"
                                            class="px-3 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                        تعديل
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button" wire:click="confirmDeleteSection({{ $sec->id }})"
                                            class="p-1 rounded-lg text-rose-600 hover:bg-rose-50 transition" title="حذف القسم">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- MAIN PAGE FORM (For Settings, SEO, and Content tabs) -->
    <form wire:submit="save" class="space-y-6 {{ $isEditing && $activeTab === 'builder' ? 'hidden' : '' }}">
        <!-- TAB 2: PAGE SETTINGS & SLIDER -->
        <div class="{{ $activeTab !== 'settings' ? 'hidden' : '' }} space-y-6">
            <!-- Basic Details -->
            <div class="admin-card p-6 space-y-4">
                <div class="border-b border-brand-sand/60 pb-3 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.basic_info') }}</h2>
                        <p class="text-xs text-brand-charcoal/60 mt-0.5">العناوين والروابط الدائمة وحالة النشر</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.title_ar') }} *</label>
                        <input type="text" wire:model="form.title_ar" dir="rtl" placeholder="مثال: من نحن، دليل المقاسات"
                               class="admin-input mt-1 block w-full">
                        @error('form.title_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.title_en') }} *</label>
                        <input type="text" wire:model="form.title_en" dir="ltr" placeholder="e.g. About Us, Size Guide"
                               class="admin-input mt-1 block w-full">
                        @error('form.title_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.slug_ar') }} *</label>
                        <input type="text" wire:model="form.slug_ar" dir="rtl" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                               class="admin-input mt-1 block w-full font-mono text-xs">
                        @error('form.slug_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.slug_en') }} *</label>
                        <input type="text" wire:model="form.slug_en" dir="ltr" placeholder="{{ __('admin.leave_empty_for_auto_slug') }}"
                               class="admin-input mt-1 block w-full font-mono text-xs">
                        @error('form.slug_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.publishing_status') }}</label>
                        <select wire:model="form.status" class="admin-input mt-1 block w-full">
                            <option value="published">{{ __('admin.published') }}</option>
                            <option value="draft">{{ __('admin.draft') }}</option>
                        </select>
                        @error('form.status') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-brand-sand/40">
                    <div class="flex items-center gap-3 p-3 bg-brand-ivory/50 rounded-xl border border-brand-sand/50">
                        <input type="checkbox" wire:model="form.show_in_nav" id="show_in_nav"
                               class="w-4 h-4 text-brand-copper border-brand-sand rounded focus:ring-brand-copper">
                        <label for="show_in_nav" class="text-xs font-bold text-brand-charcoal cursor-pointer">
                            إظهار في شريط التنقل العلوي (Navbar Menu)
                            <span class="block text-[11px] font-normal text-brand-charcoal/60">عرض رابط هذه الصفحة مباشرة في القائمة للمستخدمين</span>
                        </label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">ترتيب الظهور في القائمة (Sort Order)</label>
                        <input type="number" wire:model="form.sort_order" min="0"
                               class="admin-input mt-1 block w-full">
                        @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Hero Slider Connection -->
            <div class="admin-card p-6 space-y-4">
                <div class="border-b border-brand-sand/60 pb-3">
                    <h2 class="text-sm font-bold text-brand-charcoal flex items-center gap-2">
                        <span>سلايدر الصفحة المخصص (Page Hero Slider)</span>
                        <span class="text-xs font-normal text-brand-copper">اختياري</span>
                    </h2>
                    <p class="text-xs text-brand-charcoal/60 mt-0.5">
                        يمكنك ربط سلايدر إعلاني أو تسويقي يظهر في قمة هذه الصفحة مباشرة أسفل الهيدر.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 p-3 bg-brand-ivory/60 rounded-xl border border-brand-sand/60">
                            <input type="checkbox" wire:model="form.show_slider" id="show_slider"
                                   class="w-4 h-4 text-brand-copper border-brand-sand rounded focus:ring-brand-copper">
                            <label for="show_slider" class="text-xs font-bold text-brand-charcoal cursor-pointer">
                                تفعيل عرض السلايدر في أعلى هذه الصفحة
                            </label>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-brand-charcoal">اختر السلايدر المرتبط</label>
                            <select wire:model="form.slider_id" class="admin-input mt-1 block w-full">
                                <option value="">-- بدون سلايدر (None) --</option>
                                @foreach($sliders as $slider)
                                    <option value="{{ $slider->id }}">
                                        {{ $slider->title_ar ?: $slider->title_en }} ({{ $slider->key ?? 'ID: '.$slider->id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('form.slider_id') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-brand-ivory/40 border border-brand-sand/60 text-xs text-brand-charcoal/80 space-y-2">
                        <div class="font-bold text-brand-copper flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>كيف يعمل سلايدر الصفحة؟</span>
                        </div>
                        <p class="leading-relaxed">
                            في الصفحة الرئيسية (Home)، يظهر السلايدر بعرض كامل وشريط نصي تعريفي فخم. في الصفحات الداخلية (مثل من نحن)، يُعرض كبانر عنوان راقٍ يرفع من المظهر البصري للصفحة.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: SEO METADATA -->
        <div class="{{ $activeTab !== 'seo' ? 'hidden' : '' }} space-y-6">
            <div class="admin-card p-6 space-y-4">
                <div class="border-b border-brand-sand/60 pb-3">
                    <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.seo_metadata') }}</h2>
                    <p class="text-xs text-brand-charcoal/60 mt-0.5">تحسين ظهور الصفحة في نتائج بحث جوجل ومحركات البحث ثنائية اللغة.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.meta_title_ar') }}</label>
                        <input type="text" wire:model="form.meta_title_ar" dir="rtl"
                               class="admin-input mt-1 block w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.meta_title_en') }}</label>
                        <input type="text" wire:model="form.meta_title_en" dir="ltr"
                               class="admin-input mt-1 block w-full">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.meta_description_ar') }}</label>
                        <textarea wire:model="form.meta_description_ar" rows="3" dir="rtl"
                                  class="admin-input mt-1 block w-full"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.meta_description_en') }}</label>
                        <textarea wire:model="form.meta_description_en" rows="3" dir="ltr"
                                  class="admin-input mt-1 block w-full"></textarea>
                    </div>
                </div>

                <!-- Google SERP Snippet Preview -->
                <div class="pt-4 border-t border-brand-sand/40">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-brand-charcoal/70 mb-3">معاينة نتيجة البحث في جوجل (Google Search Preview)</h3>
                    <div class="p-4 rounded-2xl bg-white border border-brand-sand max-w-2xl space-y-1">
                        <div class="text-[11px] text-[#202124] flex items-center gap-1 font-mono">
                            <span>https://sultanfabrics.com/ar/pages/{{ $form->slug_ar ?: 'page-slug' }}</span>
                        </div>
                        <h4 class="text-base text-[#1a0dab] hover:underline font-medium cursor-pointer">
                            {{ $form->meta_title_ar ?: ($form->title_ar ?: 'عنوان الصفحة — سلطان الأقمشة') }}
                        </h4>
                        <p class="text-xs text-[#4d5156] leading-relaxed line-clamp-2">
                            {{ $form->meta_description_ar ?: 'اكتشف أرقى أقمشة الصوف والحرير والكتان الإيطالي والإنجليزي لدى سلطان الأقمشة في مصر والخليج العربي.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: GENERAL CONTENT / FALLBACK -->
        <div class="{{ $activeTab !== 'content' ? 'hidden' : '' }} space-y-6">
            <div class="admin-card p-6 space-y-4">
                <div class="border-b border-brand-sand/60 pb-3">
                    <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.content') }}</h2>
                    <p class="text-xs text-brand-charcoal/60 mt-0.5">
                        المحتوى النصي الافتراضي يُعرض عندما لا تحتوي الصفحة على أقسام ديناميكية (Section Builder)، أو للصفحات القانونية مثل الشروط والخصوصية.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.content_ar') }}</label>
                        <textarea wire:model="form.content_ar" rows="12" dir="rtl"
                                  class="admin-input mt-1 block w-full font-sans leading-relaxed"></textarea>
                        @error('form.content_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.content_en') }}</label>
                        <textarea wire:model="form.content_en" rows="12" dir="ltr"
                                  class="admin-input mt-1 block w-full font-sans leading-relaxed"></textarea>
                        @error('form.content_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Actions Toolbar -->
        <div class="flex items-center justify-between border-t border-brand-sand/60 pt-4">
            <a href="{{ route('admin.pages') }}" class="px-4 py-2 border border-brand-sand rounded-xl text-xs text-brand-charcoal hover:bg-brand-ivory font-bold transition">
                {{ __('admin.cancel') }}
            </a>

            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                <button type="button" wire:click="save(true)" wire:loading.attr="disabled"
                        class="px-4 py-2 border border-brand-copper text-brand-copper hover:bg-brand-copper/10 rounded-xl text-xs font-bold transition disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save_and_continue') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>

                <button type="submit" wire:loading.attr="disabled"
                        class="admin-btn-primary text-xs shadow-xs">
                    <span wire:loading.remove wire:target="save">{{ __('admin.save') }}</span>
                    <span wire:loading wire:target="save">{{ __('admin.saving') ?? '...' }}</span>
                </button>
            </div>
        </div>
    </form>

    <!-- SECTION MODAL (Add / Edit Section) -->
    @if($isEditing && $showSectionModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-3xl w-full border border-brand-sand shadow-2xl overflow-hidden my-8"
                 @click.outside="$wire.closeSectionModal()">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-brand-ivory border-b border-brand-sand/80 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-brand-charcoal">
                            {{ $editingSectionId ? 'تعديل قسم الصفحة' : 'إضافة قسم جديد للصفحة' }}
                        </h3>
                        <p class="text-[11px] text-brand-charcoal/60 mt-0.5">
                            {{ $page->title }} &bull; اختر نوع القسم وخصائصه
                        </p>
                    </div>
                    <button type="button" wire:click="closeSectionModal"
                            class="w-8 h-8 rounded-full bg-white border border-brand-sand/80 text-brand-charcoal/60 hover:text-brand-charcoal flex items-center justify-center text-sm font-bold">
                        &times;
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 max-h-[75vh] overflow-y-auto space-y-6">
                    <!-- Step 1: Pick Section Type -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-brand-charcoal mb-2">نوع القسم (Section Type) *</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                            @foreach($typeLabels as $tKey => $info)
                                <button type="button" wire:click="changeSectionType('{{ $tKey }}')"
                                        class="p-2.5 rounded-xl border text-start transition flex flex-col items-start gap-1 {{ $sectionType === $tKey ? 'border-brand-copper bg-brand-copper/10 text-brand-copper font-bold ring-2 ring-brand-copper/30' : 'border-brand-sand/80 bg-white hover:bg-brand-ivory/60 text-brand-charcoal' }}">
                                    <span class="text-lg">{{ $info['icon'] ?? '📄' }}</span>
                                    <span class="text-xs leading-tight font-bold">{{ $info['name_ar'] }}</span>
                                    <span class="text-[10px] opacity-60 line-clamp-1">{{ $info['name_en'] }}</span>
                                </button>
                            @endforeach
                        </div>
                        @error('sectionType') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Step 2: Identification & Basic Info -->
                    <div class="p-4 rounded-2xl bg-brand-ivory/40 border border-brand-sand/60 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">معرف القسم (Key) *</label>
                                <input type="text" wire:model="sectionKey" dir="ltr"
                                       class="admin-input mt-1 block w-full text-xs font-mono">
                                @error('sectionKey') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">الترتيب (Order)</label>
                                <input type="number" wire:model="sectionSortOrder" min="0"
                                       class="admin-input mt-1 block w-full text-xs">
                            </div>
                            <div class="flex items-center gap-2 pt-6">
                                <input type="checkbox" wire:model="sectionIsActive" id="sec_is_active"
                                       class="w-4 h-4 text-brand-copper border-brand-sand rounded focus:ring-brand-copper">
                                <label for="sec_is_active" class="text-xs font-bold text-brand-charcoal cursor-pointer">
                                    تفعيل القسم للزوار
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">العنوان الرئيسي (AR) *</label>
                                <input type="text" wire:model="sectionTitleAr" dir="rtl"
                                       class="admin-input mt-1 block w-full text-xs">
                                @error('sectionTitleAr') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">Main Title (EN) *</label>
                                <input type="text" wire:model="sectionTitleEn" dir="ltr"
                                       class="admin-input mt-1 block w-full text-xs">
                                @error('sectionTitleEn') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">العنوان الفرعي (AR)</label>
                                <input type="text" wire:model="sectionSubtitleAr" dir="rtl"
                                       class="admin-input mt-1 block w-full text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">Subtitle (EN)</label>
                                <input type="text" wire:model="sectionSubtitleEn" dir="ltr"
                                       class="admin-input mt-1 block w-full text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">المحتوى التوضيحي (AR)</label>
                                <textarea wire:model="sectionContentAr" rows="3" dir="rtl"
                                          class="admin-input mt-1 block w-full text-xs"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">Narrative Content (EN)</label>
                                <textarea wire:model="sectionContentEn" rows="3" dir="ltr"
                                          class="admin-input mt-1 block w-full text-xs"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Section Media & Image Upload (Dynamic Media Management) -->
                    <div class="p-4 rounded-2xl bg-brand-ivory/60 border border-brand-sand/80 space-y-4">
                        <div class="flex items-center justify-between border-b border-brand-sand/60 pb-2">
                            <div>
                                <h4 class="text-xs font-bold text-brand-charcoal flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @if($sectionType === \App\Models\PageSection::TYPE_OUR_STORY)
                                        <span>صورة المعلم سلطان الشخصية وتاريخ الدار (Founder Sultan Portrait)</span>
                                    @elseif($sectionType === \App\Models\PageSection::TYPE_CRAFTSMANSHIP)
                                        <span>صورة الحرفية وجودة النسيج (Craftsmanship & Weave Image)</span>
                                    @else
                                        <span>صورة القسم والوسائط البصرية (Section Image & Visuals)</span>
                                    @endif
                                </h4>
                                <p class="text-[11px] text-brand-charcoal/60 mt-0.5">
                                    @if($sectionType === \App\Models\PageSection::TYPE_OUR_STORY)
                                        يمكنك رفع صورة بورتريه حقيقية للمعلم سلطان أو تغييرها وحذفها، ليتم عرضها في برواز القصة الإفتتاحي الفاخر.
                                    @else
                                        إدارة الصورة المرتبطة بالقسم؛ تدعم الرفع المباشر والمعاينة والاستبدال أو الرابط الخارجي ونصوص السيو البديلة.
                                    @endif
                                </p>
                            </div>

                            <!-- Source Tabs -->
                            <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-brand-sand/80 text-[11px] font-bold">
                                <button type="button" wire:click="$set('sectionImageSource', 'local')"
                                        class="px-2.5 py-1 rounded-lg transition {{ $sectionImageSource === 'local' ? 'bg-brand-copper text-white' : 'text-brand-charcoal hover:bg-brand-ivory' }}">
                                    رفع محلي (Upload)
                                </button>
                                <button type="button" wire:click="$set('sectionImageSource', 'external')"
                                        class="px-2.5 py-1 rounded-lg transition {{ $sectionImageSource === 'external' ? 'bg-brand-copper text-white' : 'text-brand-charcoal hover:bg-brand-ivory' }}">
                                    رابط URL
                                </button>
                            </div>
                        </div>

                        <!-- Current Image Display (if exists) -->
                        @if($sectionExistingImageUrl && ! $sectionRemoveImage)
                            <div class="p-3 bg-white rounded-xl border border-brand-sand/80 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden border border-brand-sand shrink-0 bg-brand-ivory relative group">
                                        <img src="{{ $sectionExistingImageUrl }}" alt="Current Image" class="w-full h-full object-cover">
                                    </div>
                                    <div class="space-y-0.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span>✓ صورة مفعلة حالياً في القسم</span>
                                        </span>
                                        <p class="text-[11px] text-brand-charcoal/60 truncate max-w-xs font-mono">
                                            {{ Str::limit($sectionExistingImageUrl, 45) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" wire:click="removeSectionImage"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition flex items-center gap-1 border border-rose-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>حذف الصورة</span>
                                    </button>
                                </div>
                            </div>
                        @elseif($sectionRemoveImage)
                            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-800 text-xs flex items-center justify-between">
                                <span class="font-bold">⚠️ تم تعيين الصورة للحذف؛ سيتم مسحها عند حفظ القسم.</span>
                                <button type="button" wire:click="$set('sectionRemoveImage', false)"
                                        class="px-2 py-1 rounded bg-white text-amber-800 text-[11px] font-bold border border-amber-300 hover:bg-amber-100 transition">
                                    تراجع عن الحذف
                                </button>
                            </div>
                        @endif

                        <!-- Local Upload Input -->
                        @if($sectionImageSource === 'local')
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">
                                    {{ $sectionExistingImageUrl ? 'استبدال الصورة بملف جديد (JPG, PNG, WEBP — الحد الأقصى 5MB)' : 'اختيار ملف الصورة من الجهاز (JPG, PNG, WEBP — الحد الأقصى 5MB)' }}
                                </label>
                                <div class="flex items-center gap-3">
                                    <input type="file" wire:model="sectionImageFile" accept="image/*"
                                           class="text-xs text-brand-charcoal file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-copper file:text-white hover:file:bg-brand-copper/90 file:cursor-pointer cursor-pointer border border-brand-sand rounded-xl p-1 bg-white w-full">
                                </div>
                                <div wire:loading wire:target="sectionImageFile" class="text-xs text-brand-copper font-bold flex items-center gap-1.5 mt-1">
                                    <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <span>جاري رفع ومعاينة الصورة...</span>
                                </div>
                                @error('sectionImageFile') <span class="text-xs text-rose-600 mt-1 block font-bold">{{ $message }}</span> @enderror

                                <!-- Temporary Upload Preview -->
                                @if($sectionImageFile)
                                    <div class="p-3 bg-white rounded-xl border border-brand-copper/40 flex items-center gap-3 mt-2">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden border border-brand-copper/60 shrink-0">
                                            <img src="{{ $sectionImageFile->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-brand-copper">معاينة الصورة الجديدة الجاهزة للحفظ:</span>
                                            <p class="text-[11px] text-brand-charcoal/70">{{ $sectionImageFile->getClientOriginalName() }} ({{ round($sectionImageFile->getSize() / 1024, 1) }} KB)</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- External URL Input -->
                            <div class="space-y-1">
                                <label class="block text-xs font-bold uppercase text-brand-charcoal">رابط الصورة الخارجي (External Image URL)</label>
                                <input type="url" wire:model="sectionImageUrl" dir="ltr" placeholder="https://..."
                                       class="admin-input block w-full text-xs font-mono">
                                @error('sectionImageUrl') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Bilingual Alt Text for SEO & Accessibility -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-brand-sand/40">
                            <div>
                                <label class="block text-[11px] font-bold text-brand-charcoal">النص البديل للصورة (Alt Text AR)</label>
                                <input type="text" wire:model="sectionAltAr" dir="rtl" placeholder="مثال: بورتريه المعلم سلطان مؤسس الدار"
                                       class="admin-input mt-1 block w-full text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-brand-charcoal">Image Alt Text (EN)</label>
                                <input type="text" wire:model="sectionAltEn" dir="ltr" placeholder="e.g. Portrait of Founder Sultan"
                                       class="admin-input mt-1 block w-full text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Type Specific Configuration -->
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-brand-copper border-b border-brand-sand/60 pb-1">
                            تخصيص محتوى القسم ({{ $typeLabels[$sectionType]['name_ar'] ?? $sectionType }})
                        </h4>

                        <!-- 1. INTRODUCTION SECTION -->
                        @if($sectionType === \App\Models\PageSection::TYPE_INTRODUCTION)
                            <div class="space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">نص الزر (AR)</label>
                                        <input type="text" wire:model="sectionConfig.button_text_ar" dir="rtl"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">Button Text (EN)</label>
                                        <input type="text" wire:model="sectionConfig.button_text_en" dir="ltr"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">رابط الزر (URL)</label>
                                        <input type="text" wire:model="sectionConfig.button_url" dir="ltr"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">موضع الصورة (Layout)</label>
                                        <select wire:model="sectionConfig.layout" class="admin-input mt-1 block w-full text-xs">
                                            <option value="image_right">الصورة على اليمين / Image Right</option>
                                            <option value="image_left">الصورة على اليسار / Image Left</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">لون الخلفية (Background Style)</label>
                                        <select wire:model="sectionConfig.background_style" class="admin-input mt-1 block w-full text-xs">
                                            <option value="ivory">عاجي فاخر (Ivory - #FAF7F1)</option>
                                            <option value="white">أبيض نقي (Pure White)</option>
                                            <option value="sand">رمل دافئ (Warm Sand - #E9DDCC)</option>
                                            <option value="olive">زيتوني عميق فاخر (Deep Olive - #424936)</option>
                                            <option value="charcoal">بني فحمي داكن (Charcoal Dark)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        <!-- 2. COUNTER SECTION -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_COUNTER)
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-brand-charcoal">عناصر العداد والإحصائيات (Metrics Repeater)</span>
                                    <button type="button" wire:click="addCounterItem"
                                            class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                        + إضافة رقم جديد
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    @foreach($sectionConfig['items'] ?? [] as $idx => $item)
                                        <div class="p-3 rounded-xl bg-white border border-brand-sand flex flex-col sm:flex-row items-center gap-2">
                                            <input type="text" wire:model="sectionConfig.items.{{ $idx }}.number" placeholder="الرقم (مثال: 25+)"
                                                   class="admin-input w-full sm:w-28 text-xs font-bold text-center">
                                            <input type="text" wire:model="sectionConfig.items.{{ $idx }}.label_ar" dir="rtl" placeholder="الوصف بالعربية"
                                                   class="admin-input w-full sm:flex-1 text-xs">
                                            <input type="text" wire:model="sectionConfig.items.{{ $idx }}.label_en" dir="ltr" placeholder="Label in English"
                                                   class="admin-input w-full sm:flex-1 text-xs">
                                            <input type="text" wire:model="sectionConfig.items.{{ $idx }}.icon" placeholder="الأيقونة"
                                                   class="admin-input w-full sm:w-16 text-center text-xs">
                                            <button type="button" wire:click="removeCounterItem({{ $idx }})"
                                                    class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg text-xs" title="حذف">
                                                &times;
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        <!-- 3. OUR STORY SECTION -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_OUR_STORY)
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 bg-brand-ivory/50 rounded-xl border border-brand-sand/60">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">مقولة المعلم سلطان / الاقتباس (AR)</label>
                                        <input type="text" wire:model="sectionConfig.sultan_quote_ar" dir="rtl" placeholder="الأناقة الحقيقية تبدأ من ملمس الخيط..."
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">Founder Quote (EN)</label>
                                        <input type="text" wire:model="sectionConfig.sultan_quote_en" dir="ltr" placeholder="True distinction begins at the weave..."
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">سنة التأسيس / البداية</label>
                                        <input type="text" wire:model="sectionConfig.history_year" placeholder="1998"
                                               class="admin-input mt-1 block w-full text-xs font-mono">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-brand-charcoal">أبرز دول ومصانع الاستيراد (Sourcing Countries)</span>
                                    <button type="button" wire:click="addSourcingBadge"
                                            class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                        + إضافة دولة
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    @foreach($sectionConfig['badges'] ?? [] as $bIdx => $badge)
                                        <div class="p-3 rounded-xl bg-white border border-brand-sand flex flex-col sm:flex-row items-center gap-2">
                                            <input type="text" wire:model="sectionConfig.badges.{{ $bIdx }}.flag" placeholder="العلم 🇯🇵"
                                                   class="admin-input w-full sm:w-16 text-center text-xs">
                                            <input type="text" wire:model="sectionConfig.badges.{{ $bIdx }}.country_ar" dir="rtl" placeholder="الدولة (اليابان)"
                                                   class="admin-input w-full sm:w-32 text-xs">
                                            <input type="text" wire:model="sectionConfig.badges.{{ $bIdx }}.country_en" dir="ltr" placeholder="Country (Japan)"
                                                   class="admin-input w-full sm:w-32 text-xs">
                                            <input type="text" wire:model="sectionConfig.badges.{{ $bIdx }}.desc_ar" dir="rtl" placeholder="الوصف (أقطان وتترون فاخر)"
                                                   class="admin-input w-full sm:flex-1 text-xs">
                                            <button type="button" wire:click="removeSourcingBadge({{ $bIdx }})"
                                                    class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg text-xs" title="حذف">
                                                &times;
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        <!-- CRAFTSMANSHIP SECTION -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_CRAFTSMANSHIP)
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 bg-brand-ivory/50 rounded-xl border border-brand-sand/60">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">اقتباس الحرفية (AR)</label>
                                        <input type="text" wire:model="sectionConfig.quote_ar" dir="rtl" placeholder="الجودة في سلطان الأقمشة..."
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">Craftsmanship Quote (EN)</label>
                                        <input type="text" wire:model="sectionConfig.quote_en" dir="ltr" placeholder="At Sultan Fabrics, quality..."
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-brand-charcoal">ركائز الحرفية والألياف (Craftsmanship Features)</span>
                                    <button type="button" wire:click="addCraftsmanshipFeature"
                                            class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                        + إضافة ميزة حرفية
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    @foreach($sectionConfig['features'] ?? [] as $fIdx => $feat)
                                        <div class="p-3 rounded-xl bg-white border border-brand-sand space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <input type="text" wire:model="sectionConfig.features.{{ $fIdx }}.badge" placeholder="الشارة (مثال: Giza 45)"
                                                       class="admin-input w-28 text-center text-xs font-mono">
                                                <input type="text" wire:model="sectionConfig.features.{{ $fIdx }}.title_ar" dir="rtl" placeholder="العنوان (AR)"
                                                       class="admin-input flex-1 text-xs font-bold">
                                                <input type="text" wire:model="sectionConfig.features.{{ $fIdx }}.title_en" dir="ltr" placeholder="Title (EN)"
                                                       class="admin-input flex-1 text-xs">
                                                <button type="button" wire:click="removeCraftsmanshipFeature({{ $fIdx }})"
                                                        class="p-1 text-rose-600 hover:bg-rose-50 rounded text-xs">&times;</button>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <textarea wire:model="sectionConfig.features.{{ $fIdx }}.desc_ar" rows="2" dir="rtl" placeholder="الوصف بالعربية"
                                                          class="admin-input text-xs"></textarea>
                                                <textarea wire:model="sectionConfig.features.{{ $fIdx }}.desc_en" rows="2" dir="ltr" placeholder="Description in English"
                                                          class="admin-input text-xs"></textarea>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        <!-- 4. VISION, MISSION, VALUES & GOALS SECTION -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_VISION_MISSION)
                            <div class="space-y-5">
                                {{-- Vision Block --}}
                                <div class="p-4 rounded-xl bg-white border border-brand-sand space-y-3">
                                    <div class="flex items-center justify-between border-b border-brand-sand/50 pb-2">
                                        <span class="text-xs font-bold text-brand-charcoal">👁️ الرؤية (Vision)</span>
                                        <label class="inline-flex items-center gap-2 text-xs font-bold text-brand-charcoal cursor-pointer">
                                            <input type="checkbox" wire:model="sectionConfig.vision_active" class="w-4 h-4 text-brand-copper border-brand-sand rounded">
                                            <span>مفعل / Active</span>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">عنوان الرؤية (AR)</label>
                                            <input type="text" wire:model="sectionConfig.vision_title_ar" dir="rtl" placeholder="رؤيتنا" class="admin-input mt-1 block w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">Vision Title (EN)</label>
                                            <input type="text" wire:model="sectionConfig.vision_title_en" dir="ltr" placeholder="Our Vision" class="admin-input mt-1 block w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">الأيقونة (Icon)</label>
                                            <input type="text" wire:model="sectionConfig.vision_icon" placeholder="👁️" class="admin-input mt-1 block w-full text-xs text-center">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">وصف الرؤية (AR)</label>
                                            <textarea wire:model="sectionConfig.vision_ar" rows="2" dir="rtl" class="admin-input mt-1 block w-full text-xs"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">Vision Description (EN)</label>
                                            <textarea wire:model="sectionConfig.vision_en" rows="2" dir="ltr" class="admin-input mt-1 block w-full text-xs"></textarea>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-brand-charcoal/80">رابط صورة اختياري (Optional Image URL)</label>
                                        <input type="url" wire:model="sectionConfig.vision_image_url" dir="ltr" placeholder="https://..." class="admin-input mt-1 block w-full text-xs font-mono">
                                    </div>
                                </div>

                                {{-- Mission Block --}}
                                <div class="p-4 rounded-xl bg-white border border-brand-sand space-y-3">
                                    <div class="flex items-center justify-between border-b border-brand-sand/50 pb-2">
                                        <span class="text-xs font-bold text-brand-charcoal">🏛️ الرسالة (Mission)</span>
                                        <label class="inline-flex items-center gap-2 text-xs font-bold text-brand-charcoal cursor-pointer">
                                            <input type="checkbox" wire:model="sectionConfig.mission_active" class="w-4 h-4 text-brand-copper border-brand-sand rounded">
                                            <span>مفعل / Active</span>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">عنوان الرسالة (AR)</label>
                                            <input type="text" wire:model="sectionConfig.mission_title_ar" dir="rtl" placeholder="رسالتنا" class="admin-input mt-1 block w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">Mission Title (EN)</label>
                                            <input type="text" wire:model="sectionConfig.mission_title_en" dir="ltr" placeholder="Our Mission" class="admin-input mt-1 block w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">الأيقونة (Icon)</label>
                                            <input type="text" wire:model="sectionConfig.mission_icon" placeholder="🏛️" class="admin-input mt-1 block w-full text-xs text-center">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">وصف الرسالة (AR)</label>
                                            <textarea wire:model="sectionConfig.mission_ar" rows="2" dir="rtl" class="admin-input mt-1 block w-full text-xs"></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-brand-charcoal/80">Mission Description (EN)</label>
                                            <textarea wire:model="sectionConfig.mission_en" rows="2" dir="ltr" class="admin-input mt-1 block w-full text-xs"></textarea>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-brand-charcoal/80">رابط صورة اختياري (Optional Image URL)</label>
                                        <input type="url" wire:model="sectionConfig.mission_image_url" dir="ltr" placeholder="https://..." class="admin-input mt-1 block w-full text-xs font-mono">
                                    </div>
                                </div>

                                {{-- Values Repeater --}}
                                <div class="p-4 rounded-xl bg-white border border-brand-sand space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-brand-charcoal">✨ القيم (Values)</span>
                                        <button type="button" wire:click="addVisionValue"
                                                class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                            + إضافة قيمة
                                        </button>
                                    </div>
                                    <div class="space-y-2.5">
                                        @foreach($sectionConfig['values'] ?? [] as $vIdx => $val)
                                            <div class="p-3 rounded-xl bg-brand-ivory/40 border border-brand-sand space-y-2">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <input type="checkbox" wire:model="sectionConfig.values.{{ $vIdx }}.is_active" class="w-4 h-4 text-brand-copper border-brand-sand rounded" title="Active">
                                                        <input type="number" wire:model="sectionConfig.values.{{ $vIdx }}.sort_order" min="0" class="admin-input w-16 text-center text-xs" title="Order">
                                                        <input type="text" wire:model="sectionConfig.values.{{ $vIdx }}.icon" placeholder="✨" class="admin-input w-16 text-center text-xs">
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <button type="button" wire:click="moveVisionValueUp({{ $vIdx }})" class="px-1.5 py-0.5 border border-brand-sand rounded text-xs hover:bg-white">&uarr;</button>
                                                        <button type="button" wire:click="moveVisionValueDown({{ $vIdx }})" class="px-1.5 py-0.5 border border-brand-sand rounded text-xs hover:bg-white">&darr;</button>
                                                        <button type="button" wire:click="removeVisionValue({{ $vIdx }})" class="px-2 py-0.5 text-rose-600 hover:bg-rose-50 rounded text-xs font-bold">&times;</button>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <input type="text" wire:model="sectionConfig.values.{{ $vIdx }}.title_ar" dir="rtl" placeholder="عنوان القيمة (AR)" class="admin-input text-xs">
                                                    <input type="text" wire:model="sectionConfig.values.{{ $vIdx }}.title_en" dir="ltr" placeholder="Value Title (EN)" class="admin-input text-xs">
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <textarea wire:model="sectionConfig.values.{{ $vIdx }}.desc_ar" rows="2" dir="rtl" placeholder="الوصف بالعربية" class="admin-input text-xs"></textarea>
                                                    <textarea wire:model="sectionConfig.values.{{ $vIdx }}.desc_en" rows="2" dir="ltr" placeholder="Description in English" class="admin-input text-xs"></textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Goals Repeater --}}
                                <div class="p-4 rounded-xl bg-white border border-brand-sand space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-brand-charcoal">🎯 الأهداف (Goals)</span>
                                        <button type="button" wire:click="addVisionGoal"
                                                class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                            + إضافة هدف
                                        </button>
                                    </div>
                                    <div class="space-y-2.5">
                                        @foreach($sectionConfig['goals'] ?? [] as $gIdx => $goal)
                                            <div class="p-3 rounded-xl bg-brand-ivory/40 border border-brand-sand space-y-2">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <input type="checkbox" wire:model="sectionConfig.goals.{{ $gIdx }}.is_active" class="w-4 h-4 text-brand-copper border-brand-sand rounded" title="Active">
                                                        <input type="number" wire:model="sectionConfig.goals.{{ $gIdx }}.sort_order" min="0" class="admin-input w-16 text-center text-xs" title="Order">
                                                        <input type="text" wire:model="sectionConfig.goals.{{ $gIdx }}.icon" placeholder="🎯" class="admin-input w-16 text-center text-xs">
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <button type="button" wire:click="moveVisionGoalUp({{ $gIdx }})" class="px-1.5 py-0.5 border border-brand-sand rounded text-xs hover:bg-white">&uarr;</button>
                                                        <button type="button" wire:click="moveVisionGoalDown({{ $gIdx }})" class="px-1.5 py-0.5 border border-brand-sand rounded text-xs hover:bg-white">&darr;</button>
                                                        <button type="button" wire:click="removeVisionGoal({{ $gIdx }})" class="px-2 py-0.5 text-rose-600 hover:bg-rose-50 rounded text-xs font-bold">&times;</button>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <input type="text" wire:model="sectionConfig.goals.{{ $gIdx }}.title_ar" dir="rtl" placeholder="عنوان الهدف (AR)" class="admin-input text-xs">
                                                    <input type="text" wire:model="sectionConfig.goals.{{ $gIdx }}.title_en" dir="ltr" placeholder="Goal Title (EN)" class="admin-input text-xs">
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                    <textarea wire:model="sectionConfig.goals.{{ $gIdx }}.desc_ar" rows="2" dir="rtl" placeholder="الوصف بالعربية" class="admin-input text-xs"></textarea>
                                                    <textarea wire:model="sectionConfig.goals.{{ $gIdx }}.desc_en" rows="2" dir="ltr" placeholder="Description in English" class="admin-input text-xs"></textarea>
                                                </div>
                                                <div>
                                                    <input type="url" wire:model="sectionConfig.goals.{{ $gIdx }}.image_url" dir="ltr" placeholder="Optional Goal Image URL (https://...)" class="admin-input w-full text-xs font-mono">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        <!-- 5. WHY CHOOSE US / PILLARS -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_WHY_CHOOSE_US)
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-brand-charcoal">ركائز التميز (Value Pillars)</span>
                                    <button type="button" wire:click="addPillar"
                                            class="px-2.5 py-1 rounded-lg bg-brand-copper/10 text-brand-copper hover:bg-brand-copper hover:text-white text-xs font-bold transition">
                                        + إضافة ركيزة
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    @foreach($sectionConfig['pillars'] ?? [] as $pIdx => $pillar)
                                        <div class="p-3 rounded-xl bg-white border border-brand-sand space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <input type="text" wire:model="sectionConfig.pillars.{{ $pIdx }}.icon" placeholder="الأيقونة 🛡️"
                                                       class="admin-input w-20 text-center text-xs">
                                                <input type="text" wire:model="sectionConfig.pillars.{{ $pIdx }}.title_ar" dir="rtl" placeholder="عنوان الركيزة (AR)"
                                                       class="admin-input flex-1 text-xs">
                                                <input type="text" wire:model="sectionConfig.pillars.{{ $pIdx }}.title_en" dir="ltr" placeholder="Pillar Title (EN)"
                                                       class="admin-input flex-1 text-xs">
                                                <button type="button" wire:click="removePillar({{ $pIdx }})"
                                                        class="p-1 text-rose-600 hover:bg-rose-50 rounded text-xs">&times;</button>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <textarea wire:model="sectionConfig.pillars.{{ $pIdx }}.desc_ar" rows="2" dir="rtl" placeholder="الوصف بالعربية"
                                                          class="admin-input text-xs"></textarea>
                                                <textarea wire:model="sectionConfig.pillars.{{ $pIdx }}.desc_en" rows="2" dir="ltr" placeholder="Description in English"
                                                          class="admin-input text-xs"></textarea>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        <!-- 6. HERO SLIDER -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_HERO_SLIDER)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal">اختر السلايدر</label>
                                    <select wire:model="sectionConfig.slider_id" class="admin-input mt-1 block w-full text-xs">
                                        <option value="">-- السلايدر الافتراضي --</option>
                                        @foreach($sliders as $sl)
                                            <option value="{{ $sl->id }}">{{ $sl->title_ar ?: $sl->title_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-center gap-2 pt-6">
                                    <input type="checkbox" wire:model="sectionConfig.autoplay" id="slider_autoplay"
                                           class="w-4 h-4 text-brand-copper border-brand-sand rounded">
                                    <label for="slider_autoplay" class="text-xs font-bold text-brand-charcoal cursor-pointer">
                                        تشغيل تلقائي (Autoplay)
                                    </label>
                                </div>
                            </div>

                        <!-- 7. GALLERY / CATEGORIES / COLLECTIONS / PRODUCTS -->
                        @elseif(in_array($sectionType, [\App\Models\PageSection::TYPE_GALLERY, \App\Models\PageSection::TYPE_FEATURED_CATEGORIES, \App\Models\PageSection::TYPE_FEATURED_COLLECTIONS, \App\Models\PageSection::TYPE_FEATURED_PRODUCTS]))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal">الحد الأقصى للعناصر (Limit)</label>
                                    <input type="number" wire:model="sectionConfig.limit" min="1" max="50"
                                           class="admin-input mt-1 block w-full text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal">عدد الأعمدة (Columns)</label>
                                    <select wire:model="sectionConfig.columns" class="admin-input mt-1 block w-full text-xs">
                                        <option value="2">عمودان (2 Columns)</option>
                                        <option value="3">3 أعمدة (3 Columns)</option>
                                        <option value="4">4 أعمدة (4 Columns)</option>
                                    </select>
                                </div>
                            </div>

                        <!-- 8. CTA / VIP WHATSAPP -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_CTA)
                            <div class="space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">نص زر استشارة واتساب (AR)</label>
                                        <input type="text" wire:model="sectionConfig.button_text_ar" dir="rtl"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">WhatsApp Button Text (EN)</label>
                                        <input type="text" wire:model="sectionConfig.button_text_en" dir="ltr"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal">رسالة واتساب التلقائية</label>
                                    <input type="text" wire:model="sectionConfig.whatsapp_message" dir="rtl"
                                           class="admin-input mt-1 block w-full text-xs">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">نص زر زيارة المعرض</label>
                                        <input type="text" wire:model="sectionConfig.showroom_text_ar" dir="rtl"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-brand-charcoal">رابط زيارة المعرض (URL)</label>
                                        <input type="text" wire:model="sectionConfig.showroom_url" dir="ltr"
                                               class="admin-input mt-1 block w-full text-xs">
                                    </div>
                                </div>
                            </div>

                        <!-- 9. CUSTOM CONTENT -->
                        @elseif($sectionType === \App\Models\PageSection::TYPE_CUSTOM_CONTENT)
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-brand-charcoal">محتوى مخصص (HTML / Text)</label>
                                    <textarea wire:model="sectionConfig.html" rows="5" dir="ltr"
                                              class="admin-input mt-1 block w-full font-mono text-xs"></textarea>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-brand-ivory border-t border-brand-sand/80 flex items-center justify-between">
                    <button type="button" wire:click="closeSectionModal"
                            class="px-4 py-2 border border-brand-sand rounded-xl text-xs font-bold text-brand-charcoal hover:bg-white transition">
                        إلغاء
                    </button>
                    <button type="button" wire:click="saveSection" wire:loading.attr="disabled"
                            class="admin-btn-primary text-xs shadow-xs">
                        <span wire:loading.remove wire:target="saveSection">{{ $editingSectionId ? 'تحديث القسم' : 'حفظ وإضافة القسم' }}</span>
                        <span wire:loading wire:target="saveSection">جاري الحفظ...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DELETE SECTION MODAL -->
    @if($isEditing && $showDeleteSectionModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full border border-brand-sand shadow-2xl p-6 text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 mx-auto flex items-center justify-center text-xl">
                    ⚠️
                </div>
                <div>
                    <h3 class="text-sm font-bold text-brand-charcoal">تأكيد حذف قسم الصفحة</h3>
                    <p class="text-xs text-brand-charcoal/60 mt-1">
                        هل أنت متأكد من رغبتك في حذف هذا القسم من الصفحة؟ لا يمكن التراجع عن هذا الإجراء.
                    </p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button type="button" wire:click="$set('showDeleteSectionModal', false)"
                            class="px-4 py-2 border border-brand-sand rounded-xl text-xs font-bold text-brand-charcoal hover:bg-brand-ivory transition">
                        إلغاء
                    </button>
                    <button type="button" wire:click="deleteSection" wire:loading.attr="disabled"
                            class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                        نعم، احذف القسم
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
