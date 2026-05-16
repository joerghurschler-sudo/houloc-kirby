<?php

/**
 * Houloc Image Converter Plugin
 * 
 * Converts uploaded images to AVIF when uploaded via Kirby Panel.
 * Uses libsvtav1 (fast, good quality) instead of libaom-av1 (slow).
 */

class HoulocImageConverter
{
    protected static $updating = false;

    private const MAX_WIDTH = 1920;
    private const AVIF_CRF = 25;
    private const OUTPUT_DIR = 'media/img';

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
        $outputFilename = self::getOutputFilename($srcPath);
        $outputPath = self::getAbsolutePath(self::OUTPUT_DIR . '/' . $outputFilename);

        if (file_exists($outputPath)) {
            return;
        }

        $converted = self::convertToAvif($srcPath, $outputPath);
        if (!$converted) {
            return;
        }

        // Original is kept so Panel's files selector still works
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

    private static function getOutputFilename($inputPath)
    {
        $base = pathinfo($inputPath, PATHINFO_FILENAME);
        $base = preg_replace('/[^a-zA-Z0-9_-]/', '', $base);
        return $base . '.avif';
    }

    private static function getAbsolutePath($relativePath)
    {
        return kirby()->roots()->index() . '/' . $relativePath;
    }
}

// Plugin registration — THIS is what makes the hook actually fire
return [
    'hooks' => [
        'file.create:after' => function ($file) {
            HoulocImageConverter::onFileCreate($file);
        }
    ]
];
