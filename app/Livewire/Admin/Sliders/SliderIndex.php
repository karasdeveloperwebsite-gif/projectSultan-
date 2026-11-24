<?php

namespace App\Livewire\Admin\Sliders;

use App\Models\Slider;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Hero Sliders Management')]
class SliderIndex extends Component
{
    use WithPagination;

    public function toggleActive(Slider $slider): void
    {
        $this->authorize('update', $slider);
        $slider->update(['is_active' => !$slider->is_active]);
        session()->flash('success', __('admin.slider_status_updated'));
    }

    public function deleteSlider(Slider $slider): void
    {
        $this->authorize('delete', $slider);
        $slider->delete();
        session()->flash('success', __('admin.slider_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', Slider::class);

        $sliders = Slider::with('primaryImage')->orderBy('sort_order')->paginate(10);
        return view('livewire.admin.sliders.slider-index', [
            'sliders' => $sliders,
            'heading' => __('admin.sliders'),
        ]);
    }
}
