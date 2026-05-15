<?php
return [
    'routes' => [
        [
            'pattern' => 'feed.xml',
            'action'  => function () {
                $site = site();
                $pages = $site->pages()->listed()->children()->filterBy('intendedTemplate', 'in', ['home', 'artistes', 'archives', 'info', 'presse']);

                $items = [];
                foreach (['home', 'artistes', 'archives', 'info', 'presse'] as $template) {
                    $p = $site->pages()->findBy('intendedTemplate', $template);
                    if ($p) {
                        $items[] = [
                            'title'       => $p->title(),
                            'url'         => $p->url(),
                            'date'        => $p->date()->toDate('r'),
                            'description' => $p->description() ?: $site->description(),
                        ];
                    }
                }

                $feed = '<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:dc="http://purl.org/dc/elements/1.1/">
  <channel>
    <title>Le Houloc</title>
    <link>https://drinksomt.ch</link>
    <description>Atelier d\'artistes et lieu de diffusion culturelle à La Courneuve. Expositions, performances et événements artistiques depuis 2016.</description>
    <language>fr-FR</language>
    <managingEditor>le.houloc@gmail.com (Le Houloc)</managingEditor>
    <webMaster>le.houloc@gmail.com (Le Houloc)</webMaster>
    <lastBuildDate>' . date('r') . '</lastBuildDate>
    <atom:link href="' . $site->url() . '/feed.xml" rel="self" type="application/rss+xml"/>
    <generator>Kirby CMS</generator>';

                foreach ($items as $item) {
                    $feed .= '
    <item>
      <title>' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') . '</title>
      <link>' . $item['url'] . '</link>
      <guid>' . $item['url'] . '</guid>
      <pubDate>' . $item['date'] . '</pubDate>
      <description><![CDATA[' . $item['description'] . ']]></description>
    </item>';
                }

                $feed .= '
  </channel>
</rss>';

                return new Kirby\Cms\Response([
                    'body'    => $feed,
                    'type'    => 'application/rss+xml; charset=utf-8',
                    'status'  => 200,
                ]);
            }
        ]
    ]
];