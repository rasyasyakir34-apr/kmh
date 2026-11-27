# Laporan Insiden Keamanan — Webshell `composer.php`

**Status:** Ditangani (dikarantina)
**Prioritas:** 🔴 Kritis
**Tanggal ditemukan:** 2026-10-09

---

## 1. Ringkasan

Ditemukan sebuah **webshell / file manager backdoor** bernama `composer.php` di **root proyek** (yang juga merupakan webroot). File ini memungkinkan penyerang menjalankan perintah shell, mengunggah/mengunduh/mengedit file, dan mengelola server dari jarak jauh melalui browser.

Karena webroot = root proyek dan `.htaccess` saat itu hanya memblokir `composer.json` / `composer.lock` (bukan `composer.php`), file tersebut **dapat diakses dan dieksekusi** melalui URL `https://<domain>/composer.php`.

---

## 2. Bukti (Indicators of Compromise)

| Atribut | Nilai |
|---|---|
| Nama file asli | `composer.php` |
| Ukuran | 117.977 byte (1 baris) |
| MD5 | `674dffe731eb22cf7002afc947dd6a15` |
| SHA-256 | `5b56cc9decbb044e9d65863d189d9913c36c6321db04bb9f5c047c0485d3ab29` |
| Lokasi karantina | `writable/quarantine/composer.php.webshell.bak` |

### Ciri-ciri yang menandakan backdoor

1. **Obfuscated** — seluruh file ditulis dalam satu baris memakai alur kontrol `goto` dengan ribuan label dan string dalam escape heksadesimal (`\x...`).
2. **Eksekusi perintah** — memuat fitur "Execute Command" (`action=command`), menggunakan `shell_exec`/eksekusi proses.
3. **File manager** — menampilkan daftar direktori (`scandir`), serta aksi `edit`, `delete`, `rename`, `perm`, `upload`, `download` (termasuk `curl_exec`, `file_put_contents`, `fopen`).
4. **Autentikasi tersembunyi** — login via `POST password` dengan perbandingan `md5($_POST['password']) == $hash`. Hash hardcoded: `52f6610050e2ca3b6d133fd664382c08`.
5. **Branding** — "ZEPHYR MANAGER" dan "Mass Write File".
6. **Anti-forensik ringan** — memeriksa `HTTP_USER_AGENT` terhadap daftar crawler.

---

## 3. Dampak Potensial

Jika dieksekusi, penyerang dapat:
- Menjalankan perintah OS (membaca/mengubah/menghapus file, menanam malware lanjutan).
- Mengeksfiltrasi `.env` (kredensial DB, encryption key) dan isi database.
- Memasang webshell tambahan / mengubah kode aplikasi.
- Meng-copy file antar-direktori, mengubah permission.

---

## 4. Tindakan yang Sudah Dilakukan

1. **Karantina** file → dipindahkan ke `writable/quarantine/composer.php.webshell.bak` (direktori `writable/` diblokir web, dan ekstensi diubah `.bak` sehingga tidak dieksekusi).
2. **Pengerasan `.htaccess` root**:
   - `composer.php` (juga `preload.php`, `spark`, `builds`, `error_log`, `env`) kini masuk daftar `FilesMatch` yang ditolak.
   - Menolak `tools/`, `tests/`, `docs/`, `app/`, `system/`, `vendor/`, `writable/`.
   - Menolak `public/phpmyadmin`.
   - Menolak skrip pola dev warisan (`fix_*`, `check_*`, `generate_*`, `insert_*`, `-admin*.php`).
3. **Pemindahan skrip dev** dari root ke folder `tools/` (diblokir web via `tools/.htaccess`).
4. **Pemindaian ulang** seluruh file PHP non-vendor — tidak ditemukan webshell lain.

---

## 5. Rekomendasi Lanjutan (WAJIB)

Karena akses shell sudah pernah terjadi (atau setidaknya file sudah ter-upload), **anggap sistem pernah dikompromikan** dan lakukan:

1. 🔑 **Rotasi seluruh kredensial**:
   - Password database (`kemahasiswaanop_ci4`).
   - `encryption.key` (`php spark key:generate`).
   - Password akun admin aplikasi.
   - Password cPanel/FTP/SSH.
2. 🔎 **Audit akun & data**: cek tabel `users` (apakah ada akun tak dikenal), log akses web, dan `error_log` lama.
3. 🧹 **Bersihkan file tak dikenal**: periksa `uploads/`, `writable/`, `public/`, dan file ber-timestamp baru yang mencurigakan.
4. 🔐 **Hardening lanjutan**:
   - Jalankan aplikasi dengan `CI_ENVIRONMENT=production`.
   - Pastikan document root idealnya diarahkan ke `public/`; jika tidak, pertahankan `.htaccess` yang ketat.
   - Batasi permission file (644) dan direktori (755); `writable/` jangan executable.
   - Aktifkan WAF / fail2ban bila tersedia.
   - Hapus/karantina `public/phpmyadmin` yang tidak dipakai.
5. 📌 **Pencegahan**: jangan pernah menaruh file `composer.*`, `spark`, `preload.php`, skrip dev di direktori yang dapat diakses web. Gunakan `.gitignore` (sudah dibuat) dan review berkala.

---

## 6. Catatan

- File `-admin.php` yang juga ada di root (kini di `tools/`) **bukan** malware — hanya generator `password_hash()`.
- Skrip seperti `fix_*.php`, `check_*.php`, dll. adalah skrip maintenance warisan yang menunjuk DB lama (`polsricatatan_blog`, user `root`); skrip ini **berbahaya bila dapat diakses web** (dapat mengubah/melihat data), sehingga ikut dipindahkan ke `tools/`.
