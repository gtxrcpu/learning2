<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create superadmin user
        $superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'institusi_id' => null,
            'status' => true,
        ]);

        // Create first institusi
        $institusi1 = \App\Models\Institusi::create([
            'nama' => 'Universitas Nusantara',
            'kode' => 'UNUSA',
            'alamat' => 'Jl. Pendidikan No. 123, Jakarta',
            'status' => true,
        ]);

        // Create second institusi
        $institusi2 = \App\Models\Institusi::create([
            'nama' => 'Institut Teknologi Bandung',
            'kode' => 'ITB',
            'alamat' => 'Jl. Ganesha No. 10, Bandung',
            'status' => true,
        ]);

        // Create guru users
        $guru1 = User::create([
            'name' => 'Pak Budi Santoso',
            'email' => 'guru1@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'institusi_id' => $institusi1->id,
            'status' => true,
        ]);

        $guru2 = User::create([
            'name' => 'Bu Siti Nurhaliza',
            'email' => 'guru2@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'institusi_id' => $institusi2->id,
            'status' => true,
        ]);

        // Create siswa users
        $siswa1 = User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'siswa1@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'institusi_id' => $institusi1->id,
            'status' => true,
        ]);

        $siswa2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'siswa2@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'institusi_id' => $institusi1->id,
            'status' => true,
        ]);

        $siswa3 = User::create([
            'name' => 'Rudi Hermawan',
            'email' => 'siswa3@nusabelajar.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'institusi_id' => $institusi2->id,
            'status' => true,
        ]);

        // Create first tugas - PAI (created by guru1)
        $tugas1 = \App\Models\Tugas::create([
            'institusi_id' => $institusi1->id,
            'user_id' => $guru1->id,
            'judul' => 'Tryout Pendidikan Agama Islam',
            'deskripsi' => 'Ujian Pendidikan Agama Islam untuk semester genap. Materi meliputi akhlak, toleransi, dan nilai-nilai Islam dalam kehidupan kampus.',
            'tipe' => 'ujian',
            'waktu_mulai' => now(),
            'waktu_selesai' => now()->addDays(7),
            'durasi' => 30,
            'status' => true,
            'is_free' => false,
            'price' => 150000,
            'bank_soal_count' => 10,
            'rating' => 4.20,
            'enrollment_count' => 85,
        ]);

        // Create second tugas - Matematika (created by guru2)
        $tugas2 = \App\Models\Tugas::create([
            'institusi_id' => $institusi2->id,
            'user_id' => $guru2->id,
            'judul' => 'Tryout Matematika Dasar',
            'deskripsi' => 'Ujian Matematika Dasar mencakup aljabar, geometri, dan statistika.',
            'tipe' => 'ujian',
            'waktu_mulai' => now(),
            'waktu_selesai' => now()->addDays(14),
            'durasi' => 45,
            'status' => true,
            'is_free' => false,
            'price' => 200000,
            'bank_soal_count' => 10,
            'rating' => 4.50,
            'enrollment_count' => 120,
        ]);

        // ─── Sample LATIHAN courses: free and paid ───────────────────────────

        $latihanCourses = [
            [
                'judul' => 'Bahasa Indonesia - Penguasaan UTBK',
                'deskripsi' => 'Latihan soal Bahasa Indonesia komprehensif untuk persiapan UTBK. Mencakup pemahaman bacaan, ejaan, dan tata bahasa.',
                'is_free' => true,
                'price' => null,
                'rating' => 4.80,
                'bank_soal_count' => 120,
                'enrollment_count' => 350,
                'durasi' => 60,
                'guru' => $guru1,
                'institusi' => $institusi1,
            ],
            [
                'judul' => 'Matematika - Persiapan SNBT',
                'deskripsi' => 'Kumpulan soal matematika tingkat SNBT dengan pembahasan detail. Cocok untuk calon mahasiswa.',
                'is_free' => false,
                'price' => 75000,
                'rating' => 4.70,
                'bank_soal_count' => 200,
                'enrollment_count' => 280,
                'durasi' => 90,
                'guru' => $guru2,
                'institusi' => $institusi2,
            ],
            [
                'judul' => 'Penalaran Umum - UTBK Gratis',
                'deskripsi' => 'Latihan penalaran umum gratis untuk semua siswa. Melatih kemampuan analitik dan logika.',
                'is_free' => true,
                'price' => null,
                'rating' => 4.60,
                'bank_soal_count' => 80,
                'enrollment_count' => 420,
                'durasi' => 45,
                'guru' => $guru1,
                'institusi' => $institusi1,
            ],
            [
                'judul' => 'Fisika - Bank Soal Lengkap',
                'deskripsi' => 'Bank soal fisika terlengkap mencakup mekanika, listrik, optik dengan 250+ soal dan pembahasan.',
                'is_free' => false,
                'price' => 125000,
                'rating' => 4.55,
                'bank_soal_count' => 250,
                'enrollment_count' => 195,
                'durasi' => 120,
                'guru' => $guru2,
                'institusi' => $institusi2,
            ],
            [
                'judul' => 'Kimia Dasar - Latihan Gratis',
                'deskripsi' => 'Latihan soal kimia dasar gratis untuk SMA dan persiapan kuliah.',
                'is_free' => true,
                'price' => null,
                'rating' => 4.30,
                'bank_soal_count' => 60,
                'enrollment_count' => 210,
                'durasi' => 60,
                'guru' => $guru1,
                'institusi' => $institusi1,
            ],
            [
                'judul' => 'Biologi - Persiapan UTBK Premium',
                'deskripsi' => 'Kursus biologi premium dengan 300+ soal pilihan, pembahasan video, dan latihan berbasis topik UTBK.',
                'is_free' => false,
                'price' => 150000,
                'rating' => 4.75,
                'bank_soal_count' => 300,
                'enrollment_count' => 160,
                'durasi' => 90,
                'guru' => $guru2,
                'institusi' => $institusi2,
            ],
            [
                'judul' => 'TPS Pengetahuan Kuantitatif Dasar',
                'deskripsi' => 'Latihan gratis TPS Pengetahuan Kuantitatif untuk persiapan UTBK dasar.',
                'is_free' => true,
                'price' => null,
                'rating' => 4.10,
                'bank_soal_count' => 50,
                'enrollment_count' => 175,
                'durasi' => 30,
                'guru' => $guru1,
                'institusi' => $institusi1,
            ],
        ];

        foreach ($latihanCourses as $courseData) {
            $latihan = \App\Models\Tugas::create([
                'institusi_id' => $courseData['institusi']->id,
                'user_id' => $courseData['guru']->id,
                'judul' => $courseData['judul'],
                'deskripsi' => $courseData['deskripsi'],
                'tipe' => 'latihan',
                'waktu_mulai' => null,
                'waktu_selesai' => null,
                'durasi' => $courseData['durasi'],
                'status' => true,
                'is_free' => $courseData['is_free'],
                'price' => $courseData['price'],
                'bank_soal_count' => $courseData['bank_soal_count'],
                'rating' => $courseData['rating'],
                'enrollment_count' => $courseData['enrollment_count'],
            ]);

            // Create a sesi for each latihan course
            \App\Models\Sesi::create([
                'tugas_id' => $latihan->id,
                'nama' => 'Sesi Utama - ' . $courseData['judul'],
                'jumlah_soal' => $courseData['bank_soal_count'],
            ]);
        }

        // ─── Tryout soal data ────────────────────────────────────────────────

        // Create sesi for first tugas
        $sesi1 = \App\Models\Sesi::create([
            'tugas_id' => $tugas1->id,
            'nama' => 'Sesi 1 - PAI',
            'jumlah_soal' => 0,
        ]);

        // Create sesi for second tugas
        $sesi2 = \App\Models\Sesi::create([
            'tugas_id' => $tugas2->id,
            'nama' => 'Sesi 1 - Matematika',
            'jumlah_soal' => 0,
        ]);

        // Array of 10 dummy questions
        $questions = [
            [
                'konten' => '<p>Salah satu nilai dalam pendidikan kita dengan bangsa adalah Pancasila. Dalam konteks kehidupan kampus, penerapan nilai ini terlihat pada...</p>',
                'jawaban' => [
                    ['konten' => 'Menghormati perbedaan pendapat dalam diskusi kelas', 'benar' => true],
                    ['konten' => 'Menggunakan bahasa daerah sebagai bahasa pengantar', 'benar' => false],
                    ['konten' => 'Membatasi pergaulan hanya dengan teman seagama', 'benar' => false],
                    ['konten' => 'Mengikuti semua tradisi tanpa pertimbangan', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Apa yang dimaksud dengan toleransi beragama dalam kehidupan bermasyarakat?</p>',
                'jawaban' => [
                    ['konten' => 'Saling menghormati perbedaan keyakinan', 'benar' => true],
                    ['konten' => 'Memaksakan agama kepada orang lain', 'benar' => false],
                    ['konten' => 'Tidak peduli dengan agama lain', 'benar' => false],
                    ['konten' => 'Menganggap agama sendiri paling benar', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Manakah yang termasuk perilaku jujur dalam ujian?</p>',
                'jawaban' => [
                    ['konten' => 'Mengerjakan sendiri tanpa mencontek', 'benar' => true],
                    ['konten' => 'Membuka catatan saat ujian tertutup', 'benar' => false],
                    ['konten' => 'Bertanya kepada teman saat ujian', 'benar' => false],
                    ['konten' => 'Menggunakan HP untuk mencari jawaban', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Apa makna dari sikap tanggung jawab sebagai mahasiswa?</p>',
                'jawaban' => [
                    ['konten' => 'Menyelesaikan tugas dengan baik dan tepat waktu', 'benar' => true],
                    ['konten' => 'Menyalahkan orang lain atas kegagalan', 'benar' => false],
                    ['konten' => 'Mengerjakan tugas asal-asalan', 'benar' => false],
                    ['konten' => 'Menunda-nunda pekerjaan', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Bagaimana cara menunjukkan sikap menghargai pendapat orang lain?</p>',
                'jawaban' => [
                    ['konten' => 'Mendengarkan dengan baik dan tidak memotong pembicaraan', 'benar' => true],
                    ['konten' => 'Langsung menyanggah tanpa mendengarkan', 'benar' => false],
                    ['konten' => 'Mengabaikan pendapat yang berbeda', 'benar' => false],
                    ['konten' => 'Memaksakan pendapat sendiri', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Apa yang dimaksud dengan integritas akademik?</p>',
                'jawaban' => [
                    ['konten' => 'Kejujuran dalam mengerjakan tugas dan ujian', 'benar' => true],
                    ['konten' => 'Menyalin karya orang lain', 'benar' => false],
                    ['konten' => 'Membeli tugas dari orang lain', 'benar' => false],
                    ['konten' => 'Plagiarisme dalam penulisan', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Bagaimana sikap yang baik terhadap dosen dan teman kuliah?</p>',
                'jawaban' => [
                    ['konten' => 'Sopan, santun, dan saling menghormati', 'benar' => true],
                    ['konten' => 'Acuh tak acuh', 'benar' => false],
                    ['konten' => 'Sombong dan meremehkan', 'benar' => false],
                    ['konten' => 'Individualis dan tidak peduli', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Apa pentingnya kedisiplinan dalam perkuliahan?</p>',
                'jawaban' => [
                    ['konten' => 'Membantu mencapai tujuan akademik dengan baik', 'benar' => true],
                    ['konten' => 'Tidak ada manfaatnya', 'benar' => false],
                    ['konten' => 'Hanya untuk menghindari sanksi', 'benar' => false],
                    ['konten' => 'Membuat hidup tidak bebas', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Bagaimana cara berkontribusi positif dalam kerja kelompok?</p>',
                'jawaban' => [
                    ['konten' => 'Aktif berdiskusi dan menyelesaikan bagian tugas', 'benar' => true],
                    ['konten' => 'Hanya menunggu hasil dari teman', 'benar' => false],
                    ['konten' => 'Mendominasi tanpa mendengar yang lain', 'benar' => false],
                    ['konten' => 'Tidak hadir dalam diskusi kelompok', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Apa yang harus dilakukan jika menemukan kesalahan dalam informasi yang diterima?</p>',
                'jawaban' => [
                    ['konten' => 'Mengklarifikasi dan mencari informasi yang benar', 'benar' => true],
                    ['konten' => 'Langsung menyebarkan tanpa cek', 'benar' => false],
                    ['konten' => 'Mengabaikan kesalahan tersebut', 'benar' => false],
                    ['konten' => 'Menambahkan informasi sendiri', 'benar' => false],
                ]
            ],
        ];

        // Create 10 soal for PAI with answers
        foreach ($questions as $index => $q) {
            $soal = \App\Models\Soal::create([
                'sesi_id' => $sesi1->id,
                'tipe' => 'pilihan_ganda',
                'konten' => $q['konten'],
                'poin' => 10,
                'urutan' => $index + 1,
            ]);

            foreach ($q['jawaban'] as $j) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $j['konten'],
                    'is_correct' => $j['benar'],
                ]);
            }
        }

        // Update jumlah soal in sesi1
        $sesi1->update(['jumlah_soal' => 10]);

        // Matematika questions
        $mathQuestions = [
            [
                'konten' => '<p>Jika 2x + 5 = 15, maka nilai x adalah...</p>',
                'jawaban' => [
                    ['konten' => '5', 'benar' => true],
                    ['konten' => '7', 'benar' => false],
                    ['konten' => '10', 'benar' => false],
                    ['konten' => '3', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Luas lingkaran dengan jari-jari 7 cm adalah... (π = 22/7)</p>',
                'jawaban' => [
                    ['konten' => '154 cm²', 'benar' => true],
                    ['konten' => '44 cm²', 'benar' => false],
                    ['konten' => '308 cm²', 'benar' => false],
                    ['konten' => '22 cm²', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Hasil dari 15% dari 200 adalah...</p>',
                'jawaban' => [
                    ['konten' => '30', 'benar' => true],
                    ['konten' => '20', 'benar' => false],
                    ['konten' => '50', 'benar' => false],
                    ['konten' => '15', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Jika a = 4 dan b = 3, maka a² + b² = ...</p>',
                'jawaban' => [
                    ['konten' => '25', 'benar' => true],
                    ['konten' => '49', 'benar' => false],
                    ['konten' => '7', 'benar' => false],
                    ['konten' => '12', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Mean dari data: 4, 6, 8, 10, 12 adalah...</p>',
                'jawaban' => [
                    ['konten' => '8', 'benar' => true],
                    ['konten' => '10', 'benar' => false],
                    ['konten' => '6', 'benar' => false],
                    ['konten' => '7', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Keliling persegi panjang dengan panjang 8 cm dan lebar 5 cm adalah...</p>',
                'jawaban' => [
                    ['konten' => '26 cm', 'benar' => true],
                    ['konten' => '40 cm', 'benar' => false],
                    ['konten' => '13 cm', 'benar' => false],
                    ['konten' => '20 cm', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Hasil dari √144 adalah...</p>',
                'jawaban' => [
                    ['konten' => '12', 'benar' => true],
                    ['konten' => '14', 'benar' => false],
                    ['konten' => '10', 'benar' => false],
                    ['konten' => '16', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Jika 3x - 7 = 8, maka nilai x adalah...</p>',
                'jawaban' => [
                    ['konten' => '5', 'benar' => true],
                    ['konten' => '3', 'benar' => false],
                    ['konten' => '7', 'benar' => false],
                    ['konten' => '1', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Volume kubus dengan sisi 4 cm adalah...</p>',
                'jawaban' => [
                    ['konten' => '64 cm³', 'benar' => true],
                    ['konten' => '16 cm³', 'benar' => false],
                    ['konten' => '48 cm³', 'benar' => false],
                    ['konten' => '24 cm³', 'benar' => false],
                ]
            ],
            [
                'konten' => '<p>Hasil dari 45 ÷ 9 + 3 × 2 adalah...</p>',
                'jawaban' => [
                    ['konten' => '11', 'benar' => true],
                    ['konten' => '16', 'benar' => false],
                    ['konten' => '8', 'benar' => false],
                    ['konten' => '14', 'benar' => false],
                ]
            ],
        ];

        // Create 10 soal for Matematika with answers
        foreach ($mathQuestions as $index => $q) {
            $soal = \App\Models\Soal::create([
                'sesi_id' => $sesi2->id,
                'tipe' => 'pilihan_ganda',
                'konten' => $q['konten'],
                'poin' => 10,
                'urutan' => $index + 1,
            ]);

            foreach ($q['jawaban'] as $j) {
                \App\Models\Jawaban::create([
                    'soal_id' => $soal->id,
                    'konten' => $j['konten'],
                    'is_correct' => $j['benar'],
                ]);
            }
        }

        // Update jumlah soal in sesi2
        $sesi2->update(['jumlah_soal' => 10]);
    }
}
