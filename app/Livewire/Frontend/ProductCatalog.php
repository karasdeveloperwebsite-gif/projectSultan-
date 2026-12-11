<?php

namespace App\Livewire\Frontend;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Locked;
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

    #[Url(as: 'colors', except: [])]
    public array $selectedColors = [];

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    #[Url(except: false)]
    public bool $featuredOnly = false;

    public bool $filtersOpen = false;

    #[Locked]
    public string $scopeCategory = '';

    public int $perPage = 12;

    public function mount(?string $scopeCategory = null): void
    {
        $this->scopeCategory = $scopeCategory ?? '';
    }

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

    public function updatingSelectedColors(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedColors(): void
    {
        $this->selectedColors = ProductColor::active()
            ->whereIn('id', collect($this->selectedColors)->map(fn ($id) => (int) $id)->filter()->unique())
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        if (! in_array($this->sort, ['newest', 'featured', 'custom'], true)) {
            $this->sort = 'newest';
        }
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
        $this->reset(['search', 'category', 'collection', 'selectedColors', 'sort', 'featuredOnly']);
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

    public function clearColor(int $colorId): void
    {
        $this->selectedColors = array_values(array_filter(
            $this->selectedColors,
            fn ($id) => (int) $id !== $colorId
        ));
        $this->resetPage();
    }

    private function categoryIds(string $filter): array
    {
        $categories = Category::active()->get(['id', 'parent_id', 'slug_ar', 'slug_en']);
        $selected = $categories->first(fn ($category) => (string) $category->id === $filter
            || $category->slug_ar === $filter || $category->slug_en === $filter);
        if (! $selected) return [];

        $ids = [(int) $selected->id];
        $parents = [$selected->id];
        do {
            $children = $categories->whereIn('parent_id', $parents)->pluck('id')->map(fn ($id) => (int) $id)->all();
            $newChildren = array_values(array_diff($children, $ids));
            $ids = array_merge($ids, $newChildren);
            $parents = $newChildren;
        } while ($parents !== []);

        return $ids;
    }

    /** IDs inside an optional category page scope; null means the full catalog. */
    private function scopeCategoryIds(): ?array
    {
        return $this->scopeCategory === '' ? null : $this->categoryIds($this->scopeCategory);
    }

    private function applyFilters(Builder $query, bool $applyColors = true): Builder
    {
        $scopeIds = $this->scopeCategoryIds();
        if ($scopeIds !== null) {
            $query->whereIn('category_id', $scopeIds ?: [-1]);
        }

        $term = trim($this->search);
        if ($term !== '') {
            $query->where(function ($matches) use ($term) {
                $matches->where('name_ar', 'like', "%{$term}%")
                    ->orWhere('name_en', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('short_description_ar', 'like', "%{$term}%")
                    ->orWhere('short_description_en', 'like', "%{$term}%")
                    ->orWhere('description_ar', 'like', "%{$term}%")
                    ->orWhere('description_en', 'like', "%{$term}%")
                    ->orWhereHas('category', fn ($category) => $category->where('name_ar', 'like', "%{$term}%")
                        ->orWhere('name_en', 'like', "%{$term}%"));
            });
        }

        if ($this->category !== '') {
            $ids = $this->categoryIds($this->category);
            if ($scopeIds !== null) {
                $ids = array_values(array_intersect($ids, $scopeIds));
            }
            $query->whereIn('category_id', $ids ?: [-1]);
        }

        if ($this->collection !== '') {
            $collection = $this->collection;
            $query->whereHas('collections', fn ($collections) => $collections->published()->where(function ($match) use ($collection) {
                if (is_numeric($collection)) {
                    $match->where('collections.id', (int) $collection);
                } else {
                    $match->where('slug_ar', $collection)->orWhere('slug_en', $collection);
                }
            }));
        }

        if ($this->featuredOnly) $query->featured();

        if ($applyColors && $this->selectedColors !== []) {
            $colorIds = collect($this->selectedColors)->map(fn ($id) => (int) $id)->filter()->unique()->all();
            $query->whereHas('colors', fn ($colors) => $colors->active()->whereIn('product_colors.id', $colorIds));
        }

        return $query;
    }

    private function productQuery(bool $applyColors = true): Builder
    {
        return $this->applyFilters(Product::published()->with(['category', 'media', 'primaryImage', 'collections', 'colors']), $applyColors);
    }

    /**
     * Render catalog listing.
     */
    public function render()
    {
        $query = $this->productQuery();
        switch ($this->sort) {
            case 'featured':
                $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
                break;
            case 'custom':
                $query->ordered();
                break;
            case 'newest':
            default:
                $query->orderByDesc('published_at')->orderByDesc('created_at')->orderByDesc('id');
                break;
        }

        $products = $query->paginate($this->perPage);

        $scopeIds = $this->scopeCategoryIds();
        $categories = Category::active()
            ->withCount(['products' => fn($q) => $q->published()])
            ->ordered()
            ->get()
            ->when($scopeIds !== null, fn ($items) => $items->whereIn('id', $scopeIds));
        $categoryMap = $categories->keyBy('id');
        $categories->each(function ($category) use ($categoryMap) {
            $depth = 0;
            $parentId = $category->parent_id;
            while ($parentId && $depth < 8 && $categoryMap->has($parentId)) {
                $depth++;
                $parentId = $categoryMap->get($parentId)->parent_id;
            }
            $category->setAttribute('depth', $depth);
        });

        $collections = Collection::published()
            ->withCount(['products' => function ($query) use ($scopeIds) {
                $query->published();
                if ($scopeIds !== null) $query->whereIn('category_id', $scopeIds ?: [-1]);
            }])
            ->ordered()
            ->get()
            ->when($scopeIds !== null, fn ($items) => $items->filter(fn ($collection) => $collection->products_count > 0)->values());

        $availableColors = ProductColor::active()
            ->whereHas('products', fn (Builder $products) => $this->applyFilters($products->published(), false))
            ->ordered()
            ->get();
        $selectedColorOptions = ProductColor::active()->whereIn('id', collect($this->selectedColors)->map(fn ($id) => (int) $id))->ordered()->get();

        // Active category/collection names for filter pills
        $selectedCategory = !empty($this->category)
            ? $categories->first(fn($c) => (string)$c->id === $this->category || $c->slug_ar === $this->category || $c->slug_en === $this->category)
            : ($this->scopeCategory !== '' ? $categories->first(fn ($c) => $c->slug_ar === $this->scopeCategory || $c->slug_en === $this->scopeCategory) : null);

        $selectedCollection = !empty($this->collection)
            ? $collections->first(fn($c) => (string)$c->id === $this->collection || $c->slug_ar === $this->collection || $c->slug_en === $this->collection)
            : null;

        $activeFilterCount = (int) (trim($this->search) !== '') + (int) ($selectedCategory !== null)
            + (int) ($selectedCollection !== null) + count($selectedColorOptions) + (int) $this->featuredOnly;

        return view('livewire.frontend.product-catalog', [
            'products' => $products,
            'categories' => $categories,
            'collections' => $collections,
            'selectedCategory' => $selectedCategory,
            'selectedCollection' => $selectedCollection,
            'availableColors' => $availableColors,
            'selectedColorOptions' => $selectedColorOptions,
            'activeFilterCount' => $activeFilterCount,
        ]);
    }
}
