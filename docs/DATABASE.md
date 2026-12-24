# Rancangan database MySQL

Status sampai M5. Starter memiliki migration users, password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches dan failed_jobs. Ketiga migration bawaan sudah dijalankan di vbatverse_local dan vbatverse_testing pada M0. Migrasi M1 menambahkan role dan is_active dengan indeks gabungan di users. Tiga migration M2 menambahkan categories, courses, chapters, lessons, subscription_plans, subscriptions dan enrollments. M3 menambah last_lesson_id pada enrollments serta lesson_progress, bookmarks, quizzes, questions, question_options, quiz_attempts dan quiz_answers. M4 menambahkan simulation_cases dan simulation_choices serta reviewed_by dan reviewed_at pada pelajaran dan kuis. Pelajaran, kuis dan kasus memiliki revision untuk mendeteksi perubahan. M5 menambahkan reward_grants, activity_days, achievements dan user_achievements. Migrasi mengisi dua definisi lencana lewat AchievementSeeder. Tabel simulation_attempts dan simulation_steps masih usulan untuk M6.

## Relasi dan batas data

Gunakan primary key id, foreign key eksplisit, InnoDB, utf8mb4 dan timestamp UTC kecuali tanggal aktivitas lokal. Terapkan perubahan melalui migration per milestone. Kolom yang ditunjukkan merupakan kolom penting.

| Tabel | Kolom dan aturan |
| --- | --- |
| users | Pertahankan email unik. role bertipe enum student atau admin, nilai awal student. is_active boolean dengan nilai awal true. Peran tidak diterima dari formulir daftar. |
| subscription_plans | code unik, name, price_idr bilangan bulat nonnegatif, is_active. Satu paket bulanan saat MVP. |
| subscriptions | user_id, subscription_plan_id, starts_at, ends_at, activated_by, operation_id unik, revoked_at, revoked_by, reason. Indeks user_id dan batas waktu. |
| categories | name, slug unik. Tolak penghapusan jika masih terpakai. |
| courses | category_id, title, slug unik, summary, access_type free atau premium, status. Indeks status dan category_id. |
| chapters, lessons | chapters.course_id dan lessons.chapter_id. Masing-masing punya title, position, status, urutan unik per induk. Pelajaran menyimpan kind, body atau youtube_id sesuai jenis. |
| enrollments | user_id dan course_id unik berpasangan, enrolled_at. last_lesson_id opsional harus milik kursus itu dan dicek lagi terhadap pelajaran yang terbit. |
| lesson_progress, bookmarks | Pasangan unik user_id dan lesson_id pada masing-masing tabel. Progres menyimpan completed_at. Bookmark dilepas oleh pemilik. |
| quizzes | lesson_id unik, title, pass_percent antara 0 dan 100, status, revision untuk mendeteksi penyimpanan dari formulir lama. |
| questions, question_options | questions.quiz_id, prompt, position. Opsi memiliki question_id, label, position dan is_correct. Validasi satu jawaban benar saat terbit. |
| quiz_attempts | user_id, quiz_id, snapshot JSON privat, started_at, submitted_at, correct_count, question_count, passed. Indeks siswa, kuis dan waktu. |
| quiz_answers | quiz_attempt_id, question_key, option_key, is_correct. Unik per percobaan dan soal. Kunci mengacu pada salinan soal. |
| simulation_cases | lesson_id, title, complaint, initial_conditions, hidden_facts, required_evidence JSON, reviewed_by, reviewed_at, revision, status draf. |
| simulation_choices | simulation_case_id, code dan position masing-masing unik per kasus, kind untuk pertanyaan, tindakan atau diagnosis, label, outcome, hint, evidence_code, is_correct. |
| simulation_attempts | user_id, simulation_case_id, snapshot JSON privat, started_at, finished_at, diagnosis_code, selected_evidence, passed, feedback. Indeks siswa, kasus dan waktu. |
| simulation_steps | simulation_attempt_id, position, choice_code, outcome, evidence_code, created_at. Urutan unik per percobaan. |
| reward_grants | user_id, event_type, source_id, xp, coins, granted_at. Unik pada tiga kolom pertama. source_id menunjuk ke pelajaran, kuis atau kasus sesuai jenis. |
| achievements, user_achievements | Definisi dengan code unik, name dan description. Pasangan user_id dan achievement_id unik dengan earned_at. |
| activity_days | user_id dan activity_date unik berpasangan. Tanggal kalender Jakarta. |

## Konsistensi

- Hubungan siswa dan kursus banyak ke banyak melalui enrollments. Hak premium dihitung dari periode yang belum dicabut. Tidak ada kolom berlangganan permanen pada pengguna. Kunci baris siswa sebelum memeriksa rentang periode dan menulis aktivasi.
- Pendaftaran, bukti, progres, skor dan hadiah hanya ditulis setelah otorisasi. Arsipkan materi dengan riwayat dan batasi penghapusan relasi historis. Salinan percobaan melindungi hasil lama saat aturan diedit. Batasi event_type pada daftar tetap di server, periksa sumber dan jangan hapus sumber fisik.
- Satu percobaan aktif per siswa dan aktivitas dijaga saat memulai dengan penguncian baris siswa. Skor berasal dari jumlah benar dan total soal. Saldo dari penjumlahan reward_grants. Hindari tabel saldo kedua sampai kebutuhan kinerja terbukti.
- Pengembangan memakai vbatverse_local. Integrasi memakai vbatverse_testing dengan kredensial khusus dan pemeriksaan database aktual sebelum menyentuh skema. SQLite memori hanya untuk tes cepat. Jangan menghapus data lama. Gunakan factory untuk variasi kasus dan seeder berlabel Contoh yang dijalankan sengaja.
