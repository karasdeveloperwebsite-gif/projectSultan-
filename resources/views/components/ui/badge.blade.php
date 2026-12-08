@props([
    'variant' => 'neutral',
    'dot' => false,
])

@php
    $variants = [
        'neutral' => 'bg-surface-subtle text-ink-muted border-line',
        'success' => 'bg-brand-sage-light text-[#2E4E2C] border-brand-sage/35',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
        'danger' => 'bg-rose-50 text-rose-800 border-rose-200',
        'info' => 'bg-sky-50 text-sky-800 border-sky-200',
        'featured' => 'bg-brand-copper-light text-brand-copper border-brand-copper/30',
    ];

    $dotColors = [
        'neutral' => 'bg-ink-muted',
        'success' => 'bg-brand-sage',
        'warning' => 'bg-amber-600',
        'danger' => 'bg-rose-600',
        'info' => 'bg-sky-600',
        'featured' => 'bg-brand-copper',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap ' . ($variants[$variant] ?? $variants['neutral'])]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColors[$variant] ?? $dotColors['neutral'] }}" aria-hidden="true"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
