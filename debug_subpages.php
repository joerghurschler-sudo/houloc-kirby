<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$page = $kirby->page('archives');
echo "Page: " . $page->title() . "\n";
echo "Children count: " . $page->children()->count() . "\n";
foreach($page->children() as $child) {
    echo "  Child: " . $child->slug() . " (template: " . $child->intendedTemplate() . ")\n";
}
