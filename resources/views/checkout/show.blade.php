@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Detail Pesanan</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <p><strong>No Pesanan:</strong> {{ $order->no_pesanan }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }}</p>
    <p><strong>Catatan:</strong> {{ $order->catatan }}</p>
    <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_harga,0,',','.') }}</p>
</div>
@endsection
