<?php

/**
 * Houloc Image Converter Plugin
 *
 * Konvertiert hochgeladene Bilder automatisch in AVIF.
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
 *
 * Phase 1 (file.create:after): JPG/PNG → AVIF konvertieren, Original löschen
 * Phase 2 (page.update:after): Content-File patchen — alle Referenzen auf
 *   $basename.jpg/.jpeg/.png/.webp → $basename.avif umbiegen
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

    // === Phase 1: File Upload → AVIF konvertieren + Original löschen ===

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
        $dir = dirname($srcPath);
        $base = pathinfo($srcPath, PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);

        $tempPath  = sys_get_temp_dir() . '/houloc-' . $base . '.avif';
        $avifPath  = $dir . '/' . $base . '.avif';

        if (file_exists($avifPath)) {
            return;
        }

        if (!self::convertToAvif($srcPath, $tempPath)) {
            @unlink($tempPath);
            return;
        }

        // Original löschen (JPG/PNG/WebP) — Kirby managed Content-Eintrag
        $file->delete();

        // AVIF an Ort und Stelle
        rename($tempPath, $avifPath);
    }

    // === Phase 2: Page speichern → Content-Referenzen auf .avif umbiegen ===

    public static function onPageUpdate($newPage, $oldPage)
    {
        if (self::$updating) {
            return;
        }

        if (!in_array($newPage->intendedTemplate()->name(), self::TARGET_TEMPLATES)) {
            return;
        }

        $dir = $newPage->root();

        // Alle .avif-Dateien im Page-Ordner finden
        foreach (glob($dir . '/*.avif') as $avifPath) {
            $base = pathinfo($avifPath, PATHINFO_FILENAME);
            $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
            $avifFilename = $base . '.avif';

            // Check ob dazu eine Source-Datei (.jpg/.png) existiert
            // Wenn ja, wurde sie beim Upload konvertiert und gelöscht.
            // Die Content-Referenz muss noch umgebogen werden.
            $sourceExists = false;
            foreach (self::SOURCE_EXTS as $ext) {
                if (file_exists($dir . '/' . $base . '.' . $ext)) {
                    $sourceExists = true;
                    break;
                }
            }
            if ($sourceExists) {
                continue; // Source existiert noch → nicht von diesem Upload
            }

            // Content-File patchen: $base.jpg/.jpeg/.png/.webp → $base.avif
            self::patchContentFiles($dir, $base, $avifFilename);
        }
    }

    // === Content-File patchen ===

    private static function patchContentFiles($dir, $base, $avifFilename)
    {
        $pattern = '/' . preg_quote($base, '/') . '\.(?:' . implode('|', self::SOURCE_EXTS) . ')/i';
        $candidates = [];

        // Alle TXT-Dateien im Page-Ordner ausser File-Metadaten (*.jpg.txt etc.)
        foreach (glob($dir . '/*.txt') as $f) {
            $name = basename($f);
            $isMeta = false;
            foreach (self::SOURCE_EXTS as $ext) {
                if (str_ends_with($name, '.' . $ext . '.txt')) {
                    $isMeta = true;
                    break;
                }
            }
            if (!$isMeta) {
                $candidates[] = $f;
            }
        }

        // _changes/ Draft
        $changesDir = $dir . '/_changes';
        if (is_dir($changesDir)) {
            foreach (glob($changesDir . '/*.txt') as $f) {
                $candidates[] = $f;
            }
        }

        foreach (array_unique($candidates) as $contentFile) {
            if (!is_file($contentFile)) {
                continue;
            }

            $oldContent = file_get_contents($contentFile);
            $newContent = preg_replace($pattern, $avifFilename, $oldContent);

            if ($newContent !== null && $newContent !== $oldContent) {
                file_put_contents($contentFile, $newContent);
            }
        }
    }

    // === AVIF-Konvertierung ===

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
        'page.update:after' => function ($newPage, $oldPage) {
            HoulocImageConverter::onPageUpdate($newPage, $oldPage);
        },
    ]
]);
