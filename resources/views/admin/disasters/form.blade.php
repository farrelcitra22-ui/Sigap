<form class="card" method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <label for="name">Nama bencana</label>
    <input id="name" name="name" value="{{ old('name', $disaster?->name) }}" placeholder="Contoh: Banjir di Kecamatan X" required maxlength="150">

    <label for="type">Jenis bencana</label>
    <select id="type" name="type" required>
        <option value="">Pilih jenis bencana</option>
        @foreach (['Banjir','Tanah Longsor','Gempa Bumi','Kebakaran','Angin Kencang','Letusan Gunung Api','Tsunami','Lainnya'] as $type)
            <option value="{{ $type }}" @selected(old('type', $disaster?->type) === $type)>{{ $type }}</option>
        @endforeach
    </select>

    <label for="location">Lokasi</label>
    <input id="location" name="location" value="{{ old('location', $disaster?->location) }}" placeholder="Desa/Kelurahan, Kecamatan, Kota" required maxlength="150">

    <label for="event_date">Tanggal kejadian</label>
    <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $disaster?->event_date?->format('Y-m-d')) }}" required>

    <label for="victim_count">Jumlah korban terdampak</label>
    <input id="victim_count" type="number" min="0" name="victim_count" value="{{ old('victim_count', $disaster?->victim_count ?? 0) }}">

    <label for="damage_level">Tingkat kerusakan</label>
    <select id="damage_level" name="damage_level" required>
        @foreach (['Ringan','Sedang','Berat'] as $level)
            <option value="{{ $level }}" @selected(old('damage_level', $disaster?->damage_level ?? 'Sedang') === $level)>{{ $level }}</option>
        @endforeach
    </select>

    <label for="status">Status bencana</label>
    <select id="status" name="status" required>
        @foreach (['Aktif','Siaga','Selesai'] as $status)
            <option value="{{ $status }}" @selected(old('status', $disaster?->status ?? 'Aktif') === $status)>{{ $status }}</option>
        @endforeach
    </select>

    <label for="description">Keterangan</label>
    <textarea id="description" name="description" rows="5" placeholder="Jelaskan kondisi dan kebutuhan di lokasi">{{ old('description', $disaster?->description) }}</textarea>

    <label for="photo">Foto bencana (opsional, maksimal 2 MB)</label>
    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
        <button class="btn" type="submit">Simpan Data</button>
        <a class="btn o" href="{{ route('admin.bencana.index') }}">Batal</a>
    </div>
</form>
