@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <table class="table table-bordered mb-3">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h4>Total: Rp {{ number_format($total,0,',','.') }}</h4>

        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
                <option value="Cash">Cash</option>
                <option value="Transfer Bank">Transfer Bank</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Bayar Sekarang</button>
    </form>
</div>
@endsection
