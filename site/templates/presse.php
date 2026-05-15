<?php
$pressePage = $kirby->page('presse');
$infoPage = $kirby->page('info');
$newsletterAction = $infoPage ? $infoPage->newsletterAction()->or('') : '';
?>
<?php snippet('header') ?>
<main class="presse-page-container">
    <header id="box-top-presse" class="shape">
        <h1>Presse</h1>
        <p class="subtitle">Articles &amp; Mentions</p>
    </header>

    <section id="presse-menu" class="shape">
        <nav>
            <ul>
                <li><a href="<?= $site->url() ?>">Current</a></li>
                <li><a href="<?= $site->url() ?>/artistes">Artistes</a></li>
                <li><a href="<?= $site->url() ?>/archives">Archives</a></li>
                <li><a href="<?= $site->url() ?>/info">Info</a></li>
            </ul>
        </nav>
    </section>

    <section id="presse-list" class="shape">
        <div class="presse-container">
            <?php if ($pressePage): ?>
                <?php foreach ($pressePage->children()->sortBy('date', 'desc') as $article): ?>
                <?php if ($article->title()->isNotEmpty()): ?>
                <div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; margin-top: 20px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
                    <?php if ($article->cover()->isNotEmpty()): ?>
                    <img src="<?= $site->url() ?>/media/img/<?= esc($article->cover()) ?>" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <?php endif; ?>
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;"><?= esc($article->title()) ?></h3>
                        <small style="color: #666;"><?= esc($article->publication()) ?></small>
                        <?php if ($article->description()->isNotEmpty()): ?>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;"><?= esc($article->description()) ?></p>
                        <?php endif; ?>
                        <?php if ($article->linkUrl()->isNotEmpty()): ?>
                        <a href="<?= esc($article->linkUrl()) ?>" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;"><?= esc($article->linkText()->or('Lire la suite →')) ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <footer id="box-bottom-presse" class="shape">
        <div class="footer-info">
            <div class="google-maps">
                <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank" aria-label="Google-maps">
                    <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
                </a>
                <p>Le Houloc<br><?= nl2br(esc($infoPage ? $infoPage->address() : '')) ?></p>
            </div>
            <div class="mail">
                <a href="mailto:<?= esc($infoPage ? $infoPage->email() : '') ?>" aria-label="Mail">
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
            <a href="mailto:<?= esc($infoPage ? $infoPage->email() : '') ?>" aria-label="Mail">
                <img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail">
            </a>
        </div>
    </footer>
</main>
</body>
</html>
