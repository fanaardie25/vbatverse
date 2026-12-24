<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['first_lesson', 'Langkah pertama', 'Menyelesaikan pelajaran pertama.'],
            ['first_quiz', 'Kuis pertama', 'Lulus kuis untuk pertama kali.'],
        ] as [$code,$name,$description]) {
            Achievement::firstOrCreate(['code' => $code], compact('name', 'description'));
        }
    }
}
