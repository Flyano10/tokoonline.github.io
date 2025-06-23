<nav class="navbar navbar-expand-lg bg-light fixed-top py-3 shadow-sm" style="z-index: 999;">
  <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3 gap-md-4">
    <div class="d-flex align-items-center flex-shrink-0" style="min-width:150px;">
      <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}" style="font-size:2rem;">
        Indo<span style="color:#bada22;">Toko</span>
      </a>
    </div>
    <form class="search-form flex-grow-1 mx-md-4 order-3 order-md-2 w-100 w-md-auto" style="max-width:500px;">
      <div class="input-group rounded-pill overflow-hidden">
        <input type="text" class="form-control border-0 px-4 py-2" placeholder="Mau cari apa?" aria-label="Mau cari apa?" aria-describedby="button-addon2" style="background:#fff;">
        <button class="btn btn-outline-warning border-0 px-4" type="button" id="button-addon2"><i class="bx bx-search"></i></button>
      </div>
    </form>
    <div class="d-flex align-items-center gap-2 gap-md-3 order-2 order-md-3 flex-shrink-0">
      <a class="nav-link position-relative p-0 d-flex align-items-center justify-content-center" href="#" style="font-size:1.6rem;">
        <i class="bx bx-heart"></i>
        <span class="badge bg-warning rounded-circle position-absolute top-0 start-100 translate-middle p-1 small">2</span>
      </a>
      <a class="nav-link position-relative p-0 d-flex align-items-center justify-content-center" href="{{ route('carts.index') }}" style="font-size:1.6rem;">
        <i class="bx bx-cart-alt"></i>
        <span class="badge bg-warning rounded-circle position-absolute top-0 start-100 translate-middle p-1 small">3</span>
      </a>
      @guest
      <a class="btn btn-outline-primary fw-bold px-4 py-2 ms-1 rounded-pill" href="{{ route('login') }}">Masuk</a>
      <a class="btn btn-success fw-bold px-4 py-2 ms-1 rounded-pill" href="{{ route('register') }}">Daftar</a>
      @else
      <div class="dropdown ms-1">
        <a id="navbarDropdown" class="btn btn-outline-primary fw-bold px-4 py-2 dropdown-toggle rounded-pill" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
          <i class="bx bx-user me-2"></i> {{ Auth::user()->name }}
        </a>
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              Keluar
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
          </form>
        </div>
      </div>
      @endguest
    </div>
  </div>
</nav>
<style>
.navbar-brand span { font-weight: bold; }
.search-form { min-width: 220px; }
.navbar .input-group .form-control { border-radius: 2rem 0 0 2rem; background: #fff; }
.navbar .input-group .btn { border-radius: 0 2rem 2rem 0; }
.navbar .btn { font-size: 1rem; transition: background 0.2s, color 0.2s, box-shadow 0.2s; }
.navbar .btn-success { background: #218c5b; border: none; }
.navbar .btn-success:hover { background: #bada22; color: #222; box-shadow: 0 2px 8px rgba(186,218,34,0.15); }
.navbar .btn-outline-primary { border-width:2px; transition: background 0.2s, color 0.2s, box-shadow 0.2s; }
.navbar .btn-outline-primary:hover { background: #bada22; color: #222; border-color: #bada22; box-shadow: 0 2px 8px rgba(186,218,34,0.15); }
.navbar .badge { font-size: 0.75rem; min-width: 1.2em; min-height: 1.2em; display: flex; align-items: center; justify-content: center; }
.nav-link.p-0, .nav-link.p-0:focus { transition: color 0.2s, background 0.2s, box-shadow 0.2s; border-radius: 50%; }
.nav-link.p-0:hover, .nav-link.p-0:focus {
  background: #f3f7e7;
  color: #bada22 !important;
  box-shadow: 0 2px 8px rgba(186,218,34,0.10);
}
@media (max-width: 991px) {
  .search-form { min-width: 120px; margin-left: 0 !important; margin-right: 0 !important; }
  .navbar .btn, .navbar .btn-success, .navbar .btn-outline-primary { padding: 0.4rem 1rem; font-size: 0.95rem; }
  .nav-link.p-0 { font-size: 1.8rem !important; }
}
@media (max-width: 767px) {
  .container { flex-direction: column !important; align-items: stretch !important; }
  .search-form { order: 3; width: 100%; margin: 0 !important; margin-top: 0.5rem !important; }
  .navbar .btn, .navbar .btn-success, .navbar .btn-outline-primary { padding: 0.3rem 0.8rem; font-size: 0.9rem; }
  .nav-link.p-0 { font-size: 2.1rem !important; }
}
@media (max-width: 575px) {
  .navbar .btn, .navbar .btn-success, .navbar .btn-outline-primary { padding: 0.25rem 0.7rem; font-size: 0.85rem; }
  .nav-link.p-0 { font-size: 2.3rem !important; }
}
</style>