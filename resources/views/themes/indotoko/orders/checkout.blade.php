@extends('themes.indotoko.layouts.app')

@section('content')
<div class="container py-5">
    <h2>Checkout</h2>
    <div class="row">
        <div class="col-md-8">
            <h4>Alamat Pengiriman</h4>
            @if(isset($addresses) && count($addresses) > 0)
                <ul>
                    @foreach($addresses as $address)
                        <li>{{ $address->label ?? '' }} - {{ $address->address1 ?? '' }}</li>
                    @endforeach
                </ul>
                                            @else
                <p>Belum ada alamat.</p>
                                            @endif
                                        </div>
        <div class="col-md-4">
            <h4>Ringkasan Pesanan</h4>
            @if(isset($cart) && $cart->items->count() > 0)
                <ul>
                    @foreach($cart->items as $item)
                        <li>{{ $item->product->name ?? 'Produk' }} x {{ $item->qty }}</li>
                            @endforeach
                        </ul>
                <p>Total: <b>IDR {{ $cart->grand_total_label }}</b></p>
            @else
                <p>Keranjang kosong.</p>
            @endif
        </div>
    </div>
</div>
@endsection