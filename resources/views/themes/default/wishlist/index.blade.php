@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Keinginan Anda</h1>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Produk yang Anda Inginkan</div>
                <div class="card-body">
                    <p>Ini adalah halaman daftar keinginan Anda. Produk yang Anda tambahkan ke daftar keinginan akan muncul di sini.</p>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Contoh Produk Wishlist (akan diisi dari data backend) --}}
                            <tr>
                                <td>Nama Produk Wishlist 1</td>
                                <td>Rp 250.000</td>
                                <td>
                                    <button class="btn btn-success btn-sm">Tambahkan ke Keranjang</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Produk Wishlist 2</td>
                                <td>Rp 150.000</td>
                                <td>
                                    <button class="btn btn-success btn-sm">Tambahkan ke Keranjang</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            {{-- Akhir Contoh Produk Wishlist --}}
                        </tbody>
                    </table>

                    {{-- Jika wishlist kosong --}}
                    {{-- <p>Daftar keinginan Anda kosong.</p> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 