<?php

/**
 * Houloc Image Converter Plugin
 * 
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 * Das Original wird gelöscht, die Content-File-Referenz auf .avif umgebogen.
 */

class HoulocImageConverter
{
    protected static $updating = false;

    private const MAX_WIDTH = 1920;
    private const AVIF_CRF = 25;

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

        $page = $file->page();
        if (!$page || !in_array($page->intendedTemplate()->name(), self::TARGET_TEMPLATES)) {
            return;
        }

        $ext = strtolower($file->extension());
        if (!in_array($ext, self::SUPPORTED_EXTENSIONS)) {
            return;
        }

        $srcPath = $file->root();
        $dir = dirname($srcPath);
        $base = pathinfo($srcPath, PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
        $outputPath = $dir . '/' . $base . '.avif';

        if (file_exists($outputPath)) {
            return;
        }

        // Konvertieren
        $converted = self::convertToAvif($srcPath, $outputPath);
        if (!$converted) {
            return;
        }

        // Dateiname VOR dem Löschen sichern (danach ist $file-Objekt invalid)
        $oldFilename = $file->filename();

        // Original löschen
        self::$updating = true;
        try {
            $file->delete();
        } finally {
            self::$updating = false;
        }

        // Content-File patchen: alte Referenz (foto.jpg) → neue (foto.avif)
        self::updateContentReference($page, $oldFilename, $base . '.avif');
    }

    private static function updateContentReference($page, $oldFilename, $newFilename)
    {
        // Mögliche Content-Files: Hauptfile + _changes (Panel-Draft)
        $candidates = [];

        $dir = $page->root();
        $cfn = $page->contentFileName();

        if ($cfn) {
            $candidates[] = $dir . '/' . $cfn;
        } else {
            $template = $page->intendedTemplate()->name();
            $candidates[] = $dir . '/' . $template . '.txt';
        }

        // _changes/ draft auch patchen wenn vorhanden
        $changesDir = $dir . '/_changes';
        if (is_dir($changesDir)) {
            foreach (glob($changesDir . '/*.txt') as $f) {
                $candidates[] = $f;
            }
        }

        foreach ($candidates as $contentFile) {
            // Sicherheitshalber: echte Datei? (Nicht Directory)
            if (!is_file($contentFile)) {
                continue;
            }

            $oldContent = file_get_contents($contentFile);
            $newContent = str_replace($oldFilename, $newFilename, $oldContent);

            if ($newContent !== $oldContent) {
                file_put_contents($contentFile, $newContent);
            }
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
