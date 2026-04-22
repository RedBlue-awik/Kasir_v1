<?php

namespace App\Http\Controllers;
use App\Models\kategori;
use App\Models\produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = produk::with('kategori')->orderBy('created_at', 'desc')->get();
        $kategoris = kategori::all();
        return view('produk', compact('produks', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_produk' => 'nullable|string|max:50',
            'nama' => 'required|string|max:200',
            'kategori_id' => 'nullable|integer',
            'harga_beli' => 'nullable|numeric',
            'harga_jual' => 'nullable|numeric',
            'stok' => 'nullable|integer',
            'stok_minimal' => 'nullable|integer',
            'satuan' => 'nullable|string|max:30',
            'barcode' => 'nullable|string',
            'aktif' => 'nullable|boolean',
        ]);

        // Generate kode_produk otomatis
        if (empty($data['kode_produk'])) {
            do {
                $generated = 'PRD' . random_int(1000, 9999);
            } while (produk::where('kode_produk', $generated)->exists());
            $data['kode_produk'] = $generated;
        }

        if (produk::where('kode_produk', $data['kode_produk'])->exists()) {
            return redirect()->back()->with('error', 'Kode produk sudah ada, coba lagi.');
        }

        // Generate barcode otomatis jika tidak diisi
        if (empty($data['barcode'])) {
            do {
                $barcode = 'BC' . now()->format('ymd') . random_int(1000, 9999);
            } while (produk::where('barcode', $barcode)->exists());
            $data['barcode'] = $barcode;
        }

        $prod = produk::create($data);
        if (request()->wantsJson()) {
            return response()->json($prod, 201);
        }
        return redirect()->route('produk')->with('success', 'Produk dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prod = produk::with('kategori')->findOrFail($id);

        if (request()->wantsJson() || request()->ajax() || request()->expectsJson()) {
            return response()->json($prod);
        }

        return view('produk_show', compact('prod'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $prod = produk::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'kategori_id' => 'nullable|integer',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
            'stok_minimal' => 'nullable|integer',
            'satuan' => 'required|string|max:30',
            'barcode' => 'nullable|string',
        ]);

        $prod->update($data);
        return redirect()->route('produk')->with('success', 'Produk diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $prod = produk::findOrFail($request->id);
        $prod->delete();
        return redirect()->route('produk')->with('success', 'Produk dihapus');
    }
}
