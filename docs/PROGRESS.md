# Status proyek

## M5 · Gamifikasi belajar

- PR #3 digabungkan ke main di 7bf19be. Cabang m5-rewards dibuat dari commit tersebut. Pengguna meminta eksekusi langsung. [Rencana M5](superpowers/plans/2026-12-24-m5-rewards.md) menggunakan nilai awal dalam [aturan belajar](GAME_MECHANICS.md).
- Penyelesaian pelajaran baru memberi 10 XP. Kelulusan kuis memberi 20 XP dan 2 koin. Transaksi yang sama mencatat hasil, hadiah, hari aktif di Jakarta dan lencana. Kunci unik per siswa, jenis dan sumber mencegah hadiah ganda. Tanpa pemberian surut atau perubahan saldo lama.
- /rewards hanya untuk siswa aktif yang bersangkutan dan tetap tersedia setelah premium berakhir. /leaderboard menampilkan maksimal sepuluh alias siswa aktif ber-XP positif. Setiap 100 XP menaikkan level. Satu hari kosong penuh memutus rangkaian hari aktif.
- PHP CLI dan Composer memakai PHP 8.5. Baseline 67 tes dan 664 asersi. Kegagalan awal RewardGrantTest, RewardSummaryTest dan RewardFlowTest direproduksi sebelum implementasi. php artisan test --no-ansi lulus 76 tes dan 743 asersi termasuk konkurensi dua koneksi MySQL, pembatalan transaksi dan privasi. php vendor/bin/pint --test, composer validate --strict, npm.cmd run build dan git diff --check lulus.
- php artisan migrate --env=testing dijalankan pada vbatverse_testing. Setelah tes terkait lulus, php artisan migrate dijalankan pada vbatverse_local. php artisan migrate:status memverifikasi kedua target. Empat tabel ditambahkan tanpa reset. AchievementSeeder hanya mengisi dua definisi lencana.
- Apache 8085 mengembalikan 200 pada /leaderboard, mengalihkan tamu dari /rewards ke login dan menolak /.env. Edge di 375 dan 1280 piksel berhasil menjalankan alur siswa dari pendaftaran kursus sampai 30 XP, 2 koin, dua lencana dan peringkat tanpa nama atau email. Tidak ada luapan horizontal atau galat JavaScript. Server sementara di 18086 memakai database pengujian. Data uji dibersihkan.
- Tinjauan independen atas 7bf19be..e18a8dd menyatakan layak digabung tanpa temuan kritis atau penting. Dua catatan kecil ditunda. Tab lama yang mengirim ulang kelulusan sebelum M5 bisa menampilkan pesan hadiah sudah diterima meski saldo tidak berubah. Tes pembatalan transaksi sudah mencakup kegagalan lencana, namun belum secara khusus memicu kegagalan ActivityDay saat penyelesaian pelajaran. Mengikuti pola M2 sampai M4, integrasi melalui push cabang m5-rewards dan PR ke main tanpa penggabungan otomatis.
- Berikutnya M6 untuk simulasi siswa. Draf Misi 01 tetap menunggu tinjauan teknisi. Peringatan OpenSpout dan verifikasi manual YouTube asli tetap berlaku sebelum rilis.

## M4 · Panel dan tinjauan teknis

