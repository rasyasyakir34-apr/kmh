# Pengamanan Terhadap Injeksi "Judol" (Judi Online)

> Konteks: situs ini beberapa kali kemasukan konten **judol** (judi online) saat
> di-hosting. Dokumen ini menjelaskan **dari mana** serangan itu biasanya masuk,
> **apa yang sudah dikerjakan** di kode, dan **langkah operasional** yang masih
> perlu dilakukan pemilik server.

---

## 1. Bagaimana judol biasanya masuk?

Judol bukan "virus" yang menyebar sendiri. Pelaku menyisipkan konten/redirect
setelah berhasil **menulis** ke salah satu dari berikut:

| Vektor | Contoh | Status di repo ini |
|---|---|---|
| Webshell / file manager | `composer.php` palsu (webshell "ZEPHYR MANAGER") | **Sudah dikarantina** (`writable/quarantine/`) |
| Akun admin dibajak | Brute-force / password lemah → tambah post berisi link judi | **Diperkuat** (throttle login) |
| SQL injection | Menyisipkan baris `<a href="situs-judi">` ke `posts` | Sanitasi output + escaping |
| Stored XSS di konten | `<script>`, `<iframe>`, `onclick=`, `javascript:` di isi artikel | **Disanitasi** (allowlist) |
| File yang di-upload | `.html`/`.php` berisi spam atau redirect | `.htaccess` blokir eksekusi PHP |
| `.htaccess`/`index.php` disuntik | Redirect 302 ke domain judi | Header & file sensitif diproteksi |

Pelajaran penting: **konten judol yang tampil di halaman hampir selalu berasal
dari database atau file yang bisa ditulis penyerang.** Maka pertahanan utamanya
adalah (1) mencegah penulisan tak sah, dan (2) tidak pernah mempercayai konten
yang tersimpan di DB saat menampilkannya.

---

## 2. Yang sudah dikerjakan di kode

### 2.1 Sanitizer HTML berbasis allowlist
`app/Helpers/safety_helper.php` menambah fungsi:

- `sanitize_html($html)` — membersihkan HTML dari DB sebelum ditampilkan:
  - membuang `<script>`, `<style>`, `<object>`, `<embed>`, `<form>`, `<svg>`, dsb.;
  - membuang atribut event (`onclick`, `onerror`, …), `style`, dan `srcdoc`;
  - memblokir URL `javascript:`, `vbscript:`, `data:` (kecuali `data:image/*`);
  - iframe hanya diizinkan dari domain video tepercaya (YouTube/Vimeo/Dailymotion);
  - membuang komentar HTML (tempat menyembunyikan link).
- `filter_outbound_links($html)`:
  - semua link keluar diberi `rel="nofollow ugc noopener noreferrer"`
    (link judi jadi tidak berguna untuk SEO);
  - anchor beraroma judi (mis. teks/href mengandung 2+ kata kunci, atau
    1 kata kunci menuju domain luar) **diubah menjadi teks biasa**.
- `sanitize_plain($html)` — ambil teks polos (dipakai di RSS).
- `safe_json($data)` — `json_encode` dengan `JSON_HEX_TAG` agar payload
  `</script>` tidak bisa memutus blok `<script>` (JSON-LD & chart).
- `looks_like_gambling()` / `gambling_matches()` — deteksi kata kunci judi.

Helper didaftarkan otomatis di `app/Controllers/BaseController.php`
(`$helpers = ['url','form','asset','safety']`).

### 2.2 Titik render yang diamankan
| File | Sebelum | Sesudah |
|---|---|---|
| `app/Views/public/post.php` | `<?= $post['content'] ?>` | `<?= sanitize_html($post['content']) ?>` |
| `app/Views/public/prestasi/show.php` | `<?= $row['content'] ?>` | `<?= sanitize_html($row['content']) ?>` |
| `app/Views/public/post.php` (JSON-LD) | `json_encode(...)` | `safe_json(...)` |
| `app/Views/admin/dashboard.php` (chart) | `json_encode(...)` | `safe_json(...)` |
| `app/Views/feed/rss.php` | excerpt mentah di CDATA | `sanitize_plain()` + escape `]]>` |

### 2.3 Sanitasi saat menyimpan (defense in depth)
Model `PostModel` dan `PrestasiModel` kini punya callback `beforeInsert`/
`beforeUpdate` (`sanitizeHtmlFields`) yang membersihkan kolom `content` sebelum
masuk DB. Jadi data kotor tidak tersimpan, bukan hanya disaring saat tampil.

