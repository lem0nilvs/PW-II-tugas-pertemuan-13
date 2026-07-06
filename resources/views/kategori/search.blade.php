@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Hasil Pencarian Kategori:
    <span class="badge bg-warning text-dark">
        {{ $keyword }}
    </span>
</h2>

<div class="row">

@forelse($hasil as $kategori)

<div class="col-md-4 mb-4">

    <div class="card h-100 border-primary">

        <div class="card-body">

            <h4 class="text-primary">
                {{ $kategori['nama'] }}
            </h4>

            <p>
                {{ $kategori['deskripsi'] }}
            </p>

            <span class="badge bg-success">
                {{ $kategori['jumlah_buku'] }} Buku
            </span>

        </div>

        <div class="card-footer">

            <a href="{{ route('kategori.show', $kategori['id']) }}"
               class="btn btn-primary btn-sm">
                Detail
            </a>

        </div>

    </div>

</div>

@empty

<div class="alert alert-danger">
    Data kategori dengan keyword
    <strong>"{{ $keyword }}"</strong>
    tidak ditemukan.
</div>

@endforelse

</div>

<a href="{{ route('kategori.index') }}"
   class="btn btn-secondary">
    Kembali
</a>

@endsection