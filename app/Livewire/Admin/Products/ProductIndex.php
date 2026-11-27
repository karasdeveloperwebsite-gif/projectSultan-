<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Products Management')]
class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterCategory = '';
    public string $filterStatus = '';
    public string $filterFeatured = '';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategory' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'filterFeatured' => ['except' => ''],
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterCategory(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }
    public function updatingFilterFeatured(): void { $this->resetPage(); }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleFeatured(Product $product): void
    {
        $this->authorize('update', $product);
        $product->update(['is_featured' => !$product->is_featured]);
        session()->flash('success', __('admin.product_featured_updated'));
    }

    public function updateStatus(Product $product, string $newStatus): void
    {
        $this->authorize('update', $product);
        if (!in_array($newStatus, ['draft', 'published', 'archived'])) {
            return;
        }

        $publishedAt = $newStatus === 'published' ? ($product->published_at ?: now()) : null;
        $product->update([
            'status' => $newStatus,
            'published_at' => $publishedAt,
        ]);

        session()->flash('success', __('admin.product_status_updated'));
    }

    public function deleteProduct(Product $product): void
    {
        $this->authorize('delete', $product);
        $product->delete();
        session()->flash('success', __('admin.product_deleted'));
    }

    public function render()
    {
        $this->authorize('viewAny', Product::class);

        $query = Product::query()
            ->with(['category', 'primaryImage', 'collections'])
            ->withCount('media');

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")
                  ->orWhere('name_ar', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%")
                  ->orWhere('slug_en', 'like', "%{$this->search}%");
            });
        }

        if (!empty($this->filterCategory)) {
            $query->where('category_id', $this->filterCategory);
        }

        if (!empty($this->filterStatus)) {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterFeatured !== '') {
            $query->where('is_featured', (bool) $this->filterFeatured);
        }

        $products = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);
        $categories = Category::orderBy('name_en')->get();

        return view('livewire.admin.products.product-index', [
            'products' => $products,
            'categories' => $categories,
            'heading' => __('admin.products'),
        ]);
    }
}
