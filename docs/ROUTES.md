# Daftar Rute Lengkap — Portal Layanan Kemahasiswaan Polsri

Sumber: `app/Config/Routes.php`.
Konfigurasi: `setAutoRoute(false)`, default controller `Home`, default method `index`, `translateURIDashes(false)`.

- `(:segment)` = satu segmen URI (tanpa `/`).
- `(:num)` = angka.
- `(:any)` = apa saja termasuk `/`.
- Kolom **Auth**: `Publik` = bebas; `Admin` = wajib login + role `admin`/`wadir` (filter `auth`).

---

## 1. Static Uploads (Controller `Assets`)

| Method | URI | Handler | Auth |
|---|---|---|---|
| GET | `uploads/(:segment)/(:any)` | `Assets::generic/$1/$2` | Publik |

---

## 2. Home / Berita / Pencarian

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `/` | `Home::index` | `home` | Publik |
| GET | `post/(:segment)` | `Home::show/$1` | `post.show` | Publik |
| GET | `search` | `Home::index` (pakai `?q=`) | `search` | Publik |
| GET | `berita` | `Home::index` | `berita.index` | Publik |
| GET | `berita/(:segment)` | `Home::show/$1` | `berita.show` | Publik |

---

## 3. Organisasi Mahasiswa (Publik)

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `organisasi` | `OrganisasiController::index` | `organisasi.index` | Publik |
| GET | `organisasi/(:segment)` | `OrganisasiController::show/$1` | `organisasi.show` | Publik |
| GET | `hmj` | `OrganisasiController::hmjIndex` | `hmj.index` | Publik |
| GET | `hmj/(:segment)` | `OrganisasiController::hmj/$1` | `hmj.show` | Publik |
| GET | `organisasi-mahasiswa` | redirect → `/organisasi` | `organisasi.legacy` | Publik |

> Rute organisasi/hmj memakai guard `class_exists`/`method_exists`; jika tidak tersedia, otomatis redirect ke `/` atau `/organisasi`.

---

## 4. Program & Layanan (Publik)

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `program` | `ProgramController::index` | `program.index` | Publik |
| GET | `program/(:segment)` | `ProgramController::show/$1` | `program.show` | Publik |
| GET | `beasiswa` | `Home::beasiswa` | `beasiswa.list` | Publik |
| GET | `kreativitas` | `Home::kreativitas` | `kreativitas.list` | Publik |
| GET | `pengabdian` | `Home::pengabdian` | `pengabdian.list` | Publik |
| GET | `umum` | `Home::umum` | `umum.list` | Publik |

---

## 5. Alumni

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `alumni` | `AlumniController::index` | `alumni.index` | Publik |
| GET | `alumni/(:segment)` | `AlumniController::show/$1` (jika ada) | `alumni.show` | Publik |

---

## 6. Halaman Opsional Publik (guard `method_exists`)

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `agenda` | `Home::agenda` (jika ada) | `agenda.list` | Publik |
| GET | `galeri` | `Home::galeri` (jika ada) | `galeri.list` | Publik |

---

## 7. Download (Publik)

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `download` | `DownloadsController::index` | `download.list` | Publik |
| GET | `download/file/(:segment)` | `DownloadsController::file/$1` | `download.file` | Publik |
| GET | `download/(:segment)` | `DownloadsController::show/$1` | `download.show` | Publik |
| GET | `dokumen` | redirect → `/download` | `dokumen.list` | Publik |

> Dipisah dari admin: publik `App\Controllers\DownloadsController`, admin `App\Controllers\Admin\DownloadController`.

---

## 8. Prestasi (Publik)

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `prestasi` | `Prestasi::index` | `prestasi.list` | Publik |
| GET | `prestasi/(:segment)` | `Prestasi::show/$1` | `prestasi.show` | Publik |

---

