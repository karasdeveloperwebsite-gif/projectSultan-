<?php

namespace App\Livewire\Forms;

use App\Models\Slider;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SliderForm extends Form
{
    public ?Slider $slider = null;

    public string $page_key = Slider::PAGE_HOME;
    public string $display_layout = Slider::LAYOUT_DEFAULT;
    public ?string $title_ar = '';
    public ?string $title_en = '';
    public ?string $subtitle_ar = '';
    public ?string $subtitle_en = '';
    public ?string $description_ar = '';
    public ?string $description_en = '';
    public ?string $button_text_ar = '';
    public ?string $button_text_en = '';
    public ?string $button_url = '';
    public bool $is_active = true;
    public $sort_order = 0;

    // Media fields
    public string $image_source = 'external'; // 'local' or 'external'
    public $image_file = null;
    public string $image_url = '';
    public ?string $existing_image_url = null;
    public ?string $existing_image_source = null;
    public bool $remove_image = false;

    public function setSlider(Slider $slider): void
    {
        $this->slider = $slider;
        $this->page_key = $slider->page_key ?: Slider::PAGE_HOME;
        $this->display_layout = $slider->display_layout ?: Slider::LAYOUT_DEFAULT;
        $this->title_ar = $slider->title_ar ?? '';
        $this->title_en = $slider->title_en ?? '';
        $this->subtitle_ar = $slider->subtitle_ar ?? '';
        $this->subtitle_en = $slider->subtitle_en ?? '';
        $this->description_ar = $slider->description_ar ?? '';
        $this->description_en = $slider->description_en ?? '';
        $this->button_text_ar = $slider->button_text_ar ?? '';
        $this->button_text_en = $slider->button_text_en ?? '';
        $this->button_url = $slider->button_url ?? '';
        $this->is_active = (bool) $slider->is_active;
        $this->sort_order = (int) $slider->sort_order;

        $primary = $slider->primaryImage;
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
            'page_key' => ['required', 'string', 'max:100', Rule::in(Slider::allowedPageKeys())],
            'display_layout' => ['required', 'string', Rule::in(array_keys(Slider::displayLayouts()))],
            'title_en' => ['nullable', 'string', 'max:191'],
            'title_ar' => ['nullable', 'string', 'max:191'],
            'subtitle_en' => ['nullable', 'string', 'max:191'],
            'subtitle_ar' => ['nullable', 'string', 'max:191'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'button_text_en' => ['nullable', 'string', 'max:100'],
            'button_text_ar' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:500'],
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
            'page_key' => __('admin.target_page'),
            'title_en' => __('admin.title_en'),
            'title_ar' => __('admin.title_ar'),
            'subtitle_en' => __('admin.subtitle_en'),
            'subtitle_ar' => __('admin.subtitle_ar'),
            'description_en' => __('admin.description_en'),
            'description_ar' => __('admin.description_ar'),
            'button_text_en' => __('admin.button_text_en'),
            'button_text_ar' => __('admin.button_text_ar'),
            'button_url' => __('admin.button_url'),
            'is_active' => __('admin.active'),
            'sort_order' => __('admin.sort_order'),
            'image_source' => 'image source',
            'image_file' => 'uploaded image file',
            'image_url' => 'external image URL',
        ];
    }

    public function store(): Slider
    {
        $this->normalizeEmptyValues();
        $this->validate();

        return DB::transaction(function () {
            $slider = Slider::create([
                'page_key' => $this->page_key ?: Slider::PAGE_HOME,
                'display_layout' => $this->display_layout ?: Slider::LAYOUT_DEFAULT,
                'title_ar' => $this->title_ar ?: null,
                'title_en' => $this->title_en ?: null,
                'subtitle_ar' => $this->subtitle_ar ?: null,
                'subtitle_en' => $this->subtitle_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'button_text_ar' => $this->button_text_ar ?: null,
                'button_text_en' => $this->button_text_en ?: null,
                'button_url' => $this->button_url ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($slider);

            $this->reset();
            return $slider;
        });
    }

    public function update(): void
    {
        $this->normalizeEmptyValues();
        $this->validate();

        DB::transaction(function () {
            $this->slider->update([
                'page_key' => $this->page_key ?: Slider::PAGE_HOME,
                'display_layout' => $this->display_layout ?: Slider::LAYOUT_DEFAULT,
                'title_ar' => $this->title_ar ?: null,
                'title_en' => $this->title_en ?: null,
                'subtitle_ar' => $this->subtitle_ar ?: null,
                'subtitle_en' => $this->subtitle_en ?: null,
                'description_ar' => $this->description_ar ?: null,
                'description_en' => $this->description_en ?: null,
                'button_text_ar' => $this->button_text_ar ?: null,
                'button_text_en' => $this->button_text_en ?: null,
                'button_url' => $this->button_url ?: null,
                'is_active' => (bool) $this->is_active,
                'sort_order' => (int) $this->sort_order,
            ]);

            $this->handleMedia($this->slider);

            $this->setSlider($this->slider->fresh('primaryImage'));
        });
    }

    protected function normalizeEmptyValues(): void
    {
        if ($this->sort_order === '' || $this->sort_order === null) {
            $this->sort_order = 0;
        }
    }

    protected function handleMedia(Slider $slider): void
    {
        $mediaService = app(MediaService::class);

        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($slider);
            $this->existing_image_url = null;
            $this->existing_image_source = null;
            $this->remove_image = false;
            return;
        }

        if ($this->image_source === 'local' && $this->image_file) {
            $mediaService->replacePrimaryLocal(
                $slider,
                $this->image_file,
                altAr: $slider->title_ar,
                altEn: $slider->title_en,
                directory: 'sliders'
            );
            $this->image_file = null;
        } elseif ($this->image_source === 'external' && !empty(trim($this->image_url))) {
            $trimmedUrl = trim($this->image_url);
            if ($trimmedUrl !== ($slider->primaryImage?->external_url ?? '')) {
                $mediaService->replacePrimaryExternal(
                    $slider,
                    $trimmedUrl,
                    altAr: $slider->title_ar,
                    altEn: $slider->title_en
                );
            }
        }
    }
}
