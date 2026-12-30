@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Status Relawan Saya</h2>
    <div class="card">
        @if ($volunteer)
            <p><b>{{ $volunteer->name }}</b> <span class="badge">{{ $volunteer->status }}</span></p>
            <p>No. HP: {{ $volunteer->phone }}<br>Domisili: {{ $volunteer->domicile }}<br>Jenis bantuan: {{ $volunteer->aid_type }}</p>
        @else
            <p class="mut">Data relawan untuk akun ini belum ada. Hubungi Admin.</p>
        @endif
    </div>
</div>
@endsection
