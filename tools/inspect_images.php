<?php
$dir = __DIR__ . '/../DIVIGEMS-References';
$files = array_merge(glob($dir . '/*.png'), glob(__DIR__ . '/../*.png'));
foreach ($files as $file) {
    $info = getimagesize($file);
    echo basename($file) . " => " . $info[0] . "x" . $info[1] . "\n";
}
