<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');
$field = $expo->gallery();
echo "Field class: " . get_class($field) . "\n";
echo "Field key: " . $field->key() . "\n";
echo "Field value raw: " . var_export($field->value(), true) . "\n";
echo "Field isEmpty: " . ($field->isEmpty() ? 'yes' : 'no') . "\n";
// Check if toStructure exists
if (method_exists($field, 'toStructure')) {
    $s = $field->toStructure();
    echo "toStructure result: " . var_export($s, true) . "\n";
} else {
    echo "toStructure method does not exist on this Field class\n";
}
// Check the content array
echo "\nFull content data:\n";
print_r($expo->content()->toArray());
