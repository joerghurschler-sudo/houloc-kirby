<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');
$g = $expo->gallery();
echo "Type: " . gettype($g) . "\n";
echo "Methods: " . implode(", ", array_diff(get_class_methods($g), get_class_methods('Kirby\Cms\Field'))) . "\n";
// Try yaml decode on the raw text
$raw = file_get_contents('C:/xampp/htdocs/plainkit/content/archives/nymphs/exposition.txt');
echo "\nRaw file section for Gallery:\n";
if (preg_match('/Gallery:(.*?)(?=\n\w+:\s|$)/s', $raw, $m)) {
    echo "Matched length: " . strlen($m[1]) . "\n";
    echo "First 100 chars: " . substr($m[1], 0, 100) . "\n";
}
