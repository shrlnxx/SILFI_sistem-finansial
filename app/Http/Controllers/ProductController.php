<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        $products = $query->orderBy('nama')->paginate(25)->withQueryString();
        return view('produk.index', compact('products'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
            'satuan'=> 'nullable|string|max:20',
        ]);

        Product::create($validated);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);
        return view('produk.edit', compact('product'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
            'satuan'=> 'nullable|string|max:20',
        ]);

        $product->update($validated);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        if ($product->saleItems()->exists()) {
            return back()->withErrors(['error' => 'Produk tidak bisa dihapus karena sudah ada dalam transaksi penjualan.']);
        }

        $product->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function show(int $id)
    {
        $product = Product::findOrFail($id);
        return view('produk.show', compact('product'));
    }
}
