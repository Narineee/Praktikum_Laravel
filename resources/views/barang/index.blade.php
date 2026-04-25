@extends('layouts.main')

@section('content')
<h2>Daftar Barang</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data_barang as $b)
        <tr>
            <td>{{ $b['nama'] }}</td>
            <td>{{ $b['stok'] }}</td>
            <td>
                @if($b['stok'] > 0)
                    <span class="badge bg-success">Tersedia</span>
                @else
                    <span class="badge bg-danger">Habis</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection