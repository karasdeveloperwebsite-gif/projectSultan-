@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'text',
    'required' => false,
    'helper' => null,
    'error' => null,
    'icon' => null,
])

@php
    $inputId = $id ?? ($name ? str_replace(['.', '[', ']'], ['_', '_', ''], $name) : 'input_' . uniqid());
    $resolvedError = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($resolvedError);
    $describedBy = collect([
        $helper ? $inputId . '_helper' : null,
        $hasError ? $inputId . '_error' : null,
    ])->filter()->implode(' ');
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $inputId }}" class="block text-xs font-semibold text-ink mb-1.5">
            <span>{{ $label }}</span>
            @if($required)
                <span class="text-error ms-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if($icon)
            <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-ink-muted">
                <x-ui.icon :name="$icon" class="w-4 h-4" />
            </div>
        @endif

        <input
            id="{{ $inputId }}"
            type="{{ $type }}"
            @if($name) name="{{ $name }}" @endif
            @if($required) required @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge([
                'class' => 'w-full min-h-[2.5rem] rounded-lg border bg-surface px-3 py-2 text-sm text-ink placeholder:text-ink-muted/60 transition-colors duration-150 focus:outline-none focus:ring-2 disabled:bg-surface-subtle disabled:opacity-60 '
                    . ($icon ? 'ps-9 ' : '')
                    . ($hasError
                        ? 'border-error focus:border-error focus:ring-error/20'
                        : 'border-line focus:border-primary focus:ring-primary/20'),
            ]) }}
        />
    </div>

    @if($helper && !$hasError)
        <p id="{{ $inputId }}_helper" class="mt-1.5 text-xs text-ink-muted">{{ $helper }}</p>
    @endif

    @if($hasError)
        <p id="{{ $inputId }}_error" class="mt-1.5 text-xs font-medium text-error">{{ $resolvedError }}</p>
    @endif
</div>
