<div>
    {{-- Breadcrumbs --}}
    <nav class="text-xs text-[#3B3029]/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#A85F3D] transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-[#3B3029] font-bold">{{ __('admin.pages') }}</span>
    </nav>

    {{-- Top Action Bar --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-[#3B3029] tracking-tight flex items-center gap-2">
                <span>{{ __('admin.pages') }}</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#E9DDCC]/70 text-[#A85F3D] font-bold">
                    {{ __('admin.page_builder_cms') ?? 'نظام إدارة الصفحات والمحتوى' }}
                </span>
            </h1>
            <p class="text-xs text-[#3B3029]/70 mt-1">
                {{ __('admin.pages_subtitle') ?? 'إدارة وتخصيص صفحات الموقع والأقسام الديناميكية وربط السلايدر وإعدادات SEO' }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pages.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow transition transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>{{ __('admin.add_page') }}</span>
            </a>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="p-4 rounded-2xl bg-white border border-[#E9DDCC] shadow-2xs mb-6 flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="relative w-full sm:w-80">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="{{ __('admin.search_pages_placeholder') ?? 'ابحث باسم الصفحة أو الرابط...' }}"
                   class="w-full text-xs sm:text-sm py-2 px-3 ps-9 rounded-xl border border-[#E9DDCC] focus:outline-none focus:ring-2 focus:ring-[#A85F3D]/20 focus:border-[#A85F3D] bg-[#FAF7F1]/50 text-[#3B3029]">
            <svg class="w-4 h-4 text-[#3B3029]/40 absolute start-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <select wire:model.live="statusFilter"
                    class="text-xs sm:text-sm py-2 px-3 rounded-xl border border-[#E9DDCC] focus:outline-none focus:ring-2 focus:ring-[#A85F3D]/20 focus:border-[#A85F3D] bg-white text-[#3B3029]">
                <option value="all">{{ __('admin.all_statuses') ?? 'جميع الحالات' }}</option>
                <option value="published">{{ __('admin.published') }}</option>
                <option value="draft">{{ __('admin.draft') }}</option>
            </select>
        </div>
    </div>

    {{-- Pages Table --}}
    <div class="admin-table-container bg-white rounded-2xl border border-[#E9DDCC] overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="admin-table min-w-full divide-y divide-[#E9DDCC]/60 text-sm">
                <thead class="bg-[#FAF7F1] text-xs font-bold text-[#3B3029]/70 uppercase tracking-wider text-start">
                    <tr>
                        <th class="px-5 py-3.5 text-start">{{ __('admin.page') ?? 'الصفحة' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ __('admin.slug') ?? 'الرابط (Slug)' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ __('admin.sections_count') ?? 'الأقسام' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ __('admin.status') }}</th>
                        <th class="px-4 py-3.5 text-center">{{ __('admin.nav_visibility') ?? 'القائمة الرئيسية' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ __('admin.slider') ?? 'السلايدر' }}</th>
                        <th class="px-5 py-3.5 text-end">{{ __('admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E9DDCC]/40">
                    @forelse($pages as $page)
                        <tr class="hover:bg-[#FAF7F1]/60 transition">
                            {{-- Title & System Badge --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-[#F5EEE4] border border-[#E9DDCC] text-[#A85F3D] flex items-center justify-center font-bold text-xs shrink-0">
                                        @if($page->system_key === 'home')
                                            🏠
                                        @elseif($page->system_key === 'about')
                                            📖
                                        @elseif($page->system_key === 'contact')
                                            💬
                                        @else
                                            📄
                                        @endif
                                    </div>
                                    <div class="text-start">
                                        <div class="font-bold text-[#3B3029] flex items-center gap-1.5">
                                            <span>{{ $page->title_ar }}</span>
                                            @if($page->isSystemPage())
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#E9DDCC] text-[#3B3029] tracking-wider uppercase">
                                                    {{ __('admin.system_page') ?? 'صفحة أساسية' }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-[#3B3029]/60 font-medium block">
                                            {{ $page->title_en }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- Slug --}}
                            <td class="px-4 py-4 font-mono text-xs text-[#3B3029]/70 text-start">
                                @if($page->system_key === 'home')
                                    <span class="text-[#A85F3D] font-bold">/</span>
                                @elseif($page->system_key === 'about')
                                    <span class="text-[#A85F3D] font-bold">/about</span>
                                @elseif($page->system_key === 'contact')
                                    <span class="text-[#A85F3D] font-bold">/contact</span>
                                @else
                                    <span>/pages/{{ $page->slug_en }}</span>
                                @endif
                            </td>

                            {{-- Sections Count --}}
                            <td class="px-4 py-4 text-center">
                                <a href="{{ route('admin.pages.edit', $page) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $page->sections_count > 0 ? 'bg-[#7C8A72]/15 text-[#7C8A72]' : 'bg-[#E9DDCC]/50 text-[#3B3029]/60' }} hover:bg-[#7C8A72]/25 transition"
                                   title="{{ __('admin.edit_sections') ?? 'إدارة وتعديل الأقسام' }}">
                                    <span>{{ $page->sections_count }}</span>
                                    <span class="text-[10px]">{{ __('admin.sections') ?? 'أقسام' }}</span>
                                </a>
                            </td>

                            {{-- Status Toggle --}}
                            <td class="px-4 py-4 text-center">
                                <button type="button"
                                        wire:click="toggleStatus({{ $page->id }})"
                                        class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full font-bold transition {{ $page->status === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' }}"
                                        title="{{ __('admin.toggle_status') ?? 'تغيير حالة النشر' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $page->status === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    <span>{{ $page->status === 'published' ? __('admin.published') : __('admin.draft') }}</span>
                                </button>
                            </td>

                            {{-- Navigation Visibility Toggle --}}
                            <td class="px-4 py-4 text-center">
                                <button type="button"
                                        wire:click="toggleNav({{ $page->id }})"
                                        class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full font-bold transition {{ $page->show_in_nav ? 'bg-[#A85F3D]/10 text-[#A85F3D] border border-[#A85F3D]/20 hover:bg-[#A85F3D]/20' : 'bg-[#FAF7F1] text-[#3B3029]/50 border border-[#E9DDCC] hover:bg-[#E9DDCC]/40' }}"
                                        title="{{ __('admin.toggle_nav_visibility') ?? 'إظهار / إخفاء في شريط القائمة' }}">
                                    <span>{{ $page->show_in_nav ? 'ظاهر' : 'مخفي' }}</span>
                                </button>
                            </td>

                            {{-- Slider Status --}}
                            <td class="px-4 py-4 text-center">
                                @if($page->slider_id && $page->show_slider)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold px-2 py-0.5 rounded-md bg-[#3B3029] text-[#FAF7F1]">
                                        <span>سلايدر #{{ $page->slider_id }}</span>
                                    </span>
                                @elseif($page->show_slider)
                                    <span class="text-[11px] text-[#A85F3D] font-bold">سلايدر عام</span>
                                @else
                                    <span class="text-xs text-[#3B3029]/40">—</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-end">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Edit & Page Builder --}}
                                    <a href="{{ route('admin.pages.edit', $page) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-[#A85F3D]/10 text-[#A85F3D] hover:bg-[#A85F3D] hover:text-white transition shadow-2xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>{{ __('admin.builder') ?? 'المحرر والأقسام' }}</span>
                                    </a>

                                    {{-- Preview Link --}}
                                    @php
                                        $previewUrl = match ($page->system_key) {
                                            'home' => route('frontend.home', ['locale' => current_locale()]),
                                            'about' => route('frontend.about', ['locale' => current_locale()]),
                                            'contact' => route('frontend.contact', ['locale' => current_locale()]),
                                            default => route('frontend.pages.show', ['locale' => current_locale(), 'slug' => localized_slug($page)]),
                                        };
                                    @endphp
                                    <a href="{{ $previewUrl }}"
                                       target="_blank"
                                       class="p-1.5 rounded-lg text-[#3B3029]/60 hover:text-[#3B3029] hover:bg-[#F5EEE4] transition"
                                       title="{{ __('admin.preview') ?? 'معاينة الصفحة' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>

                                    {{-- Delete Button (Protected for System Pages) --}}
                                    @if($page->canBeDeleted())
                                        <button type="button"
                                                wire:click="deletePage({{ $page->id }})"
                                                wire:confirm="{{ __('admin.delete_page_confirm') }}"
                                                class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition"
                                                title="{{ __('admin.delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @else
                                        <span class="p-1.5 text-[#3B3029]/20 cursor-not-allowed" title="{{ __('admin.system_page_cannot_be_deleted') ?? 'صفحة أساسية محمية من الحذف' }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-[#3B3029]/50">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="text-3xl">📄</div>
                                    <p class="font-bold text-sm">{{ __('admin.no_pages_found') }}</p>
                                    <p class="text-xs text-[#3B3029]/60">{{ __('admin.no_pages_desc') ?? 'يمكنك إنشاء صفحات جديدة وإدارتها وتخصيص أقسامها بسهولة.' }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#E9DDCC]/60 bg-[#FAF7F1]/30">
            {{ $pages->links() }}
        </div>
    </div>
</div>
