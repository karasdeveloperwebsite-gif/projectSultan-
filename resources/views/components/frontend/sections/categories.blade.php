@props(['section', 'data'])

@php
    $categories = $data['categories'] ?? collect();
    $title = $section?->title ?: __('frontend.categories_title');
    $subtitle = $section?->subtitle ?: __('frontend.categories_subtitle');
@endphp

@if($categories->isNotEmpty())
    <section class="py-20 md:py-28 bg-[#FAF7F1] border-b border-[#E9DDCC]/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
                <div class="max-w-xl text-start">
                    <span class="text-xs font-bold text-[#A85F3D] uppercase tracking-wider block mb-1.5">
                        {{ __('frontend.categories_eyebrow') }}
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

                <a href="{{ route('frontend.categories.index') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#A85F3D] hover:text-[#935133] transition group">
                    <span>{{ __('frontend.view_all_categories') }}</span>
                    <span class="group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform rtl:rotate-180">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($categories as $category)
                    @php
                        $catSlug = localized_slug($category);
                        $catUrl = route('frontend.categories.show', ['slug' => $catSlug]);
                        $imageUrl = $category->image_url;
                    @endphp
                    <a href="{{ $catUrl }}"
                       class="group bg-white rounded-2xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/60 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[4/3] bg-[#E9DDCC] overflow-hidden">
                            @if(!empty($imageUrl))
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $category->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full bg-[#FAF7F1] flex items-center justify-center text-[#A85F3D] font-bold text-2xl">
                                    س
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            <div class="absolute top-3 end-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#3B3029]/85 backdrop-blur-xs text-[#FAF7F1] shadow-2xs">
                                    {{ __('frontend.fabrics_count', ['count' => $category->products_count ?? 0]) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 sm:p-5 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition line-clamp-1">
                                    {{ $category->name }}
                                </h3>
                                @if($category->description)
                                    <p class="text-[11px] text-[#3B3029]/60 line-clamp-1 mt-0.5">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>
                            <span class="w-7 h-7 rounded-full bg-[#FAF7F1] group-hover:bg-[#A85F3D] text-[#3B3029] group-hover:text-white flex items-center justify-center text-xs transition shrink-0 rtl:rotate-180">
                                &rarr;
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
