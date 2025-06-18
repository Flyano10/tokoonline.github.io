@extends('themes.indotoko.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Pesanan #12345</h4>
                    <span class="badge bg-warning">Pending</span>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <h5>Item Pesanan</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Produk 1</td>
                                            <td>IDR 100,000</td>
                                            <td>2</td>
                                            <td>IDR 200,000</td>
                                        </tr>
                                        <tr>
                                            <td>Produk 2</td>
                                            <td>IDR 150,000</td>
                                            <td>1</td>
                                            <td>IDR 150,000</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="mt-4">Informasi Pengiriman</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p><strong>Nama:</strong> John Doe</p>
                                    <p><strong>Alamat:</strong> Jl. Contoh No. 123, Jakarta</p>
                                    <p><strong>Telepon:</strong> 081234567890</p>
                                    <p><strong>Kurir:</strong> JNE</p>
                                    <p><strong>Layanan:</strong> Regular</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <h5>Ringkasan</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span>IDR 350,000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Ongkos Kirim</span>
                                        <span>IDR 15,000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Pajak</span>
                                        <span>IDR 38,500</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <strong>Total</strong>
                                        <strong class="text-primary">IDR 403,500</strong>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Metode Pembayaran:</strong><br>
                                        Transfer Bank
                                    </div>

                                    <div class="d-grid gap-2">
                                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                                            <i class='bx bx-arrow-back'></i> Kembali
                                        </a>
                                        <form action="{{ route('orders.destroy', 1) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                <i class='bx bx-x'></i> Batalkan Pesanan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 