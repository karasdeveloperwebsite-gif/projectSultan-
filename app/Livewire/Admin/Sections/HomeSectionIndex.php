<?php

namespace App\Livewire\Admin\Sections;

use App\Models\Category;
use App\Models\Collection as MarketingCollection;
use App\Models\HomeSection;
use App\Models\Slider;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Homepage Sections')]
class HomeSectionIndex extends Component
{
    use WithFileUploads;

    // Modal states
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editingSectionId = null;
    public ?int $deletingSectionId = null;
    public string $deletingSectionTitle = '';
    public bool $deletingSectionProtected = false;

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

    // Primary Media Upload fields
    public string $image_source = 'local';
    public $image_file = null;
    public ?string $existing_image_url = null;
    public bool $remove_image = false;

    // Secondary / Supporting Media Upload fields (for custom content & editorial banner)
    public string $secondary_image_source = 'local';
    public $secondary_image_file = null;
    public string $secondary_image_url = '';
    public ?string $existing_secondary_image_url = null;
    public bool $remove_secondary_image = false;

    // Editorial Badges & Highlights
    public string $badge_text_ar = '';
    public string $badge_text_en = '';
    public array $highlights = [];

    // Why Choose Us Cards Builder
    public array $cards = [];
    public bool $showCardModal = false;
    public ?int $editingCardIndex = null;
    public string $card_title_ar = '';
    public string $card_title_en = '';
    public string $card_description_ar = '';
    public string $card_description_en = '';
    public string $card_image_source = 'local';
    public $card_image_file = null;
    public string $card_image_url = '';
    public ?string $card_existing_image_url = null;
    public string $card_alt_text_ar = '';
    public string $card_alt_text_en = '';
    public bool $card_is_active = true;
    public int $card_sort_order = 1;

