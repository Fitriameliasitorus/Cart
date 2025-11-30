@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Daftar Produk</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($products as $product)
        <div class="col">
            <div class="card h-100 shadow-sm">
                {{-- Foto diambil dari public/images/products --}}
                <img src="{{ asset('images/products/'.$product->image) }}" 
                     class="card-img-top" 
                     alt="{{ $product->name }}">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ $product->description }}</p>
                    <p class="card-text fw-bold mt-auto">Rp {{ number_format($product->price,0,',','.') }}</p>

                    {{-- Form tambah ke keranjang --}}
                    <form action="{{ route('cart.add',$product->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary w-100">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
