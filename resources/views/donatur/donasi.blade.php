@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Donasi</h2>

    @if ($disasters->isEmpty())
        <div class="card">Belum ada bencana yang bisa didonasi.</div>
    @else
        <form class="card" method="POST" action="/donasi">
            @csrf
            <label>Untuk bencana</label>
            <select name="disaster_id">
                @foreach ($disasters as $d)
                    <option value="{{ $d->id }}" @selected(old('disaster_id') == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>

            <label>Nama donatur (boleh dikosongkan)</label>
            <input name="donor_name" value="{{ old('donor_name', auth()->user()?->name) }}">

            <label>Jumlah (Rp)</label>
            <input name="amount" type="number" min="10000" value="{{ old('amount') }}" required>

            <label>Metode pembayaran</label>
            <select name="payment_method_id">
                @foreach ($methods as $m)
                    <option value="{{ $m->id }}" @selected(old('payment_method_id') == $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>

            <p><button class="btn">❤ Donasi Sekarang</button></p>
        </form>
    @endif
</div>
@endsection