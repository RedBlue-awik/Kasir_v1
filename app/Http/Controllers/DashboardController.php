<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use App\Models\produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $hariIni = Carbon::today();
        $awalMinggu = Carbon::now()->startOfWeek(); // Senin minggu ini
        $awalBulan = Carbon::now()->startOfMonth(); // Tanggal 1 bulan ini

        // --- DATA GLOBAL ---
        $totalProdukAktif = Produk::count();
        $stokMenipisCount = Produk::where('stok', '<=', 10)->count();
        $peringatanStok = Produk::where('stok', '<=', 10)->orderBy('stok', 'asc')->take(5)->get();

        // Hitung omzet & transaksi hari ini dari tabel `transaksis`
        $omsetHariIni = transaksi::whereDate('created_at', $hariIni)->sum('total_harga');
        $omsetMingguIni = transaksi::whereBetween('created_at', [$awalMinggu, Carbon::now()])->sum('total_harga');
        $omsetBulanIni = transaksi::whereBetween('created_at', [$awalBulan, Carbon::now()])->sum('total_harga');
        $totalOmsetKeseluruhan = transaksi::sum('total_harga');

        $transaksiHariIni = transaksi::whereDate('created_at', $hariIni)->count();

        // Data chart 7 hari terakhir
        $labelGrafik = [];
        $dataGrafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labelGrafik[] = $date->translatedFormat('l, d M');
            $dataGrafik[] = transaksi::whereDate('created_at', $date)->sum('total_harga');
        }

        // Produk terlaris menggunakan tabel transaksi_items
        $peringkatBarang = DB::table('transaksi_items')
            ->join('produks', 'transaksi_items.produk_id', '=', 'produks.id')
            ->select('produks.nama', DB::raw('SUM(transaksi_items.qty) as total_terjual'), DB::raw('SUM(transaksi_items.subtotal) as total_omset'))
            ->groupBy('produks.id', 'produks.nama')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Kembalikan view dengan variabel yang sama untuk admin & petugas.
        return view('dashboard', compact(
            'omsetHariIni', 'omsetMingguIni', 'omsetBulanIni', 'totalOmsetKeseluruhan',
            'transaksiHariIni', 'totalProdukAktif', 'stokMenipisCount', 'peringatanStok',
            'labelGrafik', 'dataGrafik', 'peringkatBarang'
        ));
    }
}