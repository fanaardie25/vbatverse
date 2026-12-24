@extends('account.layout', ['title' => 'Coba lagi sebentar'])
@section('content')
    <p>Terlalu banyak percobaan. Tunggu satu menit sebelum mencoba lagi.</p>
    <a class="link" href="{{ route('home') }}">Kembali ke VBATVERSE</a>
@endsection
