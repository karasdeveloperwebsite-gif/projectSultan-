@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'rows' => 4,
    'required' => false,
    'helper' => null,
    'error' => null,
])

@php
    $textareaId = $id ?? ($name ? str_replace(['.', '[', ']'], ['_', '_', ''], $name) : 'textarea_' . uniqid());
    $resolvedError = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($resolvedError);
    $describedBy = collect([
        $helper ? $textareaId . '_helper' : null,
        $hasError ? $textareaId . '_error' : null,
    ])->filter()->implode(' ');
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $textareaId }}" class="block text-xs font-semibold text-ink mb-1.5">
            <span>{{ $label }}</span>
            @if($required)
                <span class="text-error ms-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        rows="{{ $rows }}"
        @if($name) name="{{ $name }}" @endif
        @if($required) required @endif
        @if($hasError) aria-invalid="true" @endif
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border bg-surface px-3 py-2 text-sm text-ink placeholder:text-ink-muted/60 transition-colors duration-150 focus:outline-none focus:ring-2 disabled:bg-surface-subtle disabled:opacity-60 '
                . ($hasError
                    ? 'border-error focus:border-error focus:ring-error/20'
                    : 'border-line focus:border-primary focus:ring-primary/20'),
        ]) }}
    >{{ $slot }}</textarea>

    @if($helper && !$hasError)
        <p id="{{ $textareaId }}_helper" class="mt-1.5 text-xs text-ink-muted">{{ $helper }}</p>
    @endif

    @if($hasError)
        <p id="{{ $textareaId }}_error" class="mt-1.5 text-xs font-medium text-error">{{ $resolvedError }}</p>
    @endif
</div>
