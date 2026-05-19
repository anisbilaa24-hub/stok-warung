@extends('layout.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-warning text-dark">
        <h4>Edit Produk</h4>
    </div>

    <div class="card-body">

        <form action="/produk/{{ $produk->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Produk</label>

                <input type="text"
                       name="nama_produk"
                       value="{{ $produk->nama_produk }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Harga</label>

                <input type="number"
                       name="harga"
                       value="{{ $produk->harga }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Stok</label>

                <input type="number"
                       name="stok"
                       value="{{ $produk->stok }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Kategori</label>

                <input type="text"
                       name="kategori"
                       value="{{ $produk->kategori }}"
                       class="form-control">
            </div>

            <button type="submit"
                    class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

@endsection