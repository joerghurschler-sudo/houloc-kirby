<?php
// Build infoData from Kirby subpages (info/apropos, info/partenaires, info/presse)
// This snippet is included in header.php so window.infoData is available on all pages.
$infoPage = $kirby->page('info');
$partenairesPage = $kirby->page('partenaires');
$aproposPage = $kirby->page('apropos');
$pressePage = $kirby->page('presse');
$newsletterAction = $infoPage ? $infoPage->newsletterAction()->or('') : '';

$infoData = [];

if ($aproposPage) {
    $aproposTitle = $aproposPage->title()->or('À PROPOS')->value();
    $aproposContent = '';
    $coverUrl = '';
    try {
        $coverFile = $aproposPage->cover()->toFile();
    } catch (\Throwable $e) {
        $coverFile = null;
    }
    if ($coverFile) {
        $coverUrl = $coverFile->url();
    } else {
        $coverVal = $aproposPage->cover()->value();
        if ($coverVal) {
            $f = $aproposPage->file($coverVal);
            $coverUrl = $f ? $f->url() : ($site->url() . '/media/img/' . rawurlencode($coverVal));
        }
    }
    if ($coverUrl) {
        $aproposContent .= "<img src=\"{$coverUrl}\" style=\"width:100%; border-radius: 20px; margin-top: 20px; margin-bottom:20px;\">";
    }
    $lines = $aproposPage->text()->split('|');
    $aproposContent .= '<div style="font-size: 1.2rem; line-height: 1.7; text-align: justify; hyphens: auto;">';
    foreach ($lines as $line) {
        $aproposContent .= kt($line);
    }
    $aproposContent .= '</div>';
    $infoData['apropos'] = ['title' => $aproposTitle, 'content' => $aproposContent];
}

if ($partenairesPage) {
    $partenairesContent = "<div style=\"display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-top: 30px;\">";
    foreach ($partenairesPage->children() as $p) {
        if ($p->logo()->isNotEmpty()) {
            $logoUrl = '';
            try {
                $logoKirby = $p->logo()->toFile();
            } catch (\Throwable $e) {
                $logoKirby = null;
            }
            if (!$logoKirby) {
                $logoFile = $p->logo()->value();
                $logoKirby = $p->file($logoFile);
            }
            if ($logoKirby) {
                $logoUrl = $logoKirby->url();
            } else {
                $logoUrl = $site->url() . '/media/img/' . rawurlencode($logoFile ?? $p->logo()->value());
            }
            if ($logoUrl) {
                // Gleiche Markup-/Klassen-Struktur wie info.php: eine gemeinsame
                // Logo-Box (max 160x80, object-fit:contain) + echter Link in neuem Tab.
                $partnerLink = trim((string)$p->link()->value());
                $partnerImg = "<img class=\"partner-logo\" src=\"{$logoUrl}\" alt=\"Partenaire\" loading=\"lazy\">";
                $partenairesContent .= "<div class=\"partner-card\">";
                if ($partnerLink !== '') {
                    $partenairesContent .= "<a href=\"" . esc($partnerLink)
                                         . "\" target=\"_blank\" rel=\"noopener noreferrer\">"
                                         . $partnerImg . "</a>";
                } else {
                    $partenairesContent .= $partnerImg;
                }
                $partenairesContent .= "</div>";
            }
        }
    }
    $partenairesContent .= "</div>";
    $infoData['partenaires'] = ['title' => 'PARTENAIRES', 'content' => $partenairesContent];
}

if ($pressePage) {
    // Skip if currently rendering the presse page itself (avoids recursion)
    $currentPage = page();
    if (!$currentPage || $currentPage->uri() !== 'presse') {
    $presseArticles = $pressePage->children()->values();
    usort($presseArticles, function ($a, $b) {
    $dateA = explode('/', $a->date()->or('01/01/1970'));
    $dateB = explode('/', $b->date()->or('01/01/1970'));
    $tsA = mktime(0, 0, 0, (int)$dateA[1], (int)$dateA[0], (int)$dateA[2]);
    $tsB = mktime(0, 0, 0, (int)$dateB[1], (int)$dateB[0], (int)$dateB[2]);
    return $tsB - $tsA;
    });

$presseContent = "<div class=\"presse-container\" style=\"display: flex; flex-direction: column; gap: 40px;\">";
foreach ($presseArticles as $a) {
        if ($a->title()->isNotEmpty()) {
            $presseContent .= "<div class=\"presse-item\" style=\"display: flex; align-items: flex-start; gap: 25px; margin-top: 20px; padding-bottom: 30px; border-bottom: 1px solid #eee;\">";
            try {
                $coverFile = $a->cover()->toFile();
            } catch (\Throwable $e) {
                $coverFile = null;
            }
            if ($coverFile) {
                $coverUrl = $coverFile->url();
            } else {
                // UUID nicht auflösbar → erstes Bild aus Page-Files
                $firstImg = null;
                foreach ($a->files() as $f) {
                    if (in_array($f->extension(), ['jpg','jpeg','png','gif','webp','avif'])) {
                        $firstImg = $f;
                        break;
                    }
                }
                $coverUrl = $firstImg ? $firstImg->url() : '';
            }
            if (!empty($coverUrl)) {
                $presseContent .= "<img src=\"{$coverUrl}\" style=\"width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;\">";
            }
            $presseContent .= "<div style=\"flex: 1;\">";
            $presseContent .= "<h3 style=\"font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;\">" . esc($a->title()) . "</h3>";
            $presseContent .= "<small style=\"color: #666;\">" . esc($a->author()) . "</small>";
            if ($a->description()->isNotEmpty()) {
                $presseContent .= "<p style=\"margin-top: 12px; font-size: .95rem; line-height: 1.7; text-align: justify; hyphens: auto;\">" . esc($a->description()) . "</p>";
            }
            if ($a->linkUrl()->isNotEmpty() || $a->linkFile()->isNotEmpty()) {
                $linkType = $a->linkType()->or('article')->value();
                $linkLabels = ['article' => 'Lire l\'article →', 'pdf' => 'Télécharger le PDF →', 'podcast' => 'Écouter le podcast →'];
                $linkText = $linkLabels[$linkType] ?? 'Lire la suite →';
                $linkHref = '';
                if ($linkType === 'pdf') {
                    $linkFile = $a->linkFile()->toFile();
                    $linkHref = $linkFile ? $linkFile->url() : '';
                } else {
                    $linkHref = $a->linkUrl()->value();
                }
                if ($linkHref) {
                $presseContent .= "<a href=\"" . esc($linkHref) . "\" target=\"_blank\" style=\"color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;\">" . $linkText . "</a>";
                }
            }
            $presseContent .= "</div></div>";
        }
    }
    $presseContent .= "</div>";
    $infoData['presse'] = ['title' => 'PRESSE', 'content' => $presseContent];
    }
}

$newsletterContent = '<form action="' . esc($newsletterAction) . '"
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
        </form>';
$infoData['newsletter'] = ['title' => 'NEWSLETTER', 'content' => $newsletterContent];
?>
<script>
window.infoData = <?= json_encode($infoData, JSON_UNESCAPED_UNICODE) ?>;
</script>
