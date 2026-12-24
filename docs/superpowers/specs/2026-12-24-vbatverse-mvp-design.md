# Rancangan teknis MVP VBATVERSE

24 Desember 2026 · Draf untuk persetujuan pemilik proyek · Belum diimplementasikan

## Sasaran dan batas

Siswa SMK, pemula hingga teknisi berpengalaman bisa mempelajari servis HP secara mandiri, menguji pemahaman, lalu berlatih mengambil keputusan diagnosis. Pengajar menggunakan akun admin untuk mengelola materi dan langganan tanpa mengubah kode. Keberhasilan tahap belajar berarti admin bisa menerbitkan satu kursus dan siswa bisa menyelesaikan materi, mengerjakan kuis serta kembali setelah keluar tanpa kehilangan progres. Keberhasilan MVP juga mencakup simulasi dan hadiah yang tahan pengiriman ulang.

Keputusan pemilik proyek mencakup Laravel 12, monolit MySQL, Windows RAM 8 GB, biaya pengembangan Rp0, UI Indonesia, kode Inggris, aktivasi manual bulanan dan pengembangan bertahap. Satu paket aktif membuka seluruh kursus premium. Kursus gratis tetap tersedia. Admin menempel tautan YouTube unlisted. Semua rincian perilaku tambahan di bawah merupakan usulan teknis untuk ditinjau.

Tidak ada AI berbayar, pembayaran otomatis, sertifikat, ekonomi toko, inventaris, dunia pixel, multiplayer, mode karier, Phaser atau Three.js pada MVP. Utamakan alur yang berfungsi dan bisa diuji. Dilarang mengisi statistik, tombol atau skor dengan hasil pura-pura. Materi contoh diberi label dan menunggu peninjauan teknisi sebelum dipublikasikan.

## Pilihan pendekatan

| Urutan setelah fondasi | Keuntungan | Konsekuensi |
| --- | --- | --- |
| **LMS dan panel admin lengkap dahulu, dipilih pengguna** | Pengajar bisa mengisi dan memeriksa materi sedini mungkin | Validasi pengalaman simulasi menunggu. Siapkan pengelolaan kasus di admin sebelum mesin permainan. |
| Satu kursus hingga Misi 01 | Umpan balik awal lintas fitur | Pengajar masih bergantung pada data contoh sampai panel lengkap. |
| Simulasi dahulu | Cepat menilai interaksi diagnosis | Hak akses dan progres kursus perlu diintegrasikan belakangan. |

Semua pilihan mempertahankan monolit. Satu aplikasi, satu sesi dan satu transaksi MySQL cukup untuk perubahan progres dan hadiah. Tidak diperlukan layanan terpisah, Redis, Docker, SPA atau proses antrean yang selalu aktif di laptop.

## Fondasi dan batas modul

Gunakan starter yang dibuka di D:\project\vbatverse-starter\vbatverse. Lokasi D:\Projects\vbatverse dari brief belum ada. Jangan pindahkan atau gandakan proyek secara otomatis. Hasil audit dan sumber versi ada di [catatan awal](../../PROGRESS.md).

Target PHP 8.5.x khusus proyek, Composer 2, Laravel 12 dari lock, MySQL 8.4, Blade, Vite 7, Tailwind 4.1+, Filament 5 dan Livewire 4 dengan Alpine bawaan. Uji resolusi dependency pada runtime sasaran sebelum mengubah lock. Gunakan PHPUnit dan Pint bawaan. Evaluasi migrasi ke versi Laravel yang masih didukung sebelum akhir dukungan keamanan Laravel 12 pada 24 Februari 2027. Perubahan mayor memerlukan keputusan tersendiri.

