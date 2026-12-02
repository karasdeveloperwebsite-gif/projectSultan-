<?php

namespace App\Livewire\Admin\Sliders;

use App\Livewire\Forms\SliderForm;
use App\Models\Slider;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Hero Slide')]
class SliderEdit extends Component
{
    use WithFileUploads;

    public SliderForm $form;
    public Slider $slider;

    public function mount(Slider $slider): void
    {
        $this->authorize('update', $slider);
        $this->slider = $slider->load('primaryImage');
        $this->form->setSlider($this->slider);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->slider);
        $this->form->update();
        session()->flash('success', __('admin.slider_updated'));

        if ($continue) {
            $this->slider->refresh()->load('primaryImage');
            $this->form->setSlider($this->slider);
            return null;
        }

        return redirect()->route('admin.sliders');
    }

    public function render()
    {
        return view('livewire.admin.sliders.slider-form', [
            'isEditing' => true,
            'slider' => $this->slider,
            'heading' => __('admin.edit_slider'),
            'groupedTargetPages' => Slider::groupedTargetPages(),
        ]);
    }
}