## 9. Tag / Category / Archive (Alias → Redirect)

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `tag/(:segment)` | redirect → `/?tag={slug}` | `tag` |
| GET | `category/(:segment)` | redirect → `/?category={slug}` | `category` |
| GET | `kategori/(:segment)` | redirect → `/?category={slug}` | `kategori.alias` |
| GET | `archive/(:segment)` | redirect → `/?archive={ym}` | `archive` |

---

## 10. Feed

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `rss.xml` | `FeedController::rss` | `feed.rss` | Publik |
| GET | `sitemap.xml` | `FeedController::sitemap` | `feed.sitemap` | Publik |

---

## 11. Autentikasi

| Method | URI | Handler | Nama | Auth |
|---|---|---|---|---|
| GET | `login` | `AuthController::login` | `auth.login` | Publik |
| POST | `login` | `AuthController::doLogin` | `auth.login.do` | Publik (CSRF) |
| GET | `logout` | `AuthController::logout` | `auth.logout` | Publik |

---

## 12. Admin Area

Semua rute di bawah ini berada di grup `admin` dengan:
- prefix URI `/admin`
- filter `auth`
- namespace `App\Controllers\Admin`

### 12.1 Dashboard & Settings

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/` | `Dashboard::index` | `admin.dashboard` |
| GET | `admin/settings` | `SettingsController::index` | `admin.settings.index` |
| POST | `admin/settings` | `SettingsController::update` | `admin.settings.update` |

### 12.2 Posts

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/posts` | `PostAdmin::index` | `admin.posts.index` |
| GET | `admin/posts/create` | `PostAdmin::create` | `admin.posts.create` |
| POST | `admin/posts` | `PostAdmin::store` | `admin.posts.store` |
| GET | `admin/posts/(:num)/edit` | `PostAdmin::edit/$1` | `admin.posts.edit` |
| POST | `admin/posts/(:num)/update` | `PostAdmin::update/$1` | `admin.posts.update` |
| DELETE | `admin/posts/(:num)` | `PostAdmin::delete/$1` | `admin.posts.destroy` |
| POST | `admin/posts/(:num)/delete` | `PostAdmin::delete/$1` | — |

### 12.3 Categories

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/categories` | `CategoryAdmin::index` | `admin.categories.index` |
| GET | `admin/categories/create` | `CategoryAdmin::create` | `admin.categories.create` |
| POST | `admin/categories` | `CategoryAdmin::store` | `admin.categories.store` |
| GET | `admin/categories/(:num)/edit` | `CategoryAdmin::edit/$1` | `admin.categories.edit` |
| POST | `admin/categories/(:num)` | `CategoryAdmin::update/$1` | `admin.categories.update` |
| DELETE | `admin/categories/(:num)` | `CategoryAdmin::delete/$1` | `admin.categories.destroy` |
| POST | `admin/categories/(:num)/delete` | `CategoryAdmin::delete/$1` | — |

### 12.4 Widgets

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/widgets` | `WidgetController::index` | `admin.widgets.index` |
| POST | `admin/widgets/save` | `WidgetController::save` | `admin.widgets.save` |

### 12.5 Menus

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/menus` | `MenuController::index` | `admin.menus.index` |
| POST | `admin/menus` | `MenuController::store` | `admin.menus.store` |
| POST | `admin/menus/(:num)` | `MenuController::update/$1` | `admin.menus.update` |
| DELETE | `admin/menus/(:num)` | `MenuController::delete/$1` | `admin.menus.destroy` |
| POST | `admin/menus/(:num)/delete` | `MenuController::delete/$1` | — |

### 12.6 Layanan berbasis `posts` (pola CRUD identik)

Berlaku untuk **beasiswa**, **kreativitas**, **pengabdian**, **umum**. Contoh `beasiswa`:

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/beasiswa` | `BeasiswaController::index` | `admin.beasiswa.index` |
| GET | `admin/beasiswa/create` | `BeasiswaController::create` | `admin.beasiswa.create` |
| POST | `admin/beasiswa` | `BeasiswaController::store` | `admin.beasiswa.store` |
| GET | `admin/beasiswa/(:num)/edit` | `BeasiswaController::edit/$1` | `admin.beasiswa.edit` |
| POST | `admin/beasiswa/(:num)/update` | `BeasiswaController::update/$1` | `admin.beasiswa.update` |
| DELETE | `admin/beasiswa/(:num)` | `BeasiswaController::delete/$1` | `admin.beasiswa.destroy` |
| POST | `admin/beasiswa/(:num)/delete` | `BeasiswaController::delete/$1` | — |

