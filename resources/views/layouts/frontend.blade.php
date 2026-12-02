<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ current_direction() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
        $siteTagline = \App\Models\Setting::get('site_tagline', current_locale() === 'ar' ? 'أفخر الأقمشة الرجالية الراقية' : 'Luxury Men\'s Fine Textiles');
        $resolvedTitle = isset($title) && !empty($title) ? $title . ' — ' . $siteName : $siteName . ' | ' . $siteTagline;
        $metaDescription = $description ?? \App\Models\Setting::get('site_description', current_locale() === 'ar' ? 'سلطان الأقمشة - خيارك الأول لأفخر وأرقى الأقمشة الرجالية الصيفية والشتوية واليابانية والأوروبية.' : 'Sultan Fabrics - The premier destination for luxury royal fabrics and fine menswear textiles.');
        $alternateAr = alternate_url('ar');
        $alternateEn = alternate_url('en');
        $logoUrl = \App\Models\Setting::logoUrl();
    @endphp

    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Multilingual Alternate & Hreflang Tags --}}
    <link rel="alternate" hreflang="ar" href="{{ $alternateAr }}">
    <link rel="alternate" hreflang="en" href="{{ $alternateEn }}">
    <link rel="alternate" hreflang="x-default" href="{{ $alternateAr }}">

    {{-- Open Graph / Social Sharing --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ current_locale() === 'ar' ? 'ar_SA' : 'en_US' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    @if(!empty($logoUrl))
        <meta property="og:image" content="{{ $logoUrl }}">
        <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    @endif

    {{-- Google Fonts: Tajawal (Arabic) & Plus Jakarta Sans (English) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --font-ar: 'Tajawal', sans-serif;
            --font-en: 'Plus Jakarta Sans', sans-serif;
        }
        html[dir="rtl"] body {
            font-family: 'Tajawal', system-ui, -apple-system, sans-serif;
        }
        html[dir="ltr"] body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-[#FAF7F1] text-[#3B3029] antialiased min-h-screen flex flex-col selection:bg-[#A85F3D] selection:text-white">
    {{-- Global Site Header --}}
    <x-frontend.header />

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Content Slot --}}
    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    {{-- Global Site Footer --}}
    <x-frontend.footer />

    {{-- Luxury Floating Contact Button --}}
    <x-frontend.floating-contact-button />

    {{-- Shared Media Player Modal --}}
    <x-frontend.media-player-modal />

    @livewireScripts
    @stack('scripts')
</body>
</html>
