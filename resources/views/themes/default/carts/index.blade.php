@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Halaman Keranjang Anda</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white"><h5 class="mb-0">Produk di Keranjang</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th></th> {{-- Untuk gambar produk --}}
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Kuantitas</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Contoh Produk (akan diisi dari data backend) --}}
                                <tr class="border-bottom">
                                    <td><img src="https://via.placeholder.com/60" alt="Produk" class="img-thumbnail"></td>
                                    <td><h6 class="mb-0">Nama Produk 1</h6><small class="text-muted">Kategori: Elektronik</small></td>
                                    <td>Rp 100.000</td>
                                    <td>
                                        <div class="input-group input-group-sm quantity-control" style="width: 120px;">
                                            <button class="btn btn-outline-secondary" type="button">-</button>
                                            <input type="text" class="form-control text-center" value="1" readonly>
                                            <button class="btn btn-outline-secondary" type="button">+</button>
                                        </div>
                                    </td>
                                    <td><strong>Rp 100.000</strong></td>
                                    <td>
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <td><img src="https://via.placeholder.com/60" alt="Produk" class="img-thumbnail"></td>
                                    <td><h6 class="mb-0">Nama Produk 2</h6><small class="text-muted">Kategori: Pakaian</small></td>
                                    <td>Rp 50.000</td>
                                    <td>
                                        <div class="input-group input-group-sm quantity-control" style="width: 120px;">
                                            <button class="btn btn-outline-secondary" type="button">-</button>
                                            <input type="text" class="form-control text-center" value="2" readonly>
                                            <button class="btn btn-outline-secondary" type="button">+</button>
                                        </div>
                                    </td>
                                    <td><strong>Rp 100.000</strong></td>
                                    <td>
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                    </td>
                                </tr>
                                {{-- Akhir Contoh Produk --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Lanjutkan Belanja</a>
                        <button class="btn btn-warning">Perbarui Keranjang</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white"><h5 class="mb-0">Ringkasan Pesanan</h5></div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                            Subtotal
                            <span>Rp 200.000</span> {{-- Akan diisi dari data backend --}}
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                            Pengiriman
                            <span>Rp 15.000</span> {{-- Akan diisi dari data backend --}}
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light font-weight-bold">
                            <h5>Total</h5>
                            <h5>Rp 215.000</h5> {{-- Akan diisi dari data backend --}}
                        </li>
                    </ul>
                    <button class="btn btn-success btn-lg btn-block mt-3 w-100">Lanjutkan ke Pembayaran</button>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white"><h5 class="mb-0">Detail Pembayaran</h5></div>
                <div class="card-body">
                    <form>
                        <div class="form-group mb-3">
                            <label for="paymentMethod" class="form-label">Pilih Metode Pembayaran</label>
                            <select class="form-select" id="paymentMethod">
                                <option value="card">Kartu Kredit/Debit</option>
                                <option value="bank_transfer">Transfer Bank</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div id="cardDetails" class="payment-details mt-3">
                            <div class="form-group mb-3">
                                <label for="cardNumber" class="form-label">Nomor Kartu</label>
                                <input type="text" class="form-control" id="cardNumber" placeholder="**** **** **** ****">
                            </div>
                            <div class="form-group mb-3">
                                <label for="expiryDate" class="form-label">Tanggal Kadaluarsa</label>
                                <input type="text" class="form-control" id="expiryDate" placeholder="MM/YY">
                            </div>
                            <div class="form-group mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="cvv" placeholder="***">
                            </div>
                        </div>

                        <div id="bankTransferDetails" class="payment-details mt-3" style="display: none;">
                            <p class="alert alert-info">Silakan transfer ke rekening berikut:</p>
                            <p><strong>Bank:</strong> Bank Contoh</p>
                            <p><strong>Nomor Rekening:</strong> 1234567890</p>
                            <p><strong>Atas Nama:</strong> Nama Perusahaan</p>
                            <p class="mt-2">Setelah transfer, harap konfirmasi pembayaran Anda.</p>
                        </div>

                        <div id="eWalletDetails" class="payment-details mt-3" style="display: none;">
                            <p class="alert alert-info">Scan QR Code berikut dengan aplikasi E-Wallet Anda:</p>
                            <div class="text-center mb-3">
                                <img src="https://via.placeholder.com/150" alt="QR Code" class="img-fluid border p-2 rounded">
                            </div>
                            <p class="text-center">Atau transfer ke nomor E-Wallet: <strong>0812-XXXX-XXXX</strong></p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block mt-4 w-100">Konfirmasi Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentMethodSelect = document.getElementById('paymentMethod');
        const cardDetails = document.getElementById('cardDetails');
        const bankTransferDetails = document.getElementById('bankTransferDetails');
        const eWalletDetails = document.getElementById('eWalletDetails');

        function showPaymentDetails(method) {
            cardDetails.style.display = 'none';
            bankTransferDetails.style.display = 'none';
            eWalletDetails.style.display = 'none';

            if (method === 'card') {
                cardDetails.style.display = 'block';
            } else if (method === 'bank_transfer') {
                bankTransferDetails.style.display = 'block';
            } else if (method === 'e_wallet') {
                eWalletDetails.style.display = 'block';
            }
        }

        // Tampilkan detail pembayaran yang sesuai saat halaman dimuat
        showPaymentDetails(paymentMethodSelect.value);

        // Tambahkan event listener untuk perubahan pada dropdown
        paymentMethodSelect.addEventListener('change', function() {
            showPaymentDetails(this.value);
        });
    });
</script>
@endpush 