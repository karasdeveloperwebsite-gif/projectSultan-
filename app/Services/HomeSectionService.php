<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Collection as MarketingCollection;
use App\Models\GalleryItem;
use App\Models\HomeSection;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Support\Collection;

class HomeSectionService
{
    /**
     * Retrieve all active sections ready for public rendering with resolved content.
     *
     * @return Collection<int, array{section: HomeSection, data: array}>
     */
    public function getRenderableSections(): Collection
    {
        $sections = HomeSection::active()->ordered()->with('media')->get();
        $renderable = collect();

        foreach ($sections as $section) {
            $data = $this->resolveContent($section);

            if ($this->shouldRender($section, $data)) {
                $renderable->push([
                    'section' => $section,
                    'data' => $data,
                ]);
            }
        }

        return $renderable;
    }

    /**
     * Resolve dynamic content data required by a specific section type.
     */
    public function resolveContent(HomeSection $section): array
    {
        $config = $section->configuration ?? [];

        return match ($section->type) {
            HomeSection::TYPE_HERO_SLIDER => $this->resolveHeroSlider($config),
            HomeSection::TYPE_BRAND_STORY => $this->resolveBrandStory($section, $config),
            HomeSection::TYPE_FEATURED_COLLECTIONS => $this->resolveFeaturedCollections($config),
            HomeSection::TYPE_FEATURED_PRODUCTS => $this->resolveFeaturedProducts($config),
            HomeSection::TYPE_LATEST_PRODUCTS => $this->resolveLatestProducts($config),
            HomeSection::TYPE_CATEGORIES => $this->resolveCategories($config),
            HomeSection::TYPE_GALLERY => $this->resolveGallery($config),
            HomeSection::TYPE_CUSTOM_CONTENT => $this->resolveCustomContent($section, $config),
            HomeSection::TYPE_WHY_US => $this->resolveWhyUs($section, $config),
            default => $this->resolveCustomContent($section, $config),
        };
    }

    /**
     * Verify whether a section should be rendered on the public homepage.
     * Prevents empty sections, missing records, or blank boxes.
     */
    public function shouldRender(HomeSection $section, array $data): bool
    {
        if (! $section->is_active) {
            return false;
        }

        return match ($section->type) {
            HomeSection::TYPE_HERO_SLIDER => isset($data['sliders']) && $data['sliders']->isNotEmpty(),
            HomeSection::TYPE_FEATURED_COLLECTIONS => isset($data['collections']) && $data['collections']->isNotEmpty(),
            HomeSection::TYPE_FEATURED_PRODUCTS,
            HomeSection::TYPE_LATEST_PRODUCTS => isset($data['products']) && $data['products']->isNotEmpty(),
            HomeSection::TYPE_CATEGORIES => isset($data['categories']) && $data['categories']->isNotEmpty(),
            HomeSection::TYPE_GALLERY => isset($data['gallery']) && $data['gallery']->isNotEmpty(),
            HomeSection::TYPE_WHY_US => isset($data['cards']) && $data['cards']->isNotEmpty(),
            HomeSection::TYPE_BRAND_STORY,
            HomeSection::TYPE_CUSTOM_CONTENT => !empty($section->title) || !empty($section->content) || !empty($data['image_url']),
            default => !empty($section->title) || !empty($section->content),
        };
    }

    /**
     * Resolve Hero Slider content.
     */
    protected function resolveHeroSlider(array $config): array
    {
        $query = Slider::forTargetPage(Slider::PAGE_HOME)
            ->current()
            ->ordered()
            ->with(['primaryImage', 'media']);

        if (! empty($config['slider_id'])) {
            $query->where('id', $config['slider_id']);
        }

        return [
            'sliders' => $query->get(),
            'autoplay' => (bool) ($config['autoplay'] ?? true),
            'interval_ms' => (int) ($config['interval_ms'] ?? 6000),
            'variant' => 'hero',
            'show_fallback' => false,
        ];
    }

    /**
     * Resolve Brand Story content.
     */
    protected function resolveBrandStory(HomeSection $section, array $config): array
    {
        return [
            'layout' => $config['layout'] ?? 'split_right',
            'show_stats' => (bool) ($config['show_stats'] ?? true),
            'image_url' => $config['image_url'] ?? $section->image_url ?? null,
            'button_text' => $section->button_text ?: __('frontend.explore_fabrics'),
            'button_url' => $section->button_url ?: route('frontend.about', ['locale' => current_locale()]),
        ];
    }

