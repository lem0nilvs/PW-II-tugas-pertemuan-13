@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Daftar Kategori Buku
</h2>

<form id="searchForm" class="mb-4">
    <div class="input-group">

        <input type="text"
               id="keyword"
               class="form-control"
               placeholder="Cari kategori...">

        <button type="submit"
                class="btn btn-primary">
            Cari
        </button>

    </div>
</form>

<div class="row">

@foreach($kategori_list as $kategori)

<div class="col-md-4 mb-4">

    <div class="card h-100">

        <div class="card-body">

            <h4>{{ $kategori['nama'] }}</h4>

            <p>{{ $kategori['deskripsi'] }}</p>

            <span class="badge bg-primary">
                {{ $kategori['jumlah_buku'] }} Buku
            </span>

        </div>

        <div class="card-footer">

            <a href="{{ route('kategori.show', $kategori['id']) }}"
               class="btn btn-success btn-sm">
                Detail
            </a>

        </div>

    </div>

</div>

@endforeach

</div>

<script>
document.getElementById('searchForm')
    .addEventListener('submit', function(e){

    e.preventDefault();

    let keyword = document
        .getElementById('keyword')
        .value;

    window.location.href =
        "/kategori/search/" + keyword;
});
</script>

@endsection