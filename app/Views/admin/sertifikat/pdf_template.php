<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Sertifikat <?= esc($requestRow['program_name'] ?? 'Polsri') ?></title>
  <style>
    @page {
      size: A4 landscape;
      margin: 0;
    }
    body {
      margin: 0;
      padding: 0;
      font-family: "DejaVu Sans", sans-serif;
      color: #1e293b;
      background: #ffffff;
    }
    .cert-page {
      width: 297mm;
      height: 209mm;
      position: relative;
      overflow: hidden;
      background: #f8fafc;
    }
    .cert-page.break {
      page-break-after: always;
    }
    .bg-decor-top {
      position: absolute;
      top: 0;
      right: 0;
      width: 115mm;
      height: 75mm;
      z-index: 1;
    }
    .bg-decor-bottom {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 130mm;
      height: 85mm;
      z-index: 1;
    }
    .outer-wrap {
      position: relative;
      z-index: 2;
      padding: 11mm 13mm;
      height: 187mm;
    }
    .card-white {
      background: #ffffff;
      border: 1.5px solid #cbd5e1;
      height: 100%;
      padding: 3mm;
      box-sizing: border-box;
    }
    .card-inner {
      border: 1px solid #e2e8f0;
      height: 100%;
      padding: 8mm 14mm 7mm 14mm;
      box-sizing: border-box;
      position: relative;
    }
    .top-table {
      width: 100%;
      border-collapse: collapse;
    }
    .logo-td {
      width: 20%;
      vertical-align: top;
    }
    .logo-img {
      width: 56px;
      height: 56px;
    }
    .title-td {
      width: 60%;
      text-align: center;
      vertical-align: top;
      padding-top: 2mm;
    }
    .title-main {
      font-size: 32px;
      font-weight: bold;
      letter-spacing: 3px;
      color: #1e293b;
      text-transform: uppercase;
      margin: 0;
      line-height: 1.1;
    }
    .title-sub {
      font-size: 16px;
      letter-spacing: 3px;
      color: #334155;
      text-transform: uppercase;
      margin: 2px 0 0 0;
    }
    .cert-no-pill {
      margin-top: 3mm;
      font-size: 9.5px;
      color: #475569;
      letter-spacing: 0.5px;
    }
    .center-content {
      text-align: center;
      margin-top: 4mm;
    }
    .intro-line {
      font-size: 12.5px;
      color: #334155;
      margin: 0 0 2mm 0;
    }
    .recipient-name {
      font-family: "DejaVu Serif", serif;
      font-style: italic;
      font-weight: bold;
      font-size: 31px;
      color: #c59b27;
      margin: 0;
      padding: 0 12mm 2mm 12mm;
      border-bottom: 1.5px solid #475569;
      display: inline-block;
    }
    .recipient-id {
      font-size: 10px;
      color: #64748b;
      margin-top: 2mm;
    }
    .role-caption {
      font-size: 12px;
      color: #334155;
      margin: 3.5mm 0 1mm 0;
    }
    .role-value {
      font-size: 18px;
      font-weight: bold;
      font-style: italic;
      letter-spacing: 1.5px;
      color: #1e293b;
      text-transform: uppercase;
      margin: 0 0 3.5mm 0;
    }
    .body-copy {
      font-size: 11.5px;
      line-height: 1.55;
      color: #334155;
      width: 195mm;
      margin: 0 auto;
    }
    .bottom-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 8mm;
    }
    .bottom-left {
      width: 38%;
      vertical-align: bottom;
      text-align: left;
    }
    .bottom-center {
      width: 24%;
      vertical-align: middle;
      text-align: center;
    }
    .bottom-right {
      width: 38%;
      vertical-align: bottom;
      text-align: center;
    }
    .qr-wrap {
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      padding: 5px 7px;
      width: 82mm;
    }
    .qr-tbl {
      width: 100%;
      border-collapse: collapse;
    }
    .qr-img {
      width: 58px;
      height: 58px;
      display: block;
    }
    .qr-txt {
      padding-left: 7px;
      font-size: 8px;
      line-height: 1.4;
      color: #334155;
      vertical-align: middle;
    }
    .laurel-img {
      width: 66px;
      height: 54px;
    }
    .sign-date {
      font-size: 10.5px;
      color: #475569;
      margin-bottom: 2px;
    }
    .sign-role {
      font-size: 10.5px;
      font-weight: bold;
      color: #0f172a;
      margin-bottom: 3px;
    }
    .sign-box {
      height: 17mm;
      text-align: center;
    }
    .sign-img {
      max-height: 16mm;
      max-width: 50mm;
    }
    .sign-digital-badge {
      display: inline-block;
      margin-top: 4mm;
      padding: 3px 8px;
      border: 1px solid #0284c7;
      background: #f0f9ff;
      color: #0369a1;
      font-size: 8px;
      font-weight: bold;
    }
    .sign-line {
      width: 56mm;
      border-top: 1px solid #334155;
      margin: 2px auto 3px auto;
    }
    .sign-name {
      font-size: 11.5px;
      font-weight: bold;
      color: #0f172a;
    }
    .sign-nip {
      font-size: 9.5px;
      color: #475569;
    }
  </style>
