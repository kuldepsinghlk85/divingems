<?php
$path = 'C:/Users/hp/.gemini/antigravity/brain/dfbb4deb-66bc-4bcc-81b6-dcbf1d28929b/.user_uploaded/media_1794534446901_b1eb181c.png';
if (file_exists($path)) {
    $info = getimagesize($path);
    echo "Dimensions: " . $info[0] . " x " . $info[1] . "\n";
} else {
    echo "File not found: $path\n";
}
