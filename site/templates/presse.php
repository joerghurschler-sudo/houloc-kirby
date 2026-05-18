<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="<?= $site->url() ?>/favicon.ico">
    <?php
        $metaDesc = $page->description()->isNotEmpty()
            ? strip_tags($page->description()->value())
            : $site->description()->value();
        $metaDesc = trim(preg_replace('/\s+/', ' ', $metaDesc));
        $metaDesc = mb_substr($metaDesc, 0, 160);
    ?>
    <meta name="description" content="<?= esc($metaDesc) ?>">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Le Houloc | <?= $page->title() ?>">
    <meta property="og:description" content="<?= esc($metaDesc) ?>">
    <meta property="og:url" content="<?= $site->url() ?>/<?= $page->uri() ?>">
    <title>Le Houloc | <?= $page->title() ?></title>
    <link rel="stylesheet" href="<?= $site->url() ?>/media/style.css?v=<?= filemtime('C:/xampp/htdocs/plainkit/media/style.css') ?>">
</head>
<body>
<div class="page-wrapper">
    <header id="box-top-presse" class="shape">
        <h1><?= $page->title() ?></h1>
        <p class="subtitle"><?= $page->subtitle() ?></p>
    </header>
    <nav>
        <ul>
            <li><a href="<?= $site->url() ?>">Current</a></li>
            <li><a href="<?= $site->url() ?>/artistes">Artistes</a></li>
            <li><a href="<?= $site->url() ?>/archives">Archives</a></li>
            <li><a href="<?= $site->url() ?>/info">Info</a></li>
        </ul>
    </nav>
    <section id="presse-list" class="shape">
        <div class="presse-container">
<?php
$presseArticles = $page->children()->map(function ($a) {
    $dateParts = explode('/', $a->content()->get('date')->or('01/01/1970'));
    $timestamp = mktime(0, 0, 0, (int)$dateParts[1], (int)$dateParts[0], (int)$dateParts[2]);
    return ['article' => $a, 'timestamp' => $timestamp];
})->sortBy('timestamp', 'desc')->pluck('article');
?>
<?php foreach ($presseArticles as $article): ?>
            <div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; margin-top: 20px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<?php
    try {
        $coverFile = $article->cover()->toFile();
    } catch (\Throwable $e) {
        $coverFile = null;
    }
    if ($coverFile):
        $url = $coverFile->url();
    else:
        // UUID nicht auflösbar → erstes Bild aus Page-Files nehmen
        $firstImg = null;
        foreach ($article->files() as $f) {
            if (in_array($f->extension(), ['jpg','jpeg','png','gif','webp','avif'])) {
                $firstImg = $f;
                break;
            }
        }
        $url = $firstImg ? $firstImg->url() : '';
    endif;
    if (isset($url) && $url):
?>
                <img src="<?= $url ?>" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;" loading="lazy">
<?php endif; ?>
                <div style="flex: 1;">
                    <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;"><?= esc($article->title()) ?></h3>
                    <small style="color: #666;"><?= esc($article->author()) ?></small>
<?php if ($article->description()->isNotEmpty()): ?>
                    <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;"><?= esc($article->description()) ?></p>
<?php endif; ?>
<?php if ($article->linkUrl()->isNotEmpty() || $article->linkFile()->isNotEmpty()):
    $lt = $article->linkType()->or('article')->value();
    $labels = ['article' => 'Lire l\'article →', 'pdf' => 'Télécharger le PDF →', 'podcast' => 'Écouter le podcast →'];
    $label = $labels[$lt] ?? 'Lire la suite →';
    if ($lt === 'pdf') {
        $linkFile = $article->linkFile()->toFile();
        $linkHref = $linkFile ? $linkFile->url() : '';
    } else {
        $linkHref = $article->linkUrl()->value();
    }
    if ($linkHref):
?>
                    <a href="<?= esc($linkHref) ?>" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;"><?= $label ?></a>
<?php endif; endif; ?>
                </div>
            </div>
<?php endforeach; ?>
        </div>
    </section>
</div>

<!-- JSON-LD: Article for each press piece -->
<script type="application/ld+json">
[
<?php $first = true; foreach ($presseArticles as $article):
    $imgUrl = '';
    try { $f = $article->cover()->toFile(); if ($f) $imgUrl = $f->url(); } catch (\Throwable $e) {}
    if (!$imgUrl) {
        foreach ($article->files() as $f) {
            if (in_array($f->extension(), ['jpg','jpeg','png','gif','webp','avif'])) {
                $imgUrl = $f->url(); break;
            }
        }
    }
    $dateStr = $article->date()->value() ?: '2020-01-01';
    $dateParts = explode('/', $dateStr);
    $isoDate = count($dateParts) === 3 ? $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0] : $dateStr;
    $authorName = $article->author()->isNotEmpty() ? $article->author()->value() : 'Le Houloc';
    $artTitle = addslashes($article->title()->value());
    $artDesc = addslashes(strip_tags($article->description()->value()));
    $artUrl = $article->url();
    if (!$first) echo ',';
    $first = false;
?>
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "<?= $artTitle ?>",
    "description": "<?= $artDesc ?>",
    "author": {
        "@type": "Person",
        "name": "<?= addslashes($authorName) ?>"
    },
    "datePublished": "<?= $isoDate ?>",
    "image": "<?= $imgUrl ?>",
    "publisher": {
        "@type": "Organization",
        "name": "Le Houloc",
        "url": "<?= $site->url() ?>"
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?= $artUrl ?>"
    }
}
<?php endforeach; ?>
]
</script>
</body>
</html>
