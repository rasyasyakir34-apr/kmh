# Panduan Upload ke Hosting — untuk Pemula

Panduan ini ditulis langkah-demi-langkah untuk yang **belum pernah** upload web.
Ikuti berurutan dari atas ke bawah. Jangan lompat-lompat.

Target: situs tampil di **https://kemahasiswaan.polsri.ac.id/**

> Metode ini **tanpa SSH** — pakai **cPanel File Manager + phpMyAdmin** (cara paling umum
> di hosting Indonesia). Panduan teknis versi ringkas ada di [`DEPLOY.md`](./DEPLOY.md).

---

## 0. Yang harus Anda miliki (checklist)

Centang dulu sebelum mulai:

- [ ] **Akses cPanel** untuk domain `kemahasiswaan.polsri.ac.id`
      (URL cPanel, username, password). Biasanya dari penyedia hosting / IT kampus.
- [ ] **Domain sudah aktif** dan **SSL aktif** (gembok hijau / https).
- [ ] **2 file** yang akan diupload (sudah saya siapkan di folder `dist/`):
  - `kmh-hosting-YYYYMMDD-HHMM.zip` → aplikasi
  - `kmh-db-YYYYMMDD-HHMM.sql.gz` → database
- [ ] **File `.env` lokal** di komputer (untuk menyalin kunci `encryption.key`):
      `/Applications/MAMP/htdocs/kmh/.env`
- [ ] Koneksi internet yang stabil.

> Kalau Anda **tidak punya akses cPanel**, berikan kedua file di atas ke tim IT hosting
> dan minta mereka mengikuti panduan ini.

### Lokasi file di komputer Anda

Buka **Finder** → tekan **Cmd + Shift + G** → tempel:

```
/Applications/MAMP/htdocs/kmh/dist
```

Akan terlihat file `.zip` dan `.sql.gz`. **Catat nama file `kmh-hosting-...zip` Anda**
(contoh di bawah: `kmh-hosting-20261012-1520.zip`). Nama bisa berbeda sesuai tanggal.

> Bila nanti ada perubahan dan ingin membuat file baru lagi, jalankan di Terminal:
>
> ```bash
> cd /Applications/MAMP/htdocs/kmh
> ./tools/build-package.sh     # bikin ZIP aplikasi
> ./tools/dump-db.sh           # bikin dump database
> ```

---

## 1. Masuk ke cPanel

1. Buka browser (Chrome/Safari).
2. Ketik alamat cPanel. Pilihan umum:
   - `https://kemahasiswaan.polsri.ac.id/cpanel`, atau
   - `https://kemahasiswaan.polsri.ac.id:2083`, atau
   - link dari email hosting ("Login cPanel").
3. Masukkan **username** dan **password** cPanel → **Log In**.
4. Anda akan melihat halaman berisi banyak ikon (File Manager, MySQL Databases, dll).

> Sering kali cPanel bisa diubah ke Bahasa Indonesia lewat menu **Change Language**.
> Nama menu di bawah ini versi **Inggris** (standar cPanel).

---

## 2. Set versi PHP ke 8.1 atau lebih baru

Aplikasi ini butuh **PHP minimal 8.1** (disarankan **8.3**).

1. Cari menu **MultiPHP Manager** (kotak pencarian di atas, ketik "PHP").
2. Pada daftar domain, centang domain `kemahasiswaan.polsri.ac.id`.
3. Di kanan atas kotak pilih **PHP 8.1** atau **8.3**.
4. Klik **Apply**.
5. Tunggu hingga muncul tanda "success".

> Jika tidak ada menu MultiPHP Manager, kemungkinan versi PHP sudah dikelola server —
> lanjut saja, tapi pastikan servernya PHP 8.1+.

---

## 3. Pastikan SSL (HTTPS) aktif

1. Cari menu **SSL/TLS Status**.
2. Pastikan `kemahasiswaan.polsri.ac.id` berstatus **HTTPS** / ada centang hijau.
3. Jika belum, klik **Run AutoSSL** dan tunggu beberapa menit.
4. Buka `https://kemahasiswaan.polsri.ac.id/` di browser — harus muncul gembok (🔒).

> Kalau SSL belum aktif, situs bisa diakses lewat http tetapi tampilan/login bermasalah.
> Sebaiknya selesaikan SSL dulu.

---

## 4. Ketahui folder "document root" domain

Ini **folder utama** tempat berkas web diletakkan.

1. Cari menu **Domains** (ketik "domain" di pencarian).
2. Cari baris `kemahasiswaan.polsri.ac.id`, lihat kolom **Document Root**.
   - Untuk domain utama, biasanya: **`public_html`**.
   - Untuk subdomain/addon, bisa misal: `public_html/kemahasiswaan` atau folder lain.
