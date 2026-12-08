@props([
    'align' => 'end',
    'width' => 'w-48',
])

@php
    $alignmentClass = $align === 'start' ? 'start-0' : 'end-0';
@endphp

<div
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="relative inline-block text-start"
>
    <div @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click="open = false"
        class="absolute {{ $alignmentClass }} z-30 mt-2 {{ $width }} rounded-xl bg-surface border border-line shadow-sm py-1 focus:outline-none"
        role="menu"
    >
        {{ $slot }}
    </div>
</div>
