<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Houloc | <?= $page->title() ?></title>
    <link rel="stylesheet" href="<?= $site->url() ?>/media/style.css">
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
<?php foreach ($page->children()->sortBy('date', 'desc') as $article): ?>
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
        // Legacy: Plain-Text-Referenz (vor File-Upload-Ära)
        $coverVal = $article->cover()->value();
        if ($coverVal):
            $f = $article->file($coverVal);
            $url = $f ? $f->url() : ($site->url() . '/media/img/' . rawurlencode($coverVal));
        endif;
    endif;
    if (isset($url) && $url):
?>
                <img src="<?= $url ?>" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
<?php endif; ?>
                <div style="flex: 1;">
                    <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;"><?= esc($article->title()) ?></h3>
                    <small style="color: #666;"><?= esc($article->author()) ?></small>
                    <div style="font-size: 0.85rem; color: #999; margin-top: 6px;"><?= esc($article->date()) ?></div>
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
</body>
</html>