3. **Catat** nilai Document Root ini.

> ⚠️ **Penting:** berkas `index.php`, `app/`, `vendor/`, `public/`, `uploads/`,
> `writable/`, dan `.htaccess` **harus berada langsung** di folder Document Root ini
> (bukan di dalam subfolder).

---

## 5. Buat database dan user-nya

1. Cari menu **MySQL® Databases**.
2. **Buat database** (bagian _Create New Database_):
   - Ketik nama, mis. `kemahasiswaan` → klik **Create Database**.
   - cPanel akan menambahkan awalan akun, mis. hasilnya **`polsri_kemahasiswaan`**.
     **Catat nama lengkap ini.**
3. **Buat user** (bagian _MySQL Users → Add New User_):
   - Username: mis. `kmhadmin` → hasilnya **`polsri_kmhadmin`** (catat).
   - Password: klik **Password Generator**, salin, **simpan** (catat).
   - Klik **Create User**.
4. **Hubungkan user ke database** (bagian _Add User To Database_):
   - Pilih user + database → klik **Add**.
   - Centang **ALL PRIVILEGES** → klik **Make Changes**.

Anda sekarang punya 3 nilai penting (contoh, milik Anda akan berbeda):

| Keterangan    | Contoh                 |
| ------------- | ---------------------- |
| Nama Database | `polsri_kemahasiswaan` |
| Nama User     | `polsri_kmhadmin`      |
| Password      | `SandiR4hasia!`        |

---

## 6. Upload dan ekstrak file aplikasi

1. Cari menu **File Manager** → klik.
2. Di panel kiri, **klik ganda** folder Document Root dari langkah 4
   (mis. **`public_html`**). Pastikan nama folder terlihat di address bar File Manager.
3. Klik tombol **Upload** (atas).
4. **Seret (drag)** file `kmh-hosting-YYYYMMDD-HHMM.zip` dari Finder ke jendela upload,
   atau klik **Select File**.
5. Tunggu sampai 100% → klik **Go Back to "..."**.
6. Kembali ke File Manager, **cari file `.zip`** yang baru diupload → **klik kanan** →
   **Extract** → klik **Extract File(s)** → tutup jendela.
7. **Hapus file `.zip`** di server (klik kanan → Delete) supaya tidak menumpuk.

Setelah ekstrak, di dalam `public_html` **harus** terlihat:

```
public_html/
├── app/
├── public/
├── vendor/
├── uploads/
├── writable/
├── index.php
├── .htaccess
└── .env.example
```

> Jika yang muncul malah folder bernama `kmh-hosting-...`, masuk ke folder itu, pilih
> semua isinya (Ctrl/Cmd + A), klik **Move**, dan pindahkan ke `public_html`.
> (ZIP yang saya buat sudah dibuat tanpa folder pembungkus, jadi normalnya langsung rapi.)

### Tampilkan berkas tersembunyi (penting!)

Berkas berawalan titik (`.htaccess`, `.env.example`) tidak terlihat secara default.

- Di File Manager, klik **Settings** (kanan atas) → centang
  **Show Hidden Files (dotfiles)** → **Save**. Sekarang `.htaccess` akan terlihat.

---

## 7. Buat file `.env` (pengaturan rahasia)

1. Di `public_html`, klik kanan file **`.env.example`** → **Copy**.
2. Muncul kotak isian tujuan: ketik tepat **`.env`** → klik **Copy File**.
3. Sekarang klik kanan file **`.env`** → **Edit** → klik **Edit** lagi di dialog.
4. Sebuah editor teks terbuka. Anda hanya perlu mengubah **4 bagian** berikut.
   Contoh isi akhir (ganti bagian `<...>` dengan milik Anda):

```dotenv
CI_ENVIRONMENT = production

app.baseURL = 'https://kemahasiswaan.polsri.ac.id/'
app.forceGlobalSecureRequests = true
app.CSPEnabled = false

cookie.secure   = true
cookie.samesite = 'Lax'

database.default.hostname = localhost
database.default.database = polsri_kemahasiswaan
database.default.username = polsri_kmhadmin
database.default.password = SandiR4hasia!
database.default.DBDriver  = MySQLi
database.default.DBPrefix  =
database.default.port      = 3306

encryption.key = hex2bin:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

session.driver     = 'CodeIgniter\Session\Handlers\FileHandler'
session.cookieName = 'polsri_session'
session.expiration = 7200
session.savePath   = 'writable/session'
session.matchIP    = false

logger.threshold = 1
```

5. Setelah selesai, klik **Save Changes**.

