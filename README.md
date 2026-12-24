# VBATVERSE

Platform belajar servis HP berbasis Laravel dengan kursus, kuis, progres, gamifikasi dan simulasi diagnosis berbasis pilihan.

**Status 24 Desember 2026** · Starter Laravel 12 dan draf rancangan. Belum ada fitur MVP yang diimplementasikan. Tahap berikutnya menunggu persetujuan rancangan.

## Mulai di sini

1. Baca [hasil audit lingkungan](docs/PROGRESS.md) dan [keputusan pengguna](docs/DECISIONS.md).
2. Tinjau [rancangan teknis MVP](docs/superpowers/specs/2026-12-24-vbatverse-mvp-design.md) dan [milestone](docs/ROADMAP.md).
3. Ikuti [panduan repositori](AGENTS.md) untuk sesi pengembangan berikutnya. Prioritaskan LMS dan panel admin.

## Lingkungan yang diusulkan

Windows, PHP 8.5.x khusus proyek, Composer 2, MySQL 8.4, Node.js yang sesuai Vite 7 dan npm. Starter belum memiliki vendor, node_modules atau .env pada audit awal. Versi PHP aktif dan PHP Laragon memiliki kendala berbeda. Periksa [audit](docs/PROGRESS.md) sebelum instalasi.

Jangan langsung menjalankan composer setup karena skripnya memanggil migrasi paksa. Pada M0, verifikasi PHP yang dipakai Composer dan Artisan, pisahkan database pengembangan dan pengujian, lalu uji dependency, aset dan tes awal. Gunakan proses server dan Vite terpisah di Windows. Petunjuk instalasi teruji akan ditambahkan setelah M0.

## Peta dokumentasi

- [Tujuan dan pengguna](docs/PROJECT_OVERVIEW.md)
- [Arsitektur monolit](docs/ARCHITECTURE.md)
- [Relasi database](docs/DATABASE.md)
- [Aturan permainan](docs/GAME_MECHANICS.md)
- [Contoh Misi 01 yang menunggu pemeriksaan teknisi](misi-pertama.md)

Laravel menggunakan [lisensi MIT](https://opensource.org/licenses/MIT).
