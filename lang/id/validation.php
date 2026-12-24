<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => 'Gunakan alamat email yang valid.',
    'current_password' => 'Kata sandi saat ini tidak cocok.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah digunakan.',
    'min' => ['string' => ':attribute minimal :min karakter.'],
    'max' => ['string' => ':attribute maksimal :max karakter.'],
    'boolean' => 'Pilih status aktif atau nonaktif.',
    'in' => 'Pilihan :attribute tidak valid.',
    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'current_password' => 'Kata sandi saat ini',
        'role' => 'Peran',
        'token' => 'Token',
    ],
];
