@extends('account.layout', ['title' => 'Profil saya'])
@section('content')
    <p class="text-slate-600">Peran akun · {{ auth()->user()->isActiveAdmin() ? 'Admin' : 'Siswa' }}</p>
    <form class="account-form" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')
        <x-field name="name" label="Nama" autocomplete="name" maxlength="100" :value="auth()->user()->name" />
        <x-field name="email" label="Email" type="email" autocomplete="email" :value="auth()->user()->email" />
        <p class="text-sm text-slate-600">Isi kata sandi saat ini untuk mengganti email atau kata sandi. Kosongkan kolom kata sandi baru jika tidak ingin menggantinya.</p>
        <x-field name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" :required="false" />
        @include('account.new-password', ['required' => false])
        <button class="primary">Simpan perubahan</button>
    </form>
    <div class="flex items-center justify-between gap-3">
        @if(auth()->user()->isActiveAdmin())
            <a class="link" href="{{ route('filament.admin.pages.dashboard') }}">Buka panel admin</a>
        @endif
        <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Keluar</button></form>
    </div>
    @if (!auth()->user()->isActiveAdmin())
        @include('courses.profile')
    @endif
@endsection
