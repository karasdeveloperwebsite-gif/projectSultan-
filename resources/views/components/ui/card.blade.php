@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-xl shadow-xs overflow-hidden']) }}>
    @if($title || isset($header) || isset($actions))
        <div class="px-5 py-4 border-b border-line-subtle flex items-center justify-between gap-4">
            @if(isset($header))
                {{ $header }}
            @else
                <div class="min-w-0">
                    @if($title)
                        <h3 class="text-sm font-bold text-ink truncate">{{ $title }}</h3>
                    @endif
                    @if($subtitle)
                        <p class="text-xs text-ink-muted mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
            @endif

            @if(isset($actions))
                <div class="flex items-center gap-2 shrink-0">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $padding ? 'p-5' : '' }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-5 py-3.5 border-t border-line-subtle bg-background/50">
            {{ $footer }}
        </div>
    @endif
</div>
