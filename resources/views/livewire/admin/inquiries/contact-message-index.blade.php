<div>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-base font-semibold text-gray-900">{{ __('admin.inbound_messages') }}</h2>
            <p class="text-xs text-gray-500">{{ __('admin.inbound_messages_subtitle') }}</p>
        </div>

        <div class="flex items-center space-x-3 rtl:space-x-reverse">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.search_inquiries_placeholder') }}"
                   class="px-3 py-1.5 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">

            <select wire:model.live="filterStatus" class="py-1.5 px-3 border rounded-md text-sm">
                <option value="">{{ __('admin.all_statuses') }}</option>
                <option value="new">{{ __('admin.new_unread') }}</option>
                <option value="read">{{ __('admin.read') }}</option>
                <option value="replied">{{ __('admin.replied') }}</option>
                <option value="archived">{{ __('admin.archived') }}</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider text-left rtl:text-right">
                <tr>
                    <th class="px-4 py-3">{{ __('admin.sender_name') }}</th>
                    <th class="px-4 py-3">{{ __('admin.phone_whatsapp') }}</th>
                    <th class="px-4 py-3">{{ __('admin.subject_message') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.status') }}</th>
                    <th class="px-4 py-3 text-center">{{ __('admin.received') }}</th>
                    <th class="px-4 py-3 text-right rtl:text-left">{{ __('admin.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($messages as $msg)
                    <tr class="hover:bg-gray-50/60 transition {{ $msg->status === 'new' ? 'bg-amber-50/30 font-medium' : '' }}">
                        <td class="px-4 py-3 text-gray-900">
                            <div>{{ $msg->name }}</div>
                            <div class="text-xs text-gray-400 font-normal">{{ $msg->email ?: __('admin.no_email') }}</div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-700">
                            {{ $msg->phone ?: '—' }}
                        </td>
                        <td class="px-4 py-3 text-gray-700 max-w-xs truncate">
                            <span class="font-semibold text-gray-900">{{ $msg->subject ?: __('admin.general_inquiry') }}:</span>
                            {{ Str::limit($msg->message, 60) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <select wire:change="updateStatus({{ $msg->id }}, $event.target.value)"
                                    class="text-xs py-1 px-2 border rounded font-semibold {{ $msg->status === 'new' ? 'bg-amber-100 text-amber-800 border-amber-300' : ($msg->status === 'replied' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-gray-100 text-gray-700 border-gray-300') }}">
                                <option value="new" {{ $msg->status === 'new' ? 'selected' : '' }}>{{ __('admin.new') }}</option>
                                <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>{{ __('admin.read') }}</option>
                                <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>{{ __('admin.replied') }}</option>
                                <option value="archived" {{ $msg->status === 'archived' ? 'selected' : '' }}>{{ __('admin.archived') }}</option>
                            </select>
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-gray-500">
                            {{ $msg->created_at->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3 text-right rtl:text-left space-x-2 rtl:space-x-reverse font-medium">
                            <button wire:click="viewMessage({{ $msg->id }})" class="text-slate-600 hover:text-slate-900">{{ __('admin.view') }}</button>
                            <button wire:click="deleteMessage({{ $msg->id }})" wire:confirm="{{ __('admin.delete_inquiry_confirm') }}" class="text-rose-600 hover:text-rose-900">{{ __('admin.delete') }}</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">{{ __('admin.no_messages_received') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-gray-200">
            {{ $messages->links() }}
        </div>
    </div>

    <!-- Message Detail Modal -->
    @if($showMessageModal && $selectedMessage)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-lg border border-gray-200 shadow-xl max-w-lg w-full p-6" @click.outside="$wire.closeModal()">
                <div class="flex items-center justify-between pb-3 border-b border-gray-200 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">{{ $selectedMessage->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $selectedMessage->created_at->format('M d, Y - h:i A') }}</p>
                    </div>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded text-xs">
                        <div>
                            <span class="text-gray-500">{{ __('admin.phone') }}:</span>
                            <span class="font-mono font-bold text-gray-800 ms-1">{{ $selectedMessage->phone ?: __('admin.not_provided') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">{{ __('admin.email') }}:</span>
                            <span class="font-bold text-gray-800 ms-1">{{ $selectedMessage->email ?: __('admin.not_provided') }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase text-gray-500">{{ __('admin.subject') }}</div>
                        <div class="font-medium text-gray-900 mt-0.5">{{ $selectedMessage->subject ?: __('admin.general_inquiry') }}</div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase text-gray-500">{{ __('admin.message_body') }}</div>
                        <div class="mt-1 p-3 bg-gray-50 border rounded text-gray-800 whitespace-pre-wrap leading-relaxed">
                            {{ $selectedMessage->message }}
                        </div>
                    </div>

                    @php
                        $replyWhatsappUrl = app(\App\Services\WhatsAppService::class)->replyUrl($selectedMessage->phone);
                    @endphp
                    @if($replyWhatsappUrl)
                        <div class="pt-2">
                            <a href="{{ $replyWhatsappUrl }}" target="_blank"
                               class="inline-flex items-center justify-center w-full py-2 px-4 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs transition">
                                {{ __('admin.reply_via_whatsapp') }} &nearr;
                            </a>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-gray-200 text-right rtl:text-left">
                    <button wire:click="closeModal" class="px-4 py-1.5 border rounded text-sm text-gray-700 hover:bg-gray-50">{{ __('admin.close') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
