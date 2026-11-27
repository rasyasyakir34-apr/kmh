<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

  <!-- Homepage -->
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/</loc>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>

  <!-- Static Pages -->
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/prestasi</loc>
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/organisasi</loc>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/program</loc>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/download</loc>
    <changefreq>weekly</changefreq>
    <priority>0.6</priority>
  </url>

  <!-- Posts / Artikel -->
  <?php foreach ($posts as $post): ?>
  <?php
    $slug    = $post['slug'] ?? $post['id'];
    $updated = $post['updated_at'] ?? $post['published_at'] ?? date('Y-m-d');
    // Normalisasi tanggal ke format W3C (YYYY-MM-DD)
    try {
        $date = (new \CodeIgniter\I18n\Time($updated))->format('Y-m-d');
    } catch (\Throwable $e) {
        $date = date('Y-m-d');
    }
  ?>
  <url>
    <loc><?= rtrim(base_url(), '/') ?>/post/<?= esc($slug, 'url') ?></loc>
    <lastmod><?= $date ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <?php endforeach; ?>

</urlset>
