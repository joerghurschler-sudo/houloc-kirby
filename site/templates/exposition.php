<?php
$title = $page->title()->value();
$info = $page->info()->value();
$description = $page->description()->value();
$text = $page->text()->value();

// Get all image files from page folder via Kirby Files API
$allFiles = $page->files()->sortBy('modified', 'desc');

// Identify flyer: use Flyer field from content if it exists and matches a real file
$flyerVal = $page->flyer()->value();
$flyerFile = null;
$galleryFiles = [];

if ($flyerVal) {
    // The Flyer field stores "img/filename.jpg" (legacy prefix)
    // On disk the file is just "filename.jpg" without the img/ prefix
    $flyerBasename = basename($flyerVal);
    $flyerFile = $page->file($flyerBasename);
}

foreach ($allFiles as $f) {
    $ext = strtolower(pathinfo($f->filename(), PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif','webp','avif'])) {
        if ($flyerFile && $f->filename() === $flyerFile->filename()) {
            // Skip — already identified as flyer
            continue;
        }
        if (!$flyerFile && $flyerFile === null) {
            // No explicit flyer set — use first image
            $flyerFile = $f;
        } else {
            $galleryFiles[] = $f;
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
