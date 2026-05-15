<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');
// Try different approaches
echo "Approach 1: \$expo->gallery()->toStructure()\n";
try {
    $s = $expo->gallery()->toStructure();
    echo "Result: " . var_export($s, true) . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\nApproach 2: \$expo->gallery->toStructure()\n";
try {
    $s = $expo->gallery->toStructure();
    echo "Result: " . var_export($s, true) . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\nApproach 3: \$expo->content()->get('gallery')->toStructure()\n";
try {
    $s = $expo->content()->get('gallery')->toStructure();
    echo "Result: " . var_export($s, true) . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\nApproach 4: \$expo->content()->gallery->toStructure()\n";
try {
    $s = $expo->content()->gallery->toStructure();
    echo "Result: " . var_export($s, true) . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
