<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$page = $kirby->page('archives');
$expos = $page->children()->filterBy('intendedTemplate', 'exposition');
echo "Testing " . $expos->count() . " expositions\n";
$nullCount = 0;
$hasItems = 0;
foreach($expos as $expo) {
    $g = $expo->gallery()->value();
    if ($g === null || $g === '' || $g === false) {
        $nullCount++;
    } else {
        $hasItems++;
    }
}
echo "Gallery null/empty: $nullCount\n";
echo "Gallery has content: $hasItems\n";
// Try to see what first non-null gallery value looks like
foreach($expos as $expo) {
    $g = $expo->gallery()->value();
    if ($g !== null && $g !== '' && $g !== false) {
        echo "First non-null gallery for " . $expo->slug() . ": " . substr(var_export($g, true), 0, 100) . "\n";
        break;
    }
}
