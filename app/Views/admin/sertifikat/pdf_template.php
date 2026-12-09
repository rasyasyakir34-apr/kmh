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
      color: #0f172a;
      background: #ffffff;
    }
    .cert-page {
      width: 297mm;
      height: 209mm;
      padding: 10mm;
      box-sizing: border-box;
      position: relative;
      overflow: hidden;
    }
    .cert-page.break {
      page-break-after: always;
    }
    .frame-outer {
      width: 100%;
      height: 100%;
      border: 3px solid #003b73;
      padding: 4px;
      box-sizing: border-box;
    }
    .frame-inner {
      width: 100%;
      height: 100%;
      border: 1.5px solid #d97706;
      padding: 12mm 16mm 10mm 16mm;
      box-sizing: border-box;
      position: relative;
    }
    .header-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 6mm;
    }
    .logo-cell {
      width: 64px;
      vertical-align: middle;
    }
    .logo-img {
      width: 56px;
      height: 56px;
    }
    .inst-title {
      font-size: 13px;
      font-weight: bold;
      color: #003b73;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    .inst-sub {
      font-size: 10px;
      color: #475569;
      margin-top: 2px;
    }
    .cert-no-cell {
      text-align: right;
      vertical-align: middle;
      font-size: 10px;
      color: #334155;
    }
    .badge-no {
      display: inline-block;
      padding: 4px 10px;
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      font-weight: bold;
      color: #0f172a;
    }
    .center-block {
      text-align: center;
      margin-top: 3mm;
    }
    .cert-heading {
      font-size: 30px;
      font-weight: bold;
      letter-spacing: 3px;
      color: #003b73;
      text-transform: uppercase;
      margin: 0;
    }
    .gold-line {
      width: 90mm;
      height: 2px;
      background: #d97706;
      margin: 3mm auto 5mm auto;
    }
    .intro-text {
      font-size: 12px;
      color: #475569;
      margin: 0 0 2mm 0;
    }
    .recipient-name {
      font-size: 27px;
      font-weight: bold;
      color: #0f172a;
      margin: 0 0 2mm 0;
      border-bottom: 1.5px solid #cbd5e1;
      display: inline-block;
      padding: 0 12mm 2mm 12mm;
    }
    .recipient-id {
      font-size: 11px;
      color: #64748b;
      margin: 1mm 0 4mm 0;
    }
    .body-desc {
      font-size: 13px;
      line-height: 1.65;
      color: #1e293b;
      width: 225mm;
      margin: 2mm auto 0 auto;
    }
    .footer-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10mm;
    }
    .qr-cell {
      width: 52%;
      vertical-align: bottom;
    }
    .qr-box {
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      padding: 6px 8px;
      width: 112mm;
    }
    .qr-inner {
      width: 100%;
      border-collapse: collapse;
    }
    .qr-img {
      width: 68px;
      height: 68px;
      display: block;
    }
    .qr-meta {
      padding-left: 8px;
      font-size: 8.5px;
      line-height: 1.45;
      color: #334155;
      vertical-align: middle;
    }
    .sign-cell {
      width: 48%;
      text-align: center;
      vertical-align: bottom;
    }
    .sign-date {
      font-size: 11px;
      color: #334155;
      margin-bottom: 2px;
    }
    .sign-role {
      font-size: 11px;
      font-weight: bold;
      color: #0f172a;
      margin-bottom: 4px;
    }
    .sign-img-wrap {
      height: 20mm;
      text-align: center;
    }
    .sign-img {
      max-height: 18mm;
      max-width: 55mm;
    }
    .sign-stamp {
      display: inline-block;
      border: 1px solid #059669;
      color: #047857;
      background: #ecfdf5;
      font-size: 8.5px;
      font-weight: bold;
      padding: 3px 8px;
      margin-top: 4mm;
    }
    .sign-name {
      font-size: 12px;
      font-weight: bold;
      color: #0f172a;
      text-decoration: underline;
      margin-top: 2px;
    }
    .sign-nip {
      font-size: 10px;
      color: #475569;
      margin-top: 1px;
    }
  </style>
