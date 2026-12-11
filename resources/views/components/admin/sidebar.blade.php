@php
    $unreadCount = \App\Models\ContactMessage::unread()->count();
@endphp

{{-- Mobile Backdrop --}}
<div
    x-show="mobileOpen"
    x-cloak
    x-transition:enter="transition-opacity ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="mobileOpen = false"
    class="fixed inset-0 z-30 bg-brand-charcoal-dark/50 backdrop-blur-[1px] lg:hidden"
    aria-hidden="true"
></div>

{{-- Admin Sidebar --}}
<aside
    aria-label="{{ __('admin.admin_panel') }}"
    :class="[
        collapsed ? 'lg:w-[4.5rem]' : 'lg:w-64',
        mobileOpen ? 'translate-x-0' : 'max-lg:ltr:-translate-x-full max-lg:rtl:translate-x-full lg:translate-x-0'
    ]"
    class="admin-sidebar fixed inset-y-0 start-0 z-40 w-64 lg:static flex flex-col shrink-0 h-full border-e border-[#241D18] select-none shadow-md transition-[width,transform] duration-200 ease-out"
>
    {{-- Brand Header & Collapse/Close Controls --}}
    <div
        :class="collapsed ? 'lg:justify-center lg:px-2' : ''"
        class="h-14 px-3.5 shrink-0 flex items-center justify-between gap-2 bg-[#2E251F] border-b border-[#241D18]"
    >
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-2 overflow-hidden min-w-0"
            :class="collapsed ? 'lg:hidden' : ''"
        >
            <x-brand-logo :dark="true" maxHeight="34px" maxWidth="124px" />
        </a>

        <span
            :class="collapsed ? 'lg:hidden' : ''"
            class="text-[10px] px-2 py-0.5 rounded font-bold tracking-wider uppercase shrink-0 bg-brand-charcoal text-brand-sand border border-[#4F4137]"
        >
            {{ __('admin.admin') }}
        </span>

        {{-- Desktop Collapse / Expand Toggle --}}
        <button
            type="button"
            @click="toggleCollapse()"
            :aria-expanded="(!collapsed).toString()"
            :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            class="hidden lg:inline-flex h-9 w-9 items-center justify-center rounded-lg text-brand-sand/85 hover:text-brand-ivory hover:bg-brand-charcoal-muted/40 transition-colors shrink-0"
        >
            <x-ui.icon name="panel-left-close" class="w-[18px] h-[18px] rtl:rotate-180" x-show="!collapsed" />
            <x-ui.icon name="panel-left-open" class="w-[18px] h-[18px] rtl:rotate-180" x-show="collapsed" x-cloak />
        </button>

        {{-- Mobile Close Button --}}
        <button
            type="button"
            @click="mobileOpen = false"
            aria-label="{{ __('admin.close') }}"
            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg text-brand-sand/80 hover:text-brand-ivory hover:bg-brand-charcoal-muted/40 transition-colors shrink-0"
        >
            <x-ui.icon name="x" class="w-5 h-5" />
        </button>
    </div>

    {{-- Scrollable Navigation --}}
    <nav class="admin-sidebar-scroll flex-1 p-2.5 space-y-1 overflow-y-auto">
        {{-- Primary Overview --}}
        <x-admin.sidebar-item
            :href="route('admin.dashboard')"
            icon="layout-dashboard"
            :label="__('admin.dashboard')"
            :active="request()->routeIs('admin.dashboard')"
        />
        <x-admin.sidebar-item
            :href="route('admin.analytics')"
            icon="bar-chart-3"
            :label="__('admin.analytics')"
            :active="request()->routeIs('admin.analytics')"
        />

        {{-- Catalog Group --}}
        <x-admin.sidebar-group
            :label="__('admin.catalog')"
            :active="request()->routeIs('admin.categories*', 'admin.products*', 'admin.collections*')"
        >
            <x-admin.sidebar-item
                :href="route('admin.categories')"
                icon="folder-tree"
                :label="__('admin.categories')"
                :active="request()->routeIs('admin.categories*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.products')"
                icon="package"
                :label="__('admin.products')"
                :active="request()->routeIs('admin.products*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.product-colors')"
                icon="palette"
                :label="__('admin.product_colors')"
                :active="request()->routeIs('admin.product-colors')"
            />
            <x-admin.sidebar-item
                :href="route('admin.collections')"
                icon="layers"
                :label="__('admin.collections')"
                :active="request()->routeIs('admin.collections*')"
            />
        </x-admin.sidebar-group>

        {{-- Showcase Group --}}
        <x-admin.sidebar-group
            :label="__('admin.showcase')"
            :active="request()->routeIs('admin.sliders*', 'admin.gallery*', 'admin.customer-reviews*')"
        >
            <x-admin.sidebar-item
                :href="route('admin.sliders')"
                icon="images"
                :label="__('admin.sliders')"
                :active="request()->routeIs('admin.sliders*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.gallery')"
                icon="gallery-horizontal"
                :label="__('admin.gallery')"
                :active="request()->routeIs('admin.gallery*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.customer-reviews')"
                icon="message-square-quote"
                :label="__('admin.customer_reviews')"
                :active="request()->routeIs('admin.customer-reviews*')"
            />
        </x-admin.sidebar-group>

        {{-- Content & Inquiries Group --}}
        <x-admin.sidebar-group
            :label="__('admin.content')"
            :active="request()->routeIs('admin.pages*', 'admin.inquiries*')"
        >
            <x-admin.sidebar-item
                :href="route('admin.pages')"
                icon="file-text"
                :label="__('admin.pages')"
                :active="request()->routeIs('admin.pages*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.inquiries')"
                icon="mail"
                :label="__('admin.inquiries')"
                :active="request()->routeIs('admin.inquiries*')"
                :badge="$unreadCount"
            />
        </x-admin.sidebar-group>

        {{-- System Group --}}
        <x-admin.sidebar-group
            :label="__('admin.system')"
            :active="request()->routeIs('admin.settings*', 'admin.profile*', 'admin.sections*')"
        >
            <x-admin.sidebar-item
                :href="route('admin.settings')"
                icon="settings"
                :label="__('admin.settings')"
                :active="request()->routeIs('admin.settings*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.profile')"
                icon="user-cog"
                :label="__('admin.profile')"
                :active="request()->routeIs('admin.profile*')"
            />
            <x-admin.sidebar-item
                :href="route('admin.sections')"
                icon="layout-template"
                :label="__('admin.sections')"
                :active="request()->routeIs('admin.sections*')"
            />
        </x-admin.sidebar-group>
    </nav>

    {{-- Bottom User & Logout --}}
    <div
        class="p-3 shrink-0 text-xs flex items-center justify-between gap-2 bg-[#2E251F] border-t border-[#241D18] text-brand-sand"
        :class="collapsed ? 'lg:flex-col lg:gap-2.5' : ''"
    >
        <a
            href="{{ route('admin.profile') }}"
            class="flex items-center gap-2 hover:text-white transition truncate min-w-0"
            :title="collapsed ? '{{ auth()->user()->name ?? __('admin.admin') }}' : ''"
        >
            <x-admin.media-thumbnail :url="auth()->user()?->avatar_url" type="avatar" class="w-7 h-7 border-brand-sand/40 shrink-0" rounded="rounded-full" />
            <span class="truncate font-medium" :class="collapsed ? 'lg:hidden' : ''">
                {{ auth()->user()->name ?? __('admin.admin') }}
            </span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}" class="inline shrink-0">
            @csrf
            <button
                type="submit"
                :title="collapsed ? '{{ __('admin.logout') }}' : ''"
                aria-label="{{ __('admin.logout') }}"
                class="inline-flex items-center gap-1.5 text-rose-300 hover:text-rose-200 font-bold transition-colors px-2 py-1 rounded-md hover:bg-rose-950/30"
            >
                <x-ui.icon name="log-out" class="w-4 h-4 rtl:rotate-180" />
                <span :class="collapsed ? 'lg:hidden' : ''">{{ __('admin.logout') }}</span>
            </button>
        </form>
    </div>

    {{-- Fixed Floating Tooltip for Collapsed Desktop State (never clipped by scroll) --}}
    <div
        x-show="collapsed && tooltip.show"
        x-cloak
        role="tooltip"
        :style="`top: ${tooltip.top}px; ${tooltip.isRtl ? 'right' : 'left'}: ${tooltip.offset}px;`"
        class="hidden lg:flex items-center gap-1.5 fixed -translate-y-1/2 z-50 pointer-events-none px-2.5 py-1.5 rounded-md bg-brand-charcoal-dark text-brand-ivory text-xs font-semibold whitespace-nowrap shadow-md border border-brand-charcoal-muted/40"
    >
        <span x-text="tooltip.text"></span>
        <span
            x-show="tooltip.badge !== null"
            x-text="tooltip.badge"
            class="px-1.5 py-0.5 rounded-full bg-brand-copper text-white text-[10px] tabular-nums"
        ></span>
    </div>
</aside>
