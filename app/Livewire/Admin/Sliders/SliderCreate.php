<?php

namespace App\Livewire\Admin\Sliders;

use App\Livewire\Forms\SliderForm;
use App\Models\Slider;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Create Hero Slide')]
class SliderCreate extends Component
{
    use WithFileUploads;

    public SliderForm $form;

    public function mount(): void
    {
        $this->authorize('create', Slider::class);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Slider::class);
        $slider = $this->form->store();
        session()->flash('success', __('admin.slider_created'));

        if ($continue) {
            return redirect()->route('admin.sliders.edit', $slider);
        }

        return redirect()->route('admin.sliders');
    }

    public function render()
    {
        return view('livewire.admin.sliders.slider-form', [
            'isEditing' => false,
            'heading' => __('admin.create_slider'),
            'groupedTargetPages' => Slider::groupedTargetPages(),
        ]);
    }
}
