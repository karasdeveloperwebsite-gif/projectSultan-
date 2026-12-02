<?php

namespace App\Livewire\Forms;

use App\Models\GalleryItem;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Livewire\Form;

class GalleryItemForm extends Form
{
    public ?GalleryItem $item = null;

    public ?string $title_ar = '';
    public ?string $title_en = '';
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

    public function setItem(GalleryItem $item): void
    {
        $this->item = $item;
        $this->title_ar = $item->title_ar ?? '';
        $this->title_en = $item->title_en ?? '';
        $this->description_ar = $item->description_ar ?? '';
        $this->description_en = $item->description_en ?? '';
        $this->is_active = (bool) $item->is_active;
        $this->sort_order = (int) $item->sort_order;

        $primary = $item->primaryImage;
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
        return [
            'title_en' => ['nullable', 'string', 'max:191'],
            'title_ar' => ['nullable', 'string', 'max:191'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'image_source' => ['required', 'in:local,external'],
            'image_file' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp,svg,mp4,webm,ogg,mov', 'max:51200'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'title_en' => __('admin.title_en'),
            'title_ar' => __('admin.title_ar'),
            'description_en' => __('admin.description_en'),
            'description_ar' => __('admin.description_ar'),
            'is_active' => __('admin.active'),
            'sort_order' => __('admin.sort_order'),
            'image_source' => __('admin.media_source') ?? 'media source',
            'image_file' => __('admin.media_file') ?? 'media file',
            'image_url' => __('admin.media_url') ?? 'media URL',
        ];
    }

    public function store(): GalleryItem
    {
        $this->normalizeEmptyValues();
        $this->validate();

        return DB::transaction(function () {
            $item = GalleryItem::create([
                'title_ar' => $this->title_ar ?: null,
                'title_en' => $this->title_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($item);

            $this->reset();
            return $item;
        });
    }

    public function update(): void
    {
        $this->normalizeEmptyValues();
        $this->validate();

        DB::transaction(function () {
            $this->item->update([
                'title_ar' => $this->title_ar ?: null,
                'title_en' => $this->title_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($this->item);

            $this->setItem($this->item->fresh('primaryImage'));
        });
    }

    protected function normalizeEmptyValues(): void
    {
        if ($this->sort_order === '' || $this->sort_order === null) {
            $this->sort_order = 0;
        }
    }

    protected function handleMedia(GalleryItem $item): void
    {
        $mediaService = app(MediaService::class);

        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($item);
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->remove_image = false;
            return;
        }

        if ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $item,
                $this->image_file,
                altAr: $item->title_ar,
                altEn: $item->title_en,
                directory: 'gallery'
            );
            $this->image_file = null;
        } elseif ($this->image_source === 'external' && !empty(trim($this->image_url))) {
            $trimmedUrl = trim($this->image_url);
            if ($trimmedUrl !== ($item->primaryImage?->external_url ?? '')) {
                $mediaService->replacePrimaryExternal(
                    $item,
                    $trimmedUrl,
                    altAr: $item->title_ar,
                    altEn: $item->title_en
                );
            }
        }
    }
}
