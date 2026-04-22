@extends('layouts.app')

@section('title', 'Dashboard - PosOnline')
@section('page-title', 'Dashboard ' . ucfirst(auth()->user()->role))

@push('styles')
    <style>
        /* Mengadopsi style kpi-card dari halaman Laporan */
        .kpi-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e0e3e8;
            border-left: 5px solid #198754;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s;
        }
        .kpi-card:hover { transform: translateY(-3px); }
        .kpi-value { font-size: 22px; font-weight: 800; margin-bottom: 2px; }
        .kpi-label { font-size: 11px; color: #666; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Rank Styles */
        .rank-badge {
            width: 32px; height: 32px; display: flex; align-items: center; 
            justify-content: center; border-radius: 8px; font-weight: bold; color: white;
        }
        .rank-1 { background: #fbbf24; box-shadow: 0 0 10px rgba(251, 191, 36, 0.3); }
        .rank-2 { background: #9ca3af; }
        .rank-3 { background: #b45309; }
        .rank-other { background: #f1f5f9; color: #64748b; }
    </style>
@endpush

@section('content')

    @php $isAdmin = auth()->user()->role == 'admin'; @endphp
    
    <h6 class="fw-bold mb-3 text-secondary">
        <i class="bi bi-grid-1x2-fill me-2"></i>{{ $isAdmin ? 'Ringkasan Bisnis' : 'Ringkasan Penjualan Saya' }}
    </h6>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card" style="border-left-color: #198754;">
                <div class="kpi-label">Omset Hari Ini</div>
                <div class="kpi-value text-success">Rp {{ number_format($omsetHariIni ?? 0, 0, ',', '.') }}</div>
                <div class="small text-muted">{{ $isAdmin ? 'Seluruh transaksi' : 'Penjualan pribadi' }}</div>
            </div>
        </div>

        @if ($isAdmin)
            <div class="col-sm-6 col-xl-3">
                <div class="kpi-card" style="border-left-color: #0d6efd;">
                    <div class="kpi-label">Omset Minggu Ini</div>
                    <div class="kpi-value text-primary">Rp {{ number_format($omsetMingguIni ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">7 hari terakhir</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="kpi-card" style="border-left-color: #f59e0b;">
                    <div class="kpi-label">Omset Bulan Ini</div>
                    <div class="kpi-value" style="color: #f59e0b;">Rp {{ number_format($omsetBulanIni ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">{{ date('F Y') }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="kpi-card" style="border-left-color: #6366f1;">
                    <div class="kpi-label">Total Keseluruhan</div>
                    <div class="kpi-value" style="color: #6366f1;">Rp {{ number_format($totalOmsetKeseluruhan ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">Sejak toko buka</div>
                </div>
            </div>
        @endif
    </div>

    @if ($isAdmin)
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold"><i class="bi bi-graph-up text-primary me-2"></i>Tren Penghasilan (7 Hari Terakhir)</h6>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px;">
                            <canvas id="incomeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold"><i class="bi bi-trophy text-warning me-2"></i>Produk Terlaris</h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($peringkatBarang as $index => $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-0" style="background: transparent;">
                                    <div class="d-flex align-items-center">
                                        <div class="rank-badge me-3 {{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : 'rank-other')) }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold" style="font-size: 14px;">{{ $item->nama }}</h6>
                                            <small class="text-muted">Omset: Rp {{ number_format($item->total_omset, 0, ',', '.') }}</small>
                                        </div>
                                    </div>
                                    <span class="badge rounded-pill bg-light text-primary border border-primary px-3">{{ $item->total_terjual }} Unit</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center py-4 text-muted">Belum ada data penjualan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
    @endif

    <div class="col-lg-{{ $isAdmin ? '6' : '12' }}">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
                <h6 class="m-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Stok Menipis</h6>
                <span class="badge bg-danger-subtle text-danger px-3">{{ $stokMenipisCount }} Produk</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" style="font-size: 13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peringatanStok as $stok)
                                <tr>
                                    <td class="fw-bold">{{ $stok->nama }}</td>
                                    <td class="text-center"><h5><span class="badge {{ $stok->stok <= 5 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $stok->stok }}</span></h5></td>
                                    <td>
                                        @if ($stok->stok <= 0)
                                            <span class="text-danger fw-bold">Habis</span>
                                        @else
                                            <span class="text-warning fw-bold">Restok Segera</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-success fw-bold">
                                        <i class="bi bi-check-all me-2"></i>Stok aman tersedia!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if ($isAdmin)
        </div> @endif

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @if ($isAdmin)
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('incomeChart').getContext('2d');

                let gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(25, 135, 84, 0.2)'); 
                gradient.addColorStop(1, 'rgba(25, 135, 84, 0.0)'); 

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($labelGrafik) !!},
                        datasets: [{
                            label: 'Pendapatan',
                            data: {!! json_encode($dataGrafik) !!},
                            borderColor: '#198754', 
                            backgroundColor: gradient,
                            borderWidth: 3,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#198754',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            tension: 0.4, 
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: { top: 30 } // Memberi ruang agar tidak mentok ke atas
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        return 'Total: Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true, // Mencegah chart "ketarik" ke atas
                                grace: '15%',      // Memberi nafas di puncak grafik
                                ticks: {
                                    maxTicksLimit: 5, // Lompatan angka yang bersih
                                    callback: function(value) {
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + ' Jt';
                                        if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                                        return 'Rp ' + value;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@endpush