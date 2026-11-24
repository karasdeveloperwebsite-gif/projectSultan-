<?php

namespace App\Livewire\Frontend;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $collection = '';

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    #[Url(except: false)]
    public bool $featuredOnly = false;

    public int $perPage = 12;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingCollection(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatingFeaturedOnly(): void
    {
        $this->resetPage();
    }

    /**
     * Clear all applied filters at once.
     */
    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'collection', 'sort', 'featuredOnly']);
        $this->resetPage();
    }

    /**
     * Clear search term.
     */
    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    /**
     * Clear active category filter.
     */
    public function clearCategory(): void
    {
        $this->category = '';
        $this->resetPage();
    }

    /**
     * Clear active collection filter.
     */
    public function clearCollection(): void
    {
        $this->collection = '';
        $this->resetPage();
    }

    /**
     * Render catalog listing.
     */
    public function render()
    {
        $query = Product::published()
            ->with(['category', 'media', 'collections']);

        // Search Filter
        if (!empty(trim($this->search))) {
            $term = trim($this->search);
            $query->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', "%{$term}%")
                  ->orWhere('name_en', 'like', "%{$term}%")
                  ->orWhere('sku', 'like', "%{$term}%")
                  ->orWhere('short_description_ar', 'like', "%{$term}%")
                  ->orWhere('short_description_en', 'like', "%{$term}%")
                  ->orWhere('description_ar', 'like', "%{$term}%")
                  ->orWhere('description_en', 'like', "%{$term}%");
            });
        }

        // Category Filter (ID or localized slug)
        if (!empty($this->category)) {
            $catFilter = $this->category;
            $query->whereHas('category', function ($q) use ($catFilter) {
                if (is_numeric($catFilter)) {
                    $q->where('id', (int) $catFilter);
                } else {
                    $q->where('slug_ar', $catFilter)
                      ->orWhere('slug_en', $catFilter);
                }
            });
        }

        // Collection Filter (ID or localized slug)
        if (!empty($this->collection)) {
            $colFilter = $this->collection;
            $query->whereHas('collections', function ($q) use ($colFilter) {
                if (is_numeric($colFilter)) {
                    $q->where('collections.id', (int) $colFilter);
                } else {
                    $q->where('collections.slug_ar', $colFilter)
                      ->orWhere('collections.slug_en', $colFilter);
                }
            });
        }

        // Featured Only
        if ($this->featuredOnly) {
            $query->where('is_featured', true);
        }

        // Sorting
        switch ($this->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'featured':
                $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
                break;
            case 'newest':
            default:
                $query->orderBy('sort_order')->orderByDesc('id');
                break;
        }

        $products = $query->paginate($this->perPage);

        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        $collections = Collection::published()
            ->withCount(['products' => fn($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        // Active category/collection names for filter pills
        $selectedCategory = !empty($this->category)
            ? $categories->first(fn($c) => (string)$c->id === $this->category || $c->slug_ar === $this->category || $c->slug_en === $this->category)
            : null;

        $selectedCollection = !empty($this->collection)
            ? $collections->first(fn($c) => (string)$c->id === $this->collection || $c->slug_ar === $this->collection || $c->slug_en === $this->collection)
            : null;

        return view('livewire.frontend.product-catalog', [
            'products' => $products,
            'categories' => $categories,
            'collections' => $collections,
            'selectedCategory' => $selectedCategory,
            'selectedCollection' => $selectedCollection,
        ]);
    }
}
