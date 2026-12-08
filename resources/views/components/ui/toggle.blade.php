@props([
    'label' => null,
    'description' => null,
    'name' => null,
    'id' => null,
])

@php
    $toggleId = $id ?? ($name ? str_replace(['.', '[', ']'], ['_', '_', ''], $name) : 'toggle_' . uniqid());
@endphp

<label for="{{ $toggleId }}" class="inline-flex items-center justify-between gap-3 cursor-pointer select-none">
    @if($label || $description)
        <span class="flex flex-col">
            @if($label)
                <span class="text-sm font-medium text-ink">{{ $label }}</span>
            @endif
            @if($description)
                <span class="text-xs text-ink-muted mt-0.5">{{ $description }}</span>
            @endif
        </span>
    @endif

    <span class="relative inline-flex items-center shrink-0">
        <input
            id="{{ $toggleId }}"
            type="checkbox"
            role="switch"
            @if($name) name="{{ $name }}" @endif
            {{ $attributes->merge(['class' => 'sr-only peer']) }}
        />
        <span class="w-10 h-6 rounded-full bg-brand-sand transition-colors duration-150 peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2 peer-disabled:opacity-50"></span>
        <span class="pointer-events-none absolute top-1 start-1 h-4 w-4 rounded-full bg-white shadow-xs transition-transform duration-150 ltr:peer-checked:translate-x-4 rtl:peer-checked:-translate-x-4"></span>
    </span>
</label>
