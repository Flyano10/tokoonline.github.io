@extends('themes.indotoko.layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 120px;">
    <h2 class="mb-4 fw-bold">Keranjang Belanja</h2>
    
    @if($cart && $cart->items->count() > 0)
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('carts.update') }}">
                        @csrf
                        @method('PUT')
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart->items as $item)
                                <tr>
                                    <td class="d-flex align-items-center gap-3">
                                        <img src="{{ $item->product && !empty($item->product->featured_image) ? asset($item->product->featured_image) : asset('themes/indotoko/assets/img/shop_01.jpg') }}" alt="{{ $item->product->name ?? '' }}" width="60" class="rounded-3">
                                        <div>
                                            <div class="fw-bold">{{ $item->product->name ?? '-' }}</div>
                                            <div class="small text-muted">SKU: {{ $item->product->sku ?? '-' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($item->product && $item->product->has_sale_price)
                                            <div class="text-success fw-bold">IDR {{ $item->product->sale_price_label }}</div>
                                            <div class="text-muted text-decoration-line-through small">IDR {{ $item->product->price_label }}</div>
                                        @elseif($item->product)
                                            <div class="fw-bold">IDR {{ $item->product->price_label }}</div>
                                        @else
                                            <div class="fw-bold">-</div>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="number" name="qty[{{ $item->id ?? '' }}]" class="form-control form-control-sm" value="{{ $item->qty }}" min="1" max="{{ $item->product->stock ?? 99 }}" style="width:70px;">
                                    </td>
                                    <td>
                                        @if ($item->product && $item->product->has_sale_price)
                                            <span class="fw-bold text-success">IDR {{ number_format($item->qty * $item->product->sale_price) }}</span>
                                        @elseif($item->product)
                                            <span class="fw-bold">IDR {{ number_format($item->qty * $item->product->price) }}</span>
                                        @else
                                            <span class="fw-bold">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('carts.destroy', $item->id ?? '') }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                            <i class="bx bx-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between mt-3">
                            <button type="submit" class="btn btn-outline-primary rounded-pill px-4 py-2">
                                <i class="bx bx-refresh"></i> Update Keranjang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body p-4">
                    <h5 class="mb-3">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>IDR {{ $cart->base_total_price_label ?? '-' }}</span>
                    </div>
                    @if($cart->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon</span>
                        <span class="text-success">- IDR {{ $cart->discount_amount_label ?? '-' }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak (11%)</span>
                        <span>IDR {{ $cart->tax_amount_label ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkir</span>
                        <span>IDR 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total</span>
                        <span class="text-success">IDR {{ $cart->grand_total_label ?? '-' }}</span>
                    </div>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-success w-100 py-3 fw-bold rounded-pill">
                        <i class="bx bx-shopping-bag"></i> Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="bx bx-shopping-bag" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">Keranjang Belanja Kosong</h4>
        <p class="text-muted">Belum ada produk di keranjang belanja Anda.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill px-4 py-2">
            <i class="bx bx-store"></i> Mulai Belanja
        </a>
    </div>
    @endif
</div>
@endsection