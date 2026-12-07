# System Design, ERD, Flowchart & UI/UX — EduLearn

Dokumen ini merangkum rancangan sistem, struktur database, alur proses utama, serta keputusan desain UI/UX untuk aplikasi **EduLearn (Simple E-Learning Platform)**.

---

## 1. System Design Sederhana

Aplikasi dibangun dengan arsitektur monolitik terstruktur menggunakan Laravel MVC, dengan penyimpanan video privat di sisi server.

```mermaid
flowchart LR
    Browser["Browser (Admin / Student)"] -->|HTTP / XHR| Routes["Laravel Web Routes & Auth/Role Middleware"]
    Routes --> AuthCtrl["AuthController"]
    Routes --> AdminCtrl["Admin Course & Lesson Controllers"]
    Routes --> StudentCtrl["Student Course Controller"]
    Routes --> StreamCtrl["VideoStreamController (HTTP 206 Range)"]
    AdminCtrl --> DB[("SQLite / MySQL Database")]
    StudentCtrl --> DB
    AdminCtrl -->|Store Private Video| Storage[("Private Storage: storage/app/private/videos")]
    StreamCtrl -->|Authorized Read| Storage
```

---

## 2. Database Design (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string role "admin | student"
        string password
        timestamp created_at
    }

    COURSES {
        bigint id PK
        string title
        string slug UK
        text description
        string instructor_name
        string instructor_handle
        string category
        string cover_theme
        string status "draft | published"
        bigint created_by FK
        timestamp created_at
    }

    LESSONS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        int sort_order
        int duration_minutes
        string video_path
        string video_original_name
        string video_mime
        bigint video_size
        string video_status "pending | uploading | ready | failed"
        text video_error
        timestamp created_at
    }

    LESSON_PROGRESS {
        bigint id PK
        bigint user_id FK
        bigint lesson_id FK
        timestamp completed_at
    }

    USERS ||--o{ COURSES : "creates"
    COURSES ||--o{ LESSONS : "contains"
    USERS ||--o{ LESSON_PROGRESS : "tracks"
    LESSONS ||--o{ LESSON_PROGRESS : "completed_by"
```

---

## 3. Sequence Diagram: Upload Video Asynchronous & Pemutaran Video

### A. Alur Upload Video Asynchronous (Admin)
```mermaid
sequenceDiagram
    actor Admin
    participant UI as Browser (XHR)
    participant Ctrl as Admin\LessonController
    participant Disk as Private Storage

    Admin->>UI: Pilih file video (.mp4/.webm/.mov)
    UI->>Ctrl: POST /admin/courses/{course}/lessons/{lesson}/video (FormData)
    UI-->>Admin: Tampilkan progress bar (upload.onprogress %)
    Ctrl->>Ctrl: Validasi file & set video_status = 'uploading'
    alt Validasi & Simpan Berhasil
        Ctrl->>Disk: Simpan ke storage/app/private/videos/course-{id}
        Ctrl->>Ctrl: Update video_status = 'ready'
        Ctrl-->>UI: 200 OK (JSON metadata)
        UI-->>Admin: Badge berubah menjadi READY
    else Gagal / Format Tidak Valid
        Ctrl->>Ctrl: Update video_status = 'failed' + video_error
        Ctrl-->>UI: 422 / 500 JSON error
        UI-->>Admin: Badge berubah menjadi FAILED + pesan error
    end
```

### B. Alur Pemutaran Video Terotorisasi (Student)
```mermaid
sequenceDiagram
    actor Student
    participant Player as HTML5 Video Player
    participant Stream as VideoStreamController
    participant Disk as Private Storage

    Student->>Player: Buka halaman detail course & pilih lesson
    Player->>Stream: GET /lessons/{lesson}/video (Range: bytes=0-)
    Stream->>Stream: Cek Auth & Role (Student hanya boleh akses course published)
    alt Tidak Berhak / Video Belum Ready
        Stream-->>Player: 403 Forbidden / 404 Not Found
    else Terotorisasi & Ready
        Stream->>Disk: Baca byte range dari private storage
        Stream-->>Player: 206 Partial Content (Accept-Ranges: bytes)
        Player-->>Student: Video diputar & mendukung seek/scrub
    end
```

---

## 4. Keputusan Desain UI/UX

- **Referensi Visual:** Tata letak modern dengan shell sidebar berwarna Deep Indigo dan area konten utama berwarna putih bersih dengan sudut membulat (`rounded-[28px]`).
- **Palet Warna:**
  - Primary Shell / Sidebar: `#4B399E` (Deep Indigo)
  - Accent / CTA / Duration Badge: `#F37037` (Coral Orange)
  - Surface / Input Background: `#F4F5F9` (Soft Cool Gray)
  - Main Canvas: `#FFFFFF` (Crisp White)
- **Tipografi:** `Plus Jakarta Sans` untuk keterbacaan tinggi pada judul course, label status, dan daftar lesson.
- **Komponen & Responsivitas:**
  - Desktop (`lg+`): Sidebar tetap di kiri dengan indikator menu aktif berbentuk pil putih menyatu ke kanvas utama.
  - Mobile (`< lg`): Top bar ringkas dengan tombol toggle drawer navigasi serta grid kartu 1 kolom yang mudah di-scroll.
