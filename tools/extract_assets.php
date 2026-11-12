<?php

function crop_png($src_file, $dst_file, $x, $y, $w, $h) {
    if (!file_exists($src_file)) {
        echo "Source file missing: $src_file\n";
        return false;
    }
    $src = imagecreatefrompng($src_file);
    if (!$src) {
        echo "Failed to load: $src_file\n";
        return false;
    }
    $dst = imagecreatetruecolor($w, $h);
    // preserve alpha
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    
    imagecopyresampled($dst, $src, 0, 0, $x, $y, $w, $h, $w, $h);
    
    $dir = dirname($dst_file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    
    imagepng($dst, $dst_file, 8);
    imagedestroy($src);
    imagedestroy($dst);
    echo "Saved: " . basename($dst_file) . " ({$w}x{$h})\n";
    return true;
}

$ref_dir = __DIR__ . '/../DIVIGEMS-References';
$pub_dir = __DIR__ . '/../public/images';

// 1. Homepage (1024 x 1536)
$home = $ref_dir . '/01-homepage.png';
// Logo from header
crop_png($home, $pub_dir . '/logo-gold.png', 40, 0, 255, 60);

// Hero banner
crop_png($home, $pub_dir . '/hero/scorpio-hero.png', 0, 60, 1024, 335);

// 4 Category cards
// Row around Y=400 to 580
crop_png($home, $pub_dir . '/categories/natural-gemstones.png', 21, 403, 240, 175);
crop_png($home, $pub_dir . '/categories/zodiac-bracelets.png', 274, 403, 240, 175);
crop_png($home, $pub_dir . '/categories/gold-silver.png', 517, 403, 240, 175);
crop_png($home, $pub_dir . '/categories/sacred-essentials.png', 761, 403, 240, 175);

// Featured Products in Homepage
// Row around Y=650 to 880
crop_png($home, $pub_dir . '/products/scorpio-bracelet-card.png', 28, 650, 233, 148);
crop_png($home, $pub_dir . '/products/amethyst-bracelet-card.png', 280, 650, 233, 148);
crop_png($home, $pub_dir . '/products/om-pendant-card.png', 530, 650, 233, 148);
crop_png($home, $pub_dir . '/products/rudraksha-mala-card.png', 765, 650, 233, 148);

// Journal previews in Homepage
// Row around Y=1055 to 1180
crop_png($home, $pub_dir . '/blog/home-guide-gemstones.png', 38, 1055, 301, 133);
crop_png($home, $pub_dir . '/blog/home-zodiac-bracelets.png', 361, 1055, 301, 133);
crop_png($home, $pub_dir . '/blog/home-peaceful-ritual.png', 684, 1055, 301, 133);

// 2. Product Details (02-product-details.png: 1058 x 1487)
$p02 = $ref_dir . '/02-product-details.png';
// Main Scorpio bracelet photo
crop_png($p02, $pub_dir . '/products/scorpio-main-large.png', 36, 110, 532, 482);
// 3 Thumbnails
crop_png($p02, $pub_dir . '/products/scorpio-thumb-1.png', 70, 608, 140, 95);
crop_png($p02, $pub_dir . '/products/scorpio-thumb-2.png', 233, 608, 148, 95);
crop_png($p02, $pub_dir . '/products/scorpio-thumb-3.png', 398, 608, 140, 95);

// Banner "Made meaningful. Worn beautifully."
crop_png($p02, $pub_dir . '/banners/made-meaningful.png', 0, 924, 1058, 178);

// Related pieces in 02
crop_png($p02, $pub_dir . '/products/scorpio-amethyst.png', 33, 1175, 233, 155);
crop_png($p02, $pub_dir . '/products/scorpio-smoky.png', 287, 1175, 233, 155);
crop_png($p02, $pub_dir . '/products/scorpio-tigers-eye.png', 542, 1175, 233, 155);
crop_png($p02, $pub_dir . '/products/scorpio-moonstone.png', 796, 1175, 233, 155);

// 3. Product Description & Related (07-Product-Description.png: 828 x 1900)
$p07 = $ref_dir . '/07-Product-Description.png';
// Lifestyle zoom next to description
crop_png($p07, $pub_dir . '/products/scorpio-macro-desc.png', 475, 730, 333, 208);
// Related pieces in 07 (Complete your collection)
crop_png($p07, $pub_dir . '/products/related-amethyst-bead.png', 20, 1228, 185, 186);
crop_png($p07, $pub_dir . '/products/related-tigers-eye.png', 221, 1228, 185, 186);
crop_png($p07, $pub_dir . '/products/related-silver-om.png', 421, 1228, 185, 186);
crop_png($p07, $pub_dir . '/products/related-rudraksha.png', 623, 1228, 185, 186);
// Recently viewed in 07
crop_png($p07, $pub_dir . '/products/recent-scorpio.png', 29, 1618, 135, 110);
crop_png($p07, $pub_dir . '/products/recent-gold-silver.png', 432, 1618, 135, 105);

// 4. Blog Articles (03-blog-articles.png: 1058 x 1487)
$p03 = $ref_dir . '/03-blog-articles.png';
// Featured article hero
crop_png($p03, $pub_dir . '/blog/featured-capricorn-zodiac.png', 50, 281, 582, 355);
// 6 Article cards
crop_png($p03, $pub_dir . '/blog/article-choosing-piece.png', 34, 577, 318, 160);
crop_png($p03, $pub_dir . '/blog/article-small-rituals.png', 371, 577, 318, 160);
crop_png($p03, $pub_dir . '/blog/article-tradition-everyday.png', 705, 577, 318, 160);
crop_png($p03, $pub_dir . '/blog/article-before-choose-gemstone.png', 34, 911, 318, 160);
crop_png($p03, $pub_dir . '/blog/article-art-thoughtful-gifting.png', 371, 911, 318, 160);
crop_png($p03, $pub_dir . '/blog/article-closer-look-details.png', 705, 911, 318, 160);

// 5. Article & Social (04-article-social.png: 897 x 1752)
$p04 = $ref_dir . '/04-article-social.png';
// Hero image for "Small rituals for lasting beauty"
crop_png($p04, $pub_dir . '/blog/single-care-guide-hero.png', 37, 246, 823, 248);
// Social cards
crop_png($p04, $pub_dir . '/social/social-instagram.png', 41, 1032, 260, 135);
crop_png($p04, $pub_dir . '/social/social-youtube.png', 319, 1032, 260, 135);
crop_png($p04, $pub_dir . '/social/social-facebook.png', 596, 1032, 260, 135);
// Related stories
crop_png($p04, $pub_dir . '/blog/related-gemstone-care.png', 37, 1374, 261, 126);
crop_png($p04, $pub_dir . '/blog/related-zodiac-care.png', 321, 1374, 261, 126);
crop_png($p04, $pub_dir . '/blog/related-gold-silver-care.png', 600, 1374, 261, 126);

// 6. Admin Dashboard (06-admin-dashboard.png: 1568 x 1003)
$p06 = $ref_dir . '/06-admin-dashboard.png';
// Admin logo
crop_png($p06, $pub_dir . '/admin/admin-logo.png', 30, 10, 240, 75);
// Thumbnails in table and collection
crop_png($p06, $pub_dir . '/admin/scorpio-table-thumb.png', 500, 400, 68, 30);
crop_png($p06, $pub_dir . '/admin/om-table-thumb.png', 510, 442, 45, 45);
crop_png($p06, $pub_dir . '/admin/amethyst-table-thumb.png', 498, 498, 70, 30);
crop_png($p06, $pub_dir . '/admin/thumb-zodiac.png', 1022, 626, 80, 40);
crop_png($p06, $pub_dir . '/admin/thumb-gemstones.png', 1032, 672, 60, 40);
crop_png($p06, $pub_dir . '/admin/thumb-gold.png', 1032, 728, 62, 40);
crop_png($p06, $pub_dir . '/admin/thumb-sacred.png', 1028, 778, 68, 55);

echo "\nAll assets extracted successfully!\n";
