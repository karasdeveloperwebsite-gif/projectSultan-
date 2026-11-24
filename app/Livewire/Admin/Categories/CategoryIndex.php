<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Categories Management')]
class CategoryIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterParent = '';
    public string $sortField = 'sort_order';
    public string $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterParent' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterParent(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleActive(Category $category): void
    {
        $this->authorize('update', $category);
        $category->update(['is_active' => !$category->is_active]);
        session()->flash('success', __('admin.category_status_updated'));
    }

    public function deleteCategory(Category $category): void
    {
        $this->authorize('delete', $category);
        if ($category->children()->count() > 0) {
            session()->flash('error', __('admin.category_has_subcategories'));
            return;
        }

        if ($category->products()->count() > 0) {
            session()->flash('error', __('admin.category_has_products'));
            return;
        }

        $category->delete();
        session()->flash('success', __('admin.category_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', Category::class);

        $query = Category::query()
            ->with(['parent', 'primaryImage'])
            ->withCount(['products', 'children']);

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")
                  ->orWhere('name_ar', 'like', "%{$this->search}%")
                  ->orWhere('slug_en', 'like', "%{$this->search}%")
                  ->orWhere('slug_ar', 'like', "%{$this->search}%");
            });
        }

        if ($this->filterParent === 'root') {
            $query->whereNull('parent_id');
        } elseif (!empty($this->filterParent)) {
            $query->where('parent_id', $this->filterParent);
        }

        $categories = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);
        $parentCategories = Category::whereNull('parent_id')->orderBy('sort_order')->get();

        return view('livewire.admin.categories.category-index', [
            'categories' => $categories,
            'parentCategories' => $parentCategories,
            'heading' => __('admin.categories'),
        ]);
    }
}
