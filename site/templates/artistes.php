<?php snippet('header') ?>

<div class="sidebar-handle"><img src="<?= $site->url() ?>/media/img/artist-icon.svg" alt="Artistes" class="sidebar-icon"></div>
<aside class="artist-sidebar">
    <div class="sidebar-header">
        <span class="sidebar-title">Artistes</span>
    </div>
    <ul class="sidebar-list"></ul>
</aside>

<div class="page-wrapper">
    <header id="box-top-artistes" class="shape">
        <h1>Les<br>Artistes</h1>
        <?php /* Untertitel aus dem Content (content/artistes/artistes.txt -> Subtitle),
                 wie bei archives.php und presse.php. Vorher stand hier der Site-Claim
                 fest im Code, deshalb war er nicht im Panel editierbar. */ ?>
        <p class="subtitle"><?= $page->subtitle() ?></p>
    </header>

    <section id="box-mid-artistes" class="shape">
        <nav>
            <ul>
                <li><a href="<?= $site->url() ?>">Current</a></li>
                <li><a href="<?= $site->url() ?>/archives">Archives</a></li>
                <li><a href="<?= $site->url() ?>/info">Infos</a></li>
            </ul>
        </nav>
    </section>

    <div id="artist-container">
        <?php foreach($page->children() as $artist): ?>
        <a href="<?= $artist->url() ?>" class="artist-box"><?= $artist->title() ?></a>
        <?php endforeach ?>
    </div>

    <footer id="box-bottom-info" class="shape">
        <div class="footer-info">
            <div class="google-maps">
                <a href="https://maps.app.goo.gl/RqLSPvRQ97soY88" target="_blank" aria-label="Google-maps">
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
            <a href="https://maps.app.goo.gl/RqLSPvRQ97soY88" target="_blank" aria-label="Google-maps">
                <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
            </a>
            <a href="https://www.instagram.com/le.houloc/" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram">
            </a>
            <a href="https://www.facebook.com/LeHouloc/" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook">
            </a>
            <a href="mailto:le.houloc@gmail.com" aria-label="Mail senden">
                <img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail">
            </a>
        </div>
    </footer>

    <div id="info-socials">
        <div class="socials">
            <a href="https://www.instagram.com/le.houloc/" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram">
            </a>
            <a href="https://www.facebook.com/LeHouloc/" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook">
            </a>
        </div>
    </div>

    <div id="icon-list-desktop" class="shape">
        <a href="https://maps.app.goo.gl/RqLSPvRQ97soY88" target="_blank"><img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map"></a>
        <a href="https://www.instagram.com/le.houloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram"></a>
        <a href="https://www.facebook.com/LeHouloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook"></a>
        <a href="mailto:le.houloc@gmail.com"><img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail"></a>
    </div>
    <style>
        @media screen and (min-width: 1025px) {
            #icon-list-desktop {
                grid-column: 5 / 10 !important;
                grid-row: 7 / 9 !important;
                margin-top: 5rem;
            }
            #box-top-artistes {
                margin-top: 0.85rem;
            }
        }
    </style>
</div>

<div id="artist-overlay" class="overlay">
    <div class="artist-close-button">×</div>
    <div class="artist-nav-button artist-prev">‹</div>
    <div class="artist-nav-button artist-next">›</div>
    <div class="overlay-content">
        <div id="overlay-data"></div>
    </div>
</div>

<div id="lightbox-overlay">
    <div class="lightbox-close" onclick="closeLightbox()">×</div>
    <div class="lightbox-prev" onclick="prevLightboxImage()">‹</div>
    <div class="lightbox-next" onclick="nextLightboxImage()">›</div>
    <img id="lightbox-img" src="" alt="Enlarged view">
</div>

<?php

$artistJson = [];

foreach ($page->children()->sortBy('title', 'asc') as $artist) {

    $images = [];

    foreach ($artist->gallery()->toStructure() as $item) {
        $file = $item->image()->toFile();
        if ($file) {
            $images[] = [
                'src' => $file->url(),
                'caption' => (string) $item->caption()->value()
            ];
        }
    }
    
    
$artistJson[] = [
    'id' => $artist->title()->value(),
    'slug' => $artist->slug(),
    'title' => $artist->title()->value(),
    'text' => $artist->bio()->value(),
    'website' => $artist->website()->value() ?: null,
    'instagram' => $artist->instagram()->value() ?: null,
    'images' => $images
];
}
?>

<script>
window.kirbyArtistData = <?= json_encode($artistJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
window.kirbyMediaUrl = '<?= $site->url() ?>/media';
</script>

<?php snippet('footer') ?>