    protected function rules(): array
    {
        $idRule = $this->editingSectionId ? ',' . $this->editingSectionId : '';

        return [
            'section_key' => 'required|string|max:100|regex:/^[a-z0-9_-]+$/i|unique:home_sections,section_key' . $idRule,
            'type' => 'required|string|in:hero_slider,brand_story,featured_collections,featured_products,latest_products,categories,gallery,custom_content,why_us',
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
            'image_source' => 'required|string|in:local,external',
            'image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,mp4,webm|max:20480',
            'secondary_image_url' => 'nullable|string|max:500',
            'secondary_image_source' => 'required|string|in:local,external',
            'secondary_image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,mp4,webm|max:20480',
            'badge_text_ar' => 'nullable|string|max:100',
            'badge_text_en' => 'nullable|string|max:100',
            'highlights' => 'nullable|array',
            'highlights.*.title_ar' => 'nullable|string|max:150',
            'highlights.*.title_en' => 'nullable|string|max:150',
            'highlights.*.desc_ar' => 'nullable|string|max:500',
            'highlights.*.desc_en' => 'nullable|string|max:500',
            'background_style' => 'required|string|in:light_ivory,warm_sand,charcoal_dark,white',
            'layout' => 'required|string|in:split_right,split_left,centered,editorial_split',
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
        $this->secondary_image_url = '';
        $this->background_style = 'light_ivory';
        $this->layout = 'editorial_split';
        $this->limit = 8;
        $this->columns = 4;
        $this->sort_by = 'newest';
        $this->category_id = null;
        $this->autoplay = true;
        $this->interval_ms = 6000;
        $this->is_active = true;
        $this->image_source = 'local';
        $this->image_file = null;
        $this->existing_image_url = null;
        $this->remove_image = false;
        $this->secondary_image_source = 'local';
        $this->secondary_image_file = null;
        $this->existing_secondary_image_url = null;
        $this->remove_secondary_image = false;
        $this->badge_text_ar = '';
        $this->badge_text_en = '';
        $this->highlights = [];
        $this->cards = [];
        $this->showCardModal = false;
        $this->editingCardIndex = null;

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
        $this->secondary_image_url = $config['secondary_image_url'] ?? '';
        $this->background_style = $config['background_style'] ?? 'light_ivory';
        $this->layout = $config['layout'] ?? 'editorial_split';
        $this->limit = (int) ($config['limit'] ?? 8);
        $this->columns = (int) ($config['columns'] ?? 4);
        $this->sort_by = $config['sort'] ?? 'newest';
        $this->category_id = !empty($config['category_id']) ? (int) $config['category_id'] : null;
        $this->autoplay = (bool) ($config['autoplay'] ?? true);
        $this->interval_ms = (int) ($config['interval_ms'] ?? 6000);
        $this->badge_text_ar = $config['badge_text_ar'] ?? '';
        $this->badge_text_en = $config['badge_text_en'] ?? '';
        $this->highlights = $config['highlights'] ?? [];
        $this->cards = $config['cards'] ?? [];
        $this->showCardModal = false;
        $this->editingCardIndex = null;

        // Load primary media states
        $this->image_file = null;
        $this->remove_image = false;
        $primaryMedia = $section->primaryImage ?? $section->media()->where('is_primary', true)->first() ?? $section->media()->first();
        if ($primaryMedia) {
            $this->image_source = $primaryMedia->source === 'external' ? 'external' : 'local';
            $this->existing_image_url = $primaryMedia->url;
            $this->image_url = $primaryMedia->source === 'external' ? ($primaryMedia->external_url ?? '') : ($primaryMedia->url ?? '');
        } else {
            $this->image_source = !empty($this->image_url) ? 'external' : 'local';
            $this->existing_image_url = $this->image_url ?: null;
        }

        // Load secondary media states
        $this->secondary_image_file = null;
        $this->remove_secondary_image = false;
        $secondaryMedia = $section->media()->where('is_primary', false)->first();
        if ($secondaryMedia) {
            $this->secondary_image_source = $secondaryMedia->source === 'external' ? 'external' : 'local';
            $this->existing_secondary_image_url = $secondaryMedia->url;
            $this->secondary_image_url = $secondaryMedia->source === 'external' ? ($secondaryMedia->external_url ?? '') : ($secondaryMedia->url ?? '');
        } elseif (!empty($this->secondary_image_url)) {
            $this->secondary_image_source = 'external';
            $this->existing_secondary_image_url = $this->secondary_image_url;
        } else {
            $this->secondary_image_source = 'local';
            $this->existing_secondary_image_url = null;
            $this->secondary_image_url = '';
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingSectionId = null;
        $this->image_file = null;
        $this->existing_image_url = null;
        $this->remove_image = false;
        $this->secondary_image_file = null;
        $this->existing_secondary_image_url = null;
        $this->remove_secondary_image = false;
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

        $section->fill([
            'section_key' => $this->section_key,
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ]);
        $section->save();

        // Primary Media Attachment / Replacement / Deletion
        $mediaService = app(MediaService::class);
        if ($this->remove_image) {
            $mediaService->deletePrimaryMedia($section);
            $this->image_url = '';
            $this->existing_image_url = null;
        } elseif ($this->image_source === 'local' && $this->image_file) {
            $media = $mediaService->replacePrimaryLocal(
                $section,
                $this->image_file,
                $this->title_ar,
                $this->title_en,
                'public',
                'sections'
            );
            $this->image_url = $media->url;
            $this->existing_image_url = $media->url;
            $this->image_file = null;
        } elseif ($this->image_source === 'external') {
            if (!empty($this->image_url)) {
                $media = $mediaService->replacePrimaryExternal(
                    $section,
                    $this->image_url,
                    $this->title_ar,
                    $this->title_en
                );
                $this->existing_image_url = $media->url;
            } else {
                $mediaService->deletePrimaryMedia($section);
                $this->existing_image_url = null;
            }
        }

        // Secondary Media Attachment / Replacement / Deletion
        $secondaryMedia = $section->media()->where('is_primary', false)->first();
        if ($this->remove_secondary_image) {
            if ($secondaryMedia) {
                $secondaryMedia->delete();
            }
            $this->secondary_image_url = '';
            $this->existing_secondary_image_url = null;
        } elseif ($this->secondary_image_source === 'local' && $this->secondary_image_file) {
            if ($secondaryMedia) {
                $secondaryMedia->delete();
            }
            $secMedia = $mediaService->attachLocal(
                $section,
                $this->secondary_image_file,
                false,
                $this->title_ar . ' - Secondary',
                $this->title_en . ' - Secondary',
                'public',
                'sections'
            );
            $this->secondary_image_url = $secMedia->url;
            $this->existing_secondary_image_url = $secMedia->url;
            $this->secondary_image_file = null;
        } elseif ($this->secondary_image_source === 'external') {
            if (!empty($this->secondary_image_url)) {
                if ($secondaryMedia) {
                    $secondaryMedia->delete();
                }
                $secMedia = $mediaService->attachExternal(
                    $section,
                    $this->secondary_image_url,
                    false,
                    $this->title_ar . ' - Secondary',
                    $this->title_en . ' - Secondary'
                );
                $this->existing_secondary_image_url = $secMedia->url;
            } else {
                if ($secondaryMedia) {
                    $secondaryMedia->delete();
                }
                $this->existing_secondary_image_url = null;
            }
        }

        // Build configuration array safely
        $existingConfig = $section->configuration ?? [];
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
            'secondary_image_url' => $this->secondary_image_url ?: null,
            'badge_text_ar' => $this->badge_text_ar ?: null,
            'badge_text_en' => $this->badge_text_en ?: null,
            'highlights' => !empty($this->highlights) ? array_values($this->highlights) : null,
            'background_style' => $this->background_style,
            'layout' => $this->layout,
            'limit' => $this->limit,
            'columns' => $this->columns,
            'sort' => $this->sort_by,
            'category_id' => $this->category_id ?: null,
            'autoplay' => $this->autoplay,
            'interval_ms' => $this->interval_ms,
            'cards' => $this->cards,
        ]);

        $section->update(['configuration' => $configuration]);

        session()->flash('success', $this->editingSectionId ? __('admin.section_updated') : __('admin.section_created'));
        $this->closeModal();
    }

