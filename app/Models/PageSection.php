<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    use HasFactory, HasMedia;

    // Supported Section Types
    public const TYPE_HERO_SLIDER = 'hero_slider';
    public const TYPE_INTRODUCTION = 'introduction';
    public const TYPE_COUNTER = 'counter';
    public const TYPE_OUR_STORY = 'our_story';
    public const TYPE_CRAFTSMANSHIP = 'craftsmanship';
    public const TYPE_VISION_MISSION = 'vision_mission';
    public const TYPE_WHY_CHOOSE_US = 'why_choose_us';
    public const TYPE_GALLERY = 'gallery';
    public const TYPE_FEATURED_CATEGORIES = 'featured_categories';
    public const TYPE_FEATURED_COLLECTIONS = 'featured_collections';
    public const TYPE_FEATURED_PRODUCTS = 'featured_products';
    public const TYPE_CTA = 'cta';
    public const TYPE_CUSTOM_CONTENT = 'custom_content';

    protected $fillable = [
        'page_id',
        'section_key',
        'type',
        'title_ar',
        'title_en',
        'subtitle_ar',
        'subtitle_en',
        'content_ar',
        'content_en',
        'configuration',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Relationship to parent Page.
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Localized title accessor.
     */
    public function getTitleAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    /**
     * Localized subtitle accessor.
     */
    public function getSubtitleAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->subtitle_ar ?: $this->subtitle_en) : ($this->subtitle_en ?: $this->subtitle_ar);
    }

    /**
     * Localized content accessor.
     */
    public function getContentAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? ($this->content_ar ?: $this->content_en) : ($this->content_en ?: $this->content_ar);
    }

    /**
     * Scope for active sections.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered sections.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Get human-readable type labels.
     */
    public static function typeLabels(): array
    {
        return [
            self::TYPE_INTRODUCTION => [
                'name_ar' => 'قسم تعريفي ومقدمة',
                'name_en' => 'Introduction Section',
                'desc_ar' => 'عنوان ووصف وصورة مع زر مخصص وتحكم في اتجاه المحتوى',
                'desc_en' => 'Title, narrative, image with CTA button and layout direction',
                'icon' => '📖',
            ],
            self::TYPE_COUNTER => [
                'name_ar' => 'عداد الإحصائيات والأرقام',
                'name_en' => 'Statistics & Counters',
                'desc_ar' => 'إبراز أرقام النجاح والسنوات والعملاء والمنتجات بشكل متحرك وأنيق',
                'desc_en' => 'Highlight metrics, years of heritage, fabric count, and clients',
                'icon' => '📊',
            ],
            self::TYPE_HERO_SLIDER => [
                'name_ar' => 'سلايدر / بانر الصفحة',
                'name_en' => 'Hero Banner / Slider',
                'desc_ar' => 'ربط سلايدر متحرك أو بانر عريض في أعلى الصفحة',
                'desc_en' => 'Connect an editorial slider or page banner',
                'icon' => '🖼️',
            ],
            self::TYPE_OUR_STORY => [
                'name_ar' => 'قصة المعلم سلطان والأصالة',
                'name_en' => 'The Sultan Story & Legacy',
                'desc_ar' => 'سرد قصة المعلم سلطان والعلامة التجارية وتاريخ الاستيراد الحصري',
                'desc_en' => 'Founder story, brand heritage, portrait image, and sourcing mills',
                'icon' => '🧵',
            ],
            self::TYPE_CRAFTSMANSHIP => [
                'name_ar' => 'حرفية النسيج وجودة الخامات',
                'name_en' => 'Textile Craftsmanship & Quality',
                'desc_ar' => 'استعراض أسرار الحياكة، الألياف الطبيعية ودقة التفاصيل',
                'desc_en' => 'Showcase weave artistry, pure natural fibers, and meticulous details',
                'icon' => '✨',
            ],
            self::TYPE_VISION_MISSION => [
                'name_ar' => 'الرؤية والرسالة والقيم',
                'name_en' => 'Vision, Mission & Values',
                'desc_ar' => 'عرض الرؤية والرسالة والمبادئ التي تلتزم بها الدار',
                'desc_en' => 'Display institutional vision, mission, and core values',
                'icon' => '🎯',
            ],
            self::TYPE_WHY_CHOOSE_US => [
                'name_ar' => 'لماذا سلطان الأقمشة / ركائز التميز',
                'name_en' => 'Why Choose Us / Pillars',
                'desc_ar' => 'أبرز المزايا التنافسية وضمانات الأصولة وجودة الحياكة',
                'desc_en' => 'Key competitive differentiators and fabric authenticity guarantees',
                'icon' => '🛡️',
            ],
            self::TYPE_GALLERY => [
                'name_ar' => 'معرض الصور التفاعلي',
                'name_en' => 'Image Gallery',
                'desc_ar' => 'شبكة صور تفاعلية لاستعراض المعرض وتفاصيل النسيج',
                'desc_en' => 'Grid of showroom photos and tactile fabric textures',
                'icon' => '📷',
            ],
            self::TYPE_FEATURED_CATEGORIES => [
                'name_ar' => 'استكشاف التصنيفات',
                'name_en' => 'Featured Categories',
                'desc_ar' => 'بطاقات استعراض تصنيفات الأقمشة',
                'desc_en' => 'Visual cards linking to fabric categories',
                'icon' => '🏷️',
            ],
            self::TYPE_FEATURED_COLLECTIONS => [
                'name_ar' => 'المجموعات والتوليفات الحصرية',
                'name_en' => 'Featured Collections',
                'desc_ar' => 'إبراز مجموعات الأقمشة الملكية والموسمية',
                'desc_en' => 'Showcase seasonal and VIP fabric collections',
                'icon' => '✨',
            ],
            self::TYPE_FEATURED_PRODUCTS => [
                'name_ar' => 'مختارات الأقمشة والمنتجات',
                'name_en' => 'Featured Fabrics',
                'desc_ar' => 'عرض تشكيلة محددة من الأقمشة بأسعارها وروابطها',
                'desc_en' => 'Display fabric cards with prices and direct WhatsApp links',
                'icon' => '👔',
            ],
            self::TYPE_CTA => [
                'name_ar' => 'دعوة للتواصل واستشارة واتساب (CTA)',
                'name_en' => 'Call To Action / WhatsApp',
                'desc_ar' => 'بانر لافت مع زر استشارة فورية مع خبير النسيج عبر واتساب',
                'desc_en' => 'Engaging banner with direct WhatsApp textile expert consultation',
                'icon' => '💬',
            ],
            self::TYPE_CUSTOM_CONTENT => [
                'name_ar' => 'محتوى نصي مخصص',
                'name_en' => 'Custom Text & Content',
                'desc_ar' => 'كتلة نصية حرة تدعم العناوين والفقرات والروابط المخصصة',
                'desc_en' => 'Free-form text block with custom titles and paragraphs',
                'icon' => '📝',
            ],
        ];
    }
}
