<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;
use App\Models\pelanggan;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = produk::where('aktif', true)->orderBy('nama', 'asc')->get();
        $pelanggans = pelanggan::orderBy('nama', 'asc')->get();
        return view('kasir', compact('produks', 'pelanggans'));
    }

    // Live search for products (used by kasir view)
    public function cari(Request $request)
    {
        $q = $request->query('q');
        $query = produk::where('aktif', true);
        if ($q) {
            $query->where(function ($s) use ($q) {
                $s->where('nama', 'like', "%{$q}%")
                  ->orWhere('kode_produk', 'like', "%{$q}%")
                  ->orWhere('barcode', 'like', "%{$q}%");
            });
        }
        $results = $query->select(['id','nama','kode_produk','harga_jual','stok','stok_minimal','barcode'])->limit(50)->get();
        return response()->json($results);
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
        //
    }

    // Process payment endpoint: records transaksi, items, updates stock
    public function bayar(Request $request)
    {
        $data = $request->json()->all();

        $validator = Validator::make($data, [
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|distinct',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
            'metode_bayar' => 'nullable|in:tunai,transfer,qris',
            'diskon_persen' => 'nullable|numeric|min:0',
            'diskon_nominal' => 'nullable|numeric|min:0',
            'customer_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validasi gagal', 'details' => $validator->errors()], 422);
        }

        $items = $data['items'];
        $bayar = floatval($data['bayar']);
        $diskonPersen = floatval($data['diskon_persen'] ?? 0);
        $diskonNominal = floatval($data['diskon_nominal'] ?? 0);
        $customerId = $data['customer_id'] ?? null;
        $metodeBayar = $data['metode_bayar'] ?? 'tunai';

        try {
            return DB::transaction(function () use ($items, $bayar, $diskonPersen, $diskonNominal, $customerId, $metodeBayar) {
                $subtotal = 0;
                foreach ($items as $it) {
                    $subtotal += floatval($it['harga']) * intval($it['qty']);
                }

                $potonganPersen = ($subtotal * $diskonPersen) / 100;
                $totalDiskon = $potonganPersen + $diskonNominal;
                $totalHarga = max(0, $subtotal - $totalDiskon);
                $kembalian = max(0, $bayar - $totalHarga);
                $status = $bayar >= $totalHarga ? 'lunas' : 'hutang';
                
                $kode = 'TRX' . now()->format('YmdHis') . rand(100,999);

                $transId = DB::table('transaksis')->insertGetId([
                    'kode_transaksi' => $kode,
                    'pelanggan_id' => $customerId,
                    'subtotal_sebelum_diskon' => $subtotal,
                    'diskon_persen' => $diskonPersen,
                    'diskon_nominal' => $diskonNominal,
                    'total_harga' => $totalHarga,
                    'total_bayar' => $bayar,
                    'kembalian' => $kembalian,
                    'status' => $status,
                    'metode_bayar' => $metodeBayar,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($items as $it) {
                    $prod = produk::lockForUpdate()->find($it['id']);
                    if (!$prod) throw new \Exception('Produk tidak ditemukan: ' . $it['id']);

                    $qty = intval($it['qty']);
                    $harga = floatval($it['harga']);
                    $subtotalItem = $qty * $harga;

                    DB::table('transaksi_items')->insert([
                        'transaksi_id' => $transId,
                        'produk_id' => $prod->id,
                        'qty' => $qty,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotalItem,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $newStok = max(0, $prod->stok - $qty);
                    $prod->stok = $newStok;
                    $prod->save();
                }

                return response()->json(['kode' => $kode, 'kembalian' => $kembalian, 'metode_bayar' => $metodeBayar]);
            });
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memproses transaksi', 'detail' => $e->getMessage()], 500);
        }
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
