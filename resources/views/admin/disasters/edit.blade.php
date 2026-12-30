@extends('layouts.app')
@section('content')
<div class="sec">
    <h2>Edit Data Bencana</h2>
    @include('admin.disasters.form', ['action' => route('admin.bencana.update', $disaster), 'method' => 'PUT'])
</div>
@endsection
