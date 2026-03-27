# Requirements Document: Pengujian Komprehensif Modul Tryout

## Introduction

Dokumen ini mendefinisikan requirements untuk pengujian komprehensif terhadap modul tryout dalam sistem pembelajaran online. Pengujian mencakup fitur input soal (single dan bulk), input jawaban, validasi data, proses penyimpanan, log aktivitas, performa sistem, dan integritas data. Hasil pengujian akan didokumentasikan dalam format markdown untuk review sebelum deployment ke production.

## Glossary

- **System**: Aplikasi Laravel untuk sistem pembelajaran online dengan modul tryout
- **Tryout_Module**: Modul yang menangani pembuatan, pengerjaan, dan penilaian tryout/ujian
- **Soal**: Pertanyaan dalam tryout (pilihan ganda atau essay)
- **Jawaban**: Opsi jawaban untuk soal pilihan ganda
- **Pengumpulan**: Record jawaban siswa untuk soal tertentu
- **Bulk_Mode**: Fitur upload soal dalam jumlah banyak sekaligus melalui file Excel/CSV/Word
- **Single_Mode**: Fitur input soal satu per satu melalui form
- **Activity_Log**: Record aktivitas pengguna dalam sistem
- **Database_Transaction**: Operasi database yang harus berhasil atau gagal secara atomik
- **Response_Time**: Waktu yang dibutuhkan sistem untuk merespon request
- **Data_Integrity**: Konsistensi dan keakuratan data dalam database
- **Test_Report**: Dokumen markdown yang berisi hasil pengujian

## Requirements

### Requirement 1: Pengujian Input Soal Single Mode

**User Story:** Sebagai tester, saya ingin menguji fitur input soal satu per satu, sehingga dapat memastikan validasi data dan penyimpanan berfungsi dengan benar.

#### Acceptance Criteria

1. WHEN tester membuat soal pilihan ganda dengan data valid THEN THE System SHALL menyimpan soal ke database dengan semua field terisi benar
2. WHEN tester membuat soal essay dengan data valid THEN THE System SHALL menyimpan soal ke database tanpa jawaban pilihan ganda
3. WHEN tester mencoba input soal dengan pertanyaan kosong THEN THE System SHALL menolak input dan menampilkan pesan error validasi
4. WHEN tester mencoba input soal pilihan ganda dengan kurang dari 2 opsi jawaban THEN THE System SHALL menolak input dan menampilkan pesan error
5. WHEN tester mencoba input soal pilihan ganda tanpa menandai jawaban benar THEN THE System SHALL menolak input dan menampilkan pesan error
6. WHEN tester upload gambar untuk soal dengan format valid (jpg, png) THEN THE System SHALL menyimpan gambar dan menyimpan path-nya di database
7. WHEN tester upload gambar dengan format invalid THEN THE System SHALL menolak upload dan menampilkan pesan error
8. WHEN soal berhasil disimpan THEN THE System SHALL mengupdate jumlah_soal di tabel sesi
9. WHEN soal berhasil disimpan THEN THE System SHALL mencatat aktivitas di activity_logs

### Requirement 2: Pengujian Input Soal Bulk Mode

**User Story:** Sebagai tester, saya ingin menguji fitur bulk upload soal, sehingga dapat memastikan parsing file, validasi batch, dan performa sistem berjalan optimal.

#### Acceptance Criteria

1. WHEN tester upload file Excel (.xlsx) dengan format valid THEN THE System SHALL mem-parse semua soal dengan benar
2. WHEN tester upload file CSV dengan delimiter pipe (|) THEN THE System SHALL mem-parse semua soal dengan benar
3. WHEN tester upload file Word (.docx) dengan format valid THEN THE System SHALL mem-parse semua soal dengan benar
4. WHEN tester upload file dengan format header tidak sesuai THEN THE System SHALL menolak file dan menampilkan pesan error spesifik
5. WHEN file berisi soal duplikat dengan database THEN THE System SHALL menandai soal tersebut sebagai invalid dalam preview
6. WHEN file berisi soal duplikat dalam file yang sama THEN THE System SHALL menandai soal tersebut sebagai invalid dalam preview
7. WHEN file berisi soal dengan kunci jawaban tidak valid (bukan A-E) THEN THE System SHALL menandai soal tersebut sebagai invalid
8. WHEN file berisi soal dengan opsi jawaban kosong THEN THE System SHALL menandai soal tersebut sebagai invalid
9. WHEN tester konfirmasi upload setelah preview THEN THE System SHALL menyimpan hanya soal yang valid ke database
10. WHEN bulk upload berhasil THEN THE System SHALL menyimpan backup file di storage dengan retention 30 hari
11. WHEN bulk upload berhasil THEN THE System SHALL mencatat jumlah soal berhasil dan gagal
12. WHEN bulk upload dengan 100 soal valid THEN THE System SHALL menyelesaikan proses dalam waktu kurang dari 10 detik

