<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function add(Request $request)
    {
        $request->validate(['product_id'=>'required','quantity'=>'required|integer|min:1']);
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::firstOrCreate([
            'user_id'=>Auth::id(),
            'product_id'=>$product->id
        ], ['quantity'=>0]);

        $cart->increment('quantity', $request->quantity);

        return back()->with('success','Produk ditambahkan ke keranjang');
    }

    public function remove(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->where('product_id', $request->product_id)->first();
        if($cart) $cart->delete();
        return back()->with('success','Produk dihapus dari keranjang');
    }
}
