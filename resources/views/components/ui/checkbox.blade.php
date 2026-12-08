@props([
    'label' => null,
    'description' => null,
    'name' => null,
    'id' => null,
    'error' => null,
])

@php
    $checkboxId = $id ?? ($name ? str_replace(['.', '[', ']'], ['_', '_', ''], $name) : 'checkbox_' . uniqid());
    $resolvedError = $error ?? ($name ? $errors->first($name) : null);
@endphp

<div>
    <label for="{{ $checkboxId }}" class="inline-flex items-start gap-2.5 cursor-pointer select-none">
        <input
            id="{{ $checkboxId }}"
            type="checkbox"
            @if($name) name="{{ $name }}" @endif
            {{ $attributes->merge([
                'class' => 'mt-0.5 h-4 w-4 rounded border-line text-primary focus:ring-2 focus:ring-primary/25 focus:ring-offset-0 transition-colors cursor-pointer disabled:opacity-50',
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

    @if($resolvedError)
        <p class="mt-1 text-xs font-medium text-error">{{ $resolvedError }}</p>
    @endif
</div>