- Blade menyajikan katalog dan materi. Livewire menangani interaksi kuis, bookmark dan simulasi. Alpine hanya mengatur tampilan lokal. Panel Filament di /admin menggunakan sesi web yang sama.
- Model Eloquent dan Policies mengikuti direktori standar. Kelompokkan aksi per bidang di app/Actions hanya jika diperlukan, misalnya EnrollStudent, ActivateSubscription, SubmitQuiz, CompleteMission dan GrantReward. Form Request, validasi Livewire dan skema Filament memeriksa masukan. Setiap aksi memeriksa hak pengguna serta hubungan antarobjek, termasuk pemanggilan ulang komponen.
- Simpan waktu UTC. Tampilkan waktu dan hitung pergantian hari dengan Asia/Jakarta. Gunakan ID pengguna dari sesi dan waktu server. Data pribadi, jawaban benar, kondisi tersembunyi dan nominal hadiah tidak dipercaya dari browser.
- Aturan inti bisa dipakai lagi oleh tampilan permainan kelak. Jangan menyiapkan API eksternal atau mesin skrip generik sekarang.

## Akun dan administrasi

Pendaftaran selalu menghasilkan student. Login, logout, reset kata sandi melalui email, profil nama, email unik dan perubahan kata sandi memakai mekanisme sesi dan password broker Laravel. Terapkan pembatasan permintaan login/reset, regenerasi sesi, konfirmasi kata sandi saat mengubah data sensitif dan CSRF. Mailpit lokal untuk uji pengiriman. SMTP nyata diuji sebelum produksi.

Admin pertama dibuat lewat perintah interaktif lokal tanpa kata sandi bawaan. Hanya admin aktif boleh masuk panel. Admin dapat mengelola pengguna, peran, status aktif, kategori, kursus, bab, pelajaran, kuis, pertanyaan beserta opsi, kasus serta paket dan periode langganan. Tolak penonaktifan atau penurunan peran admin aktif terakhir, termasuk perubahan bersamaan. Nonaktifkan akun tanpa menghilangkan riwayat dan tolak sesi berikutnya. Tidak ada peran pengajar terpisah.

Dashboard membaca jumlah siswa aktif, kursus terbit, pendaftaran kursus dan siswa dengan langganan aktif. Tampilkan nol jika kosong. Uji setiap agregat dengan data yang diketahui. Sembunyikan navigasi sampai fungsi terkait tersedia.

## Katalog, langganan dan pembelajaran

1. Pengunjung dapat melihat ringkasan kursus terbit. Siswa aktif harus mendaftar kursus sebelum membuka isi. Pendaftaran gratis langsung tersedia. Pendaftaran premium memerlukan langganan aktif. Pendaftaran ulang mengembalikan pendaftaran yang ada.
2. Admin mengaktifkan satu bulan kalender dari waktu server atau memperpanjang dari akhir periode aktif terakhir. Tanggal akhir dijepit ke hari terakhir bulan tujuan bila perlu. Kunci baris siswa dalam transaksi, cegah periode tumpang tindih dan gunakan ID operasi unik untuk pengiriman ulang formulir. Simpan admin pelaksana dan waktu. Pencabutan langsung membatalkan sisa akses termasuk periode mendatang dengan alasan dan pelaksana.
3. Akses premium berlaku saat mulai ≤ sekarang < akhir dan belum dicabut. Periksa setiap permintaan materi, kuis, bookmark baru dan simulasi, termasuk URL langsung dan submit setelah kedaluwarsa. Jika akses berakhir, tolak isi dan perubahan, pertahankan pendaftaran, bookmark, skor, hadiah dan progres. Setelah aktif kembali siswa bisa melanjutkan. Riwayat pribadi hanya menampilkan ringkasan saat terkunci.
4. Pengajar mengurutkan bab dan pelajaran. Publikasi membutuhkan kategori, judul, slug unik dan minimal satu pelajaran valid dalam bab terbit. Materi draf atau diarsipkan beserta turunannya tersembunyi. Gunakan arsip untuk materi yang memiliki riwayat. Perubahan gratis ke premium berlaku pada akses berikutnya.
5. Pelajaran berisi teks yang di-escape atau video YouTube. Terima tautan HTTPS watch, youtu.be atau embed dari host yang diizinkan secara tepat. Ekstrak ID valid, susun iframe dari templat tetap, tolak HTML dan domain tiruan. Admin memeriksa izin semat dan status unlisted lewat pratinjau. Aplikasi tidak bisa menjamin kerahasiaan tautan atau status unlisted. Jika video gagal diputar, sediakan petunjuk menghubungi pengajar. Tidak ada unggahan, scraping atau API berbayar.
6. Siswa dapat menyimpan atau melepas bookmark pelajaran dan menandai selesai secara eksplisit. Tanpa deteksi durasi tonton. Progres adalah jumlah pelajaran terbit yang selesai dibagi semua pelajaran terbit yang dapat dihitung dalam kursus, nol jika kosong. Lanjutkan ke pelajaran terakhir yang masih terbuka dan belum selesai, lalu yang pertama belum selesai menurut urutan. Tampilkan ringkasan jika selesai. Kuis dan misi punya status terpisah dan tidak mengubah persentase ini.

