<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $items = $items ?? [];

  $scholarshipGroups = [
      [
          'id'       => 'beasiswa-internal',
          'number'   => '1',
          'title'    => 'Beasiswa Internal & Pemerintah (via BeaSmart Polsri)',
          'badge'    => 'BeaSmart Polsri',
          'subtitle' => 'Program bantuan biaya pendidikan dan penghargaan prestasi yang dikelola langsung melalui portal resmi BeaSmart Polsri.',
          'items'    => [
              [
                  'name' => 'KIP Kuliah Polsri',
                  'desc' => 'Bantuan biaya pendidikan dan biaya hidup bagi mahasiswa aktif yang berasal dari keluarga kurang mampu (dengan melampirkan dokumen KIP/DTKS atau surat keterangan pendukung).',
                  'tag'  => 'Biaya Pendidikan & Hidup',
              ],
              [
                  'name' => 'Beasiswa Prestasi Akademik',
                  'desc' => 'Diberikan kepada mahasiswa aktif dengan IPK tinggi (minimal 3,50), tidak sedang menerima beasiswa lain, dan keaktifan organisasi menjadi nilai tambah.',
                  'tag'  => 'Min. IPK 3,50',
              ],
              [
                  'name' => 'Beasiswa CSR Industri',
                  'desc' => 'Bantuan pendidikan dari mitra perusahaan bagi mahasiswa minimal semester 3 dengan IPK minimal 3,25 serta lolos seleksi wawancara mitra.',
                  'tag'  => 'Min. Sem 3 · IPK 3,25',
              ],
          ],
          'sources'  => [
              ['label' => '[1] Portal BeaSmart Polsri (beasiswa.polsri.ac.id)', 'url' => 'https://beasiswa.polsri.ac.id/'],
          ],
      ],
      [
          'id'       => 'beasiswa-mitra',
          'number'   => '2',
          'title'    => 'Beasiswa Mitra & Lembaga Eksternal',
          'badge'    => 'Mitra & Alumni',
          'subtitle' => 'Program beasiswa kerja sama Politeknik Negeri Sriwijaya bersama lembaga nasional, perbankan, mitra swasta, dan ikatan alumni.',
          'items'    => [
              [
                  'name' => 'Beasiswa Karya Salemba Empat (KSE)',
                  'desc' => 'Memberikan tunjangan biaya hidup (sekitar Rp750.000/bulan) dan program pembinaan kepemimpinan bagi mahasiswa D3/D4 minimal semester 2 yang tidak menerima beasiswa lain.',
                  'tag'  => '± Rp750.000/bulan · D3/D4',
              ],
              [
                  'name' => 'Beasiswa Bank Indonesia (GenBI)',
                  'desc' => 'Beasiswa dari Bank Indonesia Kantor Perwakilan Sumatera Selatan untuk mahasiswa berprestasi yang aktif berorganisasi.',
                  'tag'  => 'Bank Indonesia Sumsel',
              ],
              [
                  'name' => 'Beasiswa Mitra Swasta & Perbankan',
                  'desc' => 'Kerja sama rutin atau insidental dengan instansi seperti BTN Syariah maupun International Test Centre (ITC).',
                  'tag'  => 'BTN Syariah · ITC · Mitra',
              ],
              [
                  'name' => 'Beasiswa Ikatan Alumni Polsri',
                  'desc' => 'Bantuan pendidikan yang dihimpun oleh alumni bagi mahasiswa aktif yang memenuhi kriteria.',
                  'tag'  => 'Ikatan Alumni Polsri',
              ],
          ],
          'sources'  => [
              ['label' => '[1] Tag Beasiswa Polsri', 'url' => 'https://www.polsri.ac.id/tag/beasiswa/'],
              ['label' => '[2] Pengumuman Resmi Instagram Polsri', 'url' => 'https://www.instagram.com/p/DHc-4BWpAdn/'],
              ['label' => '[3] Arsip Kemahasiswaan Polsri', 'url' => 'https://old-kemahasiswaan.polsri.ac.id/4357-2/'],
              ['label' => '[4] Penawaran Beasiswa Ikatan Alumni Polsri', 'url' => 'https://old-kemahasiswaan.polsri.ac.id/penawaran-beasiswa-ikatan-alumni-polsri/'],
          ],
      ],
      [
          'id'       => 'beasiswa-internasional',
          'number'   => '3',
          'title'    => 'Beasiswa Studi Lanjut & Internasional',
          'badge'    => 'Global & Lanjut Studi',
          'subtitle' => 'Kesempatan studi lanjut, pertukaran pelajar internasional, program gelar ganda, hingga beasiswa mahasiswa asing di Polsri.',
          'items'    => [
              [
                  'name' => 'Beasiswa Co-Funding LPDP',
                  'desc' => 'Skema pendanaan bersama antara LPDP dan mitra untuk lulusan atau sivitas akademika yang ingin melanjutkan studi.',
                  'tag'  => 'LPDP & Mitra',
              ],
              [
                  'name' => 'Program Beasiswa Luar Negeri (China & Jepang)',
                  'desc' => 'Kesempatan pertukaran pelajar, program double degree / 1+1+1 (seperti dengan Liuzhou Polytechnic University atau Shandong University of Science and Technology), maupun program studi sambil bekerja di Jepang.',
                  'tag'  => 'China & Jepang · 1+1+1',
              ],
              [
                  'name' => 'Polsri International Scholarship',
                  'desc' => 'Beasiswa penuh beserta tunjangan bulanan khusus untuk calon mahasiswa asing dari luar negeri.',
                  'tag'  => 'Mahasiswa Asing',
              ],
          ],
          'sources'  => [],
      ],
  ];
?>

<?= view('public/partials/page-hero', [
      'heroEyebrow' => 'Layanan Mahasiswa',
      'heroCrumb'   => 'Beasiswa',
      'heroTitle'   => 'Beasiswa',
      'heroAccent'  => ' & Bantuan Pendidikan',
      'heroIntro'   => 'Informasi lengkap program beasiswa Politeknik Negeri Sriwijaya — mulai dari Beasiswa Internal & Pemerintah (BeaSmart Polsri), Beasiswa Mitra & Lembaga Eksternal, hingga Beasiswa Studi Lanjut & Internasional.',
      'heroStats'   => [
          ['value' => '3', 'label' => 'Kategori Beasiswa'],
          ['value' => '10', 'label' => 'Skema Program'],
      ],
      'heroActions' => [
          ['label' => '1. Internal & Pemerintah', 'url' => '#beasiswa-internal', 'style' => 'primary'],
          ['label' => '2. Mitra & Eksternal', 'url' => '#beasiswa-mitra', 'style' => 'ghost'],
          ['label' => '3. Studi Lanjut & Internasional', 'url' => '#beasiswa-internasional', 'style' => 'ghost'],
      ],
    ]) ?>

<section class="py-12 md:py-16 bg-white">
  <div class="max-w-6xl mx-auto px-4 md:px-6 space-y-10">

    <?php foreach ($scholarshipGroups as $group): ?>
      <article id="<?= esc($group['id']) ?>" class="scroll-mt-24 rounded-3xl border border-slate-200 bg-slate-50/60 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-slate-200">
          <div class="flex items-start gap-3.5">
            <span class="w-10 h-10 rounded-2xl bg-[#005BAC] text-white font-black text-base flex items-center justify-center shrink-0 shadow-sm">
              <?= esc($group['number']) ?>
            </span>
            <div>
              <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight">
                <?= esc($group['title']) ?>
              </h2>
              <p class="text-xs sm:text-sm text-slate-600 mt-1">
                <?= esc($group['subtitle']) ?>
              </p>
            </div>
          </div>
          <span class="self-start sm:self-center px-3.5 py-1 rounded-full bg-white text-[#005BAC] border border-blue-100 text-[11px] font-extrabold uppercase tracking-wider shrink-0">
            <?= esc($group['badge']) ?>
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
          <?php foreach ($group['items'] as $item): ?>
            <div class="rounded-2xl bg-white border border-slate-200 p-5 flex flex-col justify-between gap-3 hover:border-[#005BAC]/40 hover:shadow-sm transition">
              <div class="space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <h3 class="text-base font-extrabold text-[#0F172A] leading-snug">
                    <?= esc($item['name']) ?>
                  </h3>
                </div>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                  <?= esc($item['desc']) ?>
                </p>
              </div>
              <div class="pt-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">
                  <?= esc($item['tag']) ?>
                </span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (! empty($group['sources'])): ?>
          <div class="mt-5 pt-4 border-t border-slate-200/80 flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold text-slate-500 mr-1">Sumber &amp; Tautan Resmi:</span>
            <?php foreach ($group['sources'] as $source): ?>
              <a href="<?= esc($source['url']) ?>"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-[#005BAC] hover:bg-[#005BAC] hover:text-white hover:border-[#005BAC] transition">
                <span><?= esc($source['label']) ?></span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>

    <?php if (! empty($items)): ?>
      <div class="pt-6 border-t border-slate-200 space-y-6">
        <div>
          <span class="text-[11px] uppercase tracking-widest text-[#005BAC] font-extrabold">Berita &amp; Pengumuman</span>
          <h2 class="text-2xl font-black text-[#0F172A] tracking-tight mt-1">Informasi &amp; Pengumuman Beasiswa Terbaru</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
          <?php foreach ($items as $item): ?>
            <?= view('public/partials/article-card', [
                  'item'      => $item,
                  'cardBadge' => 'Beasiswa',
                ]) ?>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<?= $this->endSection() ?>
