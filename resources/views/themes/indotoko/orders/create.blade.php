@extends('themes.indotoko.layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Buat Pesanan Baru</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        Setiap kali Anda submit form ini, produk dan jumlah yang dipilih akan otomatis masuk ke keranjang (cart) backend. Ringkasan pesanan akan selalu sesuai dengan pilihan Anda.
                    </div>
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="product_id" class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                                    <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                                        <option value="">Pilih produk...</option>
                                        <option value="1">Produk 1 - IDR 100,000</option>
                                        <option value="2">Produk 2 - IDR 150,000</option>
                                        <option value="3">Produk 3 - IDR 200,000</option>
                                    </select>
                                    @error('product_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" min="1" value="1" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="address_id" class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                                    <select class="form-select @error('address_id') is-invalid @enderror" id="address_id" name="address_id" required>
                                        <option value="">Pilih alamat...</option>
                                        <option value="1">Rumah - Jl. Contoh No. 123, Jakarta</option>
                                        <option value="2">Kantor - Jl. Bisnis No. 456, Jakarta</option>
                                    </select>
                                    @error('address_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <div class="form-check">
                                        <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="transfer" value="transfer" required>
                                        <label class="form-check-label" for="transfer">
                                            Transfer Bank
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="cod" value="cod" required>
                                        <label class="form-check-label" for="cod">
                                            Cash on Delivery (COD)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="ewallet" value="ewallet" required>
                                        <label class="form-check-label" for="ewallet">
                                            E-Wallet
                                        </label>
                                    </div>
                                    @error('payment_method')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan khusus...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Harga Produk</span>
                                            <span id="product-price">IDR 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Jumlah</span>
                                            <span id="quantity-display">1</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal</span>
                                            <span id="subtotal">IDR 0</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Ongkos Kirim</span>
                                            <span id="shipping-cost">IDR 15,000</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Pajak (11%)</span>
                                            <span id="tax">IDR 0</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between mb-3">
                                            <strong>Total</strong>
                                            <strong class="text-primary" id="total">IDR 0</strong>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class='bx bx-check'></i> Buat Pesanan
                                            </button>
                                            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                                                <i class='bx bx-arrow-back'></i> Kembali
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    // Data produk
    const products = {
        1: { name: 'Produk 1', price: 100000 },
        2: { name: 'Produk 2', price: 150000 },
        3: { name: 'Produk 3', price: 200000 }
    };

    function calculateTotal() {
        const productId = document.getElementById('product_id').value;
        const quantity = parseInt(document.getElementById('quantity').value) || 0;
        const product = products[productId];

        if (product) {
            const subtotal = product.price * quantity;
            const shippingCost = 15000;
            const tax = subtotal * 0.11;
            const total = subtotal + shippingCost + tax;

            document.getElementById('product-price').textContent = `IDR ${product.price.toLocaleString('id-ID')}`;
            document.getElementById('quantity-display').textContent = quantity;
            document.getElementById('subtotal').textContent = `IDR ${subtotal.toLocaleString('id-ID')}`;
            document.getElementById('shipping-cost').textContent = `IDR ${shippingCost.toLocaleString('id-ID')}`;
            document.getElementById('tax').textContent = `IDR ${tax.toLocaleString('id-ID')}`;
            document.getElementById('total').textContent = `IDR ${total.toLocaleString('id-ID')}`;
        } else {
            document.getElementById('product-price').textContent = 'IDR 0';
            document.getElementById('quantity-display').textContent = '0';
            document.getElementById('subtotal').textContent = 'IDR 0';
            document.getElementById('tax').textContent = 'IDR 0';
            document.getElementById('total').textContent = 'IDR 0';
        }
    }

    document.getElementById('product_id').addEventListener('change', calculateTotal);
    document.getElementById('quantity').addEventListener('input', calculateTotal);

    // Jalankan otomatis saat halaman siap
    calculateTotal();
});
</script>
@endpush 