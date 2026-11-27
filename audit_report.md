# 🔍 Laporan Audit — Portal Layanan Kemahasiswaan Polsri

> **Jenis:** Re-audit (pembaruan)
> **Tanggal:** 9 Oktober 2026
> **Framework:** CodeIgniter 4 · **PHP:** ^8.1 · **DB:** MySQLi
> **Base URL (production):** `https://kemahasiswaan.polsri.ac.id/`
> **Metode:** pembacaan kode statis menyeluruh + verifikasi langsung terhadap kondisi repo.

> **Catatan:** Laporan ini menggantikan versi sebelumnya yang sudah usang. Banyak temuan "kritis" pada laporan lama kini **sudah diperbaiki**. Dokumentasi teknis detail ada di folder [`docs/`](./docs/).

---

## 1. 🚨 Ringkasan Eksekutif

| Prioritas | Jumlah | Status |
|---|---|---|
| 🔴 Kritis (wajib sebelum produksi) | 3 | Sebagian ditangani, sisanya butuh tindakan ops |
| 🟠 Tinggi | 2 | Terbuka |
| 🟡 Sedang | 3 | Terbuka |
| 🟢 Rendah | 2 | Terbuka |
| ✅ Sudah diperbaiki (temuan lama) | 14 | Selesai |

**Status aplikasi:** Kode jauh lebih sehat dibanding laporan lama. Sisa risiko utama bersifat **operasional** (rotasi kredensial pasca-insiden webshell) dan beberapa kebersihan kode.

---

## 2. 🔴 Kritis — Wajib Sebelum/Setelah Go-Live

### K1 — Webshell `composer.php` (INSIDEN KEAMANAN)
- **Status:** file webshell sudah **dikarantina** ke `writable/quarantine/composer.php.webshell.bak`, `composer.php` diblokir di `.htaccess`.
- **Detail lengkap + IOC + langkah lanjutan:** lihat [`docs/SECURITY-INCIDENT.md`](./docs/SECURITY-INCIDENT.md).
- **Belum selesai (butuh Anda):** **rotasi kredensial** (DB, `encryption.key`, akun admin, cPanel/FTP/SSH) dan audit log server — karena file ini sempat dapat dieksekusi via web.

### K2 — `.env` berisi kredensial asli
- **File:** `.env` (host/user/password DB + `encryption.key`).
- **Sudah dilakukan:** dibuat `.env.example` (placeholder) dan `.gitignore` (mengabaikan `.env`, `vendor/`, `writable/*`, `uploads/*`, `tools/`).
- **Belum selesai:** `.env` asli masih ada di disk; pastikan tidak ikut ter-deploy/ter-commit. Rotasi kredensial (lihat K1).

### K3 — Skrip maintenance & `phpmyadmin` terekspos webroot
- **Konteks:** webroot = root proyek (bukan `public/`).
- **Sudah dilakukan:**
  - Skrip dev satu-off (`fix_*.php`, `check_*.php`, `generate_*.php`, `insert_*.php`, `list_cats.php`, `scan_errors.php`, `-admin.php`, `builds`) awalnya dipindah ke `tools/` (diblokir web), lalu **folder `tools/` dihapus total (2026-10-09)** karena tidak diperlukan lagi.
  - `.htaccess` root diperketat: blokir `composer.php`, `preload.php`, `spark`, `builds`, `error_log`, `env`, `tests/`, `docs/`, `public/phpmyadmin`, `.git`, serta pola skrip dev. (Aturan blokir `tools/` tetap dipertahankan sebagai jaring pengaman.)
  - `error_log` produksi (membocorkan path server) dipindah ke `writable/logs/`.
- **Sudah selesai (2026-10-09):** `public/phpmyadmin` (salinan bersarang 40 level, ±1,6 GB) **sudah dihapus** dari repo. Blokir web di `.htaccess` tetap dipertahankan bila sewaktu-waktu ada salinan baru di server.

---

## 3. 🟠 Tinggi

### T1 — Tanpa FOREIGN KEY pada relasi inti post
`posts.user_id` dan `posts.category_id` tidak memiliki constraint FK (hanya relasi logis). Menghapus user/kategori bisa meninggalkan data orphan. **Rekomendasi:** tambah FK `ON DELETE SET NULL`/`RESTRICT` melalui migrasi baru.