## Kuis, simulasi dan hadiah

- Satu kuis opsional per pelajaran, pilihan tunggal dengan minimal dua opsi dan satu kunci per soal. Ambang lulus bawaan 70%, bisa diubah admin. Siswa boleh mengulang tanpa batas. Saat mulai, simpan salinan soal, opsi, kunci dan ambang di server. Nilai dari jumlah benar dibagi jumlah soal, bandingkan sebelum pembulatan, tampilkan dua desimal. Tolak jawaban tidak lengkap, opsi asing dan percobaan milik orang lain. Kunci baris percobaan saat submit. Pengiriman ulang tidak mengubah hasil. Riwayat menyimpan waktu, skor dan kelulusan per percobaan.
- Kasus terkait pelajaran mengikuti hak akses kursus. Panel admin menyediakan keluhan, kondisi awal, fakta tersembunyi, pilihan pertanyaan, tindakan, hasil, petunjuk, bukti yang dihasilkan, diagnosis akhir dan bukti wajib. Validasi bahwa setiap bukti wajib dapat diperoleh dan tepat satu diagnosis benar. Catat pemeriksa materi dan waktu persetujuan sebelum publikasi. Kasus tetap draf selama mesin siswa belum siap.
- Mesin PHP memakai aturan pilihan deterministik per kasus. Server menyimpan salinan aturan saat mulai, langkah yang dipilih, hasil dan bukti yang diperoleh. Muat kembali percobaan aktif saat siswa kembali. Hasil pemeriksaan hanya tampil sesudah tindakan. Kesalahan tindakan memberi petunjuk dan kesempatan mencoba lagi. Jawaban akhir dinilai dari diagnosis dan bukti yang benar-benar diperoleh serta dipilih. Simpan evaluasi, tutup percobaan lalu izinkan percobaan baru. Tolak langkah yang tidak sah dan jawaban setelah finalisasi. Riwayat milik siswa mencatat langkah dan hasil.
- [Misi 01](../../../misi-pertama.md) adalah contoh draf. Mengganti kabel dan adaptor bersama belum cukup. Hanya uji kabel tunggal yang menghasilkan bukti yang dibutuhkan untuk kesimpulan kabel awal paling mungkin bermasalah. Berikan 50 XP sekali setelah lulus dengan bukti. Latihan ulang tetap tercatat.
- Usulan awal hadiah sekali per siswa per sumber tetap adalah 10 XP untuk pelajaran selesai, 20 XP dan 2 koin untuk kuis lulus, 50 XP dan 5 koin untuk kasus lulus. Hanya nilai 50 XP Misi 01 berasal dari draf. Koin hanya dihimpun selama MVP. Hitung level dari 1 + floor(total XP / 100). Beri lencana untuk penyelesaian pelajaran, kelulusan kuis dan kelulusan misi pertama. Lencana tidak memberi XP tambahan.
- Catat satu hari aktif per siswa per tanggal Jakarta untuk penyelesaian pelajaran baru atau kelulusan kuis/misi termasuk latihan sukses. Streak berlanjut jika hari terakhir hari ini atau kemarin, putus bila melewatkan sehari penuh. Peringkat menampilkan 10 siswa aktif dengan total XP positif tertinggi, alias publik otomatis dan urutan ID naik jika seri. Jangan tampilkan email.
- Dalam transaksi yang sama dengan hasil belajar, kunci baris siswa, masukkan reward_grants dengan kunci unik siswa, jenis peristiwa dan ID sumber stabil. ID percobaan tidak dipakai sebagai sumber hadiah. Hitung saldo dan peringkat dari catatan hadiah. Konflik duplikat tidak menambah saldo atau menggagalkan penyimpanan latihan sah. Kegagalan lain membatalkan seluruh perubahan. Fitur hadiah mulai berlaku saat modul diaktifkan. Sebelum uji siswa, pastikan data internal dan materi contoh terpisah dari data pengguna riil. Tidak ada pemberian retroaktif otomatis.

