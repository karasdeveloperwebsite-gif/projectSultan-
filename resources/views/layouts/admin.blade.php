<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ current_direction() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} - Sultan Fabrics</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-gray-50 text-gray-800 font-sans antialiased overflow-hidden">
    <div class="h-screen flex overflow-hidden bg-gray-50">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col flex-shrink-0 h-full border-e border-slate-800 z-20 select-none">
            <!-- Brand / Logo -->
            <div class="p-4 border-b border-slate-800 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 rtl:space-x-reverse">
                    <span class="text-lg font-bold tracking-tight text-white">{{ __('common.app_name') }}</span>
                    <span class="text-xs px-2 py-0.5 rounded bg-slate-800 text-slate-400 font-medium">{{ __('admin.admin') }}</span>
                </a>
            </div>

            <!-- Scrollable Navigation (Clean slim scroll only when needed) -->
            <nav class="flex-1 p-3 space-y-1 text-sm overflow-y-auto custom-scrollbar">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.dashboard') }}</span>
                </a>
                <a href="{{ route('admin.analytics') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.analytics') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.analytics') }}</span>
                </a>

                <div class="pt-3 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider px-3">{{ __('admin.catalog') }}</div>
                <a href="{{ route('admin.categories') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.categories*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.categories') }}</span>
                </a>
                <a href="{{ route('admin.products') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.products*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.products') }}</span>
                </a>
                <a href="{{ route('admin.collections') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.collections*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.collections') }}</span>
                </a>

                <div class="pt-3 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider px-3">{{ __('admin.showcase') }}</div>
                <a href="{{ route('admin.sliders') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.sliders*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.sliders') }}</span>
                </a>
                <a href="{{ route('admin.gallery') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.gallery*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.gallery') }}</span>
                </a>

                <div class="pt-3 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider px-3">{{ __('admin.content') }}</div>
                <a href="{{ route('admin.pages') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.pages*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.pages') }}</span>
                </a>
                <a href="{{ route('admin.inquiries') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.inquiries*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.inquiries') }}</span>
                    @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="px-2 py-0.5 text-xs rounded-full bg-amber-500 text-slate-900 font-bold">{{ $unreadCount }}</span>
                    @endif
                </a>

                <div class="pt-3 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider px-3">{{ __('admin.system') }}</div>
                <a href="{{ route('admin.settings') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.settings*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.settings') }}</span>
                </a>
                <a href="{{ route('admin.profile') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.profile') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.profile') }}</span>
                </a>
                <a href="{{ route('admin.sections') }}"
                   class="flex items-center px-3 py-2 rounded-md font-medium transition {{ request()->routeIs('admin.sections*') ? 'bg-slate-800 text-white' : 'hover:bg-slate-800/60 text-slate-300' }}">
                    <span>{{ __('admin.sections') }}</span>
                </a>
            </nav>

            <!-- Bottom User & Logout -->
            <div class="p-3 border-t border-slate-800 shrink-0 text-xs text-slate-400 flex items-center justify-between">
                <a href="{{ route('admin.profile') }}" class="flex items-center space-x-2 rtl:space-x-reverse hover:text-white transition truncate max-w-[150px]">
                    <x-admin.media-thumbnail :url="auth()->user()?->avatar_url" type="avatar" class="w-6 h-6" rounded="rounded-full" />
                    <span class="truncate">{{ auth()->user()->name ?? __('admin.admin') }}</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-rose-400 hover:text-rose-300 font-medium transition">{{ __('admin.logout') }}</button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area (Primary Independent Scroll Container) -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shrink-0 z-10 shadow-xs">
                <h1 class="text-xl font-bold text-gray-800">{{ $heading ?? __('admin.dashboard') }}</h1>
                <div class="flex items-center space-x-3 rtl:space-x-reverse">
                    @if(current_locale() === 'ar')
                        <a href="{{ route('locale.switch', 'en') }}" class="text-xs px-2.5 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 font-medium transition inline-flex items-center gap-1.5 shadow-xs">
                            <span>English</span>
                        </a>
                    @else
                        <a href="{{ route('locale.switch', 'ar') }}" class="text-xs px-2.5 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 font-medium transition inline-flex items-center gap-1.5 shadow-xs">
                            <span>العربية</span>
                        </a>
                    @endif
                    <a href="{{ url('/') }}" target="_blank" class="text-xs text-gray-500 hover:text-gray-800 transition">
                        {{ __('admin.view_showroom') }} &nearr;
                    </a>
                </div>
            </header>

            <!-- Main Scroll Container -->
            <main class="flex-1 p-6 overflow-y-auto min-h-0 bg-gray-50 custom-scrollbar focus:outline-none">
                @if (session()->has('success'))
                    <div class="mb-4 p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 p-4 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
