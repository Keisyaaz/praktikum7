<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Semua user bisa melihat produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Hanya admin/penjual bisa tambah produk
    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect()->back();
    }

    // Hanya admin/penjual bisa edit produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->back();
    }

    // Hanya admin bisa hapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back();
    }
}
