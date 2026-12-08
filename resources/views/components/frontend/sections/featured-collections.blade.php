@props(['section', 'data'])

@php
    $collections = $data['collections'] ?? collect();
    $columns = $data['columns'] ?? 2;
    $title = $section?->title ?: __('frontend.collections_title');
    $subtitle = $section?->subtitle ?: __('frontend.collections_subtitle');
@endphp

@if($collections->isNotEmpty())
    <section class="py-16 md:py-24 bg-white border-b border-[#E9DDCC]/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-motion="reveal" class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 sm:mb-12 gap-4 border-b border-[#E9DDCC]/60 pb-6">
                <div class="max-w-xl text-start space-y-2">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-px bg-[#C5A46D]"></span>
                        <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider">
                            {{ __('frontend.collections_eyebrow') }}
                        </span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-[#3B3029]/70 leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('frontend.collections.index') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#3B3029] hover:text-[#A85F3D] border-b border-[#C5A46D] pb-1 transition-colors group shrink-0">
                    <span>{{ __('frontend.view_collection') }}</span>
                    <x-ui.icon name="chevron-right" class="w-4 h-4 text-[#C5A46D] rtl:rotate-180 group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition-transform" />
                </a>
            </div>

            <div data-motion="stagger-group" class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 md:gap-7">
                @foreach($collections as $index => $collection)
                    @php
                        $colSlug = localized_slug($collection);
                        $colUrl = route('frontend.collections.show', ['slug' => $colSlug]);
                        $imageUrl = $collection->image_url;
                    @endphp
                    <article data-motion="stagger-item"
                             class="group relative min-h-[22rem] overflow-hidden rounded-[1.35rem] border border-[#E2D5C4] bg-[#2B231D] shadow-sm transition duration-300 hover:shadow-xl sm:min-h-[25rem]">
                        @if(!empty($imageUrl))
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $collection->name }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='{{ asset('images/placeholder-fabric.webp') }}';"
                                 class="absolute inset-0 h-full w-full object-cover object-center transition duration-700 ease-out group-hover:scale-[1.04]">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#F5EEE4] via-[#FAF7F1] to-[#E9DDCC] flex items-center justify-center">
                                <span class="text-3xl font-bold text-[#A85F3D]/40">سلطان الأقمشة</span>
                            </div>
                        @endif

                        {{-- Rich Gradient Scrim for High Contrast Legibility --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1A1410]/90 via-[#1A1410]/40 to-transparent flex flex-col justify-end p-6 sm:p-9 text-white">
                            <span class="mb-1.5 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-[#E0C48F]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C5A46D]"></span>
                                <span>{{ __('frontend.collections_eyebrow') }}</span>
                            </span>

                            <h3 class="mb-2 text-xl font-black leading-tight text-white transition-colors group-hover:text-[#F1D9A7] sm:text-2xl">
                                <a href="{{ $colUrl }}" class="focus:outline-none">
                                    {{ $collection->name }}
                                </a>
                            </h3>

                            @if($collection->description)
                                <p class="mb-4 max-w-xl line-clamp-2 text-xs font-normal leading-relaxed text-[#FAF7F1]/85 sm:text-sm">
                                    {{ $collection->description }}
                                </p>
                            @endif

                            <div>
                                <a href="{{ $colUrl }}"
                                   class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-[#E8D8B9]/60 bg-[#FAF7F1] px-5 py-2.5 text-xs font-bold text-[#3B3029] shadow-sm transition-colors duration-200 hover:bg-[#A85F3D] hover:text-white sm:text-sm">
                                    <span>{{ __('frontend.view_collection') }}</span>
                                    <x-ui.icon name="chevron-right" class="w-4 h-4 rtl:rotate-180" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
