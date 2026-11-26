<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    /**
     * Run the database seeds for dynamic page sections.
     */
    public function run(): void
    {
        $aboutPage = Page::where('system_key', 'about')->first();

        if ($aboutPage && $aboutPage->sections()->count() === 0) {
            // 1. Introduction
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_intro',
                'type' => PageSection::TYPE_INTRODUCTION,
                'title_ar' => 'الأناقة تبدأ من خيوط الأصالة',
                'title_en' => 'Elegance Begins With Heritage Weaves',
                'subtitle_ar' => 'صرح رائد في استيراد نخبة الأقمشة والمنسوجات الملكية',
                'subtitle_en' => 'Premier destination for fine royal menswear textiles',
                'content_ar' => 'منذ انطلاقتنا في عالم المنسوجات الراقية، وضعنا نصب أعيننا غاية واحدة: تقديم أقمشة استثنائية ترتقي بمظهر الرجل الشرقي وتمنحه حضوراً مهيباً. نتعاون مع أعرق مصانع النسيج في اليابان وإنجلترا وإيطاليا وسويسرا لتوفير خامات لا تضاهى.',
                'content_en' => 'Since our inception, Sultan Fabrics has pursued a singular vision: offering discerning gentlemen fabrics of incomparable drape, breathability, and distinction, sourced from heritage European and Japanese mills.',
                'configuration' => [
                    'layout' => 'split_right',
                    'image_url' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1000&auto=format&fit=crop&q=80',
                    'button_text_ar' => 'استكشف تشكيلات الأقمشة',
                    'button_text_en' => 'Explore Fabric Collections',
                    'button_url' => '/products',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ]);

            // 2. Story & Heritage
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_story',
                'type' => PageSection::TYPE_OUR_STORY,
                'title_ar' => 'قصة شغف وأصالة تمتد لعقود',
                'title_en' => 'A Legacy of Craftsmanship & Heritage',
                'subtitle_ar' => 'رحلة مستمرة في استكشاف أنقى خيوط الصوف والحرير والقطن',
                'subtitle_en' => 'Continuous journey curating pure wool, silk, and cotton',
                'content_ar' => 'في سلطان للأقمشة، نؤمن بأن الثوب ليس مجرد رداء، بل هو هوية وأناقة وانعكاس لشخصية ترتقي فوق العادي. ننتقي كل طاقة قماش بعناية فائقة، مع مراعاة أدق معايير النعومة ومقاومة التجعد وثبات اللون، لنقدم لعملائنا تجربة لا تُضاهى.',
                'content_en' => 'We believe luxury fabric is an authentic statement of prestige. Every bolt is rigorously inspected for texture, drape, and enduring color fastness.',
                'configuration' => [
                    'sourcing' => [
                        ['flag' => '🇯🇵', 'country_ar' => 'اليابان', 'country_en' => 'Japan', 'note_ar' => 'ألياف نقية وتترون فاخر'],
                        ['flag' => '🇬🇧', 'country_ar' => 'إنجلترا', 'country_en' => 'England', 'note_ar' => 'أصواف شتوية ملكية'],
                        ['flag' => '🇮🇹', 'country_ar' => 'إيطاليا', 'country_en' => 'Italy', 'note_ar' => 'أنسجة فاخرة وحرير طبيعي'],
                        ['flag' => '🇨🇭', 'country_ar' => 'سويسرا', 'country_en' => 'Switzerland', 'note_ar' => 'قطن مصري معالج فائق النعومة'],
                    ]
                ],
                'is_active' => true,
                'sort_order' => 2,
            ]);

            // 3. Counter & Statistics Section
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_counters',
                'type' => PageSection::TYPE_COUNTER,
                'title_ar' => 'أرقام تعكس مكانتنا وريادتنا',
                'title_en' => 'Metrics Reflecting Our Distinction',
                'subtitle_ar' => 'إنجازات وثقة اكتسبناها عبر سنوات من الالتزام بأعلى معايير الجودة',
                'subtitle_en' => 'Milestones built on decades of uncompromising fabric excellence',
                'configuration' => [
                    'items' => [
                        ['number' => '25+', 'label_ar' => 'سنة من الخبرة العريقة', 'label_en' => 'Years Heritage', 'icon' => '🏛️'],
                        ['number' => '500+', 'label_ar' => 'طاقة قماش ملكي حصري', 'label_en' => 'Exclusive Weaves', 'icon' => '🧵'],
                        ['number' => '10,000+', 'label_ar' => 'عميل نخبة واستشارات VIP', 'label_en' => 'VIP Clients', 'icon' => '👔'],
                        ['number' => '100%', 'label_ar' => 'خامات وألياف طبيعية موثقة', 'label_en' => 'Pure Natural Fibers', 'icon' => '🌱'],
                    ]
                ],
                'is_active' => true,
                'sort_order' => 3,
            ]);

            // 4. Vision, Mission & Values
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_vision',
                'type' => PageSection::TYPE_VISION_MISSION,
                'title_ar' => 'رؤيتنا ورسالتنا وقيمنا',
                'title_en' => 'Vision, Mission & Core Values',
                'subtitle_ar' => 'المبادئ الثابتة التي تقود كل خطوة نخطوها',
                'subtitle_en' => 'The enduring principles guiding every weave we curate',
                'configuration' => [
                    'vision_ar' => 'أن نكون الوجهة الأولى والمرجع الأوثق لعشاق الأقمشة الملكية الراقية في العالم العربي.',
                    'vision_en' => 'To be the preeminent destination and benchmark for royal menswear fabrics in the region.',
                    'mission_ar' => 'تزويد عملائنا بأفخر المنسوجات الطبيعية مباشرة من مصانعها العالمية مع تقديم استشارات تفصيل دقيقة واحترافية.',
                    'mission_en' => 'Supplying clients with elite natural fabrics direct from global mills accompanied by bespoke tailoring guidance.',
                    'values' => [
                        ['title_ar' => 'الأصالة المطلقة', 'title_en' => 'Absolute Authenticity', 'desc_ar' => 'خامات طبيعية 100% مع شهادات المنشأ الأصلية.'],
                        ['title_ar' => 'دقة الانتقاء', 'title_en' => 'Masterful Curation', 'desc_ar' => 'فحص دقيق لكثافة النسيج وثبات الألوان والملمس.'],
                        ['title_ar' => 'الخدمة الملكية', 'title_en' => 'Royal Service', 'desc_ar' => 'استشارات مخصصة لتحديد الأمتار والوزن المناسب.'],
                    ]
                ],
                'is_active' => true,
                'sort_order' => 4,
            ]);

            // 5. Why Choose Us / Value Pillars
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_why_us',
                'type' => PageSection::TYPE_WHY_CHOOSE_US,
                'title_ar' => 'لماذا يختار النخبة سلطان الأقمشة؟',
                'title_en' => 'Why Discerning Clients Choose Sultan',
                'subtitle_ar' => 'معايير صارمة تجعل من أقمشتنا خياراً لا ينافس',
                'subtitle_en' => 'Rigorous standards that distinguish our textile collection',
                'configuration' => [
                    'pillars' => [
                        ['title_ar' => 'ألياف طبيعية 100%', 'title_en' => '100% Natural Fibers', 'desc_ar' => 'قطن مصري ناعم، صوف إنجليزي فخم، وحرير ياباني خالص.'],
                        ['title_ar' => 'استيراد حصري مباشر', 'title_en' => 'Direct Heritage Mills', 'desc_ar' => 'شراكات وثيقة مع أشهر دور النسيج العالمية دون وسطاء.'],
                        ['title_ar' => 'استشارات الأمتار والتفصيل', 'title_en' => 'Bespoke Sizing Consultation', 'desc_ar' => 'توجيه دقيق لحساب الأمتار المناسبة لكل خياط دون أي هدر.'],
                        ['title_ar' => 'ضمان الجودة الملكي', 'title_en' => 'Royal Quality Guarantee', 'desc_ar' => 'ضمان كامل ضد التنميش أو تغير الألوان مع الاستخدام.'],
                    ]
                ],
                'is_active' => true,
                'sort_order' => 5,
            ]);

            // 6. Call To Action (WhatsApp)
            PageSection::create([
                'page_id' => $aboutPage->id,
                'section_key' => 'about_cta',
                'type' => PageSection::TYPE_CTA,
                'title_ar' => 'هل ترغب في استشارة خبير النسيج الخاص بنا؟',
                'title_en' => 'Would You Like to Consult Our Fabric Specialist?',
                'subtitle_ar' => 'تواصل معنا فورياً لتحديد الأمتار الدقيقة لقص ثوبك ومعاينة العينات',
                'subtitle_en' => 'Connect immediately to verify meterage and review swatch samples',
                'configuration' => [
                    'button_text_ar' => 'محادثة فورية عبر واتساب',
                    'button_text_en' => 'Chat on WhatsApp',
                    'show_phone' => true,
                ],
                'is_active' => true,
                'sort_order' => 6,
            ]);
        }
    }
}
