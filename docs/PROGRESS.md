# Status proyek

## 24 Desember 2026 · Instalasi paket Filament untuk pengembangan lokal

- PHP 8.5.14 dan Composer 2.11.4 tetap digunakan. Filament 5.12.7 terpasang bersama Livewire 4.4.13 pada Laravel 12.78.0. Artisan mengenali perintah kedua paket. Panel /admin dan akses pengguna belum dikonfigurasi.
- Dengan persetujuan pengguna, hanya advisory PKSA-fzw3-cjhk-3239 yang dikecualikan saat resolusi dependency sekali saja. Tidak ada pengecualian permanen pada composer.json. composer validate --strict, check-platform-reqs dan install --dry-run lulus. Pembaruan paket dapat terblokir lagi sampai tersedia kombinasi yang diperbaiki.
- composer audit --locked melaporkan satu peringatan tinggi pada OpenSpout 4.33.0. Filament Actions 5.12.7 memerlukan ^4.23. Pembaca ODS dan XLSX bisa kehabisan memori akibat berkas tertentu. Jangan aktifkan impor melalui pembaca itu. Sebelum produksi, gunakan rilis yang kompatibel dengan perbaikan dan jalankan audit ulang. Lihat [advisory OpenSpout](https://github.com/openspout/openspout/security/advisories/GHSA-84qc-g7hh-cwgg).
- Pengujian regresi setelah instalasi berhasil dengan php artisan test, php vendor/bin/pint --test dan npm.cmd run build.

## 24 Desember 2026 · Fondasi M0

Rancangan dan [rencana M0](superpowers/plans/2026-12-24-m0-environment.md) disetujui. Git lokal memakai cabang m0-environment dari starter. Tidak ada push. Baca [README](../README.md) untuk menjalankan proyek dan [templat](COURSE_TEMPLATE.md) untuk menyiapkan materi secara opsional.

- PHP 8.5.14 NTS x64 portabel diverifikasi dengan SHA256 resmi. php -v, composer --version dan php artisan about menggunakan versi ini setelah aktivasi sesi. PHP global 8.6.1 dan Laragon 8.3.37 tidak diganti.
- Composer validate, check-platform-reqs dan audit --locked berhasil. Laravel 12.78.0 serta Livewire 4.4.13 terpasang. npm.cmd ci, audit dan run build berhasil dengan Vite 7.3.8 dan Tailwind 4.3.5. Manifest CSS dan JS terverifikasi.
- MySQL 8.4.3 khusus proyek aktif pada loopback 3307. Kedua akun hanya dapat menggunakan skema masing-masing. SELECT DATABASE(), CURRENT_USER(), direktori aktual, status kosong, SHOW GRANTS dan penolakan akses silang diverifikasi sebelum tiga migration bawaan pada tiap skema. migrate:status menampilkan Ran untuk semuanya. Pemanggilan ulang start-mysql.ps1 mengenali proses yang sama.
- TDD menunjukkan dua kegagalan awal pada SQLite dan pengaman yang belum tersedia. Setelah memakai MySQL terisolasi, php artisan test awal lulus 4 tes dengan 8 asersi. Tinjauan akhir menemukan celah pada pemilihan host, port dan DB_URL di Artisan. Tiga tes tambahan gagal sebelum perbaikan. ProjectDatabase kini memeriksa skema, akun lengkap dan direktori data aktual sebelum migrasi lokal dan pengujian. Pengujian akhir lulus 7 tes dengan 12 asersi. migrate:status berhasil untuk kedua target resmi dan menolak --database=sqlite. php vendor/bin/pint --test lulus setelah perbaikan format. Pemeriksaan Vite isFileServingAllowed semula mengizinkan direktori internal. Sekarang menolak .tools, .superpowers dan .env.testing sambil mengizinkan resources/js/app.js.
- Pada audit awal M0, Filament belum terpasang. Simulasi Composer dengan Filament 5 gagal karena filament/actions 5.12.7 membutuhkan OpenSpout ^4.23. Seluruh versi tersebut terdampak [PKSA-fzw3-cjhk-3239](https://github.com/openspout/openspout/security/advisories/GHSA-84qc-g7hh-cwgg). Pemeriksaan keamanan tetap aktif.
- Berikutnya susun rencana M1. Siapkan autentikasi dan otorisasi panel admin. Akun, pengiriman email, materi kursus, pemutaran video dan simulator belum diimplementasikan atau diuji.

## 24 Desember 2026 · Audit awal dan brainstorming

Catatan historis sebelum persetujuan. Belum masuk writing-plans, instalasi, implementasi atau TDD. Belum ada fitur MVP yang dinyatakan selesai.

Folder aktif D:\project\vbatverse-starter\vbatverse adalah starter Laravel. Lokasi D:\Projects\vbatverse yang disebut dalam brief tidak ditemukan. Drive D memiliki sekitar 228 GiB bebas saat diperiksa. Git terpasang tetapi git status melaporkan folder ini bukan repositori. Tidak ada riwayat atau commit yang dapat diperiksa. Folder belum dipindahkan atau diinisialisasi.

| Pemeriksaan | Hasil |
| --- | --- |
| PHP CLI | 8.6.1 via WinGet, pdo_mysql, pdo_sqlite, intl, mbstring, curl, fileinfo dan zip aktif. Di luar dukungan resmi Laravel 12. |
| PHP Laragon | 8.3.37, pdo_mysql, pdo_sqlite dan intl aktif. zip belum aktif. Enam dependency Symfony terkunci memerlukan minimal 8.4.1. |
| Composer | 2.11.4. composer validate berhasil. check-platform-reqs --lock lolos di 8.6.1 dan gagal di 8.3.37. |
| Laravel dan tes | composer.lock mengunci Laravel 12.78.0 serta PHPUnit 11.5.58. phpunit.xml memakai SQLite memori. Hanya dua tes bawaan. |
| Node.js dan npm | 26.14.0 dan 11.21.3. package.json meminta Vite ^7.0.7, Tailwind ^4.0.0 dan laravel-vite-plugin ^2.0.0. Versi aktual aset belum terkunci. |
| MySQL | mysql.exe dan mysqld.exe Laragon 8.4.3 di C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin. Tidak ada di PATH. Proses server dan listener TCP 3306 tidak terdeteksi. Koneksi serta data belum diperiksa. |
| Git | 2.56.1.windows.2. Belum ada .git. |
| Mailpit | mailpit.exe tersedia di Laragon, folder 1.22.3. Pengiriman email belum diuji. |

composer prohibits php 8.3.37 --locked mengidentifikasi symfony/clock, css-selector, event-dispatcher, string, translation dan yaml. Pemeriksaan yang sama untuk 8.4.1 dan 8.5.0 tidak menemukan larangan versi. PHP 8.5 belum diuji langsung. Pilih patch 8.5 yang didukung dan verifikasi ekstensi pada runtime itu.

## Kesenjangan

- Hanya route welcome, model User dan migration bawaan. Draf [Misi 01](../misi-pertama.md) belum terhubung ke aplikasi.
- .env, vendor, node_modules dan package-lock.json belum tersedia. Livewire dan Filament belum tercantum. Alpine akan mengikuti Livewire. .env.example memakai SQLite dan mail log. .gitignore belum mencakup .env.testing.
- composer setup berisi migrate --force. composer dev menjalankan Pail yang memerlukan PCNTL. Gunakan setup terkontrol dan jalankan proses secara terpisah pada Windows.
- Tes aplikasi, build, koneksi MySQL dan pemutaran video belum dijalankan. Audit memeriksa berkas, versi, modul dan batas dependency. Tidak ada perubahan aplikasi atau database.

## Acuan teknis

- [Rentang PHP dan dukungan Laravel 12](https://laravel.com/php/docs/12.x/releases) serta [dukungan MySQL](https://laravel.com/php/docs/12.x/database).
- [Syarat Filament 5](https://filamentphp.com/docs/5.x/upgrade-guide), [Alpine di Livewire 4](https://livewire.laravel.com/docs/4.x/alpine) dan [persyaratan Node untuk Vite 7](https://vite.dev/blog/announcing-vite7).
- [Pail di Laravel](https://laravel.com/php/docs/12.x/logging) dan [batas PCNTL pada Windows](https://www.php.net/manual/en/pcntl.installation.php).
