<?php

namespace App\Livewire\Forms;

use App\Models\Collection;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CollectionForm extends Form
{
    public ?Collection $collection = null;

    public string $name_ar = '';
    public string $name_en = '';
    public string $slug_ar = '';
    public string $slug_en = '';
    public ?string $description_ar = '';
    public ?string $description_en = '';
    public string $status = 'draft';
    public bool $is_featured = false;
    public $sort_order = 0;
    public array $product_ids = [];

    // Media fields
    public string $image_source = 'external';
    public $image_file = null;
    public string $image_url = '';
    public ?string $existing_image_url = null;
    public ?string $existing_image_source = null;
    public bool $remove_image = false;

    public function setCollection(Collection $collection): void
    {
        $this->collection = $collection;
        $this->name_ar = $collection->name_ar ?? '';
        $this->name_en = $collection->name_en ?? '';
        $this->slug_ar = $collection->slug_ar ?? '';
        $this->slug_en = $collection->slug_en ?? '';
        $this->description_ar = $collection->description_ar ?? '';
        $this->description_en = $collection->description_en ?? '';
        $this->status = $collection->status ?? 'draft';
        $this->is_featured = (bool) $collection->is_featured;
        $this->sort_order = (int) $collection->sort_order;
        $this->product_ids = $collection->products->pluck('id')->toArray();

        $primary = $collection->primaryImage;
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

    public function removeImage(): void
    {
        $this->remove_image = true;
    }

    public function rules(): array
    {
        $collectionId = $this->collection?->id;

        return [
            'name_ar' => ['required', 'string', 'max:191'],
            'name_en' => ['required', 'string', 'max:191'],
            'slug_ar' => ['required', 'string', 'max:191', Rule::unique('collections', 'slug_ar')->ignore($collectionId)],
            'slug_en' => ['required', 'string', 'max:191', Rule::unique('collections', 'slug_en')->ignore($collectionId)],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'product_ids' => ['array'],
            'product_ids.*' => ['exists:products,id'],
            'image_source' => ['required', 'in:local,external'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name_ar' => __('admin.name_ar'),
            'name_en' => __('admin.name_en'),
            'slug_ar' => __('admin.slug_ar'),
            'slug_en' => __('admin.slug_en'),
            'description_ar' => __('admin.description_ar'),
            'description_en' => __('admin.description_en'),
            'status' => __('admin.status'),
            'is_featured' => __('admin.featured'),
            'sort_order' => __('admin.sort_order'),
            'product_ids' => __('admin.products'),
            'image_source' => 'image source',
            'image_file' => 'uploaded image file',
            'image_url' => 'external image URL',
        ];
    }

    public function generateSlugs(): void
    {
        if (empty(trim($this->slug_en))) {
            $slug = Str::slug($this->name_en);
            if (empty($slug)) {
                $slug = Str::slug($this->name_ar);
            }
            $this->slug_en = !empty($slug) ? $slug : 'collection-' . Str::lower(Str::random(6));
        }

        if (empty(trim($this->slug_ar))) {
            $cleanAr = preg_replace('/[^\p{Arabic}\p{N}\s-]/u', '', $this->name_ar);
            $cleanAr = preg_replace('/[\s-]+/', '-', trim($cleanAr));
            $this->slug_ar = !empty($cleanAr) ? $cleanAr : $this->slug_en;
        }
    }

    public function store(): Collection
    {
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        return DB::transaction(function () {
            $collection = Collection::create([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'status' => $this->status,
                'is_featured' => (bool) $this->is_featured,
                'sort_order' => (int) $this->sort_order,
                'published_at' => $this->status === 'published' ? now() : null,
            ]);

            $collection->products()->sync($this->product_ids);
            $this->handleMedia($collection);

            $this->reset();
            return $collection;
        });
    }

    public function update(): void
    {
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        DB::transaction(function () {
            $publishedAt = $this->collection->published_at;
            if ($this->status === 'published' && !$publishedAt) {
                $publishedAt = now();
            } elseif ($this->status !== 'published') {
                $publishedAt = null;
            }

            $this->collection->update([
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'status' => $this->status,
                'is_featured' => (bool) $this->is_featured,
                'sort_order' => (int) $this->sort_order,
                'published_at' => $publishedAt,
            ]);

            $this->collection->products()->sync($this->product_ids);
            $this->handleMedia($this->collection);

            $this->setCollection($this->collection->fresh(['primaryImage', 'products']));
        });
    }

    protected function normalizeEmptyValues(): void
    {
        if ($this->sort_order === '' || $this->sort_order === null) {
            $this->sort_order = 0;
        }
    }

    protected function handleMedia(Collection $collection): void
    {
        $mediaService = app(MediaService::class);

        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($collection);
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->remove_image = false;
            return;
        }

        if ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $collection,
                $this->image_file,
                altAr: $collection->name_ar,
                altEn: $collection->name_en,
                directory: 'collections'
            );
            $this->image_file = null;
        } elseif ($this->image_source === 'external' && !empty(trim($this->image_url))) {
            $trimmedUrl = trim($this->image_url);
            if ($trimmedUrl !== ($collection->primaryImage?->external_url ?? '')) {
                $mediaService->replacePrimaryExternal(
                    $collection,
                    $trimmedUrl,
                    altAr: $collection->name_ar,
                    altEn: $collection->name_en
                );
            }
        }
    }
}
