@props([
    'label',
    'active' => false,
    'defaultOpen' => true,
])

<div
    x-data="{ open: {{ ($active || $defaultOpen) ? 'true' : 'false' }} }"
    class="pt-3 first:pt-0"
>
    {{-- Expanded Group Toggle Header --}}
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        :class="collapsed ? 'lg:hidden' : ''"
        class="w-full flex items-center justify-between px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-brand-sand/65 hover:text-brand-sand transition-colors select-none"
    >
        <span>{{ $label }}</span>
        <x-ui.icon
            name="chevron-down"
            class="w-3.5 h-3.5 transition-transform duration-150"
            ::class="open ? 'rotate-0' : 'ltr:-rotate-90 rtl:rotate-90'"
        />
    </button>

    {{-- Collapsed Divider --}}
    <div
        x-show="collapsed"
        x-cloak
        class="hidden lg:block mx-3 my-2 border-t border-brand-charcoal-muted/35"
        aria-hidden="true"
    ></div>

    {{-- Group Items (always visible when collapsed on desktop so icons stay accessible) --}}
    <div
        x-show="open || collapsed"
        class="space-y-1"
    >
        {{ $slot }}
    </div>
</div>
