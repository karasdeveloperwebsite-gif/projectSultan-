<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use Illuminate\Database\Seeder;

class WhyUsSectionSeeder extends Seeder
{
    public function run(): void
    {
        $existing = HomeSection::where('section_key', 'why_choose_sultan')->first();

        $config = [
            'type' => 'why_us',
            'subtitle_ar' => 'معايير ملكية في انتقاء أنفس الخامات العالمية، وحرفية تهتم بأدق تفاصيل ثوبك',
            'subtitle_en' => 'Royal standards in raw textile curation and uncompromising bespoke tailoring precision',
            'background_style' => 'warm_sand',
            'cards' => [
                [
                    'id' => 'card_1',
                    'title_ar' => 'عراقة النول والمشاغل الملكية',
                    'title_en' => 'Generational Looms & Royal Atelier',
                    'description_ar' => 'أقمشة منسوجة بأيدي نخبة الحرفيين العالميين من طاقات الصوف والكتان والحرير الخالص المعتمد.',
                    'description_en' => 'Masterfully loomed textiles curated from generational ateliers specializing in pure wool and silk.',
                    'image_url' => '/images/why-us/atelier-workshop.webp',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'id' => 'card_2',
                    'title_ar' => 'أصالة الخامات والقيمة الحقيقية',
                    'title_en' => 'Authentic Pure Weaves & True Value',
                    'description_ar' => 'خامات طبيعية 100% صوف وكشمير بأوزان مدروسة تمنحك فخامة المظهر دون مساومة على الراحة.',
                    'description_en' => '100% authentic cashmere and virgin wools calculated for seasonal drape and enduring comfort.',
                    'image_url' => '/images/why-us/cashmere-gold.webp',
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'id' => 'card_3',
                    'title_ar' => 'فخامة التغليف وتجربة الإهداء',
                    'title_en' => 'Bespoke Packaging & Luxury Gifting',
                    'description_ar' => 'تصلك كل قطعة مطوية بعناية داخل علبة سوداء مطفية فاخرة برباط حريري وشهادة أصالة معتمدة.',
                    'description_en' => 'Each cut is meticulously wrapped in custom tissue within a matte black presentation box.',
                    'image_url' => '/images/why-us/luxury-giftbox.webp',
                    'is_active' => true,
                    'sort_order' => 3,
                ],
                [
                    'id' => 'card_4',
                    'title_ar' => 'دقة المقاس وحرفية التفصيل',
                    'title_en' => 'Tailoring Precision & Master Detailing',
                    'description_ar' => 'حساب دقيق للأمتار لقص احترافي بلا هدر مع إرشادات خياطة متكاملة للخياط الخاص بك.',
                    'description_en' => 'Precise meterage calculations and tailored specifications for flawless, zero-waste bespoke cuts.',
                    'image_url' => '/images/why-us/tailor-cut.webp',
                    'is_active' => true,
                    'sort_order' => 4,
                ],
            ],
        ];

        if ($existing) {
            $existing->update([
                'title_ar' => 'لماذا يختار النخبة سلطان الأقمشة؟',
                'title_en' => 'Why Connoisseurs Choose Sultan Fabrics?',
                'configuration' => $config,
                'is_active' => true,
            ]);
        } else {
            $maxOrder = HomeSection::max('sort_order') ?? 0;
            HomeSection::create([
                'section_key' => 'why_choose_sultan',
                'title_ar' => 'لماذا يختار النخبة سلطان الأقمشة؟',
                'title_en' => 'Why Connoisseurs Choose Sultan Fabrics?',
                'configuration' => $config,
                'is_active' => true,
                'sort_order' => $maxOrder + 1,
            ]);
        }
    }
}
