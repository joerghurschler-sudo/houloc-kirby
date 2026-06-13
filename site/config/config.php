<?php
return [
    'debug' => false,
    'panel' => [
        'url' => '/plainkit/panel',
    ],
    'url' => 'http://localhost/plainkit',
    'routes' => [
        [
            'pattern' => 'feed.xml',
            'action' => function () {
                $pages = site()->pages()->index()->sortBy('modified', 'desc')->limit(20);
                $content = '<?xml version="1.0" encoding="utf-8"?>';
                $content .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">';
                $content .= '<channel>';
                $content .= '<title>' . site()->title() . '</title>';
                $content .= '<link>' . site()->url() . '</link>';
                foreach ($pages as $p) {
                    $content .= '<item>';
                    $content .= '<title>' . htmlspecialchars($p->title(), ENT_XML1) . '</title>';
                    $content .= '<link>' . htmlspecialchars($p->url(), ENT_XML1) . '</link>';
                    $content .= '<description>' . htmlspecialchars($p->description(), ENT_XML1) . '</description>';
                    $content .= '<pubDate>' . date('r', $p->modified()) . '</pubDate>';
                    $content .= '</item>';
                }
                $content .= '</channel></rss>';
                return new Kirby\Cms\Response($content, 'application/rss+xml');
            }
        ],
        [
            'pattern' => 'sitemap.xml',
            'action' => function () {
                $pages = site()->pages()->index();
                $content = '<?xml version="1.0" encoding="utf-8"?>';
                $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
                foreach ($pages as $p) {
                    // Skip error pages, drafts, and panel-only pages
                    if ($p->isErrorPage() || $p->status() === 'draft') continue;
                    $content .= '<url>';
                    $content .= '<loc>' . htmlspecialchars($p->url(), ENT_XML1) . '</loc>';
                    $content .= '<lastmod>' . date('c', $p->modified()) . '</lastmod>';
                    $content .= '<priority>0.5</priority>';
                    $content .= '</url>';
                }
                $content .= '</urlset>';
                return new Kirby\Cms\Response($content, 'application/xml');
            }
        ],
        [
            'pattern' => 'robots.txt',
            'action' => function () {
                $content = "User-agent: *\nAllow: /\n\nSitemap: " . site()->url() . "/sitemap.xml\n";
                return new Kirby\Cms\Response($content, 'text/plain');
            }
        ]
    ]
];
