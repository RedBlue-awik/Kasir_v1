<?php

namespace App\Http\Controllers;

use App\Models\kategori;
use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = kategori::orderBy('nama')->get();
        $totalKategori = kategori::count();
        $totalProduk = produk::count();
        return view('kategori', compact('kategoris', 'totalKategori', 'totalProduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = request()->validate([
            'nama' => 'required|string|max:100|unique:kategoris,nama',
        ]);
        $data['slug'] = Str::slug($data['nama']);
        $kategori = kategori::create($data);
        if ($request->wantsJson()) {
            return response()->json($kategori, 201);
        }
        return redirect()->route('kategori')->with('success', 'Kategori berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, string $id)
    {
        $kategori = kategori::findOrFail($id);
        $data = request()->validate([
            'nama' => 'required|string|max:100|unique:kategoris,nama',
        ]);
        $data['slug'] = Str::slug($data['nama']);
        $kategori->update($data);
        if ($request->wantsJson()) {
            return response()->json($kategori);
        }
        return redirect()->route('kategori')->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = kategori::findOrFail($id);
        $kategori->delete();
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Kategori berhasil dihapus']);
        }
        return redirect()->route('kategori')->with('success', 'Kategori berhasil dihapus');
    }
}
