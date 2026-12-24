# VBATVERSE

Platform belajar servis HP berbasis Laravel. M1 menyediakan akun siswa dan panel pengelolaan pengguna. Tampilan akun masih berupa draf fungsional. Kursus dan langganan masuk M2.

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
