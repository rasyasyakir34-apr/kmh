# Panduan Deploy Produksi — Portal Layanan Kemahasiswaan Polsri

Dokumen ini merangkum langkah rilis dari hasil review admin + publik + scope C
(Tailwind lokal & optimasi aset) ke server produksi
`https://kemahasiswaan.polsri.ac.id/`.

> Ringkas: **1)** build CSS, **2)** unggah file, **3)** siapkan `.env` + database,
> **4)** bersihkan cache, **5)** verifikasi.
>
> ⚠️ Selalu **backup database** dan lakukan pratinjau sebelum mengunggah.
> Jangan pernah mengunggah `.env` lokal.

Ada **dua metode**:

| Metode | Untuk | Bagian |
|---|---|---|
| **Tanpa SSH** — upload ZIP via cPanel File Manager + phpMyAdmin | Hosting shared/cPanel (paling umum) | [Bagian 9](#9-upload-ke-hosting-cpanel--ftp--tanpa-ssh) |
| **SSH/rsync** — sinkronisasi + `spark migrate` | Server dengan akses SSH | [Bagian 8](#8-menggunakan-skrip-otomatis) |

> 🧑‍🎓 **Baru pertama kali / belum paham teknis?** Ikuti panduan langkah-demi-langkah
> khusus pemula: **[`PANDUAN-UPLOAD.md`](./PANDUAN-UPLOAD.md)** (versi paling detail).

Skrip siap pakai:
- [`tools/build-package.sh`](../tools/build-package.sh) — bikin ZIP aplikasi untuk diunggah.
- [`tools/dump-db.sh`](../tools/dump-db.sh) — dump database lokal untuk diimpor.
- [`tools/deploy-production.sh`](../tools/deploy-production.sh) — deploy via rsync/SSH.
- [`tools/build-css.sh`](../tools/build-css.sh) — build CSS Tailwind.

---

## 1. Build CSS (di mesin lokal)

Tailwind CDN sudah diganti CSS lokal. Bangun ulang bila ada perubahan tampilan:

```bash
npm run build:css
# menghasilkan:
#   public/css/tailwind.css       (situs publik)
#   public/css/tailwind-app.css   (admin + login + welcome)
```

Kedua file ini **wajib ikut ter-deploy**.

---

## 2. File yang di-deploy

### 2.1 Ditambahkan

```
app/Controllers/Admin/UserController.php
app/Filters/AdminOnlyFilter.php
app/Database/Migrations/2026-10-09-000003_FixCarouselAutoIncrement.php
app/Database/Migrations/2026-10-09-000004_FixSettingsAutoIncrement.php
app/Database/Migrations/2026-10-09-000005_FixUsersPrimaryKey.php
app/Views/admin/users/                     (direktori)
public/css/                                (tailwind.css, tailwind-app.css)
public/apple-touch-icon.png
public/images/premium-hero-bg.jpg
public/img/logo-polsri.png
```

### 2.2 Diubah

```
.htaccess                                  (CSP: CDN Tailwind dihapus)
app/Config/Filters.php                     (alias filter adminonly)
app/Config/Routes.php                      (modul banners dihapus, rute users)
app/Controllers/Assets.php
app/Controllers/DownloadsController.php
app/Controllers/Home.php
app/Controllers/Admin/CarouselController.php
app/Controllers/Admin/DownloadController.php
app/Controllers/Admin/KreativitasController.php
app/Controllers/Admin/OrganisasiController.php
app/Controllers/Admin/PengabdianController.php
app/Controllers/Admin/PrestasiController.php
app/Helpers/asset_helper.php
app/Models/PrestasiModel.php
app/Models/SettingModel.php
app/Views/layout/main.php
app/Views/layout/admin.php
app/Views/auth/login.php
app/Views/welcome_message.php
app/Views/public/home_polsri.php
app/Views/admin/downloads/create.php
app/Views/admin/downloads/edit.php
app/Views/admin/downloads/index.php
app/Views/admin/menus/index.php
app/Views/admin/organisasi/form.php
app/Views/admin/organisasi/index.php
app/Views/download/index.php
app/Views/download/show.php
app/Views/organisasi/index.php
app/Views/organisasi/show.php
audit_report.md
docs/ARSITEKTUR.md
docs/ANTI-JUDOL.md
docs/DATABASE.md
docs/ROUTES.md
.gitignore
```

### 2.3 Dihapus di server (modul/aset lama)

```
app/Controllers/Admin/BannerController.php     (modul banners dihapus)
app/Models/BannerModel.php
app/Views/admin/banners/                       (direktori)
public/images/premium-hero-bg.png              (diganti .jpg)
public/img/logo-polsri                         (lama tanpa ekstensi; diganti .png)
```

> `rsync --delete` (lihat skrip) akan menghapus file-file di atas secara otomatis.
> Tabel `banners` di DB **tetap** dipertahankan (tidak ada migrasi drop).

### 2.4 JANGAN di-deploy

```
.env                       (khusus per lingkungan)
vendor/                    (tidak berubah; biarkan milik server)
node_modules/  tools/      (perkakas dev)
writable/  uploads/        (data runtime server)
tests/
package.json  package-lock.json  tailwind.*.config.js
```

---

## 3. `.env` produksi

Pastikan `.env` server berisi:

```dotenv
CI_ENVIRONMENT = production
app.baseURL = 'https://kemahasiswaan.polsri.ac.id/'

database.default.hostname = 127.0.0.1
database.default.database = <db_produksi>
database.default.username = <user_produksi>
database.default.password = <pass_produksi>
database.default.DBDriver = MySQLi
database.default.port     = 3306
```

Cek juga `app.indexPage = ''` (URL bersih) bila server memakai `.htaccess` front controller.

---

## 4. Migrasi database

Jalankan **setelah** file ter-unggah (migrasi baru ikut ter-unggah di langkah 2):

```bash
php spark migrate
```

Migrasi yang akan dijalankan pada rilis ini:

| Migrasi | Fungsi |
|---|---|
| `2026-10-09-000003_FixCarouselAutoIncrement` | Perbaiki AUTO_INCREMENT `carousel_images` |
| `2026-10-09-000004_FixSettingsAutoIncrement`     | Perbaiki AUTO_INCREMENT `settings` |
| `2026-10-09-000005_FixUsersPrimaryKey`           | Perbaiki primary key tabel `users` |

Cek status sebelum/sesudah:

```bash
php spark migrate:status
php spark db:table users
```

> Jalankan sebagai user yang sama dengan proses web (mis. `sudo -u www-data php spark migrate`)
> agar berkas/milik tetap konsisten.

---

## 5. Bersihkan cache

```bash
php spark cache:clear
```

Ini membersihkan cache konfigurasi/rute/view di `writable/cache` agar konfigurasi
baru (termasuk `Filters`/`Routes`) langsung terbaca.

---

## 6. Verifikasi pasca-deploy

```bash
BASE=https://kemahasiswaan.polsri.ac.id

# a) Halaman utama & aset lokal
curl -s -o /dev/null -w "home     %{http_code}\n" "$BASE/"
curl -s -o /dev/null -w "css-pub  %{http_code}\n" "$BASE/public/css/tailwind.css"
curl -s -o /dev/null -w "css-app  %{http_code}\n" "$BASE/public/css/tailwind-app.css"
curl -s -o /dev/null -w "hero.jpg %{http_code}\n" "$BASE/public/images/premium-hero-bg.jpg"
curl -s -o /dev/null -w "logo.png %{http_code}\n" "$BASE/public/img/logo-polsri.png"

# b) Tailwind CDN benar-benar hilang dari HTML
curl -s "$BASE/" | grep -c "cdn.tailwindcss.com"      # harus 0

# c) Modul banners sudah tidak ada
curl -s -o /dev/null -w "banners  %{http_code}\n" "$BASE/admin/banners"   # harus 404 (setelah login) / login redirect
```

Uji peran (setelah login):

- **admin** → `/admin/users` **200**, menu "Manajemen User" tampil.
- **wadir** → `/admin/users` **302 → `/admin`**, menu tersembunyi.
- belum login → `/admin/users` **302 → `/login`**.

---

## 7. Rollback

- **Kode**: kembalikan dari backup server/rilis sebelumnya (`rsync` sebaliknya).
- **Migrasi**: `php spark migrate:rollback` menjalankan method `down` migrasi batch
  terakhir. **Hati-hati**: `FixUsersPrimaryKey` mengubah primary key — lakukan hanya
  bila yakin dan sudah punya backup DB.
- **Aset lama**: salinan asli tersimpan di `writable/_originals/` di mesin lokal
  (tidak di-deploy), berisi `logo-polsri` dan `premium-hero-bg.png` versi lama.

---

## 8. Menggunakan skrip otomatis

```bash
# 1) Pratinjau (DRY-RUN, tidak mengubah server)
DEPLOY_HOST=user@kemahasiswaan.polsri.ac.id \
DEPLOY_PATH=public_html \
./tools/deploy-production.sh

# 2) Jalankan sungguhan (unggah + migrate + clear cache)
DEPLOY_HOST=user@kemahasiswaan.polsri.ac.id \
DEPLOY_PATH=public_html \
./tools/deploy-production.sh --apply
```

Opsi lain: `--build` (jalankan `npm run build:css` lebih dulu),
`RUN_MIGRATE=0` (lewati `spark migrate`), `REMOTE_PHP=/usr/bin/php8.3` (path php server).

> `DEPLOY_PATH` = document root domain. Di cPanel biasanya `public_html`.
> Bila akun cPanel memakai SSH mati, pakai cara **tanpa SSH** di bagian 9.

---

## 9. Upload ke hosting (cPanel / FTP) — tanpa SSH

Cara paling umum untuk hosting shared/cPanel. Ikuti berurutan.

### 9.0 Ringkasan urutan

1. Siapkan database di cPanel (nama DB, user, password).
2. Build paket: `./tools/build-package.sh` → `dist/kmh-hosting-*.zip`.
3. Dump database lokal: `./tools/dump-db.sh` → `dist/kmh-db-*.sql.gz`.
4. Unggah & ekstrak ZIP ke document root domain.
5. Buat `.env` dari `.env.example` (isi DB + `encryption.key`).
6. Impor database via phpMyAdmin.
7. Atur permission `writable/` & `uploads/`.
8. Bersihkan cache, lalu uji.

### 9.1 Prasyarat

- PHP **8.1+** (disarankan 8.3), ekstensi: `intl`, `mbstring`, `mysqli`, `curl`, `json`, `fileinfo`, `zip`.
- **SSL aktif** untuk `kemahasiswaan.polsri.ac.id` (Let's AutoSSL / AutoSSL cPanel).
- `mod_rewrite` aktif (umumnya sudah di cPanel).

### 9.2 Siapkan database (cPanel)

- cPanel → **MySQL® Databases**:
  1. *Create New Database* → mis. `kemahasiswaan`.
  2. *Add New User* → mis. `kmhadmin` + password kuat.
  3. *Add User To Database* → pilih user + DB → centang **ALL PRIVILEGES**.
- Catat tiga nilai (di cPanel otomatis berprefix akun, mis. `polsri_kemahasiswaan`, `polsri_kmhadmin`):
  - Nama database, Username, Password.

### 9.3 Unggah berkas

- cPanel → **File Manager** → masuk **document root domain**:
  - Domain utama: biasanya `public_html`.
  - Addon/subdomain: folder yang ditunjuk domain tsb.
- Pastikan **DocumentRoot = root proyek**: berkas `index.php`, `app/`, `vendor/`, `public/`, `uploads/`, `writable/`, dan `.htaccess` berada **langsung** di folder itu.
- Upload `kmh-hosting-*.zip` → klik kanan → **Extract** → hapus ZIP-nya.
- Alternatif untuk berkas besar (mis. FTP/SFTP): unggah **isi** ZIP (bukan foldernya), pertahankan struktur.

### 9.4 Buat `.env`

- Di File Manager aktifkan **Settings → Show Hidden Files (dotfiles)**.
- Duplikat `.env.example` → rename menjadi `.env`.
- Edit (Edit/Raw):
  - `CI_ENVIRONMENT = production` (sudah default di contoh).
  - `database.default.database / username / password` → isi dari langkah 9.2.
  - `encryption.key = ` → isi nilai hasil generate (lihat bawah).
  - `app.baseURL` sudah benar (`https://kemahasiswaan.polsri.ac.id/`).

Generate `encryption.key` (di mesin lokal, lalu salin hasilnya):

```bash
php spark key:generate
# contoh keluaran: hex2bin:1a2b3c...
```

> **Cookie & HTTPS**: `.env.example` memuat `cookie.secure = true` yang mensyaratkan
> HTTPS aktif. Bila SSL belum siap saat pengujian, komentari dulu baris tersebut.

### 9.5 Impor database

- cPanel → **phpMyAdmin** → pilih database dari 9.2 → tab **Import** → pilih `kmh-db-*.sql.gz` → **Go**.
- Bila melebihi batas unggah phpMyAdmin, gunakan cPanel **Terminal**:
  ```bash
  zcat kmh-db-YYYYMMDD-HHMM.sql.gz | mysql -u <user> -p <namadb>
  ```
- Dump sudah memuat semua migrasi terbaru, jadi **tidak perlu** `php spark migrate`.

### 9.6 Permission

- File Manager → centang `writable` → **Permissions** → `775` (centang *Recurse into subdirectories*); `uploads` (`755`), `public` (`755`).
- Atau lewat Terminal:
  ```bash
  chmod -R 775 writable uploads
  find writable -type d -exec chmod 775 {} \;
  chmod -R 755 app public vendor
  ```
- Pastikan `.env` **tidak** bisa diakses dari web: buka `https://kemahasiswaan.polsri.ac.id/.env` → harus **403/404**.

### 9.7 Bersihkan cache & uji

- Hapus isi `writable/cache/` (File Manager), atau bila ada Terminal: `php spark cache:clear`.
- Lanjut checklist verifikasi di [bagian 6](#6-verifikasi-pasca-deploy) (ganti `BASE` ke domain).
- Login admin → pastikan dashboard tampil, lalu buka `/admin/users`.

---

## 10. Checklist singkat (urutan rilis)

1. `npm run build:css` — CSS lokal terbaru.
2. `./tools/build-package.sh` — ZIP aplikasi.
3. `./tools/dump-db.sh` — dump database.
4. (Opsional) backup database/rilis lama di server.
5. Upload ZIP → extract di document root.
6. Buat `.env` (DB + encryption key).
7. Impor dump DB via phpMyAdmin.
8. Set permission `writable`/`uploads`.
9. Hapus cache.
10. Verifikasi: HTTPS, aset (`/public/css/tailwind.css`), login admin, uji role `wadir` diblokir dari `/admin/users`.

### Troubleshooting singkat

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| **500 Internal Server Error** | `Order allow,deny` di `.htaccess` (Apache 2.4 tanpa `mod_access_compat`) | Ganti blok `Order Allow,Deny / Deny from all` menjadi `Require all denied`; atau minta hosting aktifkan `mod_access_compat` |
| Tautan/aset 404 | DocumentRoot bukan root proyek | Pindahkan isi ke document root yang benar, atau arahkan domain ke root proyek |
| Redirect berulang HTTPS | Proxy/CDN di depan server | Set `app.forceGlobalSecureRequests = false` dan andalkan `.htaccess` |
| Login tidak "nyangkut" | `cookie.secure = true` padahal belum HTTPS | Pastikan SSL aktif, atau komentari `cookie.secure` sementara |
| Halaman putih & log kosong | `writable/` tidak bisa ditulis | Perbaiki permission (9.6) |
| CSS tidak ter-load | `public/css/*` tidak ikut terunggah | Pastikan `public/css/tailwind*.css` ada di server |

