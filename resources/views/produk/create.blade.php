@extends('layout.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-success text-white">
        <h4>Tambah Produk</h4>
    </div>

    <div class="card-body">

        <form action="/produk" method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama Produk</label>

                <input type="text"
                       name="nama_produk"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Harga</label>

                <input type="number"
                       name="harga"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Stok</label>

                <input type="number"
                       name="stok"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Kategori</label>

                <input type="text"
                       name="kategori"
                       class="form-control">
            </div>

            <button type="submit"
                    class="btn btn-success">

                Simpan

            </button>

        </form>

    </div>

</div>

@endsection