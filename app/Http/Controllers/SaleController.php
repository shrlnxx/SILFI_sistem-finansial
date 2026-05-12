<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\TahunAjaran;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(protected SaleService $service) {}

    public function index(Request $request)
    {
        $query = Sale::with(['user', 'items.product'])->latest('tanggal');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $sales = $query->paginate(25)->withQueryString();
        return view('penjualan.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama')->get();
        $kasCoas = Coa::where('id', '1101')->get();
        $pendapatanCoas = Coa::whereIn('id', ['4105', '4106', '4107'])->get();
        
        return view('penjualan.create', compact('products', 'kasCoas', 'pendapatanCoas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.product_id'=> 'required|exists:products,id',
            'items.*.qty'       => 'required|integer|min:1',
            'items.*.price'     => 'required|numeric|min:0',
            'kas_coa_id'        => 'required|exists:coas,id',
            'pendapatan_coa_id' => 'required|exists:coas,id',
            'keterangan'        => 'nullable|string|max:500',
        ]);

        try {
            $sale = $this->service->processSale($request->items, $request->kas_coa_id, $request->pendapatan_coa_id, $request->keterangan);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Penjualan berhasil disimpan.',
                    'redirect' => route('penjualan.show', $sale->id),
                ]);
            }

            return redirect()->route('penjualan.show', $sale->id)
                ->with('success', 'Penjualan berhasil disimpan.');
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(int $id)
    {
        $sale = Sale::with(['user', 'items.product'])->findOrFail($id);
        return view('penjualan.show', compact('sale'));
    }
}
