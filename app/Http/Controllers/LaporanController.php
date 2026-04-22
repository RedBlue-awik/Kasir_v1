<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('laporan');
    }

    /**
     * Return laporan data as JSON for AJAX
     */
    public function data(Request $request)
    {
        $start = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $end = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        // KPI
        $totalOmset = (float) transaksi::whereBetween('created_at', [$start, $end])->sum('total_harga');
        $totalTransaksi = transaksi::whereBetween('created_at', [$start, $end])->count();

        $totalProdukTerjual = (int) DB::table('transaksi_items')
            ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
            ->whereBetween('transaksis.created_at', [$start, $end])
            ->sum('transaksi_items.qty');

        $rataRata = $totalTransaksi > 0 ? round($totalOmset / $totalTransaksi, 2) : 0;

        // Trend comparison (previous period)
        $periodDays = $start->diffInDays($end) + 1;
        $prevEnd = $start->copy()->subDay();
        $prevStart = $start->copy()->subDays($periodDays);

        $prevOmset = (float) transaksi::whereBetween('created_at', [$prevStart, $prevEnd])->sum('total_harga');
        $trendOmset = $prevOmset > 0 ? round((($totalOmset - $prevOmset) / $prevOmset) * 100, 2) : ($totalOmset > 0 ? 100 : 0);

        $prevTrans = transaksi::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $trendTrans = $prevTrans > 0 ? round((($totalTransaksi - $prevTrans) / $prevTrans) * 100, 2) : ($totalTransaksi > 0 ? 100 : 0);

        $prevProduk = (int) DB::table('transaksi_items')
            ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
            ->whereBetween('transaksis.created_at', [$prevStart, $prevEnd])
            ->sum('transaksi_items.qty');
        $trendProduk = $prevProduk > 0 ? round((($totalProdukTerjual - $prevProduk) / $prevProduk) * 100, 2) : ($totalProdukTerjual > 0 ? 100 : 0);

        $kpi = [
            'total_omset' => $totalOmset,
            'total_transaksi' => $totalTransaksi,
            'total_produk_terjual' => $totalProdukTerjual,
            'rata_rata_transaksi' => $rataRata,
            'trend_omset' => $trendOmset,
            'trend_transaksi' => $trendTrans,
            'trend_produk' => $trendProduk,
        ];

        // Charts: daily trend between dates
        $labels = [];
        $dailyRevenue = [];
        $dailyItems = [];
        $period = new \DatePeriod($start, new \DateInterval('P1D'), $end->copy()->addDay());
        foreach ($period as $d) {
            $labels[] = $d->format('d M');
            $dayStart = Carbon::parse($d)->startOfDay();
            $dayEnd = Carbon::parse($d)->endOfDay();
            $rev = (float) transaksi::whereBetween('created_at', [$dayStart, $dayEnd])->sum('total_harga');
            $items = (int) DB::table('transaksi_items')
                ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
                ->whereBetween('transaksis.created_at', [$dayStart, $dayEnd])->sum('transaksi_items.qty');
            $dailyRevenue[] = $rev;
            $dailyItems[] = $items;
        }

        // Category contribution
        $kategoriData = DB::table('transaksi_items')
            ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
            ->join('produks', 'transaksi_items.produk_id', '=', 'produks.id')
            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->whereBetween('transaksis.created_at', [$start, $end])
            ->select(DB::raw('COALESCE(kategoris.nama, "Lainnya") as kategori'), DB::raw('SUM(transaksi_items.subtotal) as omset'))
            ->groupBy('kategoris.nama')
            ->orderByDesc('omset')
            ->get();

        $kategori_labels = $kategoriData->pluck('kategori')->toArray();
        $kategori_values = $kategoriData->pluck('omset')->map(fn($v) => (float)$v)->toArray();

        // Top products
        $topProducts = DB::table('transaksi_items')
            ->join('produks', 'transaksi_items.produk_id', '=', 'produks.id')
            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->join('transaksis', 'transaksi_items.transaksi_id', '=', 'transaksis.id')
            ->whereBetween('transaksis.created_at', [$start, $end])
            ->select('produks.nama', DB::raw('COALESCE(kategoris.nama, "-") as kategori'), DB::raw('SUM(transaksi_items.qty) as total_terjual'), DB::raw('SUM(transaksi_items.subtotal) as total_omset'))
            ->groupBy('produks.id', 'produks.nama', 'kategoris.nama')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        // Top customers
        $topCustomers = DB::table('transaksis')
            ->leftJoin('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->whereBetween('transaksis.created_at', [$start, $end])
            ->select(DB::raw('COALESCE(pelanggans.nama, "Umum") as nama'), DB::raw('COALESCE(pelanggans.phone, "") as telepon'), DB::raw('COUNT(transaksis.id) as total_transaksi'), DB::raw('SUM(transaksis.total_harga) as total_belanja'))
            ->groupBy('pelanggans.id', 'pelanggans.nama', 'pelanggans.phone')
            ->orderByDesc('total_belanja')
            ->limit(10)
            ->get();

        // Transactions paginated
        $perPage = 15;
        $page = max(1, (int) $request->page);
        $query = transaksi::with('pelanggan')->whereBetween('created_at', [$start, $end])->orderBy('created_at', 'desc');
        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        $transactions = $paginator->through(function($t) {
            $totalItems = DB::table('transaksi_items')->where('transaksi_id', $t->id)->sum('qty');
            return [
                'tanggal' => $t->created_at->toDateString(),
                'invoice_number' => $t->kode_transaksi ?? ('TRX-' . $t->id),
                'pelanggan' => $t->pelanggan?->nama ?? 'Umum',
                'total_item' => (int) $totalItems,
                'subtotal' => (float) $t->subtotal_sebelum_diskon,
                'total_diskon' => (float) $t->diskon_nominal,
                'total' => (float) $t->total_harga,
            ];
        });

        $response = [
            'kpi' => $kpi,
            'charts' => [
                'trend_labels' => $labels,
                'trend_revenue' => $dailyRevenue,
                'trend_items' => $dailyItems,
                'kategori_labels' => $kategori_labels,
                'kategori_values' => $kategori_values,
            ],
            'top_products' => $topProducts,
            'top_customers' => $topCustomers,
            'transactions' => [
                'data' => $transactions->items(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ],
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ]
        ];

        return response()->json($response);
    }
}