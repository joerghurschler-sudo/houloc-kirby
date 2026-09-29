<?php
$infoPage = $kirby->page('info');
$aproposPage = $kirby->page('apropos');
$pressePage = $kirby->page('presse');
$partenairesPage = $kirby->page('partenaires');

$newsletterAction = $infoPage ? $infoPage->newsletterAction()->or('') : '';

// --- À PROPOS image ---
$aproposImgUrl = '';
try {
    $coverFile = $aproposPage ? $aproposPage->cover()->toFile() : null;
    if ($coverFile) {
        $aproposImgUrl = $coverFile->url();
    }
} catch (\Throwable $e) {}
if (!$aproposImgUrl && $aproposPage) {
    foreach ($aproposPage->files()->sortBy('modified', 'desc') as $f) {
        $ext = strtolower($f->extension());
        if (in_array($ext, ['jpg','jpeg','png','webp','avif'])) {
            $aproposImgUrl = $f->url();
            break;
        }
    }
}
$aproposText = $aproposPage ? $aproposPage->text()->value() : '';

// --- PRESSE articles ---
$presseHtml = '<div class="presse-container" style="display: flex; flex-direction: column; gap: 40px;">';
if ($pressePage) {
    $presseArticles = $pressePage->children()->values();
    usort($presseArticles, function ($a, $b) {
        $dateA = explode('/', $a->date()->or('01/01/1970'));
        $dateB = explode('/', $b->date()->or('01/01/1970'));
        $tsA = mktime(0, 0, 0, (int)$dateA[1], (int)$dateA[0], (int)$dateA[2]);
        $tsB = mktime(0, 0, 0, (int)$dateB[1], (int)$dateB[0], (int)$dateB[2]);
        return $tsB - $tsA;
    });
    foreach ($presseArticles as $article) {
        // Cover image URL
        $imgUrl = '';
        try {
            $coverFile = $article->cover()->toFile();
            if ($coverFile) $imgUrl = $coverFile->url();
        } catch (\Throwable $e) {}
        if (!$imgUrl) {
            foreach ($article->files()->sortBy('modified', 'desc') as $f) {
                $ext = strtolower($f->extension());
                if (in_array($ext, ['jpg','jpeg','png','webp','avif'])) {
                    $imgUrl = $f->url();
                    break;
                }
            }
        }

        $title = esc($article->title()->value());
        $author = esc($article->author()->value());
        $desc = esc($article->description()->value());
        $linkType = strtolower($article->linktype()->value());
        $linkUrl = $article->linkurl()->value();

        // Link button
        $linkHtml = '';
        if ($linkType === 'pdf') {
            // Try to get the PDF file URL
            $pdfUrl = '';
            try {
                $pdfFile = $article->linkfile()->toFile();
                if ($pdfFile) $pdfUrl = $pdfFile->url();
            } catch (\Throwable $e) {}
            if (!$pdfUrl && $linkUrl) $pdfUrl = $linkUrl;
            if ($pdfUrl) {
                $linkHtml = '<a href="' . $pdfUrl . '" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">📄 Télécharger le PDF</a>';
            }
        } elseif ($linkType === 'podcast') {
            if ($linkUrl) {
                $linkHtml = '<a href="' . $linkUrl . '" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Écouter le podcast →</a>';
            }
        } else {
            if ($linkUrl) {
                $linkHtml = '<a href="' . $linkUrl . '" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Lire l&rsquo;article →</a>';
            }
        }

        $presseHtml .= '<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; margin-top: 20px; padding-bottom: 30px; border-bottom: 1px solid #eee;">';
        if ($imgUrl) {
            $presseHtml .= '<img src="' . $imgUrl . '" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;" loading="lazy">';
        }
        $presseHtml .= '<div style="flex: 1;">';
        $presseHtml .= '<h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">' . $title . '</h3>';
        if ($author) {
            $presseHtml .= '<small style="color: #666;">' . $author . '</small>';
        }
        if ($desc) {
            $presseHtml .= '<p style="margin-top: 12px; font-size: .95rem; line-height: 1.7; text-align: justify; hyphens: auto;">' . $desc . '</p>';
        }
        $presseHtml .= $linkHtml;
        $presseHtml .= '</div></div>';
    }
}
$presseHtml .= '</div>';

