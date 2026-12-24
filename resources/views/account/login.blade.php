@extends('account.layout', ['title' => 'Masuk'])
@section('content')
    <p class="text-slate-600">Akses akun belajar servis HP Anda.</p>
    <form class="account-form" method="post" action="{{ route('login') }}">
        @csrf
        <x-field name="email" label="Email" type="email" autocomplete="username" />
        <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" />
        <a class="link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        <button class="primary">Masuk</button>
    </form>
    <p class="text-sm">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar</a></p>
    <a class="link" href="{{ route('courses.index') }}">Lihat katalog kursus</a>
@endsection
