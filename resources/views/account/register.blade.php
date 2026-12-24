@extends('account.layout', ['title' => 'Daftar sebagai siswa'])
@section('content')
    <form class="account-form" method="post" action="{{ route('register') }}">
        @csrf
        <x-field name="name" label="Nama" autocomplete="name" maxlength="100" />
        <x-field name="email" label="Email" type="email" autocomplete="email" />
        @include('account.new-password')
        <button class="primary">Buat akun</button>
    </form>
    <a href="{{ route('login') }}" class="link">Sudah punya akun? Masuk</a>
@endsection
