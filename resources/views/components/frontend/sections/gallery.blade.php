@props(['section', 'data'])

@php
    $gallery = $data['gallery'] ?? collect();
    $title = $section?->title ?: __('frontend.gallery_title');
    $subtitle = $section?->subtitle ?: __('frontend.gallery_subtitle');
    $siteName = \App\Models\Setting::get('site_name', current_locale() === 'ar' ? 'سلطان الأقمشة' : 'Sultan Fabrics');
@endphp

@if($gallery->isNotEmpty())
    <section class="py-16 md:py-20 bg-white border-b border-[#E9DDCC]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#7C8A72] uppercase tracking-wider block mb-1">
                        {{ __('frontend.gallery_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-1.5 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.gallery.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                    <span>{{ __('frontend.showroom_gallery') }}</span>
                    <span class="rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                @foreach($gallery as $item)
                    <div class="group relative rounded-2xl overflow-hidden aspect-square bg-[#F5EEE4] border border-[#E9DDCC] shadow-2xs hover:shadow-md transition-all duration-300">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}"
                                 alt="{{ $item->title ?: $siteName }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @if($item->title)
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2.5 flex items-end">
                                    <span class="text-[11px] font-bold text-white line-clamp-1">{{ $item->title }}</span>
                                </div>
                            @endif
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-3 text-center bg-gradient-to-br from-[#F5EEE4] to-[#FAF7F1]">
                                <span class="text-xl font-bold text-[#A85F3D] mb-1">س</span>
                                @if($item->title)
                                    <span class="text-[11px] font-bold text-[#3B3029] line-clamp-2">{{ $item->title }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
