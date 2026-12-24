<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('vbatverse:admin', function () {
    if (! app()->environment(['local', 'testing'])) {
        $this->error('Perintah ini hanya untuk lingkungan lokal.');

        return 1;
    }

    $data = [
        'name' => trim((string) $this->ask('Nama')),
        'email' => strtolower(trim((string) $this->ask('Email'))),
        'password' => $this->secret('Kata sandi'),
        'password_confirmation' => $this->secret('Konfirmasi kata sandi'),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
    ]);

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    $user = new User($validator->validated());
    $user->role = 'admin';
    $user->save();
    $this->info('Admin aktif berhasil dibuat.');

    return 0;
})->purpose('Buat akun admin aktif secara interaktif');
