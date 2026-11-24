<div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-sand">
    <div class="flex justify-end mb-4">
        @if(current_locale() === 'ar')
            <a href="{{ route('locale.switch', 'en') }}" class="text-xs px-2.5 py-1 rounded-lg border border-brand-sand text-brand-charcoal hover:bg-brand-ivory font-bold transition">
                English
            </a>
        @else
            <a href="{{ route('locale.switch', 'ar') }}" class="text-xs px-2.5 py-1 rounded-lg border border-brand-sand text-brand-charcoal hover:bg-brand-ivory font-bold transition">
                العربية
            </a>
        @endif
    </div>

    <div class="text-center mb-6">
        <div class="flex justify-center mb-3">
            <x-brand-logo maxHeight="52px" maxWidth="220px" />
        </div>
        <p class="text-xs text-brand-charcoal/70 mt-1 font-medium">{{ __('admin.admin_control_center') }}</p>
    </div>

    <form wire:submit="authenticate" class="space-y-4">
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.email_address') }}</label>
            <input type="email" id="email" wire:model="email" autofocus dir="ltr"
                   class="mt-1 block w-full px-3.5 py-2.5 border border-brand-sand rounded-lg text-sm bg-brand-ivory/30 focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
            @error('email') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal">{{ __('admin.password') }}</label>
            <input type="password" id="password" wire:model="password" dir="ltr"
                   class="mt-1 block w-full px-3.5 py-2.5 border border-brand-sand rounded-lg text-sm bg-brand-ivory/30 focus:outline-none focus:ring-2 focus:ring-brand-copper/30 focus:border-brand-copper transition">
            @error('password') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-between text-xs text-brand-charcoal/80">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" wire:model="remember" class="rounded border-brand-sand text-brand-copper focus:ring-brand-copper">
                <span class="ms-2 font-medium">{{ __('admin.remember_me') }}</span>
            </label>
        </div>

        <button type="submit" wire:loading.attr="disabled"
                class="w-full py-2.5 px-4 border border-transparent rounded-lg shadow-xs text-sm font-bold text-white bg-brand-copper hover:bg-brand-copper-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-copper disabled:opacity-50 transition">
            <span wire:loading.remove>{{ __('admin.sign_in') }}</span>
            <span wire:loading>{{ __('admin.signing_in') }}</span>
        </button>
    </form>
</div>
