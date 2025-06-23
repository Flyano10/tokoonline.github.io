@extends('themes.indotoko.layouts.app')
@include('themes.indotoko.shared.slider')
@section('content')

<!-- Popular -->
<section class="popular py-5 px-2 px-md-0" style="background:#f7f9fb;">
  <div class="container-fluid container-lg">
    <div class="row align-items-center mb-4">
      <div class="col-6">
        <h1 class="fw-bold" style="font-size:2rem;">Populer</h1>
      </div>
      <div class="col-6 text-end">
        <a href="#" class="btn btn-success px-4 py-2 rounded-pill shadow-sm view-all-btn">View All</a>
      </div>
    </div>
    <div class="row g-3 g-md-4">
      @foreach([1,2,3,4] as $i)
      <div class="col-12 col-sm-6 col-lg-3 d-flex">
        <div class="card product-card flex-fill d-flex flex-column border-0 shadow-sm rounded-4 position-relative">
          @if($i==1)
          <span class="badge bg-success position-absolute top-0 start-0 m-2 small">Baru</span>
          @endif
          <a href="#" class="product-img-wrap"><img src="{{ asset('themes/indotoko/assets/img/shop_0'.$i.'.jpg') }}" alt="" class="img-fluid product-img rounded-top-4"></a>
          <div class="card-body d-flex flex-column p-3">
            <h3 class="product-name mb-1 fw-semibold small text-truncate text-center">Produk {{ $i }}</h3>
            <div class="rating mb-1 small text-warning text-center">
              @for($r=0;$r<5;$r++)<i class="bx bxs-star"></i>@endfor
            </div>
            <div class="mt-auto d-flex justify-content-between align-items-end pt-2">
              <span class="price fw-bold fs-5 text-success">IDR 200.000</span>
              <a href="{{ route('carts.index') }}" class="btn btn-outline-success rounded-circle p-2 btn-cart-anim"><i class="bx bx-cart-alt"></i></a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<hr class="my-0" style="border-color:#e2e8f0;">

<!-- Latest -->
<section class="latest py-5 px-2 px-md-0" style="background:#fff;">
  <div class="container-fluid container-lg">
    <div class="row align-items-center mb-4">
      <div class="col-6">
        <h1 class="fw-bold" style="font-size:2rem;">Latest</h1>
      </div>
      <div class="col-6 text-end">
        <a href="#" class="btn btn-success px-4 py-2 rounded-pill shadow-sm view-all-btn">View All</a>
      </div>
    </div>
    <div class="row g-3 g-md-4">
      @foreach([1,2,3,4] as $i)
      <div class="col-12 col-sm-6 col-lg-3 d-flex">
        <div class="card product-card flex-fill d-flex flex-column border-0 shadow-sm rounded-4 position-relative">
          <a href="#" class="product-img-wrap"><img src="{{ asset('themes/indotoko/assets/img/shop_0'.$i.'.jpg') }}" alt="" class="img-fluid product-img rounded-top-4"></a>
          <div class="card-body d-flex flex-column p-3">
            <h3 class="product-name mb-1 fw-semibold small text-truncate text-center">Product {{ $i }}</h3>
            <div class="rating mb-1 small text-warning text-center">
              @for($r=0;$r<5;$r++)<i class="bx bxs-star"></i>@endfor
            </div>
            <div class="mt-auto d-flex justify-content-between align-items-end pt-2">
              <span class="price fw-bold fs-5 text-success">IDR 200.000</span>
              <a href="{{ route('carts.index') }}" class="btn btn-outline-success rounded-circle p-2 btn-cart-anim"><i class="bx bx-cart-alt"></i></a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<hr class="my-0" style="border-color:#e2e8f0;">

<!-- Subscribe  -->
<section class="subscribe py-5 px-2 px-md-0" style="background:#f7f9fb;">
  <div class="container-fluid container-lg">
    <div class="subscribe-wrapper">
      <div class="row justify-content-center text-center">
        <div class="col-lg-6 col-md-7 col-10 col-sub">
          <h1 class="fw-bold">Langganan untuk update terbaru!</h1>
          <form action="#" class="mt-5">
            <div class="input-group w-100">
              <input type="email" class="form-control" placeholder="Masukkan email Anda ..">
              <button class="btn btn-success">Langganan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
body, .product-name, .price, .rating, .btn, h1, h3, h5, h2 {
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
}
.product-card {
  transition: box-shadow 0.25s, transform 0.25s;
  background: #fff;
  min-height: 340px;
  display: flex;
  flex-direction: column;
  border-radius: 1.2rem !important;
}
.product-img-wrap {
  display: block;
  width: 100%;
  aspect-ratio: 1/1;
  overflow: hidden;
  border-top-left-radius: 1.2rem;
  border-top-right-radius: 1.2rem;
  background: #f3f3f3;
}
.product-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-top-left-radius: 1.2rem;
  border-top-right-radius: 1.2rem;
}
.product-card:hover {
  box-shadow: 0 8px 32px rgba(186,218,34,0.18);
  transform: translateY(-7px) scale(1.04);
  border: 2px solid #bada22;
}
.btn-cart-anim {
  transition: background 0.2s, color 0.2s, transform 0.2s;
  font-size: 1.1rem !important;
}
.btn-cart-anim:hover {
  background: #bada22 !important;
  color: #fff !important;
  transform: scale(1.15);
}
.view-all-btn { font-size: 1rem; }
hr { opacity: 1; }
@media (max-width: 991px) {
  .product-card { min-height: 260px; }
  .product-img-wrap { aspect-ratio: 1/1; height: auto; }
}
@media (max-width: 767px) {
  .product-card { min-height: 200px; }
  .product-img-wrap { aspect-ratio: 1/1; height: auto; }
  .view-all-btn { font-size: 0.95rem; padding: 0.5rem 1.2rem; }
}
@media (max-width: 575px) {
  .product-card { min-height: 160px; }
  .product-img-wrap { aspect-ratio: 1/1; height: auto; }
  .view-all-btn { font-size: 0.9rem; padding: 0.4rem 1rem; }
}
</style>
@endsection
