<div x-data="{
        isOpen: false,
        type: 'image',
        videoType: 'direct',
        url: '',
        embedUrl: '',
        mimeType: 'video/mp4',
        title: '',
        description: '',
        sourceUrl: '',
        platformLabel: '',
        portrait: false,
        loading: false,
        error: false,
        lastFocusedEl: null,
        items: [],
        currentIndex: 0,
        mediaKey: 0,
        touchStartX: null,
        init() {
            window.addEventListener('open-media-modal', (e) => {
                if (e && e.detail) {
                    this.open(e.detail);
                }
            });
            window.openSultanMediaModal = (detail) => {
                this.open(detail);
            };
        },
        open(detail) {
            this.lastFocusedEl = document.activeElement;
            this.items = Array.isArray(detail.items) ? detail.items : [];
            this.currentIndex = Math.max(0, Math.min(Number(detail.index || 0), this.items.length - 1));
            this.setMedia(this.items.length ? this.items[this.currentIndex] : detail);
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');

            this.$nextTick(() => {
                if (this.$refs.closeBtn) this.$refs.closeBtn.focus();
                this.startDirectVideo();
            });
        },
        setMedia(detail) {
            this.type = detail.type || 'image';
            this.videoType = detail.videoType || 'direct';
            this.url = detail.url || '';
            this.embedUrl = detail.embedUrl || '';
            this.mimeType = detail.mimeType || 'video/mp4';
            this.title = detail.title || '';
            this.description = detail.description || '';
            this.sourceUrl = detail.sourceUrl || '';
            this.platformLabel = detail.platformLabel || '';
            this.portrait = Boolean(detail.portrait);
            this.loading = this.type === 'image' || this.videoType !== 'external';
            this.error = false;
            this.$nextTick(() => {
                if (this.$refs.directVideo) this.$refs.directVideo.pause();
                this.mediaKey += 1;
            });
        },
        startDirectVideo() {
            if (this.type !== 'video' || this.videoType !== 'direct' || !this.$refs.directVideo) return;
            const video = this.$refs.directVideo;
            video.load();
            const playPromise = video.play();
            if (playPromise !== undefined) playPromise.catch(() => {});
        },
        showRelative(offset) {
            if (this.items.length < 2) return;
            this.currentIndex = (this.currentIndex + offset + this.items.length) % this.items.length;
            this.setMedia(this.items[this.currentIndex]);
            this.$nextTick(() => this.startDirectVideo());
        },
        handleTouchStart(event) {
            this.touchStartX = event.changedTouches?.[0]?.clientX ?? null;
        },
        handleTouchEnd(event) {
            if (this.type !== 'image' || this.touchStartX === null) return;
            const difference = event.changedTouches?.[0]?.clientX - this.touchStartX;
            if (Math.abs(difference) > 55) this.showRelative(difference < 0 ? 1 : -1);
            this.touchStartX = null;
        },
        async toggleFullscreen() {
            const stage = this.$refs.stage;
            if (!stage) return;
            try {
                if (document.fullscreenElement) await document.exitFullscreen();
                else await stage.requestFullscreen();
            } catch (_) {}
        },
        close() {
            this.isOpen = false;
            if (this.$refs.directVideo) {
                this.$refs.directVideo.pause();
                this.$refs.directVideo.currentTime = 0;
            }
            this.url = '';
            this.embedUrl = '';
            this.sourceUrl = '';
            this.items = [];
            this.type = 'image';
            this.loading = false;
            this.error = false;
            document.body.classList.remove('overflow-hidden');
            if (this.lastFocusedEl && typeof this.lastFocusedEl.focus === 'function') {
                this.$nextTick(() => this.lastFocusedEl.focus());
            }
        }
     }"
     x-on:open-media-modal.window="open($event.detail)"
     x-on:keydown.escape.window="if (isOpen) close()"
     x-on:keydown.left.window="if (isOpen) showRelative(-1)"
     x-on:keydown.right.window="if (isOpen) showRelative(1)"
     x-show="isOpen"
     x-transition:enter="transition ease-out duration-250"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 bg-[#1A1410]/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-6 lg:p-8"
     style="display: none;"
     x-on:click.self="close()"
     role="dialog"
     aria-modal="true"
     aria-labelledby="sultan-media-modal-title">

    <div class="relative w-full max-h-[92vh] flex flex-col bg-[#2B231D] rounded-2xl sm:rounded-3xl border border-[#E9DDCC]/20 shadow-2xl overflow-hidden transition-all"
         :class="portrait ? 'max-w-md' : 'max-w-5xl'"
         x-on:click.stop>

        {{-- Close Button --}}
        <button type="button"
                x-ref="closeBtn"
                x-on:click="close()"
                class="absolute top-3.5 end-3.5 z-30 w-10 h-10 rounded-full bg-black/65 hover:bg-[#A85F3D] text-white flex items-center justify-center transition-colors shadow-lg focus:outline-none focus:ring-2 focus:ring-[#C5A46D]"
                aria-label="{{ __('frontend.close_modal') }}">
            <x-ui.icon name="x" class="w-5 h-5" />
        </button>

        {{-- Main Viewing Stage --}}
        <div x-ref="stage" x-on:touchstart.passive="handleTouchStart($event)" x-on:touchend.passive="handleTouchEnd($event)" class="relative w-full bg-black flex items-center justify-center overflow-hidden"
             :class="portrait ? 'aspect-[9/16] max-h-[75vh]' : 'min-h-[280px] sm:min-h-[420px] max-h-[74vh]'">

            {{-- Loading Spinner --}}
            <div x-show="loading && !error" class="absolute inset-0 flex items-center justify-center bg-black/50 z-10">
                <div class="w-10 h-10 border-4 border-[#A85F3D]/30 border-t-[#A85F3D] rounded-full animate-spin"></div>
            </div>

            {{-- 1. Direct Video Source (HTML5) --}}
            <template x-if="type === 'video' && videoType === 'direct' && url" :key="mediaKey">
                <video x-ref="directVideo"
                       controls
                       playsinline
                       preload="metadata"
                       class="w-full h-full max-h-[74vh] object-contain bg-black focus:outline-none"
                       x-on:loadeddata="loading = false"
                       x-on:canplay="loading = false"
                       x-on:error="error = true; loading = false">
                    <source :src="url" :type="mimeType">
                    {{ __('frontend.video_playback_error') }}
                </video>
            </template>

            {{-- 2. Embed Video Source (YouTube / Vimeo) --}}
            <template x-if="type === 'video' && (videoType === 'youtube' || videoType === 'vimeo') && embedUrl" :key="mediaKey">
                <div class="w-full aspect-video max-h-[74vh]">
                    <iframe :src="embedUrl"
                            :title="title"
                            class="w-full h-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            x-on:load="loading = false"
                            x-on:error="error = true; loading = false">
                    </iframe>
                </div>
            </template>

            {{-- 3. External Social Video Fallback (e.g., Facebook / TikTok / Instagram links) --}}
            <template x-if="type === 'video' && videoType === 'external' && url" :key="mediaKey">
                <div class="w-full py-16 px-6 flex flex-col items-center justify-center text-center bg-[#2B231D] text-white space-y-4">
                    <div class="w-14 h-14 rounded-full bg-[#A85F3D]/20 text-[#C5A46D] flex items-center justify-center">
                        <x-ui.icon name="external-link" class="w-6 h-6" />
                    </div>
                    <div class="space-y-1 max-w-sm">
                        <h4 class="text-base font-bold text-[#FAF7F1]">
                            {{ current_locale() === 'ar' ? 'مشاهدة الفيديو من المصدر الأصلي' : 'Watch Video on Original Platform' }}
                        </h4>
                        <p class="text-xs text-[#E9DDCC]/75">
                            {{ current_locale() === 'ar' ? 'هذا المقطع مستضاف على منصة خارجية ولا يدعم التشغيل المضمن المباشر.' : 'This video is hosted on an external platform that requires opening the original link.' }}
                        </p>
                    </div>
                    <a :href="url"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl bg-[#A85F3D] hover:bg-[#935133] text-white text-xs font-bold transition-colors">
                        <span x-text="platformLabel ? (platformLabel + ' — ') : ''"></span>
                        <span>{{ current_locale() === 'ar' ? 'فتح الفيديو' : 'Open Video' }}</span>
                        <x-ui.icon name="external-link" class="w-4 h-4 rtl:-scale-x-100" />
                    </a>
                </div>
            </template>

            {{-- 4. High-Resolution Image / Screenshot Viewer --}}
            <template x-if="type === 'image' && url" :key="mediaKey">
                <img :src="url"
                     :alt="title"
                     class="max-w-full max-h-[74vh] object-contain"
                     x-on:load="loading = false"
                     x-on:error="error = true; loading = false">
            </template>

            <template x-if="items.length > 1">
                <div>
                    <button type="button" x-on:click.stop="showRelative(-1)" aria-label="{{ current_locale() === 'ar' ? 'الوسيط السابق' : 'Previous media' }}" class="absolute start-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-black/65 text-white transition hover:bg-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <x-ui.icon name="chevron-left" class="h-5 w-5 rtl:rotate-180" aria-hidden="true" />
                    </button>
                    <button type="button" x-on:click.stop="showRelative(1)" aria-label="{{ current_locale() === 'ar' ? 'الوسيط التالي' : 'Next media' }}" class="absolute end-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-black/65 text-white transition hover:bg-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <x-ui.icon name="chevron-right" class="h-5 w-5 rtl:rotate-180" aria-hidden="true" />
                    </button>
                </div>
            </template>
            <button x-show="type === 'image'" type="button" x-on:click.stop="toggleFullscreen()" aria-label="{{ current_locale() === 'ar' ? 'عرض الصورة بملء الشاشة' : 'View image fullscreen' }}" class="absolute bottom-3 end-3 z-30 grid h-11 w-11 place-items-center rounded-full bg-black/65 text-white transition hover:bg-[#A85F3D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <x-ui.icon name="maximize" class="h-5 w-5" aria-hidden="true" />
            </button>

            {{-- Graceful Error Fallback --}}
            <div x-show="error" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-[#2B231D]/95 text-white z-20">
                <x-ui.icon name="alert-triangle" class="w-10 h-10 text-[#C5A46D] mb-3" />
                <h4 class="text-base font-bold mb-1">{{ __('frontend.media_load_error') }}</h4>
                <p class="text-xs text-[#E9DDCC]/70 max-w-sm mb-4 truncate" x-text="url"></p>
                <div class="flex items-center gap-3">
                    <template x-if="url">
                        <a :href="url" target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 rounded-xl border border-[#E9DDCC]/30 text-[#FAF7F1] text-xs font-bold hover:bg-white/10 transition">
                            {{ current_locale() === 'ar' ? 'فتح الرابط الأصلي' : 'Open Original Link' }}
                        </a>
                    </template>
                    <button type="button"
                            x-on:click="close()"
                            class="px-4 py-2 rounded-xl bg-[#A85F3D] text-white text-xs font-bold hover:bg-[#935133] transition">
                        {{ __('frontend.close_modal') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Bottom Details & Caption Bar --}}
        <div class="p-4 sm:p-5 bg-[#3B3029] border-t border-[#E9DDCC]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-start">
            <div class="space-y-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span x-show="type === 'video'" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#A85F3D] text-white">
                        <span x-text="platformLabel || (videoType === 'youtube' ? 'YouTube' : (videoType === 'vimeo' ? 'Vimeo' : '{{ current_locale() === 'ar' ? 'فيديو' : 'Video' }}'))"></span>
                    </span>
                    <span x-show="type === 'image'" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#7C8A72] text-white">
                        {{ __('frontend.photos') }}
                    </span>
                </div>
                <h3 id="sultan-media-modal-title" x-text="title" class="text-sm sm:text-base font-bold text-white truncate"></h3>
                <p x-show="description" x-text="description" class="text-xs text-[#E9DDCC]/80 leading-relaxed line-clamp-2"></p>
            </div>

            <template x-if="sourceUrl">
                <a :href="sourceUrl"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-[#FAF7F1] text-xs font-semibold shrink-0 transition">
                    <span>{{ current_locale() === 'ar' ? 'المصدر' : 'Source' }}</span>
                    <x-ui.icon name="external-link" class="w-3.5 h-3.5 rtl:-scale-x-100" />
                </a>
            </template>
        </div>
    </div>
</div>
