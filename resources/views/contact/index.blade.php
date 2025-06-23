@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="fw-bold display-5 text-primary mb-2">Kontak Kami</h1>
            <p class="text-muted">Kami siap membantu kebutuhan dan pertanyaan Anda kapan saja!</p>
        </div>
    </div>
    <div class="row g-4 align-items-stretch">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 rounded-top-4 pb-2">
                    <h5 class="mb-0 fw-bold text-success"><i class="bi bi-chat-dots me-2"></i> Kirim Pesan</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control rounded-pill" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">Subjek</label>
                            <input type="text" class="form-control rounded-pill" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">Pesan</label>
                            <textarea class="form-control rounded-4" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm w-100">
                            <i class="bi bi-send me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 rounded-top-4 pb-2">
                    <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-info-circle me-2"></i> Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-semibold mb-1"><i class="bi bi-geo-alt-fill me-2 text-success"></i>Alamat</h6>
                        <p class="mb-2">Jl. Contoh No. 123<br>Jakarta, Indonesia 12345</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-semibold mb-1"><i class="bi bi-telephone-fill me-2 text-success"></i>Telepon</h6>
                        <p class="mb-2">+62 21 1234 5678</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-semibold mb-1"><i class="bi bi-envelope-fill me-2 text-success"></i>Email</h6>
                        <p class="mb-2">info@indotoko.com</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-semibold mb-1"><i class="bi bi-clock-fill me-2 text-success"></i>Jam Operasional</h6>
                        <p class="mb-0">Senin - Jumat: 08:00 - 17:00<br>Sabtu: 08:00 - 15:00<br>Minggu: Tutup</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('styles')
<style>
.card, .card-header, .card-body {
    border-radius: 1.2rem !important;
}
.card {
    transition: box-shadow 0.2s, transform 0.2s;
}
.card:hover {
    box-shadow: 0 8px 32px rgba(186,218,34,0.10);
    transform: translateY(-2px) scale(1.01);
}
.form-label { font-weight: 500; }
.btn-success { background: #bada22; border: none; color: #222; }
.btn-success:hover { background: #218c5b; color: #fff; }
</style>
@endpush
@endsection 