### Mengisi `encryption.key`

Baris `encryption.key` **tidak boleh kosong**. Cara termudah:

1. Di komputer, buka file `/Applications/MAMP/htdocs/kmh/.env` (pakai TextEdit / VS Code).
2. Cari baris yang diawali `encryption.key`.
3. **Salin seluruh nilainya** (contoh bentuknya: `hex2bin:5429...`).
4. Tempel ke baris `encryption.key` di `.env` hosting.

> Memakai kunci yang **sama** dengan lokal itu aman dan justru dianjurkan, agar data
> yang sudah ada tetap bisa dibaca.

> **Bila SSL belum aktif** dan Anda ingin mencoba dulu via http: beri tanda `#` di depan
> `cookie.secure` (jadi `# cookie.secure = true`). Kembalikan setelah SSL aktif.

---

## 8. Impor database

1. Cari menu **phpMyAdmin** → klik (terbuka tab baru).
2. Di panel kiri, **klik** database Anda (mis. `polsri_kemahasiswaan`).
3. Klik tab **Import** (atas).
4. Klik **Choose File / Pilih File** → pilih file `kmh-db-YYYYMMDD-HHMM.sql.gz`
   dari folder `dist/` di komputer.
5. Scroll ke bawah → klik **Import / Go**.
6. Tunggu sampai muncul pesan hijau: _"Import has been successfully finished..."_.
7. Cek di panel kiri: harus muncul tabel-tabel seperti `users`, `posts`, `galleries`,
   `downloads`, dll.

> Jika file `.sql.gz` ditolak karena batas ukuran, unggah versi `.sql` (buka gz dulu)
> atau minta bantuan hosting. Umumnya file kita kecil (puluhan KB–MB) sehingga aman.

> Karena dump ini sudah berisi seluruh struktur + data terbaru, **tidak perlu** menjalankan
> `php spark migrate`.

---

## 9. Atur izin (permission) folder `writable`

Aplikasi perlu **menu**lis file ke folder `writable`.

1. Kembali ke **File Manager** → `public_html`.
2. Klik kanan folder **`writable`** → **Change Permissions**.
3. Set angka menjadi **`775`**, centang **Recurse into subdirectories**, pilih
   **Apply to directories only** → **Change Permissions**.
4. Lakukan hal sama untuk folder **`uploads`** dengan angka **`755`**.
5. Klik kanan folder **`public`** → **Change Permissions** → **`755`**.

> Jika tetap ada masalah "tidak bisa menulis", coba angka **`777`** untuk `writable`
> (cara cepat), lalu beri tahu hosting agar disetel benar.

---

## 10. Hapus cache

1. Di File Manager, masuk folder **`writable`** → **`cache`**.
2. Pilih semua isi (kecuali `index.html` bila ada) → **Delete**.
3. Lakukan juga untuk **`writable/session`** bila ada file lama.

> Ini memastikan aplikasi membaca pengaturan `.env` dan kode terbaru.

---

## 11. Uji situs

Buka satu per satu di browser:

| Alamat                                                       | Hasil yang benar                            |
| ------------------------------------------------------------ | ------------------------------------------- |
| `https://kemahasiswaan.polsri.ac.id/`                        | Beranda tampil, gambar & warna normal       |
| `https://kemahasiswaan.polsri.ac.id/public/css/tailwind.css` | Muncul teks CSS (halaman tidak putih polos) |
| `https://kemahasiswaan.polsri.ac.id/.env`                    | **403 / 404** (tidak boleh terbuka!)        |
| `https://kemahasiswaan.polsri.ac.id/galeri`                  | Halaman galeri tampil                       |
| `https://kemahasiswaan.polsri.ac.id/login`                   | Form login tampil                           |

Lalu **login ke admin**:

1. Buka `https://kemahasiswaan.polsri.ac.id/login`.
2. Masuk dengan akun admin yang ada: **`root@mail.id`** / **`##admin--/322`**.
3. Setelah masuk, cek menu di sidebar tampil (Dashboard, Artikel, dst).

Jika semua di atas benar — 🎉 **situs sudah online.**

---

## 12. Amankan setelah online

1. **Ganti password admin**: masuk ke **Manajemen User** → edit user admin → ganti
   password menjadi yang kuat. Jangan biarkan password default.
2. Pastikan `.env` **tidak** bisa dibuka dari browser (langkah 11).
3. Hapus file `.zip` yang masih ada di server (bila belum).

---

## 13. Jika Ada Masalah (troubleshooting)

Buka ini saat error. Untuk **melihat pesan error detail** sementara: ubah di `.env`
`CI_ENVIRONMENT = production` menjadi `development`, lakukan ulang, catat pesannya,
lalu **kembalikan ke `production`**.

