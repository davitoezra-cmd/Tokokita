@extends('layout.app')
@section('title', $product->nama)

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6 flex flex-col md:flex-row gap-6">
    <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama }}" class="w-full md:w-1/2 h-64 object-cover rounded">
    <div class="md:w-1/2">
        <h1 class="text-2xl font-bold mb-4">{{ $product->nama }}</h1>
        <p class="text-gray-700 mb-4">{{ $product->deskripsi }}</p>
        <p class="text-green-600 font-bold mb-4 text-xl">Rp {{ number_format($product->harga,0,',','.') }}</p>
        @auth
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label for="jumlah" class="block mb-2">Jumlah:</label>
                <input type="number" name="jumlah" id="jumlah" min="1" value="1" class="border rounded px-2 py-1 mb-4 w-20">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Tambah ke Keranjang</button>
            </form>
        @else
            <p class="text-red-500">Silakan login untuk menambahkan ke keranjang</p>
        @endauth
    </div>
</div>
@endsection
