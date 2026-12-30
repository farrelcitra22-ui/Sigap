@extends('layouts.app')
@section('content')
<div class="hero">
    <h1>Bersama Kita <span class="hl">Bangkit Lebih Kuat</span></h1>
    <p>Informasi cepat, bantuan tepat, untuk korban bencana di seluruh Indonesia.</p>
    <a class="btn" href="/donasi">Donasi Sekarang</a>
    @guest
        <a class="btn o" href="/daftar">Daftar Relawan</a>
    @endguest
    @if (auth()->user()?->roleName() === 'Relawan')
        <a class="btn o" href="/relawan">Status Relawan Saya</a>
    @endif
</div>

<div class="grid g4">
    @foreach ([
        'Informasi Bencana' => 'Update terkini',
        'Donasi Aman' => 'Transparan dan terpercaya',
        'Relawan Peduli' => 'Bantu dengan aksi nyata',
        'Bersama SIGAP' => 'Untuk Indonesia',
    ] as $judul => $ket)
        <div class="card feat"><b>{{ $judul }}</b><span class="mut">{{ $ket }}</span></div>
    @endforeach
</div>

<div class="sec">
    <h2>Dampak Kita Bersama</h2>
    <div class="grid g4">
        @foreach ($stats as [$label, $nilai, $warna])
            <div class="stat"><b>{{ $nilai }}</b>{{ $label }}</div>
        @endforeach
    </div>
</div>

<div class="sec">
    <h2>Informasi Terkini</h2>
    @include('cards')
</div>
@endsection