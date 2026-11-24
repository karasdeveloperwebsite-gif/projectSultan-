<?php

namespace App\Livewire\Admin\Categories;

use App\Livewire\Forms\CategoryForm;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit Category')]
class CategoryEdit extends Component
{
    use WithFileUploads;

    public CategoryForm $form;
    public Category $category;

    public function mount(Category $category): void
    {
        $this->authorize('update', $category);
        $this->category = $category->load('primaryImage');
        $this->form->setCategory($this->category);
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->category);
        $this->form->update();
        session()->flash('success', __('admin.category_updated'));

        if ($continue) {
            $this->category->refresh()->load('primaryImage');
            $this->form->setCategory($this->category);
            return null;
        }

        return redirect()->route('admin.categories');
    }

    public function render()
    {
        $categories = Category::whereNull('parent_id')
            ->where('id', '!=', $this->category->id)
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        return view('livewire.admin.categories.category-form', [
            'isEditing' => true,
            'categories' => $categories,
            'category' => $this->category,
            'heading' => __('admin.edit_category'),
        ]);
    }
}
