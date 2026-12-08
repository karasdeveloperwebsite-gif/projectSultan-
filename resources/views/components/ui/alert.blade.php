@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
    $styles = [
        'success' => [
            'box' => 'bg-brand-sage-light border-brand-sage/40 text-ink',
            'icon' => 'check-circle-2',
            'iconColor' => 'text-success',
            'role' => 'status',
        ],
        'warning' => [
            'box' => 'bg-amber-50 border-amber-200 text-amber-900',
            'icon' => 'alert-triangle',
            'iconColor' => 'text-warning',
            'role' => 'alert',
        ],
        'error' => [
            'box' => 'bg-rose-50 border-rose-200 text-rose-900',
            'icon' => 'alert-circle',
            'iconColor' => 'text-error',
            'role' => 'alert',
        ],
        'info' => [
            'box' => 'bg-sky-50 border-sky-200 text-sky-900',
            'icon' => 'info',
            'iconColor' => 'text-info',
            'role' => 'status',
        ],
    ];
    $cfg = $styles[$variant] ?? $styles['info'];
@endphp

<div
    x-data="{ visible: true }"
    x-show="visible"
    role="{{ $cfg['role'] }}"
    {{ $attributes->merge(['class' => 'p-4 rounded-xl border text-sm flex items-start justify-between gap-3 shadow-xs ' . $cfg['box']]) }}
>
    <div class="flex items-start gap-2.5 min-w-0">
        <x-ui.icon :name="$cfg['icon']" class="w-5 h-5 mt-0.5 {{ $cfg['iconColor'] }}" />
        <div class="min-w-0">
            @if($title)
                <p class="font-bold leading-snug">{{ $title }}</p>
            @endif
            <div class="font-medium leading-relaxed">{{ $slot }}</div>
        </div>
    </div>

    @if($dismissible)
        <button
            type="button"
            @click="visible = false"
            aria-label="{{ __('admin.close') }}"
            class="h-7 w-7 inline-flex items-center justify-center rounded-md opacity-70 hover:opacity-100 transition-opacity shrink-0"
        >
            <x-ui.icon name="x" class="w-4 h-4" />
        </button>
    @endif
</div>