- PR #2 sudah digabungkan di GitHub. Pengguna telah menyinkronkan main ke 2e12b49. Cabang m4-admin dibuat dari commit itu. Setelah verifikasi, pengguna memilih push m4-admin dan pembukaan Pull Request ke main. Penggabungan menunggu keputusan terpisah. [Rencana M4](superpowers/plans/2026-12-24-m4-admin.md) disetujui. PHP CLI dan Composer memakai PHP 8.5.14, Laravel 12.78.0. Baseline 55 tes dengan 516 asersi.
- Dashboard /admin menampilkan jumlah siswa aktif, kursus terbit, pendaftaran tersimpan dan siswa aktif unik yang sedang berlangganan. Periode tumpang tindih pada data uji tidak menggandakan jumlah. Widget menolak siswa maupun admin yang haknya sudah dicabut.
- /admin/simulation-cases menyimpan draf dan pilihan kasus. Draf Misi 01 dari SimulationCaseSeeder telah dimasukkan secara eksplisit lewat db:seed --class=SimulationCaseSeeder setelah verifikasi vbatverse_local. Enam pilihan, tanpa persetujuan otomatis. Hanya uji kabel tunggal menghasilkan cable_only. File misi-pertama.md tetap utuh. Tidak ada rute bermain publik.
- Tindakan Tinjau mencatat identitas admin dan waktu server setelah konfirmasi teknisi. Materi lama tidak otomatis disetujui. Perubahan isi membatalkan tanda persetujuan. Revisi dan otorisasi diperiksa lagi saat menyimpan. Kasus tetap draf. Publikasi manual pelajaran dan kuis tetap seperti sebelumnya.
- TDD dimulai dengan 3 tes LearningStatsTest, 3 SimulationCaseTest dan 4 MaterialReviewTest yang gagal sebelum implementasi. Callback pemilih pelajaran Filament diperbaiki setelah uji panel. LmsAcceptanceTest memeriksa alur tinjauan, penerbitan kuis dan penggunaan oleh siswa. php artisan test lulus 66 tes dengan 660 asersi.
- php artisan migrate --env=testing dijalankan lebih dahulu untuk kedua migrasi. Setelah tes lulus, php artisan migrate dijalankan lokal. php artisan migrate:status memverifikasi kedua target. Tanpa reset. php vendor/bin/pint --test, composer validate --strict, npm.cmd run build dan git diff --check lulus.
- Apache 8085 mengalihkan tamu ke login admin, menolak /.env dan mengembalikan 404 untuk /simulation-cases. Edge pada 375 dan 1280 piksel berhasil menjalankan alur admin dari dashboard sampai menyetujui kasus uji, serta alur siswa dari katalog sampai riwayat kuis. Tidak ada luapan horizontal atau galat JavaScript. Server sementara di 18086 memakai vbatverse_testing dan akun uji dibersihkan sesudahnya. Persetujuan di pengujian tidak mengubah contoh lokal.
- Tes tambahan menemukan penyimpanan kasus tanpa perubahan ikut membatalkan persetujuan. Reproduksi semula gagal lalu lulus setelah membandingkan isi beserta pilihan dan urutannya. Hasil akhir php artisan test lulus 67 tes dengan 664 asersi. Pint dan git diff --check lulus. Tinjauan independen terbatas pada kode inti setelah perintah baca awal terhenti. Tidak ada temuan penting tambahan pada bagian yang ditinjau. Pelaksana memeriksa sendiri batas waktu langganan dan properti Livewire terkunci.
- Berikutnya M5 setelah aturan gamifikasi disepakati. Peringatan OpenSpout dan verifikasi manual YouTube asli tetap berlaku.

## M3 · Katalog dan kuis

- Cabang m3-lms dari main 64aca35. Setelah verifikasi, pengguna memilih push m3-lms dan pembukaan Pull Request ke main. Penggabungan menunggu keputusan terpisah. Katalog /courses menampilkan kursus terbit dengan filter kategori dan akses. Pendaftaran memakai M2. Progres hanya menghitung pelajaran yang terbit dalam bab terbit. Lanjut belajar memilih pelajaran terakhir yang belum selesai, lalu urutan pertama yang belum selesai. Bookmark pribadi di profil disaring ulang sesuai akses.
- Filament /admin/quizzes mengelola satu kuis per pelajaran, urutan soal dan pilihan, ambang dan revisi. QuizSeeder dijalankan secara eksplisit lewat db:seed --class=QuizSeeder setelah verifikasi vbatverse_local. Satu kuis draf berlabel Contoh dengan 2 soal, masing-masing 2 pilihan, ambang 70%. Seeder tidak menerbitkan materi. Saat pemeriksaan berikutnya kursus, bab dan pelajaran lokal sudah berstatus terbit. Status tersebut dipertahankan, tamu hanya mendapat ringkasan dan tautan masuk. Pengajar perlu memeriksa materi contoh sebelum digunakan siswa.
- Livewire dan aksi server memeriksa ulang izin pada setiap tindakan. Nilai memakai salinan privat saat mulai dan perbandingan sebelum pembulatan. Riwayat pribadi menampilkan hasil dan waktu WIB setelah akses habis. Pilihan yang belum dikirim tidak bertahan saat halaman dimuat ulang. Kuis tidak mengubah progres.
- TDD dimulai dari 4 kegagalan LearningProgressTest, 3 QuizAdminTest dan 3 QuizAttemptTest. Tes fitur lulus setelah implementasi. ConcurrentQuizTest menguji dua koneksi MySQL independen dengan data terisolasi, pengiriman kedua menunggu kunci dan tidak mengganti nilai atau menambah baris jawaban.
- php artisan migrate --env=testing dijalankan lebih dahulu untuk ketiga migrasi. Setelah tes lulus, php artisan migrate dijalankan lokal. php artisan migrate:status pada kedua target menunjukkan semua sudah berjalan. Tidak ada reset database. php artisan test lulus 53 tes dengan 504 asersi. php vendor/bin/pint --test, composer validate --strict, npm.cmd run build dan git diff --check lulus.
- Pemeriksaan HTTP Apache 8085 mencakup katalog, ringkasan kursus untuk tamu, pengalihan panel untuk tamu dan proteksi /.env. Edge di 375 dan 1280 piksel memakai server sementara 127.0.0.1:18086 dan vbatverse_testing. Uji dari katalog, login, pendaftaran kursus, lanjut belajar, bookmark, selesai, kuis hingga riwayat. Klik awal sempat mendahului kesiapan Livewire. Kontrol diberi wire:cloak sampai siap. Akun dan materi khusus pengujian dibersihkan berdasarkan ID uji.
- Tinjauan independen pada kode inti tidak menemukan masalah kritis. Pemeriksaan peninjau atas seluruh diff terbatas oleh pembacaan yang terhenti. Pemeriksaan pelaksana mencakup relasi terurut, policy pemilik, batas unik, salinan privat, riwayat terkunci dan transaksi admin. Tes tambahan untuk perubahan urutan bab lulus. Tes 13 kursus menemukan navigasi halaman belum memakai bahasa Indonesia. Setelah perbaikan, filter dan label navigasi lulus. Hasil akhir php artisan test sebanyak 55 tes dengan 516 asersi. Pint dan build aset lulus kembali.
- Berikutnya M4 untuk panel kasus, peninjauan materi, statistik riil serta uji penerimaan. Peringatan OpenSpout dan pemeriksaan video YouTube asli dari M2 tetap berlaku.

