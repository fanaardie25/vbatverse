# Aturan belajar dan simulasi

M5 menerapkan hadiah pelajaran dan kuis. Simulasi siswa masih direncanakan untuk M6. Lihat [Misi 01](../misi-pertama.md) untuk draf kasus.

| Aktivitas | XP | Koin | Sumber hadiah |
| --- | ---: | ---: | --- |
| Menyelesaikan pelajaran | 10 | 0 | ID pelajaran |
| Lulus kuis | 20 | 2 | ID kuis |
| Lulus simulasi (usulan M6) | 50 | 5 | ID kasus |

Hanya hadiah 50 XP satu kali untuk Misi 01 yang berasal dari materi awal. Server memberi hadiah sekali per siswa, jenis aktivitas dan sumber. Satu transaksi mencatat hasil, hadiah, hari aktif dan pencapaian. Latihan ulang boleh menambah riwayat dan hari aktif tanpa menambah hadiah untuk sumber yang sama.

Level dimulai dari 1 dan naik setiap 100 XP. Saldo koin diambil dari riwayat. Belum ada pembelian. Lencana **Langkah pertama** dan **Kuis pertama** menandai penyelesaian pelajaran dan kelulusan kuis pertama yang memperoleh hadiah. Lencana tidak menambah XP. Lencana misi menunggu M6.

Hasil lama tidak diberi hadiah surut. Siswa yang pernah lulus sebelum M5 bisa mendapat hadiah lewat percobaan baru yang lulus. Membuka kembali hasil atau mengirim ulang percobaan yang sama tidak mencatat hari aktif baru.

Peringkat publik menampilkan maksimal sepuluh siswa aktif dengan total XP positif. Jika XP sama, ID siswa yang lebih kecil didahulukan. Alias dibuat otomatis dari ID dan kunci aplikasi. Rotasi kunci akan mengubah alias.

Hari aktif mengikuti waktu Jakarta. Satu penyelesaian baru atau satu kelulusan cukup untuk mencatat hari itu. Bila kemarin adalah hari aktif terakhir, streak masih dapat dilanjutkan hari ini. Satu hari kosong penuh memutus streak.

## Contoh Misi 01

Draf fiktif menunggu tinjauan teknisi. Siswa menguji satu dugaan dengan mengubah satu variabel. Mengganti dua aksesori bersamaan memberi petunjuk untuk menguji ulang. Kesimpulan yang tepat tanpa bukti dari penggantian kabel saja belum cukup. Simpan langkah di server dan periksa bukti pada percobaan yang sama sebelum memberikan evaluasi. Jangan mengirim fakta tersembunyi atau kunci jawaban ke browser.

Uji minimal meliputi bukti belum cukup, langkah dari kasus lain, dua kali submit, pemutaran ulang misi, dua permintaan bersamaan, rollback transaksi, waktu pergantian hari dan akses setelah langganan berakhir.