### 2.4 Pengerasan autentikasi
`app/Controllers/AuthController.php` — **throttle login**: maksimal 5 percobaan
gagal per kombinasi IP+email dalam 15 menit (disimpan di cache). Menghambat
brute-force yang menjadi pintu masuk penambahan konten judol.

### 2.5 Pengerasan `.htaccess` (root)
- Header keamanan: `X-Frame-Options`, `X-Content-Type-Options`,
  `Referrer-Policy`, `X-XSS-Protection`, `Permissions-Policy`, `HSTS`.
- **Content-Security-Policy** membatasi script/style/gambar ke sumber
  tepercaya (CDN yang dipakai + domain sendiri), sehingga script dari domain
  asing (payload judol) tidak dieksekusi.
- Blokir file sensitif/backup: `.log .bak .old .orig .save .swp .sql .sh .ini .conf .dist`.
- Blokir probing umum: `wp-*`, `xmlrpc`, `wlwmanifest`, `phpinfo`, `setup.php`, dll.
- Blokir metode `TRACE`/`TRACK`.
- (Sebelumnya sudah) blokir `phpmyadmin`, `composer.php`, `spark`, `builds`,
  `error_log`, folder `app/system/vendor/writable/tools`, dan skrip dev.

---

## 3. Alat pemindai: `spark scan:judol`

Untuk memeriksa konten judol yang **sudah** ada di database:

```bash
# Laporkan saja (read-only)
php spark scan:judol

# Sanitasi kolom HTML yang terdeteksi, lalu simpan
php spark scan:judol --fix
```

Perintah memeriksa tabel: `posts`, `prestasi`, `organizations`,
`organization_sections`, `banners`, `carousel_images`, `galleries`, `events`,
`settings`, `menus`. Kolom yang tidak ada otomatis dilewati.

> `--fix` hanya menyentuh kolom HTML yang aman (`content`, `excerpt`,
> `description`, `vision`, `mission`, `summary`, `caption`, `value`).
> Selalu **backup DB** sebelum menjalankan `--fix`.

---

## 4. Langkah operasional (wajib, di sisi server)

Sanitasi kode tidak cukup bila akses tulis ke server masih terbuka.

1. **Ganti semua kredensial** yang pernah ada di `.env`:
   - password database (`kemahasiswaanop_ci4`),
   - akun admin aplikasi (buat ulang, bukan sekadar ganti password),
   - password cPanel/FTP/SSH.
2. **Regenerasi kunci aplikasi:** `php spark key:generate`.
3. **Set produksi:** di `.env` server, `CI_ENVIRONMENT = production`
   (DebugToolbar & error detail tidak boleh tampil ke publik).
4. **Hapus `public/phpmyadmin`** bila tidak dipakai (di repo ini sudah dihapus,
   salinan di server harus dihapus manual).
5. **Audit log server** (access/error log) sekitar tanggal insiden: cari request
   `POST` aneh, nama file `*.php` yang tak dikenal, dan User-Agent asing.
6. **Jalankan** `php spark scan:judol` (tanpa `--fix`) untuk melihat sisa konten.
7. **Hapus file mencurigakan** di server: file PHP asing di root/`public/`,
   `.html` nyasar, dan file di folder upload. Bandingkan dengan isi repo ini.
8. **Update dependency:** `composer update` (CI4 & library) lalu uji.
9. **Google Search Console:** ajukan *removal* URL judol yang sudah terindeks.

---

## 5. Pencegahan berkelanjutan

- Jangan aktifkan `display_errors`/debug mode di produksi.
- Batasi akses `/admin` per-IP di `.htaccess` bila memungkinkan.
- Backup otomatis harian (file + DB) dan simpan terpisah dari server.
- Pantau `writable/logs` dan jalankan `php spark scan:judol` berkala.
- Jangan commit `.env` (sudah ada di `.gitignore`; tersedia `.env.example`).
- Waspadai file baru di webroot — apa pun yang berakhiran `.php` di root selain
  `index.php`/`preload.php` adalah anomali.

---

## 6. Catatan CSP

CSP dipasang cukup permisif (mengizinkan `'unsafe-inline'` & `'unsafe-eval'`
karena masih ada inline script). Sejak Tailwind dibangun lokal, `script-src`/
`style-src` **tidak lagi** memuat `https://cdn.tailwindcss.com`. Manfaat
utamanya: **memblokir script dari domain eksternal yang tidak dikenal**. Bila
suatu hari ada fitur baru yang memakai CDN lain dan terblokir, tambahkan
domainnya di baris `Header always set Content-Security-Policy` pada `.htaccess`
(atau hapus baris tersebut untuk menonaktifkan CSP sementara).
