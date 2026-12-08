@props([
    'href',
    'icon',
    'label',
    'active' => false,
    'badge' => null,
    'nested' => false,
])

<div class="relative group/nav">
    <a
        href="{{ $href }}"
        @if($active) aria-current="page" @endif
        @mouseenter="showTooltip($el, @js($label), {{ $badge !== null && $badge > 0 ? (int) $badge : 'null' }})"
        @mouseleave="hideTooltip()"
        @focus="showTooltip($el, @js($label), {{ $badge !== null && $badge > 0 ? (int) $badge : 'null' }})"
        @blur="hideTooltip()"
        :class="collapsed ? 'lg:justify-center lg:px-2' : ''"
        class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-150 {{ $nested ? 'ps-4 text-[13px]' : '' }} {{ $active ? 'active shadow-xs' : '' }}"
    >
        <x-ui.icon
            :name="$icon"
            class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-brand-ivory' : 'text-brand-sand/80 group-hover/nav:text-brand-ivory' }}"
        />

        <span
            class="flex-1 truncate"
            :class="collapsed ? 'lg:hidden' : ''"
        >
            {{ $label }}
        </span>

        @if($badge !== null && $badge > 0)
            <span
                :class="collapsed ? 'lg:hidden' : ''"
                class="px-1.5 py-0.5 text-[11px] leading-none rounded-full font-bold tabular-nums {{ $active ? 'bg-brand-ivory text-brand-copper' : 'bg-brand-copper text-brand-ivory' }}"
            >
                {{ $badge }}
            </span>
            <span
                x-show="collapsed"
                x-cloak
                class="hidden lg:block absolute top-1.5 end-1.5 w-2 h-2 rounded-full bg-brand-copper ring-2 ring-brand-charcoal"
                aria-hidden="true"
            ></span>
        @endif
    </a>
</div>
