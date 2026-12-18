<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductSpecification;
use Illuminate\Support\Str;

class HomepageDesignerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories present in the uploaded reference image
        $categoriesData = [
            [
                'name' => 'Raw Crystals',
                'slug' => 'raw-crystals',
                'icon' => '💎',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Uncut, unpolished authentic natural crystals with raw cosmic earth vibrations.',
                'display_order' => 1,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Crystal Towers & Pencils',
                'slug' => 'crystal-towers-pencils',
                'icon' => '🗼',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Polished energy-directing generator towers and healing crystal pencils.',
                'display_order' => 2,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Sacred Pyramids',
                'slug' => 'sacred-pyramids',
                'icon' => '▲',
                'image' => 'images/categories/sacred-essentials.png',
                'description' => 'Orgonite, crystal, and gemstone sacred geometry pyramids for home energy grid.',
                'display_order' => 3,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Crystal Gem Trees',
                'slug' => 'crystal-gem-trees',
                'icon' => '🌳',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Handcrafted 300 to 500 crystal bead bonsai wish trees for wealth and peace.',
                'display_order' => 4,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Japa Malas',
                'slug' => 'japa-malas',
                'icon' => '📿',
                'image' => 'images/products/rudraksha-108.png',
                'description' => 'Traditional 108 bead energized prayer malas in Rudraksha, Sphatik, and gemstones.',
                'display_order' => 5,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Raw Clusters & Geodes',
                'slug' => 'raw-clusters-geodes',
                'icon' => '✨',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Magnificent natural crystal clusters and amethyst cathedral geodes.',
                'display_order' => 6,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Crystal Bracelets',
                'slug' => 'crystal-bracelets',
                'icon' => '🪐',
                'image' => 'images/categories/zodiac-bracelets.png',
                'description' => 'Authentic round gemstone bead stretch bracelets aligned with zodiac energies.',
                'display_order' => 7,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Seven Chakra Healing',
                'slug' => 'seven-chakra-healing',
                'icon' => '🌈',
                'image' => 'images/products/amethyst-bracelet-card.png',
                'description' => 'Complete seven energy vortex harmonization sets, stones, and jewelry.',
                'display_order' => 8,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Hanging Pyramids & Vastu',
                'slug' => 'hanging-pyramids-vastu',
                'icon' => '🧿',
                'image' => 'images/categories/sacred-essentials.png',
                'description' => 'Sacred door, car, and home protection hangings clearing negative vastu doshas.',
                'display_order' => 9,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Crystal Wands & Bottles',
                'slug' => 'crystal-wands-bottles',
                'icon' => '🧪',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Gemstone water infusion elixir bottles and master energy healing wands.',
                'display_order' => 10,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Sacred Tortoise (Kurma)',
                'slug' => 'sacred-tortoise-kurma',
                'icon' => '🐢',
                'image' => 'images/categories/gold-silver.png',
                'description' => 'Auspicious crystal, brass, and glass Kurma yantra plates for stability and fortune.',
                'display_order' => 11,
                'is_featured_home' => true,
            ],
            [
                'name' => 'Divine Diyas & Idols',
                'slug' => 'divine-diyas-idols',
                'icon' => '🪔',
                'image' => 'images/categories/gold-silver.png',
                'description' => 'Sacred Akhand brass lamps, crystal Ganesha, and Laxmi Kuber murtis.',
                'display_order' => 12,
                'is_featured_home' => true,
            ],
            // Catalog Collections
            [
                'name' => 'Festive Collection',
                'slug' => 'festive-collection',
                'icon' => '🪔',
                'image' => 'images/categories/gold-silver.png',
                'description' => 'Diwali and festive sacred hampers, silver coins, and divine pooja sets.',
                'display_order' => 13,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Best Sellers',
                'slug' => 'best-sellers',
                'icon' => '⭐',
                'image' => 'images/categories/zodiac-bracelets.png',
                'description' => 'Most popular and revered spiritual pieces chosen by thousands of patrons.',
                'display_order' => 14,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Exclusive Certified Gemstones',
                'slug' => 'exclusive-gemstones',
                'icon' => '👑',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Precious unheated Vedic gemstones certified by leading gemological laboratories.',
                'display_order' => 15,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Beaded Bracelets & Crystals',
                'slug' => 'beaded-bracelets',
                'icon' => '💫',
                'image' => 'images/categories/zodiac-bracelets.png',
                'description' => 'Handcrafted natural stone wrist malas made with premium quality beads.',
                'display_order' => 16,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Money Magnet Collection',
                'slug' => 'money-magnet-collection',
                'icon' => '🪙',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Synergistic abundance bundles of Pyrite, Citrine, Green Aventurine, and Power Pen.',
                'display_order' => 17,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Crystals for Meditation & Peace',
                'slug' => 'meditation-peace-crystals',
                'icon' => '🧘',
                'image' => 'images/products/amethyst-bracelet-card.png',
                'description' => 'Soothing high-frequency crystals promoting mental serenity and mindfulness.',
                'display_order' => 18,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Yantras & Sacred Frames',
                'slug' => 'yantras-sacred-frames',
                'icon' => '🖼️',
                'image' => 'images/categories/gold-silver.png',
                'description' => '24K gold-embossed energized geometric yantras for home and office sanctums.',
                'display_order' => 19,
                'is_featured_home' => false,
            ],
            [
                'name' => 'Home Energy Decor',
                'slug' => 'home-energy-decor',
                'icon' => '🏡',
                'image' => 'images/categories/natural-gemstones.png',
                'description' => 'Stately gemstone wish trees, sculptures, and lamps elevating domestic vibrations.',
                'display_order' => 20,
                'is_featured_home' => false,
            ],
        ];

        $savedCategories = [];
        foreach ($categoriesData as $cData) {
            $cat = Category::firstOrCreate(
                ['slug' => $cData['slug']],
                [
                    'name' => $cData['name'],
                    'icon' => $cData['icon'],
                    'image' => $cData['image'],
                    'description' => $cData['description'],
                    'display_order' => $cData['display_order'],
                    'is_featured_home' => $cData['is_featured_home'] ?? false,
                    'is_active' => true,
                ]
            );
            $cat->update([
                'name' => $cData['name'],
                'icon' => $cData['icon'],
                'is_featured_home' => $cData['is_featured_home'] ?? false,
            ]);
            $savedCategories[$cData['slug']] = $cat;
        }

        // 2. Pre-seed Products for New Categories if not already present
        $sampleProducts = [
            // Festive Collection
            [
                'name' => 'Laxmi Ganesh Silver Coin & Murti Set',
                'slug' => 'laxmi-ganesh-silver-murti-set',
                'sku' => 'DG-FEST-01',
                'price' => 3850.00,
                'image' => 'images/categories/gold-silver.png',
                'category_slug' => 'festive-collection',
                'badge' => 'FESTIVE SPECIAL',
                'rating' => 5.0,
            ],
            [
                'name' => 'Divine Brass Kuber Yantra Idol',
                'slug' => 'divine-brass-kuber-yantra-idol',
                'sku' => 'DG-FEST-02',
                'price' => 2450.00,
                'image' => 'images/products/om-pendant-card.png',
                'category_slug' => 'festive-collection',
                'badge' => 'ENERGIZED',
                'rating' => 4.9,
            ],
            [
                'name' => 'Rose Quartz Sacred Ganesha Idol',
                'slug' => 'rose-quartz-sacred-ganesha-idol',
                'sku' => 'DG-FEST-03',
                'price' => 4200.00,
                'image' => 'images/categories/natural-gemstones.png',
                'category_slug' => 'festive-collection',
                'badge' => 'HAND-CARVED',
                'rating' => 5.0,
            ],
            [
                'name' => 'Handcrafted Brass Akhand Diya & Bell',
                'slug' => 'handcrafted-brass-akhand-diya-bell',
                'sku' => 'DG-FEST-04',
                'price' => 1890.00,
                'image' => 'images/products/rudraksha-108.png',
                'category_slug' => 'festive-collection',
                'badge' => 'BEST VALUE',
                'rating' => 4.8,
            ],

            // Best Sellers
            [
                'name' => '7 Chakra Healing Balance Bracelet',
                'slug' => '7-chakra-healing-balance-bracelet',
                'sku' => 'DG-BEST-01',
                'price' => 1250.00,
                'image' => 'images/products/amethyst-bracelet-card.png',
                'category_slug' => 'best-sellers',
                'badge' => '-20% OFF',
                'rating' => 4.9,
            ],
            [
                'name' => 'Green Jade Prosperity & Abundance Bracelet',
                'slug' => 'green-jade-prosperity-abundance-bracelet',
                'sku' => 'DG-BEST-02',
                'price' => 1450.00,
                'image' => 'images/products/scorpio-bracelet-main.png',
                'category_slug' => 'best-sellers',
                'badge' => '-15% OFF',
                'rating' => 5.0,
            ],
            [
                'name' => 'Natural Citrine Sun Abundance Bracelet',
                'slug' => 'natural-citrine-sun-abundance-bracelet',
                'sku' => 'DG-BEST-03',
                'price' => 1650.00,
                'image' => 'images/products/scorpio-side-beads.png',
                'category_slug' => 'best-sellers',
                'badge' => '-10% OFF',
                'rating' => 4.9,
            ],
            [
                'name' => 'Black Obsidian & Tiger Eye Protection Shield',
                'slug' => 'black-obsidian-tiger-eye-shield',
                'sku' => 'DG-BEST-04',
                'price' => 1350.00,
                'image' => 'images/products/scorpio-thumb-1.png',
                'category_slug' => 'best-sellers',
                'badge' => '-25% OFF',
                'rating' => 4.9,
            ],

            // Exclusive Certified Gemstones (Crimson Silk Cards)
            [
                'name' => 'Certified Ceylon Yellow Sapphire (Pukhraj 5.25 Ct)',
                'slug' => 'certified-ceylon-yellow-sapphire-pukhraj',
                'sku' => 'DG-EXC-01',
                'price' => null, // Price on request
                'price_type' => 'on_request',
                'image' => 'images/categories/natural-gemstones.png',
                'category_slug' => 'exclusive-gemstones',
                'badge' => 'LAB CERTIFIED',
                'rating' => 5.0,
            ],
            [
                'name' => 'Natural Royal African Amethyst (Katela 7.15 Ct)',
                'slug' => 'natural-royal-african-amethyst-katela',
                'sku' => 'DG-EXC-02',
                'price' => 8500.00,
                'image' => 'images/products/amethyst-bracelet-card.png',
                'category_slug' => 'exclusive-gemstones',
                'badge' => 'AAA GRADE',
                'rating' => 5.0,
            ],
            [
                'name' => 'Natural Smoky Quartz Flawless Faceted (12.40 Ct)',
                'slug' => 'natural-smoky-quartz-flawless-faceted',
                'sku' => 'DG-EXC-03',
                'price' => 6200.00,
                'image' => 'images/categories/gold-silver.png',
                'category_slug' => 'exclusive-gemstones',
                'badge' => 'NATURAL VEDIC',
                'rating' => 4.9,
            ],
            [
                'name' => 'Certified Swiss Blue Topaz Cushion Cut (8.80 Ct)',
                'slug' => 'certified-swiss-blue-topaz-cushion',
                'sku' => 'DG-EXC-04',
                'price' => 9800.00,
                'image' => 'images/categories/natural-gemstones.png',
                'category_slug' => 'exclusive-gemstones',
                'badge' => 'LAB TESTED',
                'rating' => 5.0,
            ],

            // Yantras & Sacred Frames
            [
                'name' => 'Sampurna Sri Yantra 24K Gold Plated Sacred Frame',
                'slug' => 'sampurna-sri-yantra-gold-plated-frame',
                'sku' => 'DG-YAN-01',
                'price' => 3100.00,
                'image' => 'images/categories/gold-silver.png',
                'category_slug' => 'yantras-sacred-frames',
                'badge' => '24K GOLD EMBOSSED',
                'rating' => 5.0,
            ],
            [
                'name' => 'Kuber Wealth & Treasure Sacred Brass Yantra Frame',
                'slug' => 'kuber-wealth-brass-yantra-frame',
                'sku' => 'DG-YAN-02',
                'price' => 2850.00,
                'image' => 'images/products/om-pendant-card.png',
                'category_slug' => 'yantras-sacred-frames',
                'badge' => 'ENERGIZED',
                'rating' => 4.9,
            ],
            [
                'name' => 'Vastu Dosh Nivaran Sacred Geometric Yantra',
                'slug' => 'vastu-dosh-nivaran-geometric-yantra',
                'sku' => 'DG-YAN-03',
                'price' => 2450.00,
                'image' => 'images/categories/sacred-essentials.png',
                'category_slug' => 'yantras-sacred-frames',
                'badge' => 'VASTU HARMONY',
                'rating' => 4.8,
            ],
            [
                'name' => 'Mahamrityunjaya Healing & Health Sacred Frame',
                'slug' => 'mahamrityunjaya-healing-sacred-frame',
                'sku' => 'DG-YAN-04',
                'price' => 2950.00,
                'image' => 'images/products/rudraksha-108.png',
                'category_slug' => 'yantras-sacred-frames',
                'badge' => 'DIVINE SHIELD',
                'rating' => 5.0,
            ],
        ];

        foreach ($sampleProducts as $sp) {
            $cat = $savedCategories[$sp['category_slug']] ?? null;
            $product = Product::firstOrCreate(
                ['slug' => $sp['slug']],
                [
                    'name' => $sp['name'],
                    'sku' => $sp['sku'],
                    'subtitle' => 'Handcrafted sacred gemstone piece blessed with authentic mantras.',
                    'short_description' => $sp['name'] . ' crafted with certified gemstones and energized for optimal spiritual resonance.',
                    'description' => 'A sacred jewel of timeless distinction. ' . $sp['name'] . ' provides spiritual grounding, aesthetic elegance, and enduring energetic harmony.',
                    'price' => $sp['price'],
                    'price_type' => $sp['price_type'] ?? 'fixed',
                    'is_featured' => true,
                    'is_active' => true,
                    'care_guide' => 'Wipe gently with soft dry microfiber. Avoid perfumes, harsh household chemicals, and salt water immersion.',
                    'delivery_returns' => 'Delivered in secure tamper-evident packaging with authenticity certificate within 5-7 business days.',
                ]
            );

            if ($cat) {
                $product->categories()->syncWithoutDetaching([$cat->id]);
            }

            ProductImage::firstOrCreate(
                ['product_id' => $product->id, 'image_path' => $sp['image']],
                ['alt_text' => $product->name, 'is_primary' => true, 'display_order' => 1]
            );

            ProductVariant::firstOrCreate(
                ['product_id' => $product->id, 'name' => 'Standard Size'],
                ['size' => 'Standard', 'price' => $sp['price'], 'display_order' => 1]
            );

            ProductSpecification::firstOrCreate(
                ['product_id' => $product->id, 'spec_key' => 'Collection'],
                ['spec_value' => $cat ? $cat->name : 'Luxury Collection', 'display_order' => 1]
            );
        }

        // 3. Homepage Sections (Exact layout modules from the uploaded reference image)
        $defaultSections = [
            [
                'section_key' => 'hero_slider',
                'type' => 'hero_slider',
                'title' => 'TRANSFORM YOUR SPACE WITH NATURAL CRYSTALS',
                'subtitle' => 'Handpicked, Cleansed & Blessed for High Vibration Living',
                'badge_text' => 'SACRED LIVING',
                'button_text' => 'EXPLORE CRYSTALS',
                'button_link' => '/collections',
                'columns' => 1,
                'is_visible' => true,
                'display_order' => 1,
                'content_data' => [
                    'secondary_button_text' => 'SHOP NOW',
                    'secondary_button_link' => '/collection/crystal-bracelets',
                    'badge' => 'GEMS · JEWELS · DIVINE',
                    'banner_image' => 'images/hero/hero-scorpio-stone.png',
                ],
            ],
            [
                'section_key' => 'circle_categories',
                'type' => 'circle_categories',
                'title' => 'Explore Sacred Categories',
                'subtitle' => 'Quick browse by natural crystal forms and divine purposes',
                'badge_text' => 'QUICK DISCOVERY',
                'button_text' => 'View All Categories',
                'button_link' => '/collections',
                'columns' => 12,
                'is_visible' => true,
                'display_order' => 2,
                'content_data' => [
                    'marquee_text' => '✨ Free Express Delivery on Orders Above ₹2000 | 100% Certified Natural Crystals | Energized & Blessed Before Dispatch ✨',
                    'scrollable' => true,
                ],
            ],
            [
                'section_key' => 'promo_grid_4',
                'type' => 'promo_grid_4',
                'title' => 'Curated Sacred Editions',
                'subtitle' => 'Handcrafted sets designed for prosperity, harmony and mindful gifting',
                'badge_text' => 'FEATURED SETS',
                'button_text' => null,
                'button_link' => null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 3,
                'content_data' => [
                    'cards' => [
                        [
                            'title' => 'Festive Divine Hampers',
                            'tagline' => 'Sacred idols & silver essentials',
                            'image' => 'images/categories/gold-silver.png',
                            'link' => '/collection/festive-collection',
                        ],
                        [
                            'title' => 'Wealth & Prosperity Sets',
                            'tagline' => 'Pyrite, Citrine & Green Aventurine',
                            'image' => 'images/categories/natural-gemstones.png',
                            'link' => '/collection/money-magnet-collection',
                        ],
                        [
                            'title' => 'Healing Corner Crystals',
                            'tagline' => 'Raw geodes, wands & pyramids',
                            'image' => 'images/categories/sacred-essentials.png',
                            'link' => '/collection/raw-crystals',
                        ],
                        [
                            'title' => 'Sacred Zodiac Talismans',
                            'tagline' => 'Astrologically tuned gemstones',
                            'image' => 'images/categories/zodiac-bracelets.png',
                            'link' => '/collection/zodiac-bracelets',
                        ],
                        [
                            'title' => 'Rudraksha Japa & Dhyan',
                            'tagline' => '108 Sacred Beads & Siddha Malas',
                            'image' => 'images/products/rudraksha-japa-mala-portfolio.jpg',
                            'link' => '/collection/rudraksha-malas',
                        ],
                        [
                            'title' => 'Dhan Laxmi Vastu Pyramids',
                            'tagline' => 'Sacred Geometry for Abundance',
                            'image' => 'images/products/dhan-laxmi-orgonite-pyramid-portfolio.jpg',
                            'link' => '/collection/sacred-pyramids',
                        ],
                        [
                            'title' => 'Seven Chakra Energy Sets',
                            'tagline' => 'Harmonizing Seven Inner Chakras',
                            'image' => 'images/products/seven-chakra-crystal-bracelet-portfolio.jpg',
                            'link' => '/collection/seven-chakra-healing',
                        ],
                        [
                            'title' => 'Rose Quartz Peace Editions',
                            'tagline' => 'Heart Chakra & Calming Radiance',
                            'image' => 'images/products/natural-rose-quartz-bracelet-portfolio.jpg',
                            'link' => '/collection/healing-crystals',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'festive_collection',
                'type' => 'product_grid_4',
                'title' => 'Festive Collection',
                'subtitle' => 'CELEBRATE WITH SACRED BLESSINGS & DIVINE IDOLS',
                'badge_text' => 'AUSPICIOUS CELEBRATIONS',
                'button_text' => 'VIEW ALL FESTIVE ITEMS →',
                'button_link' => '/collection/festive-collection',
                'category_id' => $savedCategories['festive-collection']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 4,
                'content_data' => ['limit' => 4, 'show_ratings' => true],
            ],
            [
                'section_key' => 'best_sellers',
                'type' => 'product_grid_4',
                'title' => 'Best Sellers',
                'subtitle' => 'OUR MOST REVERED & TESTED SACRED PIECES',
                'badge_text' => 'POPULAR CHOICE',
                'button_text' => 'EXPLORE BEST SELLERS →',
                'button_link' => '/collection/best-sellers',
                'category_id' => $savedCategories['best-sellers']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 5,
                'content_data' => ['limit' => 4, 'show_badges' => true, 'show_ratings' => true],
            ],
            [
                'section_key' => 'exclusive_gemstones',
                'type' => 'exclusive_gemstones',
                'title' => 'Exclusive Collection',
                'subtitle' => 'CERTIFIED UNHEATED PRECIOUS GEMS ON ROYAL CRIMSON SILK',
                'badge_text' => 'ATELIER RARITIES',
                'button_text' => 'EXPLORE GEMSTONE VAULT →',
                'button_link' => '/collection/exclusive-gemstones',
                'category_id' => $savedCategories['exclusive-gemstones']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 6,
                'content_data' => [
                    'background_theme' => 'crimson_silk',
                    'limit' => 4,
                ],
            ],
            [
                'section_key' => 'zodiac_banner',
                'type' => 'split_banner',
                'title' => 'Crystals Aligned with Your Stars',
                'subtitle' => 'ZODIAC COLLECTION',
                'badge_text' => 'CELESTIAL HARMONY',
                'button_text' => 'FIND YOUR ZODIAC CRYSTAL →',
                'button_link' => '/collection/zodiac-bracelets',
                'columns' => 2,
                'is_visible' => true,
                'display_order' => 7,
                'content_data' => [
                    'bullets' => [
                        'Planetary frequency alignment verified by Vedic astrologers',
                        'Personal birthstone recommendations for each sign',
                        'Natural gemstones selected for enduring personal radiance',
                    ],
                    'image' => 'images/blog/home-zodiac-bracelets.png',
                ],
            ],
            [
                'section_key' => 'trust_strip',
                'type' => 'trust_strip',
                'title' => 'The DIVINGEMS Promise',
                'subtitle' => 'Pure integrity in every gem, crystal and sacred design',
                'badge_text' => null,
                'button_text' => null,
                'button_link' => null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 8,
                'content_data' => [
                    'badges' => [
                        ['icon' => '💎', 'title' => '100% Certified Natural', 'desc' => 'Cambay Gem Lab tested & verified'],
                        ['icon' => '✨', 'title' => 'Energized by Experts', 'desc' => 'Vedic mantra cleansed before dispatch'],
                        ['icon' => '📦', 'title' => 'Free Express Delivery', 'desc' => 'Insured courier across India on ₹2000+'],
                        ['icon' => '🛡️', 'title' => 'Authenticity Guarantee', 'desc' => 'Lifetime purity & 7-day hassle-free returns'],
                    ],
                ],
            ],
            [
                'section_key' => 'beaded_bracelets',
                'type' => 'product_grid_4',
                'title' => 'Beaded Bracelets & Crystals',
                'subtitle' => 'HANDCRAFTED WITH SACRED INTENT ON PURE NATURAL PODIUMS',
                'badge_text' => 'WRIST MALAS',
                'button_text' => 'VIEW ALL BRACELETS →',
                'button_link' => '/collection/zodiac-bracelets',
                'category_id' => $savedCategories['beaded-bracelets']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 9,
                'content_data' => ['limit' => 4],
            ],
            [
                'section_key' => 'bento_money_magnet',
                'type' => 'bento_grid',
                'title' => 'Money Magnet Collection',
                'subtitle' => 'MULTIPLE ASPECT RATIO SHOWCASE: POWER PEN & WEALTH COMBOS',
                'badge_text' => 'MANIFEST ABUNDANCE',
                'button_text' => 'EXPLORE WEALTH ATELIER →',
                'button_link' => '/collection/money-magnet-collection',
                'columns' => 3,
                'is_visible' => true,
                'display_order' => 10,
                'content_data' => [
                    'power_pen_title' => 'The Power Pen',
                    'power_pen_subtitle' => 'Manifest while you write with raw crystal energy.',
                    'power_pen_image' => 'images/blog/article-closer-look-details.png',
                    'writing_ritual_image' => 'images/blog/home-guide-gemstones.png',
                    'pyramid_ritual_image' => 'images/categories/sacred-essentials.png',
                    'main_banner_title' => 'MONEY MAGNET COLLECTION',
                    'main_banner_desc' => 'A sacred symphony of 7-chakra wish tree, orgone pyramid, energized japa mala, and manifestation crystal pen.',
                    'main_banner_image' => 'images/categories/natural-gemstones.png',
                    'main_banner_link' => '/collection/money-magnet-collection',
                ],
            ],
            [
                'section_key' => 'meditation_bracelets',
                'type' => 'product_grid_4',
                'title' => 'Crystals for Meditation & Peace',
                'subtitle' => 'GENTLE HEALING STONES TO SOOTHE THE MIND AND NOURISH THE SPIRIT',
                'badge_text' => 'MINDFUL CALM',
                'button_text' => 'VIEW MEDITATION EDITIONS →',
                'button_link' => '/collection/meditation-peace-crystals',
                'category_id' => $savedCategories['meditation-peace-crystals']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 11,
                'content_data' => ['limit' => 4],
            ],
            [
                'section_key' => 'reels_strip',
                'type' => 'reels_strip',
                'title' => 'Stories from Our Atelier',
                'subtitle' => 'WATCH LIVE GEM TESTING, ENERGIZING RITUALS & COMMUNITY EXPERIENCES',
                'badge_text' => 'COMMUNITY REELS',
                'button_text' => 'FOLLOW @DIVINGEMS ON INSTAGRAM →',
                'button_link' => 'https://instagram.com/divingems',
                'columns' => 5,
                'is_visible' => true,
                'display_order' => 12,
                'content_data' => [
                    'reels' => [
                        [
                            'title' => 'Lab Testing Natural Sapphire',
                            'views' => '48K views',
                            'image' => 'images/products/scorpio-bracelet-main.png',
                            'link' => 'https://instagram.com/divingems',
                        ],
                        [
                            'title' => 'Full Moon Cleansing Ritual',
                            'views' => '92K views',
                            'image' => 'images/products/amethyst-bracelet-card.png',
                            'link' => 'https://instagram.com/divingems',
                        ],
                        [
                            'title' => 'Vedic Pandit Blessing Ceremony',
                            'views' => '135K views',
                            'image' => 'images/products/om-pendant-card.png',
                            'link' => 'https://instagram.com/divingems',
                        ],
                        [
                            'title' => 'Customer Story: Career Shift with Pyrite',
                            'views' => '71K views',
                            'image' => 'images/products/rudraksha-108.png',
                            'link' => 'https://instagram.com/divingems',
                        ],
                        [
                            'title' => 'Unboxing Sacred Gift Packaging',
                            'views' => '104K views',
                            'image' => 'images/categories/zodiac-bracelets.png',
                            'link' => 'https://instagram.com/divingems',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'yantras_frames',
                'type' => 'product_grid_4',
                'title' => 'Yantras & Sacred Frames',
                'subtitle' => '24K GOLD EMBOSSED GEOMETRIC ACCENTS ON MARIGOLD SILK',
                'badge_text' => 'VASTU ENERGIZERS',
                'button_text' => 'VIEW SACRED YANTRAS →',
                'button_link' => '/collection/yantras-sacred-frames',
                'category_id' => $savedCategories['yantras-sacred-frames']->id ?? null,
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 13,
                'content_data' => ['limit' => 4],
            ],
            [
                'section_key' => 'decor_story_banner',
                'type' => 'full_banner',
                'title' => 'Decor that Elevates Your Energy',
                'subtitle' => 'Handcrafted crystal trees and sacred accents that bring calm, balance and abundance into your sanctuary.',
                'badge_text' => 'SANCTUARY LIVING',
                'button_text' => 'SHOP DECOR COLLECTION →',
                'button_link' => '/collection/home-energy-decor',
                'columns' => 1,
                'is_visible' => true,
                'display_order' => 14,
                'content_data' => [
                    'image' => 'images/blog/home-peaceful-ritual.png',
                    'features' => ['Natural Gemstones', 'Cleansed & Blessed', 'Artisan Handcrafted', 'Vastu Aligned'],
                ],
            ],
            [
                'section_key' => 'customer_reviews',
                'type' => 'testimonials',
                'title' => 'Words from Our Patrons',
                'subtitle' => 'REAL EXPERIENCES OF TRANSFORMATION, BALANCE AND DELIGHT',
                'badge_text' => 'VERIFIED CLIENTS',
                'button_text' => 'READ MORE EXPERIENCES →',
                'button_link' => '/journal',
                'columns' => 2,
                'is_visible' => true,
                'display_order' => 15,
                'content_data' => [
                    'reviews' => [
                        [
                            'author' => 'Ananya Sharma',
                            'location' => 'Bandra, Mumbai',
                            'rating' => 5,
                            'title' => 'The energy shifted immediately in my living room.',
                            'quote' => 'I placed the 7-Chakra crystal tree near my meditation altar. The vibrancy of each stone and the authentic Cambay certification gave complete peace of mind. Truly exquisite craftsmanship.',
                            'product' => '7-Chakra Multi Crystal Gemstone Tree',
                            'image' => 'images/blog/article-choosing-piece.png',
                        ],
                        [
                            'author' => 'Dr. Pooja Verma',
                            'location' => 'Greater Kailash, New Delhi',
                            'rating' => 5,
                            'title' => 'Remarkable finish and profound spiritual grounding.',
                            'quote' => 'My Scorpio crystal bracelet arrived in secure tamper-evident packaging with authentic lab report. The bead weight, smooth polish, and energetic warmth are unmistakable. DIVINGEMS is unmatched.',
                            'product' => 'Scorpio Crystal Zodiac Bracelet',
                            'image' => 'images/blog/home-guide-gemstones.png',
                        ],
                    ],
                ],
            ],
            [
                'section_key' => 'journal_section',
                'type' => 'journal_grid',
                'title' => 'The DIVINGEMS Journal',
                'subtitle' => 'Insights, stories and simple guides on gemstones, zodiac wisdom and mindful living.',
                'badge_text' => 'STORIES WITH MEANING',
                'button_text' => 'VIEW ALL ARTICLES →',
                'button_link' => '/journal',
                'columns' => 4,
                'is_visible' => true,
                'display_order' => 16,
                'content_data' => ['limit' => 4],
            ],
        ];

        foreach ($defaultSections as $sData) {
            HomepageSection::updateOrCreate(
                ['section_key' => $sData['section_key']],
                $sData
            );
        }

        echo "HomepageDesignerSeeder completed: All reference categories, sections, and modules seeded successfully!\n";
    }
}
