# EduLearn — Simple E-Learning Platform (Web Developer Track A)

Aplikasi E-Learning sederhana berbasis **Laravel 12** dengan pemisahan area **Admin** (manajemen course, pengurutan lesson, dan upload video asynchronous ke private storage) dan **Student** (melihat daftar course terpublikasi, detail course, daftar lesson, serta menonton video materi secara terotorisasi).

---

## Teknologi yang Digunakan & Alasan Pemilihan

| Teknologi | Alasan Pemilihan |
| :--- | :--- |
| **PHP 8.2 & Laravel 12** | Sesuai ketentuan Track A; menyediakan struktur MVC yang rapi, Eloquent ORM, middleware autentikasi/otorisasi bawaan, serta manajemen storage privat yang aman. |
| **MySQL (MariaDB)** | Sesuai ketentuan Track A untuk penyimpanan relasional yang terstruktur (skema migrasi portabel dan telah diuji pada MySQL/MariaDB). |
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
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`)
- MySQL / MariaDB (misal melalui XAMPP)
- Composer
- Node.js & npm (untuk build asset Vite)

### Langkah Instalasi

```bash
# 1. Masuk ke direktori proyek
cd edulearn

# 2. Install dependency PHP & JS
composer install
npm install

# 3. Salin file konfigurasi dan generate app key
cp .env.example .env
php artisan key:generate

# 4. Buat database MySQL (contoh: edulearn) lalu sesuaikan .env jika perlu,
#    kemudian jalankan migrasi & seeder (membuat akun demo + 3 course + sample video)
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

> **Catatan Keamanan Demo Login:** Endpoint cepat `POST /demo-login/{role}` hanya aktif pada environment `local` (`app()->environment('local')`) untuk mempermudah pengujian demo dan otomatis mengembalikan `404` pada environment non-local.

---

## Asumsi & Daftar Keterbatasan

1. **Penyimpanan Video Lokal Tanpa Queue/Transcoding:** Video disimpan langsung di `storage/app/private/videos` tanpa Queue Worker, FFmpeg, transcoding, HLS, atau object storage (S3), sesuai batasan teknis assessment.
2. **Status `uploading` Bersifat Sinkron Per Request:** Status `uploading` terlihat secara real-time di sisi browser via XHR progress bar dan tercatat selama request upload berjalan di server; belum ada background job queue terpisah.
3. **Batas Ukuran Upload Bergantung `php.ini`:** Aplikasi memvalidasi maksimal 100 MB, namun batas aktual tetap mengikuti `upload_max_filesize` dan `post_max_size` pada konfigurasi PHP server.
4. **Pengurutan Lesson:** Menggunakan tombol naik/turun (`↑` / `↓`) pada daftar lesson (endpoint `reorder` sudah mendukung array `lesson_ids`, namun UI *drag-and-drop* belum diimplementasikan).
5. **Enrollment Sederhana:** Seluruh course berstatus `published` otomatis dapat diakses oleh Student yang sudah login tanpa alur pendaftaran/pembayaran terpisah.

---

## Dokumentasi Desain

Lihat dokumen lengkap arsitektur, ERD, sequence diagram, dan panduan UI/UX pada [docs/DESIGN.md](docs/DESIGN.md).
