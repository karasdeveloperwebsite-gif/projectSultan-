<x-frontend-layout>
    <x-slot:title>
        {{ $collection->name }} — {{ __('frontend.collections') }}
    </x-slot:title>

    {{-- Collection Header --}}
    <section class="relative py-12 sm:py-20 bg-gradient-to-b from-[#F5EEE4] via-[#FAF7F1] to-[#FAF7F1] border-b border-[#E9DDCC] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <a href="{{ route('frontend.collections.index') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.collections') }}</a>
                <span>/</span>
                <span class="text-[#A85F3D] font-bold">{{ $collection->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D]">
                            {{ __('frontend.collections_eyebrow') }}
                        </span>
                        @if($collection->is_featured)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#A85F3D] text-white">
                                {{ __('frontend.featured') }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight">
                        {{ $collection->name }}
                    </h1>

                    @if($collection->description)
                        <p class="text-sm sm:text-base text-[#3B3029]/80 leading-relaxed max-w-xl">
                            {{ $collection->description }}
                        </p>
                    @endif

                    <div class="pt-2 flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold bg-white text-[#3B3029] border border-[#E9DDCC] shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-[#A85F3D]"></span>
                            <span>{{ __('frontend.showing_results', ['count' => $products->count(), 'total' => $products->total()]) }}</span>
                        </span>
                    </div>
                </div>

                @if($collection->image_url)
                    <div class="lg:col-span-5">
                        <div class="rounded-3xl overflow-hidden border border-[#E9DDCC] shadow-md aspect-[4/3] bg-[#F5EEE4]">
                            <img src="{{ $collection->image_url }}"
                                 alt="{{ $collection->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Collection Fabrics Grid --}}
    <section class="py-12 sm:py-16 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-[#3B3029]">
                        {{ __('frontend.fabrics_in_collection') }}
                    </h2>
                </div>
            </div>

            @if($products->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                    @foreach($products as $product)
                        <x-frontend.product-card :product="$product" />
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-[#E9DDCC] p-8 max-w-lg mx-auto shadow-2xs">
                    <p class="text-sm text-[#3B3029]/70 mb-4">{{ __('frontend.no_products_in_collection') }}</p>
                    <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition">
                        {{ __('frontend.view_all_fabrics') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- WhatsApp Consultation Strip --}}
    <section class="py-12 bg-white border-t border-[#E9DDCC]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h3 class="text-2xl font-black text-[#3B3029]">
                {{ __('frontend.cta_banner_title') }}
            </h3>
            <p class="text-sm text-[#3B3029]/75 max-w-xl mx-auto">
                {{ __('frontend.cta_banner_subtitle') }}
            </p>
            <div class="pt-2">
                <a href="{{ whatsapp_url() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs font-bold text-white bg-[#25D366] hover:bg-[#1EBE5D] transition shadow-xs">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.075-1.921-.462-1.637-.681-2.684-2.336-2.766-2.446-.081-.11-.664-.882-.664-1.682 0-.8.419-1.194.568-1.355.15-.16.327-.2.436-.2.11 0 .219.002.315.006.101.005.236-.039.37.283.144.343.491 1.196.534 1.282.043.086.071.187.014.3-.058.113-.087.183-.173.283-.086.101-.181.226-.259.303-.086.086-.176.18-.076.352.1.172.444.733.953 1.186.657.585 1.21.766 1.382.852.172.086.273.072.375-.045.101-.118.435-.506.551-.68.116-.173.232-.144.39-.086.158.058 1.002.472 1.175.558.173.086.288.13.331.202.043.072.043.418-.101.823z"/>
                    </svg>
                    <span>{{ __('frontend.start_whatsapp_consult') }}</span>
                </a>
            </div>
        </div>
    </section>
</x-frontend-layout>
