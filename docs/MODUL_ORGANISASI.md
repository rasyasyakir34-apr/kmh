# Modul Organisasi Mahasiswa

Modul ini mengelola data organisasi kemahasiswaan (MPM/BEM/UKM/HMJ) beserta sub-konten ("section") tiap organisasi, baik di sisi publik maupun admin.

---

## 1. Peta File

| Lapisan | File |
|---|---|
| Controller publik | `app/Controllers/OrganisasiController.php` |
| Controller admin | `app/Controllers/Admin/OrganisasiController.php` |
| Controller admin (section) | `app/Controllers/Admin/OrganisasiSectionController.php` |
| Model | `app/Models/OrganizationModel.php`, `app/Models/OrganizationSectionModel.php` |
| Tabel | `organizations`, `organization_sections` |
| View publik | `app/Views/organisasi/index.php`, `app/Views/organisasi/show.php` |
| View admin | `app/Views/admin/organisasi/*`, `app/Views/admin/organisasi_section/*` |
| Migrasi | `2026-02-02-000001_CreateOrganizations.php`, `2026-02-02-000002_CreateOrganizationSections.php` |

---

## 2. Skema Data

### `organizations`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED PK AI | |
| type | VARCHAR(30) default `UKM` | MPM/BEM/UKM/HMJ/dll |
| name | VARCHAR(120) | |
| slug | VARCHAR(140) UNIQUE | URL |
| description | TEXT NULL | |
| vision | TEXT NULL | |
| mission | TEXT NULL | |
| instagram | VARCHAR(120) NULL | |
| website | VARCHAR(200) NULL | |
| logo | VARCHAR(255) NULL | path file |
| sort_order | INT default 0 | |
| is_active | TINYINT(1) default 1 | |
| created_at / updated_at | DATETIME | |

### `organization_sections`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED PK AI | |
| organization_id | INT UNSIGNED FK | → `organizations.id` (CASCADE) |
| title | VARCHAR(160) | |
| slug | VARCHAR(180) UNIQUE | |
| content | LONGTEXT NULL | HTML |
| sort_order | INT default 0 | |
| is_active | TINYINT(1) default 1 | |
| created_at / updated_at | DATETIME | |

Relasi: **one-to-many** `organizations (1) → organization_sections (N)` dengan `ON DELETE CASCADE`.

---

## 3. Sisi Publik (`OrganisasiController`)

| Method | Route | Query | View |
|---|---|---|---|
| `index()` | `GET /organisasi` | semua organisasi `is_active=1`, urut `type, sort_order, name` | `organisasi/index` |
| `show($slug)` | `GET /organisasi/{slug}` | 1 organisasi aktif + section aktif | `organisasi/show` |
| `hmjIndex()` | `GET /hmj` | organisasi `type='HMJ'` & aktif | `organisasi/index` |
| `hmj($slug)` | `GET /hmj/{slug}` | 1 HMJ aktif + section aktif | `organisasi/show` |

Aturan section yang tampil: `organization_id = {id} AND is_active = 1`, urut `sort_order ASC, id ASC`.

Jika organisasi tidak ditemukan → `PageNotFoundException` (404 custom).

> `index()` dan `hmjIndex()` sengaja berbagi view `organisasi/index`, dan `show()`/`hmj()` berbagi `organisasi/show`.

---

## 4. Sisi Admin — Organisasi (`Admin\OrganisasiController`)

| Method | Route name | Aksi |
|---|---|---|
| `index()` | `admin.organisasi.index` | Daftar + pencarian `?q=` (name/type/slug) |
| `create()` | `admin.organisasi.create` | Form tambah |
| `store()` | `admin.organisasi.store` | Simpan |
| `edit($id)` | `admin.organisasi.edit` | Form edit |
| `update($id)` | `admin.organisasi.update` | Perbarui |
| `delete($id)` | `admin.organisasi.delete` | Hapus (hard delete) |
| `toggle($id)` | `admin.organisasi.toggle` | Aktif/nonaktif |

Detail penting:
- `store()`/`update()` memakai `helper('text')` dan `url_title()` untuk menghasilkan slug bila kosong.
- Validasi: `type` required ≤30, `name` required ≤120, `slug` required ≤140 + `is_unique[organizations.slug]` (saat update, kecualikan id sendiri).
- `sort_order` & `is_active` di-cast ke integer.
- `delete()` mewarisi FK `ON DELETE CASCADE`, sehingga **section ikut terhapus** (di level DB).

---

## 5. Sisi Admin — Section (`Admin\OrganisasiSectionController`)

`declare(strict_types=1)`. Mengelola sub-konten per organisasi.

| Method | Route | Keterangan |
|---|---|---|
| `index($orgId)` | `GET admin/organisasi/{orgId}/sections` | Daftar section |
| `create($orgId)` | `GET .../sections/create` | Form tambah |
| `store($orgId)` | `POST .../sections/store` | Simpan |
| `edit($orgId,$id)` | `GET .../sections/{id}/edit` | Form edit |
| `update($orgId,$id)` | `POST .../sections/{id}/update` | Perbarui |
| `delete($orgId,$id)` | `POST .../sections/{id}/delete` | Hapus |
| `toggle($orgId,$id)` | `POST .../sections/{id}/toggle` | Aktif/nonaktif |

Detail penting:
- `findOrg($orgId)` memastikan organisasi induk ada, jika tidak → `PageNotFoundException`.
- `makeSlug()` membuat slug unik via `url_title()` + suffix `-2`, `-3`, dst (mengabaikan id saat update).
- Setiap `edit/update/delete/toggle` memfilter `where('organization_id', $orgId)` → konsisten dengan induk dan mencegah akses lintas-organisasi.
- Validasi: `title` required ≤160; `content` permit_empty; `sort_order` integer; `is_active` in `[0,1]`.

---

## 6. Alur Data

```
Admin
  └─ /admin/organisasi            → CRUD organizations
       └─ /admin/organisasi/{id}/sections → CRUD organization_sections (child)

Publik
  ├─ /organisasi      → index (semua aktif)
  ├─ /organisasi/{slug} → show (org + sections aktif)
  ├─ /hmj             → index HMJ
  └─ /hmj/{slug}      → show HMJ + sections aktif
```

---

## 7. Catatan

- Hapus organisasi memicu cascade section (FK). Tidak ada soft delete pada modul ini.
- `is_active=0` menyembunyikan organisasi/section dari publik tanpa menghapusnya.
- View `organisasi/show` merender bagian profil (vision/mission), kontak (instagram/website), logo, dan daftar section.
- Tidak ada caching khusus untuk modul ini (query dijalankan langsung setiap request).
