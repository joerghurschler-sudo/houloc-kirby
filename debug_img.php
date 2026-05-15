<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$page = $kirby->page('archives');
if (!$page) { echo "no page found"; exit; }
$expos = $page->expositions()->toStructure();
echo "expositions count: " . count($expos) . "\n";
$item = $expos->first();
if (!$item) { echo "no item found"; exit; }
echo "first item id: " . $item->id() . "\n";
$imagesField = $item->images();
echo "images field class: " . get_class($imagesField) . "\n";
echo "images field value: " . json_encode($imagesField->value()) . "\n";
$imgStruct = $imagesField->toStructure();
echo "images structure count: " . ($imgStruct ? count($imgStruct) : 'null') . "\n";
