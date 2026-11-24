@props([
    'maxHeight' => '44px',
    'maxWidth' => '150px',
    'containerClass' => 'inline-flex items-center gap-2',
    'textClass' => 'text-sm font-bold tracking-tight',
    'subtitleClass' => 'text-[9px] tracking-widest uppercase font-semibold',
    'showSubtitle' => true,
    'dark' => false,
])

@php
    $logoUrl = \App\Models\Setting::logoUrl();
    $siteName = \App\Models\Setting::get('site_name', __('common.app_name'));
    $tagline = \App\Models\Setting::get('site_tagline', '');
    $defaultTextColor = $dark ? 'text-[#FAF7F1]' : 'text-[#3B3029]';
    $defaultSubColor = $dark ? 'text-[#E9DDCC]' : 'text-[#A85F3D]';
@endphp

<div class="{{ $containerClass }} select-none overflow-hidden shrink-0" style="max-height: {{ $maxHeight }}; max-width: {{ $maxWidth }};">
    @if(!empty($logoUrl))
        <img src="{{ $logoUrl }}"
             alt="{{ $siteName }}"
             loading="eager"
             style="max-height: {{ $maxHeight }}; max-width: {{ $maxWidth }}; width: auto; height: auto; object-fit: contain; display: block;"
             class="object-contain block transition-opacity duration-200"
             onerror="this.style.display='none'; if(this.nextElementSibling){ this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex'); }">

        <div class="hidden flex-col leading-tight truncate">
            <span class="{{ $textClass }} {{ $defaultTextColor }} truncate">{{ $siteName }}</span>
            @if($showSubtitle && !empty($tagline))
                <span class="{{ $subtitleClass }} {{ $defaultSubColor }} truncate">{{ $tagline }}</span>
            @endif
        </div>
    @else
        <div class="flex items-center gap-2 truncate">
            <div class="w-8 h-8 min-w-[32px] rounded-lg flex items-center justify-center font-bold text-sm shadow-xs shrink-0 transition"
                 style="background-color: {{ $dark ? '#A85F3D' : '#F5EEE4' }}; color: {{ $dark ? '#FAF7F1' : '#A85F3D' }}; border: 1px solid {{ $dark ? '#A85F3D' : '#E9DDCC' }};">
                س
            </div>
            <div class="flex flex-col leading-tight truncate">
                <span class="{{ $textClass }} {{ $defaultTextColor }} truncate">{{ $siteName }}</span>
                @if($showSubtitle)
                    <span class="{{ $subtitleClass }} {{ $defaultSubColor }} truncate">{{ $tagline ?: (current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics') }}</span>
                @endif
            </div>
        </div>
    @endif
</div>
