<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => ($cart[$id]['quantity'] ?? 0) + 1,
            "price" => $product->price
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success','Product added to cart!');
    }
}
