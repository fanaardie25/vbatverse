# M0 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Menjalankan dan menguji starter VBATVERSE dengan PHP 8.5 khusus proyek di Windows.

**Architecture:** Gunakan PHP portabel dengan PATH sesi dan Composer lokal yang sudah tersedia. Jalankan satu server MySQL 8.4 tersendiri pada loopback dengan dua skema dan dua akun terpisah. Pertahankan aplikasi Laravel dan antarmuka bawaan sampai M1.

**Tech Stack:** PHP 8.5.x x64, Composer 2, Laravel 12, MySQL 8.4, PHPUnit 11, Node.js, npm, Vite 7, Tailwind 4.1+, Filament 5, Livewire 4 dengan Alpine bawaan.

**Spec:** [Rancangan disetujui](../specs/2026-12-24-vbatverse-mvp-design.md)

## Global Constraints

- Windows RAM 8 GB, biaya pengembangan Rp0, komunikasi dan UI Indonesia, kode Inggris.
- Tidak ada perubahan PATH permanen, penghapusan data, reset database, commit rahasia atau push.
- Gunakan MySQL vbatverse_local dan vbatverse_testing. Verifikasi target sebelum operasi skema. Tanpa composer setup atau Pail.
- Hanya M0. Panel dan autentikasi dalam M1. Terapkan TDD saat menambah perilaku.

## Review Focus

- PHP 8.6 dari PATH global tidak boleh digunakan oleh anak proses Composer dan Artisan.
- File .env.testing, runtime dan data MySQL harus tetap di luar Git.
- Instalasi baru harus bisa dibangun dari lock file.
- Target testing yang salah harus ditolak sebelum operasi skema.
- MySQL lokal harus dapat dijalankan lagi tanpa inisialisasi ulang atau menyentuh data Laragon.

---

### Task 1: PHP dan Git

**Files:** .gitignore, .php-version, scripts/use-php.ps1, .tools/php85/php.ini (lokal), docs/DECISIONS.md dan rancangan.

**Interfaces:** PowerShell `. ./scripts/use-php.ps1` mengaktifkan PHP 8.5.x pada sesi saja. Composer menggunakan php dari PATH.

- [x] Verifikasi kondisi awal dengan `php -r "exit(PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION === 5 ? 0 : 1);"`. Harapkan gagal pada PHP 8.6.
- [x] Inisialisasi Git lokal jika belum ada. Periksa `git check-ignore .env.testing .tools/php85/php.exe` sebelum dan sesudah menambah aturan .env.* dengan pengecualian .env.example serta /.tools/.
- [x] Unduh arsip PHP 8.5 x64 resmi, cocokkan SHA256, ekstrak ke folder baru dan aktifkan ekstensi Laravel, pdo_mysql, pdo_sqlite, intl, zip serta CA TLS. Tambahkan pemilih sesi dan penanda versi.
- [x] Ulangi verifikasi, `composer --version`, `composer check-platform-reqs --lock` dan periksa bahwa sesi luar tetap menggunakan versi semula.
- [x] Periksa daftar file yang di-stage dan commit baseline tanpa rahasia.

### Task 2: Dependency dan build

**Files:** composer.json, composer.lock, package.json, package-lock.json, .env.example. Gunakan vendor/ dan node_modules/ lokal saja.

**Interfaces:** `php artisan --version` menghasilkan Laravel 12, `npm.cmd run build` menghasilkan public/build/manifest.json.

- [x] Pastikan runtime proyek aktif. Uji `composer install --dry-run` lalu simulasi penambahan Filament ^5 dan Livewire ^4 sebelum mengubah lock. Batasi PHP proyek ke 8.5.x. Gunakan Alpine bawaan.
- [x] Kunci dependency hasil resolusi, instal dari lock dan jalankan `composer validate`, `composer check-platform-reqs`, `php artisan --version`. Verifikasi major dan runtime.
- [x] Buat lock npm untuk Vite 7 dan Tailwind 4.1+, jalankan `npm.cmd ci` dan `npm.cmd run build`. Pastikan manifest memuat resources/css/app.css dan resources/js/app.js.
- [x] Periksa risiko dependency dan commit hanya manifest, lock dan konfigurasi yang telah diverifikasi.

### Task 3: Database dan regresi

**Files:** scripts/start-mysql.ps1, .env dan .env.testing (lokal), .env.example, phpunit.xml, tests/TestCase.php, tests/Feature/EnvironmentTest.php, README.md dan docs/PROGRESS.md.

**Interfaces:** Server di 127.0.0.1 port 3307 menggunakan binary Laragon dan direktori data baru di .tools. Tes memakai akun dengan hak hanya di vbatverse_testing.

- [x] Tambahkan tes fitur dengan `$this->assertTrue(app()->environment('testing'))`, `$this->assertSame('mysql', DB::getDefaultConnection())`, `$this->assertSame('vbatverse_testing', DB::scalar('SELECT DATABASE()'))`. Jalankan `php artisan test --filter=EnvironmentTest` dan pastikan gagal dengan konfigurasi awal SQLite.
- [x] Inisialisasi hanya direktori baru dan buat pengguna acak untuk skema masing-masing. Batasi akses ke loopback. Simpan rahasia hanya di file lokal yang diabaikan Git. Start kedua harus menggunakan instance yang sama tanpa inisialisasi.
- [x] Siapkan konfigurasi lokal dan uji, kunci driver dan nama skema uji. Tolak target salah di TestCase sebelum trait migrasi berjalan. Periksa dengan nama skema keliru dalam uji tanpa penulisan.
- [x] Periksa SELECT DATABASE(), CURRENT_USER() dan hak akses pada kedua koneksi. Jalankan `php artisan migrate` dan `php artisan migrate --env=testing` hanya untuk target baru terverifikasi. Verifikasi migrate:status.
- [x] Jalankan `php artisan test`, `php vendor/bin/pint --test`, build ulang dan cek Git. Perbarui README, roadmap dan progres dengan hasil nyata. Commit berdasarkan path dan periksa tidak ada kredensial terlacak.

Catatan pelaksanaan M0 — Simulasi Filament 5 menemukan konflik keamanan OpenSpout. Instalasi panel ditunda sampai ada versi aman. Lihat [hasil verifikasi](../../PROGRESS.md).
