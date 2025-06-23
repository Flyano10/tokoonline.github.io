@extends('themes.indotoko.layouts.app')

@section('content')
<section class="main-content py-5">
    <div class="container">
        <h2 class="mb-4 fw-bold text-primary">Riwayat Pesanan</h2>
                @if(isset($orders) && $orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->order_number ?? $order->id }}</td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td><span class="badge bg-{{ $order->status_color ?? 'secondary' }}">{{ ucfirst($order->status ?? 'pending') }}</span></td>
                            <td>IDR {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                    </div>
                @else
                    <div class="text-center py-5">
                <h4 class="fw-bold text-secondary">Belum ada pesanan</h4>
                <a href="{{ route('home') }}" class="btn btn-success mt-3">Mulai Belanja</a>
            </div>
        @endif
    </div>
</section>
@endsection