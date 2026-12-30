@extends('layouts.app')
@section('content')
<div class="sec">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <h2>Kelola Data Bencana</h2>
            <p class="mut">Tambah, ubah, dan pantau informasi bencana SIGAP.</p>
        </div>
        <a class="btn" href="{{ route('admin.bencana.create') }}">+ Tambah Bencana</a>
    </div>

    <div class="card tw" style="margin-top:18px">
        <table>
            <thead><tr><th>Nama Bencana</th><th>Lokasi</th><th>Tanggal</th><th>Korban</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($disasters as $disaster)
                <tr>
                    <td>@if($disaster->photo)<img src="{{ asset('storage/'.$disaster->photo) }}" alt="Foto {{ $disaster->name }}" style="display:block;width:90px;height:60px;object-fit:cover">@endif<strong>{{ $disaster->name }}</strong><br><span class="mut">{{ $disaster->type }}</span></td>
                    <td>{{ $disaster->location }}</td>
                    <td>{{ $disaster->event_date?->format('d/m/Y') }}</td>
                    <td>{{ number_format($disaster->victim_count) }}</td>
                    <td><span class="badge {{ $disaster->status }}">{{ $disaster->status }}</span></td>
                    <td style="white-space:nowrap">
                        <a class="btn s" href="{{ route('admin.bencana.edit', $disaster) }}" style="background:transparent;border-color:#b08d57;color:#b08d57">Edit</a>
                        <form method="POST" action="{{ route('admin.bencana.destroy', $disaster) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus data bencana ini?')">
                            @csrf @method('DELETE')
                            <button class="btn s" type="submit" style="background:#9b3434;border-color:#9b3434">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data bencana. Klik “Tambah Bencana” untuk memasukkan data pertama.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p style="margin-top:18px"><a href="{{ url('/dashboard') }}">← Kembali ke Dashboard Admin</a></p>
</div>
@endsection
