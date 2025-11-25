@extends('layout.app')
@section('title','Keranjang')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-center">Keranjang Belanja</h1>

@if($carts->count() > 0)
<table class="w-full bg-white rounded shadow overflow-hidden">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Produk</th>
            <th class="p-3 text-left">Jumlah</th>
            <th class="p-3 text-left">Harga</th>
            <th class="p-3 text-left">Total</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($carts as $cart)
        <tr class="border-b">
            <td class="p-3">{{ $cart->product->nama }}</td>
            <td class="p-3">{{ $cart->jumlah }}</td>
            <td class="p-3">Rp {{ number_format($cart->product->harga,0,',','.') }}</td>
            <td class="p-3">Rp {{ number_format($cart->jumlah * $cart->product->harga,0,',','.') }}</td>
            <td class="p-3">
                <form action="{{ route('cart.remove') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cart_id" value="{{ $cart->id }}">
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="text-center text-gray-600">Keranjang kosong</p>
@endif
@endsection