// --- PARTENAIRES ---
$partenairesHtml = '<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 30px;">';
if ($partenairesPage) {
    foreach ($partenairesPage->children() as $p) {
        $logoUrl = '';
        try {
            $logoFile = $p->logo()->toFile();
            if ($logoFile) $logoUrl = $logoFile->url();
        } catch (\Throwable $e) {}
        if (!$logoUrl) {
            foreach ($p->files()->sortBy('modified', 'desc') as $f) {
                $ext = strtolower($f->extension());
                if (in_array($ext, ['jpg','jpeg','png','webp','avif'])) {
                    $logoUrl = $f->url();
                    break;
                }
            }
        }
        $name = addslashes($p->title()->or('Partenaire'));
        $partnerLink = trim((string)$p->link()->value());
        if ($logoUrl) {
            $logoImg = '<img class="partner-logo" src="' . $logoUrl . '" alt="' . $name
                     . '" loading="lazy">';
            $partenairesHtml .= '<div class="partner-card">';
            if ($partnerLink !== '') {
                // Klick aufs Logo oeffnet die Partner-Website in neuem Tab.
                // rel=noopener verhindert, dass die Zielseite window.opener nutzen kann.
                $partenairesHtml .= '<a href="' . esc($partnerLink)
                                  . '" target="_blank" rel="noopener noreferrer" title="'
                                  . $name . '">' . $logoImg . '</a>';
            } else {
                // Ohne gepflegten Link bewusst KEIN <a>: ein leeres href waere ein
                // toter Link (klickbar, tut nichts) — genau das war der Fehler.
                $partenairesHtml .= $logoImg;
            }
            $partenairesHtml .= '</div>';
        }
    }
}
$partenairesHtml .= '</div>';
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

<script>
window.kirbyInfoData = {
    apropos: {
        title: "À PROPOS",
        content: `<?= addslashes($aproposImgUrl ? '<img src="' . $aproposImgUrl . '" style="width:100%; border-radius: 20px; margin-top: 20px; margin-bottom:20px;">' : '') ?>
            <p style="font-size: 1.2rem; line-height: 1.7; text-align: justify; hyphens: auto;"><?= addslashes($aproposText) ?></p>
            <p style="font-size: 1rem; line-height: 1.7; text-align: justify; hyphens: auto; font-style: italic; padding-bottom: 3rem;">* Le houloc est un singe homininoïde de la famille des hylobatidés.</p>
        `
    },
    presse: {
        title: "PRESSE",
        content: `<?= addslashes($presseHtml) ?>`
    },
    partenaires: {
        title: "PARTENAIRES",
        content: `<?= addslashes($partenairesHtml) ?>`
    },
    newsletter: {
        title: "NEWSLETTER",
        content: `<?= addslashes('
            <form action="' . $newsletterAction . '" 
                  method="post" 
                  id="mc-embedded-subscribe-form" 
                  name="mc-embedded-subscribe-form" 
                  target="_blank"
                  style="display:flex; flex-direction:column; gap:15px;">
                
                <input type="text" name="FNAME" id="mce-FNAME" placeholder="NAME" style="padding:10px; border:2px solid black; font-family: inherit;">
                
                <input type="email" name="EMAIL" id="mce-EMAIL" placeholder="EMAIL" required style="padding:10px; border:2px solid black; font-family: inherit;">
                
                <div style="position: absolute; left: -5000px;" aria-hidden="true">
                    <input type="text" name="b_e83fb1aca63e44cad455f534b_acb9de1311" tabindex="-1" value="">
                </div>

                <label style="font-size: 12px; display: flex; gap: 10px; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="AGREE" required style="cursor: pointer;">
                    <span>J\'accepte de recevoir votre newsletter</span>
                </label>

                <button type="submit" name="subscribe" id="mc-embedded-subscribe" style="background:black; color:white; padding:10px; cursor:pointer; border:none; font-weight:bold;">S\'ABONNER</button>
                
                <div id="newsletter-message" style="margin-top: 10px; font-size: 14px; font-weight: bold; display: none; color: black;">
                    Merci ! Vous êtes inscrit.
                </div>
            </form>
        ') ?>`
    }
};
</script>
<!-- JSON-LD: FAQ -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "Qu'est-ce que Le Houloc ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Le Houloc est une association d'artistes et un lieu de diffusion culturelle à La Courneuve, fondé en 2016. Il regroupe 33 artistes aux pratiques variées : sculpture, photographie, peinture, écriture, installation et vidéo."
            }
        },
        {
            "@type": "Question",
            "name": "Où se trouve Le Houloc ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "18 Rue Jules Ferry, 93120 La Courneuve, France."
            }
        },
        {
            "@type": "Question",
            "name": "Comment visiter Le Houloc ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Le Houloc est ouvert lors des événements et vernissages. Consultez la page d'accueil pour les prochaines dates."
            }
        },
        {
            "@type": "Question",
            "name": "Comment contacter Le Houloc ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Par email à le.houloc@gmail.com ou via Instagram et Facebook."
            }
        },
        {
            "@type": "Question",
            "name": "Puis-je exposer au Houloc ?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Le Houloc accueille régulièrement des propositions extérieures. Contactez l'association par email pour toute proposition."
            }
        }
    ]
}
</script>
<?php snippet('footer') ?>