<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Collection;
use App\Models\CustomerReview;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Page;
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
            ->with(['activeSections', 'slider.media'])
            ->first();

        return view('frontend.about', [
            'page' => $page,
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
            ->with(['category', 'media', 'collections', 'features'])
            ->where(function ($q) use ($slug) {
                $q->where('slug_ar', $slug)
                  ->orWhere('slug_en', $slug);
            })
            ->firstOrFail();

        // 4 related fabrics from the same category
        $relatedProducts = Product::published()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                if ($product->category_id) {
                    $q->where('category_id', $product->category_id);
                }
            })
            ->with(['category', 'media'])
            ->ordered()
            ->take(4)
            ->get();

        // Pad with other featured fabrics if needed
        if ($relatedProducts->count() < 4) {
            $excludeIds = $relatedProducts->pluck('id')->push($product->id)->all();
            $additional = Product::published()
                ->whereNotIn('id', $excludeIds)
                ->with(['category', 'media'])
                ->ordered()
                ->take(4 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($additional);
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
        $categories = Category::active()
            ->root()
            ->withCount(['products' => fn($q) => $q->published()])
            ->with(['media', 'children' => fn($q) => $q->active()->withCount(['products' => fn($p) => $p->published()])])
            ->ordered()
            ->get();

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
            ->with(['media', 'children'])
            ->firstOrFail();

        $categoryIds = array_merge([$category->id], $category->getAllDescendantIds());

        $products = Product::published()
            ->whereIn('category_id', $categoryIds)
            ->with(['category', 'media'])
            ->ordered()
            ->paginate(12);

        return view('frontend.categories.show', [
            'category' => $category,
            'products' => $products,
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
