<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Forms\PageForm;
use App\Models\Page;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Create CMS Page')]
class PageCreate extends Component
{
    public PageForm $form;

    public function mount(): void
    {
        $this->authorize('create', Page::class);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Page::class);
        $page = $this->form->store();
        session()->flash('success', __('admin.page_created'));

        if ($continue) {
            return redirect()->route('admin.pages.edit', $page);
        }

        return redirect()->route('admin.pages');
    }

    public function render()
    {
        return view('livewire.admin.pages.page-form', [
            'isEditing' => false,
            'heading' => __('admin.create_page'),
        ]);
    }
}
