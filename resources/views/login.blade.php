@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Masuk</h2>
    <form class="card" method="POST" action="/login">
        @csrf
        <label>Email</label><input name="email" type="email" value="{{ old('email') }}" required>
        <label>Password</label><input name="password" type="password" required>
        <p><button class="btn">Masuk</button></p>
        <p class="mut">Belum punya akun? <a href="/daftar">Daftar di sini</a></p>
    </form>
</div>
@endsection