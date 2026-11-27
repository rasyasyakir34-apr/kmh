# Modul Home & Strategi Cache

File utama: `app/Controllers/Home.php` (±843 baris).
Tujuan: menjadi halaman beranda **dan** pusat daftar/pencarian artikel, sekaligus halaman layanan (beasiswa/kreativitas/pengabdian/umum), galeri, dan agenda.

---

## 1. Tanggung Jawab `Home`

| Method | Route | Fungsi |
|---|---|---|
| `index()` | `GET /`, `/search`, `/berita` | Beranda + daftar artikel + filter/pencarian/paginasi |
| `show($slug)` | `post/{slug}`, `berita/{slug}` | Detail artikel + hit counter + recent posts |
| `beasiswa()` | `/beasiswa` | Daftar artikel kategori `beasiswa` |
| `kreativitas()` | `/kreativitas` | Daftar artikel kategori `kreativitas` |
| `pengabdian()` | `/pengabdian` | Daftar artikel kategori `pengabdian` |
| `umum()` | `/umum` | Daftar artikel kategori `umum` |
| `galeri()` | `/galeri` | Daftar galeri foto (60 item) |
| `agenda()` | `/agenda` | Daftar event (100 item) |

---

## 2. Aturan Kelayakan Tayang Artikel

Artikel dianggap tayang bila:

```
is_published = 1
AND (published_at IS NULL OR published_at <= NOW)   -- jadwal tayang
AND deleted_at IS NULL                              -- soft delete (otomatis via PostModel)
```

Implementasi:
- Filter `is_published` + `published_at` ditulis eksplisit di query builder.
- Filter `deleted_at IS NULL` ditambahkan otomatis oleh `PostModel` karena `useSoftDeletes = true`.
- Query **raw SQL** (arsip) menambahkan `deleted_at IS NULL` manual.

---

## 3. Konstanta

| Konstanta | Nilai | Arti |
|---|---|---|
| `PER_PAGE` | 9 | artikel per halaman |
| `SIDEBAR_UPLOAD` | 6 | jumlah upload di sidebar |
| `PAGER_GROUP` | `default` | grup pager |
| `TZ` | `Asia/Jakarta` | zona waktu |

### TTL cache (detik)

| Konstanta | TTL | Dipakai untuk |
|---|---|---|
| `TTL_PAGE` | 300 | shell beranda |
| `TTL_FEATURED` | 300 | artikel unggulan |
| `TTL_SIDEBAR` | 300 | upload & kategori sidebar |
| `TTL_STATS` | 60 | statistik header |
| `TTL_CAROUSEL` | 300 | carousel |
| `TTL_CAT_INDEX` | 300 | indeks slug kategori |
| `TTL_ARCHIVES` | 300 | arsip bulanan |
| `TTL_EVENTS` | 180 | event/agenda + galeri |
| `TTL_DOWNLOADS` | 300 | dokumen |

TTL hero slides khusus **60 detik** (ditulis literal di `getHeroSlidesCached`).

---

## 4. Pola "Shell Cache"

Masalah: jika seluruh halaman di-cache, objek **pager** ikut ter-cache dan pagination menjadi salah pada halaman ke-2, dst.

Solusi yang dipakai:
1. **Shell** = semua bagian berat yang **tidak bergantung nomor halaman** (carousel, featured, sidebar, arsip, event, dokumen, galeri, hero, statistik, kategori). Disimpan per kombinasi `q` + `category` + `sort` + `archive`.
2. **Artikel + pager** selalu dihitung **live** setiap request dengan `paginate()`.

```php
$shellKey = safeCacheKey('homepolsri_shell_v2', [
    'q' => $q, 'cat' => $catSlug, 'sort' => $sort, 'archive' => $archiveQ,
]);
$shell = $cache->get($shellKey);
if ($shell === null) {
    // ... bangun semua bagian berat ...
    $cache->save($shellKey, $shell, self::TTL_PAGE);
}

// SELALU live:
$posts = $this->basePostsBuilder(...)->orderBy(...)->paginate(self::PER_PAGE, self::PAGER_GROUP);
```

### Kunci cache

`safeCacheKey()` membuat kunci deterministik & aman:

