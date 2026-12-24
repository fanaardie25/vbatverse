<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => 'Gunakan alamat email yang valid.',
    'current_password' => 'Kata sandi saat ini tidak cocok.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah digunakan.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'exists' => 'Pilihan :attribute tidak tersedia.',
    'regex' => 'Format :attribute tidak valid.',
    'uuid' => 'ID operasi tidak valid.',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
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
