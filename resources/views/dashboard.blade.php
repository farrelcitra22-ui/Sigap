@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Dashboard {{ auth()->user()->roleName() }}</h2>
    @if (auth()->user()->roleName() === 'Admin')
        <div style="margin:0 0 18px"><a class="btn" href="{{ route('admin.bencana.index') }}">Kelola Data Bencana</a></div>
    @endif
    <div class="card tw">
        <table>
            <tr><th>Bencana</th><th>Pelapor</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($disasters as $d)
                <tr>
                    <td>{{ $d->name }}<br><span class="mut">{{ $d->description }}</span></td>
                    <td>{{ $d->reporter_name }}<br>{{ $d->reporter_phone }}</td>
                    <td><span class="badge {{ $d->status }}">{{ $d->status }}</span></td>
                    <td>
                        @if (! $d->is_verified && auth()->user()->roleName() === 'Admin')
                            <form method="POST" action="/disasters/{{ $d->id }}/verify">
                                @csrf <button class="btn s">Verifikasi</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada laporan.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
