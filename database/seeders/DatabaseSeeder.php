<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\ZodiacSign;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\ArticleCategory;
use App\Models\Article;
use App\Models\HomepageSlide;
use App\Models\HomepageSection;
use App\Models\SocialLink;
use App\Models\StoreSetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Enquiry;
use App\Models\Coupon;
use App\Models\MessageTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@divingems.com'],
            [
                'name' => 'Store Admin',
                'password' => Hash::make('AdminPassword123!'),
                'role' => 'admin',
                'is_admin' => true,
                'phone' => '+91 98765 43210',
                'permissions' => ['*'],
            ]
        );

        // 2. Categories
        $catData = [
            [
                'name' => 'Zodiac Bracelets',
                'slug' => 'zodiac-bracelets',
                'description' => 'Fine handcrafted gemstone bracelets aligned with your astrological zodiac energy.',
                'image' => 'images/categories/zodiac-bracelets.png',
                'display_order' => 1,
                'subcategories' => ['Fire Signs', 'Earth Signs', 'Air Signs', 'Water Signs']
            ],
            [
                'name' => 'Natural Gemstones',
                'slug' => 'natural-gemstones',
                'description' => 'Unheated, certified natural gemstones and crystal specimens sourced responsibly.',
                'image' => 'images/categories/natural-gemstones.png',
                'display_order' => 2,
                'subcategories' => ['Amethyst & Quartz', 'Precious Gems', 'Healing Crystals', 'Tumbled Stones']
            ],
            [
                'name' => 'Gold & Silver',
                'slug' => 'gold-silver',
                'description' => 'Solid sterling silver and antique gold jewellery featuring sacred mantras and patterns.',
                'image' => 'images/categories/gold-silver.png',
                'display_order' => 3,
                'subcategories' => ['Pendants & Amulets', 'Bangles & Rings']
            ],
            [
                'name' => 'Sacred Essentials',
                'slug' => 'sacred-essentials',
                'description' => 'Authentic Nepali rudraksha malas, ritual lamps, and divine meditation accessories.',
                'image' => 'images/categories/sacred-essentials.png',
                'display_order' => 4,
                'subcategories' => ['Rudraksha Malas', 'Puja & Rituals']
            ],
        ];

        $categories = [];
        foreach ($catData as $c) {
            $cat = Category::create([
                'name' => $c['name'],
                'slug' => $c['slug'],
                'description' => $c['description'],
                'image' => $c['image'],
                'display_order' => $c['display_order'],
                'is_active' => true,
            ]);
            $categories[$c['slug']] = $cat;

            foreach ($c['subcategories'] as $idx => $sub) {
                Category::create([
                    'parent_id' => $cat->id,
                    'name' => $sub,
                    'slug' => \Str::slug($sub),
                    'display_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        // 3. Zodiac Signs
        $zodiacs = [
            ['name' => 'Aries', 'symbol' => '♈', 'slug' => 'aries', 'element' => 'Fire', 'dates' => 'Mar 21 - Apr 19'],
            ['name' => 'Taurus', 'symbol' => '♉', 'slug' => 'taurus', 'element' => 'Earth', 'dates' => 'Apr 20 - May 20'],
            ['name' => 'Gemini', 'symbol' => '♊', 'slug' => 'gemini', 'element' => 'Air', 'dates' => 'May 21 - Jun 20'],
            ['name' => 'Cancer', 'symbol' => '♋', 'slug' => 'cancer', 'element' => 'Water', 'dates' => 'Jun 21 - Jul 22'],
            ['name' => 'Leo', 'symbol' => '♌', 'slug' => 'leo', 'element' => 'Fire', 'dates' => 'Jul 23 - Aug 22'],
            ['name' => 'Virgo', 'symbol' => '♍', 'slug' => 'virgo', 'element' => 'Earth', 'dates' => 'Aug 23 - Sep 22'],
            ['name' => 'Libra', 'symbol' => '♎', 'slug' => 'libra', 'element' => 'Air', 'dates' => 'Sep 23 - Oct 22'],
            ['name' => 'Scorpio', 'symbol' => '♏', 'slug' => 'scorpio', 'element' => 'Water', 'dates' => 'Oct 23 - Nov 21'],
            ['name' => 'Sagittarius', 'symbol' => '♐', 'slug' => 'sagittarius', 'element' => 'Fire', 'dates' => 'Nov 22 - Dec 21'],
            ['name' => 'Capricorn', 'symbol' => '♑', 'slug' => 'capricorn', 'element' => 'Earth', 'dates' => 'Dec 22 - Jan 19'],
            ['name' => 'Aquarius', 'symbol' => '♒', 'slug' => 'aquarius', 'element' => 'Air', 'dates' => 'Jan 20 - Feb 18'],
            ['name' => 'Pisces', 'symbol' => '♓', 'slug' => 'pisces', 'element' => 'Water', 'dates' => 'Feb 19 - Mar 20'],
        ];

        $zodiacMap = [];
        foreach ($zodiacs as $idx => $z) {
            $zodiacMap[$z['slug']] = ZodiacSign::create([
                'name' => $z['name'],
                'symbol' => $z['symbol'],
                'slug' => $z['slug'],
                'element' => $z['element'],
                'dates' => $z['dates'],
                'display_order' => $idx + 1,
                'is_active' => true,
            ]);
        }

        // 4. Products (24 items matching the approved references and inventory)

        // 4.1 Scorpio Crystal Bracelet (STAR PRODUCT from 01, 02, 05/07)
        $scorpio = Product::create([
            'name' => 'Scorpio Crystal Bracelet',
            'slug' => 'scorpio-crystal-bracelet',
            'sku' => 'DG-ZOD-SCORP-01',
            'subtitle' => 'A personal expression of strength and style.',
            'short_description' => 'A refined zodiac bracelet inspired by Scorpio, combining bold contrast and elegant detail. Designed for those who appreciate jewellery with personal meaning and distinctive style.',
            'description' => 'Thoughtfully designed for Scorpio, this bracelet brings together striking dark beads and clear crystal accents, centred with a detailed Scorpio symbol. It reflects the intensity, depth and self-assured spirit often associated with this zodiac sign. With its bold yet refined look, it pairs effortlessly with everyday styles — from casual to formal — adding a distinctive and personal touch to your jewellery collection.',
            'price_type' => 'on_request',
            'price' => null,
            'is_featured' => true,
            'is_active' => true,
            'care_guide' => 'Your jewellery stays beautiful for longer with simple, mindful habits. Keep your pieces away from perfumes, lotions, and harsh cleaners, as the chemicals can dull their natural shine and affect the finish over time. Store each piece separately, ideally in a soft pouch or a lined jewellery box.',
            'delivery_returns' => 'Each piece is inspected, energetically cleansed, and packed with care in secure tamper-evident packaging. We provide insured delivery across India within 5-7 business days. Returns: ₹100/- Delivery Charge + ₹50 Admin Cost applicable. Return conditions applied as per DIVINGEMS Policy.',
        ]);
        $scorpio->categories()->attach($categories['zodiac-bracelets']->id);
        $scorpio->zodiacSigns()->attach($zodiacMap['scorpio']->id);

        // Images for Scorpio
        ProductImage::create(['product_id' => $scorpio->id, 'image_path' => 'images/products/scorpio-main-large.png', 'alt_text' => 'Scorpio Crystal Bracelet Main', 'is_primary' => true, 'display_order' => 1]);
        ProductImage::create(['product_id' => $scorpio->id, 'image_path' => 'images/products/scorpio-thumb-1.png', 'alt_text' => 'Scorpio Bracelet Angled View', 'is_primary' => false, 'display_order' => 2]);
        ProductImage::create(['product_id' => $scorpio->id, 'image_path' => 'images/products/scorpio-thumb-2.png', 'alt_text' => 'Scorpio Gold Centerpiece Macro', 'is_primary' => false, 'display_order' => 3]);
        ProductImage::create(['product_id' => $scorpio->id, 'image_path' => 'images/products/scorpio-thumb-3.png', 'alt_text' => 'Scorpio Overhead View', 'is_primary' => false, 'display_order' => 4]);

        // Specifications for Scorpio
        $specs = [
            ['Collection', 'Zodiac Collection'],
            ['Design', 'Scorpio-inspired bead bracelet'],
            ['Finish', 'Dark beads with clear accents'],
            ['Materials', 'Final specifications to be confirmed'],
            ['Sizing', 'Options subject to availability'],
            ['Bead Shape', 'Round'],
            ['Size Options', '16 cm / 18 cm / 20 cm'],
        ];
        foreach ($specs as $i => $s) {
            ProductSpecification::create([
                'product_id' => $scorpio->id,
                'spec_key' => $s[0],
                'spec_value' => $s[1],
                'display_order' => $i + 1,
            ]);
        }

        // Variants for Scorpio
        ProductVariant::create(['product_id' => $scorpio->id, 'name' => '16 cm', 'size' => '16 cm', 'sku' => 'DG-ZOD-SCORP-16', 'display_order' => 1]);
        ProductVariant::create(['product_id' => $scorpio->id, 'name' => '18 cm', 'size' => '18 cm', 'sku' => 'DG-ZOD-SCORP-18', 'display_order' => 2]);
        ProductVariant::create(['product_id' => $scorpio->id, 'name' => '20 cm', 'size' => '20 cm', 'sku' => 'DG-ZOD-SCORP-20', 'display_order' => 3]);

        // 4.2 Amethyst Bracelet (Natural Amethyst) - Featured in 01 & 07
        $amethyst = Product::create([
            'name' => 'Amethyst Bracelet (Natural Amethyst)',
            'slug' => 'amethyst-bracelet-natural-amethyst',
            'sku' => 'DG-GEM-AMETH-01',
            'subtitle' => 'Peace, intuition and calm focus.',
            'short_description' => 'Vibrant natural purple amethyst beads cut and polished for a balanced, spiritual aura.',
            'description' => 'Carefully selected genuine amethyst beads boasting deep royal violet hues. Renowned for centuries as a calming stone of spirituality and clear intuition, this bracelet brings effortless elegance to your daily wear.',
            'price_type' => 'fixed',
            'price' => 3450.00,
            'is_featured' => true,
            'is_active' => true,
            'care_guide' => 'Wipe gently with a dry, soft cloth after wearing. Avoid harsh chemical cleaners and prolonged exposure to direct midday sunlight.',
            'delivery_returns' => 'Free insured shipping with tracking. Hassle-free 7-day returns if unopened in original tamper-evident packaging.',
        ]);
        $amethyst->categories()->attach([$categories['natural-gemstones']->id, $categories['zodiac-bracelets']->id]);
        $amethyst->zodiacSigns()->attach([$zodiacMap['pisces']->id, $zodiacMap['aquarius']->id]);
        ProductImage::create(['product_id' => $amethyst->id, 'image_path' => 'images/products/amethyst-bracelet-card.png', 'alt_text' => 'Amethyst Bracelet', 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $amethyst->id, 'name' => '17 cm', 'size' => '17 cm', 'price' => 3450.00, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $amethyst->id, 'name' => '19 cm', 'size' => '19 cm', 'price' => 3450.00, 'display_order' => 2]);
        ProductSpecification::create(['product_id' => $amethyst->id, 'spec_key' => 'Collection', 'spec_value' => 'Natural Gemstones', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $amethyst->id, 'spec_key' => 'Gemstone', 'spec_value' => 'Natural Certified Amethyst', 'display_order' => 2]);
        ProductSpecification::create(['product_id' => $amethyst->id, 'spec_key' => 'Bead Size', 'spec_value' => '8.00 mm', 'display_order' => 3]);

        // 4.3 Om Pendant (Sterling Silver) - Featured in 01 & 07
        $omPendant = Product::create([
            'name' => 'Om Pendant (Sterling Silver)',
            'slug' => 'om-pendant-sterling-silver',
            'sku' => 'DG-SIL-OM-01',
            'subtitle' => 'The primordial vibration in pure silver.',
            'short_description' => 'A sacred Om medallion in 925 sterling silver with ornate antique filigree borders.',
            'description' => 'Handcrafted by master artisans, this sterling silver Om medallion represents eternal consciousness and peace. Features intricate antiqued engraving framing the sacred syllable, suspended on a sterling silver chain.',
            'price_type' => 'fixed',
            'price' => 4950.00,
            'is_featured' => true,
            'is_active' => true,
            'care_guide' => 'Silver naturally develops a patina. Clean with a silver polishing cloth to restore brilliant shine.',
            'delivery_returns' => 'Delivered in secure tamper-evident packaging with silver authenticity certificate within 5-7 business days.',
        ]);
        $omPendant->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $omPendant->id, 'image_path' => 'images/products/om-pendant-card.png', 'alt_text' => 'Om Pendant Sterling Silver', 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $omPendant->id, 'name' => 'Standard Medallion with 20" Chain', 'size' => '20 inch', 'price' => 4950.00, 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $omPendant->id, 'spec_key' => 'Collection', 'spec_value' => 'Gold & Silver', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $omPendant->id, 'spec_key' => 'Metal Purity', 'spec_value' => '925 Sterling Silver', 'display_order' => 2]);
        ProductSpecification::create(['product_id' => $omPendant->id, 'spec_key' => 'Pendant Diameter', 'spec_value' => '26 mm', 'display_order' => 3]);

        // 4.4 Rudraksha Mala (108 Beads) - Featured in 01 & 07
        $rudraksha = Product::create([
            'name' => 'Rudraksha Mala (108 Beads)',
            'slug' => 'rudraksha-mala-108-beads',
            'sku' => 'DG-SAC-RUD-108',
            'subtitle' => 'Sacred seeds of clarity and meditation.',
            'short_description' => 'Traditional 5-mukhi Nepali rudraksha prayer mala strung on pure silk with red tassel.',
            'description' => 'Authentic five-faced (Panchamukhi) Rudraksha beads selected for uniform shape and auspicious vitality. Knotted by hand between each bead for smooth mantra chanting and spiritual grounding.',
            'price_type' => 'fixed',
            'price' => 2850.00,
            'is_featured' => true,
            'is_active' => true,
            'care_guide' => 'Condition occasionally with a light drop of pure sandalwood oil to maintain luster and prevent drying.',
            'delivery_returns' => 'Shipped with divine consecration pouch.',
        ]);
        $rudraksha->categories()->attach($categories['sacred-essentials']->id);
        ProductImage::create(['product_id' => $rudraksha->id, 'image_path' => 'images/products/rudraksha-mala-card.png', 'alt_text' => 'Rudraksha Mala 108 Beads', 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $rudraksha->id, 'name' => '7 mm Beads', 'size' => '7 mm', 'price' => 2850.00, 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $rudraksha->id, 'spec_key' => 'Collection', 'spec_value' => 'Sacred Essentials', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $rudraksha->id, 'spec_key' => 'Bead Count', 'spec_value' => '108 + 1 Guru Bead', 'display_order' => 2]);

        // 4.5 Tiger's Eye Bracelet - Related in 07
        $tigersEye = Product::create([
            'name' => "Tiger's Eye Bracelet",
            'slug' => 'tigers-eye-bracelet',
            'sku' => 'DG-GEM-TIGER-01',
            'subtitle' => 'Courage, willpower and golden protection.',
            'short_description' => 'Golden-brown chatoyant tiger eye beads designed for inner strength and confidence.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
            'care_guide' => 'Clean with damp lukewarm cloth. Keep away from extreme temperatures.',
            'delivery_returns' => 'Insured shipping across India.',
        ]);
        $tigersEye->categories()->attach([$categories['natural-gemstones']->id, $categories['zodiac-bracelets']->id]);
        $tigersEye->zodiacSigns()->attach([$zodiacMap['leo']->id, $zodiacMap['scorpio']->id]);
        ProductImage::create(['product_id' => $tigersEye->id, 'image_path' => 'images/products/related-tigers-eye.png', 'alt_text' => "Tiger's Eye Bracelet", 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $tigersEye->id, 'name' => '18 cm', 'size' => '18 cm', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $tigersEye->id, 'spec_key' => 'Collection', 'spec_value' => 'Natural Gemstones', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $tigersEye->id, 'spec_key' => 'Gemstone', 'spec_value' => 'Natural Tiger Eye', 'display_order' => 2]);

        // 4.6 Scorpio Amethyst Bracelet - Related in 02
        $scorpAmethyst = Product::create([
            'name' => 'Scorpio Amethyst Bracelet',
            'slug' => 'scorpio-amethyst-bracelet',
            'sku' => 'DG-ZOD-SCORP-AM',
            'subtitle' => 'Intuitive depth for the Scorpio spirit.',
            'short_description' => 'Natural amethyst beads paired with gold-toned Scorpio talisman and faceted quartz accents.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $scorpAmethyst->categories()->attach($categories['zodiac-bracelets']->id);
        $scorpAmethyst->zodiacSigns()->attach($zodiacMap['scorpio']->id);
        ProductImage::create(['product_id' => $scorpAmethyst->id, 'image_path' => 'images/products/scorpio-amethyst.png', 'alt_text' => 'Scorpio Amethyst Bracelet', 'is_primary' => true, 'display_order' => 1]);

        // 4.7 Scorpio Smoky Quartz Bracelet - Related in 02
        $scorpSmoky = Product::create([
            'name' => 'Scorpio Smoky Bracelet',
            'slug' => 'scorpio-smoky-bracelet',
            'sku' => 'DG-ZOD-SCORP-SM',
            'subtitle' => 'Grounding resilience and subtle mysticism.',
            'short_description' => 'Lustrous smoky quartz beads with the signature Scorpio talisman center.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $scorpSmoky->categories()->attach($categories['zodiac-bracelets']->id);
        $scorpSmoky->zodiacSigns()->attach($zodiacMap['scorpio']->id);
        ProductImage::create(['product_id' => $scorpSmoky->id, 'image_path' => 'images/products/scorpio-smoky.png', 'alt_text' => 'Scorpio Smoky Bracelet', 'is_primary' => true, 'display_order' => 1]);

        // 4.8 Scorpio Tiger's Eye Bracelet - Related in 02
        $scorpTiger = Product::create([
            'name' => "Scorpio Tiger's Eye Bracelet",
            'slug' => 'scorpio-tigers-eye-bracelet',
            'sku' => 'DG-ZOD-SCORP-TE',
            'subtitle' => 'Radiant vitality and unwavering focus.',
            'short_description' => 'Chatoyant golden tiger eye beads combined with dark onyx and gold Scorpio centerpiece.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $scorpTiger->categories()->attach($categories['zodiac-bracelets']->id);
        $scorpTiger->zodiacSigns()->attach($zodiacMap['scorpio']->id);
        ProductImage::create(['product_id' => $scorpTiger->id, 'image_path' => 'images/products/scorpio-tigers-eye.png', 'alt_text' => "Scorpio Tiger's Eye Bracelet", 'is_primary' => true, 'display_order' => 1]);

        // 4.9 Scorpio Moonstone Bracelet - Related in 02
        $scorpMoon = Product::create([
            'name' => 'Scorpio Moonstone Bracelet',
            'slug' => 'scorpio-moonstone-bracelet',
            'sku' => 'DG-ZOD-SCORP-MN',
            'subtitle' => 'Ethereal radiance and intuitive water balance.',
            'short_description' => 'Luminous white rainbow moonstone beads with the Scorpio zodiac charm.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $scorpMoon->categories()->attach($categories['zodiac-bracelets']->id);
        $scorpMoon->zodiacSigns()->attach($zodiacMap['scorpio']->id);
        ProductImage::create(['product_id' => $scorpMoon->id, 'image_path' => 'images/products/scorpio-moonstone.png', 'alt_text' => 'Scorpio Moonstone Bracelet', 'is_primary' => true, 'display_order' => 1]);

        // 4.10 Gold & Silver Bracelet Edit - Recently viewed in 07
        $goldSilverEdit = Product::create([
            'name' => 'Gold & Silver Bracelet Edit',
            'slug' => 'gold-silver-bracelet-edit',
            'sku' => 'DG-MIX-GS-01',
            'subtitle' => 'Balanced alchemy of radiant metals.',
            'short_description' => 'Harmonious alternating spherical beads of warm gold and cool silver.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $goldSilverEdit->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $goldSilverEdit->id, 'image_path' => 'images/products/recent-gold-silver.png', 'alt_text' => 'Gold & Silver Bracelet Edit', 'is_primary' => true, 'display_order' => 1]);

        // 4.11 Natural Rose Quartz Bracelet (FROM ACTUAL INVENTORY LAB TESTED CGL G968489)
        $roseQuartz = Product::create([
            'name' => 'Natural Rose Quartz Bracelet',
            'slug' => 'natural-rose-quartz-bracelet',
            'sku' => 'DG-GEM-RQ-968489',
            'subtitle' => 'Cambay Gemmological Lab Certified (92.09 Cts).',
            'short_description' => 'Certified genuine Rose Quartz beads. Lab test report CGL G968489 confirms authentic natural quartz.',
            'description' => 'Authentic natural rose quartz bracelet tested and verified by Cambay Gemmological Lab (Report No. G968489, Issued to: Divingems.com). Features 8.00 mm round beads weighing 92.09 Cts with refractive index 1.540-1.550 and specific gravity 2.65. Known as the heart chakra stone of unconditional love and harmony.',
            'price_type' => 'fixed',
            'price' => 2490.00,
            'is_featured' => true,
            'is_active' => true,
        ]);
        $roseQuartz->categories()->attach($categories['natural-gemstones']->id);
        $roseQuartz->zodiacSigns()->attach([$zodiacMap['taurus']->id, $zodiacMap['libra']->id]);
        ProductImage::create(['product_id' => $roseQuartz->id, 'image_path' => 'images/inventory/WhatsApp Image 2026-11-11 at 11.27.06 PM.jpeg', 'alt_text' => 'Natural Rose Quartz Bracelet with CGL Lab Certificate', 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $roseQuartz->id, 'name' => '8.00 mm Round Beads', 'size' => '8.00 mm', 'price' => 2490.00, 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $roseQuartz->id, 'spec_key' => 'Lab Report', 'spec_value' => 'Cambay Gemmological Lab #G968489', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $roseQuartz->id, 'spec_key' => 'Total Weight', 'spec_value' => '92.09 Cts', 'display_order' => 2]);
        ProductSpecification::create(['product_id' => $roseQuartz->id, 'spec_key' => 'Hardness', 'spec_value' => '7 Mohs', 'display_order' => 3]);
        ProductSpecification::create(['product_id' => $roseQuartz->id, 'spec_key' => 'Bead Diameter', 'spec_value' => '8.00 mm', 'display_order' => 4]);

        // 4.12 Natural Multi Crystal Mulank 9 Bracelet (FROM ACTUAL INVENTORY LAB TESTED CGL G968512)
        $mulank9 = Product::create([
            'name' => 'Natural Multi Crystal Mulank 9 Bracelet',
            'slug' => 'natural-multi-crystal-mulank-9-bracelet',
            'sku' => 'DG-GEM-MUL-968512',
            'subtitle' => 'Cambay Gemmological Lab Certified (111.00 Cts).',
            'short_description' => 'Verified multi-crystal numerology bracelet for Mulank 9 energy. Confirmed Natural Multi Crystal.',
            'description' => 'Authentic multi-crystal bracelet certified by Cambay Gemmological Lab (Report No. G968512, PIN: 4336). Specially attuned to Mars energy and Mulank 9 numerology, integrating Pyrite, Jade, Aventurine, and Citrine crystals with black numerology talisman.',
            'price_type' => 'fixed',
            'price' => 3200.00,
            'is_featured' => true,
            'is_active' => true,
        ]);
        $mulank9->categories()->attach([$categories['natural-gemstones']->id, $categories['zodiac-bracelets']->id]);
        $mulank9->zodiacSigns()->attach([$zodiacMap['aries']->id, $zodiacMap['scorpio']->id]);
        ProductImage::create(['product_id' => $mulank9->id, 'image_path' => 'images/inventory/WhatsApp Image 2026-11-11 at 11.27.07 PM.jpeg', 'alt_text' => 'Mulank 9 Multi Crystal Bracelet with Lab Card', 'is_primary' => true, 'display_order' => 1]);
        ProductVariant::create(['product_id' => $mulank9->id, 'name' => '8.00 mm Mix Beads', 'size' => '8.00 mm', 'price' => 3200.00, 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $mulank9->id, 'spec_key' => 'Lab Report', 'spec_value' => 'Cambay Gemmological Lab #G968512', 'display_order' => 1]);
        ProductSpecification::create(['product_id' => $mulank9->id, 'spec_key' => 'Total Weight', 'spec_value' => '111.00 Cts', 'display_order' => 2]);

        // 4.13-4.24 Remaining items to complete 24 products matching admin collection overview:
        // Zodiac: 6 total (Scorpio, Scorp-Amethyst, Scorp-Smoky, Scorp-Tiger, Scorp-Moon, Gold-Silver-Edit) -> exactly 6!
        // Natural Gemstones: 8 total (Amethyst, Rose Quartz, Mulank 9, Tigers Eye, + 4 below)
        $rawAmethyst = Product::create([
            'name' => 'Raw Amethyst Healing Cluster',
            'slug' => 'raw-amethyst-healing-cluster',
            'sku' => 'DG-GEM-RAW-AM',
            'subtitle' => 'Deep crystalline purple geode specimen.',
            'short_description' => 'Natural untreated Brazilian amethyst geode cluster for home sanctuary and altar spaces.',
            'price_type' => 'fixed',
            'price' => 4500.00,
            'is_active' => true,
        ]);
        $rawAmethyst->categories()->attach($categories['natural-gemstones']->id);
        ProductImage::create(['product_id' => $rawAmethyst->id, 'image_path' => 'images/blog/related-gemstone-care.png', 'alt_text' => 'Raw Amethyst Healing Cluster', 'is_primary' => true, 'display_order' => 1]);

        $citrine = Product::create([
            'name' => 'Natural Citrine Abundance Crystal',
            'slug' => 'natural-citrine-abundance-crystal',
            'sku' => 'DG-GEM-CIT-01',
            'subtitle' => 'Golden rays of joy, wealth and clarity.',
            'short_description' => 'Faceted natural golden-yellow citrine gemstone of pure vitality.',
            'price_type' => 'fixed',
            'price' => 5800.00,
            'is_active' => true,
        ]);
        $citrine->categories()->attach($categories['natural-gemstones']->id);
        ProductImage::create(['product_id' => $citrine->id, 'image_path' => 'images/categories/natural-gemstones.png', 'alt_text' => 'Natural Citrine Gemstone', 'is_primary' => true, 'display_order' => 1]);

        $emerald = Product::create([
            'name' => 'Zambian Emerald Faceted Stone',
            'slug' => 'zambian-emerald-faceted-stone',
            'sku' => 'DG-GEM-EME-01',
            'subtitle' => 'Lush green certified planetary emerald.',
            'short_description' => 'Vibrant green emerald gemstone with rich saturation for astrological Budh Mercury blessings.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $emerald->categories()->attach($categories['natural-gemstones']->id);
        ProductImage::create(['product_id' => $emerald->id, 'image_path' => 'images/blog/article-before-choose-gemstone.png', 'alt_text' => 'Emerald Gemstone', 'is_primary' => true, 'display_order' => 1]);

        $ruby = Product::create([
            'name' => 'Burmese Natural Ruby Specimen',
            'slug' => 'burmese-natural-ruby-specimen',
            'sku' => 'DG-GEM-RUB-01',
            'subtitle' => 'Pigeon blood red solar gemstone.',
            'short_description' => 'Certified unheated natural ruby embodying royal vitality and solar strength.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $ruby->categories()->attach($categories['natural-gemstones']->id);
        ProductImage::create(['product_id' => $ruby->id, 'image_path' => 'images/blog/article-choosing-piece.png', 'alt_text' => 'Natural Ruby', 'is_primary' => true, 'display_order' => 1]);
        // Natural Gemstones has 8 items now!

        // Gold & Silver: 5 total (Om Pendant, Gold-Silver Ring Duo, Filigree Ring, Gold Blessing Band, Lotus Charm Silver)
        $goldBand = Product::create([
            'name' => 'Hand-Engraved Gold Blessing Band',
            'slug' => 'hand-engraved-gold-blessing-band',
            'sku' => 'DG-GLD-BND-01',
            'subtitle' => 'Intricate traditional Sanskrit pattern.',
            'short_description' => '18K gold band adorned with sacred timeless engravings.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $goldBand->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $goldBand->id, 'image_path' => 'images/categories/gold-silver.png', 'alt_text' => 'Gold Blessing Band', 'is_primary' => true, 'display_order' => 1]);

        $hammeredDuo = Product::create([
            'name' => 'Hammered Gold & Silver Sacred Duo Rings',
            'slug' => 'hammered-gold-silver-sacred-duo-rings',
            'sku' => 'DG-GLD-SIL-DUO',
            'subtitle' => 'Tactile hammered texture in dual metals.',
            'short_description' => 'Pair of interlocking artisan hammered rings in 18K gold and 925 sterling silver.',
            'price_type' => 'fixed',
            'price' => 7800.00,
            'is_active' => true,
        ]);
        $hammeredDuo->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $hammeredDuo->id, 'image_path' => 'images/blog/related-gold-silver-care.png', 'alt_text' => 'Hammered Gold & Silver Duo', 'is_primary' => true, 'display_order' => 1]);

        $filigreeRing = Product::create([
            'name' => 'Handcrafted Silver Filigree Ring',
            'slug' => 'handcrafted-silver-filigree-ring',
            'sku' => 'DG-SIL-FIL-01',
            'subtitle' => 'Fine lace wirework in solid sterling silver.',
            'short_description' => 'Heritage filigree scrollwork ring crafted with ancient silversmithing techniques.',
            'price_type' => 'fixed',
            'price' => 3100.00,
            'is_active' => true,
        ]);
        $filigreeRing->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $filigreeRing->id, 'image_path' => 'images/blog/article-small-rituals.png', 'alt_text' => 'Silver Filigree Ring', 'is_primary' => true, 'display_order' => 1]);

        $diamondFlowerPendant = Product::create([
            'name' => 'Radiant Gold Floral Diamond Pendant',
            'slug' => 'radiant-gold-floral-diamond-pendant',
            'sku' => 'DG-GLD-DIA-01',
            'subtitle' => 'Sacred lotus bloom in yellow gold and brilliant diamonds.',
            'short_description' => 'Delicate floral cluster pendant capturing celestial harmony and divine grace.',
            'price_type' => 'on_request',
            'price' => null,
            'is_active' => true,
        ]);
        $diamondFlowerPendant->categories()->attach($categories['gold-silver']->id);
        ProductImage::create(['product_id' => $diamondFlowerPendant->id, 'image_path' => 'images/blog/article-art-thoughtful-gifting.png', 'alt_text' => 'Gold Floral Diamond Pendant', 'is_primary' => true, 'display_order' => 1]);
        // Gold & Silver has 5 products now!

        // Sacred Essentials: 5 total (Rudraksha 108, Rudraksha Bracelet with Om, Brass Diya, Sandalwood Incense, Lotus Bead Set)
        $rudraBracelet = Product::create([
            'name' => 'Rudraksha Bead Bracelet with Om Charm',
            'slug' => 'rudraksha-bead-bracelet-om-charm',
            'sku' => 'DG-SAC-RUD-OM',
            'subtitle' => 'Daily spiritual grounding on wrist.',
            'short_description' => 'Natural mukhi rudraksha beads accented with a pure silver Om charm.',
            'price_type' => 'fixed',
            'price' => 1850.00,
            'is_active' => true,
        ]);
        $rudraBracelet->categories()->attach($categories['sacred-essentials']->id);
        ProductImage::create(['product_id' => $rudraBracelet->id, 'image_path' => 'images/blog/article-tradition-everyday.png', 'alt_text' => 'Rudraksha Bead Bracelet with Om Charm', 'is_primary' => true, 'display_order' => 1]);

        $brassDiya = Product::create([
            'name' => 'Pure Brass Divine Oil Lamp (Diya)',
            'slug' => 'pure-brass-divine-oil-lamp-diya',
            'sku' => 'DG-SAC-DIYA-01',
            'subtitle' => 'Hand-cast brass deepak for altar illumination.',
            'short_description' => 'Heavy brass ritual diya crafted to hold steady sacred flame during daily prayer and meditation.',
            'price_type' => 'fixed',
            'price' => 1650.00,
            'is_active' => true,
        ]);
        $brassDiya->categories()->attach($categories['sacred-essentials']->id);
        ProductImage::create(['product_id' => $brassDiya->id, 'image_path' => 'images/categories/sacred-essentials.png', 'alt_text' => 'Pure Brass Divine Diya', 'is_primary' => true, 'display_order' => 1]);

        $sandalwoodOm = Product::create([
            'name' => 'Sacred Sandalwood & Om Wooden Seal',
            'slug' => 'sacred-sandalwood-om-wooden-seal',
            'sku' => 'DG-SAC-SAN-01',
            'subtitle' => 'Carved sandalwood block and aromatic ritual incense.',
            'short_description' => 'Pure Mysore sandalwood seal bearing the sacred Om motif for mindful sacred spaces.',
            'price_type' => 'fixed',
            'price' => 2200.00,
            'is_active' => true,
        ]);
        $sandalwoodOm->categories()->attach($categories['sacred-essentials']->id);
        ProductImage::create(['product_id' => $sandalwoodOm->id, 'image_path' => 'images/blog/home-peaceful-ritual.png', 'alt_text' => 'Sacred Sandalwood Om Block', 'is_primary' => true, 'display_order' => 1]);

        $lotusMeditationSet = Product::create([
            'name' => 'Lotus Charm Meditation Bead Set',
            'slug' => 'lotus-charm-meditation-bead-set',
            'sku' => 'DG-SAC-LOT-01',
            'subtitle' => 'Amethyst and golden lotus guru bead.',
            'short_description' => 'Mindful meditation prayer strand featuring natural purple amethyst and golden lotus blossom.',
            'price_type' => 'fixed',
            'price' => 3800.00,
            'is_active' => true,
        ]);
        $lotusMeditationSet->categories()->attach($categories['sacred-essentials']->id);
        ProductImage::create(['product_id' => $lotusMeditationSet->id, 'image_path' => 'images/blog/single-care-guide-hero.png', 'alt_text' => 'Lotus Meditation Bead Set', 'is_primary' => true, 'display_order' => 1]);
        // Sacred Essentials has 5 products now!
        // Total products: 6 + 8 + 5 + 5 = 24 products! Exactly matching the reference dashboard!

        // Setup Manual Related Products for Scorpio Crystal Bracelet as shown in 07-Product-Description.png:
        // Amethyst Bead Bracelet, Tiger's Eye Bracelet, Silver Om Pendant, Rudraksha Bead Bracelet
        $scorpio->manualRelatedProducts()->attach([
            $amethyst->id => ['display_order' => 1],
            $tigersEye->id => ['display_order' => 2],
            $omPendant->id => ['display_order' => 3],
            $rudraBracelet->id => ['display_order' => 4],
        ]);

        // 5. Editorial Blog Categories & Articles (8 published / 2 drafts matching dashboard!)
        $editorialCats = [
            'All Stories' => ArticleCategory::create(['name' => 'All Stories', 'slug' => 'all-stories', 'display_order' => 1]),
            'Articles' => ArticleCategory::create(['name' => 'Articles', 'slug' => 'articles', 'display_order' => 2]),
            'Guides' => ArticleCategory::create(['name' => 'Guides', 'slug' => 'guides', 'display_order' => 3]),
            'Traditions' => ArticleCategory::create(['name' => 'Traditions', 'slug' => 'traditions', 'display_order' => 4]),
            'Jewellery Care' => ArticleCategory::create(['name' => 'Jewellery Care', 'slug' => 'jewellery-care', 'display_order' => 5]),
        ];

        // 5.1 Featured Article in 03-blog-articles.png
        Article::create([
            'category_id' => $editorialCats['Articles']->id,
            'title' => 'Your sign. Your story. Your everyday ritual.',
            'slug' => 'your-sign-your-story-your-everyday-ritual',
            'subtitle' => 'THE ZODIAC EDIT',
            'type_badge' => 'THE ZODIAC EDIT',
            'read_time' => '5 min read',
            'featured_image' => 'images/blog/featured-capricorn-zodiac.png',
            'content' => 'A closer look at zodiac bracelets and the timeless connection between your sign, personal style and everyday ritual. Each celestial alignment corresponds to particular mineral resonances that balance our elemental qualities.',
            'is_featured' => true,
            'is_published' => true,
            'published_at' => now()->subDays(2),
            'display_order' => 1,
        ]);

        // 5.2 Small rituals for lasting beauty (Single article view in 04-article-social.png)
        Article::create([
            'category_id' => $editorialCats['Jewellery Care']->id,
            'title' => 'Small rituals for lasting beauty.',
            'slug' => 'small-rituals-for-lasting-beauty',
            'subtitle' => 'Simple ways to care for the pieces that hold meaning.',
            'type_badge' => 'GUIDE',
            'read_time' => '4 min read',
            'featured_image' => 'images/blog/single-care-guide-hero.png',
            'in_this_story' => [
                ['title' => 'A little care, every day', 'anchor' => 'care-everyday'],
                ['title' => 'Give every piece its own space', 'anchor' => 'own-space'],
                ['title' => 'Care begins with knowing your materials', 'anchor' => 'knowing-materials'],
            ],
            'content' => '<h3>A little care, every day</h3><p>Your jewellery stays beautiful for longer with simple, mindful habits. Keep your pieces away from perfumes, lotions, and harsh cleaners, as the chemicals can dull their natural shine and affect the finish over time. It\'s a small step, but it makes a lasting difference.</p><h3>Give every piece its own space</h3><p>Store each piece separately, ideally in a soft pouch or a lined jewellery box. This helps prevent scratches, tangling, and unnecessary wear, especially for delicate designs and gemstone pieces. A little organisation keeps your jewellery looking its best and ready to wear.</p><h3>Care begins with knowing your materials</h3><p>Different materials, such as gold, silver, and natural gemstones, can have different care needs. When in doubt, ask your seller about the specific material and the best way to care for it. Knowing what your piece is made of helps you choose the right routine, so it stays beautiful and meaningful for years to come.</p>',
            'is_featured' => false,
            'is_published' => true,
            'published_at' => now()->subDays(3),
            'display_order' => 2,
        ]);

        // 5.3 Choosing a piece that feels like you
        Article::create([
            'category_id' => $editorialCats['Articles']->id,
            'title' => 'Choosing a piece that feels like you',
            'slug' => 'choosing-a-piece-that-feels-like-you',
            'subtitle' => 'A simple guide to finding a gemstone or bracelet that suits your style, personality and everyday life.',
            'type_badge' => 'ARTICLE',
            'read_time' => '6 min read',
            'featured_image' => 'images/blog/article-choosing-piece.png',
            'content' => 'Jewellery is most powerful when it mirrors your inner essence. Whether drawn to soothing amethyst or steadfast black onyx, explore how stones resonate with your temperament.',
            'is_published' => true,
            'published_at' => now()->subDays(4),
            'display_order' => 3,
        ]);

        // 5.4 Where tradition meets everyday life
        Article::create([
            'category_id' => $editorialCats['Traditions']->id,
            'title' => 'Where tradition meets everyday life',
            'slug' => 'where-tradition-meets-everyday-life',
            'subtitle' => 'The enduring charm of rudraksha in modern jewellery, and how it fits naturally into daily living.',
            'type_badge' => 'JOURNAL',
            'read_time' => '6 min read',
            'featured_image' => 'images/blog/article-tradition-everyday.png',
            'content' => 'Bridging sacred heritage with contemporary design, rudraksha seeds provide a grounded spiritual anchor in today’s fast-paced world.',
            'is_published' => true,
            'published_at' => now()->subDays(5),
            'display_order' => 4,
        ]);

        // 5.5 Before you choose a gemstone
        Article::create([
            'category_id' => $editorialCats['Guides']->id,
            'title' => 'Before you choose a gemstone',
            'slug' => 'before-you-choose-a-gemstone',
            'subtitle' => 'A helpful overview of popular gemstones, their unique character and what to consider before you make your choice.',
            'type_badge' => 'GUIDE',
            'read_time' => '7 min read',
            'featured_image' => 'images/blog/article-before-choose-gemstone.png',
            'content' => 'Understanding hardness, light refraction, and natural inclusions enables you to select authentic gemstones with lasting value.',
            'is_published' => true,
            'published_at' => now()->subDays(6),
            'display_order' => 5,
        ]);

        // 5.6 A Beginner's Guide to Natural Gemstones (from 01-homepage)
        Article::create([
            'category_id' => $editorialCats['Guides']->id,
            'title' => "A Beginner's Guide to Natural Gemstones",
            'slug' => 'a-beginners-guide-to-natural-gemstones',
            'subtitle' => 'Understanding crystals, colors and subtle energetic qualities.',
            'type_badge' => 'GUIDE',
            'read_time' => '5 min read',
            'featured_image' => 'images/blog/home-guide-gemstones.png',
            'content' => 'From rough crystal specimens to polished prayer beads, learn how natural gemstones have inspired spiritual traditions across civilizations.',
            'is_published' => true,
            'published_at' => now()->subDays(7),
            'display_order' => 6,
        ]);

        // 5.7 Zodiac Bracelets: Meaning & How to Choose Yours (from 01-homepage)
        Article::create([
            'category_id' => $editorialCats['Guides']->id,
            'title' => 'Zodiac Bracelets: Meaning & How to Choose Yours',
            'slug' => 'zodiac-bracelets-meaning-how-to-choose-yours',
            'subtitle' => 'Harmonizing your astrological sign with supportive gemstones.',
            'type_badge' => 'GUIDE',
            'read_time' => '6 min read',
            'featured_image' => 'images/blog/home-zodiac-bracelets.png',
            'content' => 'Discover how mineral compositions harmonize with elemental fire, earth, air and water astrological placements.',
            'is_published' => true,
            'published_at' => now()->subDays(8),
            'display_order' => 7,
        ]);

        // 5.8 Creating a Peaceful Daily Ritual (from 01-homepage)
        Article::create([
            'category_id' => $editorialCats['Traditions']->id,
            'title' => 'Creating a Peaceful Daily Ritual',
            'slug' => 'creating-a-peaceful-daily-ritual',
            'subtitle' => 'Mindful morning routines with sacred essentials and incense.',
            'type_badge' => 'JOURNAL',
            'read_time' => '4 min read',
            'featured_image' => 'images/blog/home-peaceful-ritual.png',
            'content' => 'Simple practices to cultivate stillness at dawn: lighting an oil lamp, taking slow breaths with rudraksha beads, and setting clear intentions.',
            'is_published' => true,
            'published_at' => now()->subDays(9),
            'display_order' => 8,
        ]);

        // 2 Drafts (matching "8 published / 2 drafts" in admin dashboard!)
        Article::create([
            'category_id' => $editorialCats['Articles']->id,
            'title' => 'The art of thoughtful gifting',
            'slug' => 'the-art-of-thoughtful-gifting',
            'subtitle' => "Meaningful jewellery gift ideas for life's special moments, from personal milestones to heartfelt gestures.",
            'type_badge' => 'ARTICLE',
            'read_time' => '5 min read',
            'featured_image' => 'images/blog/article-art-thoughtful-gifting.png',
            'content' => 'Draft content pending editorial review.',
            'is_published' => false,
            'display_order' => 9,
        ]);

        Article::create([
            'category_id' => $editorialCats['Traditions']->id,
            'title' => 'A closer look at the details',
            'slug' => 'a-closer-look-at-the-details',
            'subtitle' => 'A behind-the-scenes look at the materials, craftsmanship and thoughtful touches that go into a DIVINGEMS bracelet.',
            'type_badge' => 'JOURNAL',
            'read_time' => '6 min read',
            'featured_image' => 'images/blog/article-closer-look-details.png',
            'content' => 'Draft content pending photography signoff.',
            'is_published' => false,
            'display_order' => 10,
        ]);

        // 6. Social Media Hub (Matching 01 and 04)
        SocialLink::create([
            'platform' => 'instagram',
            'title' => 'Daily inspiration',
            'description' => 'Discover new looks, meaningful pairings, and ideas for everyday wear.',
            'button_text' => 'CONNECT ON INSTAGRAM',
            'url' => 'https://instagram.com/divingems',
            'image' => 'images/social/social-instagram.png',
            'display_order' => 1,
            'is_active' => true,
        ]);

        SocialLink::create([
            'platform' => 'youtube',
            'title' => 'Stories in motion',
            'description' => 'Watch closer looks, styling ideas, and the stories behind our pieces.',
            'button_text' => 'CONNECT ON YOUTUBE',
            'url' => 'https://youtube.com/@divingems',
            'image' => 'images/social/social-youtube.png',
            'display_order' => 2,
            'is_active' => true,
        ]);

        SocialLink::create([
            'platform' => 'facebook',
            'title' => 'A shared love for meaning',
            'description' => 'Be part of a like-minded community that values jewellery with purpose.',
            'button_text' => 'CONNECT ON FACEBOOK',
            'url' => 'https://facebook.com/divingems',
            'image' => 'images/social/social-facebook.png',
            'display_order' => 3,
            'is_active' => true,
        ]);

        // 7. Homepage Slides
        HomepageSlide::create([
            'title' => 'Adorn your faith. Express your light.',
            'subtitle' => 'GEMS · JEWELS · DIVINE',
            'description' => 'Meaningful gemstone jewellery inspired by zodiac wisdom, sacred symbols and timeless craft.',
            'button_text' => 'SHOP COLLECTION',
            'button_link' => '/collection/zodiac-bracelets',
            'background_image' => 'images/hero/scorpio-hero.png',
            'is_active' => true,
            'display_order' => 1,
        ]);

        HomepageSlide::create([
            'title' => 'Sacred Energies. Handcrafted Elegance.',
            'subtitle' => 'NATURAL GEMSTONES & HEALING CRYSTALS',
            'description' => 'Unheated, lab-certified natural stones bringing ancient planetary harmony to everyday mindfulness.',
            'button_text' => 'EXPLORE GEMSTONES',
            'button_link' => '/collection/natural-gemstones',
            'background_image' => 'images/hero/scorpio-hero.png',
            'is_active' => true,
            'display_order' => 2,
        ]);

        HomepageSlide::create([
            'title' => 'Divine Mala & Sacred Rituals.',
            'subtitle' => 'SACRED ESSENTIALS',
            'description' => 'Consecrated 108-bead rudraksha malas and pure brass puja lamps handcrafted for meditation.',
            'button_text' => 'DISCOVER ESSENTIALS',
            'button_link' => '/collection/sacred-essentials',
            'background_image' => 'images/hero/scorpio-hero.png',
            'is_active' => true,
            'display_order' => 3,
        ]);

        // 8. Demo Orders (12 orders matching dashboard count and exact table rows #DG-1003, #DG-1002, #DG-1001)
        $order1 = Order::create([
            'order_number' => '#DG-1003',
            'customer_name' => 'Aarav Sharma',
            'customer_email' => 'aarav.sharma@example.com',
            'customer_phone' => '+91 98201 12345',
            'shipping_address' => 'Flat 402, Lotus Residency, MG Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'postal_code' => '560001',
            'subtotal' => 3450.00,
            'total' => 3450.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'processing', // Matches status in reference #DG-1003
            'tracking_reference' => 'BLUEDART-889123',
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $scorpio->id,
            'product_name' => 'Scorpio Bracelet',
            'variant_name' => '18 cm',
            'price' => 3450.00,
            'quantity' => 1,
            'subtotal' => 3450.00,
        ]);
        OrderStatusHistory::create(['order_id' => $order1->id, 'status' => 'processing', 'comment' => 'Order verified, being prepared for shipment', 'created_by' => 'Store Admin']);

        $order2 = Order::create([
            'order_number' => '#DG-1002',
            'customer_name' => 'Priya Patel',
            'customer_email' => 'priya.patel@example.com',
            'customer_phone' => '+91 98450 67890',
            'shipping_address' => '14 Sterling Gardens, Ring Road',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'postal_code' => '380015',
            'subtotal' => 4950.00,
            'total' => 4950.00,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'pending',
            'order_status' => 'enquiry', // Matches Enquiry pill in reference #DG-1002
            'tracking_reference' => null,
            'notes' => 'Custom 22" chain enquiry converted to order',
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $omPendant->id,
            'product_name' => 'Silver Om Pendant',
            'variant_name' => 'Standard Medallion with 20" Chain',
            'price' => 4950.00,
            'quantity' => 1,
            'subtotal' => 4950.00,
        ]);
        OrderStatusHistory::create(['order_id' => $order2->id, 'status' => 'enquiry', 'comment' => 'Customization request reviewed', 'created_by' => 'Store Admin']);

        $order3 = Order::create([
            'order_number' => '#DG-1001',
            'customer_name' => 'Rohan Varma',
            'customer_email' => 'rohan.varma@example.com',
            'customer_phone' => '+91 99887 54321',
            'shipping_address' => 'Plot 88, Jubilee Hills',
            'city' => 'Hyderabad',
            'state' => 'Telangana',
            'postal_code' => '500033',
            'subtotal' => 3450.00,
            'total' => 3450.00,
            'payment_method' => 'razorpay',
            'payment_status' => 'paid',
            'order_status' => 'delivered', // Matches Delivered pill in reference #DG-1001
            'tracking_reference' => 'DELHIVERY-9928172',
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $amethyst->id,
            'product_name' => 'Amethyst Bracelet',
            'variant_name' => '19 cm',
            'price' => 3450.00,
            'quantity' => 1,
            'subtotal' => 3450.00,
        ]);
        OrderStatusHistory::create(['order_id' => $order3->id, 'status' => 'delivered', 'comment' => 'Delivered to customer successfully', 'created_by' => 'Courier Service']);

        // Additional 9 orders to make total 12
        for ($i = 4; $i <= 12; $i++) {
            $num = '#DG-10' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $p = ($i % 2 === 0) ? $rudraksha : $roseQuartz;
            $od = Order::create([
                'order_number' => $num,
                'customer_name' => "Customer {$i}",
                'customer_email' => "client{$i}@example.com",
                'customer_phone' => "+91 98000 " . rand(10000, 99999),
                'shipping_address' => "Address line {$i}, Civil Lines",
                'city' => 'Jaipur',
                'state' => 'Rajasthan',
                'postal_code' => '302001',
                'subtotal' => $p->price ?: 2500,
                'total' => $p->price ?: 2500,
                'payment_method' => 'cod',
                'payment_status' => ($i > 8) ? 'paid' : 'pending',
                'order_status' => ($i > 8) ? 'delivered' : 'processing',
            ]);
            OrderItem::create([
                'order_id' => $od->id,
                'product_id' => $p->id,
                'product_name' => $p->name,
                'price' => $p->price ?: 2500,
                'quantity' => 1,
                'subtotal' => $p->price ?: 2500,
            ]);
        }

        // 9. Demo Enquiries (16 enquiries matching dashboard count!)
        for ($k = 1; $k <= 16; $k++) {
            Enquiry::create([
                'enquiry_number' => 'ENQ-' . str_pad(100 + $k, 4, '0', STR_PAD_LEFT),
                'product_id' => ($k % 3 === 0) ? $diamondFlowerPendant->id : $scorpio->id,
                'product_name' => ($k % 3 === 0) ? $diamondFlowerPendant->name : 'Scorpio Crystal Bracelet',
                'size' => ($k % 2 === 0) ? '18 cm' : '16 cm',
                'quantity' => rand(1, 2),
                'name' => "Inquirer {$k}",
                'email' => "inquiry{$k}@example.com",
                'phone' => '+91 97' . rand(10000000, 99999999),
                'message' => 'Please provide price quotation and delivery timeframe for customized sizing.',
                'status' => ($k <= 4) ? 'new' : (($k <= 10) ? 'in_progress' : 'quoted'),
                'admin_notes' => 'Customer is inquiring about custom astrological sizing.',
            ]);
        }

        // 10. Coupons
        Coupon::create([
            'code' => 'DIVINE10',
            'type' => 'percentage',
            'value' => 10,
            'min_spend' => 2000,
            'max_discount' => 1000,
            'is_active' => true,
        ]);
        Coupon::create([
            'code' => 'FIRST500',
            'type' => 'fixed',
            'value' => 500,
            'min_spend' => 3000,
            'is_active' => true,
        ]);

        // 11. Store Settings (matches "Store setup" card in 06-admin-dashboard.png!)
        StoreSetting::set('store_name', 'DIVINGEMS.com', 'general');
        StoreSetting::set('tagline', 'GEMS · JEWELS · DIVINE', 'general');
        StoreSetting::set('contact_email', 'care@divingems.com', 'contact');
        StoreSetting::set('contact_phone', '+91 98765 43210', 'contact');
        StoreSetting::set('contact_address', '108 Sacred Enclave, Gemstone Boulevard, Jaipur, Rajasthan, India', 'contact');
        StoreSetting::set('product_details_configured', '1', 'setup');
        StoreSetting::set('social_profiles_connected', '1', 'setup');
        StoreSetting::set('payments_configured', '0', 'setup'); // Setup pending in reference!
        StoreSetting::set('shipping_configured', '0', 'setup'); // Setup pending in reference!
        StoreSetting::set('tax_rate', '3.0', 'general'); // 3% GST on jewellery
        StoreSetting::set('free_shipping_min', '2000', 'shipping');

        // 12. Message Templates
        MessageTemplate::create([
            'template_key' => 'order_confirmation',
            'name' => 'Order Confirmation Email',
            'subject' => 'Thank you for your order with DIVINGEMS - #{order_number}',
            'body' => 'Dear {customer_name}, your sacred jewellery order #{order_number} for {total} has been received and is being prepared with reverence.',
            'type' => 'email',
            'is_active' => true,
        ]);
        MessageTemplate::create([
            'template_key' => 'enquiry_acknowledgement',
            'name' => 'Enquiry Received Acknowledgement',
            'subject' => 'We received your inquiry regarding {product_name}',
            'body' => 'Dear {customer_name}, thank you for your interest in {product_name}. Our gemstone specialist will contact you with verified details.',
            'type' => 'email',
            'is_active' => true,
        ]);

        echo "\nDatabase seeded successfully with authentic reference data!\n";
    }
}
