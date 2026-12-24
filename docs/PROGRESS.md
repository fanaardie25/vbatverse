# Status proyek

## 24 Desember 2026 · Audit awal dan brainstorming

**Menunggu persetujuan rancangan.** Belum masuk writing-plans, instalasi, implementasi atau TDD. Belum ada fitur MVP yang dinyatakan selesai.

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

## Langkah berikut

Tinjau [rancangan](superpowers/specs/2026-12-24-vbatverse-mvp-design.md) dan [keputusan](DECISIONS.md). Setelah disetujui, susun rencana M0 dengan Superpowers writing-plans. Jangan melanjutkan implementasi seluruh MVP sekaligus.

## Acuan teknis

- [Rentang PHP dan dukungan Laravel 12](https://laravel.com/php/docs/12.x/releases) serta [dukungan MySQL](https://laravel.com/php/docs/12.x/database).
- [Syarat Filament 5](https://filamentphp.com/docs/5.x/upgrade-guide), [Alpine di Livewire 4](https://livewire.laravel.com/docs/4.x/alpine) dan [persyaratan Node untuk Vite 7](https://vite.dev/blog/announcing-vite7).
- [Pail di Laravel](https://laravel.com/php/docs/12.x/logging) dan [batas PCNTL pada Windows](https://www.php.net/manual/en/pcntl.installation.php).