Ganti `beasiswa` dengan `kreativitas`, `pengabdian`, atau `umum` (controller: `KreativitasController`, `PengabdianController`, `UmumController`).

### 12.7 Events

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/events` | `EventsController::index` | `admin.events.index` |
| GET | `admin/events/create` | `EventsController::create` | `admin.events.create` |
| POST | `admin/events` | `EventsController::store` | `admin.events.store` |
| GET | `admin/events/(:num)/edit` | `EventsController::edit/$1` | `admin.events.edit` |
| POST | `admin/events/(:num)/update` | `EventsController::update/$1` | `admin.events.update` |
| DELETE | `admin/events/(:num)` | `EventsController::delete/$1` | `admin.events.destroy` |
| POST | `admin/events/(:num)/delete` | `EventsController::delete/$1` | — |

### 12.8 Organisasi

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/organisasi/` | `OrganisasiController::index` | `admin.organisasi.index` |
| GET | `admin/organisasi/create` | `OrganisasiController::create` | `admin.organisasi.create` |
| POST | `admin/organisasi/store` | `OrganisasiController::store` | `admin.organisasi.store` |
| GET | `admin/organisasi/(:num)/edit` | `OrganisasiController::edit/$1` | `admin.organisasi.edit` |
| POST | `admin/organisasi/(:num)/update` | `OrganisasiController::update/$1` | `admin.organisasi.update` |
| POST | `admin/organisasi/(:num)/delete` | `OrganisasiController::delete/$1` | `admin.organisasi.delete` |
| POST | `admin/organisasi/(:num)/toggle` | `OrganisasiController::toggle/$1` | `admin.organisasi.toggle` |

### 12.9 Organisasi Sections

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/organisasi/(:num)/sections/` | `OrganisasiSectionController::index/$1` | `admin.organisasi.sections.index` |
| GET | `admin/organisasi/(:num)/sections/create` | `OrganisasiSectionController::create/$1` | `admin.organisasi.sections.create` |
| POST | `admin/organisasi/(:num)/sections/store` | `OrganisasiSectionController::store/$1` | `admin.organisasi.sections.store` |
| GET | `admin/organisasi/(:num)/sections/(:num)/edit` | `OrganisasiSectionController::edit/$1/$2` | `admin.organisasi.sections.edit` |
| POST | `admin/organisasi/(:num)/sections/(:num)/update` | `OrganisasiSectionController::update/$1/$2` | `admin.organisasi.sections.update` |
| POST | `admin/organisasi/(:num)/sections/(:num)/delete` | `OrganisasiSectionController::delete/$1/$2` | `admin.organisasi.sections.delete` |
| POST | `admin/organisasi/(:num)/sections/(:num)/toggle` | `OrganisasiSectionController::toggle/$1/$2` | `admin.organisasi.sections.toggle` |

### 12.10 Downloads (Admin)

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/downloads/` | `DownloadController::index` | `admin.downloads.index` |
| GET | `admin/downloads/create` | `DownloadController::create` | `admin.downloads.create` |
| POST | `admin/downloads/store` | `DownloadController::store` | `admin.downloads.store` |
| GET | `admin/downloads/(:num)/edit` | `DownloadController::edit/$1` | `admin.downloads.edit` |
| POST | `admin/downloads/(:num)/update` | `DownloadController::update/$1` | `admin.downloads.update` |
| POST | `admin/downloads/(:num)/delete` | `DownloadController::delete/$1` | `admin.downloads.delete` |
| POST | `admin/downloads/(:num)/toggle` | `DownloadController::toggle/$1` | `admin.downloads.toggle` |

