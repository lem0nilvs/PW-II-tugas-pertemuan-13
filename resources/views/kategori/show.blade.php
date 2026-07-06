@extends('layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('kategori.index') }}">
                Kategori
            </a>
        </li>

        <li class="breadcrumb-item active">
            Detail
        </li>
    </ol>
</nav>

<div class="card mb-4">

    <div class="card-body">

        <h3>
            {{ $kategori['nama'] }}
        </h3>

        <p>
            {{ $kategori['deskripsi'] }}
        </p>

        <span class="badge bg-primary">
            {{ $kategori['jumlah_buku'] }} Buku
        </span>

    </div>

</div>

<h4>
    Daftar Buku
</h4>

<table class="table table-bordered">

    <thead class="table-dark">
        <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
        </tr>
    </thead>

    <tbody>

        @foreach($buku_list as $buku)

        <tr>
            <td>{{ $buku['kode'] }}</td>
            <td>{{ $buku['judul'] }}</td>
            <td>{{ $buku['penulis'] }}</td>
            <td>{{ $buku['tahun'] }}</td>
            <td>
                <span class="badge bg-success">
                    {{ $buku['stok'] }}
                </span>
            </td>
        </tr>

        @endforeach

    </tbody>

</table>

@endsection