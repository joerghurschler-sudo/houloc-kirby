<?php

/**
 * Houloc Image Converter Plugin
 *
 * Zweiphasige Konvertierung: (1) AVIF neben Original legen beim Upload,
 * (2) Content-File patchen + Original löschen beim Speichern der Seite.
 * So ist die Gallery-Referenz garantiert schon geschrieben.
 *
 * Benutzt libsvtav1 (schnell, gute Qualität) — max 1920px, CRF 25 (~JPEG 80%).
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

    // === Phase 1: File Upload → AVIF konvertieren ===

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
        $avifPath = $dir . '/' . $base . '.avif';

        if (file_exists($avifPath)) {
            return;
        }

        self::convertToAvif($srcPath, $avifPath);
    }

    // === Phase 2: Page Update → Content patchen + Original löschen ===

    public static function onPageUpdate($newPage, $oldPage)
    {
        if (self::$updating) {
            return;
        }

        if (!in_array($newPage->intendedTemplate()->name(), self::TARGET_TEMPLATES)) {
            return;
        }

        $dir = $newPage->root();

        // Alle Source-Dateien (jpg/png/webp) im Page-Ordner finden
        foreach (self::SOURCE_EXTS as $ext) {
            foreach (glob($dir . '/*.' . $ext) as $srcPath) {
                $base = pathinfo($srcPath, PATHINFO_FILENAME);
                // Sonderzeichen aus dem Dateinamen entfernen (wie bei Konvertierung)
                $cleanBase = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
                $avifPath = $dir . '/' . $cleanBase . '.avif';

                if (!file_exists($avifPath)) {
                    continue;
                }

                $srcFilename = basename($srcPath);
                $avifFilename = $cleanBase . '.avif';

                // Content-File patchen
                self::updateContentReference($newPage, $srcFilename, $avifFilename);

                // Original löschen (nicht via Kirby API — das File-Objekt existiert
                // evtl. nicht mehr, da wir Phase 2 erst beim Page-Save ausführen)
                self::$updating = true;
                try {
                    unlink($srcPath);
                    // Auch Kirby-Metadaten löschen
                    $metaFile = $dir . '/' . $srcFilename . '.txt';
                    if (file_exists($metaFile)) {
                        unlink($metaFile);
                    }
                } finally {
                    self::$updating = false;
                }
            }
        }
    }

    // === Content-File patchen ===

    private static function updateContentReference($page, $oldFilename, $newFilename)
    {
        $dir = $page->root();
        $candidates = [];

        // Haupt-Content-File
        $cfn = $page->contentFileName();
        if ($cfn) {
            $candidates[] = $dir . '/' . $cfn;
        } else {
            $candidates[] = $dir . '/' . $page->intendedTemplate()->name() . '.txt';
        }

        // _changes/ Draft (Panel editiert im Draft-Modus)
        $changesDir = $dir . '/_changes';
        if (is_dir($changesDir)) {
            foreach (glob($changesDir . '/*.txt') as $f) {
                $candidates[] = $f;
            }
        }

        foreach ($candidates as $contentFile) {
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

    // === AVIF-Konvertierung (libsvtav1) ===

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

// Kirby 5: Plugin via static-Methode registrieren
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
