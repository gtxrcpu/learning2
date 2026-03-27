# 🎓 NUSABELAJAR - Sistem Arsitektur & Panduan AI

> **Dokumen ini spesifik untuk AI assistant agar memahami sistem secara menyeluruh.**
> Terakhir diperbarui: 2026-02-07

---

## 📋 Daftar Isi

1. [Visi & Misi Sistem](#-visi--misi-sistem)
2. [Roadmap Produk](#-roadmap-produk)
3. [Arsitektur Sistem](#-arsitektur-sistem)
4. [Modul Tryout (Production Ready)](#-modul-tryout-production-ready)
5. [Fitur Masa Depan](#-fitur-masa-depan)
6. [Struktur Database](#-struktur-database)
7. [Alur Kerja Sistem](#-alur-kerja-sistem)
8. [Tech Stack](#-tech-stack)
9. [Panduan Pengembangan](#-panduan-pengembangan)

---

## 🎯 Visi & Misi Sistem

### Visi
Menjadi platform Learning Management System (LMS) terdepan di Indonesia yang menyediakan pengalaman belajar terintegrasi dengan fitur Tryout, Courses, Interactive Learning, dan Video Learning.

### Misi
1. **Fase 1 (Current)**: Menyediakan sistem Tryout yang siap produksi dan robust untuk ujian online
2. **Fase 2**: Mengembangkan modul Courses untuk pembelajaran materi
3. **Fase 3**: Menambahkan Interactive Learning untuk pengalaman belajar yang engaging
4. **Fase 4**: Integrasi Video Learning untuk konten multimedia

---

## 🗺️ Roadmap Produk

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                          NUSABELAJAR ROADMAP                                │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                             │
│  FASE 1: TRYOUT (🚀 CURRENT - PRODUCTION READY)                            │
│  ├── ✅ Manajemen Soal & Jawaban                                           │
│  ├── ✅ Timer & Session Management                                          │
│  ├── ✅ Auto-save Jawaban                                                   │
│  ├── ✅ Diskualifikasi Otomatis                                            │
│  ├── ✅ Hasil & Pembahasan                                                  │
│  ├── ✅ Leaderboard                                                         │
│  └── ✅ Admin Dashboard                                                     │
│                                                                             │
│  FASE 2: COURSES (📚 PLANNED)                                               │
│  ├── 📋 Manajemen Materi Pembelajaran                                       │
│  ├── 📋 Struktur Bab & Sub-bab                                              │
│  ├── 📋 Progress Tracking                                                   │
│  ├── 📋 Quiz per Materi                                                     │
│  └── 📋 Sertifikat Completion                                               │
│                                                                             │
│  FASE 3: INTERACTIVE LEARNING (🎮 PLANNED)                                  │
│  ├── 📋 Flashcards                                                          │
│  ├── 📋 Drag & Drop Exercise                                                │
│  ├── 📋 Gamification (XP, Badges, Streaks)                                  │
│  └── 📋 Collaborative Learning                                              │
│                                                                             │
│  FASE 4: VIDEO LEARNING (🎥 PLANNED)                                        │
│  ├── 📋 Video Courses                                                       │
│  ├── 📋 Embedded Quiz dalam Video                                           │
│  ├── 📋 Bookmark & Notes                                                    │
│  └── 📋 Video Progress Tracking                                             │
│                                                                             │
└─────────────────────────────────────────────────────────────────────────────┘

Legend: ✅ Completed  🔄 In Progress  📋 Planned
```

---

## 🏗️ Arsitektur Sistem

### Overview
```
┌─────────────────────────────────────────────────────────────────┐
│                         NUSABELAJAR LMS                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│   ┌─────────────┐    ┌─────────────┐    ┌─────────────┐        │
│   │   SISWA     │    │    GURU     │    │ SUPERADMIN  │        │
│   │  (Student)  │    │  (Teacher)  │    │   (Admin)   │        │
│   └──────┬──────┘    └──────┬──────┘    └──────┬──────┘        │
│          │                  │                  │                │
│          ▼                  ▼                  ▼                │
│   ┌─────────────────────────────────────────────────────┐      │
│   │              AUTHENTICATION LAYER                    │      │
│   │         (session-based, role middleware)             │      │
│   └─────────────────────────────────────────────────────┘      │
│                             │                                   │
│          ┌──────────────────┼──────────────────┐               │
│          ▼                  ▼                  ▼               │
│   ┌─────────────┐    ┌─────────────┐    ┌─────────────┐        │
│   │   TRYOUT    │    │   COURSES   │    │   ADMIN     │        │
│   │   MODULE    │    │   MODULE    │    │  DASHBOARD  │        │
│   │ (PRODUCTION)│    │  (PLANNED)  │    │             │        │
│   └─────────────┘    └─────────────┘    └─────────────┘        │
│          │                                     │                │
│          ▼                                     ▼                │
│   ┌─────────────────────────────────────────────────────┐      │
│   │              DATABASE (MySQL/MariaDB)                │      │
│   │                                                      │      │
│   │  users | tugas | sesi | soal | jawaban |            │      │
│   │  pengumpulan | tryout_siswa | institusi             │      │
│   └─────────────────────────────────────────────────────┘      │
│          │                                                      │
│          ▼                                                      │
│   ┌─────────────────────────────────────────────────────┐      │
│   │              CACHING & QUEUE (Redis)                 │      │
│   │         Real-time via Reverb WebSocket              │      │
│   └─────────────────────────────────────────────────────┘      │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

### Struktur Folder
```
e-learning/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Admin & Guru controllers
│   │   │   ├── Api/                # API endpoints
│   │   │   ├── Auth/               # Authentication
│   │   │   ├── TryoutController.php # ⭐ Core Tryout Logic
│   │   │   └── HomeController.php  # Student Dashboard
│   │   └── Middleware/
│   ├── Models/
│   │   ├── TryoutSiswa.php         # ⭐ Student Tryout Session
│   │   ├── Tugas.php               # Tryout/Exam Definition
│   │   ├── Sesi.php                # Session/Section dalam Tugas
│   │   ├── Soal.php                # Questions
│   │   ├── Jawaban.php             # Answer Options
│   │   ├── Pengumpulan.php         # Student Answers
│   │   └── User.php                # Users
│   ├── Events/                     # Real-time events
│   └── Services/                   # Business logic services
├── resources/
│   ├── views/
│   │   ├── tryout/                 # ⭐ Tryout views
│   │   ├── admin/                  # Admin views
│   │   ├── student/                # Student views
│   │   └── layouts/                # Blade layouts
│   └── js/
├── routes/
│   ├── web.php                     # Web routes
│   ├── api.php                     # API routes
│   └── channels.php                # WebSocket channels
└── database/
    ├── migrations/                 # Database schema
    └── seeders/                    # Dummy data
```

---

## 📝 Modul Tryout (Production Ready)

### Status: ✅ SIAP PRODUKSI

### Komponen Utama

#### 1. **Tugas (Exam Definition)**
Model: `app/Models/Tugas.php`
```php
// Fields utama:
- id, institusi_id, user_id
- judul              # Judul Tryout
- deskripsi          # Deskripsi Tryout
- tipe               # Tipe exam
- waktu_mulai        # Jadwal mulai
- waktu_selesai      # Jadwal selesai
- durasi             # Durasi dalam menit
- status             # Active/Inactive
- cover_image        # Gambar cover
```

#### 2. **Sesi (Exam Section)**
Model: `app/Models/Sesi.php`
- Mengelompokkan soal dalam satu tugas
- Memungkinkan pembagian materi/kategori

#### 3. **Soal (Questions)**
Model: `app/Models/Soal.php`
```php
// Fields utama:
- id, sesi_id
- tipe               # multiple_choice, multiple_answer
- konten             # Isi soal (HTML)
- poin               # Nilai per soal
- urutan             # Urutan tampil
- image_path         # Gambar soal (optional)
```

#### 4. **Jawaban (Answer Options)**
Model: `app/Models/Jawaban.php`
```php
// Fields utama:
- id, soal_id
- konten             # Isi jawaban
- is_correct         # Jawaban benar
- image_path         # Gambar jawaban (optional)
```

#### 5. **TryoutSiswa (Student Exam Session)**
Model: `app/Models/TryoutSiswa.php`
```php
// Fields utama:
- id, tugas_id, user_id
- waktu_mulai        # Waktu siswa mulai
- waktu_selesai      # Waktu siswa selesai
- sisa_waktu         # Remaining time (seconds)
- total_nilai        # Final score
- status             # sedang_mengerjakan | selesai | timeout | diskualifikasi
- session_token      # Security token
- last_activity      # Anti-cheat tracking
- state              # JSON state (marked questions, etc.)
```

#### 6. **Pengumpulan (Student Answers)**
Model: `app/Models/Pengumpulan.php`
```php
// Fields utama:
- id, tugas_id, tryout_siswa_id, soal_id, jawaban_id
- user_id
- timestamps
```

### Alur Tryout Lengkap

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        ALUR TRYOUT SISWA                                │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  1. DAFTAR TRYOUT                                                       │
│     Route: GET /tryout                                                  │
│     View: tryout/index.blade.php                                        │
│     ↓                                                                   │
│  2. HALAMAN COVER                                                       │
│     Route: GET /tryout/{tugas}/cover                                    │
│     View: tryout/cover.blade.php                                        │
│     - Menampilkan info tryout                                           │
│     - Tombol "Mulai Tryout"                                             │
│     ↓                                                                   │
│  3. START TRYOUT                                                        │
│     Route: POST /tryout/{tugas}/start                                   │
│     - Create TryoutSiswa record                                         │
│     - Generate session_token                                            │
│     - Set waktu_mulai                                                   │
│     - Redirect ke halaman ujian                                         │
│     ↓                                                                   │
│  4. PENGERJAAN SOAL                                                     │
│     Route: GET /tryout/{tryoutSiswa}                                    │
│     View: tryout/show.blade.php                                         │
│     Features:                                                           │
│     - Timer countdown                                                   │
│     - Navigation panel                                                  │
│     - Mark question                                                     │
│     - Auto-save jawaban                                                 │
│     ↓                                                                   │
│  5. SAVE JAWABAN (Real-time)                                            │
│     Route: POST /tryout/{tryoutSiswa}/answer                            │
│     - Simpan/update Pengumpulan                                         │
│     - Update sisa_waktu                                                 │
│     ↓                                                                   │
│  6. HEARTBEAT (Anti-cheat)                                              │
│     Route: POST /tryout/{tryoutSiswa}/heartbeat                         │
│     - Update last_activity                                              │
│     - Sync sisa_waktu                                                   │
│     ↓                                                                   │
│  7. FINISH TRYOUT                                                       │
│     Route: POST /tryout/{tryoutSiswa}/finish                            │
│     - Calculate total_nilai                                             │
│     - Set status = 'selesai'                                            │
│     - Set waktu_selesai                                                 │
│     ↓                                                                   │
│  8. HASIL & PEMBAHASAN                                                  │
│     Route: GET /tryout/{tryoutSiswa}/result                             │
│     View: tryout/result.blade.php                                       │
│     - Skor total                                                        │
│     - Breakdown per materi                                              │
│     - Pembahasan soal                                                   │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

### Security Features

1. **Session Token**
   - Unique per tryout session
   - Validasi setiap request

2. **Heartbeat Mechanism**
   - Ping setiap 30 detik
   - Deteksi tab/browser close
   - Auto-diskualifikasi jika inactive

3. **Server-side Timer**
   - `sisa_waktu` disimpan di database
   - Source of truth ada di server
   - Mencegah manipulasi client-side

4. **Anti-Refresh Protection**
   - State tersimpan di database
   - Resume dari posisi terakhir

### API Endpoints Tryout

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/tryout` | Daftar tryout tersedia |
| GET | `/tryout/{tugas}/cover` | Halaman cover tryout |
| POST | `/tryout/{tugas}/start` | Mulai tryout |
| GET | `/tryout/{tryoutSiswa}` | Halaman ujian |
| POST | `/tryout/{tryoutSiswa}/answer` | Simpan jawaban |
| POST | `/tryout/{tryoutSiswa}/heartbeat` | Heartbeat |
| POST | `/tryout/{tryoutSiswa}/finish` | Selesaikan tryout |
| GET | `/tryout/{tryoutSiswa}/result` | Hasil tryout |

---

## 🔮 Fitur Masa Depan

### Fase 2: Courses Module (📚 PLANNED)

#### Tujuan
Menyediakan platform pembelajaran materi dengan struktur yang terorganisir.

#### Komponen yang Direncanakan
```
courses/
├── Course (Mata Pelajaran)
│   ├── id, title, description, thumbnail
│   ├── instructor_id
│   └── status (draft/published)
├── Chapter (Bab)
│   ├── id, course_id, title, order
│   └── content_type (text/video/quiz)
├── Lesson (Pelajaran)
│   ├── id, chapter_id, title, content
│   ├── duration, resources
│   └── completion_status
├── CourseEnrollment (Pendaftaran)
│   ├── user_id, course_id
│   ├── enrolled_at, completed_at
│   └── progress_percentage
└── CourseProgress (Progress)
    ├── user_id, lesson_id
    ├── completed_at
    └── notes
```

### Fase 3: Interactive Learning (🎮 PLANNED)

#### Fitur yang Direncanakan
1. **Flashcards** - Kartu belajar interaktif
2. **Drag & Drop** - Exercise dengan UI interaktif
3. **Gamification**
   - Experience Points (XP)
   - Badges & Achievements
   - Daily Streaks
   - Leaderboard Global
4. **Collaborative Learning**
   - Study Groups
   - Discussion Forum
   - Peer Review

### Fase 4: Video Learning (🎥 PLANNED)

#### Fitur yang Direncanakan
1. **Video Courses**
   - Upload & streaming video
   - Multiple quality options
   - Subtitles support
2. **Interactive Features**
   - In-video quizzes
   - Timestamps & bookmarks
   - Notes per timestamp
3. **Progress Tracking**
   - Watch history
   - Resume from last position
   - Completion certificates

---

## 🗄️ Struktur Database

### Current Schema (Tryout Ready)

```sql
-- Core Tables
users                    # Pengguna (siswa, guru, superadmin)
institusi               # Institusi/Organisasi

-- Tryout Tables
tugas                   # Definisi Tryout/Exam
sesi                    # Section dalam Tugas
soal                    # Pertanyaan
jawaban                 # Opsi Jawaban
tryout_siswa            # Session tryout per siswa
pengumpulan             # Jawaban siswa

-- Supporting Tables
activity_logs           # Log aktivitas
notifications           # Notifikasi
student_grades          # Nilai siswa
student_attendance      # Kehadiran siswa
```

### Entity Relationship

```
┌──────────┐     ┌──────────┐     ┌──────────┐
│  users   │────<│  tugas   │────<│   sesi   │
└──────────┘     └──────────┘     └──────────┘
     │                │                 │
     │                │                 │
     ▼                ▼                 ▼
┌──────────────┐  ┌──────────────┐  ┌──────────┐
│ tryout_siswa │──│ pengumpulan  │──│   soal   │
└──────────────┘  └──────────────┘  └──────────┘
                                         │
                                         ▼
                                    ┌──────────┐
                                    │ jawaban  │
                                    └──────────┘
```

---

## 💻 Tech Stack

### Backend
- **Framework**: Laravel 11.x
- **PHP**: 8.2+
- **Database**: MySQL 8.0 / MariaDB
- **Cache**: Redis
- **Queue**: Redis Queue
- **WebSocket**: Laravel Reverb

### Frontend
- **Template Engine**: Blade
- **CSS**: Vanilla CSS (sesuai STYLE_GUIDE_TRYOUT.md)
- **JavaScript**: Vanilla JS + Alpine.js
- **Build Tool**: Vite

### Infrastructure
- **Web Server**: Nginx / FrankenPHP
- **Process Manager**: Supervisor / NSSM (Windows)
- **SSL**: Let's Encrypt

---

## 📖 Panduan Pengembangan

### 1. Ketika Mengembangkan Tryout

**DO:**
- ✅ Selalu update `sisa_waktu` di database (source of truth)
- ✅ Gunakan `session_token` untuk validasi
- ✅ Implementasi heartbeat untuk anti-cheat
- ✅ Handle edge cases (timeout, diskualifikasi)
- ✅ Ikuti STYLE_GUIDE_TRYOUT.md untuk UI

**DON'T:**
- ❌ Simpan timer hanya di client-side
- ❌ Skip validasi session
- ❌ Abaikan security checks

### 2. Ketika Mengembangkan Fitur Baru

1. **Planning**
   - Buat spesifikasi di file .md
   - Pastikan tidak mengganggu fitur Tryout yang sudah production

2. **Database**
   - Buat migration baru
   - Jangan ubah schema existing tanpa backup plan

3. **Code**
   - Ikuti pattern yang sudah ada
   - Gunakan service layer untuk logic kompleks
   - Tulis tests

4. **UI/UX**
   - Ikuti design tokens di STYLE_GUIDE_TRYOUT.md
   - Mobile-first approach
   - Aksesibilitas

### 3. File Dokumentasi Penting

| File | Deskripsi |
|------|-----------|
| `SYSTEM_ARCHITECTURE.md` | Dokumen ini - overview sistem |
| `DEPLOYMENT.md` | Panduan deployment |
| `STYLE_GUIDE_TRYOUT.md` | Design tokens & style guide |
| `backend_spec.md.resolved` | Spesifikasi backend tryout |
| `DATABASE_SETUP.md` | Setup database |
| `REDIS_SETUP.md` | Setup Redis |

---

## 🚀 Production Checklist untuk Tryout

### Pre-Launch
- [ ] Database migrations sudah dijalankan
- [ ] Redis sudah aktif dan terkonfigurasi
- [ ] Reverb WebSocket server berjalan
- [ ] Queue worker aktif
- [ ] SSL/HTTPS terkonfigurasi
- [ ] Error logging aktif
- [ ] Backup database terjadwal

### Post-Launch Monitoring
- [ ] Monitor Redis memory usage
- [ ] Monitor queue job failures
- [ ] Monitor WebSocket connections
- [ ] Monitor error logs
- [ ] Monitor response times

---

## 📞 Support & Maintenance

Untuk issues atau pertanyaan:
1. Cek error logs: `storage/logs/laravel.log`
2. Cek dokumentasi ini
3. Review DEPLOYMENT.md untuk troubleshooting

---

**Dokumen ini adalah living document dan akan terus diperbarui seiring perkembangan sistem.**
