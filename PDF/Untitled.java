# PTSP Digital — Buku Tamu & Layanan Terpadu Digital

Aplikasi berbasis web untuk pencatatan tamu (buku tamu digital) dan layanan terpadu satu pintu (PTSP). Tamu dapat mengisi formulir kunjungan secara online, sementara admin dapat mengelola, memfilter, mengekspor, dan mengimpor data tamu melalui dashboard.

Dibangun dengan **Laravel** (Blade + Bootstrap 5).

---

## ✨ Fitur

### Untuk Tamu (Publik)
- Landing page informasi layanan PTSP.
- Formulir pendaftaran tamu online (`/formulir`).
- Halaman konfirmasi setelah mengisi formulir.

### Untuk Admin
- Login admin (`/admin/login`).
- Dashboard data tamu dengan:
  - Pencarian nama/instansi.
  - Filter rentang tanggal & status.
  - Toggle status "Belum Ditangani" / "Sudah Ditangani" langsung dari tabel.
  - Tambah / Lihat Detail / Edit / Hapus data tamu.
  - Statistik "Tamu Hari Ini" dan "Tingkat Penyelesaian".
- **Export PDF** data tamu sesuai filter yang aktif.
- **Import Excel**:
  - Download template Excel siap pakai.
  - Upload file `.xlsx` / `.xls` / `.csv` untuk memasukkan banyak data tamu sekaligus.
  - Baris yang gagal diproses akan ditampilkan beserta alasan errornya.

---

## 🛠️ Tech Stack

| Komponen        | Teknologi                                             |
|-----------------|--------------------------------------------------------|
| Backend         | Laravel (PHP)                                           |
| Templating      | Blade                                                    |
| Frontend        | Bootstrap 5, Bootstrap Icons, Google Fonts (Plus Jakarta Sans) |
| Export PDF      | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) |
| Import/Export Excel | [maatwebsite/excel](https://laravel-excel.com/) |
| Database        | MySQL / MariaDB                                          |

---

## 📋 Kebutuhan Sistem

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Ekstensi PHP: `mbstring`, `openssl`, `pdo`, `xml`, `ctype`, `json`, `gd` (untuk export PDF)

---

## 🚀 Instalasi

1. **Clone repository**
   ```bash
   git clone <url-repository-anda>.git
   cd GUEST_FORM_PTSP
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Salin file environment**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Atur koneksi database** di file `.env`
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ptsp_digital
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi** (dan seeder jika tersedia)
   ```bash
   php artisan migrate --seed
   ```

7. **Install package PDF & Excel** (jika belum ada di `composer.json`)
   ```bash
   composer require barryvdh/laravel-dompdf
   composer require maatwebsite/excel
   ```

8. **Buat symbolic link storage** (jika aplikasi menyimpan file upload)
   ```bash
   php artisan storage:link
   ```

9. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka [http://localhost:8000](http://localhost:8000) di browser.

---

## 🔑 Login Admin

Akses halaman admin melalui:
```
/admin/login
```

> ⚠️ Sesuaikan bagian ini dengan kredensial admin default milikmu (misalnya dari seeder `AdminSeeder`), contoh:
> - Email: `admin@ptsp.digital`
> - Password: `password`

---

## 📁 Struktur Direktori Penting

```
app/
 ├── Http/Controllers/
 │    ├── Admin/
 │    │    ├── TamuController.php       # CRUD, export PDF, import Excel
 │    │    ├── AuthController.php       # Login/logout admin
 │    │    └── DashboardController.php
 │    ├── LandingController.php
 │    └── TamuFormController.php        # Formulir publik
 ├── Imports/
 │    └── TamusImport.php               # Logika import Excel -> DB
 ├── Exports/
 │    └── TamuTemplateExport.php        # Generate template Excel
 └── Models/
      └── TamuModel.php

resources/views/
 ├── layouts/
 │    └── app.blade.php                 # Layout utama (publik & admin)
 ├── admin/tamu/
 │    ├── index.blade.php               # Tabel data tamu
 │    ├── create.blade.php / edit.blade.php / show.blade.php
 │    ├── import.blade.php              # Form import Excel
 │    └── pdf.blade.php                 # Template layout PDF export
 └── landing.blade.php / formulir...

public/
 ├── css/  (app.css, admin.css, landing.css, formguest.css, dll.)
 ├── js/
 └── images/
      └── landingpage.png               # Gambar hero landing page

routes/
 └── web.php
```

---

## 🧭 Ringkasan Route Utama

| Method | URL                                   | Deskripsi                          |
|--------|----------------------------------------|-------------------------------------|
| GET    | `/`                                     | Landing page                        |
| GET    | `/formulir`                             | Form isi data tamu (publik)         |
| POST   | `/formulir`                             | Simpan data tamu (publik)           |
| GET    | `/admin/login`                          | Halaman login admin                 |
| GET    | `/admin/dashboard`                      | Dashboard admin                     |
| GET    | `/admin/data-tamu`                      | Daftar data tamu                    |
| GET    | `/admin/data-tamu/create`               | Form tambah data tamu               |
| GET    | `/admin/data-tamu/{tamu}`               | Detail data tamu                    |
| GET    | `/admin/data-tamu/{tamu}/edit`          | Form edit data tamu                 |
| DELETE | `/admin/data-tamu/{tamu}`               | Hapus data tamu                     |
| POST   | `/admin/data-tamu/{tamu}/toggle-status` | Ubah status (AJAX)                  |
| GET    | `/admin/data-tamu/export-pdf`           | Export data tamu ke PDF             |
| GET    | `/admin/data-tamu/import`               | Form import Excel                   |
| POST   | `/admin/data-tamu/import`               | Proses import Excel                 |
| GET    | `/admin/data-tamu/import/template`      | Download template Excel             |

---

## 📦 Format Template Excel

Kolom yang digunakan pada import/export Excel:

| Kolom                  | Wajib | Keterangan                                              |
|-------------------------|-------|-----------------------------------------------------------|
| `nama`                  | ✅    | Nama tamu                                                  |
| `instansi_perusahaan`   | ❌    | Boleh kosong                                               |
| `no_telepon`            | ✅    | Nomor telepon tamu                                         |
| `alamat`                | ✅    | Alamat tamu                                                |
| `keperluan`             | ✅    | Keperluan kunjungan                                        |
| `bertemu_dengan`        | ✅    | Pihak/petugas yang ingin ditemui                           |
| `status`                | ❌    | `sudah_ditangani` / `belum_ditangani` (default: belum)     |
| `tanggal_waktu`         | ❌    | Format `YYYY-MM-DD HH:MM` (default: waktu saat import)     |

---

## 📱 Responsif

Tampilan landing page & dashboard admin sudah disesuaikan agar dapat menyesuaikan lebar layar (mobile, tablet, desktop) menggunakan kombinasi grid Bootstrap dan CSS `clamp()` / media query pada `public/css/landing.css`.

---

## 🤝 Kontribusi

1. Fork repository ini.
2. Buat branch baru: `git checkout -b fitur-baru`.
3. Commit perubahan: `git commit -m "Menambahkan fitur baru"`.
4. Push ke branch: `git push origin fitur-baru`.
5. Buat Pull Request.

---

## 📄 Lisensi

Proyek ini menggunakan lisensi <isi lisensi Anda, mis. MIT>. Lihat file `LICENSE` untuk detail lengkap.

---

## 📬 Kontak

Jika ada pertanyaan atau masalah, silakan buka *issue* di repository ini atau hubungi <nama/email Anda>.