    /**
     * Resolve Featured Collections content.
     */
    protected function resolveFeaturedCollections(array $config): array
    {
        $limit = (int) ($config['limit'] ?? 4);
        $query = MarketingCollection::published()->ordered()->with('media');

        if (!empty($config['collection_ids']) && is_array($config['collection_ids'])) {
            $query->whereIn('id', $config['collection_ids']);
        } else {
            $query->featured();
        }

        return [
            'collections' => $query->take($limit)->get(),
            'columns' => (int) ($config['columns'] ?? 2),
        ];
    }

    /**
     * Resolve Featured Products content.
     */
    protected function resolveFeaturedProducts(array $config): array
    {
        $limit = (int) ($config['limit'] ?? 8);
        $query = Product::published()->with(['category', 'media']);

        if (!empty($config['product_ids']) && is_array($config['product_ids'])) {
            $query->whereIn('id', $config['product_ids']);
        } else {
            $query->featured();
        }

        if (!empty($config['category_id'])) {
            $query->where('category_id', $config['category_id']);
        }

        $sortBy = $config['sort'] ?? 'ordered';
        match ($sortBy) {
            'newest' => $query->orderByDesc('created_at'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->ordered(),
        };

        return [
            'products' => $query->take($limit)->get(),
            'columns' => (int) ($config['columns'] ?? 4),
        ];
    }

    /**
     * Resolve Latest Products content.
     */
    protected function resolveLatestProducts(array $config): array
    {
        $limit = (int) ($config['limit'] ?? 8);
        $query = Product::published()->with(['category', 'media'])->orderByDesc('created_at');

        if (!empty($config['category_id'])) {
            $query->where('category_id', $config['category_id']);
        }

        return [
            'products' => $query->take($limit)->get(),
            'columns' => (int) ($config['columns'] ?? 4),
        ];
    }

    /**
     * Resolve Categories content.
     */
    protected function resolveCategories(array $config): array
    {
        $limit = (int) ($config['limit'] ?? 8);
        $query = Category::active()->withCount('products')->ordered()->with('media');

        if (!empty($config['category_ids']) && is_array($config['category_ids'])) {
            $query->whereIn('id', $config['category_ids']);
        } else {
            $query->root();
        }

        return [
            'categories' => $query->take($limit)->get(),
            'columns' => (int) ($config['columns'] ?? 4),
        ];
    }

    /**
     * Resolve Showroom Gallery content.
     */
    protected function resolveGallery(array $config): array
    {
        $limit = (int) ($config['limit'] ?? 6);
        $query = GalleryItem::active()->ordered()->with('media');

        if (!empty($config['gallery_ids']) && is_array($config['gallery_ids'])) {
            $query->whereIn('id', $config['gallery_ids']);
        }

        return [
            'gallery' => $query->take($limit)->get(),
            'columns' => (int) ($config['columns'] ?? 6),
        ];
    }

    /**
     * Resolve Why Choose Us section cards.
     */
    protected function resolveWhyUs(HomeSection $section, array $config): array
    {
        $cards = collect($config['cards'] ?? [])
            ->filter(fn($c) => !empty($c['is_active']))
            ->sortBy('sort_order')
            ->values();

        return [
            'cards' => $cards,
            'subtitle' => $section->subtitle,
            'content' => $section->content,
            'background_style' => $section->background_style,
        ];
    }

    /**
     * Resolve Custom Content Banner content.
     */
    protected function resolveCustomContent(HomeSection $section, array $config): array
    {
        $primaryImg = $section->primaryImage?->url ?? $section->media->first()?->url ?? $section->image_url ?? $config['image_url'] ?? null;
        $secondaryMedia = $section->media->where('is_primary', false)->first();
        $secondaryImg = $secondaryMedia?->url ?? $config['secondary_image_url'] ?? null;

        return [
            'subtitle' => $section->subtitle,
            'content' => $section->content,
            'button_text' => $section->button_text,
            'button_url' => $section->button_url,
            'background_style' => $section->background_style,
            'layout' => $config['layout'] ?? 'editorial_split',
            'image_url' => $primaryImg,
            'secondary_image_url' => $secondaryImg,
            'badge_text_ar' => $config['badge_text_ar'] ?? null,
            'badge_text_en' => $config['badge_text_en'] ?? null,
            'highlights' => $config['highlights'] ?? null,
        ];
    }
}
