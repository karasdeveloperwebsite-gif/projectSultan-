<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.catalog_title') }}
    </x-slot:title>

    {{-- Dynamic Page Sliders --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_PRODUCTS" variant="page" />

    <div class="py-10 sm:py-14 bg-[#FAF7F1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Breadcrumb & Header --}}
            <div class="space-y-3 text-start">
                <nav class="flex items-center gap-2 text-xs text-[#3B3029]/60">
                    <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                    <span>/</span>
                    <span class="text-[#A85F3D] font-bold">{{ __('frontend.products') }}</span>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-4xl font-black text-[#3B3029] tracking-tight">
                            {{ __('frontend.catalog_title') }}
                        </h1>
                        <p class="text-xs sm:text-sm text-[#3B3029]/75 max-w-2xl mt-1.5 leading-relaxed">
                            {{ __('frontend.catalog_subtitle') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Interactive Livewire Catalog Component --}}
            <livewire:frontend.product-catalog />
        </div>
    </div>
</x-frontend-layout>
