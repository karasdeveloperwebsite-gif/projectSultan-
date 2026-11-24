<div>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-base font-bold text-brand-charcoal">{{ __('admin.inbound_messages') }}</h2>
            <p class="text-xs text-brand-charcoal/70">{{ __('admin.inbound_messages_subtitle') }}</p>
        </div>

        <div class="flex items-center space-x-3 rtl:space-x-reverse">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_inquiries_placeholder') }}"
                   class="admin-input">

            <select wire:model.live="filterStatus" class="admin-input">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="new">{{ __('admin.new_unread') }}</option>
                <option value="read">{{ __('admin.read') }}</option>
                <option value="replied">{{ __('admin.replied') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>
    </div>

    <div class="admin-table-container">
        <table class="admin-table min-w-full divide-y divide-brand-sand/40 text-sm">
            <thead class="text-xs uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.sender_name') }}</th>
                    <th class="px-4 py-3">{{ __('admin.phone_whatsapp') }}</th>
                    <th class="px-4 py-3">{{ __('admin.subject_message') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.received') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-sand/40">
                @forelse($messages as $msg)
                    <tr class="{{ $msg->status === 'new' ? 'bg-brand-sand/20 font-semibold' : '' }}">
                        <td class="px-4 py-3 text-brand-charcoal">
                            <div class="font-bold">{{ $msg->name }}</div>
                            <div class="text-xs text-brand-charcoal/60 font-normal">{{ $msg->email ?: __('admin.no_email') }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-brand-charcoal/80">
                            {{ $msg->phone ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-brand-charcoal/80 max-w-xs truncate">
                            <span class="font-bold text-brand-charcoal">{{ $msg->subject ?: __('admin.general_inquiry') }}:</span>
                            {{ Str::limit($msg->message, 60) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <select wire:change="updateStatus({{ $msg->id }}, $event.target.value)"
                                    class="text-xs py-1 px-2 border rounded font-bold {{ $msg->status === 'new' ? 'admin-badge-featured' : ($msg->status === 'replied' ? 'admin-badge-published' : 'admin-badge-draft') }}">
                                <option value="new" {{ $msg->status === 'new' ? 'selected' : '' }}>{{ __('admin.new') }}</option>
                                <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>{{ __('admin.read') }}</option>
                                <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>{{ __('admin.replied') }}</option>
                                <option value="archived" {{ $msg->status === 'archived' ? 'selected' : '' }}>{{ __('admin.archived') }}</option>
                            </select>
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-brand-charcoal/60">
                            {{ $msg->created_at->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <button wire:click="viewMessage({{ $msg->id }})" class="text-brand-copper hover:text-brand-copper-hover font-bold">{{ __('admin.view') }}</button>
                            <button wire:click="deleteMessage({{ $msg->id }})" wire:confirm="{{ __('admin.delete_inquiry_confirm') }}" class="text-rose-600 hover:text-rose-800 font-bold">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-brand-charcoal/50">{{ __('admin.no_messages_received') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-brand-sand/60">
            {{ $messages->links() }}
        </div>
    </div>

    <!-- Message Detail Modal -->
    @if($showMessageModal && $selectedMessage)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-brand-charcoal/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="admin-card max-w-lg w-full p-6 shadow-xl" @click.outside="$wire.closeModal()">
                <div class="flex items-center justify-between pb-3 border-b border-brand-sand/60 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-brand-charcoal">{{ $selectedMessage->name }}</h3>
                        <p class="text-xs text-brand-charcoal/60">{{ $selectedMessage->created_at->format('M d, Y - h:i A') }}</p>
                    </div>
                    <button wire:click="closeModal" class="text-brand-charcoal/60 hover:text-brand-charcoal text-xl font-bold">&times;</button>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between p-2.5 bg-brand-ivory border border-brand-sand rounded-lg text-xs">
                        <div>
                            <span class="text-brand-charcoal/70">{{ __('admin.phone') }}:</span>
                            <span class="font-mono font-bold text-brand-charcoal ms-1">{{ $selectedMessage->phone ?: __('admin.not_provided') }}</span>
                        </div>
                        <div>
                            <span class="text-brand-charcoal/70">{{ __('admin.email') }}:</span>
                            <span class="font-bold text-brand-charcoal ms-1">{{ $selectedMessage->email ?: __('admin.not_provided') }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-bold uppercase text-brand-charcoal/70">{{ __('admin.subject') }}</div>
                        <div class="font-bold text-brand-charcoal mt-0.5">{{ $selectedMessage->subject ?: __('admin.general_inquiry') }}</div>
                    </div>

                    <div>
                        <div class="text-xs font-bold uppercase text-brand-charcoal/70">{{ __('admin.message_body') }}</div>
                        <div class="mt-1 p-3 bg-brand-ivory border border-brand-sand rounded-lg text-brand-charcoal whitespace-pre-wrap leading-relaxed">
                            {{ $selectedMessage->message }}
                        </div>
                    </div>

                    @php
                        $replyWhatsappUrl = app(\App\Services\WhatsAppService::class)->replyUrl($selectedMessage->phone);
                    @endphp
                    @if($replyWhatsappUrl)
                        <div class="pt-2">
                            <a href="{{ $replyWhatsappUrl }}" target="_blank"
                               class="inline-flex items-center justify-center w-full py-2 px-4 rounded-lg bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs transition shadow-xs">
                                {{ __('admin.reply_via_whatsapp') }} &nearr;
                            </a>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-brand-sand/60 text-right rtl:text-left">
                    <button wire:click="closeModal" class="px-4 py-1.5 border border-brand-sand rounded-lg text-sm text-brand-charcoal hover:bg-brand-ivory font-bold transition shadow-xs">{{ __('admin.close') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
