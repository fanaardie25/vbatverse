<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment(['local', 'testing'])) {
            User::firstOrCreate(
                ['email' => 'siswa-contoh@example.test'],
                ['name' => 'Siswa Contoh', 'password' => Str::random(48)],
            );
        }
    }
}
