# Arsitektur Aplikasi — Portal Layanan Kemahasiswaan Polsri

Dokumen ini menjelaskan arsitektur teknis aplikasi **Portal Layanan Kemahasiswaan Politeknik Negeri Sriwijaya** (kode proyek `kmh`).

---

## 1. Ringkasan

| Aspek | Nilai |
|---|---|
| Framework | CodeIgniter 4 (PHP ^8.1) |
| Driver DB | MySQLi |
| UI | Tailwind CSS (build lokal: `public/css/`) + Chart.js & Swiper (CDN) |
| Web server | Apache (cPanel), `mod_rewrite` |
| Front controller | `index.php` di **root proyek** (bukan `public/`) |
| Environment | `.env` (`CI_ENVIRONMENT`, baseURL, DB, encryption, session) |
| Cache | FileHandler (`writable/cache`) |
| Session | FileHandler (`writable/session`) |
| Bahasa | Indonesia |

Aplikasi terdiri dari dua sisi:

1. **Publik** — beranda, berita/artikel, organisasi, HMJ, program, beasiswa/kreativitas/pengabdian/umum, alumni, prestasi, galeri, agenda, download dokumen, RSS, sitemap.
2. **Admin** (`/admin`, butuh login) — CRUD artikel & kategori, layanan, event, organisasi + section, download, carousel, galeri, prestasi, menu, widget, pengaturan situs, dan manajemen user.

---

## 2. Alur Request

```
Browser
  │
  ▼
.htaccess (root)
  ├─ tolak akses ke app/ system/ vendor/ writable/ tests/ docs/
  ├─ tolak eksekusi PHP di uploads/ assets/ dll
  ├─ force HTTPS (301)
  └─ route semua request yang bukan file/dir ke index.php
        │
        ▼
   index.php  ──►  Spark/Boot (app/Config/Boot/*)
        │
        ▼
   CodeIgniter Router  (app/Config/Routes.php)
        │  - setAutoRoute(false) → hanya route eksplisit
        │  - grup /admin dilindungi filter "auth"
        ▼
   Filters (app/Config/Filters.php)
        │  - global: csrf, invalidchars (before); secureheaders (after)
        │  - route /admin: auth (App\Filters\AuthFilter)
        ▼
   Controller  (app/Controllers/... atau app/Controllers/Admin/...)
        │  - BaseController memuat helper: url, form, asset
        ▼
   Model  (app/Models/...)  ──►  MySQL
        │
        ▼
   View  (app/Views/...)  ──►  HTML + Tailwind (public/css/tailwind.css, tailwind-app.css)
```

---

## 3. Struktur Direktori (bagian penting)

```
kmh/
├── index.php                 # Front controller (root = webroot)
├── .htaccess                 # Hardening + front controller rewrite
├── .env / .env.example       # Konfigurasi lingkungan
├── spark                     # CLI CodeIgniter (jangan diakses via web)
├── preload.php               # OPCache preload (jangan diakses via web)
├── tailwind.public.config.js # Konfigurasi Tailwind situs publik
├── tailwind.app.config.js    # Konfigurasi Tailwind admin/auth
├── package.json              # Dependensi build CSS (Tailwind + plugin)
├── app/
│   ├── Config/               # App, Database, Routes, Filters, Cache, Paths, ...
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Home.php           # Beranda, berita, search, layanan, galeri, agenda
│   │   ├── OrganisasiController.php
│   │   ├── Prestasi.php
│   │   ├── ProgramController.php
│   │   ├── AlumniController.php
│   │   ├── DownloadsController.php
│   │   ├── FeedController.php # RSS + Sitemap
│   │   ├── Assets.php         # Serve file /uploads/*
│   │   ├── AuthController.php # Login/logout
│   │   ├── Download.php       # (legacy, kosong)
│   │   └── Admin/             # Semua controller area admin
│   ├── Database/Migrations/   # Definisi skema (17+ file)
│   ├── Filters/AuthFilter.php # Proteksi area admin (role admin/wadir)
│   ├── Helpers/asset_helper.php
│   ├── Models/                # 13 model
│   └── Views/                 # 74 view (layout, public, admin, ...)
├── uploads/                   # File upload runtime (dibuat oleh admin)
├── public/                    # Aset statis (css hasil build Tailwind, img, js, uploads salinan)
├── writable/                  # cache, session, logs, quarantine (TIDAK boleh diakses web)
└── vendor/                    # Composer dependencies
```

