@extends('account.layout', ['title' => 'Lupa kata sandi?'])
@section('content')
    <p class="text-slate-600">Masukkan email akun Anda untuk menerima tautan pengaturan ulang.</p>
    <form class="account-form" method="post" action="{{ route('password.email') }}">
        @csrf
        <x-field name="email" label="Email" type="email" autocomplete="email" />
        <button class="primary">Kirim tautan</button>
    </form>
    <a class="link" href="{{ route('login') }}">Kembali ke halaman masuk</a>
@endsection
