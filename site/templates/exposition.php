<?php
$title = $page->title()->value();
$info = $page->info()->value();
$description = $page->description()->value();
$text = $page->text()->value();

// Get all image files from page folder via Kirby Files API or gallery structure
$galleryStruct = $page->gallery()->toStructure();
$hasGallery = $galleryStruct && $galleryStruct->count() > 0;
$flyerFile = null;
$galleryFiles = [];

if ($hasGallery) {
    // Use gallery structure for ordering (Panel reorder)
    // Check if a specific flyer is set via the flyer files field
    $explicitFlyer = null;
    $flyerField = $page->flyer();
    if ($flyerField) {
        try {
            $explicitFlyer = $flyerField->toFile();
        } catch (\Exception $e) {
            $explicitFlyer = null;
        }
    }
    
    $flyerSet = false;
    foreach ($galleryStruct as $item) {
        $file = $item->image()->toFile();
        if (!$file) continue;
        $ext = strtolower(pathinfo($file->filename(), PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','gif','webp','avif'])) continue;
        
        // If explicit flyer is set and this matches, it's the flyer
        // Otherwise, first image is the flyer
        $isFlyer = $explicitFlyer && $file->filename() === $explicitFlyer->filename();
        
        if (!$flyerSet && ($isFlyer || !$explicitFlyer)) {
            $flyerFile = $file;
            $flyerSet = true;
        } else {
            $galleryFiles[] = $file;
        }
    }
} else {
    // Fallback: use page files sorted by modified date
    $allFiles = $page->files()->sortBy('modified', 'desc');
    
    // Try Kirby file field first, fall back to text field with basename
    $flyerField = $page->flyer();
    if ($flyerField) {
        try {
            $flyerFile = $flyerField->toFile();
        } catch (\Exception $e) {
            $flyerFile = null;
        }
    }
    if (!$flyerFile) {
        $flyerVal = $page->flyer()->value();
        if ($flyerVal) {
            $flyerBasename = basename($flyerVal);
            $flyerFile = $page->file($flyerBasename);
        }
    }
    
    foreach ($allFiles as $f) {
        $ext = strtolower(pathinfo($f->filename(), PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp','avif'])) {
            if ($flyerFile && $f->filename() === $flyerFile->filename()) {
                continue; // already identified as flyer
            }
            if (!$flyerFile && $flyerFile === null) {
                $flyerFile = $f;
            } else {
                $galleryFiles[] = $f;
            }
        }
    }
}

// Build JSON-LD
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Event',
    'name' => $title,
    'description' => strip_tags($text ?: $description),
    'location' => [
        '@type' => 'Place',
        'name' => 'Le Houloc'
    ]
];
?>
<section class="exposition-detail">
    <?php if($flyerFile): ?>
    <div class="expo-flyer">
        <img src="<?= $flyerFile->url() ?>" alt="<?= html($title) ?> flyer">
    </div>
    <?php endif; ?>
    
    <h1><?= html($title) ?></h1>
    
    <?php if($info): ?>
    <p class="expo-info"><?= $info ?></p>
    <?php endif; ?>
    
    <?php if($description): ?>
    <div class="expo-description"><?= $description ?></div>
    <?php endif; ?>
    
    <?php if($text): ?>
    <div class="expo-text"><?= $text ?></div>
    <?php endif; ?>
    
    <?php if(!empty($galleryFiles)): ?>
    <div class="expo-gallery">
        <?php foreach($galleryFiles as $f): ?>
        <figure>
            <img src="<?= $f->url() ?>" alt="<?= html($title) ?>">
            <?php if($f->caption()->isNotEmpty()): ?>
            <figcaption><?= $f->caption()->value() ?></figcaption>
            <?php endif; ?>
        </figure>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<script type="application/ld+json">
<?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
