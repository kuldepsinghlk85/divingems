<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\HomepageSection;
use App\Models\Category;

// 1. Verify Festive Collection exists and is visible
$section = HomepageSection::where('section_key', 'festive_collection')->first();
echo "Initial festive_collection visible: " . ($section->is_visible ? 'YES' : 'NO') . "\n";

// 2. Toggle to invisible
$section->is_visible = false;
$section->save();
echo "Toggled to invisible.\n";

// Check if visible sections query excludes it
$visibleKeys = HomepageSection::where('is_visible', true)->pluck('section_key')->toArray();
$festiveInVisible = in_array('festive_collection', $visibleKeys);
echo "Is festive_collection in visible sections? " . ($festiveInVisible ? 'YES (ERROR)' : 'NO (CORRECT: HIDDEN)') . "\n";

// 3. Toggle back to visible
$section->is_visible = true;
$section->save();
echo "Toggled back to visible.\n";

// 4. Test adding a brand new category
$testCatSlug = 'sacred-copper-vessels';
$testCat = Category::firstOrCreate(
    ['slug' => $testCatSlug],
    [
        'name' => 'Sacred Copper Vessels',
        'icon' => '🪔',
        'description' => 'Pure hammered copper water vessels and puja accessories.',
        'display_order' => 25,
        'is_featured_home' => true,
        'is_active' => true,
    ]
);
echo "New category created: {$testCat->name} (Slug: {$testCat->slug}, ID: {$testCat->id})\n";

// Clean up test category
$testCat->delete();
echo "Category creation and cleanup verified successfully!\n";
