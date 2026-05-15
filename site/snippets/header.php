<!DOCTYPE html>
<html lang="fr">
<head>
    <?php $site = site(); $page = page(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site->title() ?> | <?= $page->title() ?></title>
    <meta name="description" content="<?= $site->description() ?>">
    <meta name="author" content="Le Houloc">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Le Houloc">
    <meta property="og:title" content="<?= $site->title() ?> | <?= $page->title() ?>">
    <meta property="og:description" content="<?= $site->description() ?>">
    <meta property="og:url" content="<?= $site->url() ?>/<?= $page->uri() ?>">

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

    <link rel="stylesheet" href="<?= $site->url() ?>/media/style.css">
</head>
<body>
<?php snippet('info-data') ?>
</body>
</html>