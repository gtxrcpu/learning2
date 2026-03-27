<?php

namespace App\Helpers;

class DummyDataGenerator
{
    public static function generateLeaderboardData()
    {
        $data = [
            [
                'id' => 'aisha-putri',
                'name' => 'Aisha Putri',
                'score' => 985,
                'email' => 'aisha.p@example.com',
                'join_date' => '2023-01-15',
                'active' => true,
                'achievement' => 'Master Strategi',
                'badge' => 'gold',
                'trend' => 'up',
                'highlight' => true,
                'avatar' => 'https://ui-avatars.com/api/?name=Aisha+Putri&background=FCD34D&color=fff'
            ],
            [
                'id' => 'dimas-pratama',
                'name' => 'Dimas Pratama',
                'score' => 962,
                'email' => 'dimas.pratama@example.com',
                'join_date' => '2023-02-10',
                'active' => true,
                'achievement' => 'Consistency Pro',
                'badge' => 'silver',
                'trend' => 'up',
                'highlight' => true,
                'avatar' => 'https://ui-avatars.com/api/?name=Dimas+Pratama&background=CBD5E1&color=fff'
            ],
            [
                'id' => 'nabila-zahra',
                'name' => 'Nabila Zahra',
                'score' => 941,
                'email' => 'nabila.z@example.com',
                'join_date' => '2023-03-05',
                'active' => true,
                'achievement' => 'Fast Learner',
                'badge' => 'bronze',
                'trend' => 'up',
                'highlight' => true,
                'avatar' => 'https://ui-avatars.com/api/?name=Nabila+Zahra&background=FDBA74&color=fff'
            ],
            [
                'id' => 'raka-aditya',
                'name' => 'Raka Aditya',
                'score' => 918,
                'email' => 'raka.aditya@example.com',
                'join_date' => '2023-01-20',
                'active' => true,
                'achievement' => 'Quiz Champion',
                'badge' => 'streak',
                'trend' => 'up',
                'highlight' => true,
                'avatar' => 'https://ui-avatars.com/api/?name=Raka+Aditya&background=random'
            ],
            [
                'id' => 'salsa-rahma',
                'name' => 'Salsa Rahma',
                'score' => 902,
                'email' => 'salsa.r@example.com',
                'join_date' => '2023-04-12',
                'active' => true,
                'achievement' => 'Top Progress',
                'badge' => 'rising',
                'trend' => 'up',
                'highlight' => true,
                'avatar' => 'https://ui-avatars.com/api/?name=Salsa+Rahma&background=random'
            ],

            [
                'id' => 'bima-kurnia',
                'name' => 'Bima Kurnia',
                'score' => 884,
                'email' => 'bima.k@example.com',
                'join_date' => '2023-05-01',
                'active' => true,
                'achievement' => 'High Accuracy',
                'badge' => 'verified',
                'trend' => 'up',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Bima+Kurnia&background=random'
            ],
            [
                'id' => 'zara-amelia',
                'name' => 'Zara Amelia',
                'score' => 869,
                'email' => 'zara.amelia@example.com',
                'join_date' => '2023-02-15',
                'active' => true,
                'achievement' => 'Focused Learner',
                'badge' => 'verified',
                'trend' => 'down',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Zara+Amelia&background=random'
            ],
            [
                'id' => 'fahri-hidayat',
                'name' => 'Fahri Hidayat',
                'score' => 842,
                'email' => 'fahri.h@example.com',
                'join_date' => '2023-03-22',
                'active' => true,
                'achievement' => 'Great Streak',
                'badge' => 'streak',
                'trend' => 'up',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Fahri+Hidayat&background=random'
            ],
            [
                'id' => 'maya-sari',
                'name' => 'Maya Sari',
                'score' => 815,
                'email' => 'maya.sari@example.com',
                'join_date' => '2023-06-10',
                'active' => true,
                'achievement' => 'Consistent',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Maya+Sari&background=random'
            ],
            [
                'id' => 'kevin-wijaya',
                'name' => 'Kevin Wijaya',
                'score' => 790,
                'email' => 'kevin.w@example.com',
                'join_date' => '2023-01-05',
                'active' => true,
                'achievement' => 'Improver',
                'badge' => 'none',
                'trend' => 'up',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Kevin+Wijaya&background=random'
            ],
            
            ['id' => 'linda-kusuma', 'name' => 'Linda Kusuma', 'score' => 775, 'email' => 'linda.k@example.com', 'join_date' => '2023-07-01', 'active' => true, 'achievement' => 'Beginner', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Linda+Kusuma&background=random'],
            ['id' => 'ahmad-dhani', 'name' => 'Ahmad Dhani', 'score' => 760, 'email' => 'ahmad.d@example.com', 'join_date' => '2023-07-05', 'active' => true, 'achievement' => 'Beginner', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Ahmad+Dhani&background=random'],
            ['id' => 'citra-dewi', 'name' => 'Citra Dewi', 'score' => 745, 'email' => 'citra.d@example.com', 'join_date' => '2023-07-10', 'active' => true, 'achievement' => 'Learner', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Citra+Dewi&background=random'],
            ['id' => 'deni-saputra', 'name' => 'Deni Saputra', 'score' => 730, 'email' => 'deni.s@example.com', 'join_date' => '2023-07-15', 'active' => true, 'achievement' => 'Learner', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Deni+Saputra&background=random'],
            ['id' => 'eka-pratiwi', 'name' => 'Eka Pratiwi', 'score' => 715, 'email' => 'eka.p@example.com', 'join_date' => '2023-07-20', 'active' => true, 'achievement' => 'Novice', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Eka+Pratiwi&background=random'],
            ['id' => 'fajar-nugraha', 'name' => 'Fajar Nugraha', 'score' => 700, 'email' => 'fajar.n@example.com', 'join_date' => '2023-07-25', 'active' => true, 'achievement' => 'Novice', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Fajar+Nugraha&background=random'],
            ['id' => 'gita-pertiwi', 'name' => 'Gita Pertiwi', 'score' => 685, 'email' => 'gita.p@example.com', 'join_date' => '2023-08-01', 'active' => true, 'achievement' => 'Starter', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Gita+Pertiwi&background=random'],
            ['id' => 'hari-susanto', 'name' => 'Hari Susanto', 'score' => 670, 'email' => 'hari.s@example.com', 'join_date' => '2023-08-05', 'active' => true, 'achievement' => 'Starter', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Hari+Susanto&background=random'],
            ['id' => 'indah-sari', 'name' => 'Indah Sari', 'score' => 655, 'email' => 'indah.s@example.com', 'join_date' => '2023-08-10', 'active' => true, 'achievement' => 'Rookie', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Indah+Sari&background=random'],
            ['id' => 'joko-widodo', 'name' => 'Joko Widodo', 'score' => 640, 'email' => 'joko.w@example.com', 'join_date' => '2023-08-15', 'active' => true, 'achievement' => 'Rookie', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Joko+Widodo&background=random'],
            ['id' => 'kartika-putri', 'name' => 'Kartika Putri', 'score' => 625, 'email' => 'kartika.p@example.com', 'join_date' => '2023-08-20', 'active' => true, 'achievement' => 'Newbie', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Kartika+Putri&background=random'],
            ['id' => 'lukman-hakim', 'name' => 'Lukman Hakim', 'score' => 610, 'email' => 'lukman.h@example.com', 'join_date' => '2023-08-25', 'active' => true, 'achievement' => 'Newbie', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Lukman+Hakim&background=random'],
            ['id' => 'mira-santoso', 'name' => 'Mira Santoso', 'score' => 595, 'email' => 'mira.s@example.com', 'join_date' => '2023-09-01', 'active' => true, 'achievement' => 'Student', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Mira+Santoso&background=random'],
            ['id' => 'nanda-putra', 'name' => 'Nanda Putra', 'score' => 580, 'email' => 'nanda.p@example.com', 'join_date' => '2023-09-05', 'active' => true, 'achievement' => 'Student', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Nanda+Putra&background=random'],
            ['id' => 'olivia-chen', 'name' => 'Olivia Chen', 'score' => 565, 'email' => 'olivia.c@example.com', 'join_date' => '2023-09-10', 'active' => true, 'achievement' => 'Member', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Olivia+Chen&background=random'],
            ['id' => 'putra-wijaya', 'name' => 'Putra Wijaya', 'score' => 550, 'email' => 'putra.w@example.com', 'join_date' => '2023-09-15', 'active' => true, 'achievement' => 'Member', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Putra+Wijaya&background=random'],
            ['id' => 'qori-ahmad', 'name' => 'Qori Ahmad', 'score' => 535, 'email' => 'qori.a@example.com', 'join_date' => '2023-09-20', 'active' => true, 'achievement' => 'User', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Qori+Ahmad&background=random'],
            ['id' => 'ratna-sari', 'name' => 'Ratna Sari', 'score' => 520, 'email' => 'ratna.s@example.com', 'join_date' => '2023-09-25', 'active' => true, 'achievement' => 'User', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Ratna+Sari&background=random'],
            ['id' => 'sandy-kurniawan', 'name' => 'Sandy Kurniawan', 'score' => 505, 'email' => 'sandy.k@example.com', 'join_date' => '2023-10-01', 'active' => true, 'achievement' => 'Participant', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Sandy+Kurniawan&background=random'],
            ['id' => 'tina-melati', 'name' => 'Tina Melati', 'score' => 490, 'email' => 'tina.m@example.com', 'join_date' => '2023-10-05', 'active' => true, 'achievement' => 'Participant', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Tina+Melati&background=random'],
            ['id' => 'usman-ali', 'name' => 'Usman Ali', 'score' => 475, 'email' => 'usman.a@example.com', 'join_date' => '2023-10-10', 'active' => true, 'achievement' => 'Newcomer', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Usman+Ali&background=random'],
            ['id' => 'vivi-anggraeni', 'name' => 'Vivi Anggraeni', 'score' => 460, 'email' => 'vivi.a@example.com', 'join_date' => '2023-10-15', 'active' => true, 'achievement' => 'Newcomer', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Vivi+Anggraeni&background=random'],
            ['id' => 'wahyu-setiawan', 'name' => 'Wahyu Setiawan', 'score' => 445, 'email' => 'wahyu.s@example.com', 'join_date' => '2023-10-20', 'active' => true, 'achievement' => 'Visitor', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Wahyu+Setiawan&background=random'],
            ['id' => 'xenia-putri', 'name' => 'Xenia Putri', 'score' => 430, 'email' => 'xenia.p@example.com', 'join_date' => '2023-10-25', 'active' => true, 'achievement' => 'Visitor', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Xenia+Putri&background=random'],
            ['id' => 'yoga-pratama', 'name' => 'Yoga Pratama', 'score' => 415, 'email' => 'yoga.p@example.com', 'join_date' => '2023-11-01', 'active' => true, 'achievement' => 'Guest', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Yoga+Pratama&background=random'],
            ['id' => 'zainal-abidin', 'name' => 'Zainal Abidin', 'score' => 400, 'email' => 'zainal.a@example.com', 'join_date' => '2023-11-05', 'active' => true, 'achievement' => 'Guest', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=Zainal+Abidin&background=random'],
            
            [
                'id' => 'zero-score-user',
                'name' => 'New User Zero',
                'score' => 0,
                'email' => 'new.zero@example.com',
                'join_date' => '2023-12-01',
                'active' => true,
                'achievement' => 'Just Joined',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=New+User&background=random'
            ],
            [
                'id' => 'long-name-user',
                'name' => 'Muhammad Rizky Fathurrahman Al-Ghazali bin Abdullah',
                'score' => 350,
                'email' => 'long.name@example.com',
                'join_date' => '2023-11-15',
                'active' => true,
                'achievement' => 'Long Name Test',
                'badge' => 'none',
                'trend' => 'up',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Muhammad+Rizky&background=random'
            ],
            [
                'id' => 'special-char-user',
                'name' => 'O\'Connor & Sons <script>',
                'score' => 500,
                'email' => 'oconnor@example.com',
                'join_date' => '2023-11-20',
                'active' => true,
                'achievement' => 'Special Chars',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=O+Connor&background=random'
            ],
            [
                'id' => 'emoji-user',
                'name' => 'Sarah ✨ Star 🌟',
                'score' => 600,
                'email' => 'sarah.star@example.com',
                'join_date' => '2023-11-25',
                'active' => true,
                'achievement' => 'Emoji Lover',
                'badge' => 'rising',
                'trend' => 'up',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Star&background=random'
            ],

            [
                'id' => 'negative-score',
                'name' => 'Minus One',
                'score' => -100,
                'email' => 'minus@example.com',
                'join_date' => '2023-12-05',
                'active' => true,
                'achievement' => 'Underachiever',
                'badge' => 'none',
                'trend' => 'down',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Minus+One&background=random',
                'peringkat_sebelumnya' => -2
            ],
            [
                'id' => 'future-date',
                'name' => 'Future Traveller',
                'score' => 100,
                'email' => 'future@example.com',
                'join_date' => '2050-01-01',
                'active' => true,
                'achievement' => 'Time Traveler',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Future+Traveller&background=random',
                'nomor_induk' => 'ABC123',
                'kelas' => 'XIII',
                'jurusan' => 'Unknown',
                'peringkat_sebelumnya' => 999
            ],
            [
                'id' => 'inactive-user',
                'name' => 'Inactive User',
                'score' => 800,
                'email' => 'inactive@example.com',
                'join_date' => '2023-01-01',
                'active' => false,
                'achievement' => 'Ghost',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Inactive+User&background=random',
                'kelas' => null
            ],
            [
                'id' => 'missing-fields',
                'name' => '',
                'score' => 50,
                'email' => 'no.name@example.com',
                'join_date' => '2023-12-10',
                'active' => true,
                'achievement' => 'Nameless',
                'badge' => 'none',
                'trend' => 'stable',
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=No+Name&background=random',
                'nomor_induk' => '',
                'kelas' => '',
                'jurusan' => '',
                'peringkat_sebelumnya' => null
            ],
            [
                'id' => 'null-values',
                'name' => 'Null Values',
                'score' => 123,
                'email' => null,
                'join_date' => null,
                'active' => true,
                'achievement' => null,
                'badge' => null,
                'trend' => null,
                'highlight' => false,
                'avatar' => 'https://ui-avatars.com/api/?name=Null+Values&background=random',
                'nomor_induk' => null,
                'kelas' => null,
                'jurusan' => null,
                'peringkat_sebelumnya' => null
            ],

            ['id' => 'user-41', 'name' => 'User 41', 'score' => 390, 'email' => 'user41@ex.com', 'join_date' => '2023-11-10', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+41&background=random'],
            ['id' => 'user-42', 'name' => 'User 42', 'score' => 380, 'email' => 'user42@ex.com', 'join_date' => '2023-11-11', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+42&background=random'],
            ['id' => 'user-43', 'name' => 'User 43', 'score' => 370, 'email' => 'user43@ex.com', 'join_date' => '2023-11-12', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+43&background=random'],
            ['id' => 'user-44', 'name' => 'User 44', 'score' => 360, 'email' => 'user44@ex.com', 'join_date' => '2023-11-13', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+44&background=random'],
            ['id' => 'user-45', 'name' => 'User 45', 'score' => 350, 'email' => 'user45@ex.com', 'join_date' => '2023-11-14', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+45&background=random'],
            ['id' => 'user-46', 'name' => 'User 46', 'score' => 340, 'email' => 'user46@ex.com', 'join_date' => '2023-11-15', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+46&background=random'],
            ['id' => 'user-47', 'name' => 'User 47', 'score' => 330, 'email' => 'user47@ex.com', 'join_date' => '2023-11-16', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+47&background=random'],
            ['id' => 'user-48', 'name' => 'User 48', 'score' => 320, 'email' => 'user48@ex.com', 'join_date' => '2023-11-17', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'down', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+48&background=random'],
            ['id' => 'user-49', 'name' => 'User 49', 'score' => 310, 'email' => 'user49@ex.com', 'join_date' => '2023-11-18', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'up', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+49&background=random'],
            ['id' => 'user-50', 'name' => 'User 50', 'score' => 300, 'email' => 'user50@ex.com', 'join_date' => '2023-11-19', 'active' => true, 'achievement' => 'Basic', 'badge' => 'none', 'trend' => 'stable', 'highlight' => false, 'avatar' => 'https://ui-avatars.com/api/?name=User+50&background=random'],
        ];

        $kelasOptions = [
            'X IPA 1',
            'X IPA 2',
            'X IPS 1',
            'XI IPA 1',
            'XI IPS 1',
            'XI IPA 2',
            'XII IPA 1',
            'XII IPS 1'
        ];

        $jurusanOptions = [
            'IPA',
            'IPS',
            'Bahasa',
            'RPL',
            'TKJ',
            'AKL',
            'BDP',
            'OTKP'
        ];

        $data = array_map(function ($entry, $index) use ($kelasOptions, $jurusanOptions) {
            if (!array_key_exists('nomor_induk', $entry)) {
                $entry['nomor_induk'] = sprintf('23%04d', $index + 1);
            }

            if (!array_key_exists('kelas', $entry)) {
                $entry['kelas'] = $kelasOptions[$index % count($kelasOptions)];
            }

            if (!array_key_exists('jurusan', $entry)) {
                $entry['jurusan'] = $jurusanOptions[$index % count($jurusanOptions)];
            }

            if (!array_key_exists('peringkat_sebelumnya', $entry)) {
                $entry['peringkat_sebelumnya'] = max(1, ($index + 1) + (($index % 7) - 3));
            }

            return $entry;
        }, $data, array_keys($data));

        return $data;
    }
}
