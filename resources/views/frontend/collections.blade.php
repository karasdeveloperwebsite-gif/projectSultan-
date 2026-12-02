<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.collections') }}
    </x-slot:title>

    {{-- Dynamic Page Sliders --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_COLLECTIONS" variant="page" />

    {{-- Collections Header --}}
    <section class="py-12 sm:py-16 bg-gradient-to-b from-[#F5EEE4] to-[#FAF7F1] border-b border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <nav class="flex items-center justify-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <span class="text-[#A85F3D] font-bold">{{ __('frontend.collections') }}</span>
            </nav>

            <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] mb-2 block">
                {{ __('frontend.collections_eyebrow') }}
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-4">
                {{ __('frontend.collections_browse_title') }}
            </h1>
            <p class="text-sm sm:text-base text-[#3B3029]/75 max-w-2xl mx-auto leading-relaxed">
                {{ __('frontend.collections_browse_subtitle') }}
            </p>
        </div>
    </section>

    {{-- Collections Grid --}}
    <section class="py-12 sm:py-16 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($collections->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($collections as $collection)
                        @php
                            $colSlug = localized_slug($collection);
                            $colUrl = route('frontend.collections.show', ['slug' => $colSlug]);
                            $imageUrl = $collection->image_url;
                        @endphp
                        <article class="group bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 transition-all duration-300 flex flex-col h-full">
                            {{-- Image Banner --}}
                            <div class="relative aspect-[16/10] bg-[#F5EEE4] overflow-hidden">
                                <a href="{{ $colUrl }}" class="block w-full h-full focus:outline-none">
                                    @if(!empty($imageUrl))
                                        <img src="{{ $imageUrl }}"
                                             alt="{{ $collection->name }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] to-[#E9DDCC]/60 p-6 text-center">
                                            <span class="w-14 h-14 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-2xl mb-2">
                                                س
                                            </span>
                                            <span class="text-xs text-[#3B3029]/60 font-semibold">{{ $collection->name }}</span>
                                        </div>
                                    @endif
                                </a>

                                {{-- Badges --}}
                                <div class="absolute top-4 start-4 end-4 flex items-center justify-between">
                                    @if($collection->is_featured)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#A85F3D] text-white shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                            <span>{{ __('frontend.featured') }}</span>
                                        </span>
                                    @else
                                        <span></span>
                                    @endif

                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#3B3029]/80 backdrop-blur-xs text-[#FAF7F1] border border-white/20 shadow-xs">
                                        {{ __('frontend.fabrics_count', ['count' => $collection->products_count ?? 0]) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Body --}}
                            <div class="p-6 sm:p-7 flex flex-col flex-1 justify-between gap-5">
                                <div>
                                    <h3 class="text-xl font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition mb-2">
                                        <a href="{{ $colUrl }}" class="focus:outline-none">
                                            {{ $collection->name }}
                                        </a>
                                    </h3>
                                    @if($collection->description)
                                        <p class="text-xs sm:text-sm text-[#3B3029]/75 line-clamp-3 leading-relaxed">
                                            {{ $collection->description }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Action --}}
                                <div>
                                    <a href="{{ $colUrl }}"
                                       class="inline-flex items-center gap-2 text-xs font-bold text-[#A85F3D] group-hover:text-[#935133] transition">
                                        <span>{{ __('frontend.view_collection') }}</span>
                                        <svg class="w-4 h-4 rotate-180 rtl:rotate-0 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $collections->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-[#E9DDCC] p-8 max-w-lg mx-auto shadow-2xs">
                    <p class="text-sm text-[#3B3029]/70 mb-4">{{ __('frontend.no_products_yet') }}</p>
                    <a href="{{ route('frontend.home') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition">
                        {{ __('frontend.back_to_home') }}
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-frontend-layout>
