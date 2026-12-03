<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductFeature;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketResearchCatalogSeeder extends Seeder
{
    /**
     * Categories excluded because market research did not verify them as standalone product types:
     * - المصري: Requires clarification on commercial meaning.
     * - التفصيلي: Represents a made-to-measure tailoring service, not a standalone ready-made product.
     * - الكوتية: Requires clarification from business owner/supplier.
     */
    public const EXCLUDED_CATEGORIES = [
        'المصري',
        'التفصيلي',
        'الكوتية',
    ];

    public function run(): void
    {
        foreach ($this->catalogData() as $categoryNameAr => $products) {
            if (in_array($categoryNameAr, self::EXCLUDED_CATEGORIES, true)) {
                continue;
            }

            $category = Category::where('name_ar', $categoryNameAr)->first();
            if (! $category) {
                continue;
            }

            DB::transaction(function () use ($category, $products) {
                foreach ($products as $index => $item) {
                    $product = Product::updateOrCreate(
                        ['slug_en' => $item['slug_en']],
                        [
                            'category_id' => $category->id,
                            'name_ar' => $item['name_ar'],
                            'name_en' => $item['name_en'],
                            'slug_ar' => $item['slug_ar'],
                            'sku' => $item['sku'],
                            'short_description_ar' => $item['short_description_ar'],
                            'short_description_en' => $item['short_description_en'],
                            'description_ar' => $item['description_ar'],
                            'description_en' => $item['description_en'],
                            'price' => null,
                            'status' => 'published',
                            'is_featured' => false,
                            'sort_order' => 10 + $index,
                            'published_at' => now(),
                        ]
                    );

                    foreach ($item['features'] as $fIdx => $feature) {
                        ProductFeature::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'sort_order' => $fIdx + 1,
                            ],
                            [
                                'key_ar' => $feature['key_ar'],
                                'key_en' => $feature['key_en'],
                                'value_ar' => $feature['value_ar'],
                                'value_en' => $feature['value_en'],
                            ]
                        );
                    }
                }
            });
        }
    }

    /**
     * Verified market-research catalog grouped by existing Arabic category name.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function catalogData(): array
    {
        return [
            'الجلابية الصعيدي' => [
                [
                    'name_ar' => 'جلابية صعيدي بلدي كلفة',
                    'name_en' => "Sa'idi Baladi Galabiya (Kalfa Trim)",
                    'slug_ar' => 'saidi-baladi-galabiya-kalfa',
                    'slug_en' => 'saidi-baladi-galabiya-kalfa',
                    'sku' => 'SF-GLB-KLF-01',
                    'short_description_ar' => 'جلابية صعيدي بلدي بتفصيلة الكلفة التقليدية في الخياطة.',
                    'short_description_en' => "Traditional Sa'idi Baladi galabiya featuring classic Kalfa tailoring trim.",
                    'description_ar' => 'جلابية صعيدي بلدي مصممة وفق الطراز الصعيدي التقليدي مع تفصيلة الكلفة المعروفة في خياطة الجلابية البلدي، مناسبة للارتداء اليومي والمناسبات.',
                    'description_en' => "A traditional Upper Egyptian Sa'idi Baladi galabiya crafted with the documented Kalfa trim tailoring detail, suitable for daily wear and gatherings.",
                    'features' => [
                        ['key_ar' => 'نوع التصميم', 'key_en' => 'Design Type', 'value_ar' => 'بلدي صعيدي', 'value_en' => "Sa'idi Baladi"],
                        ['key_ar' => 'تفصيلة الخياطة', 'key_en' => 'Tailoring Detail', 'value_ar' => 'كلفة', 'value_en' => 'Kalfa Trim'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'جلابية رجالي', 'value_en' => "Men's Galabiya"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'تقليدي صعيدي', 'value_en' => "Traditional Sa'idi"],
                    ],
                ],
                [
                    'name_ar' => 'جلابية صعيدي بلدي سكة حديد',
                    'name_en' => "Sa'idi Baladi Galabiya (Sekka Hadid)",
                    'slug_ar' => 'saidi-baladi-galabiya-sekka-hadid',
                    'slug_en' => 'saidi-baladi-galabiya-sekka-hadid',
                    'sku' => 'SF-GLB-SKH-02',
                    'short_description_ar' => 'جلابية صعيدي بلدي بتفصيلة خياطة سكة حديد المميزة.',
                    'short_description_en' => "Sa'idi Baladi galabiya distinguished by the Sekka Hadid stitching detail.",
                    'description_ar' => 'جلابية صعيدي بلدي تتميز بغرزة وتفصيلة سكة حديد المعروفة في التفصيل الصعيدي الأصيل، مع الحفاظ على القَصّة البلدي المريحة.',
                    'description_en' => "A Sa'idi Baladi galabiya featuring the traditional Sekka Hadid tailoring detail while maintaining the classic comfortable Baladi cut.",
                    'features' => [
                        ['key_ar' => 'نوع التصميم', 'key_en' => 'Design Type', 'value_ar' => 'بلدي صعيدي', 'value_en' => "Sa'idi Baladi"],
                        ['key_ar' => 'تفصيلة الخياطة', 'key_en' => 'Tailoring Detail', 'value_ar' => 'سكة حديد', 'value_en' => 'Sekka Hadid Stitching'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'جلابية رجالي', 'value_en' => "Men's Galabiya"],
                        ['key_ar' => 'الاستخدام', 'key_en' => 'Usage', 'value_ar' => 'يومي ومناسبات', 'value_en' => 'Daily & Occasions'],
                    ],
                ],
            ],

            'الشال الصعيدي' => [
                [
                    'name_ar' => 'الشال الصعيدي الشاهي',
                    'name_en' => "Sa'idi Shahi Shawl",
                    'slug_ar' => 'saidi-shahi-shawl',
                    'slug_en' => 'saidi-shahi-shawl',
                    'sku' => 'SF-SHL-SHH-01',
                    'short_description_ar' => 'شال صعيدي من فئة الشاهي المتداولة في السوق الصعيدي.',
                    'short_description_en' => "Traditional Upper Egyptian shawl classified under the documented Shahi style.",
                    'description_ar' => 'الشال الصعيدي الشاهي هو أحد أنواع الشال الصعيدي المعروفة والمتميزة عن الشال العادي واللاسة والكشميري في الاستخدام والطابع التقليدي.',
                    'description_en' => "The Sa'idi Shahi shawl is a distinct documented Upper Egyptian shawl type, differentiated in the local market from Al-Adi, Lassa, and Kashmiri shawls.",
                    'features' => [
                        ['key_ar' => 'نوع الشال', 'key_en' => 'Shawl Type', 'value_ar' => 'الشاهي', 'value_en' => 'Shahi'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'شال رجالي صعيدي', 'value_en' => "Sa'idi Men's Shawl"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'تراثي صعيدي', 'value_en' => 'Upper Egyptian Heritage'],
                    ],
                ],
                [
                    'name_ar' => 'الشال الصعيدي اللاسة',
                    'name_en' => "Sa'idi Lassa Shawl",
                    'slug_ar' => 'saidi-lassa-shawl',
                    'slug_en' => 'saidi-lassa-shawl',
                    'sku' => 'SF-SHL-LAS-02',
                    'short_description_ar' => 'شال اللاسة الصعيدي المعروف لتغطية الرأس والكتف.',
                    'short_description_en' => "Documented Sa'idi Lassa shawl worn as a traditional head and shoulder wrap.",
                    'description_ar' => 'الشال اللاسة من الأنواع المتعارف عليها في فئة الشال الصعيدي، ويُعد خياراً مستقلاً بطابعه التقليدي عن الشال الصوف والشاهي.',
                    'description_en' => "The Lassa shawl is an established category within Upper Egyptian men's shawls, distinct from wool and Shahi shawl types.",
                    'features' => [
                        ['key_ar' => 'نوع الشال', 'key_en' => 'Shawl Type', 'value_ar' => 'اللاسة', 'value_en' => 'Lassa'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'شال رجالي صعيدي', 'value_en' => "Sa'idi Men's Shawl"],
                        ['key_ar' => 'الاستخدام', 'key_en' => 'Usage', 'value_ar' => 'تغطية الرأس والكتف', 'value_en' => 'Head & Shoulder Wrap'],
                    ],
                ],
            ],

            'الدشداش' => [
                [
                    'name_ar' => 'دشداشة كويتية سحاب',
                    'name_en' => 'Kuwaiti Dishdasha (Zip Closure)',
                    'slug_ar' => 'kuwaiti-dishdasha-zip',
                    'slug_en' => 'kuwaiti-dishdasha-zip',
                    'sku' => 'SF-DSH-KWZ-01',
                    'short_description_ar' => 'دشداشة على الطراز الكويتي مزودة بإغلاق سحاب أمامي.',
                    'short_description_en' => 'Kuwaiti-style dishdasha featuring a front zip closure.',
                    'description_ar' => 'دشداشة كويتية تجمع بين الطراز الكويتي الكلاسيكي وتفصيلة الإغلاق بالسحاب الأمامي لسهولة الارتداء والاستخدام اليومي.',
                    'description_en' => 'A Kuwaiti-style men’s dishdasha combining classic Kuwaiti tailoring lines with a practical front zip closure.',
                    'features' => [
                        ['key_ar' => 'الطراز الإقليمي', 'key_en' => 'Regional Style', 'value_ar' => 'كويتي', 'value_en' => 'Kuwaiti'],
                        ['key_ar' => 'نوع الإغلاق', 'key_en' => 'Closure Type', 'value_ar' => 'سحاب', 'value_en' => 'Zip Closure'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'دشداشة رجالي', 'value_en' => "Men's Dishdasha"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'خليجي كلاسيكي', 'value_en' => 'Classic Gulf'],
                    ],
                ],
                [
                    'name_ar' => 'دشداشة قطرية بياقة قميص',
                    'name_en' => 'Qatari Dishdasha (Shirt Collar)',
                    'slug_ar' => 'qatari-dishdasha-shirt-collar',
                    'slug_en' => 'qatari-dishdasha-shirt-collar',
                    'sku' => 'SF-DSH-QTC-02',
                    'short_description_ar' => 'دشداشة على الطراز القطري بتصميم ياقة قميص.',
                    'short_description_en' => 'Qatari-style dishdasha tailored with a classic shirt collar.',
                    'description_ar' => 'دشداشة قطرية مصممة بياقة قميص مرتبة تمنح مظهراً رسمياً متناسقاً وفق الأسلوب القطري المتعارف عليه.',
                    'description_en' => 'A Qatari-style dishdasha designed with a structured shirt collar for a clean, formal Gulf appearance.',
                    'features' => [
                        ['key_ar' => 'الطراز الإقليمي', 'key_en' => 'Regional Style', 'value_ar' => 'قطري', 'value_en' => 'Qatari'],
                        ['key_ar' => 'نوع الياقة', 'key_en' => 'Collar Type', 'value_ar' => 'ياقة قميص', 'value_en' => 'Shirt Collar'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'دشداشة رجالي', 'value_en' => "Men's Dishdasha"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'خليجي رسمي', 'value_en' => 'Formal Gulf'],
                    ],
                ],
            ],

            'الأفرنجي' => [
                [
                    'name_ar' => 'جلابية إفرنجي نصف ياقة',
                    'name_en' => 'Ifranji Cut Galabiya (Half Collar)',
                    'slug_ar' => 'ifranji-galabiya-half-collar',
                    'slug_en' => 'ifranji-galabiya-half-collar',
                    'sku' => 'SF-IFR-HCL-01',
                    'short_description_ar' => 'جلابية بقَصّة الأفرنجي مع تصميم نصف ياقة.',
                    'short_description_en' => 'Men’s galabiya in the Ifranji cut styled with a half collar.',
                    'description_ar' => 'جلابية تعتمد على قَصّة الأفرنجي المميزة بنصف ياقة، وهي تصنيف تصميمي للجلابية يجمع بين البساطة والانسيابية في الاستخدام اليومي.',
                    'description_en' => 'A galabiya tailored in the documented Ifranji cut with a half collar, offering a clean, practical silhouette for everyday wear.',
                    'features' => [
                        ['key_ar' => 'نوع القَصّة', 'key_en' => 'Cut Style', 'value_ar' => 'إفرنجي', 'value_en' => 'Ifranji Cut'],
                        ['key_ar' => 'نوع الياقة', 'key_en' => 'Collar Type', 'value_ar' => 'نصف ياقة', 'value_en' => 'Half Collar'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'جلابية رجالي', 'value_en' => "Men's Galabiya"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'عملي حديث', 'value_en' => 'Modern Practical'],
                    ],
                ],
                [
                    'name_ar' => 'جلابية إفرنجي بياقة كاملة',
                    'name_en' => 'Ifranji Cut Galabiya (Full Collar)',
                    'slug_ar' => 'ifranji-galabiya-full-collar',
                    'slug_en' => 'ifranji-galabiya-full-collar',
                    'sku' => 'SF-IFR-FCL-02',
                    'short_description_ar' => 'جلابية بقَصّة الأفرنجي مع ياقة كاملة مرتبة.',
                    'short_description_en' => 'Men’s galabiya in the Ifranji cut featuring a full collar.',
                    'description_ar' => 'جلابية بقَصّة الأفرنجي مزودة بياقة كاملة تمنح إطلالة رسمية أنيقة ومناسبة للقاءات والمناسبات المختلفة.',
                    'description_en' => 'An Ifranji-cut men’s galabiya finished with a full collar for a structured, formal-ready appearance.',
                    'features' => [
                        ['key_ar' => 'نوع القَصّة', 'key_en' => 'Cut Style', 'value_ar' => 'إفرنجي', 'value_en' => 'Ifranji Cut'],
                        ['key_ar' => 'نوع الياقة', 'key_en' => 'Collar Type', 'value_ar' => 'ياقة كاملة', 'value_en' => 'Full Collar'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'جلابية رجالي', 'value_en' => "Men's Galabiya"],
                        ['key_ar' => 'الاستخدام', 'key_en' => 'Usage', 'value_ar' => 'رسمي ويومي', 'value_en' => 'Formal & Daily'],
                    ],
                ],
            ],

            'الشبشب' => [
                [
                    'name_ar' => 'شبشب رجالي سلايد',
                    'name_en' => "Men's Slide Slipper",
                    'slug_ar' => 'mens-slide-slipper',
                    'slug_en' => 'mens-slide-slipper',
                    'sku' => 'SF-SLP-SLD-01',
                    'short_description_ar' => 'شبشب رجالي بتصميم سلايد عملي للاستخدام اليومي.',
                    'short_description_en' => "Men's slide-style slipper designed for practical everyday wear.",
                    'description_ar' => 'شبشب رجالي بتصميم سلايد مفتوح من الأمام يسهل ارتداؤه وخلعه، مناسب للاستخدام اليومي المتنوع.',
                    'description_en' => "A men's open-toe slide slipper offering easy slip-on convenience for everyday use.",
                    'features' => [
                        ['key_ar' => 'نوع التصميم', 'key_en' => 'Design Type', 'value_ar' => 'سلايد', 'value_en' => 'Slide'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'شبشب رجالي', 'value_en' => "Men's Slipper"],
                        ['key_ar' => 'الاستخدام', 'key_en' => 'Usage', 'value_ar' => 'يومي', 'value_en' => 'Daily Wear'],
                    ],
                ],
                [
                    'name_ar' => 'شبشب رجالي نعل طبي',
                    'name_en' => "Men's Orthopedic Sole Slipper",
                    'slug_ar' => 'mens-orthopedic-sole-slipper',
                    'slug_en' => 'mens-orthopedic-sole-slipper',
                    'sku' => 'SF-SLP-ORT-02',
                    'short_description_ar' => 'شبشب رجالي مزود بنعل طبي مريح للقدم.',
                    'short_description_en' => "Men's slipper built with an orthopedic sole for supportive comfort.",
                    'description_ar' => 'شبشب رجالي مصمم بنعل طبي يركز على راحة القدم أثناء المشي والوقوف لفترات طويلة.',
                    'description_en' => "A men's slipper featuring an orthopedic sole tailored for everyday walking comfort.",
                    'features' => [
                        ['key_ar' => 'نوع النعل', 'key_en' => 'Sole Type', 'value_ar' => 'نعل طبي', 'value_en' => 'Orthopedic Sole'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'شبشب رجالي', 'value_en' => "Men's Slipper"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'مريح', 'value_en' => 'Comfort-Focused'],
                    ],
                ],
            ],

            'السعودي' => [
                [
                    'name_ar' => 'ثوب سعودي كلاسيك',
                    'name_en' => 'Classic Saudi Thobe',
                    'slug_ar' => 'saudi-thobe-classic',
                    'slug_en' => 'saudi-thobe-classic',
                    'sku' => 'SF-THB-CLS-01',
                    'short_description_ar' => 'ثوب سعودي بتصميم كلاسيكي أصيل ومظهر متوازن.',
                    'short_description_en' => 'A classic Saudi thobe tailored with traditional balanced proportions.',
                    'description_ar' => 'ثوب سعودي كلاسيك يعتمد على القَصّة السعودية التقليدية النظيفة والمناسبة للاستخدام اليومي والمناسبات الرسمية.',
                    'description_en' => 'A classic Saudi thobe crafted with traditional Saudi tailoring lines, suitable for both daily wear and formal occasions.',
                    'features' => [
                        ['key_ar' => 'الطراز الإقليمي', 'key_en' => 'Regional Style', 'value_ar' => 'سعودي', 'value_en' => 'Saudi'],
                        ['key_ar' => 'نوع التصميم', 'key_en' => 'Design Type', 'value_ar' => 'كلاسيك', 'value_en' => 'Classic'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'ثوب رجالي', 'value_en' => "Men's Thobe"],
                        ['key_ar' => 'الاستخدام', 'key_en' => 'Usage', 'value_ar' => 'يومي ومناسبات', 'value_en' => 'Daily & Occasions'],
                    ],
                ],
                [
                    'name_ar' => 'ثوب سعودي بياقة دائرية',
                    'name_en' => 'Saudi Thobe (Round Collar)',
                    'slug_ar' => 'saudi-thobe-round-collar',
                    'slug_en' => 'saudi-thobe-round-collar',
                    'sku' => 'SF-THB-RND-02',
                    'short_description_ar' => 'ثوب سعودي بتصميم ياقة دائرية تقليدية.',
                    'short_description_en' => 'Saudi thobe featuring a traditional round collar.',
                    'description_ar' => 'ثوب سعودي مصمم بياقة دائرية مرتبة تعكس الطابع السعودي التقليدي البسيط والأنيق.',
                    'description_en' => 'A Saudi thobe finished with a traditional round collar for an understated, authentic Saudi look.',
                    'features' => [
                        ['key_ar' => 'الطراز الإقليمي', 'key_en' => 'Regional Style', 'value_ar' => 'سعودي', 'value_en' => 'Saudi'],
                        ['key_ar' => 'نوع الياقة', 'key_en' => 'Collar Type', 'value_ar' => 'ياقة دائرية', 'value_en' => 'Round Collar'],
                        ['key_ar' => 'نوع المنتج', 'key_en' => 'Product Type', 'value_ar' => 'ثوب رجالي', 'value_en' => "Men's Thobe"],
                        ['key_ar' => 'الطابع', 'key_en' => 'Style', 'value_ar' => 'تقليدي سعودي', 'value_en' => 'Traditional Saudi'],
                    ],
                ],
            ],
        ];
    }
}
