<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function () {
            if (Course::whereSlug('contoh-diagnosis-dasar')->exists()) {
                return;
            }
            $category = Category::firstOrCreate(['slug' => 'contoh-diagnosis'], ['name' => 'Contoh · Diagnosis']);
            $course = $category->courses()->create(['slug' => 'contoh-diagnosis-dasar', 'title' => 'Contoh · Diagnosis dasar', 'summary' => 'Draf untuk ditinjau teknisi. Belajar membedakan dugaan dan bukti.', 'status' => 'draft', 'access_type' => 'free']);
            $chapter = $course->chapters()->create(['title' => 'Contoh · Menguji dugaan', 'position' => 1, 'status' => 'draft']);
            $chapter->lessons()->create(['title' => 'Contoh · Satu perubahan', 'position' => 1, 'status' => 'draft', 'kind' => 'text', 'body' => 'Dalam simulasi, indikator pengisian kembali muncul setelah dua aksesori diganti bersama. Catat pengamatan itu. Bukti tersebut belum menunjukkan aksesori mana yang bermasalah. Mengapa kita perlu mengubah satu variabel saja?']);
        });
    }
}
