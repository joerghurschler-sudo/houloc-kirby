<?php

/**
 * Houloc Image Converter Plugin
 *
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 *
 * Ablauf:
 * 1. JPG/PNG/WebP → AVIF via ffmpeg (temp ausserhalb Content-Ordner)
 * 2. File::create() — Kirby registriert das AVIF inkl. UUID, Metadaten, File-Picker
 * 3. Original via $file->delete() löschen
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

    private const SOURCE_EXTS = ['jpg', 'jpeg', 'png', 'webp'];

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
        if (!in_array($ext, self::SOURCE_EXTS)) {
            return;
        }

        $srcPath = $file->root();
        $dir     = dirname($srcPath);
        $base    = pathinfo($srcPath, PATHINFO_FILENAME);
        $base    = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);

        // Prüfen ob AVIF bereits existiert (sollte nicht, aber sicher)
        if (file_exists($dir . '/' . $base . '.avif')) {
            return;
        }

        // Schritt 1: Konvertieren → temp (ausserhalb Content-Ordner!)
        $tempPath = sys_get_temp_dir() . '/houloc-' . $base . '.avif';
        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        if (!self::convertToAvif($srcPath, $tempPath)) {
            @unlink($tempPath);
            return;
        }

        // Schritt 2: AVIF via Kirby File::create() registrieren
        // Kirby kopiert die Datei aus temp in den Page-Ordner,
        // erstellt UUID, Metadaten, Content-Referenzen.
        self::$updating = true;
        try {
            \Kirby\Cms\File::create([
                'source'   => $tempPath,
                'parent'   => $page,
                'filename' => $base . '.avif',
            ]);
        } catch (\Throwable $e) {
            @unlink($tempPath);
            self::$updating = false;
            return;
        }
        self::$updating = false;

        // Temp löschen (Kirby hats kopiert)
        @unlink($tempPath);

        // Schritt 3: Original JPG/PNG löschen
        // Gallery-Referenz zeigt jetzt auf das AVIF (via Kirby File::create())
        $file->delete();
    }

    private static function convertToAvif($inputPath, $outputPath): bool
    {
        $info = self::getImageInfo($inputPath);
        if (!$info) {
            return false;
        }

        $width = $info['width'];
        $scaleFilter = $width > self::MAX_WIDTH
            ? 'scale=' . self::MAX_WIDTH . ':-1'
            : 'scale=iw:ih';

        $null = DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null';

        $cmd = sprintf(
            'ffmpeg -y -i %s -vf %s -c:v libsvtav1 -crf %d %s 2>%s',
            escapeshellarg($inputPath),
            $scaleFilter,
            self::AVIF_CRF,
            escapeshellarg($outputPath),
            $null
        );

        exec($cmd, $output, $returnCode);
        return $returnCode === 0 && file_exists($outputPath);
    }

    private static function getImageInfo($path): ?array
    {
        $null = DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null';

        $cmd = sprintf(
            'ffprobe -v error -select_streams v:0 -show_entries stream=width,height -of csv=s=x:p=0 %s 2>%s',
            escapeshellarg($path),
            $null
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

Kirby::plugin('houloc/image-converter', [
    'hooks' => [
        'file.create:after' => function ($file) {
            HoulocImageConverter::onFileCreate($file);
        },
    ]
]);
