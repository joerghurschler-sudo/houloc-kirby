<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$page = $kirby->page('archives');

function getFieldValue($field) {
    return is_object($field) ? $field->value() : $field;
}

$kirbyArchiveData = [];
$kirbyArchiveData['expositions'] = [];
foreach($page->children()->filterBy('intendedTemplate', 'exposition') as $expo) {
    $images = [];
    foreach($expo->images()->toStructure() as $img) {
        $src = $img->src()->value();
        $imgUrl = $src ? $expo->url() . '/' . $src : '';
        $images[] = ['src' => $imgUrl, 'caption' => getFieldValue($img->caption())];
    }
    $kirbyArchiveData['expositions'][] = [
        'id' => $expo->slug()->value(),
        'title' => $expo->title()->value(),
        'year' => '',
        'image' => $expo->flyer()->value() ? $expo->url() . '/' . $expo->flyer()->value() : '',
        'description' => getFieldValue($expo->description()),
        'info' => getFieldValue($expo->info()),
        'flyer' => getFieldValue($expo->flyer()),
        'text' => getFieldValue($expo->text()),
        'images' => $images
    ];
}

$kirbyJson = json_encode($kirbyArchiveData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
echo "JSON length: " . strlen($kirbyJson) . "\n";
echo "First expo: " . substr($kirbyJson, 0, 200) . "\n";
