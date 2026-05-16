<?php
/**
 * Houloc Image Converter Plugin
 */

load([
    'HoulocImageConverter' => 'index.php'
], __DIR__);

return [
    'hooks' => [
        'file.create:after' => function ($file) {
            HoulocImageConverter::onFileCreate($file);
        }
    ]
];