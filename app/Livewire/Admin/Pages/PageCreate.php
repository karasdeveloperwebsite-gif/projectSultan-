<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Forms\PageForm;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Slider;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Create CMS Page')]
class PageCreate extends Component
{
    public PageForm $form;
    public string $activeTab = 'settings';

    public function mount(): void
    {
        $this->authorize('create', Page::class);
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['settings', 'seo', 'content'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Page::class);
        $page = $this->form->store();
        session()->flash('success', __('admin.page_created'));

        if ($continue) {
            return redirect()->route('admin.pages.edit', ['page' => $page->id, 'tab' => 'builder']);
        }

        return redirect()->route('admin.pages');
    }

    public function render()
    {
        $sliders = Slider::active()->ordered()->get();

        return view('livewire.admin.pages.page-form', [
            'isEditing' => false,
            'page' => null,
            'heading' => __('admin.create_page'),
            'sliders' => $sliders,
            'sections' => collect(),
            'typeLabels' => PageSection::typeLabels(),
        ]);
    }
}
