<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\CustomerReview;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Slider;
use App\Services\HomeSectionService;
use Illuminate\View\View;

class FrontendController extends Controller
{
    /**
     * Display the dynamic localized homepage.
     */
    public function home(HomeSectionService $sectionService): View
    {
        $sliders = Slider::forTargetPage(Slider::PAGE_HOME)->current()->ordered()->with(['primaryImage', 'media'])->get();
        $categories = Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->take(8)->get();
        $collections = Collection::published()->featured()->ordered()->with('media')->take(4)->get();
        $featuredProducts = Product::published()->featured()->with(['category', 'media'])->ordered()->take(8)->get();
        $latestProducts = Product::published()->latest()->with(['category', 'media'])->take(8)->get();
        $gallery = GalleryItem::active()->ordered()->with('media')->take(6)->get();
        $customerReviews = CustomerReview::active()->homepageOrdered()->with('media')->take(8)->get();
        $sections = HomeSection::active()->ordered()->get();
        $renderableSections = $sectionService->getRenderableSections();

        return view('frontend.home', [
            'sliders' => $sliders,
            'categories' => $categories,
            'collections' => $collections,
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'gallery' => $gallery,
            'customerReviews' => $customerReviews,
            'sections' => $sections,
            'renderableSections' => $renderableSections,
        ]);
    }

    /**
     * Display the localized about us page.
     */
    public function about(): View
    {
        $page = Page::published()
            ->where('system_key', Page::SYSTEM_ABOUT)
            ->with(['activeSections.media', 'activeSections.primaryImage', 'slider.media', 'slider.primaryImage'])
            ->first();

        $featuredSection = $page?->activeSections
            ->firstWhere('type', PageSection::TYPE_FEATURED_PRODUCTS);
        $sectionConfig = $featuredSection?->configuration ?? [];
        $productLimit = max(1, min(24, (int) ($sectionConfig['limit'] ?? 8)));
        $homeProductLimit = 8;
        $homeProductIds = Product::published()->featured()->ordered()->take($homeProductLimit)->pluck('id')
            ->merge(Product::published()->latest()->take($homeProductLimit)->pluck('id'))
            ->unique()
            ->values();

        $aboutProductQuery = Product::published()
            ->with(['category', 'media', 'primaryImage'])
            ->ordered();
        if (! empty($sectionConfig['category_id'])) {
            $aboutProductQuery->where('category_id', (int) $sectionConfig['category_id']);
        }

        $aboutProducts = (clone $aboutProductQuery)
            ->whereNotIn('id', $homeProductIds)
            ->take($productLimit)
            ->get();

        // When the catalog has no alternatives in this category, show its real products rather than an empty block.
        if ($aboutProducts->isEmpty()) {
            $aboutProducts = $aboutProductQuery->take($productLimit)->get();
        }

        return view('frontend.about', [
            'page' => $page,
            'aboutProducts' => $aboutProducts,
        ]);
    }

    /**
     * Display the localized contact page.
     */
    public function contact(): View
    {
        return view('frontend.contact');
    }

    /**
     * Display the localized product catalog.
     */
    public function products(): View
    {
        return view('frontend.products');
    }

    /**
     * Display a single fabric details page.
     */
    public function showProduct(string $locale, string $slug): View
    {
        // Resolve published product by Arabic or English slug
        $product = Product::published()
            ->with(['category', 'media', 'primaryImage', 'collections', 'features', 'colors'])
            ->where(function ($q) use ($slug) {
                $q->where('slug_ar', $slug)
                  ->orWhere('slug_en', $slug);
            })
            ->firstOrFail();

        // Prefer actual products from this category, then products in one of
        // the same published collections. Never pad the section with unrelated items.
        $relatedProducts = $product->category_id
            ? Product::published()
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category_id)
                ->with(['category', 'media', 'primaryImage'])
                ->ordered()
                ->take(4)
                ->get()
            : collect();

