<x-frontend-layout>
    <x-slot:title>
        {{ __('frontend.gallery') }}
    </x-slot:title>

    {{-- Gallery Header --}}
    <section class="py-12 sm:py-16 bg-gradient-to-b from-[#F5EEE4] to-[#FAF7F1] border-b border-[#E9DDCC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <nav class="flex items-center justify-center gap-2 text-xs text-[#3B3029]/60 mb-6">
                <a href="{{ route('frontend.home') }}" class="hover:text-[#A85F3D] transition">{{ __('frontend.home') }}</a>
                <span>/</span>
                <span class="text-[#A85F3D] font-bold">{{ __('frontend.gallery') }}</span>
            </nav>

            <span class="text-xs font-bold uppercase tracking-widest text-[#A85F3D] mb-2 block">
                {{ __('frontend.gallery_eyebrow') }}
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-[#3B3029] tracking-tight mb-4">
                {{ __('frontend.gallery_full_title') }}
            </h1>
            <p class="text-sm sm:text-base text-[#3B3029]/75 max-w-2xl mx-auto leading-relaxed">
                {{ __('frontend.gallery_full_subtitle') }}
            </p>
        </div>
    </section>

    {{-- Gallery Grid & Alpine Lightbox --}}
    <section class="py-12 sm:py-20 bg-[#FAF7F1]"
             x-data="{
                 lightboxOpen: false,
                 activeImage: null,
                 activeTitle: '',
                 activeDescription: '',
                 openLightbox(url, title, desc) {
                     this.activeImage = url;
                     this.activeTitle = title;
                     this.activeDescription = desc;
                     this.lightboxOpen = true;
                     document.body.classList.add('overflow-hidden');
                 },
                 closeLightbox() {
                     this.lightboxOpen = false;
                     document.body.classList.remove('overflow-hidden');
                 }
             }"
             @keydown.escape.window="closeLightbox()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($galleryItems->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($galleryItems as $item)
                        @php
                            $img = $item->image_url;
                            $title = $item->title ?: __('frontend.showroom_gallery');
                            $desc = $item->description ?: '';
                        @endphp
                        <article class="group bg-white rounded-3xl border border-[#E9DDCC] overflow-hidden shadow-2xs hover:shadow-lg hover:border-[#A85F3D]/50 transition-all duration-300 flex flex-col">
                            {{-- Image Container --}}
                            <div class="relative aspect-[4/3] bg-[#F5EEE4] overflow-hidden cursor-pointer"
                                 @click="openLightbox('{{ $img }}', '{{ addslashes($title) }}', '{{ addslashes($desc) }}')">
                                @if(!empty($img))
                                    <img src="{{ $img }}"
                                         alt="{{ $title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-[#F5EEE4] to-[#E9DDCC]/50 p-6 text-center">
                                        <span class="w-12 h-12 rounded-full bg-[#A85F3D]/10 text-[#A85F3D] flex items-center justify-center font-bold text-xl mb-2">
                                            س
                                        </span>
                                        <span class="text-xs text-[#3B3029]/60 font-medium">{{ $title }}</span>
                                    </div>
                                @endif

                                {{-- Zoom Overlay Icon --}}
                                <div class="absolute inset-0 bg-[#3B3029]/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="w-11 h-11 rounded-full bg-white text-[#A85F3D] flex items-center justify-center shadow-md transform scale-75 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            {{-- Card Details --}}
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-[#3B3029] group-hover:text-[#A85F3D] transition">
                                        {{ $title }}
                                    </h3>
                                    @if(!empty($desc))
                                        <p class="text-xs sm:text-sm text-[#3B3029]/75 mt-1.5 leading-relaxed">
                                            {{ $desc }}
                                        </p>
                                    @endif
                                </div>

                                <div>
                                    <button type="button"
                                            @click="openLightbox('{{ $img }}', '{{ addslashes($title) }}', '{{ addslashes($desc) }}')"
                                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#A85F3D] hover:text-[#935133] transition">
                                        <span>{{ __('frontend.click_to_zoom') }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination Links --}}
                <div class="mt-12">
                    {{ $galleryItems->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-[#E9DDCC] p-8 max-w-lg mx-auto shadow-2xs">
                    <p class="text-sm text-[#3B3029]/70 mb-4">{{ __('frontend.page_placeholder_desc') }}</p>
                    <a href="{{ route('frontend.home') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition">
                        {{ __('frontend.back_to_home') }}
                    </a>
                </div>
            @endif
        </div>

        {{-- Fullscreen Alpine Lightbox Modal --}}
        <div x-show="lightboxOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-[#3B3029]/95 backdrop-blur-md flex items-center justify-center p-4 sm:p-8"
             style="display: none;"
             @click.self="closeLightbox()">

            <div class="relative max-w-5xl w-full max-h-[90vh] flex flex-col items-center">
                {{-- Close Button --}}
                <button type="button"
                        @click="closeLightbox()"
                        class="absolute -top-12 end-0 text-white/80 hover:text-white transition flex items-center gap-1.5 text-xs font-bold bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full">
                    <span>{{ __('frontend.close') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                {{-- Image Display --}}
                <div class="rounded-2xl overflow-hidden max-h-[75vh] bg-black/40 shadow-2xl flex items-center justify-center">
                    <img :src="activeImage"
                         :alt="activeTitle"
                         class="max-w-full max-h-[75vh] object-contain">
                </div>

                {{-- Image Caption --}}
                <div class="mt-4 text-center max-w-2xl px-4 text-white">
                    <h4 class="text-base sm:text-lg font-bold" x-text="activeTitle"></h4>
                    <p class="text-xs sm:text-sm text-white/75 mt-1" x-text="activeDescription" x-show="activeDescription"></p>
                </div>
            </div>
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