### Requirement 3: Pengujian Input dan Validasi Jawaban Siswa

**User Story:** Sebagai tester, saya ingin menguji fitur input jawaban siswa, sehingga dapat memastikan semua tipe jawaban tersimpan dengan benar.

#### Acceptance Criteria

1. WHEN siswa menjawab soal pilihan ganda single answer THEN THE System SHALL menyimpan jawaban_id di tabel pengumpulan
2. WHEN siswa menjawab soal pilihan ganda multiple answer THEN THE System SHALL menyimpan semua jawaban_id yang dipilih
3. WHEN siswa mengubah jawaban yang sudah ada THEN THE System SHALL mengupdate record pengumpulan yang ada
4. WHEN siswa menjawab soal essay THEN THE System SHALL menyimpan teks jawaban di field jawaban_essay
5. WHEN siswa mengirim jawaban dengan session_token tidak valid THEN THE System SHALL menolak request dengan status 403
6. WHEN siswa mengirim jawaban THEN THE System SHALL mengupdate sisa_waktu di tryout_siswa
7. WHEN siswa mengirim jawaban THEN THE System SHALL mengupdate last_activity timestamp
8. WHEN siswa mengirim jawaban THEN THE System SHALL mengupdate state dengan last_answer_at dan last_question

### Requirement 4: Pengujian Proses Penyimpanan Database

**User Story:** Sebagai tester, saya ingin menguji integritas transaksi database, sehingga dapat memastikan tidak ada data corrupt atau inconsistent.

#### Acceptance Criteria

1. WHEN soal baru dibuat THEN THE System SHALL menyimpan data ke tabel soal dan jawaban dalam satu transaksi
2. WHEN transaksi gagal di tengah proses THEN THE System SHALL rollback semua perubahan
3. WHEN soal dihapus THEN THE System SHALL menghapus semua jawaban terkait (cascade delete)
4. WHEN soal dihapus THEN THE System SHALL mengupdate jumlah_soal di tabel sesi
5. WHEN tryout selesai THEN THE System SHALL menghitung nilai dan menyimpan ke tryout_siswa secara atomik
6. WHEN multiple siswa menjawab soal bersamaan THEN THE System SHALL menangani race condition dengan benar
7. WHEN data disimpan THEN THE System SHALL memastikan foreign key constraints terpenuhi
8. WHEN data disimpan THEN THE System SHALL memastikan tipe data sesuai dengan schema database

### Requirement 5: Pengujian Activity Logging

**User Story:** Sebagai tester, saya ingin memverifikasi activity logging, sehingga dapat memastikan semua transaksi tercatat dengan lengkap.

#### Acceptance Criteria

1. WHEN soal baru dibuat THEN THE System SHALL mencatat log dengan action 'created' dan model_type 'Soal'
2. WHEN soal diupdate THEN THE System SHALL mencatat log dengan old_values dan new_values
3. WHEN soal dihapus THEN THE System SHALL mencatat log dengan action 'deleted'
4. WHEN siswa submit jawaban THEN THE System SHALL mencatat log aktivitas pengumpulan
5. WHEN tryout dimulai THEN THE System SHALL mencatat log dengan waktu_mulai
6. WHEN tryout selesai THEN THE System SHALL mencatat log dengan waktu_selesai dan total_nilai
7. WHEN log dicatat THEN THE System SHALL menyimpan ip_address dan user_agent
8. WHEN log dicatat THEN THE System SHALL memfilter data sensitif seperti password

### Requirement 6: Pengujian Performa Response Time

**User Story:** Sebagai tester, saya ingin mengukur performa sistem, sehingga dapat memastikan response time memenuhi standar yang ditetapkan.

#### Acceptance Criteria

