@extends('layouts.main')

@section('content')
<div class="card p-4 shadow">
    <h2>Detail Barang</h2>
    <p>Nama Barang: <strong>{{ $nama }}</strong></p>

    <a href="{{ url('/barang') }}" class="btn btn-primary mt-3">Kembali</a>
</div>
@endsection