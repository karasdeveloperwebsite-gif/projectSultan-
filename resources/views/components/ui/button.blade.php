@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'icon' => null,
    'iconPosition' => 'start',
    'iconOnly' => false,
    'loading' => false,
    'loadingTarget' => null,
])

@php
    $variants = [
        'primary' => 'bg-primary text-on-primary hover:bg-primary-hover border border-transparent shadow-xs focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2',
        'secondary' => 'bg-surface-subtle text-ink hover:bg-brand-sand border border-line shadow-xs focus-visible:ring-2 focus-visible:ring-ring',
        'outline' => 'bg-surface text-ink hover:bg-background border border-line shadow-xs focus-visible:ring-2 focus-visible:ring-ring',
        'danger' => 'bg-error text-white hover:bg-rose-800 border border-transparent shadow-xs focus-visible:ring-2 focus-visible:ring-error focus-visible:ring-offset-2',
        'ghost' => 'bg-transparent text-ink-muted hover:text-ink hover:bg-surface-subtle border border-transparent focus-visible:ring-2 focus-visible:ring-ring',
    ];

    $sizes = $iconOnly ? [
        'sm' => 'h-8 w-8 p-0',
        'md' => 'h-9 w-9 p-0',
        'lg' => 'h-11 w-11 p-0',
    ] : [
        'sm' => 'h-8 px-3 text-xs gap-1.5',
        'md' => 'h-10 px-4 text-sm gap-2',
        'lg' => 'h-11 px-5 text-sm gap-2',
    ];

    $baseClasses = 'inline-flex items-center justify-center font-semibold rounded-lg transition-colors duration-150 disabled:opacity-50 disabled:pointer-events-none select-none whitespace-nowrap';
    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon && $iconPosition === 'start')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
        @unless($iconOnly)
            <span>{{ $slot }}</span>
        @else
            {{ $slot }}
        @endunless
        @if($icon && $iconPosition === 'end')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        @if($loadingTarget) wire:loading.attr="disabled" wire:target="{{ $loadingTarget }}" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if($loadingTarget)
            <x-ui.icon name="loader-2" class="w-4 h-4 animate-spin" wire:loading wire:target="{{ $loadingTarget }}" />
        @elseif($loading)
            <x-ui.icon name="loader-2" class="w-4 h-4 animate-spin" />
        @elseif($icon && $iconPosition === 'start')
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif

        @unless($iconOnly)
            <span>{{ $slot }}</span>
        @else
            {{ $slot }}
        @endunless

        @if($icon && $iconPosition === 'end' && !$loading)
            <x-ui.icon :name="$icon" class="w-4 h-4" />
        @endif
    </button>
@endif
