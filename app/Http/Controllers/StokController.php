<?php

namespace App\Http\Controllers;

use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = produk::with('kategori');

        // Fitur Pencarian
        if ($search = $request->search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode_produk', 'like', "%{$search}%");
        }

        $stok = $query->orderBy('nama')->paginate(25);
        
        // Data untuk modal select produk
        $allProducts = produk::select('id', 'kode_produk', 'nama', 'stok')->get();

        return view('stok', compact('stok', 'allProducts'));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:produks,id',
            'jenis'      => 'required|in:tambah,kurang,set',
            'jumlah'     => 'required|integer|min:1',
        ]);

        try {
            $produk = produk::findOrFail($request->product_id);
            $stokSekarang = $produk->stok;

            // Logika kalkulasi stok
            if ($request->jenis == 'tambah') {
                $produk->stok = $stokSekarang + $request->jumlah;
            } elseif ($request->jenis == 'kurang') {
                if ($request->jumlah > $stokSekarang) {
                    return response()->json(['success' => false, 'message' => 'Stok tidak cukup!'], 400);
                }
                $produk->stok = $stokSekarang - $request->jumlah;
            } else {
                $produk->stok = $request->jumlah;
            }

            $produk->save();

            return response()->json([
                'success' => true, 
                'message' => 'Stok ' . $produk->nama . ' berhasil diperbarui!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal update stok: ' . $e->getMessage()
            ], 500);
        }
    }
}