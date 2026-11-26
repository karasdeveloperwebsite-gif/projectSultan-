<?php

namespace App\Livewire\Admin\Sections;

use App\Models\Category;
use App\Models\Collection as MarketingCollection;
use App\Models\HomeSection;
use App\Models\Slider;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Homepage Sections')]
class HomeSectionIndex extends Component
{
    // Modal states
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editingSectionId = null;
    public ?int $deletingSectionId = null;

    // Form fields
    public string $section_key = '';
    public string $type = HomeSection::TYPE_FEATURED_PRODUCTS;
    public string $title_ar = '';
    public string $title_en = '';
    public string $subtitle_ar = '';
    public string $subtitle_en = '';
    public string $content_ar = '';
    public string $content_en = '';
    public string $button_text_ar = '';
    public string $button_text_en = '';
    public string $button_url = '';
    public string $image_url = '';
    public string $background_style = 'light_ivory';
    public string $layout = 'split_right';
    public int $limit = 8;
    public int $columns = 4;
    public string $sort_by = 'newest';
    public ?int $category_id = null;
    public bool $autoplay = true;
    public int $interval_ms = 6000;
    public bool $is_active = true;
    public int $sort_order = 0;

    protected function rules(): array
    {
        $idRule = $this->editingSectionId ? ',' . $this->editingSectionId : '';

        return [
            'section_key' => 'required|string|max:100|regex:/^[a-z0-9_-]+$/i|unique:home_sections,section_key' . $idRule,
            'type' => 'required|string|in:hero_slider,brand_story,featured_collections,featured_products,latest_products,categories,gallery,custom_content',
            'title_ar' => 'required|string|max:150',
            'title_en' => 'required|string|max:150',
            'subtitle_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'nullable|string|max:255',
            'content_ar' => 'nullable|string|max:3000',
            'content_en' => 'nullable|string|max:3000',
            'button_text_ar' => 'nullable|string|max:100',
            'button_text_en' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:500',
            'background_style' => 'required|string|in:light_ivory,warm_sand,charcoal_dark,white',
            'layout' => 'required|string|in:split_right,split_left,centered',
            'limit' => 'required|integer|min:1|max:50',
            'columns' => 'required|integer|min:1|max:6',
            'sort_by' => 'required|string|in:newest,price_asc,price_desc,featured,ordered',
            'category_id' => 'nullable|integer|exists:categories,id',
            'autoplay' => 'boolean',
            'interval_ms' => 'integer|min:1000|max:30000',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ];
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', HomeSection::class);
        $this->resetValidation();

        $this->editingSectionId = null;
        $maxOrder = HomeSection::max('sort_order') ?? 0;
        $this->sort_order = $maxOrder + 1;
        $this->section_key = 'section_' . Str::lower(Str::random(6));
        $this->type = HomeSection::TYPE_FEATURED_PRODUCTS;
        $this->title_ar = '';
        $this->title_en = '';
        $this->subtitle_ar = '';
        $this->subtitle_en = '';
        $this->content_ar = '';
        $this->content_en = '';
        $this->button_text_ar = '';
        $this->button_text_en = '';
        $this->button_url = '';
        $this->image_url = '';
        $this->background_style = 'light_ivory';
        $this->layout = 'split_right';
        $this->limit = 8;
        $this->columns = 4;
        $this->sort_by = 'newest';
        $this->category_id = null;
        $this->autoplay = true;
        $this->interval_ms = 6000;
        $this->is_active = true;

        $this->showModal = true;
    }