        if ($relatedProducts->count() < 4) {
            $collectionIds = $product->collections
                ->where('status', 'published')
                ->pluck('id');
            $excludeIds = $relatedProducts->pluck('id')->push($product->id)->all();

            if ($collectionIds->isNotEmpty()) {
                $additional = Product::published()
                    ->whereNotIn('id', $excludeIds)
                    ->whereHas('collections', fn ($query) => $query->whereIn('collections.id', $collectionIds))
                    ->with(['category', 'media', 'primaryImage'])
                    ->ordered()
                    ->take(4 - $relatedProducts->count())
                    ->get();

                $relatedProducts = $relatedProducts->concat($additional);
            }
        }

        return view('frontend.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Display the localized categories page.
     */
    public function categories(): View
    {
        $allCategories = Category::active()
            ->withCount(['products' => fn ($query) => $query->published()])
            ->with(['media', 'primaryImage'])
            ->ordered()
            ->get();

        $byId = $allCategories->keyBy('id');
        foreach ($allCategories as $category) {
            $category->setRelation('children', collect());
        }
        foreach ($allCategories as $category) {
            if ($category->parent_id && $byId->has($category->parent_id)) {
                $byId->get($category->parent_id)->children->push($category);
            }
        }

        $aggregateProducts = function (Category $category) use (&$aggregateProducts): int {
            $count = (int) $category->products_count;
            foreach ($category->children as $child) {
                $count += $aggregateProducts($child);
            }
            $category->setAttribute('published_products_count_total', $count);

            return $count;
        };

        $categories = $allCategories->whereNull('parent_id')->values();
        foreach ($categories as $category) {
            $aggregateProducts($category);
            $visualCategory = $category;
            if ($visualCategory->media->isEmpty()) {
                $visualCategory = $category->children->first(function (Category $child) {
                    return $child->media->isNotEmpty();
                }) ?? $category->children->first() ?? $category;
            }
            $category->setAttribute('showcase_image_url', $visualCategory->media->isNotEmpty()
                ? $visualCategory->image_url
                : null);
        }

        return view('frontend.categories', [
            'categories' => $categories,
        ]);
    }

    /**
     * Display a single category catalog page.
     */
    public function showCategory(string $locale, string $slug): View
    {
        $category = Category::active()
            ->where(function ($q) use ($slug) {
                $q->where('slug_ar', $slug)->orWhere('slug_en', $slug);
            })
            ->with(['media', 'primaryImage', 'parent', 'children' => fn ($query) => $query->active()->with(['media', 'primaryImage'])->withCount(['products' => fn ($products) => $products->published()])])
            ->firstOrFail();

        return view('frontend.categories.show', [
            'category' => $category,
        ]);
    }

    /**
     * Display the localized collections page.
     */
    public function collections(): View
    {
        $collections = Collection::published()
            ->withCount(['products' => fn($q) => $q->published()])
            ->with('media')
            ->ordered()
            ->paginate(12);

        return view('frontend.collections', [
            'collections' => $collections,
        ]);
    }

    /**
     * Display a single curated marketing collection page.
     */
    public function showCollection(string $locale, string $slug): View
    {
        $collection = Collection::published()
            ->where(function ($q) use ($slug) {
                $q->where('slug_ar', $slug)->orWhere('slug_en', $slug);
            })
            ->with('media')
            ->firstOrFail();

        $products = $collection->products()
            ->published()
            ->with(['category', 'media'])
            ->paginate(12);

        return view('frontend.collections.show', [
            'collection' => $collection,
            'products' => $products,
        ]);
    }

    /**
     * Display a dynamic content / legal page.
     */
    public function showPage(string $locale, string $slug): View
    {
        $page = Page::published()
            ->bySlug($slug)
            ->with(['media', 'activeSections', 'slider.media'])
            ->firstOrFail();

        return view('frontend.pages.show', [
            'page' => $page,
        ]);
    }

    /**
     * Display the localized showroom gallery page.
     */
    public function gallery(): View
    {
        $galleryItems = GalleryItem::active()
            ->ordered()
            ->with('media')
            ->paginate(12);

        return view('frontend.gallery', [
            'galleryItems' => $galleryItems,
        ]);
    }
}