</head>
<body>
<?php
  $cards       = $cards ?? [];
  $requestRow  = $requestRow ?? [];
  $security    = $security ?? [];
  $logoData    = $logoData ?? '';
  $orgLogoData = $orgLogoData ?? '';
  $ttdData     = $ttdData ?? '';
  $total       = count($cards);

  $dirName   = $requestRow['director_name'] ?: ($security['director_name'] ?? 'Direktur Politeknik Negeri Sriwijaya');
  $dirNip    = $requestRow['director_nip'] ?? ($security['director_nip'] ?? '');
  $dirTitle  = $requestRow['director_title'] ?: ($security['director_title'] ?? 'Direktur Politeknik Negeri Sriwijaya');
  $signedRaw = $requestRow['signed_at'] ?: date('Y-m-d H:i:s');
  $eventRaw  = $requestRow['event_date'] ?: $signedRaw;
  $eventFmt  = date('d F Y', strtotime((string) $eventRaw));
  $signedFmt = date('d F Y', strtotime((string) $signedRaw));

  // SVG dekorasi sudut kanan atas & kiri bawah (sesuai desain template biru-cyan, tanpa ext-gd)
  $svgTopRight = 'data:image/svg+xml;base64,' . base64_encode(
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 260">'
      . '<polygon points="150,0 400,0 400,190" fill="#0284c7" opacity="0.85"/>'
      . '<polygon points="220,0 400,0 400,140" fill="#0369a1"/>'
      . '<polygon points="100,0 130,0 400,210 400,235" fill="#38bdf8" opacity="0.75"/>'
      . '<polygon points="75,0 85,0 400,248 400,256" fill="#0ea5e9" opacity="0.55"/>'
      . '</svg>'
  );
  $svgBottomLeft = 'data:image/svg+xml;base64,' . base64_encode(
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 280">'
      . '<polygon points="0,90 0,280 260,280" fill="#1e3a8a" opacity="0.9"/>'
      . '<polygon points="0,145 0,280 185,280" fill="#0284c7"/>'
      . '<polygon points="0,50 0,72 300,280 330,280" fill="#38bdf8" opacity="0.8"/>'
      . '<polygon points="0,25 0,34 355,280 370,280" fill="#0ea5e9" opacity="0.5"/>'
      . '</svg>'
  );
  $svgLaurel = 'data:image/svg+xml;base64,' . base64_encode(
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 96">'
      . '<path d="M56 80 C32 72 20 50 24 22 C28 34 36 44 46 50 C34 52 30 62 42 70 Z" fill="#c59b27"/>'
      . '<path d="M64 80 C88 72 100 50 96 22 C92 34 84 44 74 50 C86 52 90 62 78 70 Z" fill="#c59b27"/>'
      . '<ellipse cx="29" cy="40" rx="6" ry="3" transform="rotate(-35 29 40)" fill="#d4af37"/>'
      . '<ellipse cx="33" cy="54" rx="6" ry="3" transform="rotate(-25 33 54)" fill="#d4af37"/>'
      . '<ellipse cx="41" cy="66" rx="6" ry="3" transform="rotate(-15 41 66)" fill="#d4af37"/>'
      . '<ellipse cx="91" cy="40" rx="6" ry="3" transform="rotate(35 91 40)" fill="#d4af37"/>'
      . '<ellipse cx="87" cy="54" rx="6" ry="3" transform="rotate(25 87 54)" fill="#d4af37"/>'
      . '<ellipse cx="79" cy="66" rx="6" ry="3" transform="rotate(15 79 66)" fill="#d4af37"/>'
      . '<circle cx="60" cy="46" r="10" fill="none" stroke="#c59b27" stroke-width="2.5"/>'
      . '<text x="60" y="50" text-anchor="middle" font-size="10" font-weight="bold" fill="#c59b27" font-family="DejaVu Sans">★</text>'
      . '</svg>'
  );
