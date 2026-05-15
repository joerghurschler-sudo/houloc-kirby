<?php
$infoPage = $kirby->page('info');
$aproposPage = $kirby->page('info/apropos');
$pressePage = $kirby->page('info/presse');
$partenairesPage = $kirby->page('info/partenaires');

$aproposTitle = $aproposPage ? $aproposPage->title()->or('À PROPOS') : 'À PROPOS';
$aproposLines = $aproposPage ? $aproposPage->text()->split('|') : [];
$newsletterAction = $infoPage ? $infoPage->newsletterAction()->or('') : '';

// Get press articles from subpages
$articlesArr = [];
if ($pressePage) {
    foreach ($pressePage->children()->sortBy('title', 'asc') as $article) {
        $articlesArr[] = [
            'image' => $article->cover()->value(),
            'title' => $article->title()->value(),
            'publication' => $article->publication()->value(),
            'description' => $article->description()->value(),
            'linkText' => $article->linkText()->value(),
            'linkUrl' => $article->linkUrl()->value(),
            'isPdf' => $article->isPdf()->toBool()
        ];
    }
}

// Get partenaires from subpages
$partenairesArr = [];
if ($partenairesPage) {
    foreach ($partenairesPage->children() as $p) {
        $partenairesArr[] = $p->logo()->value();
    }
}
?>
<?php snippet('header') ?>
<main class="info-page-container">
    <header id="box-top-info" class="shape">
        <h1>les<br>Informations</h1>
        <p class="subtitle">Ressources et plus</p>
    </header>

    <section id="info-menu" class="shape">
        <nav>
            <ul>
                <li><a href="<?= $site->url() ?>">Current</a></li>
                <li><a href="<?= $site->url() ?>/artistes">Artistes</a></li>
                <li><a href="<?= $site->url() ?>/archives">Archives</a></li>
            </ul>
        </nav>
    </section>

    <div id="info-nav-box" class="info-nav-box">
        <ul class="info-menu">
            <li onclick="openInfoPopup('apropos')">À PROPOS</li>
            <li onclick="openInfoPopup('presse')">PRESSE</li>
            <li onclick="openInfoPopup('partenaires')">PARTENAIRES</li>
            <li onclick="openInfoPopup('newsletter')">NEWSLETTER</li>
        </ul>
    </div>

    <div id="info-socials-info">
        <div class="socials">
            <a href="<?= esc($infoPage ? $infoPage->instagram() : '') ?>" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram">
            </a>
            <a href="<?= esc($infoPage ? $infoPage->facebook() : '') ?>" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook">
            </a>
        </div>
    </div>

    <footer id="box-bottom-info-info" class="shape">
        <div class="footer-info">
            <div class="google-maps">
                <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank" aria-label="Google-maps">
                    <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
                </a>
                <p>Le Houloc<br><?= nl2br(esc($infoPage ? $infoPage->address() : '')) ?></p>
            </div>
            <div class="mail">
                <a href="mailto:<?= esc($infoPage ? $infoPage->email() : '') ?>" aria-label="Mail senden">
                    <img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail">
                </a>
                <a href="mailto:<?= esc($infoPage ? $infoPage->email() : '') ?>"><?= esc($infoPage ? $infoPage->email() : '') ?></a>
            </div>
        </div>
        <div class="icon-list">
            <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank" aria-label="Google-maps">
                <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
            </a>
            <a href="<?= esc($infoPage ? $infoPage->instagram() : '') ?>" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram">
            </a>
            <a href="<?= esc($infoPage ? $infoPage->facebook() : '') ?>" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook">
            </a>
            <a href="mailto:<?= esc($infoPage ? $infoPage->email() : '') ?>" aria-label="Mail senden">
                <img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail">
            </a>
        </div>
    </footer>
</main>

<div id="info-overlay" class="overlay">
    <div class="info-close-button">×</div>
    <div class="info-prev">‹</div>
    <div class="info-next">›</div>
    <div class="overlay-content">
        <div id="info-content-target"></div>
    </div>
</div>

<script src="<?= $site->url() ?>/media/script.js?v=<?= filemtime('C:/xampp/htdocs/plainkit/media/script.js') ?>"></script>
</body>
</html>
