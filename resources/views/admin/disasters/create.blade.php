@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Tambah Data Bencana</h2>
    @include('admin.disasters.form', ['disaster' => null, 'action' => route('admin.bencana.store'), 'method' => 'POST'])
</div>
@endsection
