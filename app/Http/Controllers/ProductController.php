<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function dashboard()
    {
        $products = Product::latest()->get();
        $mahasiswas = Mahasiswa::latest()->get();
        $avgPrice = $products->count() > 0 ? $products->avg('price') : 0;

        return view('dashboard', compact('products', 'mahasiswas', 'avgPrice'));
    }

    public function index()
    {
        $products = Product::latest()->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }
        return view('product.create');
    }

    public function store(Request $request)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return redirect()->route('product.index')->with('success', 'Produk ditambahkan!');
    }

    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($request->all());

        return redirect()->route('product.index')->with('success', 'Produk diupdate!');
    }

    public function destroy(Product $product)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $product->delete();
        return redirect()->route('product.index')->with('success', 'Produk dihapus!');
    }

    // TRASH METHODS
    public function trash()
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }

        $products = Product::onlyTrashed()->get();
        return view('product.trash', compact('products'));
    }

    public function restore($id)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        Product::withTrashed()->find($id)->restore();
        return redirect()->route('product.trash')->with('success', 'Produk direstore!');
    }

    public function forceDelete($id)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $product = Product::withTrashed()->findOrFail($id);

        $product->forceDelete();

        return redirect()->route('product.trash')
            ->with('success', 'Produk dihapus permanen!');
    }

}