### T2 — Cache invalidation tidak konsisten (performa)
- `BannerController` masih memakai `cache()->clean()` (menghapus **seluruh** cache setiap aksi banner) — boros.
- Beberapa controller sudah memakai `deleteMatching('homepolsri_shell_v2*')` (baik).
- **Rekomendasi:** seragamkan invalidation bersasaran (key prefix) di semua controller admin.

---

## 4. 🟡 Sedang

### S1 — `appTimezone` pernah tidak konsisten
- **Sudah dilakukan:** `appTimezone` di `app/Config/App.php` diubah dari `UTC` → `Asia/Jakarta`, konsisten dengan penggunaan `Time::now('Asia/Jakarta')` di kode.
- **Catatan:** data lama bisa saja tersimpan dengan offset berbeda; verifikasi tampilan tanggal.

### S2 — File legacy tertinggal
- **Sudah selesai (2026-10-09):** `app/Controllers/Download.php` dan `app/Controllers/Admin/FeedController.php` **sudah dihapus** (keduanya tak punya referensi; `FeedController` publik tetap ada di `app/Controllers/FeedController.php`).

### S3 — Tabel `banners` sebelumnya tanpa migrasi
- **Sudah dilakukan:** ditambahkan migrasi resmi `2026-10-09-000002_CreateBanners.php` (memakai `IF NOT EXISTS`, aman untuk DB yang sudah punya tabel manual).

### S4 — Injeksi konten "judol" (judi online) saat hosting
- **Gejala:** situs kerap kemasukan konten/link judi online (SEO spam).
- **Akar masalah:** pelaku menulis ke DB/halaman setelah webshell `composer.php` tereksekusi (lihat K1), lalu konten HTML dari DB (mis. `posts.content`, `prestasi.content`) ditampilkan **mentah** sehingga `<script>`, `<iframe>`, dan link judi ikut tayang.
- **Sudah dilakukan (2026-10-09):**
  - Helper `app/Helpers/safety_helper.php` (`sanitize_html()`, `sanitize_plain()`, `safe_json()`, `filter_outbound_links()`, `looks_like_gambling()`).
  - Sanitasi **output**: `public/post.php`, `public/prestasi/show.php`; JSON-LD & chart pakai `safe_json()`; RSS `sanitize_plain()` + escape CDATA.
  - Sanitasi **input**: callback `beforeInsert`/`beforeUpdate` di `PostModel` & `PrestasiModel`.
  - Link keluar otomatis `rel="nofollow ugc"`; anchor beraroma judi diubah jadi teks biasa.
  - Throttle login (maks 5 gagal / 15 menit per IP+email) di `AuthController`.
  - CSP + HSTS + Permissions-Policy + blokir file sensitif/probe di `.htaccess`.
  - Perintah pemindai: `php spark scan:judol [--fix]` (`app/Commands/ScanJudol.php`).
- **Detail + langkah operasional:** [`docs/ANTI-JUDOL.md`](./docs/ANTI-JUDOL.md).

---

## 5. 🟢 Rendah

### R1 — Ketergantungan CDN (Tailwind, Chart.js, jQuery)
Jika CDN down, tampilan/chart terganggu. Rekomendasi: hosting lokal atau versi terkunci (SRI).
> ✅ Sebagian selesai (2026-10-12): Tailwind CSS kini di-self-host sebagai `public/css/tailwind.css` & `public/css/tailwind-app.css` (lihat `docs/ARSITEKTUR.md` §9). Chart.js/Swiper masih dari CDN.

### R2 — Folder `public/phpmyadmin` bersarang dalam
Struktur duplikat bersarang (`phpmyadmin/phpmyadmin/...`, 40 level, ±1,6 GB) tidak wajar. **Sudah dihapus** dari repo pada 2026-10-09; blokir web tetap ada sebagai jaring pengaman.

---

## 6. ✅ Temuan Lama yang Sudah Diperbaiki

