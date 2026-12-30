@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Lapor Bencana</h2>
    <form class="card" method="POST" action="/lapor" enctype="multipart/form-data">
        @csrf
        <label>Nama pelapor *</label><input name="reporter_name" value="{{ old('reporter_name') }}" required>
        <label>No. HP *</label><input name="reporter_phone" type="tel" value="{{ old('reporter_phone') }}" required>
        <label>Jenis bencana *</label>
        <select name="type">
            @foreach (['Banjir', 'Banjir Bandang', 'Gempa Bumi', 'Tsunami', 'Letusan Gunung Api', 'Tanah Longsor', 'Angin Puting Beliung', 'Cuaca Ekstrem', 'Gelombang Ekstrem dan Abrasi', 'Kekeringan', 'Kebakaran Hutan dan Lahan', 'Kebakaran Permukiman', 'Epidemi dan Wabah Penyakit', 'Gagal Teknologi', 'Konflik Sosial', 'Bencana Lainnya'] as $j)
                <option @selected(old('type') === $j)>{{ $j }}</option>
            @endforeach
        </select>
        <label>Lokasi kejadian *</label><input name="location" value="{{ old('location') }}" required>
        <label>Tanggal kejadian *</label><input name="event_date" type="date" value="{{ old('event_date', date('Y-m-d')) }}" required>
        <label>Perkiraan korban</label><input name="victim_count" type="number" min="0" value="{{ old('victim_count', 0) }}">
        <label>Deskripsi *</label><textarea name="description" rows="4" style="width:100%" required>{{ old('description') }}</textarea>
        <label>Foto (maks. 2MB)</label><input name="photo" type="file" accept="image/*">
        <p><button class="btn">Kirim Laporan</button></p>
    </form>
</div>
@endsection
