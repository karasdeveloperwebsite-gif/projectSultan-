<div class="bg-white rounded-3xl border border-[#E9DDCC] p-6 sm:p-10 shadow-xs">
    @if($submitted || session()->has('contact_success'))
        <div class="text-center py-8 space-y-4">
            <div class="w-16 h-16 rounded-full bg-[#7C8A72]/15 text-[#7C8A72] mx-auto flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-[#3B3029]">
                {{ session('contact_success', __('frontend.message_sent_successfully')) }}
            </h3>
            <p class="text-sm text-[#3B3029]/70 max-w-md mx-auto">
                {{ __('frontend.message_sent') }}
            </p>
            <div class="pt-4">
                <button type="button"
                        wire:click="resetForm"
                        class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs">
                    {{ __('frontend.send_message') }}
                </button>
            </div>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            {{-- Anti-bot honeypot --}}
            <div style="display: none;" aria-hidden="true">
                <label for="security_check">Leave empty</label>
                <input type="text" id="security_check" wire:model="security_check" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Name --}}
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold text-[#3B3029]">
                        {{ __('frontend.your_name') }} <span class="text-[#A85F3D]">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           wire:model="name"
                           class="w-full rounded-xl border border-[#E9DDCC] px-4 py-2.5 text-sm text-[#3B3029] bg-[#FAF7F1]/50 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] transition @error('name') border-red-500 @enderror"
                           placeholder="{{ __('frontend.your_name') }}">
                    @error('name')
                        <p class="text-[11px] text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold text-[#3B3029]">
                        {{ __('frontend.your_email') }} <span class="text-[#A85F3D]">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           wire:model="email"
                           class="w-full rounded-xl border border-[#E9DDCC] px-4 py-2.5 text-sm text-[#3B3029] bg-[#FAF7F1]/50 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] transition @error('email') border-red-500 @enderror"
                           placeholder="example@domain.com">
                    @error('email')
                        <p class="text-[11px] text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Phone --}}
                <div class="space-y-1.5">
                    <label for="phone" class="block text-xs font-bold text-[#3B3029]">
                        {{ __('frontend.your_phone') }}
                    </label>
                    <input type="tel"
                           id="phone"
                           wire:model="phone"
                           class="w-full rounded-xl border border-[#E9DDCC] px-4 py-2.5 text-sm text-[#3B3029] bg-[#FAF7F1]/50 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] transition @error('phone') border-red-500 @enderror"
                           placeholder="+966 50 000 0000">
                    @error('phone')
                        <p class="text-[11px] text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Subject --}}
                <div class="space-y-1.5">
                    <label for="subject" class="block text-xs font-bold text-[#3B3029]">
                        {{ __('frontend.subject') }}
                    </label>
                    <input type="text"
                           id="subject"
                           wire:model="subject"
                           class="w-full rounded-xl border border-[#E9DDCC] px-4 py-2.5 text-sm text-[#3B3029] bg-[#FAF7F1]/50 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] transition @error('subject') border-red-500 @enderror"
                           placeholder="{{ __('frontend.subject') }}">
                    @error('subject')
                        <p class="text-[11px] text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Message --}}
            <div class="space-y-1.5">
                <label for="message" class="block text-xs font-bold text-[#3B3029]">
                    {{ __('frontend.your_message') }} <span class="text-[#A85F3D]">*</span>
                </label>
                <textarea id="message"
                          wire:model="message"
                          rows="5"
                          class="w-full rounded-xl border border-[#E9DDCC] px-4 py-2.5 text-sm text-[#3B3029] bg-[#FAF7F1]/50 focus:bg-white focus:border-[#A85F3D] focus:ring-1 focus:ring-[#A85F3D] transition @error('message') border-red-500 @enderror"
                          placeholder="{{ __('frontend.your_message') }}"></textarea>
                @error('message')
                    <p class="text-[11px] text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit button --}}
            <div class="pt-2 flex items-center justify-between">
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 px-8 py-3 rounded-xl text-sm font-bold text-white bg-[#A85F3D] hover:bg-[#935133] transition shadow-xs disabled:opacity-50">
                    <span wire:loading.remove>{{ __('frontend.send_message') }}</span>
                    <span wire:loading class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>{{ __('frontend.send_message') }}...</span>
                    </span>
                    <svg class="w-4 h-4 rotate-180 rtl:rotate-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>

                <span class="text-[11px] text-[#3B3029]/50">
                    * {{ __('frontend.order_consultation_desc') }}
                </span>
            </div>
        </form>
    @endif
</div>
