@extends('themes.indotoko.layouts.app')

@section('content')
<section class="breadcrumb-section pb-4 pb-md-4 pt-4 pt-md-4">
    <div class="container">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Daftar Pesanan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Pesanan</li>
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
                            <h2 class="mb-0">Detail Pesanan #{{ $order->order_number ?? $order->id }}</h2>
                            <div>
                                <span class="badge bg-{{ $order->status_color ?? 'secondary' }} fs-6">
                                    {{ ucfirst($order->status ?? 'pending') }}
                                </span>
                            </div>
                        </div>
                        <p class="text-muted mb-0">Dibuat pada {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- Informasi Pesanan -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class='bx bx-package'></i> Item Pesanan</h5>
                            </div>
                            <div class="card-body">
                                @if($order->items && $order->items->count() > 0)
                                    @foreach($order->items as $item)
                                        <div class="row align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div class="col-md-2 col-3">
                                                <img src="{{ asset('img/p1.jpg') }}" alt="Product" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                            </div>
                                            <div class="col-md-6 col-9">
                                                <h6 class="mb-1">{{ $item->product->name ?? 'Product Name' }}</h6>
                                                <p class="text-muted mb-0 small">{{ $item->product->description ?? 'Product description' }}</p>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <span class="badge bg-light text-dark">{{ $item->quantity ?? 1 }}</span>
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <h6 class="mb-0">IDR {{ number_format($item->price ?? 0, 0, ',', '.') }}</h6>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-4">
                                        <i class='bx bx-package' style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="text-muted mt-2">Tidak ada item dalam pesanan ini</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Informasi Pengiriman -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class='bx bx-map'></i> Informasi Pengiriman</h5>
                            </div>
                            <div class="card-body">
                                @if($order->shipping_address)
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Alamat Pengiriman</h6>
                                            <address class="mb-0">
                                                <strong>{{ $order->shipping_address->first_name ?? '' }} {{ $order->shipping_address->last_name ?? '' }}</strong><br>
                                                {{ $order->shipping_address->address1 ?? '' }}<br>
                                                {{ $order->shipping_address->address2 ?? '' }}<br>
                                                {{ $order->shipping_address->city ?? '' }}, {{ $order->shipping_address->postal_code ?? '' }}<br>
                                                <abbr title="Phone">P:</abbr> {{ $order->shipping_address->phone ?? '' }}
                                            </address>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Informasi Pengiriman</h6>
                                            <p class="mb-1"><strong>Kurir:</strong> {{ $order->courier ?? 'JNE' }}</p>
                                            <p class="mb-1"><strong>Layanan:</strong> {{ $order->service ?? 'Regular' }}</p>
                                            <p class="mb-1"><strong>No. Resi:</strong> {{ $order->tracking_number ?? 'Belum tersedia' }}</p>
                                            <p class="mb-0"><strong>Estimasi:</strong> {{ $order->estimated_delivery ?? '2-3 hari kerja' }}</p>
                                        </div>
                                    </div>
                                @else
                                    <p class="text-muted mb-0">Informasi pengiriman tidak tersedia</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Pesanan -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class='bx bx-receipt'></i> Ringkasan Pesanan</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>IDR {{ number_format($order->subtotal ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Ongkos Kirim</span>
                                    <span>IDR {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Pajak</span>
                                    <span>IDR {{ number_format($order->tax ?? 0, 0, ',', '.') }}</span>
                                </div>
                                @if($order->discount > 0)
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Diskon</span>
                                        <span>-IDR {{ number_format($order->discount ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <hr>
                                <div class="d-flex justify-content-between mb-3">
                                    <strong>Total</strong>
                                    <strong class="text-primary">IDR {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</strong>
                                </div>

                                <div class="mb-3">
                                    <h6>Metode Pembayaran</h6>
                                    <p class="mb-0">{{ ucfirst($order->payment_method ?? 'Transfer Bank') }}</p>
                                </div>

                                @if($order->notes)
                                    <div class="mb-3">
                                        <h6>Catatan</h6>
                                        <p class="mb-0 text-muted">{{ $order->notes }}</p>
                                    </div>
                                @endif

                                <div class="d-grid gap-2">
                                    @if($order->status === 'pending')
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                <i class='bx bx-x'></i> Batalkan Pesanan
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                                        <i class='bx bx-arrow-back'></i> Kembali ke Daftar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Status Pesanan -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0"><i class='bx bx-time'></i> Status Pesanan</h5>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item {{ in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']) ? 'active' : '' }}">
                                        <div class="timeline-marker"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Pesanan Dibuat</h6>
                                            <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-item {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'active' : '' }}">
                                        <div class="timeline-marker"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Sedang Diproses</h6>
                                            <small class="text-muted">{{ $order->processed_at ? $order->processed_at->format('d M Y H:i') : 'Belum diproses' }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-item {{ in_array($order->status, ['shipped', 'delivered']) ? 'active' : '' }}">
                                        <div class="timeline-marker"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Dikirim</h6>
                                            <small class="text-muted">{{ $order->shipped_at ? $order->shipped_at->format('d M Y H:i') : 'Belum dikirim' }}</small>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-item {{ $order->status === 'delivered' ? 'active' : '' }}">
                                        <div class="timeline-marker"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Diterima</h6>
                                            <small class="text-muted">{{ $order->delivered_at ? $order->delivered_at->format('d M Y H:i') : 'Belum diterima' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -22px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #e9ecef;
        border: 2px solid #fff;
    }
    
    .timeline-item.active .timeline-marker {
        background: #007bff;
    }
    
    .timeline-content h6 {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }
    
    .timeline-content small {
        font-size: 0.8rem;
    }
</style>
@endpush 