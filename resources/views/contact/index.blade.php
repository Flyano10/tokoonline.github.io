@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Kontak Kami</h1>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Kirim Pesan</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6><i class="fas fa-map-marker-alt"></i> Alamat</h6>
                        <p>Jl. Contoh No. 123<br>Jakarta, Indonesia 12345</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-phone"></i> Telepon</h6>
                        <p>+62 21 1234 5678</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-envelope"></i> Email</h6>
                        <p>info@indotoko.com</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-clock"></i> Jam Operasional</h6>
                        <p>Senin - Jumat: 08:00 - 17:00<br>
                        Sabtu: 08:00 - 15:00<br>
                        Minggu: Tutup</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 