    public function addHighlight(): void
    {
        $this->highlights[] = [
            'title_ar' => '',
            'title_en' => '',
            'desc_ar' => '',
            'desc_en' => '',
        ];
    }

    public function removeHighlight(int $index): void
    {
        unset($this->highlights[$index]);
        $this->highlights = array_values($this->highlights);
    }

    /* -------------------------------------------------------------------------- */
    /* Why Choose Us Card Builder Methods                                         */
    /* -------------------------------------------------------------------------- */

    public function openCreateCardModal(): void
    {
        $this->editingCardIndex = null;
        $this->card_title_ar = '';
        $this->card_title_en = '';
        $this->card_description_ar = '';
        $this->card_description_en = '';
        $this->card_image_source = 'local';
        $this->card_image_file = null;
        $this->card_image_url = '';
        $this->card_existing_image_url = null;
        $this->card_alt_text_ar = '';
        $this->card_alt_text_en = '';
        $this->card_is_active = true;
        $this->card_sort_order = count($this->cards) + 1;
        $this->showCardModal = true;
    }

    public function openEditCardModal(int $index): void
    {
        if (!isset($this->cards[$index])) {
            return;
        }

        $card = $this->cards[$index];
        $this->editingCardIndex = $index;
        $this->card_title_ar = $card['title_ar'] ?? '';
        $this->card_title_en = $card['title_en'] ?? '';
        $this->card_description_ar = $card['description_ar'] ?? '';
        $this->card_description_en = $card['description_en'] ?? '';
        $this->card_existing_image_url = $card['image_url'] ?? null;
        $this->card_image_source = !empty($this->card_existing_image_url) && !str_contains($this->card_existing_image_url, '/storage/') ? 'external' : 'local';
        $this->card_image_url = $card['image_url'] ?? '';
        $this->card_image_file = null;
        $this->card_alt_text_ar = $card['alt_text_ar'] ?? '';
        $this->card_alt_text_en = $card['alt_text_en'] ?? '';
        $this->card_is_active = (bool) ($card['is_active'] ?? true);
        $this->card_sort_order = (int) ($card['sort_order'] ?? ($index + 1));
        $this->showCardModal = true;
    }

    public function closeCardModal(): void
    {
        $this->showCardModal = false;
        $this->editingCardIndex = null;
        $this->card_image_file = null;
    }

    public function saveCard(): void
    {
        $this->validate([
            'card_title_ar' => 'required|string|max:191',
            'card_title_en' => 'required|string|max:191',
            'card_description_ar' => 'nullable|string|max:1000',
            'card_description_en' => 'nullable|string|max:1000',
            'card_image_source' => 'required|in:local,external',
            'card_image_file' => 'nullable|image|max:8192',
            'card_image_url' => 'nullable|url|max:500',
            'card_alt_text_ar' => 'nullable|string|max:191',
            'card_alt_text_en' => 'nullable|string|max:191',
            'card_sort_order' => 'integer|min:0',
        ], [], [
            'card_title_ar' => 'عنوان البطاقة (عربي)',
            'card_title_en' => 'Card Title (English)',
            'card_image_file' => 'صورة البطاقة',
        ]);

        $imageUrl = $this->card_existing_image_url;

        if ($this->card_image_source === 'local' && $this->card_image_file) {
            $path = $this->card_image_file->store('sections/why_us', 'public');
            $imageUrl = asset('storage/' . $path);
            $this->card_image_file = null;
        } elseif ($this->card_image_source === 'external') {
            $imageUrl = trim($this->card_image_url);
        }

        $cardData = [
            'id' => $this->editingCardIndex !== null ? ($this->cards[$this->editingCardIndex]['id'] ?? Str::random(8)) : Str::random(8),
            'title_ar' => $this->card_title_ar,
            'title_en' => $this->card_title_en,
            'description_ar' => $this->card_description_ar ?: null,
            'description_en' => $this->card_description_en ?: null,
            'image_url' => $imageUrl ?: null,
            'alt_text_ar' => $this->card_alt_text_ar ?: null,
            'alt_text_en' => $this->card_alt_text_en ?: null,
            'is_active' => (bool) $this->card_is_active,
            'sort_order' => (int) $this->card_sort_order,
        ];

        if ($this->editingCardIndex !== null && isset($this->cards[$this->editingCardIndex])) {
            $this->cards[$this->editingCardIndex] = $cardData;
        } else {
            $this->cards[] = $cardData;
        }

        // Re-sort cards by sort_order
        usort($this->cards, fn($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));
        $this->cards = array_values($this->cards);

        $this->closeCardModal();
    }

