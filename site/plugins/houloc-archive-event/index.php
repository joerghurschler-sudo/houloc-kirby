<?php

/**
 * Houloc Archive Event Plugin
 *
 * Panel-Button "Verser aux archives" — erstellt aus dem Home-Event
 * eine neue Seite unter expositions/, vhs/ oder performances/.
 *
 * Workflow:
 *   1. Klick im Panel-Sidebar
 *   2. Auswahl: Exposition / Vidéo VHS / Performance
 *   3. POST-Handler liest home.txt, baut neue Page mit createChild + content
 *   4. Kopiert Bild physisch in den neuen Page-Ordner + registriert es
 *   5. Redirect zur Edit-Seite der neuen Page
 */

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Http\Response;
use Kirby\Panel\Panel;

if (!class_exists('HoulocArchiveEvent')) {

    class HoulocArchiveEvent
    {
        public const TARGETS = [
            'exposition'  => ['folder' => 'expositions',  'template' => 'exposition'],
            'vhs'         => ['folder' => 'vhs',          'template' => 'video'],
            'performance' => ['folder' => 'performances', 'template' => 'performance'],
        ];

        public static function slugify(string $text, string $date = ''): string
        {
            $base = strtolower(trim($text));
            $base = preg_replace('/[^a-z0-9]+/u', '-', $base);
            $base = trim($base, '-');
            if ($base === '') {
                $base = 'event';
            }
            return $date !== '' ? $base . '-' . $date : $base;
        }

        public static function createFromHome(string $target): Page
        {
            if (!isset(self::TARGETS[$target])) {
                throw new \InvalidArgumentException("Type inconnu: {$target}");
            }

            $home = page('home');
            if (!$home) {
                throw new \RuntimeException("Page 'home' introuvable");
            }

            $title      = trim((string) $home->eventTitle()->value());
            $subtitle   = trim((string) $home->eventSubtitle()->value());
            $text       = (string) $home->eventText()->value();
            $lieu       = trim((string) $home->eventLieu()->or('')->value());
            $vernissage = trim((string) $home->eventVernissage()->or('')->value());
            $dateRaw    = (string) $home->eventDate()->or('now')->value();

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateRaw)) {
                $dateRaw = date('Y-m-d');
            }

            if ($title === '') {
                throw new \RuntimeException("Le titre de l'événement est vide");
            }

            $cfg    = self::TARGETS[$target];
            $parent = page($cfg['folder']);
            if (!$parent) {
                throw new \RuntimeException("Section '{$cfg['folder']}' introuvable");
            }

            $baseSlug = self::slugify($title, $dateRaw);
            $slug     = $baseSlug;
            $attempts = 0;
            while ($attempts < 5) {
                $collides = $parent->find($slug) || $parent->drafts()->find($slug);
                if (!$collides) {
                    break;
                }
                $attempts++;
                $slug = $baseSlug . '-' . $attempts;
            }
            if ($attempts >= 5) {
                throw new \RuntimeException("Slug-Konflikt nach 5 Versuchen: {$baseSlug}");
            }

            $info = $vernissage !== '' ? $vernissage : $lieu;
            $newPage = $parent->createChild([
                'slug'     => $slug,
                'template' => $cfg['template'],
                'isDraft'  => false,
                'content'  => [
                    'title'       => $title,
                    'eventdate'   => $dateRaw,
                    'description' => $subtitle,
                    'text'        => $text,
                    'info'        => $info,
                ],
            ]);

            try {
                $imageFile = $home->eventImage()->toFiles()->first();
            } catch (\Throwable $e) {
                $imageFile = null;
            }

            if ($imageFile) {
                try {
                    $flyerFilename = self::copyImageToPage($imageFile, $newPage);
                    $refreshed = $parent->find($slug) ?? $parent->drafts()->find($slug) ?? $newPage;
                    try {
                        $flyerFile = $refreshed->file($flyerFilename);
                        if ($flyerFile) {
                            $refreshed->update(['flyer' => $flyerFilename]);
                        }
                    } catch (\Throwable $e) {
                        error_log('[houloc-archive-event] flyer field update failed: ' . $e->getMessage());
                    }
                } catch (\Throwable $e) {
                    error_log('[houloc-archive-event] image copy failed: ' . $e->getMessage());
                }
            }

            return $newPage;
        }

        private static function copyImageToPage($imageFile, Page $page): string
        {
            $srcRoot = $imageFile->root();
            $ext     = strtolower($imageFile->extension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'avif'], true)) {
                return '';
            }

            $flyerName    = self::slugify(pathinfo($srcRoot, PATHINFO_FILENAME));
            if ($flyerName === '') {
                $flyerName = 'flyer';
            }
            $flyerFilename = $flyerName . '.' . $ext;

            $base = $flyerName;
            $i = 2;
            while (file_exists($page->root() . '/' . $flyerFilename)) {
                $flyerFilename = $base . '-' . $i . '.' . $ext;
                $i++;
            }

            $destRoot = $page->root() . '/' . $flyerFilename;
            if (!copy($srcRoot, $destRoot)) {
                throw new \RuntimeException("Copy failed: {$srcRoot} → {$destRoot}");
            }

            return $flyerFilename;
        }

        public static function renderPage(?string $error = null, ?string $success = null): string
        {
            $kirby = App::instance();
            $home  = $kirby->page('home');
            $siteUrl = $kirby->url();

            $preview = [
                'title'      => $home ? (string) $home->eventTitle()->value() : '',
                'subtitle'   => $home ? (string) $home->eventSubtitle()->value() : '',
                'date'       => $home ? (string) $home->eventDate()->or('')->value() : '',
                'lieu'       => $home ? (string) $home->eventLieu()->or('')->value() : '',
                'vernissage' => $home ? (string) $home->eventVernissage()->or('')->value() : '',
            ];
            try {
                $preview['hasImage'] = $home
                    ? $home->eventImage()->toFiles()->first() !== null
                    : false;
            } catch (\Throwable $e) {
                $preview['hasImage'] = false;
            }

            $h = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

            $errorHtml = '';
            if ($error !== null) {
                $errorHtml = '<div style="background:#fee2e2;border:1px solid #ef4444;border-radius:6px;padding:1rem;margin-bottom:1.5rem;color:#991b1b;font-size:0.9rem;">
                    <strong>Erreur:</strong> ' . $h($error) . '
                </div>';
            }

            $successHtml = '';
            if ($success !== null) {
                $successHtml = '<div style="background:#dcfce7;border:1px solid #22c55e;border-radius:6px;padding:1rem;margin-bottom:1.5rem;color:#166534;font-size:0.9rem;">
                    <strong>OK:</strong> Page archivée — ' . $h($success) . '
                </div>';
            }

            $targets = [
                ['key' => 'exposition',  'label' => 'Exposition'],
                ['key' => 'vhs',         'label' => 'Vidéo VHS'],
                ['key' => 'performance', 'label' => 'Performance'],
            ];

            $targetHtml = '';
            foreach ($targets as $t) {
                $key  = $h($t['key']);
                $lbl  = $h($t['label']);
                $targetHtml .= '<label style="display:block;margin:0.5em 0;cursor:pointer;">
                    <input type="radio" name="target" value="' . $key . '" required style="margin-right:0.5em;">
                    ' . $lbl . '
                </label>';
            }

            $hasImageText = $preview['hasImage'] ? '✓ présente' : '✗ aucune';

            $h('x'); // ensure $h is used to avoid lint warning

            return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verser aux archives</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: #faf9f7;
            color: #1a1a1a;
            margin: 0;
            padding: 2rem;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 0 1.5rem 0;
        }
        .card {
            background: #fff;
            border: 1px solid #e0ddd8;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        .card h2 {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #666;
            margin: 0 0 1rem 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            width: 140px;
            font-size: 0.85rem;
            color: #555;
            padding: 0.25rem 0;
            vertical-align: top;
        }
        td {
            font-size: 0.9rem;
            padding: 0.25rem 0;
        }
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 1rem;
            font-size: 0.85rem;
            color: #1e40af;
            margin-bottom: 1rem;
        }
        .info-box strong { display: block; margin-bottom: 0.25rem; }
        .btn {
            background: #8a7c68;
            color: #faf9f7;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn:hover { background: #6e6355; }
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #8a7c68;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Verser aux archives</h1>

        {$errorHtml}
        {$successHtml}

        <div class="info-box">
            <strong>Cet outil crée une nouvelle page dans les archives</strong>
            à partir de l'événement défini sur la page d'accueil.
            Choisissez le type de page. Le titre, la date, le lieu, l'heure,
            le texte et l'image seront copiés. Vous pourrez ensuite ajouter
            des photos, etc.
        </div>

        <div class="card">
            <h2>Aperçu — Page d'accueil</h2>
            <table>
                <tr><th>Titre</th><td>{$h($preview['title'] ?: '—')}</td></tr>
                <tr><th>Sous-titre</th><td>{$h($preview['subtitle'] ?: '—')}</td></tr>
                <tr><th>Date</th><td>{$h($preview['date'] ?: '—')}</td></tr>
                <tr><th>Lieu</th><td>{$h($preview['lieu'] ?: '—')}</td></tr>
                <tr><th>Vernissage</th><td>{$h($preview['vernissage'] ?: '—')}</td></tr>
                <tr><th>Image</th><td>{$hasImageText}</td></tr>
            </table>
        </div>

        <form method="POST" action="{$siteUrl}/panel/archiver/verser-aux-archives">
            <div class="card">
                <h2>Type de page</h2>
                {$targetHtml}
            </div>

            <div class="card" style="background:#f0fdf4;border-color:#86efac;">
                <p style="margin:0 0 1em 0;font-size:0.9rem;color:#166534;">
                    Après la création, vous serez redirigé vers la nouvelle page pour l'éditer.
                </p>
                <button type="submit" class="btn">Créer la page d'archive</button>
            </div>
        </form>

        <a href="{$siteUrl}/panel/pages/home" class="back-link">← Retour à la page d'accueil</a>
    </div>
</body>
</html>
HTML;
        }
    }

    Kirby::plugin('houloc/archive-event', [
        'routes' => [],
        'areas' => [
            'archiver' => function ($kirby) {
                return [
                    // Show in the main panel menu (sidebar)
                    'menu' => true,
                    'icon' => 'archive',
                    'label' => 'Archiver',
                    // POST handler for creating archive pages (runs with panel auth context)
                    'requests' => [
                        'archiver/verser-aux-archives' => [
                            'pattern' => 'archiver/verser-aux-archives',
                            'method' => 'POST',
                            'action' => function () {
                                $kirby   = kirby();
                                $request = $kirby->request();
                                $target  = trim((string) $request->get('target', ''));

                                try {
                                    $newPage = HoulocArchiveEvent::createFromHome($target);

                                    // Clear event fields on home page after archiving
                                    $home = $kirby->page('home');
                                    if ($home) {
                                        $home->update([
                                            'eventTitle'     => '',
                                            'eventSubtitle'  => '',
                                            'eventText'      => '',
                                            'eventImage'     => '',
                                            'eventDate'      => '',
                                            'eventLieu'      => '',
                                            'eventVernissage'=> '',
                                            'eventLabel'     => '',
                                            'showPopup'      => '',
                                        ]);
                                    }

                                    $typeLabel = HoulocArchiveEvent::TARGETS[$target]['label'] ?? $target;
                                    $title = addslashes($newPage->title()->value());
                                    return Response::redirect($kirby->url('panel') . '/archiver?success=1&title=' . urlencode($title) . '&type=' . urlencode($typeLabel));
                                } catch (\Throwable $e) {
                                    return Response::redirect($kirby->url('panel') . '/archiver?error=' . urlencode($e->getMessage()));
                                }
                            },
                        ],
                    ],
                    // The view that opens when the menu entry is clicked
                    'views' => [
                        // Area root: /panel/archiver -> show the form directly
                        'archiver' => [
                            'pattern' => 'archiver',
                            'action'  => function () {
                                $kirby = kirby();
                                $req = $kirby->request();
                                $error = $req->query()->get('error');
                                $success = $req->query()->get('success') === '1'
                                    ? ($req->query()->get('title') ?? '') . ' — ' . ($req->query()->get('type') ?? '')
                                    : null;
                                return new Response(HoulocArchiveEvent::renderPage($error, $success), 'text/html');
                            },
                        ],
                        // Sub-view: /panel/archiver/verser-aux-archives
                        'verser-aux-archives' => [
                            'pattern' => 'archiver/verser-aux-archives',
                            'action'  => function () {
                                $kirby = kirby();
                                $req = $kirby->request();
                                $error = $req->query()->get('error');
                                $success = $req->query()->get('success') === '1'
                                    ? ($req->query()->get('title') ?? '') . ' — ' . ($req->query()->get('type') ?? '')
                                    : null;
                                return new Response(HoulocArchiveEvent::renderPage($error, $success), 'text/html');
                            },
                        ],
                    ],
                ];
            },
        ],
    ]);
}

