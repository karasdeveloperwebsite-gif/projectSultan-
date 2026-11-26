@props(['section', 'data'])

@php
    $collections = $data['collections'] ?? collect();
    $columns = $data['columns'] ?? 2;
    $title = $section?->title ?: __('frontend.collections_title');
    $subtitle = $section?->subtitle ?: __('frontend.collections_subtitle');
@endphp

@if($collections->isNotEmpty())
    <section class="py-20 md:py-28 bg-white border-b border-[#E9DDCC]/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1.5">
                        {{ __('frontend.collections_eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 mt-2 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.collections.index') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#A85F3D] hover:text-[#935133] transition group">
                    <span>{{ __('frontend.view_collection') }}</span>
                    <span class="group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-{{ $columns }} gap-6 sm:gap-8">
                @foreach($collections as $collection)
                    @php
                        $colSlug = localized_slug($collection);
                        $colUrl = route('frontend.collections.show', ['slug' => $colSlug]);
                        $imageUrl = $collection->image_url;
                    @endphp
                    <div class="group relative rounded-3xl overflow-hidden aspect-[16/10] bg-[#E9DDCC] border border-[#E9DDCC] shadow-sm hover:shadow-xl transition-all duration-500">
                        @if(!empty($imageUrl))
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $collection->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC] flex items-center justify-center">
                                <span class="text-4xl font-bold text-[#A85F3D]/40">سلطان الأقمشة</span>
                            </div>
                        @endif

                        {{-- Rich Gradient Overlay for High Contrast Legibility --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent flex flex-col justify-end p-6 sm:p-10 text-white">
                            <span class="text-[11px] font-bold text-[#E9DDCC] uppercase tracking-widest mb-1.5 block">
                                {{ __('frontend.collections_eyebrow') }}
                            </span>
                            <h3 class="text-xl sm:text-3xl font-black mb-2 text-white group-hover:text-[#E9DDCC] transition leading-tight">
                                <a href="{{ $colUrl }}" class="focus:outline-none">
                                    {{ $collection->name }}
                                </a>
                            </h3>
                            @if($collection->description)
                                <p class="text-xs sm:text-sm text-[#FAF7F1]/85 line-clamp-2 max-w-lg mb-5 font-normal leading-relaxed">
                                    {{ $collection->description }}
                                </p>
                            @endif
                            <div>
                                <a href="{{ $colUrl }}"
                                   class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl bg-white/95 hover:bg-white text-[#3B3029] text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                    <span>{{ __('frontend.view_collection') }}</span>
                                    <span class="rtl:rotate-180">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
