<?php

namespace App\Livewire\Frontend;

use App\Models\Slider;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class DynamicSlider extends Component
{
    public string $pageKey = Slider::PAGE_HOME;
    public string $variant = 'page';
    public bool $autoplay = true;
    public int $intervalMs = 6000;
    public bool $showFallback = false;

    public function mount(
        string $pageKey = Slider::PAGE_HOME,
        string $variant = 'page',
        bool $autoplay = true,
        int $intervalMs = 6000,
        ?bool $showFallback = null
    ): void {
        $this->pageKey = $pageKey;
        $this->variant = $variant;
        $this->autoplay = $autoplay;
        $this->intervalMs = $intervalMs;
        $this->showFallback = $showFallback ?? ($variant === 'hero');
    }

    #[Computed]
    public function sliders(): Collection
    {
        return Slider::query()
            ->forTargetPage($this->pageKey)
            ->current()
            ->ordered()
            ->with(['primaryImage', 'media'])
            ->get();
    }

    public function render()
    {
        return view('livewire.frontend.dynamic-slider', [
            'sliders' => $this->sliders,
        ]);
    }
}
