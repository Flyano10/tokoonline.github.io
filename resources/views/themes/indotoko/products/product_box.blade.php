@php
    $productLink = '#';
    $isValidProduct = isset($product->slug, $product->sku) && isset($product->categories) && $product->categories->count() > 0;
    if($isValidProduct) {
        $productLink = shop_product_link($product);
    }
@endphp
<div class="col-lg-3 col-6 mb-4">
    <div class="card card-product card-body p-lg-4 p-3 border-0 shadow-sm rounded-4 h-100 position-relative product-card-custom">
        @if(isset($product->sale_price) && $product->sale_price > 0 && $product->sale_price < $product->price)
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Diskon</span>
        @endif
        <a href="{{ $productLink }}" @if(!$isValidProduct) onclick="alert('Produk tidak valid!'); return false;" @endif>
            <img src="{{ $product->featured_image ? asset($product->featured_image) : asset('themes/indotoko/assets/img/product_single_01.jpg') }}" alt="{{ $product->name }}" class="img-fluid rounded-3 product-img-custom mx-auto d-block" style="max-height:220px;object-fit:cover;">
        </a>
        <h3 class="product-name mt-3 fw-bold text-center small">{{ $product->name }}</h3>
        <div class="rating text-center mb-2">
            <i class="bx bxs-star text-warning"></i>
            <i class="bx bxs-star text-warning"></i>
            <i class="bx bxs-star text-warning"></i>
            <i class="bx bxs-star text-warning"></i>
            <i class="bx bxs-star text-warning"></i>
        </div>
        <div class="detail d-flex justify-content-between align-items-center mt-2">
            <div>
                @if(isset($product->sale_price) && $product->sale_price > 0 && $product->sale_price < $product->price)
                    <span class="text-danger fw-bold">IDR {{ number_format($product->sale_price,0,',','.') }}</span><br>
                    <span class="text-muted text-decoration-line-through small">IDR {{ number_format($product->price,0,',','.') }}</span>
                @else
                    <span class="text-success fw-bold">IDR {{ number_format($product->price,0,',','.') }}</span>
                @endif
            </div>
            <a href="{{ $productLink }}" class="btn btn-success btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center btn-cart-anim-custom" title="Lihat Detail" @if(!$isValidProduct) onclick="alert('Produk tidak valid!'); return false;" @endif>
                <i class="bx bx-cart-alt"></i>
            </a>
        </div>
    </div>
</div>
@push('styles')
<style>
.product-card-custom {
    transition: box-shadow 0.2s, transform 0.2s;
}
.product-card-custom:hover {
    box-shadow: 0 8px 32px rgba(186,218,34,0.18);
    transform: translateY(-7px) scale(1.04);
    border: 2px solid #bada22;
}
.product-img-custom {
    background: #f3f3f3;
    min-height: 180px;
    max-height: 220px;
}
.btn-cart-anim-custom {
    transition: background 0.2s, color 0.2s, transform 0.2s;
    font-size: 1.1rem !important;
}
.btn-cart-anim-custom:hover {
    background: #bada22 !important;
    color: #fff !important;
    transform: scale(1.15);
}
</style>
@endpush