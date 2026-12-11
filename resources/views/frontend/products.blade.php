<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.catalog_title') }}
    </x-slot:title>

    {{-- Dynamic Page Sliders --}}
    <livewire:frontend.dynamic-slider :page-key="\App\Models\Slider::PAGE_PRODUCTS" variant="page" />

    <div class="min-h-[60vh] bg-[#FAF7F1] py-8 sm:py-12">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <nav class="mb-5 flex items-center gap-2 text-xs text-[#625349]" aria-label="{{ __('frontend.breadcrumb') }}">
                <a href="{{ route('frontend.home') }}" class="min-h-9 rounded px-1 py-2 transition-colors hover:text-[#A85F3D]">{{ __('frontend.home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-[#A85F3D]" aria-current="page">{{ __('frontend.products') }}</span>
            </nav>
            <livewire:frontend.product-catalog />
        </div>
    </div>
</x-frontend-layout>
