<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data untuk DataTables (Client-side)
        $pelanggans = pelanggan::orderBy('nama', 'asc')->get();
        return view('pelanggan', compact('pelanggans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'phone' => 'nullable|string|max:20',
        ]);

        $pel = pelanggan::create($data);
        if ($request->wantsJson()) {
            return response()->json($pel, 201);
        }

        return redirect()->route('pelanggan')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pel = pelanggan::findOrFail($id);
        return response()->json($pel);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $pel = pelanggan::findOrFail($id);
        
        $data = $request->validate([
            'nama' => 'sometimes|required|string|max:200',
            'phone' => 'nullable|string|max:20',
        ]);

        $pel->update($data);
        return redirect()->route('pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $pel = pelanggan::findOrFail($id);
        $pel->delete();
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Pelanggan berhasil dihapus']);
        }
        
        return redirect()->route('pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}