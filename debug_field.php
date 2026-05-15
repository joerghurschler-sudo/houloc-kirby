<?php
require __DIR__ . '/kirby/bootstrap.php';
$kirby = new Kirby\Cms\App();
$expo = $kirby->page('archives/nymphs');

// What type of object is returned by gallery()?
$g = $expo->gallery();
echo "gallery() class: " . get_class($g) . "\n";
echo "gallery() key: " . $g->key() . "\n";

// Check the internal data
$refl = new ReflectionClass($g);
$prop = $refl->getProperty('data');
$prop->setAccessible(true);
$data = $prop->getValue($g);
echo "Internal data:\n";
print_r($data);
