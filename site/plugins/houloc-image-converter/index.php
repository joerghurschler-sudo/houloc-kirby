<?php

/**
 * Houloc Image Converter Plugin
 *
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 *
 * Einfach: JPG/PNG/WebP → AVIF im selben Ordner.
 * Das Original bleibt erhalten, damit Gallery-Referenzen und File-Picker
 * weiterhin funktionieren. Das AVIF liegt bereit für zukünftige Nutzung.
 */

class HoulocImageConverter
{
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
        $page = $file->page();
        if (!$page || !in_array($page->intendedTemplate()->name(), self::TARGET_TEMPLATES)) {
            return;
        }

        $ext = strtolower($file->extension());
        if (!in_array($ext, self::SOURCE_EXTS)) {
            return;
        }

        $srcPath = $file->root();
        $dir = dirname($srcPath);
        $base = pathinfo($srcPath, PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
        $avifPath = $dir . '/' . $base . '.avif';

        if (file_exists($avifPath)) {
            return;
        }

        $tempPath = sys_get_temp_dir() . '/houloc-' . $base . '.avif';

        if (!self::convertToAvif($srcPath, $tempPath)) {
            @unlink($tempPath);
            return;
        }

        rename($tempPath, $avifPath);
        // Original bleibt — Gallery-Referenzen funktionieren weiterhin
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

    private static function getImageInfo($path): ?array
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

Kirby::plugin('houloc/image-converter', [
    'hooks' => [
        'file.create:after' => function ($file) {
            HoulocImageConverter::onFileCreate($file);
        },
    ]
]);
