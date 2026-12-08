@props([
    'striped' => false,
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-xl shadow-xs overflow-hidden']) }}>
    <div class="overflow-x-auto custom-scrollbar">
        <table class="admin-table min-w-full divide-y divide-line-subtle text-sm text-start">
            @if(isset($head))
                <thead>
                    {{ $head }}
                </thead>
            @endif
            <tbody class="divide-y divide-line-subtle {{ $striped ? '[&>tr:nth-child(even)]:bg-surface-subtle/40' : '' }}">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if(isset($footer))
        <div class="px-4 py-3 border-t border-line-subtle bg-background/40">
            {{ $footer }}
        </div>
    @endif
</div>
