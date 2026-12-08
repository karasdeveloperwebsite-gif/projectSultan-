@props([
    'paginator' => null,
])

@if($paginator && $paginator->hasPages())
    <div {{ $attributes->merge(['class' => 'px-4 py-3 border-t border-line-subtle bg-background/40 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-ink-muted']) }}>
        <div class="tabular-nums">
            {{ $paginator->links() }}
        </div>
    </div>
@elseif(trim($slot) !== '')
    <div {{ $attributes->merge(['class' => 'px-4 py-3 border-t border-line-subtle bg-background/40 text-xs text-ink-muted tabular-nums']) }}>
        {{ $slot }}
    </div>
@endif
