# EduLearn — Simple E-Learning Platform (Web Developer Track A)

Aplikasi E-Learning sederhana berbasis **Laravel 12** dengan pemisahan area **Admin** (manajemen course, pengurutan lesson, dan upload video asynchronous ke private storage) dan **Student** (melihat daftar course terpublikasi, detail course, daftar lesson, serta menonton video materi secara terotorisasi).

---

## Teknologi yang Digunakan & Alasan Pemilihan

| Teknologi | Alasan Pemilihan |
| :--- | :--- |
| **PHP 8.2 & Laravel 12** | Sesuai ketentuan Track A; menyediakan struktur MVC yang rapi, Eloquent ORM, middleware autentikasi/otorisasi bawaan, serta manajemen storage privat yang aman. |
| **SQLite (default) / MySQL-ready** | Menggunakan SQLite secara default agar proyek langsung siap didemonstrasikan tanpa setup server database terpisah. Skema migrasi 100% kompatibel dengan MySQL. |
| **Blade Templates** | Ringan, terintegrasi langsung dengan Laravel, serta menjaga arsitektur tetap sederhana dan mudah dipahami tanpa kompleksitas SPA terpisah. |
| **Tailwind CSS v4 (via Vite)** | Mempercepat pembangunan UI yang konsisten, modern, dan responsif (palet Indigo `#4B399E` & Coral Orange `#F37037`). |
| **Vanilla JS (`XMLHttpRequest`)** | Mendukung upload video asynchronous (`multipart/form-data`) dengan event `upload.onprogress` sehingga progress bar persentase tampil real-time di sisi browser. |

---

## Fitur Utama

### 1. Authentication & Role-Based Access
- Login terpisah berbasis role (`admin` dan `student`) menggunakan Laravel Session Auth & middleware kustom `EnsureUserHasRole`.
- Halaman `/admin/*` hanya dapat diakses oleh **Admin** (Student yang mencoba mengakses akan mendapat HTTP `403`).
- Tersedia tombol **Demo Akun Cepat** di halaman login untuk mempermudah pengujian.

### 2. Course Management (Admin)
- Melihat daftar course beserta ringkasan statistik dan filter status (`All`, `Published`, `Draft`) serta pencarian.
- Menambah, mengubah, dan menghapus course (`title`, `description`, `status`, `category`, `instructor_name`, `cover_theme`).

### 3. Lesson Management & Video Upload (Admin)
- Menambah, mengubah, menghapus, dan **mengurutkan** (`sort_order` naik/turun) lesson di dalam suatu course.
- **Asynchronous Video Upload (XHR)** dengan progress bar persentase real-time.
- Penanganan status video: `pending`, `uploading`, `ready`, dan `failed` (beserta pesan error apabila gagal).
- File video disimpan pada **private local storage** (`storage/app/private/videos/...`), bukan di folder `public`.

### 4. Student Course View & Authorized Video Streaming
- Student hanya melihat course berstatus `published`.
- Student dapat membuka detail course, memilih lesson dari playlist terurut, menandai lesson selesai (`lesson_progress`), dan menonton video.
- Streaming video melalui endpoint terproteksi `GET /lessons/{lesson}/video` yang memverifikasi login & hak akses serta mendukung **HTTP Byte-Range (`206 Partial Content`)** agar fitur *seek/scrub* pada HTML5 video player berjalan lancar.

---

## Requirement, Instalasi & Cara Menjalankan

### Prasyarat
- PHP >= 8.2 (dengan ekstensi `pdo_sqlite` / `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`)
- Composer
- Node.js & npm (untuk build asset Vite)

### Langkah Instalasi

```bash
# 1. Masuk ke direktori proyek
cd edulearn

# 2. Install dependency PHP & JS
composer install
npm install

# 3. Salin file konfigurasi (jika belum ada) dan generate app key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi & seeder (membuat akun demo + 3 course + sample video)
php artisan migrate --seed

# 5. Build asset frontend
npm run build

# 6. Jalankan server lokal
php artisan serve
```

Buka browser dan akses: `http://127.0.0.1:8000`

> **Catatan PHP `upload_max_filesize`:** Untuk mengunggah file video berukuran besar (misal > 2 MB), pastikan konfigurasi `upload_max_filesize` dan `post_max_size` pada `php.ini` disesuaikan (misalnya `100M`).

---

## Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin (Hasna Nabila)** | `admin@edulearn.test` | `password` |
| **Student (Muhammad Irsyad Dany)** | `student@edulearn.test` | `password` |

---

## Asumsi & Daftar Keterbatasan

1. **Penyimpanan Video Lokal:** Video disimpan di `storage/app/private/videos` tanpa object storage (S3) atau transcoding/HLS (FFmpeg), sesuai batasan teknis assessment.
2. **Validasi Format Video:** Mendukung format video yang umum diputar langsung oleh browser modern (`MP4`, `WebM`, `MOV`) dengan batas maksimal ukuran 100 MB per file.
3. **Enrollment Sederhana:** Seluruh course berstatus `published` otomatis dapat diakses oleh Student yang sudah login tanpa alur pembayaran/enrollment terpisah.
4. **Pengurutan Lesson:** Menggunakan tombol naik/turun (`↑` / `↓`) pada daftar lesson (endpoint `reorder` juga mendukung array `lesson_ids` jika ingin dikembangkan ke drag-and-drop).

---

## Dokumentasi Desain

Lihat dokumen lengkap arsitektur, ERD, sequence diagram, dan panduan UI/UX pada [docs/DESIGN.md](docs/DESIGN.md).
