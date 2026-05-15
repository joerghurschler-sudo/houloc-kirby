<?php snippet('header') ?>

<div class="page-wrapper">
    <header id="box-top-archives" class="shape">
        <h1><?= $page->title() ?></h1>
        <p class="subtitle"><?= $page->subtitle() ?></p>
    </header>

    <section id="archive-menu" class="shape">
        <nav>
            <ul>
                <li><a href="<?= $site->url() ?>">Current</a></li>
                <li><a href="<?= $site->url() ?>/artistes">Artistes</a></li>
                <li><a href="<?= $site->url() ?>/info">Infos</a></li>
            </ul>
        </nav>
    </section>

    <div id="archive-socials">
        <div class="socials">
            <a href="https://www.instagram.com/le.houloc/" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram">
            </a>
            <a href="https://www.facebook.com/LeHouloc/" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook">
            </a>
        </div>
    </div>

    <footer id="box-bottom-info-archive" class="shape">
        <div class="footer-info">
            <div class="google-maps">
                <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank" aria-label="Google-maps">
                    <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
                </a>
                <p>Le Houloc<br>18 Rue Jules Ferry<br>93120 La Courneuve</p>
            </div>
            <div class="mail">
                <a href="mailto:le.houloc@gmail.com" aria-label="Mail senden">
                    <img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail">
                </a>
                <a href="mailto:le.houloc@gmail.com">le.houloc@gmail.com</a>
            </div>
        </div>
        <div class="icon-list">
            <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank"><img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map"></a>
            <a href="https://www.instagram.com/le.houloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram"></a>
            <a href="https://www.facebook.com/LeHouloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook"></a>
            <a href="mailto:le.houloc@gmail.com"><img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail"></a>
        </div>
    </footer>

    <div id="archive-main" class="archive-main-window full-width">
    <div class="quad-scroll-container">
        <div class="scroll-column" id="col-expo">
            <h3 class="col-header">Expositions</h3>
            <?php foreach($kirby->page('expositions')->children()->sortBy('eventdate', 'desc') as $expo): ?>
            <div class="archive-item" data-id="<?= $expo->slug() ?>" data-year=""><?= $expo->title() ?></div>
            <?php endforeach ?>
        </div>

        <div class="scroll-column" id="col-perf">
            <h3 class="col-header">Performances</h3>
            <?php foreach($kirby->page('performances')->children()->sortBy('eventdate', 'desc') as $perf): ?>
            <div class="archive-item" data-id="<?= $perf->slug() ?>" data-year=""><?= $perf->title() ?></div>
            <?php endforeach ?>
        </div>

        <div class="scroll-column" id="col-vhs">
            <h3 class="col-header">Archives VHS</h3>
            <?php foreach($kirby->page('vhs')->children()->sortBy('eventdate', 'desc') as $vhs): ?>
            <div class="archive-item" data-id="<?= $vhs->slug() ?>" data-year=""><?= $vhs->title() ?></div>
            <?php endforeach ?>
        </div>

        <div class="scroll-column" id="col-dates">
            <h3 class="col-header">Dates</h3>
            <?php foreach([2026,2025,2024,2023,2022,2021,2020,2019] as $year): ?>
            <div class="year-group">
                <div class="year-marker"><?= $year ?></div>
                <div class="line-container"></div>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<div id="archive-overlay" class="archive-popup-container">
    <div class="archive-close-button">×</div>
    <div class="archive-nav-button archive-prev">‹</div>
    <div class="archive-nav-button archive-next">›</div>
    <div class="archive-popup-wrapper">
        <div id="archive-content-target"></div>
    </div>
</div>

<div id="lightbox-archive-overlay" class="lightbox-archive">
    <div class="lightbox-archive-close">×</div>
    <div class="lightbox-archive-prev">‹</div>
    <div class="lightbox-archive-content">
        <img id="lightbox-archive-img" src="" alt="">
        <p id="lightbox-archive-caption"></p>
    </div>
    <div class="lightbox-archive-next">›</div>
</div>

<script>
window.kirbyArchiveData = <?php
function buildArchiveData($page) {
    // Try gallery structure field first (Panel reorder support), fall back to page files
    $galleryStruct = $page->gallery()->toStructure();
    $flyerUrl = '';
    $images = [];
    $hasGallery = $galleryStruct && $galleryStruct->count() > 0;
    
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
        
        // If explicit flyer set but not in gallery, add it as first item
        if ($explicitFlyer) {
            $flyerUrl = $explicitFlyer->url();
        }
        
        $flyerSet = $flyerUrl ? true : false;
        foreach ($galleryStruct as $item) {
            $file = $item->image()->toFile();
            if (!$file) continue;
            $ext = strtolower(pathinfo($file->filename(), PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','gif','webp','avif'])) continue;
            
            // Skip if this is the explicit flyer (already set above)
            if ($explicitFlyer && $file->filename() === $explicitFlyer->filename()) continue;
            
            if (!$flyerSet) {
                $flyerUrl = $file->url();
                $flyerSet = true;
            } else {
                $images[] = [
                    'src' => $file->url(),
                    'caption' => (string) $item->caption()->value()
                ];
            }
        }
    } else {
        // Fall back: use all page files, first = flyer
        $allFiles = $page->files()->sortBy('modified', 'desc');
        $flyerFile = null;
        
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
                    $flyerUrl = $f->url();
                } elseif (!$flyerFile && !$flyerUrl) {
                    $flyerUrl = $f->url();
                } else {
                    $images[] = [
                        'src' => $f->url(),
                        'caption' => (string) $f->caption()->value()
                    ];
                }
            }
        }
    }
    return [
        'id' => $page->slug(),
        'title' => $page->title()->value(),
        'slug' => $page->slug(),
        'info' => $page->info()->value(),
        'description' => $page->description()->value(),
        'text' => $page->text()->value(),
        'flyer' => $flyerUrl,
        'images' => $images
    ];
}

$expoData = [];
foreach ($kirby->page('expositions')->children()->sortBy('eventdate', 'desc') as $p) {
    $expoData[] = buildArchiveData($p);
}
$perfData = [];
foreach ($kirby->page('performances')->children()->sortBy('eventdate', 'desc') as $p) {
    $perfData[] = buildArchiveData($p);
}
$vhsData = [];
foreach ($kirby->page('vhs')->children()->sortBy('eventdate', 'desc') as $p) {
    $vhsData[] = buildArchiveData($p);
}
echo json_encode([
    'expositions' => $expoData,
    'performances' => $perfData,
    'vhs' => $vhsData
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>;
</script>
<script src="<?= $site->url() ?>/media/script.js"></script>

</body>
</html>