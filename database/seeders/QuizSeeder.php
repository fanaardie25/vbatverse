<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['testing', 'local'])) {
            return;
        }
        DB::transaction(function () {
            $lesson = Lesson::where('title', 'Contoh · Satu perubahan')->where('status', 'draft')->where('kind', 'text')->where('position', 1)
                ->where('body', 'Dalam simulasi, indikator pengisian kembali muncul setelah dua aksesori diganti bersama. Catat pengamatan itu. Bukti tersebut belum menunjukkan aksesori mana yang bermasalah. Mengapa kita perlu mengubah satu variabel saja?')
                ->whereHas('chapter', fn ($q) => $q->where('title', 'Contoh · Menguji dugaan')->where('status', 'draft')
                    ->whereHas('course', fn ($c) => $c->where('slug', 'contoh-diagnosis-dasar')->where('status', 'draft')->where('title', 'Contoh · Diagnosis dasar')))
                ->lockForUpdate()->first();
            if (! $lesson || $lesson->quiz()->exists()) {
                return;
            }
            $quiz = $lesson->quiz()->create(['title' => 'Contoh · Dugaan atau bukti?', 'status' => 'draft', 'pass_percent' => 70]);
            $items = [
                ['Apa yang tercatat setelah dua aksesori diganti bersama?', 'Indikator pengisian kembali muncul.', 'Kedua aksesori pasti rusak.', 0],
                ['Mengapa perlu menguji satu perubahan setiap kali?', 'Agar semua dugaan langsung dianggap benar.', 'Agar pengaruh tiap perubahan dapat dibedakan.', 1],
            ];
            foreach ($items as $i => [$prompt,$a,$b,$key]) {
                $question = $quiz->questions()->create(['prompt' => $prompt, 'position' => $i + 1]);
                foreach ([$a, $b] as $j => $label) {
                    $question->options()->create(['position' => $j + 1, 'label' => $label, 'is_correct' => $key === $j]);
                }
            }
        });
    }
}
