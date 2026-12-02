<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Forms\PageForm;
use App\Models\Category;
use App\Models\Collection as MarketingCollection;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Slider;
use App\Services\MediaService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Edit CMS Page')]
class PageEdit extends Component
{
    use WithFileUploads;

    public PageForm $form;
    public Page $page;

    // Active Tab: 'builder', 'settings', 'seo', 'content'
    public string $activeTab = 'builder';

    // Section Modal & Editing State
    public bool $showSectionModal = false;
    public bool $showDeleteSectionModal = false;
    public ?int $editingSectionId = null;
    public ?int $deletingSectionId = null;

    // Section Form Fields
    public string $sectionType = PageSection::TYPE_INTRODUCTION;
    public string $sectionKey = '';
    public string $sectionTitleAr = '';
    public string $sectionTitleEn = '';
    public string $sectionSubtitleAr = '';
    public string $sectionSubtitleEn = '';
    public string $sectionContentAr = '';
    public string $sectionContentEn = '';
    public array $sectionConfig = [];
    public bool $sectionIsActive = true;
    public int $sectionSortOrder = 0;

    // Section Image & Media State
    public string $sectionImageSource = 'local'; // 'local' or 'external'
    public $sectionImageFile = null;
    public string $sectionImageUrl = '';
    public ?string $sectionExistingImageUrl = null;
    public ?string $sectionAltAr = '';
    public ?string $sectionAltEn = '';
    public bool $sectionRemoveImage = false;