    public function deleteCard(int $index): void
    {
        if (isset($this->cards[$index])) {
            unset($this->cards[$index]);
            $this->cards = array_values($this->cards);
        }
    }

    public function toggleCardActive(int $index): void
    {
        if (isset($this->cards[$index])) {
            $this->cards[$index]['is_active'] = !($this->cards[$index]['is_active'] ?? true);
        }
    }

    public function moveCardUp(int $index): void
    {
        if ($index > 0 && isset($this->cards[$index])) {
            $temp = $this->cards[$index - 1];
            $this->cards[$index - 1] = $this->cards[$index];
            $this->cards[$index] = $temp;

            foreach ($this->cards as $i => &$c) {
                $c['sort_order'] = $i + 1;
            }
        }
    }

    public function moveCardDown(int $index): void
    {
        if ($index < count($this->cards) - 1 && isset($this->cards[$index])) {
            $temp = $this->cards[$index + 1];
            $this->cards[$index + 1] = $this->cards[$index];
            $this->cards[$index] = $temp;

            foreach ($this->cards as $i => &$c) {
                $c['sort_order'] = $i + 1;
            }
        }
    }

    public function confirmDelete(int $id): void
    {
        $section = HomeSection::find($id);

        if (! $section) {
            $this->cancelDelete();
            session()->flash('error', __('admin.section_not_found'));
            return;
        }

        $this->authorize('delete', $section);

        $this->deletingSectionId = $section->id;
        $this->deletingSectionTitle = $section->title ?: $section->section_key;
        $this->deletingSectionProtected = ! $section->canBeDeleted();
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deletingSectionId = null;
        $this->deletingSectionTitle = '';
        $this->deletingSectionProtected = false;
    }

    public function delete(): void
    {
        if (! $this->deletingSectionId) {
            $this->cancelDelete();
            return;
        }

        $section = HomeSection::with('media')->find($this->deletingSectionId);

        if (! $section) {
            $this->cancelDelete();
            session()->flash('error', __('admin.section_not_found'));
            return;
        }

        $this->authorize('delete', $section);

        if (! $section->canBeDeleted()) {
            $this->cancelDelete();
            session()->flash('error', __('admin.system_section_cannot_be_deleted'));
            return;
        }

        $cardImagePaths = $this->extractLocalCardPaths($section);

        try {
            DB::transaction(function () use ($section) {
                $section->delete();
            });

            if (! empty($cardImagePaths)) {
                DB::afterCommit(function () use ($cardImagePaths) {
                    foreach ($cardImagePaths as $path) {
                        if (Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }
                    }
                });
            }

            session()->flash('success', __('admin.section_deleted'));
        } catch (\Throwable $e) {
            Log::error('Failed to delete home section.', [
                'section_id' => $section->id,
                'section_key' => $section->section_key,
                'exception' => $e,
            ]);

            session()->flash('error', __('admin.section_delete_failed'));
        }

        $this->cancelDelete();
    }

    /**
     * Extract safe public storage paths for locally uploaded Why Us card images.
     *
     * @return array<int, string>
     */
    protected function extractLocalCardPaths(HomeSection $section): array
    {
        $cards = $section->configuration['cards'] ?? [];
        if (! is_array($cards)) {
            return [];
        }

        $paths = [];
        foreach ($cards as $card) {
            $url = $card['image_url'] ?? '';
            if (empty($url) || ! is_string($url)) {
                continue;
            }

            if (preg_match('#/storage/(sections/why_us/[a-zA-Z0-9_.-]+)$#', $url, $matches)) {
                $relativePath = $matches[1];
                if (! str_contains($relativePath, '..')) {
                    $paths[] = $relativePath;
                }
            }
        }

        return array_values(array_unique($paths));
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
            'heading' => __('admin.sections'),
        ]);
    }
}