> **Catatan webroot:** Karena `index.php` ada di root dan `FCPATH` menunjuk ke root, seluruh direktori proyek berada di bawah webroot. Keamanan bergantung pada `.htaccess` root yang memblokir `app/`, `system/`, `vendor/`, `writable/`, `tests/`, `docs/`, file sensitif (`.env`, `composer.php`, dll), serta phpMyAdmin.
>
> Folder `tools/` dan `public/phpmyadmin` tetap diblokir dari web oleh `.htaccess`. Kini `tools/` dipakai untuk perkakas build (Node lokal, `build-css.sh`, `optimize-images.js`) dan di-ignore git; `public/phpmyadmin` (salinan bersarang) sudah dihapus pada 2026-10-09.

---

## 4. Lapisan Aplikasi

### 4.1 Routing
- Didefinisikan seluruhnya di `app/Config/Routes.php`.
- `setAutoRoute(false)` — tidak ada auto-routing; setiap URL harus punya deklarasi.
- Banyak route memakai guard `class_exists()` / `method_exists()` untuk kompatibilitas (fallback redirect bila controller/method tidak ada).
- Nama route (`as`) dipakai di view via `route_to()`.

Daftar rute lengkap ada di [`ROUTES.md`](./ROUTES.md).

### 4.2 Filter
`app/Config/Filters.php`:
- `before`: `csrf` (kecuali `api/*`), `invalidchars`.
- `after`: `secureheaders`.
- Alias `auth` → `App\Filters\AuthFilter` untuk grup `/admin`.
- Alias `adminonly` → `App\Filters\AdminOnlyFilter` (khusus role `admin`; dipakai Manajemen User).

`AuthFilter`:
- Wajib sesi `user` ada, jika tidak → redirect `/login`.
- Role yang diizinkan: **`admin`**, **`wadir`** (`ADMIN_ROLES`).
- Role lain → `session()->destroy()` lalu redirect `/login`.
- Menambah header `X-Frame-Options`, `X-Content-Type-Options` (setelah request).

### 4.3 Controller
- Semua mewarisi `BaseController` (memuat helper `url`, `form`, `asset`).
- Controller admin berada di namespace `App\Controllers\Admin`.
- Pola CRUD admin: `index/create/store/edit/update/delete` + kadang `toggle`/`reorder`.

### 4.4 Model
- 13 model, semuanya `CodeIgniter\Model` dengan `returnType = 'array'` (sebagian).
- `PostModel` mengaktifkan **soft delete** (`deleted_at`).
- `UserModel` meng-hash password otomatis (`beforeInsert`/`beforeUpdate`, bcrypt cost 12).
- `CategoryModel` & `GalleryModel` punya pembuat slug unik.

### 4.5 View
- `app/Views/layout/main.php` — layout publik.
- `app/Views/layout/admin.php` — layout admin (sidebar, topbar).
- View publik di `public/`, `organisasi/`, `program/`, `download/`, `feed/`, `auth/`.
- View admin di `admin/<modul>/`.
- Aset di-resolve helper `asset_url()`.

---

## 5. Autentikasi & Otorisasi

```
GET  /login        → AuthController::login     (form)
POST /login        → AuthController::doLogin   (verifikasi)
GET  /logout       → AuthController::logout
```

Proses login (`AuthController::doLogin`):
1. Validasi email & password tidak kosong.
2. Ambil user by email (`UserModel`).
3. `password_verify()` (bcrypt). Gagal → `sleep(1)` + redirect dengan error.
4. Cek `role` ∈ `['admin','mahasiswa','wadir']`.
5. Simpan array `user` di session, `session()->regenerate()`.
6. Redirect ke `/admin`.

> **Penting:** role yang boleh mengakses area admin hanya `admin` dan `wadir`. Role `mahasiswa` dapat login tetapi ditolak `AuthFilter`.

Struktur sesi: `session()->get('user')` → `['id','name','email','role']`.

---

## 6. Aset & Upload

### 6.1 Helper `asset_url()`
`app/Helpers/asset_helper.php` mencari file di dua lokasi:
1. `FCPATH/<path>` (root, mis. `uploads/carousel/x.jpg`)
2. `FCPATH/public/<path>` (subfolder `public/`)

Jika hanya ada di `public/`, URL diberi prefix `public/`. Ini untuk mendukung dua skenario webroot.

### 6.2 Penyajian file upload
Route `uploads/*` → `App\Controllers\Assets`:
- `GET /uploads/{folder}/{file}` → `Assets::generic`
- Menggunakan `basename()` (anti path traversal), `mime_content_type()`, dan header `Cache-Control: public, max-age=604800`.

