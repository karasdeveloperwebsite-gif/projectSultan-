@props([
    'media' => null,
    'url' => null,
    'alt' => '',
    'class' => 'w-10 h-10',
    'rounded' => 'rounded',
    'type' => 'fabric', // 'fabric' or 'avatar'
])

@php
    $imageUrl = $url;
    if (empty($imageUrl) && $media) {
        $imageUrl = $media->url;
    }
    $altText = !empty($alt) ? $alt : ($media?->alt_text ?? ($type === 'avatar' ? 'Avatar' : 'Thumbnail'));
    $fallbackUrl = $type === 'avatar' ? asset('images/placeholder-avatar.webp') : asset('images/placeholder-fabric.webp');
@endphp

<div class="relative inline-block shrink-0 overflow-hidden bg-brand-ivory border border-brand-sand/70 {{ $rounded }} {{ $class }}">
    @if(!empty($imageUrl))
        <img src="{{ $imageUrl }}"
             alt="{{ $altText }}"
             loading="lazy"
             class="w-full h-full object-cover transition-opacity duration-200"
             onerror="this.onerror=null; this.src='{{ $fallbackUrl }}'; this.classList.add('opacity-90');">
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
