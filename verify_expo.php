<?php
/**
 * Kirby Expo Verification Script
 * Run via: php verify_expo.php
 */

$basePath = __DIR__;
$exposPath = $basePath . '/content/archives/expositions';

// Get all exposition directories
$dirs = glob($exposPath . '/*');
$errors = [];
$success = [];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    
    $expoFile = $dir . '/exposition.txt';
    if (!file_exists($expoFile)) continue;
    
    $slug = basename($dir);
    $content = file_get_contents($expoFile);
    
    // Get page via Kirby (if available)
    $pageFile = $dir . '/.page.php';
    
    // Parse txt manually
    $fields = [];
    $blocks = explode("\n----\n", $content);
    
    foreach ($blocks as $block) {
        $lines = explode("\n", $block);
        foreach ($lines as $line) {
            if (preg_match('/^(\w+):\s*(.*)$/', $line, $m)) {
                $key = $m[1];
                $value = $m[2];
                if (!isset($fields[$key]) || $fields[$key] === '') {
                    $fields[$key] = $value;
                }
            }
        }
    }
    
    // Check if title is properly separated from other fields
    $title = $fields['Title'] ?? '';
    
    // Title should NOT contain merged field values
    if (strpos($title, 'Slug:') !== false || 
        strpos($title, 'Info:') !== false || 
        strpos($title, 'Description:') !== false ||
        strpos($title, '----') !== false) {
        $errors[] = "$slug: Title field appears to contain merged content";
    } else {
        $success[] = "$slug: OK (Title: " . substr($title, 0, 50) . "...)";
    }
}

echo "=== Kirby Expo Verification ===\n\n";
echo "SUCCESS (" . count($success) . "):\n";
foreach ($success as $s) echo "  - $s\n";
echo "\nERRORS (" . count($errors) . "):\n";
foreach ($errors as $e) echo "  - $e\n";

echo "\nEXPO DONE\n";