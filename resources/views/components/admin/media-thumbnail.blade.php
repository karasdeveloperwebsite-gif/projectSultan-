@props([
    'media' => null,
    'url' => null,
    'alt' => '',
    'class' => 'w-10 h-10',
    'rounded' => 'rounded',
    'type' => 'fabric', // 'fabric' or 'avatar'
])

@php
    $targetUrl = $url;
    if (empty($targetUrl) && $media) {
        $targetUrl = $media->url;
    }
    $altText = !empty($alt) ? $alt : ($media?->alt_text ?? ($type === 'avatar' ? 'Avatar' : 'Thumbnail'));
    $fallbackUrl = $type === 'avatar' ? asset('images/placeholder-avatar.webp') : asset('images/placeholder-fabric.webp');

    $videoService = app(\App\Services\VideoService::class);
    $isVideo = $media?->is_video ?? $videoService->isVideo($targetUrl);
    $videoType = $isVideo ? ($media?->video_type ?? $videoService->detectType($targetUrl)) : null;
    $thumbnailUrl = $isVideo ? ($media?->thumbnail_url ?? $videoService->getThumbnailUrl($targetUrl)) : null;
@endphp

<div class="relative inline-block shrink-0 overflow-hidden bg-brand-ivory border border-brand-sand/70 {{ $rounded }} {{ $class }}">
    @if(!empty($targetUrl))
        @if($isVideo)
            {{-- Video Preview --}}
            @if(!empty($thumbnailUrl))
                <img src="{{ $thumbnailUrl }}"
                     alt="{{ $altText }}"
                     loading="lazy"
                     class="w-full h-full object-cover transition-opacity duration-200"
                     onerror="this.onerror=null; this.src='{{ $fallbackUrl }}'; this.classList.add('opacity-90');">
            @else
                <video src="{{ $targetUrl }}#t=0.5"
                       preload="metadata"
                       muted
                       playsinline
                       class="w-full h-full object-cover pointer-events-none"
                       onerror="this.style.display='none'; if(this.nextElementSibling){ this.nextElementSibling.classList.remove('hidden'); }">
                </video>
                <div class="hidden absolute inset-0 w-full h-full flex flex-col items-center justify-center bg-[#3B3029]/80 text-[#FAF7F1] p-1 text-center">
                    <svg class="w-6 h-6 text-[#A85F3D]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                    <span class="text-[9px] font-bold uppercase tracking-wider mt-0.5">Video</span>
                </div>
            @endif

            {{-- Play Badge Overlay --}}
            <div class="absolute inset-0 bg-black/20 flex items-center justify-center pointer-events-none">
                <span class="w-6 h-6 rounded-full bg-white/90 text-brand-copper flex items-center justify-center shadow-xs">
                    <svg class="w-3.5 h-3.5 ms-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </span>
            </div>
            @if($videoType)
                <span class="absolute bottom-1 end-1 px-1 py-0.5 text-[8px] font-bold uppercase bg-black/70 text-white rounded">
                    {{ $videoType }}
                </span>
            @endif
        @else
            {{-- Standard Image --}}
            <img src="{{ $targetUrl }}"
                 alt="{{ $altText }}"
                 loading="lazy"
                 class="w-full h-full object-cover transition-opacity duration-200"
                 onerror="this.onerror=null; this.src='{{ $fallbackUrl }}'; this.classList.add('opacity-90');">
        @endif
    @else
        <div class="w-full h-full flex items-center justify-center bg-brand-sand-light text-brand-copper/60">
            @if($type === 'avatar')
                <svg class="w-1/2 h-1/2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            @else
                <svg class="w-1/2 h-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            @endif
        </div>
    @endif
</div>
