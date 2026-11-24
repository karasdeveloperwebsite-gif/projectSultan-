<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Forms\PageForm;
use App\Models\Page;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Edit CMS Page')]
class PageEdit extends Component
{
    public PageForm $form;
    public Page $page;

    public function mount(Page $page): void
    {
        $this->authorize('update', $page);
        $this->page = $page;
        $this->form->setPage($this->page);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->page);
        $this->form->update();
        session()->flash('success', __('admin.page_updated'));

        if ($continue) {
            $this->page->refresh();
            $this->form->setPage($this->page);
            return null;
        }

        return redirect()->route('admin.pages');
    }

    public function render()
    {
        return view('livewire.admin.pages.page-form', [
            'isEditing' => true,
            'page' => $this->page,
            'heading' => __('admin.edit_page'),
        ]);
    }
}
