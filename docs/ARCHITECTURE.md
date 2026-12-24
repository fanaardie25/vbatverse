# Arsitektur usulan

Satu aplikasi Laravel 12 dengan sesi web, MySQL InnoDB dan aset Vite. Blade melayani halaman siswa. Livewire menangani interaksi yang mengubah data. Gunakan Alpine bawaan Livewire hanya untuk tampilan lokal. Filament melayani admin. Semua jalur masuk memakai aturan bisnis yang sama.

| Bidang | Tanggung jawab server |
| --- | --- |
| Identitas | Sesi, profil, reset sandi, peran dan akun aktif |
| Langganan | Aktivasi manual, perpanjangan, pencabutan, pemeriksaan periode |
| Pembelajaran | Publikasi, katalog, pendaftaran, pelajaran, progres dan bookmark |
| Penilaian | Salinan soal per percobaan, jawaban, nilai dan riwayat |
| Simulasi | Validasi kasus, pilihan, observasi, bukti dan evaluasi |
| Gamifikasi | Hadiah satu kali, saldo, level, pencapaian, hari aktif dan peringkat |

## Batas tanggung jawab

Form Request atau validasi Livewire/Filament menyaring masukan. Policies memeriksa pengguna, publikasi, hubungan induk, kepemilikan dan langganan. Action menangani transaksi lintas tabel. Eloquent menyimpan data. Gunakan direktori konvensional Laravel dan kelompokkan Action per bidang bila diperlukan. Hindari lapisan generik yang hanya meneruskan operasi Eloquent.

Untuk submit kuis, periksa ulang akses dan kepemilikan di server. Kunci siswa lalu percobaan dalam urutan yang konsisten. Bila sudah final, kembalikan hasil tersimpan. Jika belum, validasi opsi terhadap salinan soal, nilai, simpan jawaban dan finalisasi. Saat gamifikasi aktif, sertakan hadiah dan hari aktif dalam transaksi yang sama. Jangan kirim kunci jawaban atau kondisi rahasia melalui properti publik Livewire.

## Lingkungan

Gunakan PHP 8.5 khusus proyek, MySQL Laragon dan Mailpit lokal. Jalankan server PHP dan Vite seperlunya. Antrean sinkron cukup untuk awal. Jangan memakai Pail di Windows native. Simpan waktu UTC dan hitung hari aktivitas dalam Asia/Jakarta. Periksa [audit](PROGRESS.md) sebelum setup.

Video dirender dari ID YouTube tervalidasi. Hanya halaman dilindungi aplikasi. Tautan unlisted bisa dibagikan dan layanan eksternal bisa membatasi pemutaran. Pratinjau admin dan cek pemutaran nyata diperlukan sebelum rilis.
