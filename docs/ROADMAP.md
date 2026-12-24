# Milestone VBATVERSE

Rancangan disetujui. Fondasi M0 teruji. Paket Filament sudah terpasang untuk pengembangan lokal. Panel masuk M1. Perbaikan OpenSpout wajib diperiksa sebelum rilis. Kerjakan satu per satu. Setiap fitur memerlukan validasi server, otorisasi, data nyata, tes lulus dan pembaruan dokumentasi.

| Tahap | Kriteria penerimaan |
| --- | --- |
| M0 · Lingkungan | PHP 8.5 khusus proyek, Git tanpa rahasia, Composer dan npm terkunci, MySQL lokal dan pengujian terpisah, build serta tes awal lolos. |
| M1 · Akun | Daftar siswa, login, logout, reset sandi dan profil berfungsi. Admin mengelola pengguna. Siswa tidak bisa masuk panel. |
| M2 · Materi dan akses | Admin mengelola kategori, kursus, bab, teks, YouTube, paket dan periode. Uji batas waktu, pencabutan, perpanjangan dan akses langsung. |
| M3 · LMS | Katalog, pendaftaran, progres, lanjut belajar, bookmark, kuis, soal, penilaian dan riwayat dapat diuji dari panel hingga akun siswa. |
| M4 · Panel lengkap | Pengelolaan kasus dan peninjauan materi tersedia. Statistik akurat pada database kosong dan berisi. Uji penerimaan LMS dan admin. |
| M5 · Gamifikasi | XP, saldo, level, lencana, streak, peringkat dan riwayat teruji pada pengulangan, konkurensi serta pergantian hari. |
| M6 · Simulasi | Siswa mencoba kasus yang sudah ditinjau, memperoleh bukti, memilih kesimpulan, melihat evaluasi dan mengulang tanpa hadiah ganda. |
| M7 · Rilis | Audit paket, dukungan versi, akses, email, backup, uji pemulihan terisolasi, performa dan biaya operasional ditinjau sebelum peluncuran. |

Periksa masa dukungan Laravel pada setiap tahap. Rencanakan keputusan upgrade sebelum 24 Februari 2027 meskipun M7 belum tercapai. Fitur masa depan dibahas ulang setelah MVP.
