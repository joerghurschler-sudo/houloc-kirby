<?php snippet('header') ?>
<?php
// Französische Datumsformatierung (ohne intl-Extension)
$frMonths = ['', 'janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
$eventTs  = $page->eventDate()->toDate();
$eventDateFr = ($eventTs !== false && $eventTs !== null)
    ? date('j', $eventTs) . ' ' . ($frMonths[(int)date('n', $eventTs)] ?? '') . ' ' . date('Y', $eventTs)
    : '';
?>
<div class="page-wrapper">
    <header id="box-top" class="shape">
        <h1>Le<br>Houloc</h1>
        <p class="subtitle"><?= $site->description() ?></p>
    </header>

    <?php if ($page->eventTitle()->isNotEmpty()): ?>
    <?php /* Kastenfarbe pro Besuch: vier knallige Farben, Hues aus dem
             marokkanischen Referenzbild, auf volle Saettigung gezogen.
             Schrift bleibt weiss wie bisher (Joergs Entscheid).
             Palette hier erweitern/kuerzen; das Skript laeuft VOR dem Kasten,
             damit nichts aufblitzt. --event-bg ist in style.css definiert. */ ?>
    <?php $eventFarben = ['#00FA9A', '#FF0080', '#B026FF', '#FFE800']; ?>
    <script>
        (function () {
            var farben = <?= json_encode($eventFarben) ?>;
            var farbe = farben[Math.floor(Math.random() * farben.length)];
            document.documentElement.style.setProperty('--event-bg', farbe);
            /* Kasten gerade lila? Dann den Participe-Link weiss setzen,
               sonst waere lila auf lila unsichtbar. */
            if (farbe === '#B026FF') {
                document.documentElement.style.setProperty('--participe-in-box', '#ffffff');
            }
        })();
    </script>
    <article id="event-box" class="green-shape" itemscope itemtype="https://schema.org/Event">
        <h3 class="uppercase-label"><?= $page->eventLabel()->or('Prochainement') ?></h3>
        <h2 itemprop="name"<?= $page->eventAnnule()->toBool() ? ' style="text-decoration: line-through; text-decoration-color: red; text-decoration-thickness: 4px; margin-bottom: 0.5rem;"' : '' ?>><?= $page->eventTitle() ?></h2>
        <?php if ($page->eventAnnule()->toBool() && $page->eventAnnuleText()->isNotEmpty()): ?>
        <p style="color: red; font-weight: bold; text-transform: uppercase; margin: 0 0 0.3rem 0;"><?= $page->eventAnnuleText() ?></p>
        <?php endif ?>
        <p><time itemprop="startDate" datetime="<?= $page->eventDate() ?>"<?= $page->eventAnnule()->toBool() ? ' style="text-decoration: line-through; text-decoration-color: red; text-decoration-thickness: 4px;"' : '' ?>><?= $eventDateFr ?></time></p>
        <?php if ($page->showPopup()->toBool() && !$page->eventAnnule()->toBool()): ?>
        <div class="morph-container">
            <span class="morph-text"><span>p</span><span>l</span><span>u</span><span>s</span><span>&nbsp;</span><span>d</span><span>'</span><span>i</span><span>n</span><span>f</span><span>o</span><span>r</span><span>m</span><span>a</span><span>t</span><span>i</span><span>o</span><span>n</span><span>s</span></span>
        </div>
        <?php endif ?>
        <?php if ($page->participeLink()->isNotEmpty() && !$page->eventAnnule()->toBool()): ?>
        <?php /* .morph-text gibt dem Link dieselbe Optik wie «plus d'informations»
                 (Groesse, Gewicht, Unterstrich, Kursiv, responsive Stufen). */ ?>
        <a class="morph-text participe-link" href="<?= $page->participeLink()->esc() ?>" target="_blank" rel="noopener">participe</a>
        <?php endif ?>
        <meta itemprop="location" content="Le Houloc, 18 Rue Jules Ferry, 93120 La Courneuve">
        <meta itemprop="organizer" content="Le Houloc">
    </article>
    <?php endif ?>

    <section id="box-mid" class="shape">
        <nav>
            <ul>
                <li><a href="<?= $site->url() ?>/artistes">Artistes</a></li>
                <li><a href="<?= $site->url() ?>/archives">Archives</a></li>
                <li><a href="<?= $site->url() ?>/info">Infos</a></li>
            </ul>
        </nav>
    </section>

    <footer id="box-bottom" class="shape">
        <div class="footer-info">
            <div class="google-maps">
                <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank" aria-label="Google-maps">
                    <img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map">
                </a>
                <p>Le Houloc<br>18 Rue Jules Ferry<br>93120 La Courneuve</p>
            </div>
            <div class="mail">
                <a href="mailto:le.houloc@gmail.com" aria-label="Mail">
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

    <div id="green-dots">
        <div class="socials">
            <a href="https://www.instagram.com/le.houloc/" target="_blank" aria-label="Instagram">
                <img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram" style="width: 40px; height: 40px;">
            </a>
            <a href="https://www.facebook.com/LeHouloc/" target="_blank" aria-label="Facebook">
                <img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook" style="width: 40px; height: 40px;">
            </a>
        </div>
    </div>

    <div id="icon-list-desktop" class="shape">
        <a href="https://maps.app.goo.gl/RqLSPvRZpQ97soY88" target="_blank"><img src="<?= $site->url() ?>/media/img/map-icon.svg" alt="Map"></a>
        <a href="https://www.instagram.com/le.houloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/instagram-icon.svg" alt="Instagram"></a>
        <a href="https://www.facebook.com/LeHouloc/" target="_blank"><img src="<?= $site->url() ?>/media/img/facebook-icon.svg" alt="Facebook"></a>
        <a href="mailto:le.houloc@gmail.com"><img src="<?= $site->url() ?>/media/img/mail-icon.svg" alt="Mail"></a>
    </div>
</div>

<div id="event-overlay">
    <div class="artist-close-button">×</div>
    <div class="overlay-content">
        <div id="event-inner-content">
        </div>
    </div>
</div>

<?php
// Event-Bild via Kirby UUID (type: files) — Kirby-Style
$eventImgUrl = '';
try {
    $eventImgFile = $page->eventImage()->toFiles()->first();
    if ($eventImgFile) {
        $eventImgUrl = $eventImgFile->url();
    }
} catch (\Throwable $e) {
    $eventImgFile = null;
}
if (!$eventImgUrl) {
    // Fallback: erstes Bild aus Page-Ordner (wenn UUID nicht aufgelöst)
    foreach ($page->files()->sortBy('modified', 'desc') as $f) {
        $ext = strtolower($f->extension());
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $eventImgUrl = $f->url();
            break;
        }
    }
}
$eventJsonLd = '';
if ($page->eventTitle()->isNotEmpty()) {
    $eventDate = $page->eventDate()->isNotEmpty() ? date('c', $page->eventDate()->toDate()) : date('c');
    $eventJsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $page->eventTitle()->value(),
        'description' => $page->eventText()->value() ?: 'Événement au Houloc',
        'startDate' => $eventDate,
        'endDate' => $eventDate,
        'location' => [
            '@type' => 'Place',
            'name' => $page->eventLieu()->or('Le Houloc')->value(),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '18 Rue Jules Ferry',
                'addressLocality' => 'La Courneuve',
                'postalCode' => '93120',
                'addressCountry' => 'FR'
            ]
        ],
        'organizer' => [
            '@type' => 'Organization',
            'name' => 'Le Houloc',
            'url' => $site->url()
        ],
        'image' => $eventImgUrl ?: null
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
?>

<?= $eventJsonLd ? '<script type="application/ld+json">' . $eventJsonLd . '</script>' : '' ?>
<script>
window.kirbyEventData = <?= json_encode([
    'title' => $page->eventTitle()->value(),
    'lieu' => $page->eventLieu()->or('Le Houloc, La Courneuve')->value(),
    'subtitle' => $page->eventSubtitle()->value(),
    'date' => $eventDateFr,
    'vernissage' => $page->eventVernissage()->value(),
    'image' => $eventImgUrl,
    'text' => $page->eventText()->value(),
    'showPopup' => $page->showPopup()->toBool(),
    'annule' => $page->eventAnnule()->toBool(),
    'annuleText' => $page->eventAnnuleText()->value(),
    'participe' => $page->participeLink()->value(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<?php snippet('footer') ?>
