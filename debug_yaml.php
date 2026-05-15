<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$page = $kirby->page('archives');
$item = $page->expositions()->toStructure()->first();
echo "id: " . $item->id() . "\n";
echo "title: " . $item->title() . "\n";
echo "images value: " . json_encode($item->images()->value()) . "\n";
echo "images structure count: " . count($item->images()->toStructure()) . "\n";
echo "\nraw yaml for first expo:\n";
$expos = $page->expositions()->toStructure();
echo "count: " . count($expos) . "\n";
