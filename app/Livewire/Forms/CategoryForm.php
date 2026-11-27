<?php

namespace App\Livewire\Forms;

use App\Models\Category;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CategoryForm extends Form
{
    public ?Category $category = null;

    public $parent_id = null;
    public string $name_ar = '';
    public string $name_en = '';
    public string $slug_ar = '';
    public string $slug_en = '';
    public ?string $description_ar = '';
    public ?string $description_en = '';
    public bool $is_active = true;
    public $sort_order = 0;

    // Media fields
    public string $image_source = 'external'; // 'local' or 'external'
    public $image_file = null;
    public string $image_url = '';
    public ?string $existing_image_url = null;
    public ?string $existing_image_source = null;
    public bool $remove_image = false;

    public function setCategory(Category $category): void
    {
        $this->category = $category;
        $this->parent_id = $category->parent_id;
        $this->name_ar = $category->name_ar ?? '';
        $this->name_en = $category->name_en ?? '';
        $this->slug_ar = $category->slug_ar ?? '';
        $this->slug_en = $category->slug_en ?? '';
        $this->description_ar = $category->description_ar ?? '';
        $this->description_en = $category->description_en ?? '';
        $this->is_active = (bool) $category->is_active;
        $this->sort_order = (int) $category->sort_order;

        $primary = $category->primaryImage;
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
        $categoryId = $this->category?->id;
        $forbiddenParents = [];
        if ($categoryId && $this->category) {
            $forbiddenParents = array_merge([$categoryId], $this->category->getAllDescendantIds());
        }

        return [
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn($forbiddenParents)],
            'name_ar' => ['required', 'string', 'max:191'],
            'name_en' => ['required', 'string', 'max:191'],
            'slug_ar' => ['required', 'string', 'max:191', Rule::unique('categories', 'slug_ar')->ignore($categoryId)],
            'slug_en' => ['required', 'string', 'max:191', Rule::unique('categories', 'slug_en')->ignore($categoryId)],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image_source' => ['required', 'in:local,external'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'parent_id' => __('admin.parent_category'),
            'name_ar' => __('admin.category_name_ar'),
            'name_en' => __('admin.category_name_en'),
            'slug_ar' => __('admin.slug_ar'),
            'slug_en' => __('admin.slug_en'),
            'description_ar' => __('admin.description_ar'),
            'description_en' => __('admin.description_en'),
            'is_active' => __('admin.active'),
            'sort_order' => __('admin.sort_order'),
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
            $this->slug_en = !empty($slug) ? $slug : 'cat-' . Str::lower(Str::random(6));
        }

        if (empty(trim($this->slug_ar))) {
            $cleanAr = preg_replace('/[^\p{Arabic}\p{N}\s-]/u', '', $this->name_ar);
            $cleanAr = preg_replace('/[\s-]+/', '-', trim($cleanAr));
            $this->slug_ar = !empty($cleanAr) ? $cleanAr : $this->slug_en;
        }
    }

    public function store(): Category
    {
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        return DB::transaction(function () {
            $category = Category::create([
                'parent_id' => $this->parent_id ?: null,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($category);

            $this->reset();
            return $category;
        });
    }

    public function update(): void
    {
        $this->normalizeEmptyValues();
        $this->generateSlugs();
        $this->validate();

        DB::transaction(function () {
            $this->category->update([
                'parent_id' => $this->parent_id ?: null,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug_ar' => $this->slug_ar,
                'slug_en' => $this->slug_en,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($this->category);

            // Refresh form with updated state without resetting
            $this->setCategory($this->category->fresh('primaryImage'));
        });
    }

    protected function normalizeEmptyValues(): void
    {
        if ($this->parent_id === '') {
            $this->parent_id = null;
        }
        if ($this->sort_order === '' || $this->sort_order === null) {
            $this->sort_order = 0;
        }
    }

    protected function handleMedia(Category $category): void
    {
        $mediaService = app(MediaService::class);

        // 1. Explicit removal requested
        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($category);
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->image_url = '';
            $this->remove_image = false;
        }

        // 2. New local image upload
        if ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $category,
                $this->image_file,
                altAr: $category->name_ar,
                altEn: $category->name_en,
                directory: 'categories'
            );
            $this->image_file = null;
            $this->remove_image = false;
        }
        // 3. External image URL provided or cleared
        elseif ($this->image_source === 'external') {
            $trimmedUrl = trim($this->image_url);
            if (!empty($trimmedUrl)) {
                if ($trimmedUrl !== ($category->primaryImage?->external_url ?? '')) {
                    $mediaService->replacePrimaryExternal(
                        $category,
                        $trimmedUrl,
                        altAr: $category->name_ar,
                        altEn: $category->name_en
                    );
                }
            } else {
                // If in external mode and URL is cleared, remove any existing external primary media
                if ($category->primaryImage?->source === 'external') {
                    $mediaService->deletePrimaryMedia($category);
                    $this->existing_image_url = null;
                    $this->existing_image_source = null;
                }
            }
        }
    }
}