1. WHEN request untuk menampilkan daftar tryout THEN THE System SHALL merespon dalam waktu kurang dari 500ms
2. WHEN request untuk memulai tryout THEN THE System SHALL merespon dalam waktu kurang dari 1 detik
3. WHEN request untuk menyimpan jawaban single THEN THE System SHALL merespon dalam waktu kurang dari 300ms
4. WHEN request untuk bulk upload 100 soal THEN THE System SHALL merespon dalam waktu kurang dari 10 detik
5. WHEN request untuk menghitung hasil tryout THEN THE System SHALL merespon dalam waktu kurang dari 2 detik
6. WHEN sistem menggunakan cache Redis THEN THE System SHALL mengurangi response time minimal 30%
7. WHEN query database dieksekusi THEN THE System SHALL menggunakan index yang tepat untuk performa optimal

### Requirement 7: Pengujian Integritas Data

**User Story:** Sebagai tester, saya ingin memverifikasi integritas data, sehingga dapat memastikan tidak ada data yang hilang atau corrupt.

#### Acceptance Criteria

1. WHEN soal disimpan dengan jawaban THEN THE System SHALL memastikan semua jawaban memiliki soal_id yang valid
2. WHEN pengumpulan disimpan THEN THE System SHALL memastikan tryout_siswa_id, soal_id, dan jawaban_id valid
3. WHEN jumlah_soal diupdate di sesi THEN THE System SHALL memastikan nilai sama dengan COUNT soal aktual
4. WHEN nilai tryout dihitung THEN THE System SHALL memastikan total_nilai sesuai dengan sum nilai pengumpulan
5. WHEN soal pilihan ganda multiple answer disimpan THEN THE System SHALL memastikan minimal 2 jawaban benar
6. WHEN tryout selesai THEN THE System SHALL memastikan semua pengumpulan memiliki nilai (bukan NULL)
7. WHEN data di-query THEN THE System SHALL memastikan tidak ada orphaned records (foreign key tidak valid)

### Requirement 8: Pengujian Edge Cases dan Error Handling

**User Story:** Sebagai tester, saya ingin menguji edge cases, sehingga dapat memastikan sistem robust terhadap input tidak normal.

#### Acceptance Criteria

1. WHEN file bulk upload berukuran sangat besar (>4MB) THEN THE System SHALL menolak file dan menampilkan pesan error
2. WHEN siswa mencoba akses tryout orang lain THEN THE System SHALL menolak dengan status 403
3. WHEN siswa mencoba submit jawaban setelah waktu habis THEN THE System SHALL menolak dan redirect ke hasil
4. WHEN siswa mencoba submit jawaban untuk tryout yang sudah selesai THEN THE System SHALL menolak request
5. WHEN koneksi database terputus saat transaksi THEN THE System SHALL menangani error dengan graceful dan log error
6. WHEN file bulk upload corrupt atau tidak bisa dibaca THEN THE System SHALL menampilkan pesan error yang jelas
7. WHEN soal memiliki karakter special atau emoji THEN THE System SHALL menyimpan dan menampilkan dengan benar
8. WHEN jawaban essay sangat panjang (>10000 karakter) THEN THE System SHALL menangani dengan benar atau validasi

### Requirement 9: Dokumentasi Hasil Pengujian

**User Story:** Sebagai tester, saya ingin membuat dokumentasi hasil pengujian, sehingga stakeholder dapat review sebelum deployment.

#### Acceptance Criteria

1. THE Test_Report SHALL berisi ringkasan eksekutif dengan status keseluruhan pengujian
2. THE Test_Report SHALL berisi daftar lengkap test cases yang dijalankan dengan status pass/fail
3. THE Test_Report SHALL berisi daftar bug yang ditemukan dengan severity level
4. THE Test_Report SHALL berisi hasil pengukuran performa dengan grafik atau tabel
5. THE Test_Report SHALL berisi hasil verifikasi integritas data dengan query validation
6. THE Test_Report SHALL berisi hasil pengujian activity logging dengan sample logs
7. THE Test_Report SHALL berisi rekomendasi perbaikan berdasarkan temuan
8. THE Test_Report SHALL berisi kesimpulan apakah sistem siap untuk production deployment
9. THE Test_Report SHALL disimpan dalam format markdown (.md) di root project
10. THE Test_Report SHALL mencantumkan tanggal pengujian, tester, dan environment yang digunakan
