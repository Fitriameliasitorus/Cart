@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <p>Harga: Rp {{ number_format($product->price, 0, ',', '.') }}</p>

    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
    </form>

    <a href="{{ route('cart.index') }}" class="btn btn-secondary mt-2">Lihat Keranjang</a>
</div>
@endsection
