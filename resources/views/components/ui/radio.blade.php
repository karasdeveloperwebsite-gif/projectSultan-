@props([
    'label' => null,
    'description' => null,
    'name' => null,
    'id' => null,
    'value' => null,
])

@php
    $radioId = $id ?? ($name ? str_replace(['.', '[', ']'], ['_', '_', ''], $name) . '_' . ($value ?? uniqid()) : 'radio_' . uniqid());
@endphp

<label for="{{ $radioId }}" class="inline-flex items-start gap-2.5 cursor-pointer select-none">
    <input
        id="{{ $radioId }}"
        type="radio"
        @if($name) name="{{ $name }}" @endif
        @if($value !== null) value="{{ $value }}" @endif
        {{ $attributes->merge([
            'class' => 'mt-0.5 h-4 w-4 border-line text-primary focus:ring-2 focus:ring-primary/25 focus:ring-offset-0 transition-colors cursor-pointer disabled:opacity-50',
        ]) }}
    />
    @if($label || $description)
        <span class="flex flex-col">
            @if($label)
                <span class="text-sm font-medium text-ink leading-snug">{{ $label }}</span>
            @endif
            @if($description)
                <span class="text-xs text-ink-muted mt-0.5">{{ $description }}</span>
            @endif
        </span>
    @endif
</label>
