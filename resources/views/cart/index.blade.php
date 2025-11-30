@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Keranjang Belanja</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if(!$cart)
        <p class="text-center">Keranjang kosong.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id=>$item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp {{ number_format($subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h4 class="text-end">Total: Rp {{ number_format($total,0,',','.') }}</h4>
        <a href="{{ route('checkout.index') }}" class="btn btn-success float-end">Checkout</a>
    @endif
</div>
@endsection