    public function mount(Page $page): void
    {
        $this->authorize('update', $page);
        $this->page = $page;
        $this->form->setPage($this->page);

        $requestedTab = request()->query('tab');
        if (in_array($requestedTab, ['builder', 'settings', 'seo', 'content'], true)) {
            $this->activeTab = $requestedTab;
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['builder', 'settings', 'seo', 'content'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function save(bool $continue = false)
    {
        $this->authorize('update', $this->page);
        $this->form->update();
        session()->flash('success', __('admin.page_updated'));

        if ($continue) {
            $this->page->refresh();
            $this->form->setPage($this->page);
            return null;
        }

        return redirect()->route('admin.pages');
    }

    // ==========================================
    // Page Section Builder Actions
    // ==========================================

    public function openAddSectionModal(?string $type = null): void
    {
        $this->authorize('update', $this->page);
        $this->resetValidation();

        $this->editingSectionId = null;
        $this->sectionType = $type ?: PageSection::TYPE_INTRODUCTION;
        $this->sectionKey = 'sec_' . Str::lower(Str::random(6));
        $this->sectionTitleAr = '';
        $this->sectionTitleEn = '';
        $this->sectionSubtitleAr = '';
        $this->sectionSubtitleEn = '';
        $this->sectionContentAr = '';
        $this->sectionContentEn = '';
        $this->sectionIsActive = true;
        $this->sectionSortOrder = ($this->page->sections()->max('sort_order') ?? 0) + 1;
        $this->sectionConfig = $this->getDefaultConfigForType($this->sectionType);

        // Reset image fields
        $this->sectionImageSource = 'local';
        $this->sectionImageFile = null;
        $this->sectionImageUrl = '';
        $this->sectionExistingImageUrl = null;
        $this->sectionAltAr = '';
        $this->sectionAltEn = '';
        $this->sectionRemoveImage = false;

        $this->showSectionModal = true;
    }

    public function changeSectionType(string $type): void
    {
        $this->sectionType = $type;
        if (! $this->editingSectionId) {
            $this->sectionConfig = $this->getDefaultConfigForType($type);
        }
    }

    public function editSection(int $id): void
    {
        $this->authorize('update', $this->page);
        $this->resetValidation();

        $section = $this->page->sections()->with('primaryImage')->findOrFail($id);

        $this->editingSectionId = $section->id;
        $this->sectionType = $section->type;
        $this->sectionKey = $section->section_key;
        $this->sectionTitleAr = (string) $section->title_ar;
        $this->sectionTitleEn = (string) $section->title_en;
        $this->sectionSubtitleAr = (string) $section->subtitle_ar;
        $this->sectionSubtitleEn = (string) $section->subtitle_en;
        $this->sectionContentAr = (string) $section->content_ar;
        $this->sectionContentEn = (string) $section->content_en;
        $this->sectionConfig = is_array($section->configuration) ? $section->configuration : $this->getDefaultConfigForType($section->type);
        if ($section->type === PageSection::TYPE_VISION_MISSION) {
            $this->sectionConfig = $this->normalizeVisionMissionConfig($this->sectionConfig);
        }
        $this->sectionIsActive = (bool) $section->is_active;
        $this->sectionSortOrder = (int) $section->sort_order;

        // Initialize media fields from HasMedia primaryImage or config fallback
        $primary = $section->primaryImage;
        if ($primary) {
            $this->sectionExistingImageUrl = $primary->url;
            $this->sectionImageSource = $primary->source ?? 'local';
            $this->sectionImageUrl = $primary->external_url ?? '';
            $this->sectionAltAr = $primary->alt_text_ar ?? '';
            $this->sectionAltEn = $primary->alt_text_en ?? '';
        } elseif (!empty($section->configuration['image_url'])) {
            $this->sectionExistingImageUrl = $section->configuration['image_url'];
            $this->sectionImageSource = 'external';
            $this->sectionImageUrl = $section->configuration['image_url'];
            $this->sectionAltAr = '';
            $this->sectionAltEn = '';
        } else {
            $this->sectionExistingImageUrl = null;
            $this->sectionImageSource = 'local';
            $this->sectionImageUrl = '';
            $this->sectionAltAr = '';
            $this->sectionAltEn = '';
        }

        $this->sectionImageFile = null;
        $this->sectionRemoveImage = false;

        $this->showSectionModal = true;
    }

    public function removeSectionImage(): void
    {
        $this->sectionRemoveImage = true;
        $this->sectionExistingImageUrl = null;
        $this->sectionImageFile = null;
        $this->sectionImageUrl = '';
    }

    public function closeSectionModal(): void
    {
        $this->showSectionModal = false;
        $this->editingSectionId = null;
        $this->sectionImageFile = null;
        $this->sectionRemoveImage = false;
        $this->resetValidation();
    }

    public function saveSection(): void
    {
        $this->authorize('update', $this->page);

        $allowedTypes = array_keys(PageSection::typeLabels());
        $idIgnore = $this->editingSectionId ? ',' . $this->editingSectionId : '';

        $this->validate([
            'sectionType' => ['required', 'string', 'in:' . implode(',', $allowedTypes)],
            'sectionKey' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9_-]+$/i', 'unique:page_sections,section_key' . $idIgnore],
            'sectionTitleAr' => ['required', 'string', 'max:191'],
            'sectionTitleEn' => ['required', 'string', 'max:191'],
            'sectionSubtitleAr' => ['nullable', 'string', 'max:255'],
            'sectionSubtitleEn' => ['nullable', 'string', 'max:255'],
            'sectionContentAr' => ['nullable', 'string'],
            'sectionContentEn' => ['nullable', 'string'],
            'sectionIsActive' => ['boolean'],
            'sectionSortOrder' => ['integer', 'min:0'],
            'sectionImageFile' => ['nullable', 'image', 'max:5120'],
            'sectionImageUrl' => ['nullable', 'url', 'max:500'],
            'sectionAltAr' => ['nullable', 'string', 'max:191'],
            'sectionAltEn' => ['nullable', 'string', 'max:191'],
        ]);

        $data = [
            'page_id' => $this->page->id,
            'section_key' => $this->sectionKey,
            'type' => $this->sectionType,
            'title_ar' => $this->sectionTitleAr,
            'title_en' => $this->sectionTitleEn,
            'subtitle_ar' => $this->sectionSubtitleAr,
            'subtitle_en' => $this->sectionSubtitleEn,
            'content_ar' => $this->sectionContentAr,
            'content_en' => $this->sectionContentEn,
            'configuration' => $this->sectionConfig,
            'is_active' => $this->sectionIsActive,
            'sort_order' => $this->sectionSortOrder,
        ];

        if ($this->editingSectionId) {
            $section = $this->page->sections()->findOrFail($this->editingSectionId);
            $section->update($data);
            $this->handleSectionMedia($section);
            session()->flash('section_message', 'تم تحديث القسم بنجاح / Section updated successfully.');
        } else {
            $section = $this->page->sections()->create($data);
            $this->handleSectionMedia($section);
            session()->flash('section_message', 'تم إنشاء وإضافة القسم للصفحة بنجاح / Section created successfully.');
        }

        $this->closeSectionModal();
    }

    protected function handleSectionMedia(PageSection $section): void
    {
        $mediaService = app(MediaService::class);

        if ($this->sectionRemoveImage) {
            $mediaService->deletePrimaryMedia($section);
            $config = $section->configuration ?? [];
            unset($config['image_url']);
            $section->update(['configuration' => $config]);
            $this->sectionExistingImageUrl = null;
            $this->sectionRemoveImage = false;
            return;
        }

        if ($this->sectionImageSource === 'local' && $this->sectionImageFile) {
            $media = $mediaService->replacePrimaryLocal(
                $section,
                $this->sectionImageFile,
                altAr: $this->sectionAltAr ?: $section->title_ar,
                altEn: $this->sectionAltEn ?: $section->title_en,
                directory: 'sections'
            );
            $config = $section->configuration ?? [];
            $config['image_url'] = $media->url;
            $section->update(['configuration' => $config]);
            $this->sectionImageFile = null;
        } elseif ($this->sectionImageSource === 'external' && !empty(trim($this->sectionImageUrl))) {
            $trimmedUrl = trim($this->sectionImageUrl);
            $mediaService->replacePrimaryExternal(
                $section,
                $trimmedUrl,
                altAr: $this->sectionAltAr ?: $section->title_ar,
                altEn: $this->sectionAltEn ?: $section->title_en
            );
            $config = $section->configuration ?? [];
            $config['image_url'] = $trimmedUrl;
            $section->update(['configuration' => $config]);
        } elseif ($section->primaryImage && ($this->sectionAltAr !== $section->primaryImage->alt_text_ar || $this->sectionAltEn !== $section->primaryImage->alt_text_en)) {
            $section->primaryImage->update([
                'alt_text_ar' => $this->sectionAltAr,
                'alt_text_en' => $this->sectionAltEn,
            ]);
        }
    }

    public function toggleSectionActive(int $id): void
    {
        $this->authorize('update', $this->page);
        $section = $this->page->sections()->findOrFail($id);
        $section->update(['is_active' => ! $section->is_active]);
    }

    public function moveSectionUp(int $id): void
    {
        $this->authorize('update', $this->page);
        $current = $this->page->sections()->findOrFail($id);
        $previous = $this->page->sections()
            ->where('sort_order', '<', $current->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            $prevOrder = $previous->sort_order;
            $previous->update(['sort_order' => $current->sort_order]);
            $current->update(['sort_order' => $prevOrder]);
        }
    }

    public function moveSectionDown(int $id): void
    {
        $this->authorize('update', $this->page);
        $current = $this->page->sections()->findOrFail($id);
        $next = $this->page->sections()
            ->where('sort_order', '>', $current->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            $nextOrder = $next->sort_order;
            $next->update(['sort_order' => $current->sort_order]);
            $current->update(['sort_order' => $nextOrder]);
        }
    }

    public function confirmDeleteSection(int $id): void
    {
        $this->deletingSectionId = $id;
        $this->showDeleteSectionModal = true;
    }

    public function deleteSection(): void
    {
        $this->authorize('update', $this->page);
        if ($this->deletingSectionId) {
            $section = $this->page->sections()->findOrFail($this->deletingSectionId);
            $section->delete();
            $this->deletingSectionId = null;
            $this->showDeleteSectionModal = false;
            session()->flash('section_message', 'تم حذف القسم بنجاح / Section deleted successfully.');
        }
    }

    // ==========================================
    // Dynamic Repeater Helpers
    // ==========================================

    public function addCounterItem(): void
    {
        if (! isset($this->sectionConfig['items']) || ! is_array($this->sectionConfig['items'])) {
            $this->sectionConfig['items'] = [];
        }
        $this->sectionConfig['items'][] = [
            'number' => '50+',
            'label_ar' => 'عنصر جديد',
            'label_en' => 'New Metric',
            'icon' => '✨',
        ];
    }

    public function removeCounterItem(int $index): void
    {
        if (isset($this->sectionConfig['items'][$index])) {
            unset($this->sectionConfig['items'][$index]);
            $this->sectionConfig['items'] = array_values($this->sectionConfig['items']);
        }
    }

    public function addSourcingBadge(): void
    {
        if (! isset($this->sectionConfig['badges']) || ! is_array($this->sectionConfig['badges'])) {
            $this->sectionConfig['badges'] = [];
        }
        $this->sectionConfig['badges'][] = [
            'country_ar' => '',
            'country_en' => '',
            'flag' => '🌐',
            'desc_ar' => '',
            'desc_en' => '',
        ];
    }

    public function removeSourcingBadge(int $index): void
    {
        if (isset($this->sectionConfig['badges'][$index])) {
            unset($this->sectionConfig['badges'][$index]);
            $this->sectionConfig['badges'] = array_values($this->sectionConfig['badges']);
        }
    }

    public function addPillar(): void
    {
        if (! isset($this->sectionConfig['pillars']) || ! is_array($this->sectionConfig['pillars'])) {
            $this->sectionConfig['pillars'] = [];
        }
        $this->sectionConfig['pillars'][] = [
            'title_ar' => '',
            'title_en' => '',
            'desc_ar' => '',
            'desc_en' => '',
            'icon' => '🛡️',
        ];
    }

    public function removePillar(int $index): void
    {
        if (isset($this->sectionConfig['pillars'][$index])) {
            unset($this->sectionConfig['pillars'][$index]);
            $this->sectionConfig['pillars'] = array_values($this->sectionConfig['pillars']);
        }
    }

    public function addVisionValue(): void
    {
        $items = $this->sectionConfig['values'] ?? [];
        if (! is_array($items)) {
            $items = [];
        }
        $items[] = [
            'title_ar' => '',
            'title_en' => '',
            'desc_ar' => '',
            'desc_en' => '',
            'icon' => '✨',
            'sort_order' => count($items) + 1,
            'is_active' => true,
        ];
        $this->sectionConfig['values'] = array_values($items);
    }

    public function removeVisionValue(int $index): void
    {
        if (isset($this->sectionConfig['values'][$index])) {
            unset($this->sectionConfig['values'][$index]);
            $this->sectionConfig['values'] = $this->reindexConfigList($this->sectionConfig['values']);
        }
    }

    public function moveVisionValueUp(int $index): void
    {
        $this->moveConfigListItem('values', $index, -1);
    }

    public function moveVisionValueDown(int $index): void
    {
        $this->moveConfigListItem('values', $index, 1);
    }

    public function addVisionGoal(): void
    {
        $items = $this->sectionConfig['goals'] ?? [];
        if (! is_array($items)) {
            $items = [];
        }
        $items[] = [
            'title_ar' => '',
            'title_en' => '',
            'desc_ar' => '',
            'desc_en' => '',
            'icon' => '🎯',
            'image_url' => '',
            'sort_order' => count($items) + 1,
            'is_active' => true,
        ];
        $this->sectionConfig['goals'] = array_values($items);
    }

    public function removeVisionGoal(int $index): void
    {
        if (isset($this->sectionConfig['goals'][$index])) {
            unset($this->sectionConfig['goals'][$index]);
            $this->sectionConfig['goals'] = $this->reindexConfigList($this->sectionConfig['goals']);
        }
    }

    public function moveVisionGoalUp(int $index): void
    {
        $this->moveConfigListItem('goals', $index, -1);
    }

    public function moveVisionGoalDown(int $index): void
    {
        $this->moveConfigListItem('goals', $index, 1);
    }

    protected function moveConfigListItem(string $key, int $index, int $direction): void
    {
        $items = array_values($this->sectionConfig[$key] ?? []);
        $target = $index + $direction;
        if (! isset($items[$index]) || ! isset($items[$target])) {
            return;
        }
        $temp = $items[$index];
        $items[$index] = $items[$target];
        $items[$target] = $temp;
        $this->sectionConfig[$key] = $this->reindexConfigList($items);
    }

    protected function reindexConfigList(array $items): array
    {
        $reindexed = [];
        foreach (array_values($items) as $idx => $item) {
            $item['sort_order'] = $idx + 1;
            $reindexed[] = $item;
        }
        return $reindexed;
    }

    protected function normalizeVisionMissionConfig(array $config): array
    {
        $values = $config['values'] ?? [];
        if (is_string($values) && trim($values) !== '') {
            $values = [[
                'title_ar' => 'قيمنا الجوهرية',
                'title_en' => 'Core Values',
                'desc_ar' => $config['values_ar'] ?? $values,
                'desc_en' => $config['values_en'] ?? $values,
                'icon' => '✨',
                'sort_order' => 1,
                'is_active' => true,
            ]];
        } elseif (! is_array($values)) {
            $values = [];
        }

        $normalizedValues = [];
        foreach (array_values($values) as $idx => $val) {
            $normalizedValues[] = [
                'title_ar' => $val['title_ar'] ?? '',
                'title_en' => $val['title_en'] ?? '',
                'desc_ar' => $val['desc_ar'] ?? '',
                'desc_en' => $val['desc_en'] ?? '',
                'icon' => $val['icon'] ?? '✨',
                'sort_order' => (int) ($val['sort_order'] ?? ($idx + 1)),
                'is_active' => array_key_exists('is_active', $val) ? (bool) $val['is_active'] : true,
            ];
        }

        $goals = is_array($config['goals'] ?? null) ? $config['goals'] : [];
        $normalizedGoals = [];
        foreach (array_values($goals) as $idx => $goal) {
            $normalizedGoals[] = [
                'title_ar' => $goal['title_ar'] ?? '',
                'title_en' => $goal['title_en'] ?? '',
                'desc_ar' => $goal['desc_ar'] ?? '',
                'desc_en' => $goal['desc_en'] ?? '',
                'icon' => $goal['icon'] ?? '🎯',
                'image_url' => $goal['image_url'] ?? '',
                'sort_order' => (int) ($goal['sort_order'] ?? ($idx + 1)),
                'is_active' => array_key_exists('is_active', $goal) ? (bool) $goal['is_active'] : true,
            ];
        }

        return array_merge([
            'vision_title_ar' => 'رؤيتنا',
            'vision_title_en' => 'Our Vision',
            'vision_ar' => '',
            'vision_en' => '',
            'vision_icon' => '👁️',
            'vision_image_url' => '',
            'vision_active' => true,
            'mission_title_ar' => 'رسالتنا',
            'mission_title_en' => 'Our Mission',
            'mission_ar' => '',
            'mission_en' => '',
            'mission_icon' => '🏛️',
            'mission_image_url' => '',
            'mission_active' => true,
        ], $config, [
            'vision_active' => array_key_exists('vision_active', $config) ? (bool) $config['vision_active'] : true,
            'mission_active' => array_key_exists('mission_active', $config) ? (bool) $config['mission_active'] : true,
            'values' => $normalizedValues,
            'goals' => $normalizedGoals,
        ]);
    }

    public function addCraftsmanshipFeature(): void
    {
        if (! isset($this->sectionConfig['features']) || ! is_array($this->sectionConfig['features'])) {
            $this->sectionConfig['features'] = [];
        }
        $this->sectionConfig['features'][] = [
            'title_ar' => '',
            'title_en' => '',
            'desc_ar' => '',
            'desc_en' => '',
            'badge' => '',
        ];
    }

    public function removeCraftsmanshipFeature(int $index): void
    {
        if (isset($this->sectionConfig['features'][$index])) {
            unset($this->sectionConfig['features'][$index]);
            $this->sectionConfig['features'] = array_values($this->sectionConfig['features']);
        }
    }

    protected function getDefaultConfigForType(string $type): array
    {
        return match ($type) {
            PageSection::TYPE_INTRODUCTION => [
                'image_url' => '',
                'button_text_ar' => 'اكتشف المزيد',
                'button_text_en' => 'Discover More',
                'button_url' => '#',
                'layout' => 'image_right',
                'background_style' => 'ivory',
            ],
            PageSection::TYPE_COUNTER => [
                'items' => [
                    ['number' => '25+', 'label_ar' => 'عاماً من التراث والريادة', 'label_en' => 'Years of Heritage', 'icon' => '⏳'],
                    ['number' => '100%', 'label_ar' => 'أصواف وأقطان طبيعية فاخرة', 'label_en' => 'Pure Natural Fibers', 'icon' => '🧵'],
                    ['number' => '500+', 'label_ar' => 'طاقة قماش ملكي حصري', 'label_en' => 'Exclusive Textures', 'icon' => '✨'],
                    ['number' => '10,000+', 'label_ar' => 'عميل نخبة واستشارات VIP', 'label_en' => 'VIP Clients', 'icon' => '👑'],
                ],
            ],
            PageSection::TYPE_OUR_STORY => [
                'badges' => [
                    ['country_ar' => 'اليابان', 'country_en' => 'Japan', 'flag' => '🇯🇵', 'desc_ar' => 'أقطان وتترون فاخر', 'desc_en' => 'Cotton & Tetron'],
                    ['country_ar' => 'سويسرا', 'country_en' => 'Switzerland', 'flag' => '🇨🇭', 'desc_ar' => 'قطن ناعم معالج', 'desc_en' => 'Treated Soft Cottons'],
                    ['country_ar' => 'إيطاليا', 'country_en' => 'Italy', 'flag' => '🇮🇹', 'desc_ar' => 'كتان وصوف ملكي', 'desc_en' => 'Royal Wool & Linen'],
                    ['country_ar' => 'إنجلترا', 'country_en' => 'England', 'flag' => '🇬🇧', 'desc_ar' => 'أصواف شتوية راقية', 'desc_en' => 'Classic Winter Wool'],
                ],
                'history_year' => '1998',
                'sultan_quote_ar' => 'الأناقة الحقيقية تبدأ من ملمس الخيط قبل أن تراه العين.',
                'sultan_quote_en' => 'True distinction begins at the weave, long before the eye perceives it.',
            ],
            PageSection::TYPE_CRAFTSMANSHIP => [
                'features' => [
                    [
                        'title_ar' => 'أقطان الجيزة المصرية فائقة الطول',
                        'title_en' => 'Extra-Long Staple Giza Cotton',
                        'desc_ar' => 'نعومة حريرية طبيعية ومتانة استثنائية تقاوم الغسيل المتكرر وتمنح الثوب رونقاً ملكياً.',
                        'desc_en' => 'Unrivaled natural silkiness and enduring weave strength.',
                        'badge' => 'Giza 45 / 87',
                    ],
                    [
                        'title_ar' => 'أصواف إنجليزية وأسترالية فاخرة',
                        'title_en' => 'English & Australian Super Wools',
                        'desc_ar' => 'عزل حراري متوازن وانسدال مهيب للثوب والبدلة الشتوية مع لمسة ملمس راقية.',
                        'desc_en' => 'Optimal thermal balance and stately silhouette drape.',
                        'badge' => 'Super 120s - 160s',
                    ],
                    [
                        'title_ar' => 'تترون وحرير ياباني خالص',
                        'title_en' => 'Pure Japanese Silk & Tetron',
                        'desc_ar' => 'برودة صيفية فائقة وثبات ناصع للبياض طوال اليوم ومقاومة التجعد.',
                        'desc_en' => 'Crisp summer cooling with lasting pure white radiance.',
                        'badge' => 'Kurabo / Toyobo',
                    ],
                ],
                'quote_ar' => 'الجودة في سلطان الأقمشة ليست مجرد ادعاء، بل ملمس يُدرك باليد قبل أن تراه العين.',
                'quote_en' => 'At Sultan Fabrics, quality is an unmistakable tactile reality.',
            ],
            PageSection::TYPE_VISION_MISSION => [
                'vision_title_ar' => 'رؤيتنا',
                'vision_title_en' => 'Our Vision',
                'vision_ar' => '',
                'vision_en' => '',
                'vision_icon' => '👁️',
                'vision_image_url' => '',
                'vision_active' => true,
                'mission_title_ar' => 'رسالتنا',
                'mission_title_en' => 'Our Mission',
                'mission_ar' => '',
                'mission_en' => '',
                'mission_icon' => '🏛️',
                'mission_image_url' => '',
                'mission_active' => true,
                'values' => [],
                'goals' => [],
            ],
            PageSection::TYPE_WHY_CHOOSE_US => [
                'pillars' => [
                    [
                        'title_ar' => 'أصالة النسيج ومصادر معتمدة',
                        'title_en' => 'Textile Authenticity',
                        'desc_ar' => 'نستورد أفخر الخيوط مباشرة من أقدم مصانع الحياكة في أوروبا وآسيا.',
                        'desc_en' => 'Direct imports from heritage mills across Europe and Asia.',
                        'icon' => '🛡️',
                    ],
                    [
                        'title_ar' => 'حرفية وتفصيل ملكي',
                        'title_en' => 'Master Craftsmanship',
                        'desc_ar' => 'أقمشة منتقاة بعناية تلائم أرقى درجات التفصيل والدشداشة والبدل الرسمية.',
                        'desc_en' => 'Curated for the finest bespoke tailoring and traditional robes.',
                        'icon' => '✨',
                    ],
                    [
                        'title_ar' => 'استشارة نسيج شخصية',
                        'title_en' => 'Personal Fabric Consultation',
                        'desc_ar' => 'فريق خبراء يساعدك على انتقاء الوزن والنسيج واللون الأنسب لكل مناسبة.',
                        'desc_en' => 'Expert advisors guide your selection of weight, weave, and drape.',
                        'icon' => '👑',
                    ],
                ],
            ],
            PageSection::TYPE_HERO_SLIDER => [
                'slider_id' => $this->page->slider_id,
                'autoplay' => true,
                'interval_ms' => 5000,
                'full_width' => true,
            ],
            PageSection::TYPE_GALLERY => [
                'limit' => 6,
                'columns' => 3,
            ],
            PageSection::TYPE_FEATURED_CATEGORIES => [
                'limit' => 6,
                'columns' => 3,
            ],
            PageSection::TYPE_FEATURED_COLLECTIONS => [
                'limit' => 4,
                'columns' => 2,
            ],
            PageSection::TYPE_FEATURED_PRODUCTS => [
                'limit' => 8,
                'columns' => 4,
                'category_id' => null,
            ],
            PageSection::TYPE_CTA => [
                'button_text_ar' => 'استشر خبير النسيج عبر واتساب',
                'button_text_en' => 'Consult Fabric Expert via WhatsApp',
                'whatsapp_message' => 'مرحباً، أود استشارة خبير الأقمشة لدى سلطان الأقمشة.',
                'showroom_url' => '/ar/contact',
                'showroom_text_ar' => 'زيارة المعرض',
                'showroom_text_en' => 'Visit Showroom',
            ],
            PageSection::TYPE_CUSTOM_CONTENT => [
                'html' => '',
                'boxed' => true,
            ],
            default => [],
        };
    }

    public function render()
    {
        $sections = $this->page->sections()->ordered()->get();
        $sliders = Slider::active()->ordered()->get();
        $categories = Category::active()->root()->ordered()->get();
        $collections = MarketingCollection::published()->ordered()->get();
        $typeLabels = PageSection::typeLabels();

        return view('livewire.admin.pages.page-form', [
            'isEditing' => true,
            'page' => $this->page,
            'heading' => __('admin.edit_page'),
            'sections' => $sections,
            'sliders' => $sliders,
            'categories' => $categories,
            'collections' => $collections,
            'typeLabels' => $typeLabels,
        ]);
    }
}
