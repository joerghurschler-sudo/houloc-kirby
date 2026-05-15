<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');

// Try the exact template approach
$imgStructure = $expo->gallery()->toStructure();
echo "Type: " . gettype($imgStructure) . "\n";
echo "Is null: " . ($imgStructure === null ? 'yes' : 'no') . "\n";
echo "Count: " . (is_object($imgStructure) && method_exists($imgStructure, 'count') ? $imgStructure->count() : 'N/A') . "\n";

if ($imgStructure) {
    echo "First item class: " . get_class($imgStructure->first()) . "\n";
    $first = $imgStructure->first();
    echo "First src: " . $first->src() . "\n";
    echo "First src class: " . get_class($first->src()) . "\n";
}
