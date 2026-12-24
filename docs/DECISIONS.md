# Catatan keputusan

## Ditetapkan pengguna · 24 Desember 2026

- Laravel 12, monolit MySQL, Blade, Livewire, Alpine, Tailwind, Vite dan Filament. Pengembangan Rp0 di Windows RAM 8 GB. Tidak menggunakan API AI berbayar.
- Selesaikan LMS dan panel admin terlebih dahulu agar pengajar dapat mengisi materi. Simulator siswa menyusul.
- Kursus terbagi gratis dan premium. Satu langganan bulanan aktif membuka semua kursus premium. Admin mengaktifkan manual.
- Video melalui tautan YouTube unlisted. Risiko tautan dapat dibagikan diterima. Tidak ada penyimpanan video lokal untuk MVP.
- Rancangan memerlukan persetujuan sebelum writing-plans dan implementasi bertahap dengan TDD.

## Usulan teknis untuk ditinjau

- Pertahankan lokasi folder aktif. Gunakan PHP 8.5 khusus proyek untuk memenuhi composer.lock dan rentang Laravel 12. Rencanakan evaluasi upgrade sebelum dukungan keamanan berakhir.
- Pengajar memakai akun admin. Katalog publik, isi memerlukan pendaftaran. Kedaluwarsa menutup akses premium dan mempertahankan riwayat.
- Aktivasi satu bulan kalender. Waktu simpan UTC, kalender pengguna Asia/Jakarta. Satu kuis pilihan tunggal per pelajaran, nilai lulus awal 70%, pengulangan tanpa batas. Progres kursus berdasarkan penyelesaian pelajaran.
- Nilai hadiah, level, streak, lencana dan peringkat di [aturan permainan](GAME_MECHANICS.md) masih usulan. Hadiah tidak dibagikan surut otomatis.

Dokumen utama berisi [perbandingan pendekatan dan kriteria selesai](superpowers/specs/2026-12-24-vbatverse-mvp-design.md). Catat persetujuan atau revisi berikut tanggalnya sebelum berpindah tahap.

## Persetujuan M0 · 24 Desember 2026

Pemilik menyetujui rancangan dan rencana M0, PHP 8.5 khusus proyek dan pengerjaan langsung dengan satu tinjauan akhir. PHP 8.5.14 NTS x64 tersedia di .tools/php85 untuk sesi PowerShell proyek. PHP global dan Laragon dipertahankan.

## Persetujuan M1 · 24 Desember 2026

Pengguna menyetujui implementasi langsung, satu tinjauan akhir, Apache khusus proyek 127.0.0.1:8085, MySQL 3307, akun siswa dan Filament Pengguna. Admin dibuat lewat terminal lokal. Tidak ada sandi admin di repository. Gunakan Mailpit untuk email pengembangan. Konfigurasi Apache utama di port 80 tetap utuh.

## Persetujuan M2 · 24 Desember 2026

Pengguna menyetujui [rencana M2](superpowers/plans/2026-12-24-m2-learning.md), enam resource Filament dan pengujian siswa per tautan dengan satu tinjauan akhir. Pendaftaran kursus dimajukan dari M3. Satu langganan aktif membuka seluruh kursus premium setelah pendaftaran masing-masing. Periode dihitung menurut kalender Jakarta dan disimpan dalam UTC. Tanggal akhir tidak termasuk masa aktif. Pencabutan mengakhiri seluruh sisa periode. Video memakai ID YouTube dari tautan unlisted yang diperiksa pengajar. Katalog, progres, bookmark dan kuis tetap di M3.

## Persetujuan M3 · 24 Desember 2026

Pengguna meminta pengisian data contoh lokal dan menyetujui [rencana M3](superpowers/plans/2026-12-24-m3-lms.md) dengan eksekusi langsung dan satu tinjauan akhir. Cakupan meliputi katalog, progres, bookmark, kuis Filament, seeder kuis draf, penilaian dan riwayat siswa.

## Persetujuan M4 · 24 Desember 2026

Pengguna menyetujui [rencana M4](superpowers/plans/2026-12-24-m4-admin.md) untuk statistik, kasus, seeder draf Misi 01, tinjauan teknis dan uji penerimaan LMS secara langsung dengan satu tinjauan akhir. Status publikasi materi lama dipertahankan. Kasus tetap draf hingga simulator siswa siap.

## Pelaksanaan M5 · 24 Desember 2026

Pengguna mengarahkan pelaksanaan langsung tanpa putaran persetujuan baru. [Rencana M5](superpowers/plans/2026-12-24-m5-rewards.md) memakai angka dari rancangan MVP dan GAME_MECHANICS. Penyelesaian pelajaran baru bernilai 10 XP, kelulusan kuis bernilai 20 XP dan 2 koin. Nilai ini dipilih dari usulan proyek oleh pelaksana. Peringkat menampilkan alias otomatis. Hasil lama tidak diberi hadiah surut. Hadiah untuk simulasi menunggu M6.
