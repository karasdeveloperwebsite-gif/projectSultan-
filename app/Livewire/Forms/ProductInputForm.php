<?php

namespace App\Livewire\Forms;

use App\Models\Product;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ProductInputForm extends Form
{
    public ?Product $product = null;

    public $category_id = null;
    public string $name_ar = '';
    public string $name_en = '';
    public string $slug_ar = '';
    public string $slug_en = '';
    public ?string $sku = '';
    public ?string $short_description_ar = '';
    public ?string $short_description_en = '';
    public ?string $description_ar = '';
    public ?string $description_en = '';
    public $price = null;
    public string $status = 'draft';
    public bool $is_featured = false;
    public $sort_order = 0;
    public array $collection_ids = [];
    public array $color_ids = [];

    // Dynamic Product Features
    public array $features = [];

    // Media fields
    public string $image_source = 'external'; // 'local' or 'external'
    public $image_file = null;
    public string $image_url = '';
    public ?string $existing_image_url = null;
    public ?string $existing_image_source = null;
    public bool $remove_image = false;

    // Multi-Image Gallery fields
    public array $existing_media = [];
    public array $new_images = [];
    public array $deleted_media_ids = [];
    public string $new_external_url = '';
    public array $new_external_urls = [''];

    public function setProduct(Product $product): void
    {
        $this->product = $product;
        $this->category_id = $product->category_id;
        $this->name_ar = $product->name_ar ?? '';
        $this->name_en = $product->name_en ?? '';
        $this->slug_ar = $product->slug_ar ?? '';
        $this->slug_en = $product->slug_en ?? '';
        $this->sku = $product->sku ?? '';
        $this->short_description_ar = $product->short_description_ar ?? '';
        $this->short_description_en = $product->short_description_en ?? '';
        $this->description_ar = $product->description_ar ?? '';
        $this->description_en = $product->description_en ?? '';
        $this->price = $product->price !== null ? (float) $product->price : null;
        $this->status = $product->status ?? 'draft';
        $this->is_featured = (bool) $product->is_featured;
        $this->sort_order = (int) $product->sort_order;
        $this->collection_ids = $product->collections->pluck('id')->toArray();
        $this->color_ids = $product->colors()->pluck('product_colors.id')->map(fn ($id) => (string) $id)->all();

        // Load Features
        $this->features = $product->features()->orderBy('sort_order')->get()->map(function ($f) {
            return [
                'id' => $f->id,
                'key_ar' => $f->key_ar,
                'key_en' => $f->key_en,
                'value_ar' => $f->value_ar,
                'value_en' => $f->value_en,
                'sort_order' => $f->sort_order,
            ];
        })->toArray();

        // Load All Media
        $this->existing_media = $product->media()->orderBy('sort_order')->orderBy('id')->get()->map(function ($m) {
            return [
                'id' => $m->id,
                'url' => $m->url,
                'external_url' => $m->external_url ?? '',
                'source' => $m->source,
                'is_primary' => (bool) $m->is_primary,
                'sort_order' => (int) $m->sort_order,
                'alt_text_ar' => $m->alt_text_ar,
                'alt_text_en' => $m->alt_text_en,
            ];
        })->toArray();
        $this->new_images = [];
        $this->deleted_media_ids = [];
        $this->new_external_url = '';
        $this->new_external_urls = [''];

        $primary = $product->primaryImage;
        if ($primary) {
            $this->existing_image_url = $primary->url;
            $this->existing_image_source = $primary->source;
            $this->image_source = $primary->source;
            $this->image_url = $primary->external_url ?? '';
        } else {
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->image_url = '';
        }

        $this->image_file = null;
        $this->remove_image = false;
    }

    public function setPrimaryMedia(int $mediaId): void
    {
        foreach ($this->existing_media as &$m) {
            $m['is_primary'] = ($m['id'] === $mediaId);
        }
    }

    public function removeExistingMedia(int $mediaId): void
    {
        $this->deleted_media_ids[] = $mediaId;
        $this->existing_media = array_values(array_filter($this->existing_media, function ($m) use ($mediaId) {
            return $m['id'] !== $mediaId;
        }));

        $hasPrimary = collect($this->existing_media)->contains('is_primary', true);
        if (!$hasPrimary && count($this->existing_media) > 0) {
            $this->existing_media[0]['is_primary'] = true;
        }
    }

    public function removeNewImage(int $index): void
    {
        if (isset($this->new_images[$index])) {
            unset($this->new_images[$index]);
            $this->new_images = array_values($this->new_images);
        }
    }

    public function addExternalUrl(): void
    {
        $this->new_external_urls[] = '';
    }

    public function removeExternalUrl(int $index): void
    {
        if (isset($this->new_external_urls[$index])) {
            unset($this->new_external_urls[$index]);
            $this->new_external_urls = array_values($this->new_external_urls);
        }

        if (empty($this->new_external_urls)) {
            $this->new_external_urls = [''];
        }
    }

    public function moveMediaUp(int $index): void
    {
        if ($index > 0 && isset($this->existing_media[$index])) {
            $temp = $this->existing_media[$index - 1];
            $this->existing_media[$index - 1] = $this->existing_media[$index];
            $this->existing_media[$index] = $temp;

            foreach ($this->existing_media as $i => &$m) {
                $m['sort_order'] = $i + 1;
            }
        }
    }

    public function moveMediaDown(int $index): void
    {
        if ($index < count($this->existing_media) - 1 && isset($this->existing_media[$index])) {
            $temp = $this->existing_media[$index + 1];
            $this->existing_media[$index + 1] = $this->existing_media[$index];
            $this->existing_media[$index] = $temp;

            foreach ($this->existing_media as $i => &$m) {
                $m['sort_order'] = $i + 1;
            }
        }
    }

    public function addFeature(): void
    {
        $this->features[] = [
            'id' => null,
            'key_ar' => '',
            'key_en' => '',
            'value_ar' => '',
            'value_en' => '',
            'sort_order' => count($this->features) + 1,
        ];
    }

    public function removeFeature(int $index): void
    {
        if (isset($this->features[$index])) {
            unset($this->features[$index]);
            $this->features = array_values($this->features);
        }
    }

    public function removeImage(): void
    {
        $this->remove_image = true;
    }

    public function rules(): array
    {
        $productId = $this->product?->id;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name_ar' => ['required', 'string', 'max:191'],
            'name_en' => ['required', 'string', 'max:191'],
            'slug_ar' => ['required', 'string', 'max:191', Rule::unique('products', 'slug_ar')->ignore($productId)],
            'slug_en' => ['required', 'string', 'max:191', Rule::unique('products', 'slug_en')->ignore($productId)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'short_description_ar' => ['nullable', 'string'],
            'short_description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,published,archived'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'collection_ids' => ['array'],
            'collection_ids.*' => ['exists:collections,id'],
            'color_ids' => ['array'],
            'color_ids.*' => ['integer', 'exists:product_colors,id'],
            'image_source' => ['required', 'in:local,external'],
            'image_file' => ['nullable', 'image', 'max:8192'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'new_images' => ['nullable', 'array'],
            'new_images.*' => ['nullable', 'image', 'max:8192'],
            'new_external_url' => ['nullable', 'url', 'max:500'],
            'new_external_urls' => ['nullable', 'array'],
            'new_external_urls.*' => ['nullable', 'url', 'max:500'],
            'existing_media.*.external_url' => ['nullable', 'url', 'max:500'],
            'features' => ['array'],
            'features.*.key_ar' => ['nullable', 'string', 'max:191'],
            'features.*.key_en' => ['nullable', 'string', 'max:191'],
            'features.*.value_ar' => ['nullable', 'string'],
            'features.*.value_en' => ['nullable', 'string'],
            'features.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'category_id' => __('admin.categories'),
            'name_ar' => __('admin.name_ar'),
            'name_en' => __('admin.name_en'),
            'slug_ar' => __('admin.slug_ar'),
            'slug_en' => __('admin.slug_en'),
            'sku' => 'SKU',
            'short_description_ar' => __('admin.short_description_ar'),
            'short_description_en' => __('admin.short_description_en'),
            'description_ar' => __('admin.description_ar'),
            'description_en' => __('admin.description_en'),
            'price' => __('admin.price'),
            'status' => __('admin.status'),
            'is_featured' => __('admin.featured'),
            'sort_order' => __('admin.sort_order'),
            'collection_ids' => __('admin.collections'),
            'image_source' => 'image source',
            'image_file' => 'uploaded image file',
            'image_url' => 'external image URL',
            'new_external_urls.*' => 'external image URL',
            'existing_media.*.external_url' => 'external image URL',
            'features.*.key_ar' => __('admin.feature_key_ar'),
            'features.*.key_en' => __('admin.feature_key_en'),
            'features.*.value_ar' => __('admin.feature_value_ar'),
            'features.*.value_en' => __('admin.feature_value_en'),
        ];
    }

    public function generateSlugs(): void
    {
        if (empty(trim($this->slug_en))) {
            $slug = Str::slug($this->name_en);
            if (empty($slug)) {
                $slug = Str::slug($this->name_ar);
            }
            $this->slug_en = !empty($slug) ? $slug : 'product-' . Str::lower(Str::random(6));
        }

        if (empty(trim($this->slug_ar))) {
            $cleanAr = preg_replace('/[^\p{Arabic}\p{N}\s-]/u', '', $this->name_ar);
            $cleanAr = preg_replace('/[\s-]+/', '-', trim($cleanAr));
            $this->slug_ar = !empty($cleanAr) ? $cleanAr : $this->slug_en;
        }
    }

    public function store(): Product
    {
        // Normalize empty values before validation
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        return DB::transaction(function () {
            $product = Product::create([
                'category_id' => (int) $this->category_id,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'sku' => $this->sku ?: null,
                'short_description_ar' => $this->short_description_ar ?: null,
                'short_description_en' => $this->short_description_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'price' => $this->price !== null ? (float) $this->price : null,
                'status' => $this->status,
                'is_featured' => (bool) $this->is_featured,
                'sort_order' => (int) $this->sort_order,
                'published_at' => $this->status === 'published' ? now() : null,
            ]);

            if (!empty($this->collection_ids)) {
                $product->collections()->sync($this->collection_ids);
            }
            $product->colors()->sync($this->color_ids);

            $this->handleMedia($product);
            $this->syncFeatures($product);

            $this->reset();
            return $product;
        });
    }

    public function update(): void
    {
        // Normalize empty values before validation
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        DB::transaction(function () {
            $publishedAt = $this->product->published_at;
            if ($this->status === 'published' && !$publishedAt) {
                $publishedAt = now();
            } elseif ($this->status !== 'published') {
                $publishedAt = null;
            }

            $this->product->update([
                'category_id' => (int) $this->category_id,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'sku' => $this->sku ?: null,
                'short_description_ar' => $this->short_description_ar ?: null,
                'short_description_en' => $this->short_description_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'price' => $this->price !== null ? (float) $this->price : null,
                'status' => $this->status,
                'is_featured' => (bool) $this->is_featured,
                'sort_order' => (int) $this->sort_order,
                'published_at' => $publishedAt,
            ]);

            $this->product->collections()->sync($this->collection_ids);
            $this->product->colors()->sync($this->color_ids);

            $this->handleMedia($this->product);
            $this->syncFeatures($this->product);

            // Refresh form with updated state without resetting
            $this->setProduct($this->product->fresh(['features', 'primaryImage', 'collections']));
        });
    }

    protected function normalizeEmptyValues(): void
    {
        if ($this->category_id === '') {
            $this->category_id = null;
        }
        if ($this->price === '') {
            $this->price = null;
        }
        if ($this->sort_order === '' || $this->sort_order === null) {
            $this->sort_order = 0;
        }
        $this->new_external_urls = array_map(
            fn ($url) => is_string($url) ? trim($url) : '',
            $this->new_external_urls
        );
        foreach ($this->existing_media as $idx => $m) {
            if (($m['source'] ?? '') === 'external' && isset($m['external_url'])) {
                $this->existing_media[$idx]['external_url'] = trim((string) $m['external_url']);
            }
        }
    }

    protected function handleMedia(Product $product): void
    {
        $mediaService = app(MediaService::class);

        // 1. Process explicit deletions of media records
        if (!empty($this->deleted_media_ids)) {
            $product->media()->whereIn('id', $this->deleted_media_ids)->cursor()->each(function ($media) use ($mediaService) {
                $mediaService->deleteMedia($media);
            });
            $this->deleted_media_ids = [];
        }

        // 2. Legacy single remove_image flag
        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($product);
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->remove_image = false;
        }

        // 3. Update existing media sort order, primary status, and editable external URLs
        foreach ($this->existing_media as $idx => $m) {
            if (!empty($m['id'])) {
                $updateData = [
                    'is_primary' => (bool) ($m['is_primary'] ?? false),
                    'sort_order' => (int) ($m['sort_order'] ?? ($idx + 1)),
                ];
                if (($m['source'] ?? '') === 'external' && !empty(trim((string) ($m['external_url'] ?? '')))) {
                    $updateData['external_url'] = trim((string) $m['external_url']);
                }
                $product->media()->where('id', $m['id'])->update($updateData);
            }
        }

        // 4. Process multiple uploaded image files
        if (!empty($this->new_images)) {
            $hasPrimary = $product->media()->where('is_primary', true)->exists();

            foreach ($this->new_images as $i => $file) {
                if ($file instanceof \Illuminate\Http\UploadedFile) {
                    $isPrimary = (!$hasPrimary && $i === 0);
                    $mediaService->attachLocal(
                        $product,
                        $file,
                        $isPrimary,
                        altAr: $product->name_ar,
                        altEn: $product->name_en,
                        directory: 'products'
                    );
                    if ($isPrimary) {
                        $hasPrimary = true;
                    }
                }
            }
            $this->new_images = [];
        }

        // 5. Legacy single local file
        if ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $product,
                $this->image_file,
                altAr: $product->name_ar,
                altEn: $product->name_en,
                directory: 'products'
            );
            $this->image_file = null;
        }

        // 6. Multiple external image URLs (with duplicate prevention)
        $candidateUrls = $this->new_external_urls;
        if (!empty(trim($this->new_external_url))) {
            $candidateUrls[] = trim($this->new_external_url);
        }

        $existingExternalUrls = $product->media()
            ->where('source', 'external')
            ->pluck('external_url')
            ->filter()
            ->map(fn ($u) => trim((string) $u))
            ->all();

        $seenUrls = array_flip($existingExternalUrls);
        $hasPrimary = $product->media()->where('is_primary', true)->exists();

        foreach ($candidateUrls as $rawUrl) {
            $trimmedUrl = trim((string) $rawUrl);
            if ($trimmedUrl === '' || isset($seenUrls[$trimmedUrl])) {
                continue;
            }

            $seenUrls[$trimmedUrl] = true;
            $isPrimary = !$hasPrimary;
            $mediaService->attachExternal(
                $product,
                $trimmedUrl,
                $isPrimary,
                altAr: $product->name_ar,
                altEn: $product->name_en
            );
            if ($isPrimary) {
                $hasPrimary = true;
            }
        }

        $this->new_external_url = '';
        $this->new_external_urls = [''];

        // 7. Legacy single external URL (only when explicitly changed from initial value)
        if ($this->image_source === 'external' && !empty(trim($this->image_url))) {
            $trimmedUrl = trim($this->image_url);
            if ($trimmedUrl !== ($this->existing_image_url ?? '') && $trimmedUrl !== ($product->primaryImage?->external_url ?? '')) {
                $mediaService->replacePrimaryExternal(
                    $product,
                    $trimmedUrl,
                    altAr: $product->name_ar,
                    altEn: $product->name_en
                );
            }
        }

        // 8. Ensure at least one media record is marked primary if any exists
        if ($product->media()->exists() && !$product->media()->where('is_primary', true)->exists()) {
            $first = $product->media()->orderBy('sort_order')->orderBy('id')->first();
            if ($first) {
                $first->update(['is_primary' => true]);
            }
        }
    }

    protected function syncFeatures(Product $product): void
    {
        $product->features()->delete();
        foreach ($this->features as $idx => $feat) {
            $keyAr = trim($feat['key_ar'] ?? '');
            $keyEn = trim($feat['key_en'] ?? '');
            $valAr = trim($feat['value_ar'] ?? '');
            $valEn = trim($feat['value_en'] ?? '');

            if ($keyAr !== '' || $keyEn !== '' || $valAr !== '' || $valEn !== '') {
                $product->features()->create([
                    'key_ar' => $keyAr !== '' ? $keyAr : ($keyEn !== '' ? $keyEn : 'خاصية ' . ($idx + 1)),
                    'key_en' => $keyEn !== '' ? $keyEn : ($keyAr !== '' ? $keyAr : 'Feature ' . ($idx + 1)),
                    'value_ar' => $valAr !== '' ? $valAr : $valEn,
                    'value_en' => $valEn !== '' ? $valEn : $valAr,
                    'sort_order' => isset($feat['sort_order']) && $feat['sort_order'] !== '' ? (int) $feat['sort_order'] : $idx,
                ]);
            }
        }
    }
}
