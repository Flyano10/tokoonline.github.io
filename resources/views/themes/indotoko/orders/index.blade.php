@extends('themes.indotoko.layouts.app')

@section('content')
<section class="breadcrumb-section pb-4 pb-md-4 pt-4 pt-md-4">
    <div class="container">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Pesanan</li>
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
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">Daftar Pesanan Saya</h2>
                            <a href="{{ route('orders.create') }}" class="btn btn-first">
                                <i class='bx bx-plus'></i> Pesan Baru
                            </a>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(isset($orders) && $orders->count() > 0)
                    <div class="row">
                        @foreach($orders as $order)
                            <div class="col-lg-6 col-md-12 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-white border-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Order #{{ $order->order_number ?? $order->id }}</h6>
                                            <span class="badge bg-{{ $order->status_color ?? 'secondary' }}">
                                                {{ ucfirst($order->status ?? 'pending') }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @if($order->items && $order->items->count() > 0)
                                                @foreach($order->items->take(2) as $item)
                                                    <div class="col-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('img/p1.jpg') }}" alt="Product" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                            <div class="ms-2">
                                                                <h6 class="mb-0 small">{{ $item->product->name ?? 'Produk Dummy' }}</h6>
                                                                <small class="text-muted">Qty: {{ $item->quantity ?? 1 }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                @if($order->items->count() > 2)
                                                    <div class="col-12">
                                                        <small class="text-muted">+{{ $order->items->count() - 2 }} item lainnya</small>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="col-12">
                                                    <p class="text-muted mb-0">Tidak ada item</p>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-0">Total: IDR {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</h6>
                                                <small class="text-muted">{{ $order->payment_method ?? 'Transfer Bank' }}</small>
                                            </div>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class='bx bx-show'></i> Detail
                                                </a>
                                                @if($order->status === 'pending')
                                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                            <i class='bx bx-x'></i> Batalkan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{-- {{ $orders->links() }} --}} {{-- Aktifkan jika menggunakan pagination --}}
                        <p class="text-muted">Navigasi pagination akan muncul di sini jika data banyak.</p>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class='bx bx-package' style="font-size: 4rem; color: #ccc;"></i>
                        <h4 class="mt-3">Belum ada pesanan</h4>
                        <p class="text-muted">Mulai berbelanja dan buat pesanan pertama Anda!</p>
                        <a href="{{ route('home') }}" class="btn btn-first">
                            <i class='bx bx-shopping-bag'></i> Mulai Belanja
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .btn-group .btn {
        border-radius: 0.375rem !important;
    }
    
    .btn-group .btn:not(:last-child) {
        margin-right: 0.25rem;
    }
</style>
@endpush 