### 12.11 Manajemen User (Admin)

> Khusus role `admin` (filter tambahan `adminonly`). Role `wadir` ditolak → redirect `/admin`.

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/users/` | `UserController::index` | `admin.users.index` |
| GET | `admin/users/create` | `UserController::create` | `admin.users.create` |
| POST | `admin/users/store` | `UserController::store` | `admin.users.store` |
| GET | `admin/users/(:num)/edit` | `UserController::edit/$1` | `admin.users.edit` |
| POST | `admin/users/(:num)/update` | `UserController::update/$1` | `admin.users.update` |
| POST | `admin/users/(:num)/delete` | `UserController::delete/$1` | `admin.users.delete` |

> Modul **Banners** telah dihapus (tidak lagi terdaftar di menu maupun dipakai halaman publik — beranda memakai **Carousel**). Tabel `banners` tetap dipertahankan agar tidak ada data yang hilang.

### 12.12 Galeri

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/galeri` | `GaleriController::index` | `admin.galeri.index` |
| GET | `admin/galeri/create` | `GaleriController::create` | `admin.galeri.create` |
| POST | `admin/galeri` | `GaleriController::store` | `admin.galeri.store` |
| GET | `admin/galeri/(:num)/edit` | `GaleriController::edit/$1` | `admin.galeri.edit` |
| POST | `admin/galeri/(:num)/update` | `GaleriController::update/$1` | `admin.galeri.update` |
| DELETE | `admin/galeri/(:num)` | `GaleriController::delete/$1` | `admin.galeri.destroy` |
| POST | `admin/galeri/(:num)/delete` | `GaleriController::delete/$1` | — |

### 12.13 Carousel

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/carousel` | `CarouselController::index` | `admin.carousel.index` |
| GET | `admin/carousel/create` | `CarouselController::create` | `admin.carousel.create` |
| POST | `admin/carousel/store` | `CarouselController::store` | `admin.carousel.store` |
| GET | `admin/carousel/edit/(:num)` | `CarouselController::edit/$1` | `admin.carousel.edit` |
| POST | `admin/carousel/update/(:num)` | `CarouselController::update/$1` | `admin.carousel.update` |
| POST | `admin/carousel/toggle/(:num)` | `CarouselController::toggle/$1` | `admin.carousel.toggle` |
| POST | `admin/carousel/delete/(:num)` | `CarouselController::delete/$1` | `admin.carousel.delete` |

### 12.14 Prestasi (Admin)

| Method | URI | Handler | Nama |
|---|---|---|---|
| GET | `admin/prestasi` | `PrestasiController::index` | `admin.prestasi.index` |
| GET | `admin/prestasi/create` | `PrestasiController::create` | `admin.prestasi.create` |
| POST | `admin/prestasi/store` | `PrestasiController::store` | `admin.prestasi.store` |
| GET | `admin/prestasi/edit/(:num)` | `PrestasiController::edit/$1` | `admin.prestasi.edit` |
| POST | `admin/prestasi/update/(:num)` | `PrestasiController::update/$1` | `admin.prestasi.update` |
| POST | `admin/prestasi/delete/(:num)` | `PrestasiController::delete/$1` | `admin.prestasi.delete` |
| POST | `admin/prestasi/toggle/(:num)` | `PrestasiController::toggle/$1` | `admin.prestasi.toggle` |

---

## 13. Lain-lain

- **404 Override**: `set404Override` menampilkan view `errors/html/error_404_custom`.
- **System routes**: di akhir file, `Routes.php` milik `SYSTEMPATH` dan `APPPATH/Config/{ENVIRONMENT}/Routes.php` ikut dimuat jika ada.
