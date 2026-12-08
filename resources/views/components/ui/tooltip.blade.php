@props([
    'text',
    'position' => 'top',
])

@php
    $positions = [
        'top' => 'bottom-full start-1/2 ltr:-translate-x-1/2 rtl:translate-x-1/2 mb-2',
        'bottom' => 'top-full start-1/2 ltr:-translate-x-1/2 rtl:translate-x-1/2 mt-2',
        'end' => 'top-1/2 -translate-y-1/2 start-full ms-2.5',
        'start' => 'top-1/2 -translate-y-1/2 end-full me-2.5',
    ];
    $posClass = $positions[$position] ?? $positions['top'];
@endphp

<div class="relative inline-flex group/tooltip">
    {{ $slot }}
    <span
        role="tooltip"
        class="pointer-events-none invisible opacity-0 group-hover/tooltip:visible group-hover/tooltip:opacity-100 group-focus-within/tooltip:visible group-focus-within/tooltip:opacity-100 transition-opacity duration-150 absolute {{ $posClass }} z-40 px-2.5 py-1 rounded-md bg-brand-charcoal-dark text-brand-ivory text-xs font-medium whitespace-nowrap shadow-sm border border-brand-charcoal-muted/30"
    >
        {{ $text }}
    </span>
</div>
