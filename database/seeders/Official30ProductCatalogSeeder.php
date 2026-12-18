<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\ZodiacSign;

class Official30ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = $this->getCatalogData();

        /*
         * Safety checks are intentionally performed before any database writes.
         * This seeder is additive: it never truncates or deletes production data.
         */
        if (count($catalog) !== 30) {
            throw new \RuntimeException(
                'Expected exactly 30 catalog records; found '.count($catalog).'. No data was changed.'
            );
        }

        $requiredCategoryNames = [];
        $requiredZodiacNames = [];
        $requiredImagePaths = [];
        $seenSkus = [];
        $seenSlugs = [];

        foreach ($catalog as $item) {
            foreach (['name', 'name_hindi', 'slug', 'sku', 'price', 'sale_price', 'categories', 'specs'] as $requiredKey) {
                if (!array_key_exists($requiredKey, $item)) {
                    throw new \RuntimeException(
                        "Catalog record is missing required key [{$requiredKey}]. No data was changed."
                    );
                }
            }

            if (isset($seenSkus[$item['sku']])) {
                throw new \RuntimeException("Duplicate catalog SKU [{$item['sku']}]. No data was changed.");
            }

            if (isset($seenSlugs[$item['slug']])) {
                throw new \RuntimeException("Duplicate catalog slug [{$item['slug']}]. No data was changed.");
            }

            $seenSkus[$item['sku']] = true;
            $seenSlugs[$item['slug']] = true;

            foreach ($item['categories'] as $categoryName) {
                $requiredCategoryNames[$categoryName] = $categoryName;
            }

            if (!empty($item['zodiac_sign'])) {
                $requiredZodiacNames[$item['zodiac_sign']] = $item['zodiac_sign'];
            }

            $requiredImagePaths[] = "images/products/{$item['slug']}-portfolio.jpg";
            $requiredImagePaths[] = "images/products/{$item['slug']}-original.jpg";
        }

        $missingImages = [];
        foreach ($requiredImagePaths as $relativePath) {
            if (!is_file(public_path($relativePath))) {
                $missingImages[] = $relativePath;
            }
        }

        if ($missingImages !== []) {
            throw new \RuntimeException(
                "Seeder stopped: ".count($missingImages)." required product image(s) are missing from public/. ".
                "No database data was changed. Missing files:\n- ".implode("\n- ", $missingImages)
            );
        }

        $categoriesByName = Category::query()
            ->whereIn('name', array_values($requiredCategoryNames))
            ->get()
            ->keyBy('name');

        $missingCategories = array_values(array_diff(
            array_values($requiredCategoryNames),
            $categoriesByName->keys()->all()
        ));

        if ($missingCategories !== []) {
            throw new \RuntimeException(
                'Seeder stopped because these categories do not exist: '.
                implode(', ', $missingCategories).
                '. Create/verify the categories separately, then rerun. No database data was changed.'
            );
        }

        $zodiacSignsByName = ZodiacSign::query()
            ->whereIn('name', array_values($requiredZodiacNames))
            ->get()
            ->keyBy('name');

        $missingZodiacSigns = array_values(array_diff(
            array_values($requiredZodiacNames),
            $zodiacSignsByName->keys()->all()
        ));

        if ($missingZodiacSigns !== []) {
            throw new \RuntimeException(
                'Seeder stopped because these zodiac signs do not exist: '.
                implode(', ', $missingZodiacSigns).
                '. Create/verify the zodiac signs separately, then rerun. No database data was changed.'
            );
        }

        DB::transaction(function () use ($catalog, $categoriesByName, $zodiacSignsByName): void {
            $createdProducts = 0;
            $existingProducts = 0;
            $createdImages = 0;
            $createdSpecifications = 0;
            $createdVariants = 0;

            foreach ($catalog as $item) {
                $productBySku = Product::query()->where('sku', $item['sku'])->first();
                $productBySlug = Product::query()->where('slug', $item['slug'])->first();

                if ($productBySku && $productBySlug && $productBySku->id !== $productBySlug->id) {
                    throw new \RuntimeException(
                        "SKU [{$item['sku']}] and slug [{$item['slug']}] belong to different products."
                    );
                }

                if ($productBySku && $productBySku->slug !== $item['slug']) {
                    throw new \RuntimeException(
                        "SKU [{$item['sku']}] already exists with a different slug [{$productBySku->slug}]."
                    );
                }

                if ($productBySlug && $productBySlug->sku !== $item['sku']) {
                    throw new \RuntimeException(
                        "Slug [{$item['slug']}] already exists with a different SKU."
                    );
                }

                $product = $productBySku ?: $productBySlug;

                if (!$product) {
                    $descriptionHtml = <<<HTML
<div class="product-editorial-content">
    <div class="editorial-lang-section" style="margin-bottom: 24px;">
        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.45rem; color: #141414; margin-bottom: 8px;">Sacred Essence & Craftsmanship</h3>
        <p style="font-size: 0.95rem; line-height: 1.7; color: #44403C; margin-bottom: 12px;">
            {$item['english_article']}
        </p>
    </div>
    <div class="editorial-lang-section" style="background: #FFFDF9; border-left: 3px solid #D4AF37; padding: 16px 20px; border-radius: 4px; margin-bottom: 24px;">
        <h4 style="font-size: 1.15rem; color: #8A6D1C; font-weight: 700; margin-bottom: 6px;">आध्यात्मिक महत्व एवं विवरण (Hindi Editorial)</h4>
        <p style="font-size: 0.95rem; line-height: 1.7; color: #292524; margin: 0;">
            {$item['hindi_article']}
        </p>
    </div>
    <div style="background: #FAF7F2; padding: 14px 18px; border-radius: 4px; border: 1px solid #EAE0CE;">
        <div style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: #8A6D1C; font-weight: 700; margin-bottom: 4px;">KEY COMPONENTS / प्रमुख हिस्से</div>
        <div style="font-size: 0.92rem; color: #1C1917; font-weight: 600;">{$item['components']}</div>
    </div>
</div>
HTML;

            // Care guide
            $careGuide = $item['care_guide'] ?? "पहनने से पहले फिट जाँचें और उपयोग के बाद मुलायम कपड़े से साफ करके अलग रखें। Store separately in a soft pouch away from water and harsh chemicals.";

            $product = Product::create([
                'id' => $item['id'],
                'name' => $item['name'],
                'name_hindi' => $item['name_hindi'],
                'slug' => $item['slug'],
                'sku' => $item['sku'],
                'subtitle' => $item['subtitle'],
                'short_description' => $item['short_desc'],
                'description' => $descriptionHtml,
                'price_type' => 'fixed',
                'price' => $item['price'],
                'sale_price' => $item['sale_price'],
                'stock' => 50,
                'stock_status' => 'in_stock',
                'is_featured' => $item['is_featured'] ?? false,
                'is_active' => true,
                'is_combo' => false,
                'care_guide' => $careGuide,
                'delivery_returns' => "Delivered with authenticity certificate in secure tamper-evident packaging. Insured delivery across India within 5-7 business days. Returns: ₹100/- Delivery Charge + ₹50 Admin Cost applicable. Return conditions applied as per DIVINGEMS Policy.",
                'meta_title' => "{$item['name']} ({$item['name_hindi']}) | DIVINGEMS",
                'meta_description' => "Shop 100% authentic {$item['name']} ({$item['name_hindi']}) with laboratory identification report. Certified spiritual gemstone jewellery at DIVINGEMS.",
            ]);

            // 1. Primary Portfolio Studio Visualisation Image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => "images/products/{$item['slug']}-portfolio.jpg",
                'alt_text' => "{$item['name']} - Studio Visualisation & Portfolio Card",
                'is_primary' => true,
                'display_order' => 1,
            ]);

            // 2. Original Raw Photograph with Lab Test Card
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => "images/products/{$item['slug']}-original.jpg",
                'alt_text' => "{$item['name']} - Original Photograph with Cambay Gemmological Lab Tested Certificate",
                'is_primary' => false,
                'display_order' => 2,
            ]);

            // 3. Insert Product Specifications
            $specOrder = 1;
            foreach ($item['specs'] as $key => $val) {
                if ($val !== null && $val !== '') {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'spec_key' => $key,
                        'spec_value' => $val,
                        'display_order' => $specOrder++,
                    ]);

                    $createdProducts++;
                } else {
                    // Never overwrite a product that may already have been edited by the business.
                    $existingProducts++;
                }

                // Add only missing images. Existing image records and primary-image choices are preserved.
                $imageDefinitions = [
                    [
                        'path' => "images/products/{$item['slug']}-portfolio.jpg",
                        'alt' => "{$item['name']} - Studio Visualisation & Portfolio Card",
                        'primary' => true,
                        'order' => 1,
                    ],
                    [
                        'path' => "images/products/{$item['slug']}-original.jpg",
                        'alt' => "{$item['name']} - Original Photograph with Cambay Gemmological Lab Tested Certificate",
                        'primary' => false,
                        'order' => 2,
                    ],
                ];

                foreach ($imageDefinitions as $image) {
                    $imageExists = ProductImage::query()
                        ->where('product_id', $product->id)
                        ->where('image_path', $image['path'])
                        ->exists();

                    if (!$imageExists) {
                        ProductImage::query()->create([
                            'product_id' => $product->id,
                            'image_path' => $image['path'],
                            'alt_text' => $image['alt'],
                            'is_primary' => $image['primary'],
                            'display_order' => $image['order'],
                        ]);
                        $createdImages++;
                    }
                }

                // Add only missing specifications; do not replace manually edited values.
                $specOrder = 1;
                foreach ($item['specs'] as $key => $value) {
                    if ($value !== null && $value !== '') {
                        $specExists = ProductSpecification::query()
                            ->where('product_id', $product->id)
                            ->where('spec_key', $key)
                            ->exists();

                        if (!$specExists) {
                            ProductSpecification::query()->create([
                                'product_id' => $product->id,
                                'spec_key' => $key,
                                'spec_value' => $value,
                                'display_order' => $specOrder,
                            ]);
                            $createdSpecifications++;
                        }
                    }

                    $specOrder++;
                }

                // Attach missing category links without detaching existing category links.
                $categoryIds = [];
                foreach ($item['categories'] as $categoryName) {
                    $categoryIds[] = $categoriesByName->get($categoryName)->id;
                }

                if ($categoryIds !== []) {
                    $product->categories()->syncWithoutDetaching($categoryIds);
                }

                // Attach the zodiac only when the catalog record specifies one.
                if (!empty($item['zodiac_sign'])) {
                    $zodiacId = $zodiacSignsByName->get($item['zodiac_sign'])->id;
                    $product->zodiacSigns()->syncWithoutDetaching([$zodiacId]);
                }

                // Create standard variants only when their SKU is not already present.
                $isBracelet = str_contains(strtolower($item['name']), 'bracelet')
                    || str_contains(strtolower($item['name']), 'watch');

                $variantDefinitions = $isBracelet
                    ? [
                        ['name' => 'Standard Fit', 'size' => '7.0 - 7.5 in', 'suffix' => 'STD', 'stock' => 25, 'order' => 1],
                        ['name' => 'Custom Snug Fit', 'size' => '6.5 in', 'suffix' => 'SNG', 'stock' => 15, 'order' => 2],
                        ['name' => 'Relaxed Fit', 'size' => '8.0 in', 'suffix' => 'RLX', 'stock' => 10, 'order' => 3],
                    ]
                    : [
                        ['name' => 'Authentic Standard Edition', 'size' => 'Standard', 'suffix' => 'STD', 'stock' => 50, 'order' => 1],
                    ];

                foreach ($variantDefinitions as $variant) {
                    $variantSku = "{$item['sku']}-{$variant['suffix']}";
                    $existingVariant = ProductVariant::query()->where('sku', $variantSku)->first();

                    if ($existingVariant && (int) $existingVariant->product_id !== (int) $product->id) {
                        throw new \RuntimeException(
                            "Variant SKU [{$variantSku}] is already assigned to another product."
                        );
                    }

                    if (!$existingVariant) {
                        ProductVariant::query()->create([
                            'product_id' => $product->id,
                            'name' => $variant['name'],
                            'size' => $variant['size'],
                            'sku' => $variantSku,
                            'price' => $item['sale_price'] ?: $item['price'],
                            'stock' => $variant['stock'],
                            'is_active' => true,
                            'display_order' => $variant['order'],
                        ]);
                        $createdVariants++;
                    }
                }
            }

            $this->command?->info(
                'Official catalog seeder completed. '.
                "New products: {$createdProducts}; existing products preserved: {$existingProducts}; ".
                "new images: {$createdImages}; new specifications: {$createdSpecifications}; ".
                "new variants: {$createdVariants}."
            );
        });
    }

    private function getCatalogData()
    {
        return [
            // 01. Natural Rose Quartz Bracelet
            [
                'id' => 1,
                'name' => 'Natural Rose Quartz Bracelet',
                'name_hindi' => 'रोज़ क्वार्ट्ज़ ब्रेसलेट',
                'slug' => 'natural-rose-quartz-bracelet',
                'sku' => 'DG-RQ-01',
                'subtitle' => 'गुलाबी गोल मोतियों का घेरा · Pink Round-Bead Loop · GEMS · JEWELS · DIVINE',
                'short_desc' => 'हल्के गुलाबी रंग और 8.00 मिमी गोल, पॉलिश किए हुए मोतियों वाला यह प्राकृतिक रोज़ क्वार्ट्ज़ ब्रेसलेट सादगी और प्रेम ऊर्जा का प्रतीक है। Soft pink tones and 8.00 mm polished round beads make this authentic Rose Quartz bracelet an appealing choice for daily mindfulness and elegance.',
                'english_article' => 'Soft pink tones and polished round beads make this bracelet an appealing choice for those who enjoy simple jewellery. Its single-colour design can complement traditional clothing while adding a gentle touch to everyday outfits. The supplied photograph shows a complete bead loop without an additional pendant. When choosing it as a gift, consider the recipient\'s colour preferences and preferred fit. Check the bracelet\'s size before wearing, then wipe it with a soft cloth after use and store it separately.',
                'hindi_article' => 'हल्के गुलाबी रंग और गोल, पॉलिश किए हुए मोतियों वाला यह ब्रेसलेट सादगी पसंद करने वालों के लिए आकर्षक विकल्प है। इसकी एकरंगी बनावट पारंपरिक पोशाक के साथ भी सहज लगती है और रोज़मर्रा के परिधान में भी कोमल रंग जोड़ती है। तस्वीर में बिना किसी अतिरिक्त पेंडेंट वाला मोतियों का पूरा घेरा दिखाई देता है। किसी प्रियजन के लिए उपहार चुनते समय इसका रंग और पहनने वाले की पसंद ध्यान में रखी जा सकती है। पहनने से पहले फिट जाँचें और उपयोग के बाद मुलायम कपड़े से साफ करके अलग रखें।',
                'components' => 'गुलाबी गोल मोतियों का घेरा; अलग पेंडेंट नहीं / Pink round-bead loop; no separate pendant',
                'care_guide' => 'पहनने से पहले फिट जाँचें और उपयोग के बाद मुलायम कपड़े से साफ करके अलग रखें। Check the bracelet\'s size before wearing, then wipe it with a soft cloth after use and store it separately.',
                'price' => 1499,
                'sale_price' => 999,
                'is_featured' => true,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals', 'Healing Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गुलाबी गोल मोतियों का घेरा; अलग पेंडेंट नहीं / Pink round-bead loop; no separate pendant',
                    'Colour / रंग' => 'गुलाबी / Pink',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '92.00 कैरेट / 92.00 cts',
                    'Name on Card / कार्ड में नाम' => 'ROSE QUARTZ',
                    'R.I. / अपवर्तनांक' => '1.540–1.550',
                    'S.G. / विशिष्ट गुरुत्व' => '2.65',
                    'Hardness / कठोरता' => '7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 02. Mulank 9 Crystal Bracelet
            [
                'id' => 2,
                'name' => 'Mulank 9 Crystal Bracelet',
                'name_hindi' => 'मूलांक 9 क्रिस्टल ब्रेसलेट',
                'slug' => 'mulank-9-crystal-bracelet',
                'sku' => 'DG-M9-02',
                'subtitle' => 'रंगों के समूह, सुनहरे स्पेसर, अंक 9 वाला काला केंद्र · Grouped Colours, Gold-Tone Spacers, Black Number-9 Centre',
                'short_desc' => 'मूलांक 9 के जातकों और मंगल ग्रह की ऊर्जा के लिए विशेष रूप से निर्मित मिश्रित प्राकृतिक क्रिस्टल ब्रेसलेट। Special mixed natural crystal bracelet designed with gold-tone spacers and black cylindrical number 9 centre.',
                'english_article' => 'This bracelet combines pale green, deep green, golden and brown bead tones. A black cylindrical centre bead bearing the golden number 9 gives the design its identity. Round gold-tone spacers separate the colour groups and create an orderly arrangement. Those who enjoy number-themed jewellery can choose it as an expression of personal preference. The mixed colours offer styling possibilities with both light and dark clothing. Slip it onto the wrist carefully and avoid overstretching the cord.',
                'hindi_article' => 'इस ब्रेसलेट में हल्के हरे, गहरे हरे, सुनहरे और भूरे रंग के मोतियों का संयोजन दिखाई देता है। बीच का काला बेलनाकार मोती सुनहरे अंक 9 के कारण अलग पहचान बनाता है। सुनहरे रंग के गोल स्पेसर विभिन्न रंगों के समूहों को व्यवस्थित रूप देते हैं। अंक-आधारित आभूषण पसंद करने वाले इसे अपनी व्यक्तिगत पसंद के अनुसार चुन सकते हैं। यह डिजाइन हल्के और गहरे, दोनों प्रकार के परिधानों के साथ पहना जा सकता है। मोतियों की डोरी को खींचकर पहनने के बजाय सावधानी से कलाई पर चढ़ाएँ।',
                'components' => 'रंगों के समूह, सुनहरे स्पेसर, अंक 9 वाला काला केंद्र / Grouped colours, gold-tone spacers, black number-9 centre',
                'care_guide' => 'मोतियों की डोरी को खींचकर पहनने के बजाय सावधानी से कलाई पर चढ़ाएँ। Slip onto the wrist carefully and avoid overstretching the cord.',
                'price' => 1699,
                'sale_price' => 1199,
                'is_featured' => true,
                'categories' => ['Beaded Bracelets & Crystals', 'Healing Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'रंगों के समूह, सुनहरे स्पेसर, अंक 9 वाला काला केंद्र / Grouped colours, gold-tone spacers, black number-9 centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '111.00 कैरेट / 111.00 cts',
                    'Name on Card / कार्ड में नाम' => 'MULANK 9 CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 03. Mulank 6 Crystal Bracelet
            [
                'id' => 3,
                'name' => 'Mulank 6 Crystal Bracelet',
                'name_hindi' => 'मूलांक 6 क्रिस्टल ब्रेसलेट',
                'slug' => 'mulank-6-crystal-bracelet',
                'sku' => 'DG-M6-03',
                'subtitle' => 'मिश्रित मोती, सुनहरे स्पेसर और मूलांक 6 केंद्र · Mixed Beads, Gold-Tone Spacers & Mulank 6 Centre',
                'short_desc' => 'शुक्र ग्रह और मूलांक 6 के जातकों के लिए सौन्दर्य, आकर्षण और सामंजस्य बढ़ाने वाला प्राकृतिक मल्टी-क्रिस्टल ब्रेसलेट। A refined blend of mixed polished crystal beads and gold-tone spacers with an embossed black number 6 centre.',
                'english_article' => 'The Mulank 6 design brings together mixed-colour beads, a black centre bead and gold-tone spacers. Green, yellow and brown shades give the bracelet a balanced appearance despite its varied palette. The supplied identification card names it Mulank 6; the centre bead\'s orientation can change how the number appears in a photograph. Consider its design and wrist fit when choosing it. Store the bracelet in a separate pouch after wearing to reduce rubbing against other jewellery.',
                'hindi_article' => 'मूलांक 6 डिजाइन में अलग-अलग रंगों के मोतियों के साथ काला केंद्र मोती और सुनहरे रंग के स्पेसर हैं। हरे, पीले और भूरे शेड इसे बहुरंगी होने के बावजूद संतुलित रूप देते हैं। इसका नाम दिए गए पहचान कार्ड में मूलांक 6 के रूप में दर्ज है; केंद्र मोती की दिशा बदलने से अंक का रूप अलग दिखाई दे सकता है। इसे चुनते समय डिजाइन और कलाई के फिट को प्राथमिकता दें। पहनने के बाद अलग पाउच में रखें, जिससे दूसरे आभूषणों के साथ रगड़ कम हो।',
                'components' => 'मिश्रित मोती, सुनहरे स्पेसर और मूलांक 6 केंद्र / Mixed beads, gold-tone spacers and Mulank 6 centre',
                'care_guide' => 'पहनने के बाद अलग पाउच में रखें, जिससे दूसरे आभूषणों के साथ रगड़ कम हो। Store in a separate pouch after wearing to reduce rubbing against other jewellery.',
                'price' => 1699,
                'sale_price' => 1199,
                'is_featured' => false,
                'categories' => ['Beaded Bracelets & Crystals', 'Healing Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'मिश्रित मोती, सुनहरे स्पेसर और मूलांक 6 केंद्र / Mixed beads, gold-tone spacers and Mulank 6 centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '110.00 कैरेट / 110.00 cts',
                    'Name on Card / कार्ड में नाम' => 'MULANK 6 CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 04. Dhan Yog Gold-Tone Link Bracelet
            [
                'id' => 4,
                'name' => 'Dhan Yog Gold-Tone Link Bracelet',
                'name_hindi' => 'धन योग गोल्ड-टोन लिंक ब्रेसलेट',
                'slug' => 'dhan-yog-gold-tone-link-bracelet',
                'sku' => 'DG-DYG-04',
                'subtitle' => 'गोल्ड-टोन लिंक, रंगीन इंसर्ट और क्लैस्प · Gold-Tone Links, Coloured Inserts & Clasp',
                'short_desc' => 'धन योग समृद्धि, आकर्षण और वित्तीय वृद्धि के लिए विशेष सोने जैसे चमकदार लिंक और प्राकृतिक रत्नों वाला ब्रेसलेट। A refined link bracelet with a harmonious mix of natural stones, crafted in an elegant gold-tone design.',
                'english_article' => 'Gold-tone links and differently coloured stone inserts distinguish this design from a conventional strung-bead bracelet. Its elongated linked structure and clasp are visible in the supplied photograph. Light, dark and yellow inserts create a decorative contrast with the golden finish. It can be considered for formal clothing or festive outfits. Gold-tone describes the visible colour and does not establish gold purity. Check that the clasp is securely closed and protect the finish from rough surfaces.',
                'hindi_article' => 'गोल्ड-टोन लिंक और अलग-अलग रंग के स्टोन इंसर्ट इस ब्रेसलेट को सामान्य मोतियों वाले ब्रेसलेट से अलग बनाते हैं। इसकी लंबी, जुड़ी हुई संरचना और क्लैस्प तस्वीर में स्पष्ट हैं। हल्के, गहरे और पीले रंग के इंसर्ट सुनहरी फिनिश के साथ सजावटी तालमेल बनाते हैं। औपचारिक परिधान या उत्सव की पोशाक के लिए यह एक विकल्प हो सकता है। यहाँ गोल्ड-टोन का अर्थ केवल दिखाई देने वाला रंग है, सोने की शुद्धता नहीं। क्लैस्प बंद होने की जाँच करें और फिनिश को खुरदरी सतह से बचाएँ।',
                'components' => 'गोल्ड-टोन लिंक, रंगीन इंसर्ट और क्लैस्प / Gold-tone links, coloured inserts and clasp',
                'care_guide' => 'क्लैस्प बंद होने की जाँच करें और फिनिश को खुरदरी सतह से बचाएँ। Check that the clasp is securely closed and protect the finish from rough surfaces.',
                'price' => 2499,
                'sale_price' => 1799,
                'is_featured' => true,
                'categories' => ['Money Magnet Collection', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गोल्ड-टोन लिंक, रंगीन इंसर्ट और क्लैस्प / Gold-tone links, coloured inserts and clasp',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Design / डिजाइन' => 'गोल्ड-टोन लिंक / Gold-tone links',
                    'Bead Measurement / माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '146.00 कैरेट / 146.00 cts',
                    'Name on Card / कार्ड में नाम' => 'DHAN YOG CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                    'Metal Note / धातु संबंधी नोट' => 'गोल्ड/सिल्वर-टोन केवल रंग का वर्णन है / Gold-tone/silver-tone describes colour only.',
                ],
            ],

            // 05. Scorpio Zodiac Crystal Bracelet
            [
                'id' => 5,
                'name' => 'Scorpio Zodiac Crystal Bracelet',
                'name_hindi' => 'स्कॉर्पियो राशि क्रिस्टल ब्रेसलेट',
                'slug' => 'scorpio-zodiac-crystal-bracelet',
                'sku' => 'DG-ZOD-SCO-05',
                'subtitle' => 'काले मोती, पारदर्शी मोती, डिस्क और स्कॉर्पियो केंद्र · Black Beads, Clear Beads, Discs & Scorpio Centre',
                'short_desc' => 'वृश्चिक राशि (Scorpio) के जातकों के लिए सुरक्षा, आत्म-विश्वास और आंतरिक शक्ति बढ़ाने वाला शक्तिशाली राशि ब्रेसलेट। Scorpio zodiac crystal bracelet featuring obsidian-black beads, clear crystal accents, and an embossed golden scorpion talisman.',
                'english_article' => 'Black round beads contrast with clear beads and gold-tone discs in this zodiac-themed design. A golden scorpion motif on the black centre bead is its defining feature. The dark bead loop creates a bold outline, while the lighter centre section highlights the motif. Those who enjoy zodiac jewellery can select it as a personal style choice. Understand the bracelet\'s size before purchasing, and avoid vigorous rubbing of the printed centre symbol when cleaning.',
                'hindi_article' => 'काले गोल मोतियों के साथ पारदर्शी मोती और सुनहरे रंग के डिस्क इस राशि-आधारित डिजाइन में सुंदर अंतर पैदा करते हैं। बीच के काले मोती पर बना बिच्छू का सुनहरा चिन्ह इसकी मुख्य पहचान है। गहरे रंग का घेरा इसे स्पष्ट और प्रभावशाली रूप देता है, जबकि बीच का हल्का हिस्सा डिजाइन को उभारता है। राशि-प्रतीक वाले आभूषण पसंद करने वाले इसे व्यक्तिगत शैली के रूप में चुन सकते हैं। खरीदने से पहले आकार समझें और साफ करते समय केंद्र के छपे चिन्ह पर तेज रगड़ न लगाएँ।',
                'components' => 'काले मोती, पारदर्शी मोती, डिस्क और स्कॉर्पियो केंद्र / Black beads, clear beads, discs and Scorpio centre',
                'care_guide' => 'केंद्र के छपे चिन्ह पर तेज रगड़ न लगाएँ और सूखे कपड़े से साफ करें। Avoid vigorous rubbing of the printed centre symbol when cleaning.',
                'price' => 1999,
                'sale_price' => 1299,
                'is_featured' => true,
                'categories' => ['Zodiac Bracelets', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => 'Scorpio',
                'specs' => [
                    'Components / हिस्से' => 'काले मोती, पारदर्शी मोती, डिस्क और स्कॉर्पियो केंद्र / Black beads, clear beads, discs and Scorpio centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '116.00 कैरेट / 116.00 cts',
                    'Name on Card / कार्ड में नाम' => 'VRUSHCHIK RASHI CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 06. Gemini Zodiac Crystal Bracelet
            [
                'id' => 6,
                'name' => 'Gemini Zodiac Crystal Bracelet',
                'name_hindi' => 'जेमिनी राशि क्रिस्टल ब्रेसलेट',
                'slug' => 'gemini-zodiac-crystal-bracelet',
                'sku' => 'DG-ZOD-GEM-06',
                'subtitle' => 'हरे मोती, पारदर्शी मोती, डिस्क और जेमिनी केंद्र · Green Beads, Clear Beads, Discs & Gemini Centre',
                'short_desc' => 'मिथुन राशि (Gemini) के लिए बौद्धिक स्पष्टता, सकारात्मक ऊर्जा और संचार शक्ति बढ़ाने वाला राशि ब्रेसलेट। Fresh green natural beads paired with clear crystal accents and an embossed golden Gemini twin talisman.',
                'english_article' => 'Green beads give this bracelet its colour, while the black Gemini centre bead provides its identity. Clear beads and gold-tone spacers sit on either side of the centre. The contrast between green and transparent sections gives the piece a fresh, decorative appearance. Its green colour can stand out particularly well against light clothing. Consider the actual construction and fit alongside the zodiac name when choosing it. Use a soft cloth to clean the beads and central motif.',
                'hindi_article' => 'हरे रंग के मोतियों वाला यह ब्रेसलेट अपने बीच लगे काले जेमिनी मोती से अलग पहचान बनाता है। केंद्र के दोनों ओर पारदर्शी मोती और सुनहरे रंग के स्पेसर मौजूद हैं। हरे और पारदर्शी हिस्सों का मेल इसे हल्का, साफ और सजावटी रूप देता है। हल्के रंग के कपड़ों के साथ इसका हरा रंग खास तौर पर उभर सकता है। डिजाइन चुनते समय राशि के नाम के साथ उसकी वास्तविक बनावट और फिट भी देखें। केंद्र के चिन्ह और मोतियों को साफ करने के लिए मुलायम कपड़े का उपयोग करें।',
                'components' => 'हरे मोती, पारदर्शी मोती, डिस्क और जेमिनी केंद्र / Green beads, clear beads, discs and Gemini centre',
                'care_guide' => 'केंद्र के चिन्ह और मोतियों को साफ करने के लिए मुलायम कपड़े का उपयोग करें। Use a soft cloth to clean the beads and central motif.',
                'price' => 1999,
                'sale_price' => 1299,
                'is_featured' => false,
                'categories' => ['Zodiac Bracelets', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => 'Gemini',
                'specs' => [
                    'Components / हिस्से' => 'हरे मोती, पारदर्शी मोती, डिस्क और जेमिनी केंद्र / Green beads, clear beads, discs and Gemini centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '101.00 कैरेट / 101.00 cts',
                    'Name on Card / कार्ड में नाम' => 'Mithun Rashi Crystal',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 07. Mulank 10 Crystal Bracelet
            [
                'id' => 7,
                'name' => 'Mulank 10 Crystal Bracelet',
                'name_hindi' => 'मूलांक 10 क्रिस्टल ब्रेसलेट',
                'slug' => 'mulank-10-crystal-bracelet',
                'sku' => 'DG-M10-07',
                'subtitle' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 10 केंद्र · Mixed Beads, Gold-Tone Spacers & Number-10 Centre',
                'short_desc' => 'सूर्य ऊर्जा, नेतृत्व और नई सफलताओं के लिए अंक 10 का विशेष मल्टी-क्रिस्टल ब्रेसलेट। Golden number 10 focal point on a black centre bead with harmonious multicolour polished gemstone beads.',
                'english_article' => 'The golden number 10 on a black centre bead is the focal point of this multicolour bracelet. Groups of pale green, deep green, brown and yellow beads are arranged with gold-tone spacers. The varied shades bring visual interest to one design and can work well with plain clothing. For those who enjoy numbered jewellery, it offers a way to express personal preference. Store it away from hard jewellery pieces and avoid placing unnecessary tension on the cord.',
                'hindi_article' => 'इस बहुरंगी ब्रेसलेट का मुख्य आकर्षण काले केंद्र मोती पर लिखा सुनहरा अंक 10 है। हल्के हरे, गहरे हरे, भूरे और पीले मोतियों के समूह सुनहरे रंग के स्पेसरों के साथ जुड़े हैं। अलग-अलग शेड एक ही डिजाइन में विविधता लाते हैं, इसलिए इसे सादे कपड़ों के साथ भी पहना जा सकता है। अंक वाले आभूषण पसंद करने वालों के लिए यह व्यक्तिगत अभिव्यक्ति का विकल्प है। इसकी सुंदरता बनाए रखने के लिए दूसरे कठोर आभूषणों से अलग रखें और डोरी पर अनावश्यक दबाव न डालें।',
                'components' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 10 केंद्र / Mixed beads, gold-tone spacers and number-10 centre',
                'care_guide' => 'दूसरे कठोर आभूषणों से अलग रखें और डोरी पर अनावश्यक दबाव न डालें। Store away from hard jewellery and avoid tension on cord.',
                'price' => 1699,
                'sale_price' => 1199,
                'is_featured' => false,
                'categories' => ['Beaded Bracelets & Crystals', 'Healing Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 10 केंद्र / Mixed beads, gold-tone spacers and number-10 centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '112.00 कैरेट / 112.00 cts',
                    'Name on Card / कार्ड में नाम' => 'MULANK 10 CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 08. Aries Zodiac Crystal Bracelet
            [
                'id' => 8,
                'name' => 'Aries Zodiac Crystal Bracelet',
                'name_hindi' => 'एरीज़ राशि क्रिस्टल ब्रेसलेट',
                'slug' => 'aries-zodiac-crystal-bracelet',
                'sku' => 'DG-ZOD-ARI-08',
                'subtitle' => 'लाल मोती, भूरे धारीदार मोती, स्पेसर और एरीज़ केंद्र · Red Beads, Brown Striped Beads, Spacers & Aries Centre',
                'short_desc' => 'मेष राशि (Aries) के जातकों के लिए साहस, पराक्रम और जीवन शक्ति बढ़ाने वाला लाल और टाइगर आई स्टोन ब्रेसलेट। Warm red jasper beads and brown tiger eye beads framing an embossed golden Aries ram talisman.',
                'english_article' => 'Red beads and brown striped beads near the centre give this bracelet a warm-toned appearance. A golden zodiac motif on the black centre bead, together with gold-tone spacers, completes its identity. These details make it more decorative than a plain red bead bracelet. It can be considered for festive outfits or simple clothing in neutral shades. Check the fit before wearing, and protect the centre print from chemicals and harsh abrasion.',
                'hindi_article' => 'लाल मोतियों और बीच में लगे भूरे धारीदार मोतियों का संयोजन इस ब्रेसलेट को गर्म रंगों वाला रूप देता है। काले केंद्र मोती पर सुनहरा राशि-चिन्ह और किनारों पर सुनहरे रंग के स्पेसर इसकी पहचान हैं। यह डिजाइन साधारण लाल ब्रेसलेट की तुलना में अधिक सजावटी दिखाई देता है। इसे उत्सव के परिधान या किसी सादे, तटस्थ रंग के कपड़े के साथ चुना जा सकता है। पहनने से पहले सही फिट समझें। केंद्र मोती की प्रिंटिंग पर रसायन या तेज घर्षण से बचें।',
                'components' => 'लाल मोती, भूरे धारीदार मोती, स्पेसर और एरीज़ केंद्र / Red beads, brown striped beads, spacers and Aries centre',
                'care_guide' => 'केंद्र मोती की प्रिंटिंग पर रसायन या तेज घर्षण से बचें। Protect the centre print from chemicals and harsh abrasion.',
                'price' => 1999,
                'sale_price' => 1299,
                'is_featured' => true,
                'categories' => ['Zodiac Bracelets', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => 'Aries',
                'specs' => [
                    'Components / हिस्से' => 'लाल मोती, भूरे धारीदार मोती, स्पेसर और एरीज़ केंद्र / Red beads, brown striped beads, spacers and Aries centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '101.00 कैरेट / 101.00 cts',
                    'Name on Card / कार्ड में नाम' => 'MESH RASHI CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 09. Dhan Yog Silver-Tone Link Bracelet
            [
                'id' => 9,
                'name' => 'Dhan Yog Silver-Tone Link Bracelet',
                'name_hindi' => 'धन योग सिल्वर-टोन लिंक ब्रेसलेट',
                'slug' => 'dhan-yog-silver-tone-link-bracelet',
                'sku' => 'DG-DYS-09',
                'subtitle' => 'सिल्वर-टोन लिंक, रंगीन इंसर्ट और क्लैस्प · Silver-Tone Links, Coloured Inserts & Clasp',
                'short_desc' => 'चाँदी जैसी चमकदार फिनिश और विभिन्न ऊर्जावान रत्नों से सुसज्जित धन योग लिंक ब्रेसलेट। Coloured gemstone inserts within silver-tone metallic links give this bracelet a tidy, structured appearance.',
                'english_article' => 'Coloured stone inserts within silver-tone links give this bracelet a tidy, structured appearance. Pale green, brown, yellow and clear sections are visible in the supplied photographs. Straight and curved views help explain its linked construction and clasp. Its cool metallic finish can stand out against plain outfits. Silver-tone describes the visible colour and is not proof of silver purity. Check the clasp and joints periodically, and keep the bracelet dry after cleaning.',
                'hindi_article' => 'सिल्वर-टोन लिंक में लगे रंगीन स्टोन इंसर्ट इस ब्रेसलेट को साफ और सुव्यवस्थित रूप देते हैं। हल्के हरे, भूरे, पीले और पारदर्शी हिस्से तस्वीरों में दिखाई देते हैं। सीधे और मुड़े हुए, दोनों व्यू इसकी लिंक संरचना और क्लैस्प समझने में मदद करते हैं। सादे कपड़ों के साथ इसकी ठंडी धात्विक फिनिश अच्छी तरह उभर सकती है। सिल्वर-टोन यहाँ केवल रंग का विवरण है; इसे चाँदी की शुद्धता का प्रमाण न समझें। क्लैस्प और जोड़ नियमित रूप से देखें तथा सफाई के बाद सूखा रखें।',
                'components' => 'सिल्वर-टोन लिंक, रंगीन इंसर्ट और क्लैस्प / Silver-tone links, coloured inserts and clasp',
                'care_guide' => 'क्लैस्प और जोड़ नियमित रूप से देखें तथा सफाई के बाद सूखा रखें। Check clasp and joints periodically, keep dry after cleaning.',
                'price' => 2499,
                'sale_price' => 1799,
                'is_featured' => false,
                'categories' => ['Money Magnet Collection', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'सिल्वर-टोन लिंक, रंगीन इंसर्ट और क्लैस्प / Silver-tone links, coloured inserts and clasp',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Design / डिजाइन' => 'सिल्वर-टोन लिंक / Silver-tone links',
                    'Bead Measurement / माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '146.00 कैरेट / 146.00 cts',
                    'Name on Card / कार्ड में नाम' => 'DHAN YOG CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                    'Metal Note / धातु संबंधी नोट' => 'गोल्ड/सिल्वर-टोन केवल रंग का वर्णन है / Gold-tone/silver-tone describes colour only.',
                ],
            ],

            // 10. Mulank 8 Crystal Bracelet
            [
                'id' => 10,
                'name' => 'Mulank 8 Crystal Bracelet',
                'name_hindi' => 'मूलांक 8 क्रिस्टल ब्रेसलेट',
                'slug' => 'mulank-8-crystal-bracelet',
                'sku' => 'DG-M8-10',
                'subtitle' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 8 केंद्र · Mixed Beads, Gold-Tone Spacers & Number-8 Centre',
                'short_desc' => 'शनि देव की कृपा, अनुशासन, कर्म सफलता और मूलांक 8 के जातकों के लिए विशेष ब्रेसलेट। A golden number 8 on a black cylindrical bead forms the centre of this balanced multi-crystal bracelet.',
                'english_article' => 'A golden number 8 on a black cylindrical bead forms the centre of this bracelet. Green, pale green, yellow and brown beads appear in separate groups around the loop. Gold-tone spacers create decorative divisions between the colours. The varied palette can add a distinctive touch to personal styling. Those who favour a particular number can choose it as a design preference. Wipe it with a soft cloth after use, taking care of both the cord and the centre bead.',
                'hindi_article' => 'काले बेलनाकार मोती पर सुनहरा अंक 8 इस ब्रेसलेट का केंद्र है। उसके आसपास अलग-अलग समूहों में हरे, हल्के हरे, पीले और भूरे मोती दिखाई देते हैं। सुनहरे रंग के स्पेसर समूहों के बीच सजावटी विभाजन बनाते हैं। रंगों की यह विविधता इसे व्यक्तिगत पहनावे में खास पहचान दे सकती है। किसी विशेष अंक को पसंद करने वाले इसे डिजाइन के रूप में चुन सकते हैं। उपयोग के बाद मुलायम कपड़े से पोंछें और रख-रखाव में डोरी तथा केंद्र मोती, दोनों का ध्यान रखें।',
                'components' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 8 केंद्र / Mixed beads, gold-tone spacers and number-8 centre',
                'care_guide' => 'उपयोग के बाद मुलायम कपड़े से पोंछें और डोरी का ध्यान रखें। Wipe with a soft cloth after use, taking care of cord.',
                'price' => 1699,
                'sale_price' => 1199,
                'is_featured' => false,
                'categories' => ['Beaded Bracelets & Crystals', 'Healing Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'मिश्रित मोती, सुनहरे स्पेसर और अंक 8 केंद्र / Mixed beads, gold-tone spacers and number-8 centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '112.00 कैरेट / 112.00 cts',
                    'Name on Card / कार्ड में नाम' => 'MULANK 8 CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 11. Rose Quartz Bracelet Watch
            [
                'id' => 11,
                'name' => 'Rose Quartz Bracelet Watch',
                'name_hindi' => 'रोज़ क्वार्ट्ज़ ब्रेसलेट वॉच',
                'slug' => 'rose-quartz-bracelet-watch',
                'sku' => 'DG-RQW-11',
                'subtitle' => 'गुलाबी मोती, घड़ी, सजावटी केस, स्पेसर, स्लाइडर और चेन के सिरे · Pink Beads, Watch, Decorative Case, Spacers, Slider & Chain Ends',
                'short_desc' => 'रोज़ क्वार्ट्ज़ के प्राकृतिक मोतियों और सुनहरी सजावटी घड़ी का अद्भुत संगम। Elegant jewellery timepiece combining natural pink Rose Quartz beads with a sparkling crystal-studded watch.',
                'english_article' => 'This design combines a pink beaded bracelet with a decorative watch. The photograph shows a gold-tone watch case, a sparkling ornamental border around the dial and small spacers between the beads. Light-coloured decorative ends finish the two chain tails. It is an appealing option for those who enjoy watches with a jewellery-like appearance. Water resistance has not been confirmed, so do not immerse it. Check the watch\'s operation and chain adjustment before purchasing.',
                'hindi_article' => 'यह डिजाइन गुलाबी मोतियों वाले ब्रेसलेट और सजावटी घड़ी को एक साथ प्रस्तुत करता है। सुनहरे रंग का डायल-केस, उसके आसपास चमकदार सजावटी किनारा और मोतियों के बीच छोटे स्पेसर दिखाई देते हैं। चेन के दोनों सिरों पर हल्के रंग के सजावटी सिरे इसकी प्रस्तुति को पूरा करते हैं। आभूषण जैसी घड़ी पसंद करने वालों के लिए यह आकर्षक विकल्प है। पानी से सुरक्षा की पुष्टि उपलब्ध नहीं है, इसलिए इसे पानी में न डुबोएँ। खरीदने से पहले घड़ी का संचालन और चेन का समायोजन जाँचें।',
                'components' => 'गुलाबी मोती, घड़ी, सजावटी केस, स्पेसर, स्लाइडर और चेन के सिरे / Pink beads, watch, decorative case, spacers, slider and chain ends',
                'care_guide' => 'पानी में न डुबोएँ। सफाई के लिए सूखे कपड़े का उपयोग करें। Do not immerse in water; clean with dry soft cloth.',
                'price' => 2999,
                'sale_price' => 1999,
                'is_featured' => true,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गुलाबी मोती, घड़ी, सजावटी केस, स्पेसर, स्लाइडर और चेन के सिरे / Pink beads, watch, decorative case, spacers, slider and chain ends',
                    'Colour / रंग' => 'गुलाबी / Pink',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '96.00 कैरेट / 96.00 cts',
                    'Name on Card / कार्ड में नाम' => 'ROSE QUARTZ',
                    'R.I. / अपवर्तनांक' => '1.540–1.550',
                    'S.G. / विशिष्ट गुरुत्व' => '2.65',
                    'Hardness / कठोरता' => '7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                    'Watch Note / वॉच संबंधी नोट' => 'वजन कार्ड का आँकड़ा है; पूरी घड़ी का अलग माप नहीं। जल-प्रतिरोध की पुष्टि नहीं। Weight is the card value. Water resistance unconfirmed.',
                ],
            ],

            // 12. Hematite Bracelet
            [
                'id' => 12,
                'name' => 'Hematite Bracelet',
                'name_hindi' => 'हेमेटाइट ब्रेसलेट',
                'slug' => 'hematite-bracelet',
                'sku' => 'DG-HEM-12',
                'subtitle' => 'गहरे धात्विक गोल मोतियों का सादा घेरा · Plain Loop of Dark Metallic-Looking Round Beads',
                'short_desc' => 'धात्विक चमक, ग्राउंडिंग ऊर्जा और नकारात्मकता से सुरक्षा प्रदान करने वाला क्लासिक हेमेटाइट ब्रेसलेट। A classic hematite bracelet with a metallic lustre and understated styling.',
                'english_article' => 'Dark metallic tones and reflective round beads make the Hematite Bracelet noticeable despite its simple design. The photograph shows a complete bead loop without an additional pendant or decorative spacers. Light reflected from the bead surfaces gives the piece its distinctive lustre. Those who prefer understated jewellery can wear it alone or coordinate it with another accessory. Protect the beads from impacts against hard surfaces, and wipe the bracelet with a soft, dry cloth after use.',
                'hindi_article' => 'गहरे धात्विक रंग और चमकदार गोल मोतियों वाला हेमेटाइट ब्रेसलेट सादा होते हुए भी ध्यान खींचता है। तस्वीर में बिना पेंडेंट या अतिरिक्त स्पेसर के मोतियों का पूरा घेरा दिखाई देता है। इसकी सतह पर पड़ती रोशनी डिजाइन को एक अलग चमक देती है। कम सजावट वाले आभूषण पसंद करने वाले इसे अकेले पहन सकते हैं या अपने पहनावे के अनुसार अन्य एक्सेसरी के साथ जोड़ सकते हैं। मोतियों को कठोर सतह पर टकराने से बचाएँ। उपयोग के बाद सूखे, मुलायम कपड़े से साफ करें।',
                'components' => 'गहरे धात्विक गोल मोतियों का सादा घेरा / Plain loop of dark metallic-looking round beads',
                'care_guide' => 'मोतियों को कठोर सतह पर टकराने से बचाएँ। सूखे कपड़े से साफ करें। Protect from impacts; wipe with a soft dry cloth.',
                'price' => 1499,
                'sale_price' => 999,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गहरे धात्विक गोल मोतियों का सादा घेरा / Plain loop of dark metallic-looking round beads',
                    'Colour / रंग' => 'काला / Black',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '151.00 कैरेट / 151.00 cts',
                    'Name on Card / कार्ड में नाम' => 'HEMATITE',
                    'R.I. / अपवर्तनांक' => '3.150–3.220',
                    'S.G. / विशिष्ट गुरुत्व' => '5.26',
                    'Hardness / कठोरता' => '5.5–6.5',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 13. Natural Green Jade Bracelet
            [
                'id' => 13,
                'name' => 'Natural Green Jade Bracelet',
                'name_hindi' => 'ग्रीन जेड ब्रेसलेट',
                'slug' => 'natural-green-jade-bracelet',
                'sku' => 'DG-GJ-13',
                'subtitle' => 'गहरे हरे गोल मोतियों का सादा घेरा · Plain Loop of Deep Green Round Beads',
                'short_desc' => 'सौभाग्य, समृद्धि, शांति और भावनात्मक संतुलन के लिए प्रसिद्ध प्राकृतिक ग्रीन जेड ब्रेसलेट। Authentic natural green jade round beads providing a harmonious and classic gemstone bracelet.',
                'english_article' => 'Deep green round beads give this bracelet a consistent, balanced appearance. No separate pendant or decorative centre bead is visible, keeping attention on the green loop. Its colour can stand out against white, cream and other light clothing. The supplied identification card names the material Green Jade. Compare the card details with the relevant product when purchasing. Use a soft cloth for cleaning and protect the beads from unnecessary knocks or contact with hard objects.',
                'hindi_article' => 'गहरे हरे रंग के गोल मोतियों का यह ब्रेसलेट एकरंगी और संतुलित डिजाइन पसंद करने वालों के लिए है। इसमें कोई अलग पेंडेंट या केंद्र का सजावटी मोती दिखाई नहीं देता, जिससे ध्यान पूरे हरे घेरे पर रहता है। सफेद, क्रीम और अन्य हल्के परिधानों के साथ इसका रंग स्पष्ट उभर सकता है। दिए गए पहचान कार्ड में इसे ग्रीन जेड कहा गया है। खरीदते समय कार्ड का विवरण संबंधित प्रोडक्ट से मिलाएँ। सफाई में मुलायम कपड़ा इस्तेमाल करें और मोतियों को अनावश्यक टक्कर से बचाएँ।',
                'components' => 'गहरे हरे गोल मोतियों का सादा घेरा / Plain loop of deep green round beads',
                'care_guide' => 'सफाई में मुलायम कपड़ा इस्तेमाल करें और मोतियों को अनावश्यक टक्कर से बचाएँ। Use a soft cloth for cleaning and protect from knocks.',
                'price' => 1799,
                'sale_price' => 1199,
                'is_featured' => true,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गहरे हरे गोल मोतियों का सादा घेरा / Plain loop of deep green round beads',
                    'Colour / रंग' => 'हरा / Green',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '96.00 कैरेट / 96.00 cts',
                    'Name on Card / कार्ड में नाम' => 'GREEN JADE',
                    'R.I. / अपवर्तनांक' => '1.600–1.688',
                    'S.G. / विशिष्ट गुरुत्व' => '2.9–3.38',
                    'Hardness / कठोरता' => '6.0–7.0',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 14. Opalite Bracelet
            [
                'id' => 14,
                'name' => 'Opalite Bracelet',
                'name_hindi' => 'ओपलाइट ब्रेसलेट',
                'slug' => 'opalite-bracelet',
                'sku' => 'DG-OPL-14',
                'subtitle' => 'हल्के पारदर्शी मोती और दिखाई देने वाली नीली डोरी · Pale Translucent Beads & Visible Blue Cord',
                'short_desc' => 'आसमानी और दूधिया चमक वाला ओपलाइट ब्रेसलेट, मानसिक शांति और आभा मंडल को शुद्ध करने के लिए। A serene sky-blue opalite bracelet with a luminous, translucent charm.',
                'english_article' => 'Pale sky-blue beads with a milky, translucent appearance give this bracelet a gentle glow. The blue cord visible through the beads is another feature of the supplied photograph. Its simple loop can be styled with light clothing and understated outfits. The identification card names the product Opalite; the name alone should not be taken to mean natural opal. Clarify the actual material description with the seller. Store it separately and avoid harsh cleaning chemicals.',
                'hindi_article' => 'हल्के आसमानी और दूधिया-पारदर्शी रूप वाले मोती इस ब्रेसलेट को कोमल चमक देते हैं। मोतियों के भीतर से दिखाई देने वाली नीली डोरी भी तस्वीर की खास पहचान है। इसका सादा घेरा हल्के रंग के परिधानों और कम सजावट वाले पहनावे के साथ चुना जा सकता है। प्रोडक्ट का नाम पहचान कार्ड में ओपलाइट दर्ज है; केवल नाम के आधार पर इसे प्राकृतिक ओपल न समझें। वास्तविक सामग्री का विवरण विक्रेता से स्पष्ट करें। पहनने के बाद अलग रखें और सफाई में तेज रसायनों का उपयोग न करें।',
                'components' => 'हल्के पारदर्शी मोती और दिखाई देने वाली नीली डोरी / Pale translucent beads and visible blue cord',
                'care_guide' => 'पहनने के बाद अलग रखें और तेज रसायनों से बचाएँ। Store separately and avoid harsh chemicals.',
                'price' => 1499,
                'sale_price' => 999,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'हल्के पारदर्शी मोती और दिखाई देने वाली नीली डोरी / Pale translucent beads and visible blue cord',
                    'Colour / रंग' => 'आसमानी / Sky Blue',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '86.00 कैरेट / 86.00 cts',
                    'Name on Card / कार्ड में नाम' => 'OPALITE',
                    'R.I. / अपवर्तनांक' => '1.47–1.70',
                    'S.G. / विशिष्ट गुरुत्व' => '2.30–4.50',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                    'Material Note / सामग्री संबंधी नोट' => 'ओपलाइट को स्वतः प्राकृतिक ओपल न मानें / Do not assume Opalite means natural opal.',
                ],
            ],

            // 15. Natural Howlite Bracelet
            [
                'id' => 15,
                'name' => 'Natural Howlite Bracelet',
                'name_hindi' => 'हाउलाइट ब्रेसलेट',
                'slug' => 'natural-howlite-bracelet',
                'sku' => 'DG-HWL-15',
                'subtitle' => 'धूसर रेखाओं वाले सफेद गोल मोती · White Round Beads with Grey Lines',
                'short_desc' => 'तनावमुक्ति, गहरी शांति और ध्यान के लिए सफेद प्राकृतिक हाउलाइट ब्रेसलेट। White round beads with subtle grey marble-like veins offering a calming visual appearance.',
                'english_article' => 'White beads with subtle grey lines are the main visual feature of this Howlite Bracelet. Some beads appear almost plain, while others show more noticeable patterns. With no additional pendant, the design can complement both light and dark clothing. It is a straightforward option for those who enjoy white accessories. The supplied card identifies it as Howlite. Wear it with clean hands, wipe it with a soft cloth and avoid storing it against rough objects.',
                'hindi_article' => 'सफेद मोतियों पर हल्की धूसर रेखाएँ हाउलाइट ब्रेसलेट की प्रमुख दृश्य विशेषता हैं। कुछ मोती लगभग सादे दिखाई देते हैं, जबकि अन्य पर अधिक स्पष्ट पैटर्न है। बिना अतिरिक्त पेंडेंट वाला यह डिजाइन हल्के या गहरे, दोनों रंग के कपड़ों के साथ पहना जा सकता है। सफेद रंग की एक्सेसरी पसंद करने वालों के लिए यह सहज विकल्प है। पहचान कार्ड में इसे हाउलाइट बताया गया है। इसे साफ हाथों से पहनें, मुलायम कपड़े से पोंछें और खुरदरी वस्तुओं के साथ रखने से बचें।',
                'components' => 'धूसर रेखाओं वाले सफेद गोल मोती / White round beads with grey lines',
                'care_guide' => 'साफ हाथों से पहनें, मुलायम कपड़े से पोंछें और खुरदरी वस्तुओं से बचाएँ। Wear with clean hands, wipe with a soft cloth.',
                'price' => 1499,
                'sale_price' => 999,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'धूसर रेखाओं वाले सफेद गोल मोती / White round beads with grey lines',
                    'Colour / रंग' => 'सफेद / White',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '102.00 कैरेट / 102.00 cts',
                    'Name on Card / कार्ड में नाम' => 'HOWLITE',
                    'R.I. / अपवर्तनांक' => '1.583–1.586',
                    'S.G. / विशिष्ट गुरुत्व' => '2.53–2.59',
                    'Hardness / कठोरता' => '3.5',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 16. Turquoise Bracelet
            [
                'id' => 16,
                'name' => 'Turquoise Bracelet',
                'name_hindi' => 'फ़िरोज़ा ब्रेसलेट',
                'slug' => 'turquoise-bracelet',
                'sku' => 'DG-TRQ-16',
                'subtitle' => 'गहरे पैटर्न वाले आसमानी-नीले गोल मोती · Sky-Blue Round Beads with Darker Patterns',
                'short_desc' => 'बृहस्पति ग्रह और यात्रा रक्षा के लिए शुभ आसमानी नीला प्राकृतिक फ़िरोज़ा ब्रेसलेट। Sky-blue polished beads with natural matrix lines for a distinctive spiritual and stylish look.',
                'english_article' => 'Sky-blue beads with darker markings give this bracelet its distinctive appearance. Differences in the patterns across individual beads add interest within the blue colour palette. It can serve as a colourful accent with light clothing or an otherwise simple outfit. The supplied card names the material Firoza, or Turquoise. Review the relevant listing for information about the material and any treatment. Avoid prolonged soaking, and keep the bracelet separately in a dry place after cleaning.',
                'hindi_article' => 'आसमानी-नीले मोतियों पर दिखाई देने वाले गहरे पैटर्न इस ब्रेसलेट को अलग पहचान देते हैं। एक ही रंग के भीतर हर मोती की बनावट थोड़ा अलग दिखाई देती है, जिससे पूरा डिजाइन रोचक बनता है। हल्के कपड़ों या सादे परिधान के साथ इसका नीला रंग मुख्य आकर्षण बन सकता है। उपलब्ध कार्ड में इसे फ़िरोज़ा या टरक्वॉइज़ कहा गया है। उपचार और सामग्री संबंधी विवरण संबंधित लिस्टिंग से समझें। लंबे समय तक भिगोने से बचें और सफाई के बाद इसे अलग, सूखी जगह पर रखें।',
                'components' => 'गहरे पैटर्न वाले आसमानी-नीले गोल मोती / Sky-blue round beads with darker patterns',
                'care_guide' => 'लंबे समय तक भिगोने से बचें और सूखी जगह पर रखें। Avoid prolonged soaking and store in dry place.',
                'price' => 1999,
                'sale_price' => 1399,
                'is_featured' => true,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'गहरे पैटर्न वाले आसमानी-नीले गोल मोती / Sky-blue round beads with darker patterns',
                    'Colour / रंग' => 'आसमानी / Sky Blue',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '91.00 कैरेट / 91.00 cts',
                    'Name on Card / कार्ड में नाम' => 'FIROZA',
                    'R.I. / अपवर्तनांक' => '1.610–1.850',
                    'S.G. / विशिष्ट गुरुत्व' => '2.60–2.80',
                    'Hardness / कठोरता' => '5.0–6.0',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 17. Natural Tiger Eye Bracelet
            [
                'id' => 17,
                'name' => 'Natural Tiger Eye Bracelet',
                'name_hindi' => 'टाइगर आई ब्रेसलेट',
                'slug' => 'natural-tiger-eye-bracelet',
                'sku' => 'DG-TE-17',
                'subtitle' => 'सुनहरी धारियों जैसे पैटर्न वाले भूरे गोल मोती · Brown Round Beads with Golden-Looking Bands',
                'short_desc' => 'आत्मविश्वास, इच्छाशक्ति, साहस और बुरी नजर से सुरक्षा देने वाला प्राकृतिक टाइगर आई ब्रेसलेट। A timeless bracelet featuring the natural beauty of Tiger Eye, showcasing warm brown tones and distinctive golden bands.',
                'english_article' => 'Brown beads with golden-looking bands are the main attraction of the Tiger Eye Bracelet. Lighter and darker areas across the beads bring variety to its otherwise coordinated palette. The simple loop, without an additional pendant, can be selected for everyday styling or particular occasions. Its warm tones can be paired with brown, cream or black clothing. Wipe the beads after wearing and store the bracelet separately from hard jewellery to help protect its surfaces.',
                'hindi_article' => 'भूरे रंग के मोतियों पर सुनहरी धारियों जैसा दृश्य प्रभाव टाइगर आई ब्रेसलेट का मुख्य आकर्षण है। अलग-अलग मोतियों में हल्के और गहरे हिस्से इसकी एकरंगी शैली में भी विविधता लाते हैं। बिना किसी अतिरिक्त पेंडेंट का घेरा इसे रोज़मर्रा के पहनावे और अवसर-विशेष, दोनों के लिए चुना जाने वाला डिजाइन बनाता है। भूरे, क्रीम या काले कपड़ों के साथ इसके गर्म रंगों का मेल देखा जा सकता है। पहनने के बाद मोतियों को पोंछें और कठोर आभूषणों से अलग रखें।',
                'components' => 'सुनहरी धारियों जैसे पैटर्न वाले भूरे गोल मोती / Brown round beads with golden-looking bands',
                'care_guide' => 'पहनने के बाद मोतियों को पोंछें और कठोर आभूषणों से अलग रखें। Wipe beads after wearing, store separately from hard jewellery.',
                'price' => 1799,
                'sale_price' => 1199,
                'is_featured' => true,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'सुनहरी धारियों जैसे पैटर्न वाले भूरे गोल मोती / Brown round beads with golden-looking bands',
                    'Colour / रंग' => 'भूरा / Brown',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '96.00 कैरेट / 96.00 cts',
                    'Name on Card / कार्ड में नाम' => 'Tiger Eye',
                    'R.I. / अपवर्तनांक' => '1.544–1.553',
                    'S.G. / विशिष्ट गुरुत्व' => '2.65',
                    'Hardness / कठोरता' => '7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],
// 18. Natural Red Jasper Bracelet
            [
                'id' => 18,
                'name' => 'Natural Red Jasper Bracelet',
                'name_hindi' => 'रेड जैस्पर ब्रेसलेट',
                'slug' => 'natural-red-jasper-bracelet',
                'sku' => 'DG-RJ-18',
                'subtitle' => 'लाल-भूरे गोल मोती; कुछ पर गहरे निशान · Reddish-Brown Round Beads; Some Darker Markings',
                'short_desc' => 'मूलाधार चक्र और शारीरिक ऊर्जा को जागृत करने वाला ईंट जैसे लाल रंग का प्राकृतिक रेड जैस्पर ब्रेसलेट। A classic Red Jasper bracelet with rich, earthy red tones.',
                'english_article' => 'Brick-red and reddish-brown round beads give this bracelet a warm, earthy appearance. Some beads show subtle darker markings, adding visual variation to the design. No pendant or additional metal components are visible in the photograph. It offers a colour-focused option for those who prefer simple accessories. The supplied identification card names it Red Jasper. Check the fit before wearing, and keep the bracelet in a clean, dry pouch after use.',
                'hindi_article' => 'ईंट जैसे लाल और भूरे-लाल शेड वाले गोल मोती इस ब्रेसलेट को सहज, गर्म रंगों वाला रूप देते हैं। कुछ मोतियों पर हल्के गहरे निशान दिखाई देते हैं, जो डिजाइन की दृश्य विविधता का हिस्सा हैं। इसमें पेंडेंट या धातु के अतिरिक्त हिस्से नहीं दिखाई देते। सादी एक्सेसरी पसंद करने वालों के लिए यह रंग-आधारित विकल्प हो सकता है। उपलब्ध पहचान कार्ड में इसे रेड जैस्पर दर्ज किया गया है। फिट जाँचकर पहनें और उपयोग के बाद साफ, सूखे पाउच में रखें।',
                'components' => 'लाल-भूरे गोल मोती; कुछ पर गहरे निशान / Reddish-brown round beads; some darker markings',
                'care_guide' => 'फिट जाँचकर पहनें और उपयोग के बाद साफ, सूखे पाउच में रखें। Check fit and keep in a clean dry pouch after use.',
                'price' => 1499,
                'sale_price' => 999,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'लाल-भूरे गोल मोती; कुछ पर गहरे निशान / Reddish-brown round beads; some darker markings',
                    'Colour / रंग' => 'लाल / Red',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '100.00 कैरेट / 100.00 cts',
                    'Name on Card / कार्ड में नाम' => 'RED JASPER',
                    'R.I. / अपवर्तनांक' => '1.53',
                    'S.G. / विशिष्ट गुरुत्व' => '2.58–2.91',
                    'Hardness / कठोरता' => '7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 19. Natural Red Carnelian Bracelet
            [
                'id' => 19,
                'name' => 'Natural Red Carnelian Bracelet',
                'name_hindi' => 'रेड कार्नेलियन ब्रेसलेट',
                'slug' => 'natural-red-carnelian-bracelet',
                'sku' => 'DG-RC-19',
                'subtitle' => 'नारंगी, शहद जैसे और लाल रंग के पारदर्शी मोती · Translucent Beads in Orange, Honey and Red Tones',
                'short_desc' => 'उत्साह, प्रेरणा, रचनात्मकता और ऊर्जा के लिए पारदर्शी लाल-नारंगी कार्नेलियन ब्रेसलेट। A beautiful bracelet of natural red carnelian, showcasing warm translucent tones in varying shades of red and orange.',
                'english_article' => 'Orange, honey-yellow and red shades appear across the beads of this bracelet. Some beads are more translucent and others darker, creating a varied colour rhythm around the loop. The polished round beads make the piece attractive without additional decoration. Those who enjoy warm-toned jewellery can select it to suit their clothing. The identification card names it Red Carnelian. Protect the bead surfaces from harsh rubbing, impacts and abrasive cleaning methods.',
                'hindi_article' => 'नारंगी, शहद जैसे पीले और लाल शेड इस ब्रेसलेट के मोतियों में दिखाई देते हैं। कुछ मोती अधिक पारदर्शी और कुछ गहरे होने से डिजाइन में रंगों की सुंदर लय बनती है। चमकदार गोल मोतियों का सादा घेरा इसे अतिरिक्त सजावट के बिना भी आकर्षक बनाता है। गर्म रंगों वाले आभूषण पसंद करने वाले इसे अपनी पोशाक के अनुसार चुन सकते हैं। पहचान कार्ड में इसे रेड कार्नेलियन बताया गया है। मोतियों की सतह बनाए रखने के लिए तेज रगड़, टक्कर और कठोर सफाई से बचें।',
                'components' => 'नारंगी, शहद जैसे और लाल रंग के पारदर्शी मोती / Translucent beads in orange, honey and red tones',
                'care_guide' => 'तेज रगड़, टक्कर और कठोर सफाई से बचें। Protect from harsh rubbing and abrasive cleaning.',
                'price' => 1599,
                'sale_price' => 1099,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'नारंगी, शहद जैसे और लाल रंग के पारदर्शी मोती / Translucent beads in orange, honey and red tones',
                    'Colour / रंग' => 'लाल / Red',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '91.00 कैरेट / 91.00 cts',
                    'Name on Card / कार्ड में नाम' => 'Red Carnelian',
                    'R.I. / अपवर्तनांक' => '1.530–1.550',
                    'S.G. / विशिष्ट गुरुत्व' => '2.59–2.61',
                    'Hardness / कठोरता' => '6.0–7.0',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 20. Virgo Zodiac Crystal Bracelet
            [
                'id' => 20,
                'name' => 'Virgo Zodiac Crystal Bracelet',
                'name_hindi' => 'विर्गो राशि क्रिस्टल ब्रेसलेट',
                'slug' => 'virgo-zodiac-crystal-bracelet',
                'sku' => 'DG-ZOD-VIR-20',
                'subtitle' => 'लाल घेरा, सफेद मोती, स्पेसर और काला विर्गो केंद्र · Red Loop, White Beads, Spacers & Black Virgo Centre',
                'short_desc' => 'कन्या राशि (Virgo) के लिए संतुलन, एकाग्रता और समृद्धि लाने वाला राशि ब्रेसलेट। Polished red carnelian beads and white crystal accents framing an embossed golden Virgo maiden talisman.',
                'english_article' => 'White beads and a black cylindrical centre create a clear contrast within the red bead loop. A golden zodiac motif on the centre and decorative spacers at the sides define the design. The red, white and black combination distinguishes it from a plain red bracelet. Those who favour zodiac-themed jewellery can consider it for personal styling or gifting. Review the product photograph together with the card details, and avoid pulling the cord or decorative components during wear.',
                'hindi_article' => 'लाल मोतियों के घेरे के बीच सफेद मोती और काला बेलनाकार केंद्र इस डिजाइन में स्पष्ट अंतर बनाते हैं। केंद्र पर सुनहरा राशि-चिन्ह और किनारों के सजावटी स्पेसर इसकी पहचान हैं। लाल, सफेद और काले रंगों का संयोजन इसे सादे लाल ब्रेसलेट से अलग दिखाता है। राशि-आधारित डिजाइन पसंद करने वाले इसे व्यक्तिगत शैली या उपहार के रूप में चुन सकते हैं। प्रोडक्ट की तस्वीर और कार्ड को साथ देखकर विवरण समझें। पहनने के दौरान डोरी तथा सजावटी हिस्सों को खींचने से बचें।',
                'components' => 'लाल घेरा, सफेद मोती, स्पेसर और काला विर्गो केंद्र / Red loop, white beads, spacers and black Virgo centre',
                'care_guide' => 'पहनने के दौरान डोरी तथा सजावटी हिस्सों को खींचने से बचें। Avoid pulling the cord or decorative parts.',
                'price' => 1999,
                'sale_price' => 1299,
                'is_featured' => true,
                'categories' => ['Zodiac Bracelets', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => 'Virgo',
                'specs' => [
                    'Components / हिस्से' => 'लाल घेरा, सफेद मोती, स्पेसर और काला विर्गो केंद्र / Red loop, white beads, spacers and black Virgo centre',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '96.00 कैरेट / 96.00 cts',
                    'Name on Card / कार्ड में नाम' => 'KANYA RASHI CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 21. Seven Chakra Crystal Bracelet
            [
                'id' => 21,
                'name' => 'Seven Chakra Crystal Bracelet',
                'name_hindi' => 'सेवन चक्र क्रिस्टल ब्रेसलेट',
                'slug' => 'seven-chakra-crystal-bracelet',
                'sku' => 'DG-7CK-21',
                'subtitle' => 'अनेक रंगों के गोल मोती और गहरे धात्विक मोती · Multicolour Round Beads & Dark Metallic Beads',
                'short_desc' => 'सात प्रमुख चक्रों को संतुलित और जाग्रत करने वाला बहुरंगी प्राकृतिक क्रिस्टल ब्रेसलेट। A colourful polished-bead design crafted with a harmonious mix of natural healing crystals.',
                'english_article' => 'Red, yellow, green, blue, purple and dark metallic bead tones appear in this bracelet. The range of shades within one loop makes it an appealing design for those who enjoy colourful accessories. Some beads also show banded or mixed patterns. The Seven Chakra name introduces its traditional theme; the exact material combination should be checked in the relevant product description. It can serve as a main accessory with plain clothing. Avoid overstretching the cord or rubbing the beads together forcefully.',
                'hindi_article' => 'इस ब्रेसलेट में लाल, पीले, हरे, नीले, बैंगनी और गहरे धात्विक रंगों के मोती दिखाई देते हैं। एक ही घेरे में अलग-अलग शेड होने से यह रंगीन एक्सेसरी पसंद करने वालों के लिए आकर्षक डिजाइन है। कुछ मोतियों पर धारीदार या मिश्रित पैटर्न भी दिखते हैं। सेवन चक्र नाम इसकी पारंपरिक थीम का परिचय देता है; सामग्री का सटीक संयोजन संबंधित प्रोडक्ट विवरण से समझना चाहिए। इसे सादे कपड़ों के साथ मुख्य एक्सेसरी बनाया जा सकता है। डोरी को खींचने और मोतियों को आपस में जोर से रगड़ने से बचें।',
                'components' => 'अनेक रंगों के गोल मोती और गहरे धात्विक मोती / Multicolour round beads and dark metallic-looking beads',
                'care_guide' => 'डोरी को खींचने और मोतियों को आपस में जोर से रगड़ने से बचें। Avoid overstretching cord or harsh friction.',
                'price' => 1799,
                'sale_price' => 1199,
                'is_featured' => true,
                'categories' => ['Seven Chakra Healing', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'अनेक रंगों के गोल मोती और गहरे धात्विक मोती / Multicolour round beads and dark metallic-looking beads',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '101.00 कैरेट / 101.00 cts',
                    'Name on Card / कार्ड में नाम' => 'SEVEN CHAKRA CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 22. Dhan Laxmi Orgonite Pyramid
            [
                'id' => 22,
                'name' => 'Dhan Laxmi Orgonite Pyramid',
                'name_hindi' => 'धन लक्ष्मी ऑर्गोनाइट पिरामिड',
                'slug' => 'dhan-laxmi-orgonite-pyramid',
                'sku' => 'DG-DLP-22',
                'subtitle' => 'पारदर्शी पिरामिड; सुनहरा केंद्र, लाल-भूरे हिस्से, सफेद डिस्क और सर्पिल · Transparent Pyramid; Golden Centre, Red-Brown Elements, White Discs & Spiral',
                'short_desc' => 'घर और व्यापार में सुख-समृद्धि, वास्तु दोष निवारण और सकारात्मक ऊर्जा के लिए 75 मिमी धन लक्ष्मी ऑर्गोनाइट पिरामिड। Orgonite crystal energy pyramid crafted with a 24K gold-look Shree Yantra centre, red gemstones, sacred shells and copper spiral.',
                'english_article' => 'A golden square decorative centre, brown elements, red accents, white discs and a spiral-like detail are visible within this pyramid\'s transparent surface. The supplied overhead view helps show its internal arrangement. It can be considered for a prayer-space display, a shelf or a thoughtful gift. The card records the Dhan Laxmi design and pyramid shape. Place it on a stable, level surface, protect it from falls and clean it with a soft cloth. Decorative or traditional significance is not a promise of specific results.',
                'hindi_article' => 'इस पिरामिड में पारदर्शी सतह के भीतर सुनहरे रंग का चौकोर सजावटी केंद्र, भूरे हिस्से, लाल बिंदु, सफेद डिस्क और कुंडली जैसी आकृति दिखाई देती है। ऊपर से लिया गया व्यू इसकी अंदरूनी सजावट समझने में मदद करता है। इसे पूजा-स्थान की सजावट, डिस्प्ले शेल्फ या उपहार के विकल्प के रूप में देखा जा सकता है। उपलब्ध कार्ड में धन लक्ष्मी डिजाइन और पिरामिड आकृति दर्ज है। इसे समतल, स्थिर जगह रखें तथा गिरने से बचाएँ। सफाई के लिए मुलायम कपड़ा इस्तेमाल करें; सजावटी महत्व को निश्चित परिणाम का वादा न समझें।',
                'components' => 'पारदर्शी पिरामिड; सुनहरा केंद्र, लाल-भूरे हिस्से, सफेद डिस्क और सर्पिल / Transparent pyramid; golden centre, red-brown elements, white discs and spiral',
                'care_guide' => 'समतल, स्थिर जगह रखें तथा गिरने से बचाएँ। Place on a stable surface, protect from drops.',
                'price' => 2499,
                'sale_price' => 1799,
                'is_featured' => true,
                'categories' => ['Sacred Pyramids', 'Sacred Essentials', 'Home Energy Decor', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'पारदर्शी पिरामिड; सुनहरा केंद्र, लाल-भूरे हिस्से, सफेद डिस्क और सर्पिल / Transparent pyramid; golden centre, red-brown elements, white discs and spiral',
                    'Colour / रंग' => 'मिश्रित / Mix',
                    'Shape / आकृति' => 'पिरामिड / Pyramid',
                    'Measurement / माप' => '75.00 मिमी / 75.00 mm',
                    'Weight / वजन' => 'उपलब्ध नहीं / Not stated',
                    'Name on Card / कार्ड में नाम' => 'DHAN LAXMI CRYSTAL',
                    'R.I. / अपवर्तनांक' => 'N.A.',
                    'S.G. / विशिष्ट गुरुत्व' => 'Variable / परिवर्तनशील',
                    'Hardness / कठोरता' => '4–7',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 23. Lava Bracelet
            [
                'id' => 23,
                'name' => 'Lava Bracelet',
                'name_hindi' => 'लावा ब्रेसलेट',
                'slug' => 'lava-bracelet',
                'sku' => 'DG-LAV-23',
                'subtitle' => 'छिद्र जैसी बनावट वाले काले गोल मोती · Black Round Beads with Pore-Like Texture',
                'short_desc' => 'ज्वालामुखी लावा पत्थरों से निर्मित मैट ब्लैक ब्रेसलेट, स्थिरता और सुगंध तेल (essential oils) के लिए उत्तम। Natural volcanic lava stone bracelet featuring rich textured, porous black beads.',
                'english_article' => 'Small pore-like details on the black round beads are the Lava Bracelet\'s most distinctive visual feature. Its surface looks more matte than that of a polished, reflective bracelet. The plain loop, without an added pendant, can appeal to those who favour simple, texture-focused jewellery. The black colour stands out against lighter clothing. The supplied card identifies it as Lava. Avoid excessive stretching and impacts, and ask the seller before applying any scented oil to the beads.',
                'hindi_article' => 'काले रंग के गोल मोतियों पर छोटे-छोटे छिद्र जैसी बनावट लावा ब्रेसलेट की सबसे खास दृश्य विशेषता है। चमकदार ब्रेसलेटों से अलग, इसकी सतह अधिक मैट दिखाई देती है। बिना किसी अतिरिक्त पेंडेंट वाला घेरा सरल और बनावट-प्रधान शैली पसंद करने वालों को आकर्षित कर सकता है। हल्के परिधान के साथ इसका काला रंग साफ उभरता है। पहचान कार्ड में इसे लावा नाम से दर्ज किया गया है। इसकी देखभाल में अत्यधिक खिंचाव और टक्कर से बचें। किसी सुगंधित तेल का उपयोग करने से पहले विक्रेता की सलाह लें।',
                'components' => 'छिद्र जैसी बनावट वाले काले गोल मोती / Black round beads with pore-like texture',
                'care_guide' => 'अत्यधिक खिंचाव और टक्कर से बचें। Avoid excessive stretching and impacts.',
                'price' => 1299,
                'sale_price' => 799,
                'is_featured' => false,
                'categories' => ['Natural Gemstones', 'Beaded Bracelets & Crystals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'छिद्र जैसी बनावट वाले काले गोल मोती / Black round beads with pore-like texture',
                    'Colour / रंग' => 'काला / Black',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '86.00 कैरेट / 86.00 cts',
                    'Name on Card / कार्ड में नाम' => 'LAVA',
                    'R.I. / अपवर्तनांक' => '1.54–1.55',
                    'S.G. / विशिष्ट गुरुत्व' => '2.4–3.00',
                    'Hardness / कठोरता' => '3–4',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 24. Golden Pyrite Bracelet
            [
                'id' => 24,
                'name' => 'Golden Pyrite Bracelet',
                'name_hindi' => 'गोल्डन पाइराइट ब्रेसलेट',
                'slug' => 'golden-pyrite-bracelet',
                'sku' => 'DG-PYR-24',
                'subtitle' => 'प्रतिबिंबित सुनहरी सतह वाले गोल मोती · Round Beads with a Reflective Golden Appearance',
                'short_desc' => 'धन, प्रचुरता और समृद्धि का \'मूर्खों का सोना\' कहा जाने वाला दर्पण जैसी चमक वाला प्राकृतिक गोल्डन पाइराइट ब्रेसलेट। A refined bracelet of polished golden pyrite round beads, showcasing a mirrorlike, reflective golden finish.',
                'english_article' => 'Golden, reflective round beads give this bracelet a bright appearance. The photograph shows a consistent decorative style around the loop, without a separate pendant. It can be chosen to add a metallic-looking accent to festive clothing or a plain outfit. The identification card names the product Golden Pyrite. A golden colour should not be taken to mean that it is gold jewellery. Avoid rough cloths when cleaning and protect the finish from prolonged contact with water or chemicals.',
                'hindi_article' => 'सुनहरी और प्रतिबिंबित सतह वाले गोल मोती इस ब्रेसलेट को चमकदार रूप देते हैं। तस्वीर में पूरे घेरे में एक जैसी सजावटी शैली दिखाई देती है और कोई अलग पेंडेंट नहीं है। उत्सव या सादे परिधान में चमक जोड़ने के लिए इस डिजाइन को चुना जा सकता है। पहचान कार्ड में इसका नाम गोल्डन पाइराइट दर्ज है। सुनहरा रंग होने का अर्थ इसे सोने का आभूषण मानना नहीं है। साफ करते समय खुरदरा कपड़ा न लगाएँ और फिनिश को पानी या रसायन के लंबे संपर्क से बचाएँ।',
                'components' => 'प्रतिबिंबित सुनहरी सतह वाले गोल मोती / Round beads with a reflective golden appearance',
                'care_guide' => 'साफ करते समय खुरदरा कपड़ा न लगाएँ और पानी या रसायन से बचाएँ। Avoid rough cloths and protect from prolonged contact with water.',
                'price' => 1999,
                'sale_price' => 1399,
                'is_featured' => true,
                'categories' => ['Money Magnet Collection', 'Beaded Bracelets & Crystals', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'प्रतिबिंबित सुनहरी सतह वाले गोल मोती / Round beads with a reflective golden appearance',
                    'Colour / रंग' => 'सुनहरा / Golden',
                    'Shape & Cut / कट' => 'गोल मोती / Round beads',
                    'Bead Measurement / बीड माप' => '8.00 मिमी / 8.00 mm',
                    'Reported Weight / वजन' => '156.00 कैरेट / 156.00 cts',
                    'Name on Card / कार्ड में नाम' => 'GOLDEN PYRITE',
                    'R.I. / अपवर्तनांक' => '2.94–3.22',
                    'S.G. / विशिष्ट गुरुत्व' => '4.9–5.3',
                    'Hardness / कठोरता' => '5.5–6.5',
                    'Detail Source / विवरण का आधार' => 'दिया गया Cambay पहचान कार्ड; स्वतंत्र सत्यापन नहीं / Supplied Cambay identification card; not independently verified.',
                ],
            ],

            // 25. Rudraksha Mala with Red Thread
            [
                'id' => 25,
                'name' => 'Rudraksha Mala with Red Thread',
                'name_hindi' => 'लाल धागे वाली रुद्राक्ष माला',
                'slug' => 'rudraksha-mala-with-red-thread',
                'sku' => 'DG-RMR-25',
                'subtitle' => 'भूरे रुद्राक्ष मोती, मोटे लाल धागे के विभाजक और पीला तस्सल · Brown Rudraksha Beads, Thick Red Thread Separators & Yellow Tassel',
                'short_desc' => 'पवित्र प्राकृतिक रुद्राक्ष मनकों और वैदिक लाल धागे से गूंथी हुई जप एवं धारण माला। Authentic natural textured Rudraksha beads woven with thick sacred red thread and a golden yellow tassel.',
                'english_article' => 'Thick red thread between textured brown Rudraksha beads is the clearest feature of this mala. Together with the yellow tassel, the red and brown combination gives it a traditional appearance. It can be considered according to personal prayer practices, japa traditions or religious gifting preferences. The photograph shows the mala coiled, so its total length and bead count should not be assumed. Inspect the thread and knots before use, and seek separate confirmation of any specific mukhi or origin description.',
                'hindi_article' => 'भूरे, उभरी हुई बनावट वाले रुद्राक्ष मोतियों के बीच मोटा लाल धागा इस माला की स्पष्ट पहचान है। पीले तस्सल के साथ लाल और भूरे रंगों का मेल पारंपरिक रूप देता है। इसे व्यक्तिगत पूजा, जप की परंपरा या धार्मिक उपहार की पसंद के अनुसार देखा जा सकता है। तस्वीर में लपेटकर रखी हुई माला दिखाई देती है, इसलिए कुल लंबाई या मोतियों की संख्या का अनुमान नहीं लगाना चाहिए। इस्तेमाल से पहले धागे और गाँठों को देखें। किसी विशेष मुखी या उत्पत्ति की पुष्टि अलग विवरण से करें।',
                'components' => 'भूरे रुद्राक्ष मोती, मोटे लाल धागे के विभाजक और पीला तस्सल / Brown Rudraksha beads, thick red thread separators and yellow tassel',
                'care_guide' => 'इस्तेमाल से पहले धागे और गाँठों को देखें। Inspect thread and knots before use.',
                'price' => 1899,
                'sale_price' => 1299,
                'is_featured' => true,
                'categories' => ['Rudraksha Malas', 'Sacred Essentials', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'भूरे रुद्राक्ष मोती, मोटे लाल धागे के विभाजक और पीला तस्सल / Brown Rudraksha beads, thick red thread separators and yellow tassel',
                    'Visible Details / दृश्य विवरण' => 'भूरे रुद्राक्ष मोती, लाल धागा और पीला तस्सल / Brown Rudraksha beads, red thread and yellow tassel',
                    'Colour / रंग' => 'भूरा और लाल / Brown & red',
                    'Form / स्वरूप' => 'रुद्राक्ष माला / Textured Rudraksha Mala',
                    'Tassel / तस्सल' => 'पीला तस्सल / Yellow Tassel',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],

            // 26. Printed Gomukhi Japa Bag
            [
                'id' => 26,
                'name' => 'Printed Gomukhi Japa Bag',
                'name_hindi' => 'प्रिंटेड गोमुखी जप बैग',
                'slug' => 'printed-gomukhi-japa-bag',
                'sku' => 'DG-GJB-26',
                'subtitle' => 'केसरिया बैग, काला धार्मिक प्रिंट, काला किनारा और कपड़े की पट्टी · Saffron Bag, Black Devotional Print, Black Edging & Fabric Strap',
                'short_desc' => 'हरे राम हरे कृष्ण महामंत्र और श्री राधा-कृष्ण युगल चित्र से सुसज्जित पवित्र गोमुखी जप बैग। Saffron devotional Gomukhi Japa Bag with holy Hare Rama Hare Krishna chanting print and hanging strap.',
                'english_article' => 'This saffron-coloured japa bag features black devotional printing and imagery. Black edging and an attached fabric strap help define its construction. It can be selected for japa-related use; check the opening, size and handling before placing a mala inside. The print visible in the photograph forms part of the product\'s identity. Confirm washing instructions with the seller to avoid affecting the colour or print, and keep the bag in a dry place after use.',
                'hindi_article' => 'केसरिया रंग के इस जप बैग पर काली धार्मिक छपाई और चित्र दिखाई देते हैं। काले किनारे तथा साथ जुड़ी कपड़े की पट्टी इसकी बनावट को पहचानने में मदद करते हैं। गोमुखी बैग जप से जुड़े उपयोग के लिए चुना जा सकता है; माला रखने से पहले उसका खुलना, आकार और उपयोग की सुविधा समझें। तस्वीर में दिखाई देने वाली छपाई ही प्रोडक्ट की पहचान है। धोने की विधि की पुष्टि विक्रेता से करें, ताकि रंग या प्रिंट प्रभावित न हो। उपयोग के बाद सूखी जगह रखें।',
                'components' => 'केसरिया बैग, काला धार्मिक प्रिंट, काला किनारा और कपड़े की पट्टी / Saffron bag, black devotional print, black edging and fabric strap',
                'care_guide' => 'हल्के हाथ से धोएँ और सूखी जगह रखें। Hand wash gently, store in a dry place.',
                'price' => 599,
                'sale_price' => 299,
                'is_featured' => false,
                'categories' => ['Sacred Essentials', 'Puja & Rituals'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'केसरिया बैग, काला धार्मिक प्रिंट, काला किनारा और कपड़े की पट्टी / Saffron bag, black devotional print, black edging and fabric strap',
                    'Colour / रंग' => 'केसरिया / Saffron',
                    'Design / डिजाइन' => 'धार्मिक छपाई (महामंत्र) / Devotional print',
                    'Form / स्वरूप' => 'गोमुखी जप बैग / Japa bag',
                    'Strap / पट्टी' => 'कपड़े की पट्टी / Fabric strap',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],

            // 27. Black Bead Japa Mala
            [
                'id' => 27,
                'name' => 'Black Bead Japa Mala',
                'name_hindi' => 'ब्लैक बीड जप माला',
                'slug' => 'black-bead-japa-mala',
                'sku' => 'DG-BJM-27',
                'subtitle' => 'मैट काले गोल मोती, धागा और सुनहरा-पीला तस्सल · Matte-Looking Black Round Beads, Thread & Golden-Yellow Tassel',
                'short_desc' => 'शनि एवं भैरव उपासना और सुरक्षा जप के लिए 108 मनकों वाली मैट ब्लैक बीड जप माला। Matte appearance black round beads with a golden yellow tassel for disciplined japa meditation.',
                'english_article' => 'Matte-looking black round beads and a golden-yellow thread tassel give this mala a simple, clearly defined appearance. The photograph shows it arranged in several coils. Those who prefer a dark-coloured japa mala can consider its texture, grip and ease of handling. The bead material and total count cannot be established from the photograph alone, so request those details before purchasing. Avoid pulling the thread and store the mala separately in a clean place after use.',
                'hindi_article' => 'मैट दिखाई देने वाले काले गोल मोती और सुनहरे-पीले धागे का तस्सल इस माला को सादा लेकिन स्पष्ट रूप देते हैं। तस्वीर में माला कई घेरों में रखी गई है। गहरे रंग की जप माला पसंद करने वाले इसकी बनावट, पकड़ और उपयोग की सुविधा देखकर चुनाव कर सकते हैं। केवल फोटो से मोतियों की सामग्री या संख्या निश्चित नहीं की जा सकती। खरीदने से पहले संबंधित विवरण लें। धागे को खींचने से बचाएँ और उपयोग के बाद माला को अलग, साफ स्थान पर रखें।',
                'components' => 'मैट काले गोल मोती, धागा और सुनहरा-पीला तस्सल / Matte-looking black round beads, thread and golden-yellow tassel',
                'care_guide' => 'धागे को खींचने से बचाएँ और उपयोग के बाद माला को अलग, साफ स्थान पर रखें। Avoid pulling thread and store separately.',
                'price' => 1299,
                'sale_price' => 799,
                'is_featured' => false,
                'categories' => ['Japa Malas', 'Sacred Essentials'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'मैट काले गोल मोती, धागा और सुनहरा-पीला तस्सल / Matte-looking black round beads, thread and golden-yellow tassel',
                    'Colour / रंग' => 'काला / Black',
                    'Form / स्वरूप' => 'जप माला / Beaded mala',
                    'Finish / फिनिश' => 'मैट स्वरूप / Matte appearance',
                    'Tassel / तस्सल' => 'सुनहरा-पीला तस्सल / Golden yellow',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],

            // 28. Wooden Bead Mala with Hanuman Pendant
            [
                'id' => 28,
                'name' => 'Wooden Bead Mala with Hanuman Pendant',
                'name_hindi' => 'हनुमान पेंडेंट वाली लकड़ी के मोतियों की माला',
                'slug' => 'wooden-bead-mala-with-hanuman-pendant',
                'sku' => 'DG-WHP-28',
                'subtitle' => 'हल्के बेलनाकार मोती, छोटे डिस्क और आयताकार हनुमान पेंडेंट · Light Barrel Beads, Small Discs & Rectangular Hanuman Pendant',
                'short_desc' => 'संकटमोचन श्री हनुमान जी के चित्र एवं \'जय श्री राम\' मंत्रयुक्त नक्काशीदार काष्ठ पेंडेंट वाली पवित्र कंठी माला। Devotional wooden bead necklace featuring natural carved barrel beads and an engraved rectangular Hanumanji pendant.',
                'english_article' => 'Light wood-toned barrel beads, small disc spacers and a rectangular Hanuman pendant are the main features of this mala. Devotional imagery and Devanagari lettering are visible on the pendant. Those who enjoy traditional motifs can consider it for wearing or gifting. The photograph does not confirm the exact wood species, so it should not automatically be described as Tulsi or sandalwood. Avoid soaking the pendant and beads, and use a soft, dry cloth for cleaning.',
                'hindi_article' => 'हल्के लकड़ी जैसे रंग के बेलनाकार मोती, बीच में छोटे डिस्क और आयताकार हनुमान पेंडेंट इस माला की मुख्य विशेषताएँ हैं। पेंडेंट पर धार्मिक चित्र और देवनागरी लेखन दिखाई देता है। पारंपरिक प्रतीक वाला आभूषण पसंद करने वाले इसे पहनने या उपहार देने के लिए चुन सकते हैं। तस्वीर लकड़ी की सटीक प्रजाति की पुष्टि नहीं करती, इसलिए इसे स्वतः तुलसी या चंदन न मानें। पेंडेंट और मोतियों को पानी में भिगोने से बचाएँ तथा सफाई में सूखे, मुलायम कपड़े का उपयोग करें।',
                'components' => 'हल्के बेलनाकार मोती, छोटे डिस्क और आयताकार हनुमान पेंडेंट / Light barrel beads, small discs and rectangular Hanuman pendant',
                'care_guide' => 'पेंडेंट और मोतियों को पानी में भिगोने से बचाएँ तथा सूखे कपड़े से साफ करें। Avoid soaking in water; clean with dry cloth.',
                'price' => 1499,
                'sale_price' => 899,
                'is_featured' => true,
                'categories' => ['Sacred Essentials', 'Pendants & Amulets', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'हल्के बेलनाकार मोती, छोटे डिस्क और आयताकार हनुमान पेंडेंट / Light barrel beads, small discs and rectangular Hanuman pendant',
                    'Colour / रंग' => 'प्राकृतिक लकड़ी का रंग / Natural wood tones',
                    'Bead Form / बीड स्वरूप' => 'बेलनाकार और डिस्क / Barrel & disc',
                    'Pendant / पेंडेंट' => 'हनुमान जी चित्र एवं राम नाम / Hanuman motif & Ram Naam',
                    'Style / शैली' => 'धार्मिक माला / Devotional mala',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],

            // 29. Rudraksha Japa Mala
            [
                'id' => 29,
                'name' => 'Rudraksha Japa Mala',
                'name_hindi' => 'रुद्राक्ष जप माला',
                'slug' => 'rudraksha-japa-mala',
                'sku' => 'DG-RJM-29',
                'subtitle' => 'छोटे भूरे रुद्राक्ष मोती, गाँठें और सुनहरा-पीला तस्सल · Small Brown Rudraksha Beads, Knots & Golden-Yellow Tassel',
                'short_desc' => 'महादेव शिव की कृपा और मंत्र साधना के लिए पारंपरिक 108 मनकों वाली प्रामाणिक प्राकृतिक रुद्राक्ष जप माला। Authentic knotted natural Rudraksha beads strung with traditional yellow tassel for daily meditation and spiritual awakening.',
                'english_article' => 'Small, textured brown Rudraksha beads and a golden-yellow tassel give this mala a traditional appearance. Its construction looks different from the other mala with thick red thread separators. It can be chosen according to personal japa traditions or prayer preferences. As the photograph shows it coiled, confirm the total bead count and length separately. Do not infer a particular mukhi or origin from the image. Check the knots before use and prevent the thread from becoming tangled during storage.',
                'hindi_article' => 'भूरे रंग के छोटे, बनावटदार रुद्राक्ष मोतियों और सुनहरे-पीले तस्सल वाली यह माला पारंपरिक रूप प्रस्तुत करती है। लाल धागे के मोटे विभाजकों वाली दूसरी माला से इसका डिजाइन अलग दिखाई देता है। इसे अपनी जप-परंपरा या पूजा की पसंद के अनुसार चुना जा सकता है। फोटो में माला लपेटकर रखी है, इसलिए मोतियों की कुल संख्या और लंबाई की पुष्टि अलग से लें। किसी विशेष मुखी या उत्पत्ति का दावा फोटो से न मानें। उपयोग से पहले गाँठें देखें और संग्रह में धागे को उलझने से बचाएँ।',
                'components' => 'छोटे भूरे रुद्राक्ष मोती, गाँठें और सुनहरा-पीला तस्सल / Small brown Rudraksha beads, knots and golden-yellow tassel',
                'care_guide' => 'उपयोग से पहले गाँठें देखें और धागे को उलझने से बचाएँ। Check knots before use and prevent tangling.',
                'price' => 1699,
                'sale_price' => 1199,
                'is_featured' => true,
                'categories' => ['Rudraksha Malas', 'Japa Malas', 'Sacred Essentials', 'Best Sellers'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'छोटे भूरे रुद्राक्ष मोती, गाँठें और सुनहरा-पीला तस्सल / Small brown Rudraksha beads, knots and golden-yellow tassel',
                    'Colour / रंग' => 'भूरा / Brown',
                    'Beads / मोती' => 'बनावटदार रुद्राक्ष / Textured Rudraksha',
                    'Form / स्वरूप' => 'गाँठदार माला / Knotted mala',
                    'Tassel / तस्सल' => 'सुनहरा-पीला तस्सल / Golden yellow',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],

            // 30. Grey Bead Mala with Rudraksha
            [
                'id' => 30,
                'name' => 'Grey Bead Mala with Rudraksha',
                'name_hindi' => 'रुद्राक्ष के साथ ग्रे बीड माला',
                'slug' => 'grey-bead-mala-with-rudraksha',
                'sku' => 'DG-GBM-30',
                'subtitle' => 'ग्रे-बेज अंडाकार मोती, रुद्राक्ष जैसा अंतिम मोती और लाल तस्सल · Grey-Beige Oval Beads, Rudraksha-Like End Bead & Red Tassel',
                'short_desc' => 'प्राकृतिक ग्रे-बेज अंडाकार मनकों और मुख्य रुद्राक्ष गुरु मनके तथा लाल तस्सल वाली विशिष्ट जप माला। Natural grey and beige irregular oval seed/stone beads anchored with a textured Rudraksha end bead and red tassel.',
                'english_article' => 'Irregular oval beads in grey and pale beige distinguish this mala from the others in the collection. A brown textured end bead resembling Rudraksha and a short red tassel are its main finishing details. Differences in shade create visual variation throughout the design. Clarify the main beads\' actual material and consider how comfortably they can be handled during japa. A seed or stone species cannot be established from the photograph alone. Avoid pulling the thread or tassel and store the mala in a clean, dry place.',
                'hindi_article' => 'धूसर और हल्के बेज रंग के अनियमित अंडाकार मोती इस माला को दूसरी मालाओं से अलग बनाते हैं। अंत में लगा भूरा रुद्राक्ष जैसा बनावटदार मोती और छोटा लाल तस्सल इसकी मुख्य दृश्य पहचान हैं। अलग-अलग शेड पूरे डिजाइन में स्वाभाविक रंग-अंतर दिखाते हैं। इसे चुनते समय मोतियों की वास्तविक सामग्री और जप में पकड़ की सुविधा समझें। फोटो के आधार पर बीज या पत्थर की प्रजाति निश्चित नहीं की जा सकती। धागे और तस्सल को खींचने से बचाएँ तथा साफ, सूखी जगह रखें।',
                'components' => 'ग्रे-बेज अंडाकार मोती, रुद्राक्ष जैसा अंतिम मोती और लाल तस्सल / Grey-beige oval beads, Rudraksha-like end bead and red tassel',
                'care_guide' => 'धागे और तस्सल को खींचने से बचाएँ तथा साफ, सूखी जगह रखें। Avoid pulling thread or tassel and store in clean dry place.',
                'price' => 1599,
                'sale_price' => 1099,
                'is_featured' => false,
                'categories' => ['Sacred Essentials', 'Japa Malas'],
                'zodiac_sign' => null,
                'specs' => [
                    'Components / हिस्से' => 'ग्रे-बेज अंडाकार मोती, रुद्राक्ष जैसा अंतिम मोती और लाल तस्सल / Grey-beige oval beads, Rudraksha-like end bead and red tassel',
                    'Colour / रंग' => 'धूसर और बेज / Grey & beige',
                    'Bead Form / बीड स्वरूप' => 'अनियमित अंडाकार / Irregular oval',
                    'End Bead / अंतिम मोती' => 'रुद्राक्ष गुरु मनका / Rudraksha end bead',
                    'Tassel / तस्सल' => 'लाल तस्सल / Red tassel',
                    'Detail Source / विवरण का आधार' => 'मूल फोटो आधारित विवरण / Product details based on supplied photograph.',
                ],
            ],
        ];
    }
}
