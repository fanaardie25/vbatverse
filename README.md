# VBATVERSE

Platform belajar servis HP berbasis Laravel. Pengajar mengelola kursus dan meninjau kasus diagnosis di panel admin. Siswa menggunakan katalog, progres, bookmark dan kuis. Langganan bulanan diaktifkan secara manual.

## Hadiah belajar

- Masuk sebagai siswa dan buka [Hadiah saya](http://127.0.0.1:8085/rewards) dari profil. Halaman ini memuat XP, level, saldo koin, hari belajar beruntun, lencana dan riwayat pribadi. Riwayat tetap tersedia setelah langganan berakhir.
- Selesaikan pelajaran baru untuk mendapat **10 XP**. Lulus kuis untuk mendapat **20 XP dan 2 koin**. Setiap pelajaran dan kuis hanya memberi hadiah sekali. Hasil sebelum M5 tidak otomatis memperoleh hadiah. Setiap 100 XP menaikkan level satu tingkat.
- Lulus lagi pada percobaan baru bisa menjaga hari belajar beruntun. Hitungan mengikuti waktu Jakarta dan terputus setelah satu hari penuh tanpa aktivitas yang memenuhi syarat.
- [Papan peringkat](http://127.0.0.1:8085/leaderboard) menampilkan hingga sepuluh siswa aktif dengan XP tertinggi. Cocokkan alias publik dengan alias di halaman hadiah pribadi. Peringkat kosong sampai ada siswa aktif yang mendapat XP.

## Dashboard dan tinjauan teknis

- [Dashboard admin](http://127.0.0.1:8085/admin) menghitung siswa berstatus aktif, kursus terbit, semua pendaftaran tersimpan dan siswa aktif unik dengan langganan yang berlaku. Akun contoh aktif ikut dihitung. Muat ulang halaman untuk melihat perubahan.
- Di [Kasus diagnosis](http://127.0.0.1:8085/admin/simulation-cases), pilih pelajaran, catat keluhan, kondisi awal dan fakta yang diketahui pengajar. Tambahkan pertanyaan, tindakan dan pilihan diagnosis. Gunakan kode unik per pilihan. Isi hasil pemeriksaan dan kode bukti bila pilihan menghasilkan bukti. Masukkan setiap kode bukti wajib lalu tekan Enter. Draf boleh disimpan bertahap.
- Tinjau kasus setelah setiap bukti wajib dapat diperoleh melalui pertanyaan atau tindakan yang memiliki hasil dan tepat satu diagnosis ditandai benar. Diagnosis tidak dapat menghasilkan bukti.
- Pilih **Tinjau** pada pelajaran, kuis atau kasus. Periksa seluruh isi bersama teknisi. Konfirmasikan hanya setelah pemeriksaan selesai. Server mencatat admin yang mengonfirmasi dan waktu persetujuan. **Lihat tinjauan** membuka pratinjau yang sudah disetujui. Perubahan isi memerlukan pemeriksaan ulang. Mengubah status terbit saja pada pelajaran atau kuis mempertahankan persetujuan.
- Persetujuan teknis tidak otomatis menerbitkan materi. Periksa materi lama yang masih bertanda Belum ditinjau. Alur terbit pelajaran dan kuis tetap manual. Kasus diagnosis tetap draf dan hanya tersedia untuk admin hingga M6.
- Opsional untuk pengembangan lokal setelah migrasi, jalankan `php artisan db:seed --class=SimulationCaseSeeder` setelah LearningSeeder. Seeder hanya menambahkan draf Contoh Misi 01 pada pelajaran contoh yang cocok dan belum punya kasus. Hanya pemeriksaan kabel tunggal yang menghasilkan bukti wajib `cable_only`. Draf asli ada di [misi-pertama.md](misi-pertama.md).

## Belajar dan mengelola kuis

- Buka [katalog kursus](http://127.0.0.1:8085/courses) atau pilih **Lihat katalog kursus** di halaman masuk. Pengunjung dapat menyaring kursus terbit menurut kategori dan akses. Bila hanya ada draf, katalog kosong.
- Setelah mendaftar kursus, pilih **Lanjut belajar**. Halaman ini membuka pelajaran terakhir yang masih tersedia dan belum selesai, lalu pelajaran pertama yang belum selesai sesuai urutan. Pilih **Tandai selesai** untuk mencatat progres. Perubahan susunan atau status materi dapat mengubah persentase.
- **Simpan bookmark** menambahkan tautan ke [profil](http://127.0.0.1:8085/profile). Pilih **Lepas bookmark** di pelajaran untuk melepasnya. Jika akses terkunci, bookmark tetap tersimpan dan baru terlihat lagi setelah akses pulih.
- Di [Kuis](http://127.0.0.1:8085/admin/quizzes), pilih satu pelajaran, beri judul, atur ambang lulus dan tambahkan soal beserta pilihan. Satu kuis per pelajaran. Sebelum terbit, tiap soal harus punya dua pilihan atau lebih dan tepat satu jawaban benar. Jika ada konflik perubahan, buka ulang formulir.
- Siswa memilih **Mulai kuis**, menjawab semua soal lalu **Kirim jawaban**. Server menyimpan versi soal dan ambang saat mulai. Ambang bawaan 70%. Kelulusan ditentukan sebelum nilai dibulatkan ke dua desimal. Membuka kembali percobaan yang belum selesai menggunakan soal yang sama. Pilihan yang belum dikirim tidak disimpan saat halaman dimuat ulang.
- Kuis bisa diulang tanpa batas. Hasilnya terpisah dari progres. [Riwayat kuis](http://127.0.0.1:8085/profile#riwayat-kuis) menampilkan waktu WIB, nilai dan kelulusan, termasuk setelah akses premium berakhir.

## Menerbitkan kursus dan menguji akses

1. Masuk ke [panel admin](http://127.0.0.1:8085/admin). Buat [kategori](http://127.0.0.1:8085/admin/categories), lalu [kursus](http://127.0.0.1:8085/admin/courses) berstatus **Draf**. Pilih akses Gratis atau Premium. Gunakan slug unik, misalnya dasar-servis-hp.
2. Buat [bab](http://127.0.0.1:8085/admin/chapters) dan [pelajaran](http://127.0.0.1:8085/admin/lessons). Nomor urut harus unik dalam setiap induk. Gunakan teks biasa atau tautan HTTPS YouTube unlisted. Pilih **Pratinjau**. Pastikan video bisa disematkan dan periksa statusnya di YouTube. Pemilik tautan langsung bisa membagikannya.
3. Setelah materi ditinjau teknisi, terbitkan pelajaran dan babnya, lalu terbitkan kursus. Untuk menyembunyikan pelajaran atau bab terakhir, kembalikan kursus ke Draf dahulu. Gunakan Arsip untuk menyimpan riwayat.
4. Pilih **Buka kursus**, salin alamat halaman dan buka di jendela privat sebagai siswa. Alamat lokal berbentuk `http://127.0.0.1:8085/courses/{slug}` dan berlaku di komputer ini saja. Masuk atau buat akun, lalu pilih **Daftar kursus**. Siswa bisa kembali lewat [Profil saya](http://127.0.0.1:8085/profile).
5. Untuk premium, buat [paket bulanan](http://127.0.0.1:8085/admin/subscription-plans) aktif. Buka [langganan siswa](http://127.0.0.1:8085/admin/subscriptions), pilih **Aktifkan atau perpanjang** dan cari siswa. Setiap aktivasi baru menambah satu bulan kalender untuk seluruh kursus premium. Tidak ada penagihan otomatis. **Cabut akses** memerlukan alasan dan membatalkan semua sisa periode siswa. Pendaftaran tetap tersimpan.

Jika memerlukan draf latihan lokal, setelah memastikan target database lokal jalankan `php artisan db:seed --class=LearningSeeder`. Setelah migrasi M3, jalankan `php artisan db:seed --class=QuizSeeder` untuk melengkapi pelajaran contoh asli dengan kuis draf. Seeder tidak menimpa kuis yang sudah ada. Kedua seeder ini opsional. Draf berlabel Contoh perlu ditinjau teknisi sebelum terbit. DatabaseSeeder bawaan hanya membuat akun Siswa Contoh dengan sandi acak. Untuk mencoba login, gunakan akun sendiri atau buat akun siswa lewat pendaftaran.

## Menjalankan VBATVERSE di Windows

Untuk instalasi lokal yang sudah disiapkan, mulai Apache dan Mailpit melalui Laragon jika belum aktif. Apache utama Laragon memakai PHP 8.3. VBATVERSE menggunakan proses Apache terpisah di loopback dan PHP 8.5 FastCGI. Jalankan perintah berikut di PowerShell dari direktori proyek setelah komputer dinyalakan kembali.

```powershell
. .\scripts\use-php.ps1
.\scripts\start-mysql.ps1
.\scripts\start-apache.ps1
```

- [Masuk](http://127.0.0.1:8085/login), [daftar siswa](http://127.0.0.1:8085/register), [profil](http://127.0.0.1:8085/profile) dan [lupa kata sandi](http://127.0.0.1:8085/forgot-password).
- [Panel admin](http://127.0.0.1:8085/admin/login) dan [pengguna](http://127.0.0.1:8085/admin/users). Hanya admin aktif. Untuk admin pertama di instalasi baru, jalankan `php artisan vbatverse:admin` setelah aktivasi PHP. Isi sandi 12 sampai 72 karakter secara interaktif. Tidak ada password bawaan.
- [Mailpit lokal](http://127.0.0.1:8025) menangkap email reset melalui port 1025. Jangan gunakan data pribadi karena kotak surat pengembangan dapat dibaca oleh pengguna yang memiliki akses ke Mailpit.
- Apache memakai port 8085 dan folder public. Skrip memakai lokasi binary Apache Laragon 2.4.71 saat instalasi awal. Berikan -ApacheHome dan -Laragon bila lokasinya berbeda. Untuk menghentikan instance khusus proyek, jalankan `& 'C:\laragon\bin\apache\httpd-2.4.71-261112-Win64-VS18\bin\httpd.exe' -f "$PWD\.tools\apache.conf" -k shutdown` hanya untuk konfigurasi proyek.
- Aset Filament dipublikasikan lewat Composer. Jalankan `npm.cmd run build` setelah mengubah CSS atau Blade, atau jalankan `npm.cmd run dev` di terminal kedua selama mengembangkan antarmuka.

Untuk menghentikan MySQL proyek secara normal, dari akar proyek gunakan perintah ini setelah memastikan server milik proyek berjalan di 3307.

```powershell
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqladmin.exe' "--defaults-file=$PWD\.tools\mysql-admin.ini" shutdown
```

## Instalasi pada mesin Windows baru

1. Siapkan Composer 2, Node.js ^20.19.0 atau >=22.12.0 dan npm, serta MySQL 8.4. Skrip memakai binary Laragon di C:\laragon\bin\mysql\mysql-8.4.3-winx64. Bila berbeda, berikan parameter -MySqlHome pada kedua skrip MySQL.
2. Unduh [PHP 8.5 NTS x64 resmi](https://www.php.net/downloads.php?os=windows&version=8.5), cocokkan SHA256 lalu ekstrak ke .tools/php85. Salin php.ini-development menjadi php.ini. Atur extension_dir ke direktori ext PHP tersebut. Aktifkan curl, fileinfo, gd, intl, mbstring, mysqli, openssl, pdo_mysql, pdo_sqlite, sodium, sqlite3, zip dan exif. Konfigurasikan curl.cainfo dan openssl.cafile dengan berkas CA tepercaya.
3. Jalankan `. .\scripts\use-php.ps1`, cek `php -v` dan `composer --version` menggunakan 8.5. Jalankan `composer install`, `composer check-platform-reqs`, `npm.cmd ci` dan `npm.cmd run build`.
4. Hanya untuk instalasi kosong, jalankan `.\scripts\setup-mysql.ps1` sekali. Skrip membuat dua akun dengan sandi acak, .env, .env.testing, data di .tools/mysql dan konfigurasi admin lokal di .tools/mysql-admin.ini. Jangan mengunggah berkas ini atau menyimpan data produksi di sini. Jangan menjalankan ulang setup pada proyek yang sudah memiliki data.
5. Periksa koneksi lewat `php artisan migrate:status` dan `php artisan migrate:status --env=testing`. Pada instalasi baru, pesan Migration table not found wajar sebelum migrasi pertama. Jika muncul peringatan database tidak aman, hentikan proses. Pengaman memeriksa host, port, akun lengkap, direktori data dan skema aktual serta menolak DB_URL. Pastikan keduanya memakai 127.0.0.1 port 3307 dengan vbatverse_local dan vbatverse_testing secara berurutan. Hanya setelah verifikasi, jalankan `php artisan migrate` dan `php artisan migrate --env=testing`. Hindari composer setup yang memanggil migrasi paksa dan composer dev yang menjalankan Pail di Windows.

## Verifikasi

```powershell
. .\scripts\use-php.ps1
.\scripts\start-mysql.ps1
php artisan test
php vendor/bin/pint --test
npm.cmd run build
```

## Dokumentasi

- [Panduan kontributor](AGENTS.md), [status](docs/PROGRESS.md) dan [keputusan](docs/DECISIONS.md)
- [Rancangan](docs/superpowers/specs/2026-12-24-vbatverse-mvp-design.md), [rencana M0](docs/superpowers/plans/2026-12-24-m0-environment.md) dan [milestone](docs/ROADMAP.md)
- [Tujuan](docs/PROJECT_OVERVIEW.md), [arsitektur](docs/ARCHITECTURE.md) dan [database](docs/DATABASE.md)
- [Aturan permainan](docs/GAME_MECHANICS.md), [Misi 01](misi-pertama.md) dan [templat materi](docs/COURSE_TEMPLATE.md)

Laravel menggunakan [lisensi MIT](https://opensource.org/licenses/MIT).
