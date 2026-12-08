<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ current_direction() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} - {{ \App\Models\Setting::get('site_name', 'Sultan Fabrics') }}</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('sultan_admin_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed-init');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-brand-ivory text-brand-charcoal font-sans antialiased overflow-hidden">
    <div
        x-data="{
            collapsed: localStorage.getItem('sultan_admin_sidebar_collapsed') === 'true',
            mobileOpen: false,
            tooltip: { show: false, text: '', badge: null, top: 0, offset: 0, isRtl: false },
            toggleCollapse() {
                this.collapsed = !this.collapsed;
                localStorage.setItem('sultan_admin_sidebar_collapsed', this.collapsed ? 'true' : 'false');
                document.documentElement.classList.toggle('sidebar-collapsed-init', this.collapsed);
                this.hideTooltip();
            },
            showTooltip(el, text, badge = null) {
                if (!this.collapsed || window.innerWidth < 1024) return;
                const rect = el.getBoundingClientRect();
                const isRtl = document.documentElement.dir === 'rtl';
                this.tooltip = {
                    show: true,
                    text,
                    badge,
                    top: rect.top + (rect.height / 2),
                    offset: isRtl ? (window.innerWidth - rect.left + 10) : (rect.right + 10),
                    isRtl
                };
            },
            hideTooltip() {
                this.tooltip.show = false;
            }
        }"
        @keydown.escape.window="mobileOpen = false"
        class="h-screen flex overflow-hidden bg-brand-ivory"
    >
        {{-- Modular Collapsible & Responsive Admin Sidebar --}}
        <x-admin.sidebar />

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
            {{-- Top Header --}}
            <header class="h-14 bg-surface border-b border-line px-4 sm:px-6 flex items-center justify-between shrink-0 z-10 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    {{-- Mobile Sidebar Trigger --}}
                    <button
                        type="button"
                        @click="mobileOpen = true"
                        aria-label="Open navigation"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line text-ink hover:bg-background transition-colors shrink-0"
                    >
                        <x-ui.icon name="menu" class="w-5 h-5" />
                    </button>

                    <h1 class="text-base sm:text-lg font-bold text-ink truncate">
                        {{ $heading ?? __('admin.dashboard') }}
                    </h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @if(current_locale() === 'ar')
                        <a
                            href="{{ route('locale.switch', 'en') }}"
                            class="text-xs px-3 py-1.5 rounded-lg border border-line text-ink hover:bg-background font-bold transition-colors inline-flex items-center gap-1.5 shadow-xs"
                        >
                            <x-ui.icon name="languages" class="w-3.5 h-3.5 text-ink-muted" />
                            <span>English</span>
                        </a>
                    @else
                        <a
                            href="{{ route('locale.switch', 'ar') }}"
                            class="text-xs px-3 py-1.5 rounded-lg border border-line text-ink hover:bg-background font-bold transition-colors inline-flex items-center gap-1.5 shadow-xs"
                        >
                            <x-ui.icon name="languages" class="w-3.5 h-3.5 text-ink-muted" />
                            <span>العربية</span>
                        </a>
                    @endif

                    <a
                        href="{{ route('showroom') }}"
                        target="_blank"
                        class="text-xs font-bold text-primary hover:text-primary-hover transition-colors inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-copper-light hover:bg-brand-copper/15"
                    >
                        <span class="hidden sm:inline">{{ __('admin.view_showroom') }}</span>
                        <x-ui.icon name="external-link" class="w-3.5 h-3.5 rtl:-scale-x-100" />
                    </a>
                </div>
            </header>

            {{-- Main Scroll Container --}}
            <main class="flex-1 p-4 sm:p-6 overflow-y-auto min-h-0 bg-brand-ivory custom-scrollbar focus:outline-none">
                @if (session()->has('success'))
                    <x-ui.alert variant="success" dismissible class="mb-5">
                        {{ session('success') }}
                    </x-ui.alert>
                @endif

                @if (session()->has('error'))
                    <x-ui.alert variant="error" dismissible class="mb-5">
                        {{ session('error') }}
                    </x-ui.alert>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
