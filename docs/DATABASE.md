# Skema Database & ERD — Portal Layanan Kemahasiswaan Polsri

Sumber kebenaran skema: `app/Database/Migrations/*.php`.
Database: MySQL (InnoDB), charset `utf8mb4`.

---

## 1. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o{ posts : "user_id (logis)"
    categories ||--o{ posts : "category_id (logis)"
    posts ||--o{ post_tags : "post_id (FK CASCADE)"
    tags ||--o{ post_tags : "tag_id (FK CASCADE)"
    organizations ||--o{ organization_sections : "organization_id (FK CASCADE)"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role
        datetime created_at
        datetime updated_at
    }
    categories {
        int id PK
        varchar name
        varchar slug UK
        datetime created_at
        datetime updated_at
    }
    posts {
        int id PK
        int user_id
        int category_id
        varchar title
        varchar slug UK
        text excerpt
        mediumtext content
        varchar cover_image
        tinyint is_published
        datetime published_at
        tinyint is_featured
        int headline_order
        int views
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }
    tags {
        int id PK
        varchar name
        varchar slug UK
        datetime created_at
        datetime updated_at
    }
    post_tags {
        int post_id PK,FK
        int tag_id PK,FK
    }
    events {
        int id PK
        varchar title
        varchar slug UK
        varchar location
        datetime starts_at
        datetime ends_at
        text summary
        datetime created_at
        datetime updated_at
    }
    menus {
        int id PK
        int parent_id
        varchar title
        varchar url
        varchar slug
        int order_no
        enum location
        datetime created_at
        datetime updated_at
    }
    settings {
        int id PK
        varchar key UK
        text value
        datetime created_at
        datetime updated_at
    }
    galleries {
        int id PK
        varchar title
        varchar slug UK
        text caption
        varchar image_path
        tinyint is_published
        datetime created_at
        datetime updated_at
    }
    downloads {
        int id PK
        varchar title
        varchar slug UK
        text description
        varchar file_name
        varchar file_path
        varchar mime
        int size
        tinyint is_published
        datetime created_at
        datetime updated_at
    }
    prestasi {
        int id PK
        varchar title
        varchar slug UK
        text excerpt
        longtext content
        varchar category
        date event_date
        varchar level
        varchar medal
        varchar cover_image
        int sort_order
        tinyint is_active
        datetime published_at
        datetime created_at
        datetime updated_at
    }
    carousel_images {
        int id PK
        varchar title
        varchar image
        varchar link
        int sort_order
        tinyint is_active
        datetime created_at
        datetime updated_at
    }
    organizations {
        int id PK
        varchar type
        varchar name
        varchar slug UK
        text description
        text vision
        text mission
        varchar instagram
        varchar website
        varchar logo
        int sort_order
        tinyint is_active
        datetime created_at
        datetime updated_at
    }
    organization_sections {
        int id PK
        int organization_id FK
        varchar title
        varchar slug UK
        longtext content
        int sort_order
        tinyint is_active
        datetime created_at
        datetime updated_at
    }
    banners {
        int id PK
        varchar title
        text caption
        varchar image
        varchar url
        tinyint is_active
        int sort_order
        datetime published_at
        datetime created_at
        datetime updated_at
    }
```

> Garis putus (logis) = relasi tanpa FOREIGN KEY di DB, hanya di level aplikasi.

---

## 2. Detail Tabel

### 2.1 `users`
Dibuat oleh `2025-11-08-081946_CreateUsers.php` (enum diselaraskan oleh `2026-10-09-000001_AlterUsersRoleEnum.php`).

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED PK AI | |
| name | VARCHAR(120) | |
| email | VARCHAR(190) UNIQUE | login |
| password | VARCHAR(255) | bcrypt (di-hash `UserModel`) |
| role | ENUM('admin','wadir','mahasiswa') | default `admin` |
| created_at / updated_at | DATETIME | |

### 2.2 `categories`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED PK AI | |
| name | VARCHAR(120) | |
| slug | VARCHAR(140) UNIQUE | |
| created_at / updated_at | DATETIME | |

Kategori yang dipakai kode: `beasiswa`, `kreativitas`, `pengabdian`, `umum` (dan lain-lain).

### 2.3 `posts`
Tabel inti artikel. Dibuat `2025-11-08-081948_CreatePosts.php`, diperluas `AlterPosts_Featured_Schedule_Views` dan `AddSoftDeleteToPosts`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED PK AI | |
| user_id | INT UNSIGNED | penulis (tanpa FK) |
| category_id | INT UNSIGNED NULL | kategori (tanpa FK, nullable) |
| title | VARCHAR(200) | |
| slug | VARCHAR(220) UNIQUE | |
| excerpt | TEXT NULL | ringkasan |
| content | MEDIUMTEXT | isi HTML |
| cover_image | VARCHAR(255) NULL | `uploads/posts/...` |
| is_published | TINYINT(1) default 1 | |
| published_at | DATETIME NULL | jadwal tayang; NULL = langsung tayang |
| is_featured | TINYINT(1) default 0 | headline |
| headline_order | INT default 0 | urutan headline |
| views | INT default 0 | counter |
| created_at / updated_at | DATETIME | |
| deleted_at | DATETIME NULL | **soft delete** |

Aturan tayang publik: `is_published = 1 AND (published_at IS NULL OR published_at <= now) AND deleted_at IS NULL`.

### 2.4 `tags` & `post_tags`
- `tags`: id, name VARCHAR(120), slug VARCHAR(140) UNIQUE, timestamps.
- `post_tags`: `post_id` + `tag_id` (PK gabungan), FK ke `posts.id` dan `tags.id` (ON DELETE CASCADE).

### 2.5 `events` (agenda)
id, title VARCHAR(200), slug VARCHAR(220) UNIQUE, location VARCHAR(200) NULL, starts_at DATETIME, ends_at DATETIME NULL, summary TEXT NULL, timestamps.

### 2.6 `menus`
id, parent_id INT NULL (self-reference untuk submenu), title VARCHAR(120), url VARCHAR(255) NULL, slug VARCHAR(150) NULL, order_no INT default 0, location ENUM('header','footer') default `header`, timestamps.

### 2.7 `settings`
id, key VARCHAR(120) UNIQUE, value TEXT NULL (JSON), timestamps.
Digunakan untuk: `site_name`, `site_tagline`, `contact_email`, `social_media`, `meta`, `maintenance_mode`, `widgets`.

### 2.8 `galleries`
id, title VARCHAR(200), slug VARCHAR(220) UNIQUE, caption TEXT NULL, image_path VARCHAR(255) (`uploads/galeri/...`), is_published TINYINT default 1, timestamps.

### 2.9 `downloads`
id, title VARCHAR(200), slug VARCHAR(220) UNIQUE, description TEXT NULL, file_name VARCHAR(255), file_path VARCHAR(255) (relatif terhadap `WRITEPATH`), mime VARCHAR(100), size INT default 0, is_published TINYINT default 1, timestamps.

### 2.10 `prestasi`
id, title VARCHAR(150), slug VARCHAR(180) UNIQUE, excerpt TEXT NULL, content LONGTEXT NULL, category VARCHAR(80) NULL, event_date DATE NULL, level VARCHAR(60) NULL, medal VARCHAR(60) NULL, cover_image VARCHAR(255) NULL, sort_order INT default 0, is_published TINYINT default 1, published_at DATETIME NULL, timestamps.

### 2.11 `carousel_images`
id, title VARCHAR(150) NULL, image VARCHAR(255), link VARCHAR(255) NULL, sort_order INT default 0, is_active TINYINT default 1, timestamps.

### 2.12 `organizations`
id, type VARCHAR(30) default `UKM` (MPM/BEM/UKM/HMJ/...), name VARCHAR(120), slug VARCHAR(140) UNIQUE, description TEXT NULL, vision TEXT NULL, mission TEXT NULL, instagram VARCHAR(120) NULL, website VARCHAR(200) NULL, logo VARCHAR(255) NULL, sort_order INT default 0, is_active TINYINT default 1, timestamps.

### 2.13 `organization_sections`
id, organization_id INT UNSIGNED (FK → `organizations.id`, CASCADE), title VARCHAR(160), slug VARCHAR(180) UNIQUE, content LONGTEXT NULL, sort_order INT default 0, is_active TINYINT default 1, timestamps.

### 2.14 `banners`
Ditambahkan `2026-10-09-000002_CreateBanners.php` (sebelumnya dibuat manual di server).

> **Catatan:** modul admin **Banners** telah dihapus (beranda memakai `carousel_images`). Tabel `banners` sengaja dipertahankan agar tidak ada data yang hilang; tabel ini masih dipindai oleh perintah `judol:scan`.

id, title VARCHAR(200) NULL, caption TEXT NULL, image VARCHAR(255) NULL, url VARCHAR(255) NULL, is_active TINYINT default 1, sort_order INT default 0, published_at DATETIME NULL, timestamps.

---

## 3. Catatan Desain

1. **Foreign key minim.** Hanya `post_tags` dan `organization_sections` yang punya FK. `posts.user_id` dan `posts.category_id` hanya relasi logis (tidak ada constraint), sehingga integritas dijaga di level aplikasi.
2. **Soft delete hanya di `posts`.** Tabel lain memakai hard delete.
3. **Timestamps** di-generate CI4 Model (`useTimestamps = true`).
4. **ENUM role** wajib `admin/wadir/mahasiswa`; migrasi awal sempat salah (`admin/author`) dan sudah diperbaiki + ada migrasi ALTER untuk DB lama.
5. **Migrasi `galleries` duplikat** (`2025-11-08-CreateGalleries.php`, class `CreateGalleries2`) sudah **dihapus** pada 2026-10-09 karena isinya kosong/tidak terpakai. File aktif hanya `2025-11-08-000001_CreateGalleries.php`. Bila file duplikat pernah tercatat di tabel `migrations`, `spark migrate:rollback` tetap aman (entri tanpa file akan dilewati dengan peringatan).
6. Kolom `key` pada tabel `settings` adalah reserved word MySQL — ditulis sebagai `key` di migrasi (MySQL mengizinkan bila tidak di-escape di konteks tertentu) dan diakses lewat query builder CI4.