    public function openEditModal(HomeSection $section): void
    {
        $this->authorize('update', $section);
        $this->resetValidation();

        $this->editingSectionId = $section->id;
        $this->section_key = $section->section_key;
        $this->type = $section->type;
        $this->title_ar = $section->title_ar ?? '';
        $this->title_en = $section->title_en ?? '';
        $this->is_active = (bool) $section->is_active;
        $this->sort_order = (int) $section->sort_order;

        $config = $section->configuration ?? [];
        $this->subtitle_ar = $config['subtitle_ar'] ?? $config['subtitle'] ?? '';
        $this->subtitle_en = $config['subtitle_en'] ?? $config['subtitle'] ?? '';
        $this->content_ar = $config['content_ar'] ?? $config['description_ar'] ?? '';
        $this->content_en = $config['content_en'] ?? $config['description_en'] ?? '';
        $this->button_text_ar = $config['button_text_ar'] ?? $config['button_text'] ?? '';
        $this->button_text_en = $config['button_text_en'] ?? $config['button_text'] ?? '';
        $this->button_url = $config['button_url'] ?? '';
        $this->image_url = $config['image_url'] ?? '';
        $this->background_style = $config['background_style'] ?? 'light_ivory';
        $this->layout = $config['layout'] ?? 'split_right';
        $this->limit = (int) ($config['limit'] ?? 8);
        $this->columns = (int) ($config['columns'] ?? 4);
        $this->sort_by = $config['sort'] ?? 'newest';
        $this->category_id = !empty($config['category_id']) ? (int) $config['category_id'] : null;
        $this->autoplay = (bool) ($config['autoplay'] ?? true);
        $this->interval_ms = (int) ($config['interval_ms'] ?? 6000);

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingSectionId = null;
        $this->resetValidation();
    }

    public function save(): void
    {
        if ($this->editingSectionId) {
            $section = HomeSection::findOrFail($this->editingSectionId);
            $this->authorize('update', $section);
        } else {
            $this->authorize('create', HomeSection::class);
            $section = new HomeSection();
        }

        $validated = $this->validate();

        // Build configuration array safely
        $existingConfig = $this->editingSectionId ? ($section->configuration ?? []) : [];
        $configuration = array_merge($existingConfig, [
            'type' => $this->type,
            'subtitle_ar' => $this->subtitle_ar ?: null,
            'subtitle_en' => $this->subtitle_en ?: null,
            'content_ar' => $this->content_ar ?: null,
            'content_en' => $this->content_en ?: null,
            'button_text_ar' => $this->button_text_ar ?: null,
            'button_text_en' => $this->button_text_en ?: null,
            'button_url' => $this->button_url ?: null,
            'image_url' => $this->image_url ?: null,
            'background_style' => $this->background_style,
            'layout' => $this->layout,
            'limit' => $this->limit,
            'columns' => $this->columns,
            'sort' => $this->sort_by,
            'category_id' => $this->category_id ?: null,
            'autoplay' => $this->autoplay,
            'interval_ms' => $this->interval_ms,
        ]);

        $section->fill([
            'section_key' => $this->section_key,
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'configuration' => $configuration,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ]);

        $section->save();

        session()->flash('success', $this->editingSectionId ? __('admin.section_updated') : __('admin.section_created'));
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $section = HomeSection::findOrFail($id);
        $this->authorize('delete', $section);

        $this->deletingSectionId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deletingSectionId = null;
    }

    public function delete(): void
    {
        if ($this->deletingSectionId) {
            $section = HomeSection::findOrFail($this->deletingSectionId);
            $this->authorize('delete', $section);
            $section->delete();

            session()->flash('success', __('admin.section_deleted'));
        }

        $this->showDeleteModal = false;
        $this->deletingSectionId = null;
    }

    public function toggleActive(HomeSection $section): void
    {
        $this->authorize('update', $section);
        $section->update(['is_active' => ! $section->is_active]);
        session()->flash('success', __('admin.section_updated'));
    }

    public function moveUp(HomeSection $section): void
    {
        $this->authorize('update', $section);
        $previous = HomeSection::where('sort_order', '<', $section->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if ($previous) {
            $prevOrder = $previous->sort_order;
            $previous->update(['sort_order' => $section->sort_order]);
            $section->update(['sort_order' => $prevOrder]);
        }
    }

    public function moveDown(HomeSection $section): void
    {
        $this->authorize('update', $section);
        $next = HomeSection::where('sort_order', '>', $section->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            $nextOrder = $next->sort_order;
            $next->update(['sort_order' => $section->sort_order]);
            $section->update(['sort_order' => $nextOrder]);
        }
    }

    public function render()
    {
        $this->authorize('viewAny', HomeSection::class);

        $sections = HomeSection::orderBy('sort_order')->orderBy('id')->get();
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('livewire.admin.sections.home-section-index', [
            'sections' => $sections,
            'categories' => $categories,
        ]);
    }
}
