<!DOCTYPE html>
<html lang="{{ current_locale() }}" dir="{{ current_direction() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Models\Setting::get('site_name', __('common.app_name')) }} — {{ \App\Models\Setting::get('site_tagline', current_locale() === 'ar' ? 'سلطان الأقمشة الفاخرة' : 'Luxury Fabric Showroom') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-brand-ivory text-brand-charcoal font-sans antialiased selection:bg-brand-copper selection:text-white">

    <!-- Top Announcement Bar (Subtle Warm Sand & Sage) -->
    <div class="bg-brand-sand/60 border-b border-brand-sand text-brand-charcoal text-xs py-1.5 px-4 text-center">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="hidden sm:flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-brand-sage"></span>
                <span>{{ current_locale() === 'ar' ? 'معرض الأقمشة الفاخرة المعتمد — استشارات تفصيل وتوريد خاصة' : 'Certified Luxury Fabric Showroom — Bespoke Tailoring & Wholesale' }}</span>
            </div>
            <div class="flex items-center gap-4 ms-auto text-[11px] font-semibold">
                @php $phone = \App\Models\Setting::get('contact_phone'); @endphp
                @if($phone)
                    <a href="tel:{{ $phone }}" class="hover:text-brand-copper transition flex items-center gap-1" dir="ltr">
                        <svg class="w-3.5 h-3.5 text-brand-copper" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $phone }}</span>
                    </a>
                @endif

                @if(current_locale() === 'ar')
                    <a href="{{ route('locale.switch', 'en') }}" class="hover:text-brand-copper transition font-bold">
                        English
                    </a>
                @else
                    <a href="{{ route('locale.switch', 'ar') }}" class="hover:text-brand-copper transition font-bold">
                        العربية
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation Header (Light Ivory & Warm Sand Border) -->
    <header class="sticky top-0 z-40 bg-brand-ivory/95 backdrop-blur-md border-b border-brand-sand shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Dynamic Brand Logo (Source of Truth) -->
            <a href="{{ route('showroom') }}" class="flex items-center focus:outline-none">
                <x-brand-logo class="h-10 sm:h-12 w-auto max-w-[220px]" />
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-7 rtl:space-x-reverse text-sm font-semibold text-brand-charcoal/90">
                <a href="#hero" class="hover:text-brand-copper transition">{{ __('common.home') }}</a>
                <a href="#categories" class="hover:text-brand-copper transition">{{ __('frontend.categories') }}</a>
                <a href="#collections" class="hover:text-brand-copper transition">{{ __('frontend.latest_collections') }}</a>
                <a href="#products" class="hover:text-brand-copper transition">{{ __('frontend.featured_products') }}</a>
                <a href="#about" class="hover:text-brand-copper transition">{{ __('common.about_us') }}</a>
                <a href="#contact" class="hover:text-brand-copper transition">{{ __('common.contact_us') }}</a>
            </nav>

            <!-- Actions (WhatsApp & Admin) -->
            <div class="flex items-center gap-3">
                @php
                    $waNumber = \App\Models\Setting::get('whatsapp_number');
                    $waService = app(\App\Services\WhatsAppService::class);
                    $generalWaUrl = $waService->generalInquiryUrl();
                @endphp
                @if($generalWaUrl)
                    <a href="{{ $generalWaUrl }}" target="_blank" rel="noopener noreferrer"
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-xs transition transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        <span>{{ __('frontend.contact_whatsapp') }}</span>
                    </a>
                @endif

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-brand-charcoal text-brand-ivory hover:bg-brand-charcoal-muted transition">
                            {{ __('admin.dashboard') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-1.5 text-xs font-bold rounded-lg border border-brand-sand text-brand-charcoal hover:bg-brand-sand-light transition">
                        {{ __('admin.sign_in') }}
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button"
                        onclick="document.getElementById('mobile-nav').classList.toggle('hidden');"
                        class="md:hidden p-2 rounded-lg text-brand-charcoal hover:bg-brand-sand/40">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-nav" class="hidden md:hidden border-t border-brand-sand bg-brand-ivory p-4 space-y-3">
            <a href="#hero" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('common.home') }}</a>
            <a href="#categories" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('frontend.categories') }}</a>
            <a href="#collections" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('frontend.latest_collections') }}</a>
            <a href="#products" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('frontend.featured_products') }}</a>
            <a href="#about" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('common.about_us') }}</a>
            <a href="#contact" class="block py-2 text-sm font-bold text-brand-charcoal">{{ __('common.contact_us') }}</a>
            @if($generalWaUrl)
                <div class="pt-2 border-t border-brand-sand">
                    <a href="{{ $generalWaUrl }}" target="_blank"
                       class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#25D366] text-white text-xs font-bold">
                        <span>{{ __('frontend.contact_whatsapp') }}</span>
                    </a>
                </div>
            @endif
        </div>
    </header>

    <!-- Hero Section (Light Ivory 55% + Warm Sand 20% + Burnt Copper 10%) -->
    <section id="hero" class="relative overflow-hidden pt-12 pb-20 md:py-24 border-b border-brand-sand/70 bg-gradient-to-b from-brand-ivory via-brand-sand-light/40 to-brand-ivory">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-sand-light border border-brand-sand text-brand-copper text-xs font-bold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-copper"></span>
                        <span>{{ current_locale() === 'ar' ? 'سلطان الأقمشة — التميز في كل خيط' : 'Sultan Fabrics — Textile Excellence' }}</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-brand-charcoal leading-[1.15]">
                        @if(current_locale() === 'ar')
                            أناقة النسيج الملكي.. <br>
                            <span class="text-brand-copper font-serif font-bold">وفخامة الاختيار الراقي</span>
                        @else
                            Royal Textile Elegance <br>
                            <span class="text-brand-copper font-serif font-bold">& Pure Fabric Craftsmanship</span>
                        @endif
                    </h1>

                    <p class="text-base sm:text-lg text-brand-charcoal/80 leading-relaxed max-w-2xl">
                        {{ \App\Models\Setting::get('site_tagline') ?: (current_locale() === 'ar' ? 'نقدم نخبة الأقمشة الرجالية والنسائية المستوردة من أرقى دور النسيج العالمية، بجودة لا تضاهى وتفاصيل تعكس مكانتك.' : 'Discover our curated selection of fine bespoke textiles, imported from premier heritage mills across the globe.') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#products"
                           class="px-7 py-3.5 rounded-xl bg-brand-copper hover:bg-brand-copper-hover text-white text-sm font-bold shadow-md transition transform hover:-translate-y-0.5">
                            {{ __('frontend.explore_catalog') }} &darr;
                        </a>
                        @if($generalWaUrl)
                            <a href="{{ $generalWaUrl }}" target="_blank"
                               class="px-6 py-3.5 rounded-xl bg-white border border-brand-sand hover:border-brand-copper text-brand-charcoal text-sm font-bold shadow-xs transition flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#25D366]"></span>
                                <span>{{ __('frontend.contact_whatsapp') }}</span>
                            </a>
                        @endif
                    </div>

                    <!-- Trust indicators -->
                    <div class="pt-6 border-t border-brand-sand/60 grid grid-cols-3 gap-4 text-center sm:text-start">
                        <div>
                            <div class="text-2xl font-bold text-brand-charcoal">100%</div>
                            <div class="text-xs text-brand-charcoal/70">{{ current_locale() === 'ar' ? 'ألياف وخامات طبيعية' : 'Natural Fibers' }}</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-brand-copper">25+</div>
                            <div class="text-xs text-brand-charcoal/70">{{ current_locale() === 'ar' ? 'عاماً من الخبرة والريادة' : 'Years Heritage' }}</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-brand-sage">★ 5.0</div>
                            <div class="text-xs text-brand-charcoal/70">{{ current_locale() === 'ar' ? 'ثقة كبار الخياطين والعملاء' : 'Client Rating' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Visual Showcase -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="absolute -inset-4 rounded-3xl bg-brand-sand/60 rotate-2 -z-10"></div>
                        <div class="rounded-2xl overflow-hidden border border-brand-sand bg-white shadow-xl p-3">
                            <div class="aspect-[4/3] rounded-xl overflow-hidden bg-brand-ivory relative">
                                @if($sliders->isNotEmpty() && $sliders->first()->image_url)
                                    <img src="{{ $sliders->first()->image_url }}"
                                         alt="Sultan Fabrics"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-brand-sand-light via-brand-ivory to-brand-sand/50 p-6 text-center">
                                        <div class="w-20 h-20 rounded-full bg-brand-copper/10 text-brand-copper flex items-center justify-center text-3xl font-bold mb-3 border border-brand-copper/20">
                                            س
                                        </div>
                                        <h3 class="text-lg font-bold text-brand-charcoal">{{ \App\Models\Setting::get('site_name', 'سلطان الأقمشة') }}</h3>
                                        <p class="text-xs text-brand-charcoal/70 mt-1 max-w-xs">{{ current_locale() === 'ar' ? 'أصالة النسيج وفخامة المظهر' : 'Textile Excellence' }}</p>
                                    </div>
                                @endif
                                <div class="absolute bottom-3 start-3 bg-white/95 backdrop-blur-sm px-3.5 py-1.5 rounded-lg border border-brand-sand shadow-xs text-xs font-bold text-brand-charcoal">
                                    {{ current_locale() === 'ar' ? 'خامات يابانية وإنجليزية منتقاة' : 'Japanese & English Weaves' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section (Warm Sand 20% & Sage Green 5%) -->
    <section id="categories" class="py-16 md:py-24 border-b border-brand-sand/60 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand-sage uppercase tracking-widest">{{ __('frontend.categories') }}</span>
                <h2 class="text-3xl font-extrabold text-brand-charcoal mt-1">{{ current_locale() === 'ar' ? 'تشكيلات الأقمشة حسب التصنيف' : 'Fabric Lines by Category' }}</h2>
                <p class="text-xs sm:text-sm text-brand-charcoal/70 mt-2">{{ current_locale() === 'ar' ? 'تصفح خاماتنا المتنوعة المصممة لتناسب مختلف الفصول والمناسبات' : 'Explore diverse weights, weaves, and seasonal textiles tailored for elegance' }}</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @forelse($categories as $category)
                    <div class="group p-4 rounded-xl border border-brand-sand bg-brand-ivory/60 hover:bg-brand-sand-light/60 hover:border-brand-copper transition text-center shadow-xs">
                        <div class="w-16 h-16 mx-auto rounded-full overflow-hidden bg-white border border-brand-sand mb-3 shadow-xs">
                            @if($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-brand-copper font-bold text-lg bg-brand-sand/40">
                                    {{ mb_substr($category->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-brand-charcoal group-hover:text-brand-copper transition">{{ $category->name }}</h3>
                        <span class="text-[11px] text-brand-charcoal/60 mt-0.5 block">{{ $category->products_count ?? '' }}</span>
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-xs text-brand-charcoal/60 bg-brand-ivory rounded-xl border border-brand-sand">
                        {{ current_locale() === 'ar' ? 'أقمشة صيفية • أقمشة شتوية • قطن طبيعي • كشمير وجوخ • حرير خالص' : 'Summer Textiles • Winter Wools • Natural Cotton • Cashmere • Pure Silk' }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Curated Collections Section -->
    @if($collections->isNotEmpty())
        <section id="collections" class="py-16 md:py-24 border-b border-brand-sand/60 bg-brand-ivory">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-bold text-brand-copper uppercase tracking-widest">{{ __('frontend.latest_collections') }}</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-charcoal mt-1">{{ current_locale() === 'ar' ? 'إصدارات ومجموعات موسمية خاصة' : 'Seasonal Curated Collections' }}</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($collections as $col)
                        <div class="rounded-2xl overflow-hidden border border-brand-sand bg-white shadow-xs group hover:shadow-md transition">
                            <div class="aspect-[4/3] bg-brand-sand-light relative overflow-hidden">
                                @if($col->image_url)
                                    <img src="{{ $col->image_url }}" alt="{{ $col->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-brand-copper font-bold text-xl bg-brand-sand/50">
                                        {{ mb_substr($col->title, 0, 2) }}
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-charcoal/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-3 start-3 end-3 text-white">
                                    <h3 class="text-sm font-bold drop-shadow-xs">{{ $col->title }}</h3>
                                    @if($col->subtitle)
                                        <p class="text-[11px] text-brand-sand drop-shadow-xs truncate">{{ $col->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Products Showcase (Bright Neutral Presentation for pure fabric focus!) -->
    <section id="products" class="py-16 md:py-24 border-b border-brand-sand/60 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand-copper uppercase tracking-widest">{{ __('frontend.featured_products') }}</span>
                <h2 class="text-3xl font-extrabold text-brand-charcoal mt-1">{{ current_locale() === 'ar' ? 'مختارات من أحدث الأقمشة المتميزة' : 'Featured Premium Fabrics' }}</h2>
                <p class="text-xs sm:text-sm text-brand-charcoal/70 mt-2">{{ current_locale() === 'ar' ? 'انقر على أي قماش لطلب عينة أو الاستفسار المباشر عبر واتساب مع كود الصنف' : 'Direct WhatsApp inquiry available for every weave with instant SKU payload' }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div class="rounded-2xl border border-brand-sand bg-white shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                        <!-- Bright Neutral Image Area to keep fabric colors authentic -->
                        <div class="relative aspect-square bg-[#FDFDFC] border-b border-brand-sand/50 overflow-hidden flex items-center justify-center p-2">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}"
                                     alt="{{ $product->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full rounded-xl bg-brand-ivory flex flex-col items-center justify-center text-brand-copper">
                                    <svg class="w-12 h-12 stroke-current opacity-40 mb-1" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-[11px] font-bold">{{ $product->sku }}</span>
                                </div>
                            @endif

                            @if($product->category)
                                <span class="absolute top-3.5 start-3.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-sage-light text-brand-charcoal border border-brand-sage/30">
                                    {{ $product->category->name }}
                                </span>
                            @endif

                            @if($product->sku)
                                <span class="absolute top-3.5 end-3.5 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-white/90 backdrop-blur-xs text-brand-charcoal border border-brand-sand shadow-xs">
                                    {{ $product->sku }}
                                </span>
                            @endif
                        </div>

                        <!-- Card Content -->
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <h3 class="text-sm font-bold text-brand-charcoal line-clamp-1 group-hover:text-brand-copper transition">
                                    {{ $product->name }}
                                </h3>
                                @if($product->fabric_type)
                                    <p class="text-xs text-brand-charcoal/60 mt-0.5">{{ $product->fabric_type }}</p>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-brand-sand/50 flex items-center justify-between">
                                @if($product->hasValidPrice())
                                    <div>
                                        <span class="text-[10px] uppercase tracking-wider text-brand-charcoal/60 block">{{ __('frontend.price') }}</span>
                                        <span class="text-sm font-extrabold text-brand-copper">
                                            {{ number_format($product->price, 2) }} {{ \App\Models\Setting::get('currency_code', 'EGP') }}
                                        </span>
                                    </div>
                                @else
                                    <span></span>
                                @endif

                                @php
                                    $waInquiryUrl = $product->whatsapp_url ?? $waService->productInquiryUrl($product);
                                @endphp
                                @if($waInquiryUrl)
                                    <a href="{{ $waInquiryUrl }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-xs transition">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                                        </svg>
                                        <span>{{ current_locale() === 'ar' ? 'طلب' : 'Inquire' }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-sm text-brand-charcoal/70 bg-brand-ivory rounded-2xl border border-brand-sand">
                        {{ current_locale() === 'ar' ? 'يتم تحديث تشكيلة الأقمشة حالياً. تواصل معنا عبر واتساب للاطلاع على الكتالوج الكامل.' : 'Catalog is being updated. Contact us on WhatsApp for full collection.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- About Sultan Section (Rich Warm Sand 20% & Charcoal Brown) -->
    <section id="about" class="py-16 md:py-24 border-b border-brand-sand/60 bg-brand-sand/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-5">
                    <span class="text-xs font-bold text-brand-copper uppercase tracking-widest">{{ __('common.about_us') }}</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-charcoal">
                        {{ current_locale() === 'ar' ? 'حكاية شغف بالنسيج وجودة تليق بالسلطان' : 'A Heritage of Textile Passion & Sovereign Quality' }}
                    </h2>
                    <p class="text-sm sm:text-base text-brand-charcoal/80 leading-relaxed">
                        {{ current_locale() === 'ar' ? 'في سلطان الأقمشة، نؤمن بأن الثوب الفاخر يبدأ من الخيط الأول. نحرص على انتقاء أرقى الأقمشة الرجالية والنسائية من أعتى مصانع العالم في اليابان وإنجلترا وإيطاليا، لتمنحك إطلالة مهيبة وراحة تدوم.' : 'At Sultan Fabrics, we believe that true sartorial distinction begins with the very first thread. We meticulously curate our weaves from legendary mills in Japan, England, and Italy.' }}
                    </p>
                    <div class="grid grid-cols-2 gap-4 pt-4">
                        <div class="p-4 rounded-xl bg-white border border-brand-sand shadow-xs">
                            <h4 class="font-bold text-sm text-brand-charcoal">{{ current_locale() === 'ar' ? 'معايير فحص صارمة' : 'Rigorous Standards' }}</h4>
                            <p class="text-xs text-brand-charcoal/70 mt-1">{{ current_locale() === 'ar' ? 'ثبات الألوان، مقاومة التجعد، وانسيابية الملمس.' : 'Color-fastness, crease-resistance, and fluid drape.' }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-white border border-brand-sand shadow-xs">
                            <h4 class="font-bold text-sm text-brand-charcoal">{{ current_locale() === 'ar' ? 'خدمة مخصصة للخياطين' : 'Tailor Partnerships' }}</h4>
                            <p class="text-xs text-brand-charcoal/70 mt-1">{{ current_locale() === 'ar' ? 'عينات أقمشة مخصصة وتوريد دوري لأفضل المحترفين.' : 'Dedicated swatch books and premium bulk logistics.' }}</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="aspect-[4/3] rounded-2xl overflow-hidden border border-brand-sand bg-brand-sand-light shadow-xl">
                        <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center bg-gradient-to-tr from-brand-sand to-brand-ivory">
                            <div class="mb-4">
                                <x-brand-logo class="h-14 w-auto max-w-[260px]" />
                            </div>
                            <p class="text-xs text-brand-charcoal/80 max-w-sm font-medium">
                                {{ current_locale() === 'ar' ? 'وجهتكم الأولى لأفخم المنسوجات والأقمشة الراقية في مصر والمنطقة العربية.' : 'The premier destination for luxury weaves and textiles.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Public Footer (Charcoal Brown 10% + Warm Sand 20% + Dynamic Logo) -->
    <footer id="contact" class="bg-brand-charcoal text-brand-sand pt-16 pb-12 border-t border-brand-charcoal-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-brand-charcoal-dark/70">
                <!-- Col 1: Dynamic Brand Logo & Mission -->
                <div class="space-y-4">
                    <x-brand-logo :dark="true" class="h-10 w-auto" />
                    <p class="text-xs text-brand-sand/80 leading-relaxed">
                        {{ \App\Models\Setting::get('site_tagline') ?: (current_locale() === 'ar' ? 'علامة رائدة في تجارة وتسويق أفخر الأقمشة الرجالية والنسائية.' : 'Sovereign brand for premium imported textiles and luxury fabrics.') }}
                    </p>
                </div>

                <!-- Col 2: Navigation Links -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">{{ __('common.home') }}</h4>
                    <ul class="space-y-2 text-xs text-brand-sand/80">
                        <li><a href="#categories" class="hover:text-brand-copper transition">{{ __('frontend.categories') }}</a></li>
                        <li><a href="#collections" class="hover:text-brand-copper transition">{{ __('frontend.latest_collections') }}</a></li>
                        <li><a href="#products" class="hover:text-brand-copper transition">{{ __('frontend.featured_products') }}</a></li>
                        <li><a href="#about" class="hover:text-brand-copper transition">{{ __('common.about_us') }}</a></li>
                    </ul>
                </div>

                <!-- Col 3: Direct Contact Information -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">{{ __('common.contact_us') }}</h4>
                    <div class="space-y-2 text-xs text-brand-sand/80">
                        @php $email = \App\Models\Setting::get('contact_email'); @endphp
                        @if($email)
                            <p class="flex items-center gap-2">
                                <span class="text-brand-copper">✉</span>
                                <a href="mailto:{{ $email }}" class="hover:text-white" dir="ltr">{{ $email }}</a>
                            </p>
                        @endif
                        @if($phone)
                            <p class="flex items-center gap-2">
                                <span class="text-brand-copper">☎</span>
                                <a href="tel:{{ $phone }}" class="hover:text-white" dir="ltr">{{ $phone }}</a>
                            </p>
                        @endif
                        @php $address = \App\Models\Setting::get('address'); @endphp
                        @if($address)
                            <p class="flex items-start gap-2">
                                <span class="text-brand-copper">⚲</span>
                                <span>{{ $address }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Col 4: Social Media Channels -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">{{ __('admin.social_media') }}</h4>
                    <div class="flex items-center gap-3">
                        @php
                            $ig = \App\Models\Setting::get('instagram_url');
                            $fb = \App\Models\Setting::get('facebook_url');
                            $tt = \App\Models\Setting::get('tiktok_url');
                        @endphp
                        @if($ig)
                            <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer"
                               class="w-8 h-8 rounded-lg bg-brand-charcoal-dark border border-brand-charcoal-muted flex items-center justify-center text-brand-sand hover:text-brand-copper hover:border-brand-copper transition">
                                <span class="text-xs font-bold">IG</span>
                            </a>
                        @endif
                        @if($fb)
                            <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer"
                               class="w-8 h-8 rounded-lg bg-brand-charcoal-dark border border-brand-charcoal-muted flex items-center justify-center text-brand-sand hover:text-brand-copper hover:border-brand-copper transition">
                                <span class="text-xs font-bold">FB</span>
                            </a>
                        @endif
                        @if($tt)
                            <a href="{{ $tt }}" target="_blank" rel="noopener noreferrer"
                               class="w-8 h-8 rounded-lg bg-brand-charcoal-dark border border-brand-charcoal-muted flex items-center justify-center text-brand-sand hover:text-brand-copper hover:border-brand-copper transition">
                                <span class="text-xs font-bold">TT</span>
                            </a>
                        @endif
                    </div>
                    <div class="pt-2">
                        <span class="inline-block px-3 py-1 rounded bg-brand-charcoal-dark text-[10px] text-brand-sand/70 font-mono">
                            {{ \App\Models\Setting::get('currency_code', 'EGP') }} • {{ strtoupper(current_locale()) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-brand-sand/60 gap-4">
                <p>© {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'سلطان الأقمشة') }}. {{ current_locale() === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}</p>
                <p class="text-[11px] font-medium text-brand-sand/40">Warm Textile Elegance Brand Identity</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
