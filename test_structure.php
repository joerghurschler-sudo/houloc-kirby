<?php
require __DIR__ . '/vendor/autoload.php';
$kirby = new Kirby();
$page = $kirby->site()->pages()->find('archives');
if (!$page) {
    echo "No archives page found\n";
} else {
    $expos = $page->expositions()->toStructure();
    echo "Expositions count: " . count($expos) . "\n";
    if (count($expos) > 0) {
        $first = $expos->first();
        echo "First expo id: " . $first->id() . "\n";
        echo "First expo title: " . $first->title() . "\n";
        echo "First expo images count: " . count($first->images()->toStructure()) . "\n";
        // Try direct file access
        $img = $first->image();
        echo "First expo image field: " . ($img ? $img->url() : 'null') . "\n";
    }
}
