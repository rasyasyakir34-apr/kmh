<?php
// Standalone view (tanpa extend layout) supaya aman dipanggil dari 404 handler.
$title   = $title   ?? 'Halaman tidak ditemukan';
$message = $message ?? 'Maaf, rute yang kamu tuju tidak ada atau sudah dipindahkan.';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= esc($title) ?></title>
  <link rel="preconnect" href="https://fonts.bunny.net" />
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,600" rel="stylesheet" />
  <style>
    :root { color-scheme: light dark; }
    body { margin:0; font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif; background:#f8fafc; color:#0f172a; }
    .wrap { max-width: 720px; margin: 8vh auto; padding: 24px; }
    .card { background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px 28px; box-shadow: 0 8px 24px rgba(2,6,23,.06); }
    h1 { margin:0 0 8px; font-size: 28px; line-height:1.2; }
    p  { margin:6px 0 0; color:#475569 }
    .meta { margin-top:16px; font-size:13px; color:#64748b }
    .actions { margin-top:20px; display:flex; gap:10px; }
    a.btn { text-decoration:none; padding:10px 14px; border-radius:12px; border:1px solid #0f172a; }
    a.btn.primary { background:#0f172a; color:#fff; border-color:#0f172a; }
    code { background:#f1f5f9; padding:2px 6px; border-radius:6px; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card" role="alert" aria-live="polite">
      <h1>404 — <?= esc($title) ?></h1>
      <p><?= esc($message) ?></p>
      <div class="meta">
        Ditampilkan pada <?= esc(date('H:i:s')) ?> — PHP: <?= PHP_VERSION ?> — CodeIgniter: <?= \CodeIgniter\CodeIgniter::CI_VERSION ?>
      </div>
      <div class="actions">
        <a class="btn primary" href="/">Kembali ke Beranda</a>
        <a class="btn" href="javascript:history.back()">Kembali</a>
      </div>
      <p class="meta" style="margin-top:18px">Jika ini muncul saat membuka <code>/admin/...</code>, pastikan rute/controllernya sudah dibuat & terdaftar.</p>
    </div>
  </div>
</body>
</html>
