<div>
    @if($sliders->isNotEmpty() || $showFallback)
        <x-frontend.sections.hero-slider
            :section="null"
            :data="[
                'sliders' => $sliders,
                'autoplay' => $autoplay,
                'interval_ms' => $intervalMs,
                'variant' => $variant,
                'show_fallback' => $showFallback,
            ]"
        />
    @endif
</div>
