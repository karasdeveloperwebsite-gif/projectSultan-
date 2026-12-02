<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ current_direction() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} - {{ \App\Models\Setting::get('site_name', 'Sultan Fabrics') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-brand-ivory text-brand-charcoal font-sans antialiased overflow-hidden">
    <div class="h-screen flex overflow-hidden bg-brand-ivory">
        <!-- Sidebar with Sultan Charcoal Brown & Warm Sand Elegance -->
        <aside class="admin-sidebar w-64 flex flex-col flex-shrink-0 h-full border-e z-20 select-none shadow-md"
               style="background-color: #3B3029 !important; color: #FAF7F1 !important; border-color: #2B231D !important;">
            <!-- Brand / Dynamic Logo -->
            <div class="p-4 shrink-0 flex items-center justify-between"
                 style="background-color: #2E251F !important; border-bottom: 1px solid #241D18 !important;">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 overflow-hidden">
                    <x-brand-logo :dark="true" maxHeight="38px" maxWidth="140px" />
                </a>
                <span class="text-[10px] px-2 py-0.5 rounded font-bold tracking-wider uppercase shrink-0"
                      style="background-color: #3B3029; color: #E9DDCC; border: 1px solid #4F4137;">
                    {{ __('admin.admin') }}
                </span>
            </div>

            <!-- Scrollable Navigation -->
            <nav class="admin-sidebar-nav flex-1 p-3 space-y-1 text-sm overflow-y-auto custom-scrollbar">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.dashboard') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.dashboard') }}</span>
                </a>
                <a href="{{ route('admin.analytics') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.analytics') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.analytics') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.analytics') }}</span>
                </a>

                <div class="pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider px-3 select-none" style="color: #C5B8A5 !important;">
                    {{ __('admin.catalog') }}
                </div>
                <a href="{{ route('admin.categories') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.categories*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.categories*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.categories') }}</span>
                </a>
                <a href="{{ route('admin.products') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.products*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.products*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.products') }}</span>
                </a>
                <a href="{{ route('admin.collections') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.collections*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.collections*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.collections') }}</span>
                </a>

                <div class="pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider px-3 select-none" style="color: #C5B8A5 !important;">
                    {{ __('admin.showcase') }}
                </div>
                <a href="{{ route('admin.sliders') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.sliders*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.sliders*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.sliders') }}</span>
                </a>
                <a href="{{ route('admin.gallery') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.gallery*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.gallery*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.gallery') }}</span>
                </a>
                <a href="{{ route('admin.customer-reviews') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.customer-reviews*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.customer-reviews*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.customer_reviews') }}</span>
                </a>

                <div class="pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider px-3 select-none" style="color: #C5B8A5 !important;">
                    {{ __('admin.content') }}
                </div>
                <a href="{{ route('admin.pages') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.pages*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.pages*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.pages') }}</span>
                </a>
                <a href="{{ route('admin.inquiries') }}"
                   class="admin-nav-item flex items-center justify-between px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.inquiries*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.inquiries*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.inquiries') }}</span>
                    @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="px-2 py-0.5 text-xs rounded-full bg-brand-copper text-white font-bold">{{ $unreadCount }}</span>
                    @endif
                </a>

                <div class="pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider px-3 select-none" style="color: #C5B8A5 !important;">
                    {{ __('admin.system') }}
                </div>
                <a href="{{ route('admin.settings') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.settings*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.settings') }}</span>
                </a>
                <a href="{{ route('admin.profile') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.profile') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.profile') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.profile') }}</span>
                </a>
                <a href="{{ route('admin.sections') }}"
                   class="admin-nav-item flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.sections*') ? 'active font-semibold shadow-xs' : '' }}"
                   style="{{ request()->routeIs('admin.sections*') ? 'background-color: #A85F3D !important; color: #FAF7F1 !important;' : 'color: #E9DDCC !important;' }}">
                    <span>{{ __('admin.sections') }}</span>
                </a>
            </nav>

            <!-- Bottom User & Logout -->
            <div class="p-3 shrink-0 text-xs flex items-center justify-between"
                 style="background-color: #2E251F !important; border-top: 1px solid #241D18 !important; color: #E9DDCC !important;">
                <a href="{{ route('admin.profile') }}" class="flex items-center space-x-2 rtl:space-x-reverse hover:text-white transition truncate max-w-[150px]">
                    <x-admin.media-thumbnail :url="auth()->user()?->avatar_url" type="avatar" class="w-6 h-6 border-brand-sand/40" rounded="rounded-full" />
                    <span class="truncate font-medium">{{ auth()->user()->name ?? __('admin.admin') }}</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-rose-300 hover:text-rose-200 font-bold transition">{{ __('admin.logout') }}</button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white border-b border-brand-sand/80 px-6 py-3.5 flex items-center justify-between shrink-0 z-10 shadow-xs">
                <div class="flex items-center gap-3">
                    <h1 class="text-lg font-bold text-brand-charcoal">{{ $heading ?? __('admin.dashboard') }}</h1>
                </div>

                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    @if(current_locale() === 'ar')
                        <a href="{{ route('locale.switch', 'en') }}" class="text-xs px-3 py-1.5 rounded-lg border border-brand-sand text-brand-charcoal hover:bg-brand-ivory font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                            <span>English</span>
                        </a>
                    @else
                        <a href="{{ route('locale.switch', 'ar') }}" class="text-xs px-3 py-1.5 rounded-lg border border-brand-sand text-brand-charcoal hover:bg-brand-ivory font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                            <span>العربية</span>
                        </a>
                    @endif
                    <a href="{{ route('showroom') }}" target="_blank" class="text-xs font-bold text-brand-copper hover:text-brand-copper-hover transition flex items-center gap-1 px-3 py-1.5 rounded-lg bg-brand-copper/10 hover:bg-brand-copper/15">
                        <span>{{ __('admin.view_showroom') }}</span>
                        <span>&nearr;</span>
                    </a>
                </div>
            </header>

            <!-- Main Scroll Container -->
            <main class="flex-1 p-6 overflow-y-auto min-h-0 bg-brand-ivory custom-scrollbar focus:outline-none">
                @if (session()->has('success'))
                    <div class="mb-5 p-4 rounded-xl bg-brand-sage-light border border-brand-sage text-brand-charcoal text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-brand-sage"></span>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
