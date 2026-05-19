@extends('layout.app')

@section('content')

<h2 class="mb-4">
    Dashboard Data Produk
</h2>

<!-- Statistik -->
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card-box bg-success shadow">
            <h4>Total Produk</h4>
            <h2>{{ $produk->count() }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-primary shadow">
            <h4>Stok Tersedia</h4>
            <h2>{{ $produk->sum('stok') }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-warning shadow">
            <h4>Kategori</h4>
            <h2>Warung</h2>
        </div>
    </div>

</div>

<!-- Card Table -->
<div class="card shadow border-0">

    <div class="card-header bg-success text-white d-flex justify-content-between">

        <h5>Data Produk Warung</h5>

        <a href="/produk/create" class="btn btn-light btn-sm">
            + Tambah Produk
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-success">

                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @foreach($produk as $p)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>Rp {{ number_format($p->harga) }}</td>
                    <td>{{ $p->stok }}</td>
                    <td>{{ $p->kategori }}</td>

                    <td>

                        <a href="/produk/{{ $p->id }}/edit"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="/produk/{{ $p->id }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection