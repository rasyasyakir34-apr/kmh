<?= '<?xml version="1.0" encoding="UTF-8"?>' . "\n" ?>
<rss version="2.0">
<channel>
  <title><?= esc($siteTitle ?? 'Blog CI4') ?></title>
  <link><?= site_url('/') ?></link>
  <description>RSS feed</description>
  <?php foreach($posts as $p): ?>
    <item>
      <title><?= esc($p['title']) ?></title>
      <link><?= site_url('post/'.$p['slug']) ?></link>
      <pubDate><?= date(DATE_RSS, strtotime($p['published_at'] ?? $p['created_at'])) ?></pubDate>
      <?php
        // Excerpt dibersihkan (buang tag & judi) dan CDATA di-escape agar tidak bisa
        // memutus blok XML (payload "]]>").
        $rssDesc = sanitize_plain($p['excerpt'] ?? '', 200);
        if ($rssDesc === '') {
            $rssDesc = sanitize_plain($p['content'] ?? '', 200);
        }
        $rssDesc = str_replace(']]>', ']]]]><![CDATA[>', $rssDesc);
      ?>
      <description><![CDATA[<?= $rssDesc ?>]]></description>
      <guid><?= site_url('post/'.$p['slug']) ?></guid>
    </item>
  <?php endforeach; ?>
</channel>
</rss>
