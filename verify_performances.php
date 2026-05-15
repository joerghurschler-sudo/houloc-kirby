<?php
// Simple Kirby content file parser verification
$performanceSlugs = [
    'capharnaum',
    'diner-noel-2019',
    'diner-noel-2024',
    'diner-noel-culinaire-2021',
    'diner-noel-culinaire-sonore',
    'dune-rive-a-lautre',
    'lectures-et-accrochage',
    'premiere-fete-soleil-nord-est',
    'raccords-soleil-nord-est',
    'soleil-nord-est-performances-sonores',
    'tout-commencera-par-un-verre'
];

function parseContentFile($filepath) {
    $content = file_get_contents($filepath);
    $lines = explode("\n", $content);
    $fields = [];
    $currentField = null;
    $currentValue = '';
    $inYamlList = false;
    $yamlListIndent = 0;
    
    foreach ($lines as $line) {
        // Check for field: value (inline field)
        if (preg_match('/^([a-zA-Z_]+):\s*(.*)$/', $line, $matches)) {
            if ($currentField) {
                $fields[$currentField] = $currentValue;
            }
            $currentField = $matches[1];
            $currentValue = $matches[2];
            $inYamlList = false;
            
            // Check if starts a YAML list
            if (trim($currentValue) === '' || trim($currentValue) === '-') {
                $inYamlList = true;
                $yamlListIndent = strlen($line) - strlen(ltrim($line));
                if (trim($currentValue) === '-') {
                    $currentValue = '-';
                } else {
                    $currentValue = '';
                }
            }
        } elseif ($inYamlList && (preg_match('/^(\s*)-\s*(.*)$/', $line, $matches) || $line === '----')) {
            // YAML list item or separator
            if ($line === '----') {
                $fields[$currentField] = $currentValue;
                $currentField = null;
                $currentValue = '';
                $inYamlList = false;
            } elseif (strlen($line) - strlen(ltrim($line)) === $yamlListIndent + 2) {
                // Item in list
                $currentValue .= "\n" . $line;
            }
        } elseif ($currentField !== null && $line !== '----') {
            $currentValue .= "\n" . $line;
        } elseif ($line === '----') {
            if ($currentField) {
                $fields[$currentField] = $currentValue;
                $currentField = null;
                $currentValue = '';
            }
            $inYamlList = false;
        }
    }
    if ($currentField) {
        $fields[$currentField] = $currentValue;
    }
    return $fields;
}

echo "Verifying Kirby content files...\n\n";
$allOk = true;

foreach ($performanceSlugs as $slug) {
    $filepath = __DIR__ . "/content/archives/performances/$slug/performance.txt";
    if (!file_exists($filepath)) {
        echo "ERROR: $slug - file not found\n";
        $allOk = false;
        continue;
    }
    
    $fields = parseContentFile($filepath);
    echo "=== $slug ===\n";
    
    // Check required fields
    $required = ['Title', 'Slug', 'Info'];
    foreach ($required as $f) {
        if (!isset($fields[$f]) || trim($fields[$f]) === '') {
            echo "  ERROR: Missing or empty field: $f\n";
            $allOk = false;
        } else {
            $val = trim($fields[$f]);
            if ($f === 'Title' || $f === 'Slug' || $f === 'Info') {
                echo "  $f: $val\n";
            }
        }
    }
    
    // Check gallery field
    if (isset($fields['gallery'])) {
        $galleryContent = $fields['gallery'];
        // Count items
        $itemCount = substr_count($galleryContent, "\n  -");
        if ($itemCount > 0) {
            echo "  gallery: $itemCount items\n";
            // Parse gallery items
            $items = [];
            $itemMatches = [];
            if (preg_match_all('/-\s*\n\s*src:\s*(.+)/', $galleryContent, $itemMatches)) {
                foreach ($itemMatches[1] as $src) {
                    echo "    - src: $src\n";
                }
            }
        } else {
            echo "  gallery: empty\n";
        }
    } else {
        echo "  gallery: not present (OK - no images)\n";
    }
    
    // Verify no empty description/text/flyer fields
    $shouldBeEmpty = ['Description', 'Text', 'Flyer'];
    foreach ($shouldBeEmpty as $f) {
        if (isset($fields[$f]) && trim($fields[$f]) !== '') {
            echo "  WARNING: $f should be empty but has value\n";
        }
    }
    
    echo "\n";
}

if ($allOk) {
    echo "ALL 11 PERFORMANCE FILES VALID\n";
} else {
    echo "SOME ERRORS FOUND\n";
}