### 6.3 Lokasi penyimpanan
| Jenis | Lokasi fisik | Nilai path di DB |
|---|---|---|
| Cover artikel | `FCPATH/uploads/posts/` | `uploads/posts/...` |
| Beasiswa/Kreativitas/Pengabdian/Umum | `FCPATH/uploads/beasiswa/` | `uploads/beasiswa/...` |
| Carousel | `FCPATH/uploads/carousel/` | `uploads/carousel/...` |
| Galeri | `FCPATH/uploads/galeri/` | `uploads/galeri/...` |
| Prestasi | `FCPATH/uploads/prestasi/` | `uploads/prestasi/...` |
| Logo Organisasi | `FCPATH/uploads/organisasi/` | `uploads/organisasi/...` |
| Dokumen (download) | `WRITEPATH/uploads/downloads/` | `uploads/downloads/...` |

### 6.4 Validasi upload
Modul gambar memakai aturan CI4: `is_image`, `mime_in` (jpg/jpeg/png/webp), `max_size`. Modul dokumen (download) divalidasi berdasarkan **ekstensi nama berkas** yang diunggah (`pdf, doc, docx, xls, xlsx, ppt, pptx, zip`; maks 10 MB) — bukan rule `ext_in`, karena `ext_in` menebak ekstensi dari MIME hasil deteksi konten yang tidak andal untuk dokumen Office.

---

## 7. Caching

- Handler: FileHandler di `writable/cache` (`app/Config/Cache.php`).
- Modul Home memakai pola **shell cache** (lihat [`MODUL_HOME_CACHE.md`](./MODUL_HOME_CACHE.md)).
- Aksi mutasi admin memanggil `flushCaches()`/`deleteMatching()` untuk membatalkan cache terkait.
- TTL berkisar 60–300 detik; data paginasi artikel tidak di-cache.

---

## 8. Konfigurasi Lingkungan

`app/Config/App.php` (fallback) dan `.env` (override):

| Key | Deskripsi |
|---|---|
| `app.baseURL` | URL dasar situs |
| `CI_ENVIRONMENT` | `development` / `production` |
| `app.appTimezone` | `Asia/Jakarta` |
| `database.default.*` | Kredensial DB |
| `encryption.key` | Kunci enkripsi (`php spark key:generate`) |
| `session.*` | Driver & lokasi session |
| `logger.threshold` | Level log |

Contoh aman tersedia di `.env.example`. **Jangan commit `.env` asli** (lihat `.gitignore`).

---

## 9. Dependensi (Composer)

- `codeigniter4/framework`
- Dev: `phpunit/phpunit`, `fakerphp/faker`, dll (lihat `composer.json`).

Front-end: **Tailwind CSS dibangun lokal** (bukan Play CDN). Dua bundel di `public/css/`:

- `tailwind.css` — situs publik (`tailwind.public.config.js`; plugin *typography* + *forms*; `darkMode: 'class'`).
- `tailwind-app.css` — panel admin + halaman login (`tailwind.app.config.js`).

Chart.js & Swiper tetap dimuat dari CDN.

Bangun ulang setelah mengubah view/kelas Tailwind:

```bash
npm install            # sekali saja (butuh Node/npm)
./tools/build-css.sh   # atau: npm run build:css
```

Runtime **tidak** membutuhkan Node — cukup berkas hasil build di `public/css/` ikut ter-deploy.

Langkah rilis ke server (rsync, migrasi DB, verifikasi) ada di [`DEPLOY.md`](./DEPLOY.md) dan skrip [`tools/deploy-production.sh`](../tools/deploy-production.sh).

---

## 10. Catatan & Batasan

- `appTimezone` disetel `Asia/Jakarta`; namun beberapa data lama mungkin tersimpan dengan offset berbeda.
- Tidak ada auto-routing → menambah controller baru wajib menambah route.
- `app/Controllers/Download.php` dan `app/Controllers/Admin/FeedController.php` adalah file legacy/dead code.
- Tabel `banners` sebelumnya dibuat manual (kini ada migrasi resmi). Modul admin **Banners** sudah dihapus; tabel tetap dipertahankan.
- Tabel `users` sebelumnya tanpa PRIMARY KEY/UNIQUE dan berisi baris duplikat; kini dinormalkan lewat migrasi `2026-10-09-000005_FixUsersPrimaryKey.php`.
- `public/phpmyadmin` (bersarang) diblokir dari web oleh `.htaccess`.
