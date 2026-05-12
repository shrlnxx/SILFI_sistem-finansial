<?php

namespace App\Http\Controllers;

use App\Models\PaymentType;
use App\Models\SyahriahCategory;
use Illuminate\Http\Request;

class PriceMasterController extends Controller
{
    public function index()
    {
        $syahriahCategories = SyahriahCategory::all();
        $paymentTypes = PaymentType::whereIn('kategori', ['DAFTAR_ULANG', 'PSB', 'UJIAN'])->get();
        $incomeCoas = \App\Models\Coa::where('id', 'like', '4%')->get();

        return view('pengaturan.prices', compact('syahriahCategories', 'paymentTypes', 'incomeCoas'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'syahriah' => 'nullable|array',
            'syahriah.*' => 'numeric|min:0',
            'payment_types' => 'nullable|array',
            'payment_types.*' => 'numeric|min:0',
        ]);

        if ($request->has('syahriah')) {
            foreach ($request->syahriah as $id => $nominal) {
                SyahriahCategory::where('id', $id)->update(['nominal' => $nominal]);
            }
        }

        if ($request->has('payment_types')) {
            foreach ($request->payment_types as $id => $nominal) {
                PaymentType::where('id', $id)->update(['nominal_default' => $nominal]);
            }
        }

        return redirect()->back()->with('success', 'Harga master berhasil diperbarui.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:syahriah_categories,nama',
            'nominal' => 'required|numeric|min:0',
        ]);

        SyahriahCategory::create($validated);

        return redirect()->back()->with('success', 'Kategori syahriah baru berhasil ditambahkan.');
    }

    public function storePaymentType(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:DAFTAR_ULANG,PSB,UJIAN',
            'nominal_default' => 'required|numeric|min:0',
            'income_coa_id' => 'required|exists:coas,id',
        ]);

        // Default to Kas Utama (1101)
        $validated['kas_coa_id'] = '1101';
        $validated['butuh_bulan'] = in_array($validated['kategori'], ['DAFTAR_ULANG', 'PSB']) ? false : true; // Usually False for these

        PaymentType::create($validated);

        return redirect()->back()->with('success', 'Tarif baru berhasil ditambahkan.');
    }
}
