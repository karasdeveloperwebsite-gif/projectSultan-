@props([
    'sourceModel' => 'form.image_source',
    'fileModel' => 'form.image_file',
    'urlModel' => 'form.image_url',
    'removeModel' => 'form.remove_image',
    'source' => 'external',
    'file' => null,
    'url' => '',
    'existingUrl' => null,
    'isRemoving' => false,
    'title' => null,
    'subtitle' => null,
    'allowVideo' => false,
])

@php
    $uniqueId = 'media_upload_' . substr(md5($fileModel . $urlModel), 0, 8);
    $acceptTypes = $allowVideo
        ? 'image/png,image/jpeg,image/webp,image/jpg,video/mp4,video/webm,video/ogg'
        : 'image/png,image/jpeg,image/webp,image/jpg';

    $videoService = app(\App\Services\VideoService::class);
    $urlIsVideo = !empty($url) && $videoService->isVideo($url);
    $urlVideoType = $urlIsVideo ? $videoService->detectType($url) : null;
    $urlVideoThumb = $urlIsVideo ? $videoService->getThumbnailUrl($url) : null;
@endphp

<div class="bg-white p-6 rounded-xl border border-brand-sand/80 shadow-xs space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-brand-sand/50 pb-3">
        <div>
            <h2 class="text-sm font-bold text-brand-charcoal">{{ $title ?? __('admin.media_and_images') }}</h2>
            @if($subtitle)
                <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
        <!-- Source Switcher Tabs -->
        <div class="inline-flex p-1 bg-brand-sand/30 rounded-lg text-xs font-medium">
            <button type="button"
                    wire:click="$set('{{ $sourceModel }}', 'local')"
                    class="px-3 py-1.5 rounded-md transition flex items-center gap-1.5 {{ $source === 'local' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70 hover:text-brand-charcoal' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
                <span>{{ __('admin.local_upload') }}</span>
            </button>
            <button type="button"
                    wire:click="$set('{{ $sourceModel }}', 'external')"
                    class="px-3 py-1.5 rounded-md transition flex items-center gap-1.5 {{ $source === 'external' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70 hover:text-brand-charcoal' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
                <span>{{ __('admin.external_url') }}</span>
            </button>
        </div>
    </div>

    <!-- Existing Media Card (Edit Mode) -->
    @if($existingUrl && !$file)
        <div class="p-3.5 rounded-lg border {{ $isRemoving ? 'bg-rose-50 border-rose-200' : 'bg-brand-sand-light/50 border-brand-sand' }} transition">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-admin.media-thumbnail :url="$existingUrl" class="w-16 h-16 rounded-md shrink-0 shadow-2xs" />
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold {{ $isRemoving ? 'text-rose-700' : 'text-brand-charcoal' }}">
                                {{ $allowVideo ? __('admin.current_media') ?? 'الملف الحالي' : __('admin.current_active_image') }}
                            </span>
                            @if($isRemoving)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-600 text-white">
                                    {{ __('admin.remove') }}
                                </span>
                            @endif
                        </div>
                        <p class="text-[11px] {{ $isRemoving ? 'text-rose-600' : 'text-brand-charcoal/70' }} mt-0.5 font-mono truncate max-w-sm">
                            {{ $isRemoving ? __('admin.image_will_be_removed') : $existingUrl }}
                        </p>
                    </div>
                </div>

                <div>
                    @if($isRemoving)
                        <button type="button"
                                wire:click="$set('{{ $removeModel }}', false)"
                                class="px-3 py-1.5 bg-white border border-rose-300 text-rose-700 hover:bg-rose-100 rounded-md text-xs font-medium transition shadow-xs">
                            {{ __('admin.undo_remove') }}
                        </button>
                    @else
                        <button type="button"
                                wire:click="$set('{{ $removeModel }}', true)"
                                class="px-3 py-1.5 bg-white border border-brand-sand text-rose-600 hover:bg-rose-50 hover:border-rose-300 rounded-md text-xs font-medium transition shadow-xs flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>{{ __('admin.remove_image') }}</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Local File Upload Area -->
    <div @class(['space-y-3', 'hidden' => $source !== 'local'])>
        <!-- Drag & Drop Zone -->
        <div class="relative border-2 border-dashed border-brand-sand hover:border-brand-copper rounded-xl p-6 text-center transition bg-brand-ivory/50 hover:bg-brand-ivory">
            <input type="file"
                   id="{{ $uniqueId }}"
                   wire:model="{{ $fileModel }}"
                   accept="{{ $acceptTypes }}"
                   class="sr-only">

            <!-- Loading overlay -->
            <div wire:loading.flex wire:target="{{ $fileModel }}" class="absolute inset-0 bg-white/90 backdrop-blur-xs rounded-xl flex-col items-center justify-center gap-2 z-10">
                <svg class="animate-spin h-6 w-6 text-brand-copper" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span class="text-xs font-semibold text-brand-charcoal">{{ __('admin.uploading') }}</span>
            </div>

            <label for="{{ $uniqueId }}" class="cursor-pointer block">
                <div class="mx-auto w-12 h-12 text-brand-copper/70 mb-2">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-brand-charcoal">
                    {{ $allowVideo ? __('admin.drag_drop_media') ?? 'اسحب وأفلت صورة أو فيديو هنا، أو استعرض الملفات' : __('admin.drag_drop_image') }}
                </p>
                <p class="text-[11px] text-brand-charcoal/70 mt-1">
                    {{ $allowVideo ? 'يدعم الصور (PNG, JPG, WebP) وملفات الفيديو (MP4, WebM حتى 50MB)' : __('admin.supported_formats_hint') }}
                </p>
                <span class="mt-3 inline-block px-3.5 py-1.5 bg-white border border-brand-sand rounded-lg text-xs font-medium text-brand-charcoal hover:border-brand-copper hover:text-brand-copper transition shadow-xs">
                    {{ __('admin.browse') ?? 'تصفح الملفات' }}
                </span>
            </label>
        </div>

        <!-- Newly Uploaded Temporary File Preview -->
        @if ($file)
            @php
                $isTempImage = false;
                try {
                    $mime = $file->getMimeType() ?? '';
                    $isTempImage = str_starts_with($mime, 'image/');
                } catch (\Throwable $e) {
                    $isTempImage = false;
                }
            @endphp
            <div class="flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-md overflow-hidden bg-white border border-emerald-300 shrink-0 flex items-center justify-center">
                        @if($isTempImage)
                            <img src="{{ $file->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                        @else
                            <svg class="w-7 h-7 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-emerald-900 block">
                            {{ $isTempImage ? __('admin.image_preview') : 'معاينة ملف الفيديو' }}
                        </span>
                        <span class="text-[11px] text-emerald-700">
                            {{ $file->getClientOriginalName() }} ({{ round($file->getSize() / 1024, 1) }} KB)
                        </span>
                    </div>
                </div>
                <button type="button"
                        wire:click="$set('{{ $fileModel }}', null)"
                        class="text-xs text-rose-600 hover:text-rose-800 font-medium px-2.5 py-1 hover:bg-rose-50 rounded transition">
                    {{ __('admin.clear_file') }}
                </button>
            </div>
        @endif

        @error($fileModel)
            <span class="text-xs text-rose-600 font-medium block mt-1">{{ $message }}</span>
        @enderror
    </div>

    <!-- External URL Area -->
    <div @class(['space-y-3', 'hidden' => $source !== 'external'])>
        <div>
            <label class="block text-xs font-semibold uppercase text-brand-charcoal mb-1">
                {{ $allowVideo ? __('admin.external_media_url') ?? 'رابط خارجي (صورة أو فيديو)' : __('admin.external_image') }}
            </label>
            <div class="relative rounded-lg shadow-xs">
                <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none text-brand-charcoal/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                </div>
                <input type="url"
                       wire:model.live.debounce.400ms="{{ $urlModel }}"
                       dir="ltr"
                       placeholder="{{ $allowVideo ? 'https://youtube.com/watch?v=... or https://vimeo.com/... or https://example.com/video.mp4 or https://images.unsplash.com/...' : 'https://images.unsplash.com/... or https://example.com/image.jpg' }}"
                       class="block w-full ps-9 pe-3 py-2 border rounded-lg text-xs font-mono focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper border-brand-sand">
            </div>
            <p class="text-[11px] text-brand-charcoal/70 mt-1">
                {{ $allowVideo ? 'يدعم روابط الصور المباشرة (JPG, PNG, WebP) وروابط الفيديو (YouTube, Vimeo, Cloudinary, MP4, WebM)' : __('admin.external_image_url_hint') }}
            </p>
            @error($urlModel)
                <span class="text-xs text-rose-600 font-medium block mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Live External Preview -->
        @if(!empty($url))
            <div class="p-3 bg-brand-ivory border border-brand-sand rounded-xl">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-brand-charcoal block">
                        {{ $urlIsVideo ? 'معاينة الفيديو' : __('admin.image_preview') }}
                    </span>
                    @if($urlVideoType)
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-brand-copper/10 text-brand-copper border border-brand-copper/30">
                            {{ $urlVideoType }}
                        </span>
                    @endif
                </div>

                @if($urlIsVideo)
                    @if($urlVideoType === 'direct')
                        {{-- Direct Video Player Preview --}}
                        <div class="rounded-lg overflow-hidden bg-black max-w-md aspect-video relative flex items-center justify-center">
                            <video src="{{ $url }}"
                                   controls
                                   preload="metadata"
                                   playsinline
                                   class="w-full h-full object-contain"
                                   onerror="this.style.display='none'; document.getElementById('url_fallback_{{ $uniqueId }}').classList.remove('hidden');">
                            </video>
                            <div id="url_fallback_{{ $uniqueId }}" class="hidden absolute inset-0 bg-brand-sand-light flex flex-col items-center justify-center p-3 text-center text-xs text-rose-500">
                                <svg class="w-6 h-6 mb-1 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <span>تعذر تحميل ملف الفيديو من هذا الرابط</span>
                            </div>
                        </div>
                    @elseif(!empty($urlVideoThumb))
                        {{-- YouTube / Vimeo Thumbnail Preview --}}
                        <div class="relative w-full max-w-xs h-36 rounded-lg overflow-hidden bg-black border border-brand-sand group">
                            <img src="{{ $urlVideoThumb }}"
                                 alt="Video Thumbnail"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <span class="w-10 h-10 rounded-full bg-white/90 text-brand-copper flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5 ms-0.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    @else
                        {{-- Fallback Video Placeholder --}}
                        <div class="relative w-full max-w-xs h-28 rounded-lg overflow-hidden bg-[#3B3029] border border-brand-sand flex flex-col items-center justify-center text-white">
                            <svg class="w-8 h-8 text-[#A85F3D] mb-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                            <span class="text-xs font-bold">{{ $urlVideoType ?? 'Video' }}</span>
                        </div>
                    @endif
                @else
                    {{-- Standard Image Live Preview --}}
                    <div class="relative w-full max-w-xs h-36 rounded-lg overflow-hidden bg-white border border-brand-sand">
                        <img src="{{ $url }}"
                             alt="External Preview"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; document.getElementById('url_fallback_{{ $uniqueId }}').classList.remove('hidden');">
                        <div id="url_fallback_{{ $uniqueId }}" class="hidden absolute inset-0 bg-brand-sand-light flex flex-col items-center justify-center p-3 text-center text-xs text-rose-500">
                            <svg class="w-6 h-6 mb-1 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <span>{{ __('admin.image_preview_failed') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