## Persiapan M3 · LMS

- PR #1 M2 sudah digabung di GitHub. main lokal disinkronkan secara fast-forward ke 64aca35. Cabang m3-lms dibuat dari titik itu.
- Sesuai permintaan pengguna, ProjectDatabase::verify memeriksa vbatverse_local pada port 3307 sebelum menjalankan db:seed --class=LearningSeeder dan db:seed --class=DatabaseSeeder melalui Artisan. Jumlah kategori, kursus, bab dan pelajaran berubah dari nol menjadi satu masing-masing. Kursus, bab dan pelajaran masih draf. Satu akun Siswa Contoh dibuat dengan sandi acak. Tidak ada reset atau publikasi.
- PHP CLI dan Composer memakai 8.5.14, Laravel 12.78.0. php artisan migrate:status --env=testing menunjukkan seluruh migrasi M2 sudah berjalan. php artisan test lulus 42 tes dengan 392 asersi. [Rencana M3](superpowers/plans/2026-12-24-m3-lms.md) disetujui. URL draf lokal mengembalikan 404 untuk tamu.

## M2 · Materi dan akses

- [Rencana M2](superpowers/plans/2026-12-24-m2-learning.md) disetujui. Cabang m2-learning dimulai dari main e519f35. Remote origin kini terkonfigurasi. Setelah verifikasi, pengguna memilih push m2-learning dan pembukaan Pull Request ke main. Penggabungan menunggu keputusan terpisah.
- PHP CLI dan Composer memakai PHP 8.5.14. Perintah php artisan migrate:status memverifikasi tiga migration M2 di vbatverse_testing dan vbatverse_local pada MySQL 3307. Semua sudah berjalan. Pada tahap pertama, pemotongan log di PowerShell menyembunyikan kode gagal dua tes Filament. Empat tabel materi sempat dibuat lokal sebelum kedua tes lulus. Tabel diperiksa kosong, formulir diperbaiki dan tes diulang. Langkah selanjutnya memeriksa kode keluar sebelum membaca cuplikan log. Tidak ada reset atau seeding lokal.
- Panel menyediakan Kategori, Kursus, Bab, Pelajaran, Paket bulanan dan Langganan siswa. Pratinjau memakai teks ter-escape atau iframe tetap. Kursus terbit harus mempunyai bab dan pelajaran terbit. Lihat [panduan penerbitan](../README.md#menerbitkan-kursus-dan-menguji-akses).
- Ringkasan publik, pendaftaran per siswa, halaman pelajaran dan profil tersedia. Server menghitung hak aktif pada setiap permintaan. Pendaftaran tetap ada setelah masa aktif habis. Semua sisa periode dibatalkan saat dicabut. Tautan YouTube bisa dibagikan di luar aplikasi. Pemutaran video unlisted asli dan izin semat harus diperiksa pengajar. Belum ada video asli untuk diuji.
- Tes awal ContentTest, SubscriptionTest dan CourseAccessTest gagal sebelum implementasi lalu lulus. Tes tambahan menemukan header no-store belum disetel, kemudian lulus setelah perbaikan. Uji dua koneksi MySQL memeriksa bahwa operasi kedua menunggu kunci baris siswa dalam transaksi uji. Ini uji terarah, belum uji beban.
- php artisan test, php vendor/bin/pint --test, composer validate --strict, npm.cmd run build dan git diff --check lulus. 39 tes lulus dengan 380 asersi. Apache 8085 memberi 200 pada /up, /login dan /admin/login, 403 pada /.env, 404 pada kursus tidak terdaftar dan 302 ke /admin/login di keenam halaman admin untuk tamu.
- Edge tanpa jendela memeriksa halaman yang dirender memakai data khusus testing. Ringkasan tamu, pendaftaran, daftar pelajaran, teks, profil dan akses terkunci memuat CSS tanpa luapan horizontal pada 375 dan 1280 piksel. Transaksi dibatalkan setelah perenderan.
- Tinjauan independen berfokus pada kode inti dan cuplikan perubahan. Tes reproduksi menunjukkan konfirmasi pencabutan yang melintasi pergantian periode semula berakhir tanpa pesan. Sekarang admin diminta memeriksa periode terbaru dan mengonfirmasi ulang. Tes dua koneksi diperkuat dengan data siswa dan admin yang sudah tersimpan di vbatverse_testing. Aktivasi kedua menunggu, pengiriman ulang tidak menambah periode, dan operasi baru dimulai persis saat periode pertama berakhir. Hanya data buatan tes itu yang dibersihkan berdasarkan ID.
- Dua tes tambahan mendeteksi izin admin lama saat peran atau status berubah di tengah permintaan. SaveContent dan ManageSubscription sekarang membaca ulang admin dengan kunci bersama dalam transaksi. Ketiga tes reproduksi semula gagal lalu lulus. Hasil akhir php artisan test sebanyak 42 tes lulus dengan 392 asersi. php vendor/bin/pint --test dan git diff --check lulus.
- Peringatan OpenSpout dari M1 masih terbuka. Impor spreadsheet tetap tidak tersedia. Berikutnya susun dan tinjau rencana M3 untuk katalog, progres, lanjut belajar, bookmark dan kuis.

## Integrasi Git setelah M1

Cabang lokal **main** menjadi acuan pengembangan. Riwayat starter, m0-environment dan m1-accounts sudah digabungkan melalui fast-forward sampai commit 15a333d. Ketiga cabang lama dipertahankan. Mulai cabang M2 dari main. Belum ada remote atau push.


## 24 Desember 2026 · M1 akun dan pengelolaan pengguna

- [Rencana M1](superpowers/plans/2026-12-24-m1-accounts.md) disetujui. Cabang m1-accounts menyertakan lock Filament dari tahap sebelumnya. Tidak ada push.
- Apache Laragon di 80 tetap memakai PHP 8.3. Instance VBATVERSE di http://127.0.0.1:8085 memakai mod_fcgid dan PHP 8.5.14 dari .tools/php85. Hanya public disajikan, debug lokal dimatikan. MySQL proyek tetap pada 3307. URL dan SMTP Mailpit 1025 ditetapkan di .env lokal serta contoh tanpa rahasia.
- migrate:status memverifikasi kedua target. Migration add_role_and_is_active_to_users_table pertama kali dijalankan pada vbatverse_testing lalu vbatverse_local setelah tes hak akses lulus. Tidak ada reset atau penghapusan data lama. Akun awal dibuat melalui terminal pengguna tanpa merekam kredensial.
- Filament UserResource mengelola daftar, pencarian, filter, penambahan dan perubahan akun. Penonaktifan menggantikan penghapusan. Policy, canAccessPanel, validasi, pembacaan ulang izin dan penguncian admin aktif melindungi perubahan. Uji formulir lama setelah izin dicabut lulus. Dua koneksi MySQL terpisah menguji perubahan admin secara bersamaan. Transaksi kedua menunggu kunci dan penurunan peran ditolak ketika hanya tersisa satu admin aktif. Ini uji konkurensi terarah, belum uji beban.
- Pendaftaran selalu siswa. Login/logout, profil, konfirmasi kata sandi, pembatasan percobaan, pemutusan sesi dan reset sekali pakai tersedia. Email pengujian diterima Mailpit dengan URL lokal dan transaksi akun tes dibatalkan. SMTP produksi belum dikonfigurasi.
- TDD dimulai dengan 3 kegagalan akses, 4 panel dan 5 akun, lalu masing-masing lulus. Verifikasi akhir menggunakan php artisan test, php vendor/bin/pint --test, composer validate --strict, npm.cmd run build dan HTTP. Login, daftar, lupa kata sandi, panel masuk diuji di Edge headless pada 375 dan 1280 piksel. Tidak ada luapan horizontal, kesalahan JavaScript atau aset hilang. /.env dan /.tools/mysql-admin.ini mendapat HTTP 403.
- Setelah tinjauan, perubahan email atau sandi sendiri di panel memerlukan sandi saat ini. Kegagalan SMTP memberi respons umum dan transaksi token dibatalkan. Tes reproduksi kedua masalah semula gagal lalu lulus. Seluruh 25 tes lulus dengan 174 asersi. Pint, validasi Composer dan build lulus.
- Peringatan OpenSpout tetap berlaku. Tidak ada impor XLSX atau ODS. Tahap berikutnya M2, materi dan langganan, setelah rencana disetujui.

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
