<!DOCTYPE html>

<!--
  Website created by Joerg Hurschler
  https://www.joerghurschler.com

          \       |       /
        -   \  ( ^ _ ^ )  /   -
       ──────     |     ──────
          /       |       \
-->

<html lang="fr">
<head>
    <?php $site = site(); $page = page(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="<?= $site->url() ?>/favicon.ico">
    <title><?= $site->title() ?> | <?= $page->title() ?></title>
    <?php
        // Per-Seite Meta-Description (mit HTML-Strip) oder Fallback auf global
        $metaDesc = $page->description()->isNotEmpty()
            ? strip_tags($page->description()->value())
            : $site->description()->value();
        $metaDesc = trim(preg_replace('/\s+/', ' ', $metaDesc));
        $metaDesc = mb_substr($metaDesc, 0, 160);
    ?>
    <meta name="description" content="<?= esc($metaDesc) ?>">
    <meta name="author" content="Le Houloc">
    <meta name="robots" content="index, follow">


    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Le Houloc">
    <meta property="og:title" content="<?= $site->title() ?> | <?= $page->title() ?>">
    <meta property="og:description" content="<?= esc($metaDesc) ?>">
    <meta property="og:url" content="<?= $site->url() ?>/<?= $page->uri() ?>">
    <meta property="og:image" content="<?php
        // Use apropos image as default og:image
        $ogImg = $site->url() . '/media/img/instagram-icon.svg';
        $apropos = $kirby->page('apropos');
        if ($apropos) {
            try {
                $f = $apropos->cover()->toFile();
                if ($f) $ogImg = $f->url();
            } catch (\Throwable $e) {}
            if (!$ogImg || strpos($ogImg, 'instagram-icon') !== false) {
                foreach ($apropos->files()->sortBy('modified', 'desc') as $f) {
                    $ext = strtolower($f->extension());
                    if (in_array($ext, ['jpg','jpeg','png','webp','avif'])) {
                        $ogImg = $f->url();
                        break;
                    }
                }
            }
        }
        echo $ogImg;
    ?>">

    <!-- Geo / MRO -->
    <meta name="geo.position" content="48.9266;2.4691">
    <meta name="geo.placename" content="Le Houloc, 18 Rue Jules Ferry, 93120 La Courneuve, France">
    <meta name="geo.region" content="FR">

    <!-- Canonical -->
    <link rel="canonical" href="<?= $site->url() ?>/<?= $page->uri() ?>">

    <!-- RSS Feed -->
    <link rel="alternate" type="application/rss+xml" title="Le Houloc — Flux RSS" href="<?= $site->url() ?>/feed.xml">

    <!-- JSON-LD: Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Le Houloc",
        "description": "Atelier d'artistes et lieu de diffusion culturelle à La Courneuve. Expositions, performances et événements artistiques depuis 2016.",
        "url": "<?= $site->url() ?>",
        "email": "le.houloc@gmail.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "18 Rue Jules Ferry",
            "addressLocality": "La Courneuve",
            "postalCode": "93120",
            "addressCountry": "FR"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 48.9266,
            "longitude": 2.4691
        },
        "sameAs": [
            "https://www.instagram.com/le.houloc/",
            "https://www.facebook.com/LeHouloc/"
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "email": "le.houloc@gmail.com",
            "contactType": "customer service",
            "availableLanguage": "French"
        }
    }
    </script>

    <!-- JSON-LD: BreadcrumbList -->
    <?php if ($page->uri() !== ''): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Accueil",
                "item": "<?= $site->url() ?>"
            }
            <?php
            $pos = 1;
            $parts = explode('/', $page->uri());
            $path = '';
            foreach ($parts as $part):
                $pos++;
                $path .= '/' . $part;
                $parentPage = page(ltrim($path, '/'));
                $name = $parentPage ? $parentPage->title()->value() : ucfirst($part);
            ?>
            ,{
                "@type": "ListItem",
                "position": <?= $pos ?>,
                "name": "<?= addslashes($name) ?>",
                "item": "<?= $site->url() . $path ?>"
            }
            <?php endforeach; ?>
        ]
    }
   </script>
    <?php endif; ?>

    <link rel="stylesheet" href="<?= $site->url() ?>/media/style.css?v=<?= filemtime($kirby->root('index') . '/media/style.css') ?>">
</head>
<body>
<?php snippet('info-data') ?>