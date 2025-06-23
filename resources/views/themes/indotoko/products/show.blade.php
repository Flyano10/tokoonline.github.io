@extends('themes.indotoko.layouts.app')

@section('content')
<section class="breadcrumb-section pb-4 pb-md-4 pt-4 pt-md-4">
    <div class="container">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ url('products') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</section>
<section class="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <img src="{{ $product->featured_image ? asset($product->featured_image) : asset('themes/indotoko/assets/img/product_single_01.jpg') }}" alt="{{ $product->name }}" class="img-fluid rounded shadow w-100" style="max-height:420px;object-fit:cover;">
                </div>
                {{-- Galeri thumbnail jika ada --}}
                @if(isset($product->gallery) && count($product->gallery) > 0)
                <div class="d-flex gap-2 mb-3">
                    @foreach($product->gallery as $img)
                        <img src="{{ asset($img) }}" alt="{{ $product->name }}" class="img-thumbnail" style="width:70px;height:70px;object-fit:cover;">
                    @endforeach
                </div>
                @endif
            </div>
            <div class="col-md-6">
                <div class="product-detail mt-6 mt-md-0">
                    <h1 class="mb-2 fw-bold" style="font-size:2rem;">{{ $product->name }}</h1>
                    <div class="mb-2 d-flex align-items-center gap-2">
                        <span class="text-warning fs-5">
                            <i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star-half"></i>
                        </span>
                        <a href="#" class="ms-1 text-success">(30 ulasan)</a>
                    </div>
                    <div class="mb-3">
                        @if ($product->hasSalePrice)
                            <span class="fw-bold fs-3 text-success">Rp {{ $product->sale_price_label }}</span>
                            <span class="text-decoration-line-through text-muted ms-2">Rp {{ $product->price_label }}</span>
                            <span class="badge bg-danger ms-2">{{ $product->discount_percent }}% Diskon</span>
                        @else
                            <span class="fw-bold fs-3 text-success">Rp {{ $product->price_label }}</span>
                        @endif
                    </div>
                    <div class="mb-2">
                        @if($product->stock_status_label == 'In Stock')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Stok Habis</span>
                        @endif
                    </div>
                    <hr class="my-4">
                    <div class="product-select row g-2 align-items-center mb-3">
                        @include ('themes.indotoko.shared.flash')
                        {{ html()->form('post', route('carts.store'))->open() }}
                        <div class="col-4 col-md-3">
                            <input type="number" name="qty" value="1" class="form-control" min="1" />
                            <input type="hidden" name="product_id" value="{{ $product->id }}"/>
                        </div>
                        <div class="col-8 col-md-5 d-grid">
                            <button type="submit" class="btn btn-success mb-2"><i class="bx bx-cart-alt"></i> Tambah ke Keranjang</button>
                            <a href="{{ route('orders.checkout', ['product_id' => $product->id]) }}" class="btn btn-primary"> <i class="bx bx-bolt"></i> Pesan Sekarang</a>
                        </div>
                        <div class="col-12 col-md-4 d-grid">
                            <a class="btn btn-outline-danger" href="#" data-bs-toggle="tooltip" data-bs-html="true" aria-label="Wishlist"><i class="bx bx-heart"></i> Favorit</a>
                        </div>
                        {{ html()->form()->close() }}
                    </div>
                    <div class="product-info mt-4">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="fw-bold">Kode SKU:</td>
                                    <td>{{ $product->sku}}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Ketersediaan:</td>
                                    <td>{{ $product->stock_status_label }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kategori:</td>
                                    <td>{{ $product->categories->pluck('name')->join(', ') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pengiriman:</td>
                                    <td><small>Pengiriman 1 hari.<span class="text-muted"> (Ambil di toko gratis)</span></small></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <p>{!! $product->excerpt !!}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="product-description">
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-product-details-tab" data-bs-toggle="tab" data-bs-target="#nav-product-details" type="button" role="tab" aria-controls="nav-product-details" aria-selected="true">Deskripsi</button>
                        <button class="nav-link" id="nav-product-reviews-tab" data-bs-toggle="tab" data-bs-target="#nav-product-reviews" type="button" role="tab" aria-controls="nav-product-reviews" aria-selected="false">Ulasan</button>
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active p-3" id="nav-product-details" role="tabpanel" aria-labelledby="nav-product-details-tab">
                        <div class="my-8">
                        <p>{!! $product->body !!}</p>
                        </div>
                    </div>
                    <div class="tab-pane fade p-3" id="nav-product-reviews" role="tabpanel" aria-labelledby="nav-product-reviews-tab">
                        <div class="review-form">
                            <h3>Tulis ulasan</h3>
                            <form>
                                <div class="form-group mb-2">
                                    <label>Nama Anda</label>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="form-group mb-2">
                                    <label>Ulasan Anda</label>
                                    <textarea cols="4" class="form-control"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@push('styles')
<style>
.product-detail h1 { font-size:2rem; }
.product-detail .price { font-size:1.5rem; }
.product-detail .btn { font-size:1rem; padding: 0.5rem 1.2rem; border-radius: 10px; }
.product-detail .badge { font-size:1rem; }
@media (max-width: 767px) {
    .product-detail h1 { font-size:1.3rem; }
    .product-detail .btn { font-size:0.95rem; padding: 0.4rem 1rem; }
}
</style>
@endpush
@endsection