<div>
    <nav class="text-xs text-brand-charcoal/60 mb-3 flex items-center space-x-1.5 rtl:space-x-reverse">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-copper transition">{{ __('admin.dashboard') }}</a>
        <span>/</span>
        <a href="{{ route('admin.customer-reviews') }}" class="hover:text-brand-copper transition">{{ __('admin.customer_reviews') }}</a>
        <span>/</span>
        <span class="text-brand-charcoal font-bold">{{ $isEditing ? __('admin.edit_review') : __('admin.create_review') }}</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-brand-charcoal">{{ $isEditing ? __('admin.edit_review') : __('admin.create_review') }}</h1>
            <p class="text-xs text-brand-charcoal/70 mt-0.5">{{ __('admin.customer_reviews_desc') }}</p>
        </div>
        <a href="{{ route('admin.customer-reviews') }}"
           class="px-3.5 py-1.5 border border-brand-sand rounded-lg text-xs font-bold text-brand-charcoal bg-white hover:bg-brand-ivory transition inline-flex items-center gap-1 shadow-xs">
            <span class="inline-block rtl:rotate-180">&larr;</span>
            <span>{{ __('admin.back_to_list') }}</span>
        </a>
    </div>

    @if(session('error'))
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <div class="admin-card p-6 space-y-4">
            <h2 class="text-sm font-bold text-brand-charcoal border-b border-brand-sand/60 pb-2">{{ __('admin.basic_info') }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.media_type') }} <span class="text-rose-600">*</span></label>
                    <select wire:model.live="form.media_type" class="admin-input mt-1 block w-full">
                        @foreach(\App\Models\CustomerReview::mediaTypes() as $typeKey => $typeLabel)
                            <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                        @endforeach
                    </select>
                    @error('form.media_type') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.platform') }}</label>
                    <select wire:model="form.social_platform" class="admin-input mt-1 block w-full">
                        <option value="">—</option>
                        @foreach(\App\Models\CustomerReview::platforms() as $pKey => $pLabel)
                            <option value="{{ $pKey }}">{{ $pLabel }}</option>
                        @endforeach
                    </select>
                    @error('form.social_platform') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.customer_name') }}</label>
                    <input type="text" wire:model="form.customer_name" class="admin-input mt-1 block w-full" placeholder="{{ __('admin.optional') }}">
                    @error('form.customer_name') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_ar') }}</label>
                    <textarea wire:model="form.description_ar" rows="3" dir="rtl" class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_ar') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.description_en') }}</label>
                    <textarea wire:model="form.description_en" rows="3" dir="ltr" class="admin-input mt-1 block w-full"></textarea>
                    @error('form.description_en') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.source_url') }}</label>
                    <input type="url" wire:model="form.source_url" dir="ltr" placeholder="https://..." class="admin-input mt-1 block w-full font-mono text-xs">
                    @error('form.source_url') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-brand-charcoal">{{ __('admin.sort_order') }}</label>
                    <input type="number" wire:model="form.sort_order" min="0" class="admin-input mt-1 block w-full">
                    @error('form.sort_order') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center gap-6 pt-5">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-brand-charcoal cursor-pointer">
                        <input type="checkbox" wire:model="form.is_active" class="w-4 h-4 text-brand-copper border-brand-sand rounded">
                        <span>{{ __('admin.active') }}</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-brand-charcoal cursor-pointer">
                        <input type="checkbox" wire:model="form.is_featured" class="w-4 h-4 text-brand-copper border-brand-sand rounded">
                        <span>{{ __('admin.featured') }}</span>
                    </label>
                </div>
            </div>
        </div>

        @if($form->media_type === \App\Models\CustomerReview::TYPE_VIDEO)
            <div class="admin-card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-sand/60 pb-2">
                    <h2 class="text-sm font-bold text-brand-charcoal">{{ __('admin.review_video_media') }}</h2>
                    <div class="inline-flex p-1 bg-brand-sand/30 rounded-lg text-xs font-medium">
                        <button type="button"
                                wire:click="$set('form.video_source', 'local')"
                                class="px-3 py-1 rounded-md transition {{ $form->video_source === 'local' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70' }}">
                            {{ __('admin.upload_video_file') }}
                        </button>
                        <button type="button"
                                wire:click="$set('form.video_source', 'external')"
                                class="px-3 py-1 rounded-md transition {{ $form->video_source === 'external' ? 'bg-white text-brand-charcoal shadow-xs font-bold' : 'text-brand-charcoal/70' }}">
                            {{ __('admin.external_video_url') }}
                        </button>
                    </div>
                </div>

                @if($form->existing_video_url && !$form->video_file)
                    <div class="flex items-center justify-between p-3 rounded-xl border {{ $form->remove_video ? 'bg-rose-50 border-rose-200' : 'bg-brand-ivory border-brand-sand' }} text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="px-2 py-0.5 rounded bg-brand-charcoal text-white text-[10px] font-bold">VIDEO</span>
                            <span class="truncate font-mono" dir="ltr">
                                {{ $form->remove_video ? __('admin.image_will_be_removed') : $form->existing_video_url }}
                            </span>
                        </div>
                        @if($form->remove_video)
                            <button type="button" wire:click="$set('form.remove_video', false)" class="text-rose-700 font-bold hover:underline shrink-0 ms-3">
                                {{ __('admin.undo_remove') }}
                            </button>
                        @else
                            <button type="button" wire:click="$set('form.remove_video', true)" class="text-rose-600 font-bold hover:underline shrink-0 ms-3">
                                {{ __('admin.remove') }}
                            </button>
                        @endif
                    </div>
                @endif

                @if($form->video_source === 'local')
                    <div class="relative border-2 border-dashed border-brand-sand hover:border-brand-copper rounded-xl p-5 text-center transition bg-brand-ivory/40">
                        <input type="file"
                               id="review_video_file"
                               wire:model="form.video_file"
                               accept="video/mp4,video/webm,video/ogg,video/quicktime"
                               class="block w-full text-xs text-brand-charcoal file:me-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-copper file:text-white hover:file:bg-brand-copper/90">
                        <p class="text-[11px] text-brand-charcoal/60 mt-2">MP4, WEBM, OGG, MOV (Max 50MB)</p>

                        <div wire:loading.flex wire:target="form.video_file" class="absolute inset-0 bg-white/90 rounded-xl items-center justify-center gap-2 z-10">
                            <svg class="animate-spin h-5 w-5 text-brand-copper" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="text-xs font-bold text-brand-charcoal">{{ __('admin.uploading') }}</span>
                        </div>
                    </div>

                    @if($form->video_file)
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
                            <span class="truncate" dir="ltr">{{ $form->video_file->getClientOriginalName() }}</span>
                            <span>{{ __('admin.ready_to_save') ?? 'Ready' }}</span>
                        </div>
                    @endif
                    @error('form.video_file') <span class="text-xs text-rose-600 mt-1 block font-semibold">{{ $message }}</span> @enderror
                @else
                    <div>
                        <input type="url" wire:model="form.video_url" dir="ltr" placeholder="https://... (MP4, YouTube, Vimeo)"
                               class="admin-input block w-full font-mono text-xs">
                        @error('form.video_url') <span class="text-xs text-rose-600 mt-1 block font-semibold">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>
        @endif

        <x-media-upload
            sourceModel="form.image_source"
            fileModel="form.image_file"
            urlModel="form.image_url"
            removeModel="form.remove_image"
            :source="$form->image_source"
            :file="$form->image_file"
            :url="$form->image_url"
            :existingUrl="$form->existing_image_url"
            :isRemoving="$form->remove_image"
            :title="$form->media_type === \App\Models\CustomerReview::TYPE_VIDEO ? __('admin.video_poster_optional') : __('admin.review_screenshot')"
        />

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.customer-reviews') }}" class="px-4 py-2 border border-brand-sand rounded-lg text-sm text-brand-charcoal hover:bg-brand-ivory font-bold transition">
                {{ __('admin.cancel') }}
            </a>
            <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save,form.video_file,form.image_file"
                    class="admin-btn-primary shadow-xs disabled:opacity-50">
                <span wire:loading.remove wire:target="save,form.video_file,form.image_file">{{ __('admin.save') }}</span>
                <span wire:loading wire:target="save,form.video_file,form.image_file">{{ __('admin.saving') }}</span>
            </button>
        </div>
    </form>
</div>
