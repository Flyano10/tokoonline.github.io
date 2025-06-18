@extends('themes.indotoko.layouts.app')

@section('content')
<section class="breadcrumb-section pb-4 pb-md-4 pt-4 pt-md-4">
    <div class="container">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Daftar Pesanan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Buat Pesanan Baru</li>
            </ol>
        </nav>
    </div>
</section>

<section class="main-content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 bg-light border-0 section-header">
                    <div class="card-body p-5">
                        <h2 class="mb-0">Buat Pesanan Baru</h2>
                        <p class="text-muted mb-0">Isi form di bawah ini untuk membuat pesanan baru</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('orders.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <div class="row">
                        <!-- Form Pesanan -->
                        <div class="col-lg-8">
                            <!-- Pilihan Produk -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0"><i class='bx bx-package'></i> Pilihan Produk</h5>
                                </div>
                                <div class="card-body">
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
                                </div>
                            </div>

                            <!-- Alamat Pengiriman -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0"><i class='bx bx-map'></i> Alamat Pengiriman</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="address_id" class="form-label">Pilih Alamat <span class="text-danger">*</span></label>
                                        <select class="form-select @error('address_id') is-invalid @enderror" id="address_id" name="address_id" required>
                                            <option value="">Pilih alamat...</option>
                                            <option value="1">Rumah - Jl. Contoh No. 123, Jakarta</option>
                                            <option value="2">Kantor - Jl. Bisnis No. 456, Jakarta</option>
                                        </select>
                                        @error('address_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                            <i class='bx bx-plus'></i> Tambah Alamat Baru
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0"><i class='bx bx-credit-card'></i> Metode Pembayaran</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="transfer" value="transfer" required>
                                            <label class="form-check-label" for="transfer">
                                                <i class='bx bx-bank'></i> Transfer Bank
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="cod" value="cod" required>
                                            <label class="form-check-label" for="cod">
                                                <i class='bx bx-money'></i> Cash on Delivery (COD)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio" name="payment_method" id="ewallet" value="ewallet" required>
                                            <label class="form-check-label" for="ewallet">
                                                <i class='bx bx-wallet'></i> E-Wallet
                                            </label>
                                        </div>
                                        @error('payment_method')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0"><i class='bx bx-note'></i> Catatan (Opsional)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan khusus untuk pesanan Anda...">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Pesanan -->
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0"><i class='bx bx-receipt'></i> Ringkasan Pesanan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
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
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-first">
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
</section>

<!-- Modal Tambah Alamat -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAddressModalLabel">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addressForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="first_name" class="form-label">Nama Depan</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="last_name" class="form-label">Nama Belakang</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="address1" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address1" name="address1" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="address2" class="form-label">Alamat Tambahan (Opsional)</label>
                        <input type="text" class="form-control" id="address2" name="address2">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="city" class="form-label">Kota</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="postal_code" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-first" onclick="saveAddress()">Simpan Alamat</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Data produk (dalam praktik nyata, ini akan diambil dari database)
const products = {
    1: { name: 'Produk 1', price: 100000 },
    2: { name: 'Produk 2', price: 150000 },
    3: { name: 'Produk 3', price: 200000 }
};

// Fungsi untuk menghitung total
function calculateTotal() {
    const productId = document.getElementById('product_id').value;
    const quantity = parseInt(document.getElementById('quantity').value) || 0;
    const product = products[productId];
    
    if (product) {
        const subtotal = product.price * quantity;
        const shippingCost = 15000;
        const tax = subtotal * 0.11;
        const total = subtotal + shippingCost + tax;
        
        document.getElementById('product-price').textContent = `IDR ${subtotal.toLocaleString('id-ID')}`;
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

// Event listeners
document.getElementById('product_id').addEventListener('change', calculateTotal);
document.getElementById('quantity').addEventListener('input', calculateTotal);

// Fungsi untuk menyimpan alamat
function saveAddress() {
    // Implementasi untuk menyimpan alamat
    alert('Fitur tambah alamat akan diimplementasikan sesuai dengan backend yang ada');
    document.getElementById('addAddressModal').querySelector('.btn-close').click();
}

// Inisialisasi perhitungan
calculateTotal();
</script>
@endpush

@push('styles')
<style>
.sticky-top {
    z-index: 1020;
}

.form-check {
    margin-bottom: 0.5rem;
}

.form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}
</style>
@endpush 