## Skema relasional dan urutan rilis

Rincian kunci dan relasi ada di [DATABASE.md](../../DATABASE.md). Intinya users terhubung ke courses melalui enrollments, sedangkan subscriptions mengatur hak akses secara terpisah. courses memiliki chapters dan lessons. Progres dan bookmark memakai pasangan siswa dan pelajaran. quiz_attempts dan simulation_attempts menyimpan riwayat berulang. reward_grants, user_achievements dan activity_days memiliki batas unik sendiri. Gunakan foreign key, indeks sesuai pola baca dan transaksi InnoDB. Kelola evolusi dengan migration bertahap, factory dan seeder contoh eksplisit.

| Tahap | Bukti selesai |
| --- | --- |
| M0 Fondasi | Git lokal siap tanpa rahasia, runtime sesuai, dependency terkunci, build dan pengujian awal berhasil di Windows. |
| M1 Akun dan panel | Siswa mengelola akun dan reset sandi, akses panel dibatasi, admin mengelola pengguna. |
| M2 Konten dan akses | Admin menerbitkan materi teks/video, mengelola paket, aktivasi, perpanjangan dan pencabutan. Kebijakan gratis dan premium lolos uji waktu. |
| M3 LMS | Siswa mendaftar, belajar, melanjutkan, menandai selesai, menyimpan bookmark dan melihat riwayat kuis yang dinilai server. |
| M4 Panel lengkap | Admin menyusun dan meninjau kasus, semua pengelolaan tersedia, statistik sesuai database. Uji penerimaan LMS dan panel sebelum simulasi. |
| M5 Gamifikasi | Hadiah, saldo, level, riwayat, lencana, streak dan peringkat lolos uji transaksi dan permintaan serentak. |
| M6 Simulator | Misi 01 dapat dimainkan setelah tinjauan, bukti wajib teruji, riwayat dan hadiah aman saat latihan ulang. |
| M7 Kesiapan rilis | Versi masih didukung, pemeriksaan keamanan, backup dan pemulihan, kinerja, email dan alur penting tervalidasi. |

## Pengujian dan kendali perubahan

Sesudah persetujuan tertulis, gunakan Superpowers writing-plans untuk M0 saja. Lanjutkan TDD per perilaku, uji gagal dengan alasan tepat, implementasi minimal, uji ulang, rapikan, jalankan regresi dan catat hasil. Uji unit perhitungan dan aturan. Uji fitur HTTP, Livewire, Filament, validasi, akses silang serta kegagalan transaksi. Verifikasi pemutaran YouTube secara manual dengan video yang diizinkan karena tes lokal tidak membuktikan ketersediaan layanan eksternal.

Pisahkan vbatverse_testing dengan akun yang hanya berhak atas basis data uji. Verifikasi environment, nama koneksi dan database aktual sebelum operasi skema uji. Batalkan jika target ambigu. SQLite memori untuk tes cepat opsional. Uji migrasi, kendala unik, transaksi dan balapan menggunakan dua koneksi MySQL independen. Jangan hapus data atau menjalankan reset database yang sudah ada tanpa persetujuan.

Sebelum rilis, uji akses materi langsung dan setelah kedaluwarsa, pemulihan akun, sanitasi, kesalahan video, dua submit paralel, pergantian hari dan akhir bulan, konsistensi agregat, serta pemulihan backup ke database terisolasi. Periksa HTTPS, cookie, debug, rahasia, audit paket, log dan dukungan runtime. Infrastruktur produksi, kapasitas, domain dan pengiriman email riil belum ditentukan. Biaya pengembangan Rp0 tidak menjamin layanan publik gratis.

Pengembang boleh menentukan nama kelas, detail formulir, layout sederhana, indeks tambahan berbasis pengukuran dan versi patch yang lolos pemeriksaan. Perubahan cakupan, biaya, platform utama atau aturan bisnis perlu dicatat di [DECISIONS.md](../../DECISIONS.md).
