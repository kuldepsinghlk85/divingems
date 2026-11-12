<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\StoreSetting;
use App\Models\SocialLink;
use App\Models\MessageTemplate;
use App\Models\Article;
use App\Models\Product;

// 1. Admin user
User::where('email', 'admin@divigems.com')->update(['email' => 'admin@divingems.com']);
echo "Admin user: " . User::where('email', 'admin@divingems.com')->value('email') . PHP_EOL;

// 2. Store settings
StoreSetting::set('store_name', 'DIVINGEMS.com', 'general');
StoreSetting::set('contact_email', 'care@divingems.com', 'contact');
echo "Store name: " . StoreSetting::get('store_name') . PHP_EOL;
echo "Contact email: " . StoreSetting::get('contact_email') . PHP_EOL;

// 3. Social links
foreach (SocialLink::all() as $link) {
    $link->url = str_replace('divigems', 'divingems', $link->url);
    $link->save();
    echo "Social [{$link->platform}]: {$link->url}" . PHP_EOL;
}

// 4. Message templates
foreach (MessageTemplate::all() as $tpl) {
    $tpl->subject = str_replace('DIVIGEMS', 'DIVINGEMS', $tpl->subject);
    $tpl->body = str_replace('DIVIGEMS', 'DIVINGEMS', $tpl->body);
    $tpl->save();
}
echo "Message templates updated." . PHP_EOL;

// 5. Articles
foreach (Article::all() as $art) {
    $art->subtitle = str_replace('DIVIGEMS', 'DIVINGEMS', $art->subtitle);
    $art->content = str_replace('DIVIGEMS', 'DIVINGEMS', $art->content);
    $art->save();
}
echo "Articles updated." . PHP_EOL;

// 6. Products
foreach (Product::all() as $prod) {
    $prod->delivery_returns = str_replace('DIVIGEMS', 'DIVINGEMS', $prod->delivery_returns);
    $prod->save();
}
echo "Products updated." . PHP_EOL;

echo "All database records have been seamlessly updated to divingems.com / DIVINGEMS!" . PHP_EOL;