| Gejala di layar                                  | Kemungkinan penyebab                                                | Yang harus dilakukan                                                                     |
| ------------------------------------------------ | ------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| **500 Internal Server Error**                    | Aturan `.htaccess` tidak cocok dengan versi Apache                  | Lihat catatan khusus di bawah tabel                                                      |
| **Beranda putih/blank**                          | PHP version < 8.1, atau `writable/` tak bisa ditulis                | Set PHP 8.1+ (langkah 2); perbaiki permission (langkah 9); cek error di `writable/logs/` |
| **"Unable to connect to the database"**          | Data DB di `.env` salah, atau DB belum diimpor                      | Periksa 3 nilai DB (langkah 5 & 7); ulangi impor (langkah 8)                             |
| **Semua halaman 404, hanya beranda OK**          | `mod_rewrite`/`.htaccess` tidak bekerja                             | Pastikan `.htaccess` ada; minta hosting aktifkan `mod_rewrite`                           |
| **Tampilan polos tanpa warna**                   | `public/css/*` tidak terunggah / `baseURL` salah                    | Pastikan `public/css/tailwind.css` ada; cek `app.baseURL` di `.env`                      |
| **Login berhasil tapi balik ke login lagi**      | Cookie diblokir (`.env` `cookie.secure = true` padahal belum https) | Aktifkan SSL, atau beri `#` di depan `cookie.secure` sementara                           |
| **Gambar/dokumen tidak muncul**                  | Folder `uploads/` belum terunggah                                   | Pastikan folder `uploads/` ada dan berisi berkas                                         |
| **403 saat buka `.env`**                         | _(Ini justru benar!)_                                               | Tidak perlu apa-apa                                                                      |
| **"Class not found" / error Composer**           | `vendor/` tidak ada                                                 | Unggah ulang (ZIP kami sudah memuat `vendor/`)                                           |
| **Choose File di phpMyAdmin menolak file besar** | Batas unggah PHP                                                    | Impor versi `.sql` (bukan `.gz`), atau minta hosting                                     |

### Khusus: **500 Internal Server Error**

Penyebab tersering adalah direktif lama `Order allow,deny` di `.htaccess` yang butuh
`mod_access_compat`. Dua solusi (pilih satu):

- **Paling mudah:** hubungi hosting / IT kampus — "mohon aktifkan `mod_access_compat`
  (Apache) untuk akun ini". Umumnya langsung beres.
- **Alternatif cepat (tes):** di File Manager, **rename** `.htaccess` menjadi
  `.htaccess_off` lalu muat ulang situs.
  - Kalau situs jadi tampil → memang masalah `.htaccess`. **Jangan dibiarkan** tanpa
    proteksi; minta hosting mengaktifkan `mod_access_compat`, lalu rename kembali
    `.htaccess_off` → `.htaccess`.

---

## 14. Update situs di masa depan

**Mengubah isi konten** (artikel, galeri, dll): lakukan dari halaman admin
(`/admin`) — tidak perlu upload ulang.

**Mengubah kode/tampilan** (setelah saya perbarui di komputer):

1. Di komputer:
   ```bash
   cd /Applications/MAMP/htdocs/kmh
   npm run build:css          # bila ada perubahan tampilan
   ./tools/build-package.sh   # bikin ZIP baru
   ```
2. Di cPanel File Manager: upload ZIP baru → Extract di `public_html` (menimpa berkas
   lama) → hapus ZIP.
3. Hapus isi `writable/cache/`.

> **Jangan** upload ulang `kmh-db-*.sql.gz` bila hanya mengubah kode — itu akan menimpa
> data terbaru. Dump database hanya dipakai saat pertama kali pindah hosting.

---

## Ringkasan kilat (untuk yang ingin cepat)

1. cPanel → **MultiPHP Manager** → PHP 8.1/8.3 → Apply.
2. **SSL/TLS Status** → Run AutoSSL.
3. **MySQL Databases** → buat DB + user + ALL PRIVILEGES → catat 3 nilai.
4. **File Manager** → masuk `public_html` → **Upload** ZIP → **Extract** → hapus ZIP.
5. **Settings → Show Hidden Files** → copy `.env.example` → rename `.env` → isi DB + `encryption.key` → Save.
6. **phpMyAdmin** → pilih DB → **Import** → pilih `kmh-db-*.sql.gz` → Go.
7. File Manager → `writable` permission **775** (rekursif).
8. Hapus isi `writable/cache`.
9. Buka `https://kemahasiswaan.polsri.ac.id/` dan `/login` → login admin.
10. Ganti password admin.
