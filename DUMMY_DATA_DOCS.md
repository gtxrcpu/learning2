# Dokumentasi Data Dummy Leaderboard

Dokumen ini menjelaskan struktur, skema, dan skenario penggunaan data dummy yang dihasilkan oleh class `App\Helpers\DummyDataGenerator`.

## Skema Data

Setiap entri dalam array data dummy memiliki struktur sebagai berikut:

| Field | Tipe | Deskripsi |
|-------|------|-----------|
| `id` | string | Identifier unik untuk user (slug-like) |
| `name` | string | Nama lengkap user |
| `score` | integer | Skor total user |
| `email` | string | Alamat email user |
| `join_date` | string | Tanggal bergabung (Format: Y-m-d) |
| `active` | boolean | Status keaktifan akun |
| `achievement` | string/null | Judul pencapaian utama user |
| `badge` | string/null | Tipe badge (gold, silver, bronze, streak, rising, verified, none) |
| `trend` | string/null | Tren performa (up, down, stable) |
| `highlight` | boolean | Flag untuk highlight UI (biasanya untuk top rank) |
| `avatar` | string | URL gambar profil user |
| `nomor_induk` | string/null | Nomor induk siswa (bisa kosong/invalid untuk edge case) |
| `kelas` | string/null | Kelas siswa (contoh: X IPA 1) |
| `jurusan` | string/null | Jurusan siswa (contoh: IPA, IPS, RPL) |
| `peringkat_sebelumnya` | integer/null | Peringkat periode sebelumnya |

## Skenario Data

Data yang digenerate mencakup 50+ entri yang terbagi dalam beberapa kategori untuk keperluan testing yang komprehensif:

### 1. Top Tier (Valid High Scores)
- **Karakteristik**: Skor tinggi (>900), data lengkap, memiliki badge prestasi (gold/silver/bronze).
- **Kegunaan Testing**: Memastikan tampilan podium dan urutan ranking teratas berfungsi dengan benar.

### 2. Middle Tier (Standard Valid Data)
- **Karakteristik**: Skor menengah, variasi badge dan trend.
- **Kegunaan Testing**: Memastikan list view render dengan benar, pagination, dan filtering.

### 3. Edge Cases
- **Skor 0**: User baru tanpa skor.
- **Nama Panjang**: User dengan nama sangat panjang untuk tes text-overflow/wrapping.
- **Karakter Spesial**: Nama dengan karakter asing atau potensi script injection (XSS test).
- **Emoji**: Nama dengan emoji.

### 4. Invalid / Problematic Data
- **Skor Negatif**: Menguji handling visual progress bar (harus 0%).
- **Tanggal Masa Depan**: Menguji logika waktu.
- **User Tidak Aktif**: Menguji filtering status user.
- **Data Kosong/Null**: Menguji null safety pada tampilan (tidak error saat render).

## Cara Penggunaan

Gunakan helper class di controller Anda:

```php
use App\Helpers\DummyDataGenerator;

public function index() {
    $data = DummyDataGenerator::generateLeaderboardData();
    // Lakukan sorting atau manipulasi lain
    return view('leaderboard', ['entries' => $data]);
}
```
