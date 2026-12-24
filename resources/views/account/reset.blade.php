@extends('account.layout', ['title' => 'Atur ulang kata sandi'])
@section('content')
    <form class="account-form" method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" autocomplete="username" :value="$email" />
        @include('account.new-password')
        <button class="primary">Simpan kata sandi</button>
    </form>
    <a class="link" href="{{ route('password.request') }}">Minta tautan baru</a>
@endsection