?>
<?php foreach ($cards as $idx => $card): ?>
  <?php
    $rec      = $card['recipient'];
    $qrUri    = $card['qrUri'];
    $hasBreak = $idx < ($total - 1);
  ?>
  <div class="cert-page <?= $hasBreak ? 'break' : '' ?>">
    <img src="<?= $svgTopRight ?>" alt="" class="bg-decor-top">
    <img src="<?= $svgBottomLeft ?>" alt="" class="bg-decor-bottom">

    <div class="outer-wrap">
      <div class="card-white">
        <div class="card-inner">

          <table class="top-table">
            <tr>
              <td class="logo-td" style="text-align: left;">
                <?php if ($logoData !== ''): ?>
                  <img src="<?= $logoData ?>" alt="Logo Polsri" class="logo-img">
                <?php endif; ?>
              </td>
              <td class="title-td">
                <h1 class="title-main">Sertifikat</h1>
                <div class="title-sub">Penghargaan</div>
                <div class="cert-no-pill">Nomor: <?= esc($rec['certificate_no'] ?? '-') ?></div>
              </td>
              <td class="logo-td" style="text-align: right;">
                <?php if ($orgLogoData !== ''): ?>
                  <img src="<?= $orgLogoData ?>" alt="Logo Ormawa" class="logo-img">
                <?php elseif ($logoData !== ''): ?>
                  <img src="<?= $logoData ?>" alt="Logo Polsri" class="logo-img">
                <?php endif; ?>
              </td>
            </tr>
          </table>

          <div class="center-content">
            <p class="intro-line">Dengan bangga diberikan kepada:</p>
            <div class="recipient-name"><?= esc($rec['recipient_name']) ?></div>
            <?php if (! empty($rec['identifier_no'])): ?>
              <div class="recipient-id"><?= esc($rec['identifier_no']) ?></div>
            <?php endif; ?>

            <div class="role-caption">Sebagai :</div>
            <div class="role-value"><?= esc($rec['role_label'] ?: 'Peserta') ?></div>

            <p class="body-copy">
              Dalam kegiatan <strong><?= esc($requestRow['program_name'] ?? '') ?></strong>
              yang diselenggarakan oleh <strong><?= esc($requestRow['org_name'] ?? 'Organisasi Mahasiswa Politeknik Negeri Sriwijaya') ?></strong>
              pada tanggal <strong><?= esc($eventFmt) ?></strong>.
            </p>
          </div>

          <table class="bottom-table">
            <tr>
              <td class="bottom-left">
                <div class="qr-wrap">
                  <table class="qr-tbl">
                    <tr>
                      <td style="width: 60px;">
                        <img src="<?= $qrUri ?>" alt="QR Verifikasi" class="qr-img">
                      </td>
                      <td class="qr-txt">
                        <div style="font-weight:bold; color:#0f172a;">TTD DIGITAL TERVERIFIKASI</div>
                        <div>Kode: <strong><?= esc($rec['verification_code']) ?></strong></div>
                        <div>Sig: <?= esc(substr((string) $rec['digital_signature'], 0, 20)) ?>...</div>
                        <div><?= esc(base_url('sertifikat/cek/' . $rec['verification_code'])) ?></div>
                      </td>
                    </tr>
                  </table>
                </div>
              </td>
              <td class="bottom-center">
                <img src="<?= $svgLaurel ?>" alt="" class="laurel-img">
              </td>
              <td class="bottom-right">
                <div class="sign-date">Palembang, <?= esc($signedFmt) ?></div>
                <div class="sign-role"><?= esc($dirTitle) ?></div>
                <div class="sign-box">
                  <?php if ($ttdData !== ''): ?>
                    <img src="<?= $ttdData ?>" alt="TTD Direktur" class="sign-img">
                  <?php else: ?>
                    <span class="sign-digital-badge">Ditandatangani Secara Elektronik</span>
                  <?php endif; ?>
                </div>
                <div class="sign-line"></div>
                <div class="sign-name"><?= esc($dirName) ?></div>
                <?php if ($dirNip !== ''): ?>
                  <div class="sign-nip">NIP. <?= esc($dirNip) ?></div>
                <?php endif; ?>
              </td>
            </tr>
          </table>

        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</body>
</html>
