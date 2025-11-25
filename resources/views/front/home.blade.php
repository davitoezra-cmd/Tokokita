@extends('layout.app')
@section('title','Home')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-center">Daftar Produk</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
    <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition duration-300">
        <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama }}" class="w-full h-48 object-cover">
        <div class="p-4">
            <h2 class="text-lg font-semibold mb-2">{{ $product->nama }}</h2>
            <p class="text-green-600 font-bold mb-2">Rp {{ number_format($product->harga,0,',','.') }}</p>
            <a href="{{ route('products.show', $product->id) }}" class="block text-center bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition">Detail</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
