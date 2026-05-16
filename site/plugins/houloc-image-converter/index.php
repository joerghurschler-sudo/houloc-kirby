<?php

/**
 * Houloc Image Converter Plugin
 *
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 *
 * Einfach: JPG/PNG/WebP → AVIF im selben Ordner (via File::create()).
 * Das Original bleibt erhalten — Gallery-Referenzen bleiben gültig.
 */

class HoulocImageConverter
{
    protected static $updating = false;

    private const MAX_WIDTH = 1920;
    private const AVIF_CRF = 25;

    private const TARGET_TEMPLATES = [
        'exposition', 'performance', 'video',
        'artist', 'home', 'partenaire',
        'apropos', 'presse',
        'article',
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
        $base    = pathinfo($srcPath, PATHINFO_FILENAME);
        $base    = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);

        $avifFilename = $base . '.avif';

        // Nur konvertieren wenn AVIF noch nicht existiert
        $tempPath = sys_get_temp_dir() . '/houloc-' . $base . '.avif';
        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        if (!self::convertToAvif($srcPath, $tempPath)) {
            @unlink($tempPath);
            return;
        }

        // AVIF via Kirby registrieren (File::create() managed UUID + Metadaten)
        self::$updating = true;
        try {
            \Kirby\Cms\File::create([
                'source'   => $tempPath,
                'parent'   => $page,
                'filename' => $avifFilename,
            ]);
        } catch (\Throwable $e) {
            @unlink($tempPath);
            self::$updating = false;
            return;
        }
        self::$updating = false;

        @unlink($tempPath);
        // Original bleibt — Gallery-Referenzen, File-Picker, alles funktioniert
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