</head>
<body>
<?php
  $cards      = $cards ?? [];
  $requestRow = $requestRow ?? [];
  $security   = $security ?? [];
  $logoData   = $logoData ?? '';
  $ttdData    = $ttdData ?? '';
  $total      = count($cards);

  $dirName   = $requestRow['director_name'] ?: ($security['director_name'] ?? 'Direktur Politeknik Negeri Sriwijaya');
  $dirNip    = $requestRow['director_nip'] ?? ($security['director_nip'] ?? '');
  $dirTitle  = $requestRow['director_title'] ?: ($security['director_title'] ?? 'Direktur Politeknik Negeri Sriwijaya');
  $signedRaw = $requestRow['signed_at'] ?: date('Y-m-d H:i:s');
  $eventRaw  = $requestRow['event_date'] ?: $signedRaw;
  $eventFmt  = date('d F Y', strtotime((string) $eventRaw));
  $signedFmt = date('d F Y', strtotime((string) $signedRaw));
?>
<?php foreach ($cards as $idx => $card): ?>
  <?php
    $rec       = $card['recipient'];
    $qrUri     = $card['qrUri'];
    $hasBreak  = $idx < ($total - 1);
  ?>
  <div class="cert-page <?= $hasBreak ? 'break' : '' ?>">
    <div class="frame-outer">
      <div class="frame-inner">

        <table class="header-table">
          <tr>
            <td class="logo-cell">
              <?php if ($logoData !== ''): ?>
                <img src="<?= $logoData ?>" alt="Logo Polsri" class="logo-img">
              <?php endif; ?>
            </td>
            <td style="vertical-align: middle;">
              <div class="inst-title">Politeknik Negeri Sriwijaya</div>
              <div class="inst-sub">Layanan Kemahasiswaan &bull; <?= esc($requestRow['org_name'] ?? 'Organisasi Mahasiswa') ?></div>
            </td>
            <td class="cert-no-cell">
              <span class="badge-no">No: <?= esc($rec['certificate_no'] ?? '-') ?></span>
            </td>
          </tr>
        </table>

        <div class="center-block">
          <h1 class="cert-heading">Sertifikat</h1>
          <div class="gold-line"></div>
          <p class="intro-text">Diberikan dengan penuh penghargaan kepada:</p>
          <div class="recipient-name"><?= esc($rec['recipient_name']) ?></div>
          <?php if (! empty($rec['identifier_no'])): ?>
            <div class="recipient-id"><?= esc($rec['identifier_no']) ?></div>
          <?php endif; ?>

          <p class="body-desc">
            Atas partisipasi dan kontribusinya sebagai <strong><?= esc($rec['role_label'] ?: 'Peserta') ?></strong>
            dalam kegiatan <strong><?= esc($requestRow['program_name'] ?? '') ?></strong>
            yang diselenggarakan oleh <strong><?= esc($requestRow['org_name'] ?? 'Organisasi Mahasiswa Polsri') ?></strong>
            pada tanggal <strong><?= esc($eventFmt) ?></strong>.
          </p>
        </div>

        <table class="footer-table">
          <tr>
            <td class="qr-cell">
              <div class="qr-box">
                <table class="qr-inner">
                  <tr>
                    <td style="width: 70px;">
                      <img src="<?= $qrUri ?>" alt="QR Verifikasi" class="qr-img">
                    </td>
                    <td class="qr-meta">
                      <div style="font-weight:bold; color:#0f172a;">TTD DIGITAL TERVERIFIKASI</div>
                      <div>Kode: <strong><?= esc($rec['verification_code']) ?></strong></div>
                      <div>Sig: <?= esc(substr((string) $rec['digital_signature'], 0, 24)) ?>...</div>
                      <div>Verifikasi: <?= esc(base_url('sertifikat/cek/' . $rec['verification_code'])) ?></div>
                    </td>
                  </tr>
                </table>
              </div>
            </td>
            <td class="sign-cell">
              <div class="sign-date">Palembang, <?= esc($signedFmt) ?></div>
              <div class="sign-role"><?= esc($dirTitle) ?></div>
              <div class="sign-img-wrap">
                <?php if ($ttdData !== ''): ?>
                  <img src="<?= $ttdData ?>" alt="TTD Direktur" class="sign-img">
                <?php else: ?>
                  <span class="sign-stamp">Ditandatangani Secara Elektronik (Digital Signature)</span>
                <?php endif; ?>
              </div>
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
<?php endforeach; ?>
</body>
</html>
