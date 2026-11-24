<div>
    <div class="mb-6">
        <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.global_settings') }}</h2>
        <p class="text-xs text-brand-charcoal/70">{{ __('admin.settings_subtitle') }}</p>
    </div>

    <!-- Tabs with warm brand styling -->
    <div class="flex space-x-2 rtl:space-x-reverse border-b border-brand-sand mb-6 text-sm overflow-x-auto">
        <button wire:click="$set('activeTab', 'general')"
                class="py-2.5 px-4 font-semibold border-b-2 transition whitespace-nowrap {{ $activeTab === 'general' ? 'border-brand-copper text-brand-copper' : 'border-transparent text-brand-charcoal/70 hover:text-brand-charcoal' }}">
            {{ __('admin.general_brand') }}
        </button>
        <button wire:click="$set('activeTab', 'logo')"
                class="py-2.5 px-4 font-semibold border-b-2 transition whitespace-nowrap flex items-center gap-1.5 {{ $activeTab === 'logo' ? 'border-brand-copper text-brand-copper' : 'border-transparent text-brand-charcoal/70 hover:text-brand-charcoal' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ __('admin.brand_logo_tab') }}</span>
        </button>
        <button wire:click="$set('activeTab', 'contact')"
                class="py-2.5 px-4 font-semibold border-b-2 transition whitespace-nowrap {{ $activeTab === 'contact' ? 'border-brand-copper text-brand-copper' : 'border-transparent text-brand-charcoal/70 hover:text-brand-charcoal' }}">
            {{ __('admin.contact_whatsapp') }}
        </button>
        <button wire:click="$set('activeTab', 'social')"
                class="py-2.5 px-4 font-semibold border-b-2 transition whitespace-nowrap {{ $activeTab === 'social' ? 'border-brand-copper text-brand-copper' : 'border-transparent text-brand-charcoal/70 hover:text-brand-charcoal' }}">
            {{ __('admin.social_media') }}
        </button>
    </div>

    <form wire:submit="save" class="bg-white p-6 rounded-xl border border-brand-sand/80 shadow-xs max-w-3xl space-y-5">
        {{-- TAB 1: General Brand Information --}}
        @if($activeTab === 'general')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.site_name_en') }}</label>
                    <input type="text" wire:model="site_name_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('site_name_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.site_name_ar') }}</label>
                    <input type="text" wire:model="site_name_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('site_name_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.brand_tagline_en') }}</label>
                    <input type="text" wire:model="site_tagline_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.brand_tagline_ar') }}</label>
                    <input type="text" wire:model="site_tagline_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.currency_code') }}</label>
                    <input type="text" wire:model="currency_code" placeholder="EGP"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm font-mono bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('currency_code') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.default_language') }}</label>
                    <select wire:model="default_locale"
                            class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                        <option value="ar">العربية (Arabic - RTL)</option>
                        <option value="en">English (LTR)</option>
                    </select>
                    @error('default_locale') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

        {{-- TAB 2: Brand Logo Management --}}
        @elseif($activeTab === 'logo')
            <div class="space-y-6">
                <div class="p-4 bg-brand-ivory border border-brand-sand rounded-xl flex items-start gap-3">
                    <div class="p-2 rounded-lg bg-brand-sand-light text-brand-copper shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-brand-charcoal uppercase tracking-wider">{{ __('admin.brand_logo_title') }}</h3>
                        <p class="text-xs text-brand-charcoal/80 mt-0.5 leading-relaxed">{{ __('admin.brand_logo_specs') }}</p>
                    </div>
                </div>

                {{-- Source Switcher --}}
                <div class="flex items-center justify-between border-b border-brand-sand/60 pb-3">
                    <span class="text-xs font-bold text-brand-charcoal uppercase tracking-wider">{{ __('admin.logo_source') ?? 'مصدر الشعار' }}</span>
                    <div class="inline-flex p-1 bg-brand-sand/30 rounded-lg text-xs font-medium">
                        <button type="button"
                                wire:click="$set('logo_source', 'local')"
                                class="px-3 py-1.5 rounded-md transition flex items-center gap-1.5 {{ $logo_source === 'local' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70 hover:text-brand-charcoal' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>{{ __('admin.local_upload') }}</span>
                        </button>
                        <button type="button"
                                wire:click="$set('logo_source', 'external')"
                                class="px-3 py-1.5 rounded-md transition flex items-center gap-1.5 {{ $logo_source === 'external' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70 hover:text-brand-charcoal' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            <span>{{ __('admin.external_url') }}</span>
                        </button>
                    </div>
                </div>

                {{-- Current Active Logo Dedicated Card & Preview Box --}}
                @if($current_logo_url && !$logo_file)
                    <div class="p-5 rounded-2xl border transition {{ $remove_logo ? 'bg-rose-50 border-rose-200' : 'bg-brand-ivory border-brand-sand' }} shadow-xs">
                        <div class="flex items-center justify-between pb-3 mb-4 border-b {{ $remove_logo ? 'border-rose-200' : 'border-brand-sand/60' }}">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider block {{ $remove_logo ? 'text-rose-900' : 'text-brand-charcoal' }}">
                                    {{ __('admin.current_brand_logo') }}
                                </span>
                                <span class="text-[11px] {{ $remove_logo ? 'text-rose-700' : 'text-brand-charcoal/70' }}">
                                    {{ $remove_logo ? __('admin.logo_will_be_removed') : __('admin.brand_logo_subtitle') }}
                                </span>
                            </div>
                            <div>
                                @if($remove_logo)
                                    <button type="button"
                                            wire:click="cancelRemoveLogo"
                                            class="px-3.5 py-1.5 bg-white border border-rose-300 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-bold transition shadow-xs">
                                        {{ __('admin.undo_remove_logo') }}
                                    </button>
                                @else
                                    <button type="button"
                                            wire:click="removeLogo"
                                            class="px-3.5 py-1.5 bg-white border border-brand-sand text-rose-600 hover:bg-rose-50 hover:border-rose-300 rounded-lg text-xs font-bold transition shadow-xs flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        <span>{{ __('admin.remove_brand_logo') }}</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Strict Preview Container (Max Height 140px, Container Height 160px, Centered, Contain) --}}
                        <div class="w-full rounded-xl bg-white border border-brand-sand/80 overflow-hidden relative shadow-inner flex items-center justify-center p-4"
                             style="height: 160px; max-height: 160px; max-width: 100%;">
                            <img src="{{ $current_logo_url }}"
                                 alt="Current Brand Logo"
                                 style="max-height: 140px; max-width: 100%; width: auto; height: auto; object-fit: contain; display: block; margin: 0 auto;"
                                 class="{{ $remove_logo ? 'opacity-30 grayscale' : '' }}">

                            @if($remove_logo)
                                <div class="absolute inset-0 bg-rose-950/15 backdrop-blur-[1px] flex items-center justify-center">
                                    <span class="px-3.5 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold shadow-md">
                                        {{ __('admin.logo_will_be_removed') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif(!$current_logo_url && !$logo_file)
                    <div class="p-6 rounded-xl border border-dashed border-brand-sand bg-brand-ivory text-center">
                        <div class="mx-auto w-10 h-10 text-brand-copper/60 mb-2">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-xs text-brand-charcoal/80 font-medium">{{ __('admin.no_logo_uploaded_yet') }}</p>
                    </div>
                @endif

                {{-- Local File Upload Area --}}
                <div @class(['space-y-4', 'hidden' => $logo_source !== 'local'])>
                    <div class="relative border-2 border-dashed border-brand-sand hover:border-brand-copper rounded-xl p-6 text-center transition bg-brand-ivory/50 hover:bg-brand-ivory">
                        <input type="file"
                               id="logo_file_input"
                               wire:model="logo_file"
                               accept="image/png,image/svg+xml,image/webp,image/jpeg"
                               class="sr-only">

                        {{-- Loading overlay --}}
                        <div wire:loading.flex wire:target="logo_file" class="absolute inset-0 bg-white/90 backdrop-blur-xs rounded-xl flex-col items-center justify-center gap-2 z-10">
                            <svg class="animate-spin h-6 w-6 text-brand-copper" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="text-xs font-bold text-brand-charcoal">{{ __('admin.uploading') }}</span>
                        </div>

                        <label for="logo_file_input" class="cursor-pointer block">
                            <div class="mx-auto w-12 h-12 text-brand-copper/70 mb-2">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-brand-charcoal">
                                {{ __('admin.select_logo_file') }}
                            </p>
                            <p class="text-[11px] text-brand-charcoal/70 mt-1">
                                {{ __('admin.brand_logo_specs') }}
                            </p>
                            <span class="mt-3 inline-block px-4 py-1.5 bg-white border border-brand-sand rounded-lg text-xs font-bold text-brand-charcoal hover:border-brand-copper hover:text-brand-copper transition shadow-xs">
                                {{ __('admin.browse') ?? 'تصفح الملفات' }}
                            </span>
                        </label>
                    </div>

                    {{-- Newly Uploaded Temporary File Dedicated Preview Container --}}
                    @if ($logo_file)
                        <div class="p-5 rounded-2xl border bg-emerald-50/70 border-emerald-200 shadow-xs space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-emerald-200">
                                <div>
                                    <span class="text-xs font-bold text-emerald-950 block">
                                        {{ __('admin.logo_preview') }}
                                    </span>
                                    <span class="text-[11px] text-emerald-800 font-mono">
                                        {{ $logo_file->getClientOriginalName() }} ({{ round($logo_file->getSize() / 1024, 1) }} KB)
                                    </span>
                                </div>
                                <button type="button"
                                        wire:click="clearSelectedLogo"
                                        class="text-xs text-rose-700 hover:text-rose-900 font-bold px-3 py-1.5 hover:bg-rose-100 rounded-lg transition">
                                    {{ __('admin.clear_selected_logo') }}
                                </button>
                            </div>

                            <div class="w-full rounded-xl bg-white border border-emerald-300 overflow-hidden flex items-center justify-center p-4 shadow-inner"
                                 style="height: 160px; max-height: 160px; max-width: 100%;">
                                <img src="{{ $logo_file->temporaryUrl() }}"
                                     alt="New Logo Preview"
                                     style="max-height: 140px; max-width: 100%; width: auto; height: auto; object-fit: contain; display: block; margin: 0 auto;">
                            </div>
                        </div>
                    @endif

                    @error('logo_file')
                        <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- External URL Input Area --}}
                <div @class(['space-y-4', 'hidden' => $logo_source !== 'external'])>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-1">
                            {{ __('admin.external_image') }}
                        </label>
                        <div class="relative rounded-lg shadow-xs">
                            <input type="url"
                                   wire:model.live.debounce.400ms="logo_url"
                                   dir="ltr"
                                   placeholder="https://example.com/brand-logo.svg"
                                   class="block w-full px-3.5 py-2.5 border border-brand-sand rounded-lg text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                        </div>
                        @error('logo_url')
                            <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    @if(!empty($logo_url))
                        <div class="p-5 bg-brand-ivory border border-brand-sand rounded-2xl shadow-xs space-y-3">
                            <span class="text-xs font-bold text-brand-charcoal block">{{ __('admin.logo_preview') }}</span>
                            <div class="w-full rounded-xl bg-white border border-brand-sand overflow-hidden flex items-center justify-center p-4 shadow-inner"
                                 style="height: 160px; max-height: 160px; max-width: 100%;">
                                <img src="{{ $logo_url }}"
                                     alt="External Logo"
                                     style="max-height: 140px; max-width: 100%; width: auto; height: auto; object-fit: contain; display: block; margin: 0 auto;">
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        {{-- TAB 3: Contact & WhatsApp --}}
        @elseif($activeTab === 'contact')
            <div class="p-3.5 bg-brand-ivory border border-brand-sand rounded-xl text-xs text-brand-charcoal mb-4 flex items-start gap-2.5">
                <span class="p-1 rounded bg-brand-copper/10 text-brand-copper shrink-0 font-bold">WA</span>
                <div>
                    <strong>{{ __('admin.whatsapp_number') }}:</strong> {{ __('admin.whatsapp_note') }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.whatsapp_number') }}</label>
                    <input type="text" wire:model="whatsapp_number" placeholder="201000000000" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm font-mono bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('whatsapp_number') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.display_phone') }}</label>
                    <input type="text" wire:model="contact_phone" placeholder="+20 100 000 0000" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm font-mono bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.contact_email') }}</label>
                <input type="email" wire:model="contact_email" dir="ltr"
                       class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                @error('contact_email') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.physical_address_en') }}</label>
                    <input type="text" wire:model="address_en" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.physical_address_ar') }}</label>
                    <input type="text" wire:model="address_ar" dir="rtl"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                </div>
            </div>

        {{-- TAB 4: Social Media --}}
        @elseif($activeTab === 'social')
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.instagram_url') }}</label>
                    <input type="url" wire:model="instagram_url" placeholder="https://instagram.com/sultanfabrics" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('instagram_url') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.facebook_url') }}</label>
                    <input type="url" wire:model="facebook_url" placeholder="https://facebook.com/sultanfabrics" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('facebook_url') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.tiktok_url') }}</label>
                    <input type="url" wire:model="tiktok_url" placeholder="https://tiktok.com/@sultanfabrics" dir="ltr"
                           class="mt-1 block w-full px-3 py-2 border border-brand-sand rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
                    @error('tiktok_url') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

        <div class="pt-4 border-t border-brand-sand flex items-center justify-between">
            <span class="text-xs text-brand-charcoal/70">
                <span class="inline-block w-2 h-2 rounded-full bg-brand-copper me-1"></span>
                {{ __('admin.global_settings') }}
            </span>
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="px-6 py-2.5 bg-brand-copper hover:bg-brand-copper-hover text-white rounded-lg text-sm font-bold shadow-xs transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-copper disabled:opacity-50 flex items-center gap-2">
                <span wire:loading.remove>{{ __('admin.save_all_settings') }}</span>
                <span wire:loading class="flex items-center gap-1.5">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>{{ __('admin.saving') ?? 'جاري الحفظ...' }}</span>
                </span>
            </button>
        </div>
    </form>
</div>
