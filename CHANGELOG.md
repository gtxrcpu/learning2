# Changelog

## 2026-02-02
### Added
- Kolom state pada tryout_siswa (JSON nullable) dan indeks pendukung performa
- Cache tryout index dan cover agar respons lebih cepat

### Changed
- Redirect login siswa langsung ke halaman utama
- Tryout index memakai agregasi jumlah soal tanpa eager load penuh
- Penghitungan progress tryout memakai count yang sudah dimuat

### Fixed
- Validasi payload state sebelum insert tryout siswa
- QueryException terkait kolom state pada tryout_siswa
