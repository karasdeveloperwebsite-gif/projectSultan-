<div>
    <!-- Breadcrumbs -->
    <nav class="text-xs text-gray-500 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">{{ __('admin.profile') }}</span>
    </nav>

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">{{ __('admin.profile') }}</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.profile_description') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar / User Summary Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs text-center">
                <div class="relative inline-block mx-auto mb-4">
                    <x-admin.media-thumbnail
                        :url="$user->avatar_url"
                        :alt="$user->name"
                        class="w-24 h-24 ring-4 ring-slate-100"
                        rounded="rounded-full"
                        type="avatar"
                    />
                    <span class="absolute bottom-1 end-1 w-4 h-4 rounded-full bg-emerald-500 ring-2 ring-white" title="Active"></span>
                </div>

                <h2 class="text-base font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-xs text-gray-500 font-mono mt-0.5">{{ $user->email }}</p>

                <div class="mt-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-900 text-white">
                        {{ strtoupper($user->role) }}
                    </span>
                </div>

                <div class="mt-6 pt-5 border-t border-gray-100 text-start space-y-3 text-xs">
                    <div class="flex items-center justify-between text-gray-600">
                        <span class="text-gray-400">{{ __('admin.account_created') }}:</span>
                        <span class="font-medium text-gray-800">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-gray-600">
                        <span class="text-gray-400">{{ __('admin.role') }}:</span>
                        <span class="font-medium text-gray-800">{{ __('admin.role_' . $user->role) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (Forms) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Edit Profile Card -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs">
                <div class="border-b border-gray-100 pb-3 mb-5">
                    <h2 class="text-sm font-bold text-gray-900">{{ __('admin.edit_profile') }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.edit_profile_desc') }}</p>
                </div>

                @if (session()->has('profile_success'))
                    <div class="mb-4 p-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        {{ session('profile_success') }}
                    </div>
                @endif

                <form wire:submit="updateProfile" class="space-y-4">
                    <!-- Photo Upload & Preview -->
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-2">
                            {{ __('admin.profile_photo') }}
                        </label>

                        <div class="flex items-center space-x-4 rtl:space-x-reverse">
                            <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                                @if ($photo)
                                    <img src="{{ $photo->temporaryUrl() }}" alt="New Photo" class="w-full h-full object-cover">
                                @else
                                    <x-admin.media-thumbnail
                                        :url="$user->avatar_url"
                                        :alt="$user->name"
                                        class="w-full h-full"
                                        rounded="rounded-full"
                                        type="avatar"
                                    />
                                @endif
                            </div>

                            <div class="space-y-1.5 flex-1">
                                <div class="flex items-center gap-2">
                                    <label class="cursor-pointer px-3 py-1.5 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-700 hover:bg-gray-50 shadow-xs transition">
                                        <span>{{ __('admin.change_photo') }}</span>
                                        <input type="file" wire:model="photo" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                    </label>

                                    @if($user->primaryImage && !$remove_photo)
                                        <button type="button" wire:click="removeProfilePhoto" class="px-3 py-1.5 bg-white border border-rose-300 rounded-md text-xs font-medium text-rose-600 hover:bg-rose-50 shadow-xs transition">
                                            {{ __('admin.remove_photo') }}
                                        </button>
                                    @endif

                                    @if($remove_photo)
                                        <span class="text-xs text-rose-600 font-medium">
                                            {{ __('admin.photo_will_be_removed') }}
                                        </span>
                                        <button type="button" wire:click="cancelRemovePhoto" class="text-xs text-gray-600 underline">
                                            {{ __('admin.cancel') }}
                                        </button>
                                    @endif
                                </div>
                                <p class="text-[11px] text-gray-500">PNG, JPG, WEBP ({{ __('admin.max_size_hint', ['size' => '4MB']) }})</p>
                                <div wire:loading wire:target="photo" class="text-xs text-slate-600 font-medium">
                                    {{ __('admin.uploading') }}
                                </div>
                                @error('photo') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">
                            {{ __('admin.admin_name') }} *
                        </label>
                        <input type="text" wire:model="name"
                               class="w-full px-3 py-2 border rounded-md text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        @error('name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">
                            {{ __('admin.email_address') }} *
                        </label>
                        <input type="email" wire:model="email" dir="ltr"
                               class="w-full px-3 py-2 border rounded-md text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        @error('email') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-2 text-end rtl:text-left">
                        <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-md text-xs font-medium transition shadow-xs">
                            <span wire:loading.remove wire:target="updateProfile">{{ __('admin.save_profile') }}</span>
                            <span wire:loading wire:target="updateProfile">{{ __('admin.saving') ?? '...' }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Management Card -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-xs">
                <div class="border-b border-gray-100 pb-3 mb-5">
                    <h2 class="text-sm font-bold text-gray-900">{{ __('admin.change_password') }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('admin.change_password_desc') }}</p>
                </div>

                @if (session()->has('password_success'))
                    <div class="mb-4 p-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        {{ session('password_success') }}
                    </div>
                @endif

                <form wire:submit="updatePassword" class="space-y-4">
                    <!-- Current Password -->
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">
                            {{ __('admin.current_password') }} *
                        </label>
                        <input type="password" wire:model="current_password" dir="ltr"
                               class="w-full px-3 py-2 border rounded-md text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        @error('current_password') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- New Password -->
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">
                                {{ __('admin.new_password') }} *
                            </label>
                            <input type="password" wire:model="new_password" dir="ltr"
                                   class="w-full px-3 py-2 border rounded-md text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-slate-900">
                            @error('new_password') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gray-700 mb-1">
                                {{ __('admin.confirm_new_password') }} *
                            </label>
                            <input type="password" wire:model="new_password_confirmation" dir="ltr"
                                   class="w-full px-3 py-2 border rounded-md text-sm border-gray-300 focus:outline-none focus:ring-2 focus:ring-slate-900">
                        </div>
                    </div>

                    <div class="pt-2 text-end rtl:text-left">
                        <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-md text-xs font-medium transition shadow-xs">
                            <span wire:loading.remove wire:target="updatePassword">{{ __('admin.update_password') }}</span>
                            <span wire:loading wire:target="updatePassword">{{ __('admin.saving') ?? '...' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