```php
$raw = $base . '|' . json_encode($parts);
return $base . '_' . substr(sha1($raw), 0, 24);
```

Daftar kunci yang dipakai:

| Kunci (base) | Isi |
|---|---|
| `homepolsri_shell_v2` | shell (q/cat/sort/archive) |
| `home_carousel_v2` | slide carousel aktif |
| `home_featured_v2` | 3 artikel unggulan |
| `cat_index_v2` | peta slug→id kategori |
| `sidebar_uploads_v2` | upload terbaru (bercover) |
| `sidebar_categories_v2` | daftar kategori |
| `sidebar_archives_v2` | arsip bulanan (raw SQL) |
| `home_events_v2` | agenda upcoming/ongoing |
| `home_hero_slides_v2` | 5 slide hero (post + event) |
| `home_downloads_v2` | dokumen publik |
| `header_stats_v2` | total artikel & kategori |
| `home_galleries_v2` | 6 galeri terbaru |

---

## 5. Alur `index()` secara rinci

1. **Sanitasi input**: `q`, `category`, `sort`, `archive` (strip_tags + whitelist sort `latest|popular|featured`).
2. **Parse arsip** `YYYY-MM` → rentang `[start, end)` (validasi regex ketat).
3. **Ambil shell dari cache**; bila kosong:
   - carousel aktif, featured, indeks kategori (validasi slug kategori),
   - sidebar uploads & categories, arsip (raw SQL + `deleted_at IS NULL`),
   - event, hero slides, dokumen, galeri, statistik,
   - simpan shell.
4. **Pagination live**: `basePostsBuilder()` (filter publish + jadwal + q + kategori + arsip) dengan urutan sesuai `sort`, lalu `->paginate(PER_PAGE)`.
5. Render view `public/home_polsri` (data shell + `posts` + pager).

### `basePostsBuilder()`
Query dasar yang dipakai untuk latest/popular/featured **dan** pagination:
- join `categories` (left) & `users` (left),
- `posts.is_published = 1` + jadwal tayang,
- pencarian `LIKE` pada title/excerpt/content,
- filter kategori (slug),
- filter arsip (rentang tanggal).

---

## 6. Detail Artikel (`show()`)

- Ambil artikel published by slug **atau** id (angka).
- Tidak ditemukan → `PageNotFoundException` (404 custom).
- **Hit counter per sesi**: kunci `viewed_{id}`; jika belum ada di sesi → `PostModel::increaseViews()` (atomik `COALESCE(views,0)+1`) lalu set sesi.
- Ambil 6 artikel terbaru untuk "recent".
- Render `public/post` + breadcrumb.

---

## 7. Halaman Layanan (`beasiswa`/`kreativitas`/`pengabdian`/`umum`)

Pola identik:
1. Cari kategori berdasarkan slug (`beasiswa`, `kreativitas`, `pengabdian`, `umum`).
2. Ambil maksimum 30 artikel published pada kategori tsb, terbaru dulu.
3. Jika kategori tidak ada → daftar kosong (tidak error).
4. Render `public/{slug}`.

> Konten ini berasal dari tabel `posts` (bukan tabel terpisah), sehingga dikelola lewat `BeasiswaController`, `KreativitasController`, `PengabdianController`, `UmumController` di admin.

---

## 8. Invalidasi Cache oleh Admin

Controller admin memanggil `flushCaches()` setelah mutasi, contoh di `BeasiswaController`:

```php
$cache = cache();
if (method_exists($cache, 'deleteMatching')) {
    $cache->deleteMatching('homepolsri_shell_v2*');
    $cache->deleteMatching('home_*');
    // ...
}
```

> **Catatan:** FileHandler mendukung `deleteMatching`. Jika handler diganti (mis. Redis), pastikan `deleteMatching` tetap tersedia atau fallback `$cache->clean()`.

---

## 9. Catatan Perbaikan

- Query arsip kini menyertakan `deleted_at IS NULL` agar artikel soft-deleted tidak muncul di arsip.
- Filter `deleted_at` pada query builder model sudah otomatis karena soft delete aktif.
- Hero slides TTL 60 detik sengaja pendek agar konten baru cepat tampil.
