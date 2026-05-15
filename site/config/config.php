<?php
return [
    'debug' => false,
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
                    $content .= '<title>' . xml($p->title()) . '</title>';
                    $content .= '<link>' . $p->url() . '</link>';
                    $content .= '<description>' . xml($p->description()) . '</description>';
                    $content .= '<pubDate>' . date('r', $p->modified()) . '</pubDate>';
                    $content .= '</item>';
                }
                $content .= '</channel></rss>';
                return new Kirby\Cms\Response($content, 'application/rss+xml');
            }
        ]
    ]
];
