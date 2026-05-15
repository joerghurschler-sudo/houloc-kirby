<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');
echo "Field names found on page:\n";
foreach($expo->blueprint()->fields() as $name => $field) {
    echo "  $name (type: " . ($field['type'] ?? 'unknown') . ")\n";
}
echo "\nRaw images field value: " . var_export($expo->images()->value(), true) . "\n";
echo "images() class: " . get_class($expo->images()) . "\n";
$struct = $expo->images()->toStructure();
echo "toStructure result: " . var_export($struct, true) . "\n";
if ($struct) {
    echo "Structure count: " . $struct->count() . "\n";
}
