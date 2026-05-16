<?php

/**
 * Houloc Image Converter Plugin
 * 
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 * Das konvertierte AVIF ersetzt das Original im Content-Ordner der Seite.
 * 
 * Kirby 5 Plugin: registriert sich via Kirby::plugin() — der Rückgabewert
 * von index.php wird von Kirby ignoriert (F::loadOnce wirft ihn weg).
 */

class HoulocImageConverter
{
    protected static $updating = false;

    private const MAX_WIDTH = 1920;
    private const AVIF_CRF = 25;

    // Templates, die automatisch konvertieren sollen
    private const TARGET_TEMPLATES = [
        'exposition', 'performance', 'video',
        'artist', 'home',
        'apropos', 'presse',
    ];

    private const SUPPORTED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function onFileCreate($file)
    {
        if (self::$updating) {
            return;
        }

        // Nur Ziel-Templates verarbeiten
        $page = $file->page();
        if (!$page || !in_array($page->intendedTemplate()->name(), self::TARGET_TEMPLATES)) {
            return;
        }

        // Nur Bilder verarbeiten
        $ext = strtolower($file->extension());
        if (!in_array($ext, self::SUPPORTED_EXTENSIONS)) {
            return;
        }

        // Original-Pfad und Ziel-Pfad (gleicher Ordner, neue Extension)
        $srcPath = $file->root();
        $dir = dirname($srcPath);
        $base = pathinfo($srcPath, PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
        $outputPath = $dir . '/' . $base . '.avif';

        // Nicht nochmal konvertieren wenn AVIF schon existiert
        if (file_exists($outputPath)) {
            return;
        }

        // Konvertieren
        $converted = self::convertToAvif($srcPath, $outputPath);
        if (!$converted) {
            return;
        }

        // Original löschen (AVIF übernimmt den Platz)
        // Verwende updating-Flag um Rekursion zu vermeiden
        self::$updating = true;
        try {
            $file->delete();
        } finally {
            self::$updating = false;
        }
    }

    private static function convertToAvif($inputPath, $outputPath)
    {
        $info = self::getImageInfo($inputPath);
        if (!$info) {
            return false;
        }

        $width = $info['width'];
        $scaleFilter = $width > self::MAX_WIDTH
            ? 'scale=' . self::MAX_WIDTH . ':-1'
            : 'scale=iw:ih';

        $cmd = sprintf(
            'ffmpeg -y -i %s -vf %s -c:v libsvtav1 -crf %d %s 2>NUL',
            escapeshellarg($inputPath),
            $scaleFilter,
            self::AVIF_CRF,
            escapeshellarg($outputPath)
        );

        exec($cmd, $output, $returnCode);

        return $returnCode === 0 && file_exists($outputPath);
    }

    private static function getImageInfo($path)
    {
        $cmd = sprintf(
            'ffprobe -v error -select_streams v:0 -show_entries stream=width,height -of csv=s=x:p=0 %s 2>NUL',
            escapeshellarg($path)
        );

        $output = [];
        exec($cmd, $output);

        if (count($output) === 0) {
            return null;
        }

        $parts = explode('x', $output[0]);
        if (count($parts) !== 2) {
            return null;
        }

        return [
            'width' => (int) $parts[0],
            'height' => (int) $parts[1]
        ];
    }
}

// Kirby 5: Plugin via static-Methode registrieren (return aus index.php
// wird von Kirby ignoriert!)
Kirby::plugin('houloc/image-converter', [
    'hooks' => [
        'file.create:after' => function ($file) {
            HoulocImageConverter::onFileCreate($file);
        }
    ]
]);