| # | Temuan lama | Bukti sudah diperbaiki |
|---|---|---|
| 1 | Password plaintext | `AuthController` pakai `password_verify()`; `UserModel` hash bcrypt otomatis |
| 2 | Auth bypass / tanpa RBAC | `AuthFilter` membatasi role `admin`/`wadir` |
| 3 | `Home::beasiswa()` tidak ada | method `beasiswa()`, `kreativitas()`, `pengabdian()`, `umum()` kini ada |
| 4 | FeedController namespace salah | file dibersihkan; `app/Controllers/FeedController.php` benar |
| 5 | Sitemap view hilang | `app/Views/feed/sitemap.php` ada |
| 6 | `OrganisasiSectionController` kosong | implementasi CRUD lengkap ada |
| 7 | Tabel `prestasi` belum dibuat | migrasi tersedia (jalankan `php spark migrate` bila DB belum) |
| 8 | Settings tidak tersimpan | `SettingsController::update()` tervalidasi & menyimpan |
| 9 | Dashboard chart data palsu | `Dashboard` mengirim `$chartData` dari `getMonthlyChartData()` |
| 10 | Slug Prestasi tidak unik | `PrestasiController::uniqueSlug()` dengan `ignoreId` |
| 11 | `EventsController` tanpa validasi | kini memakai `$rules` + `$this->validate()` |
| 12 | Upload beasiswa ke folder campur | memakai `$uploadDir` (`uploads/beasiswa`) |
| 13 | Cache `PostAdmin` pakai `clean()` | kini `deleteMatching('homepolsri_shell_v2*')` |
| 14 | Soft delete tidak aktif | `PostModel::$useSoftDeletes = true`; `uniqueSlug()` pakai `withDeleted()`; arsip `Home` menyertakan `deleted_at IS NULL`; cover tidak dihapus saat soft delete |

### Perbaikan tambahan (re-audit ini)
- ✅ Enum role diselaraskan: migrasi `CreateUsers` diubah ke `ENUM('admin','wadir','mahasiswa')` + migrasi ALTER `2026-10-09-000001_AlterUsersRoleEnum.php` untuk DB lama.
- ✅ Migrasi resmi `banners` ditambahkan.
- ✅ Migrasi duplikat `galleries` **sudah dihapus** (file `2025-11-08-CreateGalleries.php`; file aktif hanya `2025-11-08-000001_CreateGalleries.php`).
- ✅ `app.baseURL` fallback diperbarui (tetap dikendalikan `.env`).
- ✅ `.env.example` + `.gitignore` dibuat.

---

## 7. 📌 Tindakan Prioritas Berikutnya

1. **Rotasi kredensial** (DB, `encryption.key`, akun admin, cPanel/FTP/SSH) + audit log server pasca-webshell.
2. Jalankan `php spark migrate` bila DB target belum memiliki tabel/kolom terbaru (`prestasi`, enum role, `banners`).
3. ~~Hapus `public/phpmyadmin`~~ — **selesai** (repo). Hapus juga salinannya di server bila ada.
4. Tambah FK pada `posts.user_id` & `posts.category_id` (via migrasi baru).
5. Seragamkan cache invalidation bersasaran di seluruh controller admin.
6. ~~Bersihkan file legacy (`Download.php`, `Admin/FeedController.php`)~~ — **selesai.**
7. Jalankan `php spark scan:judol` di server untuk memeriksa sisa konten judol (lihat [`docs/ANTI-JUDOL.md`](./docs/ANTI-JUDOL.md)).

### Perintah darurat berguna
```bash
php spark migrate            # jalankan migrasi
php spark migrate:status     # cek status migrasi
php spark routes             # verifikasi daftar route
php spark cache:clear        # bersihkan cache
php spark key:generate       # generate encryption key baru (lalu rotasi)
php spark scan:judol         # pindai konten judi online di DB (tambah --fix untuk sanitasi)
```

---

## 8. 📚 Dokumentasi Terkait

| Dokumen | Isi |
|---|---|
| [`docs/ARSITEKTUR.md`](./docs/ARSITEKTUR.md) | Arsitektur, alur request, lapisan aplikasi |
| [`docs/DATABASE.md`](./docs/DATABASE.md) | Skema DB + ERD |
| [`docs/ROUTES.md`](./docs/ROUTES.md) | Daftar rute lengkap |
| [`docs/MODUL_HOME_CACHE.md`](./docs/MODUL_HOME_CACHE.md) | Deep-dive Home + strategi cache |
| [`docs/MODUL_ORGANISASI.md`](./docs/MODUL_ORGANISASI.md) | Deep-dive modul Organisasi |
| [`docs/SECURITY-INCIDENT.md`](./docs/SECURITY-INCIDENT.md) | Insiden webshell + IOC + mitigasi |
| [`docs/ANTI-JUDOL.md`](./docs/ANTI-JUDOL.md) | Pengamanan injeksi judi online (judol): sanitizer, CSP, scanner, langkah ops |

---

*Laporan ini dihasilkan dari analisis kode statis menyeluruh + verifikasi kondisi repo terkini.*
