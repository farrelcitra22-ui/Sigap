@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Daftar Akun</h2>
    <form class="card" method="POST" action="/daftar">
        @csrf
        <label>Daftar sebagai</label>
        <select name="role">
            <option @selected(old('role') === 'Donatur')>Donatur</option>
            <option @selected(old('role') === 'Relawan')>Relawan</option>
        </select>
        <label>Nama</label><input name="name" value="{{ old('name') }}" required>
        <label>Email</label><input name="email" type="email" value="{{ old('email') }}" required>
        <label>Password </label><input name="password" type="password" required>
        <label>Ulangi password</label><input name="password_confirmation" type="password" required>

        <p class="mut">Tiga isian di bawah khusus Relawan.</p>
        <label>No. HP</label><input name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
        <label>Domisili</label><input name="domicile" value="{{ old('domicile') }}">
        <label>Jenis bantuan</label>
        <select name="aid_type">
            @foreach (['Bantuan evakuasi', 'Bantuan medis', 'Distribusi makanan', 'Distribusi pakaian', 'Bantuan logistik', 'Tenaga & transportasi'] as $b)
                <option @selected(old('aid_type') === $b)>{{ $b }}</option>
            @endforeach
        </select>
        <p><button class="btn">Daftar</button></p>
    </form>
</div>
@endsection