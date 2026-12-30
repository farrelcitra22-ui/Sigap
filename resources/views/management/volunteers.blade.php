@extends('layouts.app')
@section('content')
<div class="sec">
<h2>Manajemen Relawan</h2>
<p><a href="{{ url('/dashboard') }}">← Kembali ke Dashboard</a></p>
<div class="card tw"><table><tr><th>Nama</th><th>Kontak</th><th>Domisili</th><th>Keahlian</th><th>Status</th></tr>@forelse($volunteers as $v)<tr><td>{{ $v->name }}</td><td>{{ $v->phone }}</td><td>{{ $v->domicile }}</td><td>{{ $v->aid_type }}</td><td>{{ $v->status }} @if(auth()->user()->roleName()==='Admin' && $v->status==='Menunggu')<form method="POST" action="/management/volunteers/{{ $v->id }}">@csrf @method('PATCH')<select name="status"><option>Disetujui</option><option>Ditolak</option></select><button class="btn s">Simpan</button></form>@endif</td></tr>@empty<tr><td colspan="5">Belum ada relawan.</td></tr>@endforelse</table></div>
</div>
@endsection
