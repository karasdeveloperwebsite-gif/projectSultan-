<?php

namespace App\Livewire\Admin\Categories;

use App\Livewire\Forms\CategoryForm;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Create Category')]
class CategoryCreate extends Component
{
    use WithFileUploads;

    public CategoryForm $form;

    public function mount(): void
    {
        $this->authorize('create', Category::class);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('create', Category::class);
        $category = $this->form->store();
        session()->flash('success', __('admin.category_created'));

        if ($continue) {
            return redirect()->route('admin.categories.edit', $category);
        }

        return redirect()->route('admin.categories');
    }

    public function render()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        return view('livewire.admin.categories.category-form', [
            'isEditing' => false,
            'categories' => $categories,
            'heading' => __('admin.create_category'),
        ]);
    }
}
