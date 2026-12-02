<div x-data="{
        isOpen: false,
        type: 'image',
        videoType: 'direct',
        url: '',
        embedUrl: '',
        mimeType: 'video/mp4',
        title: '',
        description: '',
        loading: false,
        error: false,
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
            this.type = detail.type || 'image';
            this.videoType = detail.videoType || 'direct';
            this.url = detail.url || '';
            this.embedUrl = detail.embedUrl || '';
            this.mimeType = detail.mimeType || 'video/mp4';
            this.title = detail.title || '';
            this.description = detail.description || '';
            this.loading = true;
            this.error = false;
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');

            if (this.type === 'video' && this.videoType === 'direct') {
                this.$nextTick(() => {
                    const video = this.$refs.directVideo;
                    if (video) {
                        video.load();
                        const playPromise = video.play();
                        if (playPromise !== undefined) {
                            playPromise.catch(() => {
                                // Autoplay with sound prevented by browser policy - stays paused with controls ready
                            });
                        }
                    }
                });
            }
        },
        close() {
            this.isOpen = false;
            if (this.$refs.directVideo) {
                this.$refs.directVideo.pause();
                this.$refs.directVideo.currentTime = 0;
            }
            this.url = '';
            this.embedUrl = '';
            this.loading = false;
            this.error = false;
            document.body.classList.remove('overflow-hidden');
        }
     }"
     x-on:open-media-modal.window="open($event.detail)"
     x-on:keydown.escape.window="close()"
     x-show="isOpen"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 bg-[#242820]/95 backdrop-blur-md flex items-center justify-center p-3 sm:p-6 lg:p-8"
     style="display: none;"
     x-on:click.self="close()"
     role="dialog"
     aria-modal="true">

    <div class="relative w-full max-w-5xl max-h-[92vh] flex flex-col bg-[#3B3029] rounded-3xl border border-[#E9DDCC]/20 shadow-2xl overflow-hidden"
         x-on:click.stop>
        
        {{-- Close Button --}}
        <button type="button"
                x-on:click="close()"
                class="absolute top-4 end-4 z-30 w-10 h-10 rounded-full bg-black/60 hover:bg-[#A85F3D] text-white flex items-center justify-center transition-all duration-200 shadow-lg focus:outline-none focus:ring-2 focus:ring-[#A85F3D]"
                aria-label="{{ __('frontend.close_modal') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Main Viewing Stage --}}
        <div class="relative w-full bg-black/80 flex items-center justify-center min-h-[300px] sm:min-h-[420px] max-h-[74vh] overflow-hidden">
            
            {{-- Loading Spinner --}}
            <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-black/40 z-10">
                <div class="w-10 h-10 border-4 border-[#A85F3D]/30 border-t-[#A85F3D] rounded-full animate-spin"></div>
            </div>

            {{-- 1. Direct Video Source (HTML5) --}}
            <template x-if="type === 'video' && videoType === 'direct' && url">
                <video x-ref="directVideo"
                       controls
                       playsinline
                       preload="metadata"
                       class="w-full max-h-[74vh] object-contain bg-black focus:outline-none"
                       x-on:loadeddata="loading = false"
                       x-on:canplay="loading = false"
                       x-on:error="error = true; loading = false">
                    <source :src="url" :type="mimeType">
                    {{ __('frontend.video_playback_error') }}
                </video>
            </template>

            {{-- 2. Embed Video Source (YouTube / Vimeo) --}}
            <template x-if="type === 'video' && (videoType === 'youtube' || videoType === 'vimeo') && embedUrl">
                <div class="w-full aspect-video max-h-[74vh]">
                    <iframe :src="embedUrl"
                            class="w-full h-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            x-on:load="loading = false"
                            x-on:error="error = true; loading = false">
                    </iframe>
                </div>
            </template>

            {{-- 3. High-Resolution Fabric Image Viewer --}}
            <template x-if="type === 'image' && url">
                <img :src="url"
                     :alt="title"
                     class="max-w-full max-h-[74vh] object-contain"
                     x-on:load="loading = false"
                     x-on:error="error = true; loading = false">
            </template>

            {{-- Graceful Error Message --}}
            <div x-show="error" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-[#3B3029]/95 text-white z-20">
                <svg class="w-12 h-12 text-[#A85F3D] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <h4 class="text-base font-bold mb-1">{{ __('frontend.video_playback_error') }}</h4>
                <p class="text-xs text-[#E9DDCC]/70 max-w-sm mb-4" x-text="url"></p>
                <button type="button"
                        x-on:click="close()"
                        class="px-4 py-2 rounded-xl bg-[#A85F3D] text-white text-xs font-bold hover:bg-[#935133] transition">
                    {{ __('frontend.close_modal') }}
                </button>
            </div>
        </div>

        {{-- Bottom Details & Caption Bar --}}
        <div class="p-5 sm:p-6 bg-[#3B3029] border-t border-[#E9DDCC]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-start">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span x-show="type === 'video'" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#A85F3D] text-white">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span x-text="videoType"></span>
                    </span>
                    <span x-show="type === 'image'" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#7C8A72] text-white">
                        {{ __('frontend.photos') }}
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-[#FAF7F1]" x-text="title"></h3>
                </div>
                <p class="text-xs sm:text-sm text-[#E9DDCC]/80 leading-relaxed" x-show="description" x-text="description"></p>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <a href="{{ whatsapp_url() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs font-bold transition shadow-xs">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                    <span>{{ __('frontend.inquire_on_whatsapp') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
