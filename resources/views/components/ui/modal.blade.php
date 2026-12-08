@props([
    'name' => null,
    'title' => null,
    'maxWidth' => 'lg',
])

@php
    $maxWidths = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ];
    $widthClass = $maxWidths[$maxWidth] ?? $maxWidths['lg'];
@endphp

<div
    x-data="{ show: @if($attributes->wire('model')->value()) @entangle($attributes->wire('model')) @else false @endif }"
    @if($name)
        x-on:open-modal.window="if ($event.detail === '{{ $name }}') show = true"
        x-on:close-modal.window="if ($event.detail === '{{ $name }}') show = false"
    @endif
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    @if($title) aria-labelledby="modal-title-{{ $name ?? 'dialog' }}" @endif
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="show = false"
        class="fixed inset-0 bg-brand-charcoal-dark/50 backdrop-blur-[2px]"
        aria-hidden="true"
    ></div>

    {{-- Dialog Panel --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative w-full {{ $widthClass }} rounded-xl bg-surface border border-line shadow-md overflow-hidden z-10"
    >
        @if($title || isset($header))
            <div class="px-5 py-4 border-b border-line-subtle flex items-center justify-between gap-4">
                @if(isset($header))
                    {{ $header }}
                @else
                    <h3 id="modal-title-{{ $name ?? 'dialog' }}" class="text-base font-bold text-ink">
                        {{ $title }}
                    </h3>
                @endif
                <button
                    type="button"
                    @click="show = false"
                    aria-label="{{ __('admin.close') }}"
                    class="h-8 w-8 inline-flex items-center justify-center rounded-lg text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                >
                    <x-ui.icon name="x" class="w-4 h-4" />
                </button>
            </div>
        @endif

        <div class="p-5 max-h-[75vh] overflow-y-auto custom-scrollbar">
            {{ $slot }}
        </div>

        @if(isset($footer))
            <div class="px-5 py-3.5 border-t border-line-subtle bg-background/50 flex items-center justify-end gap-2">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
