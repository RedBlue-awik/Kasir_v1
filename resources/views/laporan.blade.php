@extends('layouts.app')

@section('title', 'Laporan - POS Sumber Rejeki')
@section('page-title', 'Laporan & Analisis')
@section('page-subtitle', 'Laporan penjualan dan analisis bisnis')

@section('content')
<style>
.filter-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 20px;
}

.period-btn {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid #e0e3e8;
    background: #fff;
}

.period-btn.active {
    background: #198754;
    color: #fff;
    border-color: #198754;
}

.period-btn:hover:not(.active) {
    background: #e9ecef;
}

.stat-card-mini {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    border: 1px solid #e0e3e8;
    text-align: center;
}

.stat-card-mini .stat-value {
    font-size: 20px;
    font-weight: 800;
    color: #1a1d23;
}

.stat-card-mini .stat-label {
    font-size: 11px;
    color: #888;
    margin-top: 4px;
}

.chart-container {
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    border: 1px solid #e0e3e8;
    margin-bottom: 20px;
    height: 500px;
    position: relative;
}

canvas {
    max-height: 100% !important;
}

.table-laporan { font-size: 13px; }
.table-laporan th { background: #f8f9fa; padding: 10px 12px; font-weight: 600; font-size: 12px; }
.table-laporan td { padding: 8px 12px; vertical-align: middle; }

.kpi-card { background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%); border-radius: 12px; padding: 16px; border-left: 4px solid #198754; }
.kpi-value { font-size: 24px; font-weight: 800; color: #198754; }
.kpi-label { font-size: 12px; color: #666; margin-top: 4px; }
.trend-up { color: #198754; font-size: 12px; }
.trend-down { color: #dc3545; font-size: 12px; }
</style>

<!-- Filter Section -->
<div class="filter-section">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-bold">Periode</label>
            <div class="d-flex gap-2 flex-wrap">
                <button class="period-btn" data-period="today">Hari Ini</button>
                <button class="period-btn" data-period="week">Minggu Ini</button>
                <button class="period-btn active" data-period="month">Bulan Ini</button>
                <button class="period-btn" data-period="year">Tahun Ini</button>
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Dari Tanggal</label>
            <input type="date" class="form-control" id="startDate">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Sampai Tanggal</label>
            <input type="date" class="form-control" id="endDate">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">&nbsp;</label>
            <div class="d-flex gap-2">
                <button class="btn btn-primary-custom w-100" onclick="filterLaporan()">
                    <i class="bi bi-search me-1"></i> Tampilkan
                </button>
                <button class="btn btn-outline-secondary" onclick="resetFilter()">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-value" id="totalOmset">Rp 0</div>
            <div class="kpi-label">Total Omset</div>
            <div id="trendOmset" class="trend-up"><i class="bi bi-arrow-up"></i> 0% dari periode sebelumnya</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="border-left-color: #0d6efd;">
            <div class="kpi-value" id="totalTransaksi" style="color: #0d6efd;">0</div>
            <div class="kpi-label">Total Transaksi</div>
            <div id="trendTransaksi" class="trend-up"><i class="bi bi-arrow-up"></i> 0%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="border-left-color: #ffc107;">
            <div class="kpi-value" id="totalProdukTerjual" style="color: #856404;">0</div>
            <div class="kpi-label">Produk Terjual</div>
            <div id="trendProduk" class="trend-up"><i class="bi bi-arrow-up"></i> 0%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card" style="border-left-color: #6f42c1;">
            <div class="kpi-value" id="rataRataTransaksi" style="color: #6f42c1;">Rp 0</div>
            <div class="kpi-label">Rata-rata per Transaksi</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="chart-container">
            <div class="chart-title"><i class="bi bi-graph-up me-2"></i>Tren Penjualan</div>
            <canvas id="salesTrendChart" height="250"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="chart-container">
            <div class="chart-title"><i class="bi bi-pie-chart me-2"></i>Kontribusi Kategori</div>
            <canvas id="categoryChart" height="250"></canvas>
        </div>
    </div>
</div>

<!-- Top Products & Customer Analysis -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-head">
                <h6><i class="bi bi-trophy me-2"></i>Top 10 Produk Terlaris</h6>
            </div>
            <div class="table-responsive">
                <table class="table-custom table-laporan" id="topProductsTable">
                    <thead>
                        <tr><th>#</th><th>Produk</th><th>Kategori</th><th>Terjual</th><th>Omset</th></tr>
                    </thead>
                    <tbody id="topProductsBody">
                        <tr><td colspan="6" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-head">
                <h6><i class="bi bi-people me-2"></i>Top 10 Pelanggan Teraktif</h6>
            </div>
            <div class="table-responsive">
                <table class="table-custom table-laporan" id="topCustomersTable">
                    <thead>
                        <tr><th>#</th><th>Nama</th><th>Telepon</th><th>Total Transaksi</th><th>Total Belanja</th></tr>
                    </thead>
                    <tbody id="topCustomersBody">
                        <tr><td colspan="5" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Daily Transactions Table -->
<div class="card-custom">
    <div class="card-head">
        <h6><i class="bi bi-table me-2"></i>Detail Transaksi</h6>
    </div>
    <div class="table-responsive">
        <table class="table-custom table-laporan" id="transactionsTable">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="transactionsBody">
                <tr><td colspan="7" class="text-center">Loading...</td></tr>
            </tbody>
            <tfoot class="table-active">
                <tr>
                    <th colspan="4" class="text-end">Grand Total:</th>
                    <th id="grandTotalSubtotal">Rp 0</th>
                    <th id="grandTotalDiskon">Rp 0</th>
                    <th id="grandTotal">Rp 0</th>
                    
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="p-3 border-top" id="paginationLinks"></div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let salesChart, categoryChart;
let currentPage = 1;
let currentFilters = {};

function setDefaultDates() {
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDayOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    $('#startDate').val(firstDayOfMonth.toISOString().split('T')[0]);
    $('#endDate').val(lastDayOfMonth.toISOString().split('T')[0]);
}

function formatRupiah(value) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
}
function formatNumber(value) { return new Intl.NumberFormat('id-ID').format(value || 0); }
function formatDateIndo(date) { const d = new Date(date); return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }); }
function escapeHtml(text) { if (!text) return '-'; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

$('.period-btn').click(function() {
    $('.period-btn').removeClass('active');
    $(this).addClass('active');
    const period = $(this).data('period');
    const today = new Date();
    let start, end;
    switch(period) {
        case 'today': start = end = today; break;
        case 'week': start = new Date(today); start.setDate(today.getDate() - today.getDay()); end = today; break;
        case 'month': start = new Date(today.getFullYear(), today.getMonth(), 1); end = new Date(today.getFullYear(), today.getMonth() + 1, 0); break;
        case 'year': start = new Date(today.getFullYear(), 0, 1); end = new Date(today.getFullYear(), 11, 31); break;
    }
    $('#startDate').val(start.toISOString().split('T')[0]);
    $('#endDate').val(end.toISOString().split('T')[0]);
    filterLaporan();
});

function filterLaporan(page = 1) {
    currentPage = page;
    currentFilters = { start_date: $('#startDate').val(), end_date: $('#endDate').val(), page };
    $('#transactionsBody').html('<tr><td colspan="8" class="text-center">Memuat...</td></tr>');
    $.get('{{ route('laporan.data') }}', currentFilters, function(res) {
        updateKPI(res.kpi);
        updateCharts(res.charts);
        updateTopProducts(res.top_products);
        updateTopCustomers(res.top_customers);
        updateTransactionsTable(res.transactions);
        updatePagination(res.pagination);
    }).fail(function() { alert('Gagal memuat data laporan'); });
}

function updateKPI(kpi) {
    $('#totalOmset').text(formatRupiah(kpi.total_omset));
    $('#totalTransaksi').text(formatNumber(kpi.total_transaksi));
    $('#totalProdukTerjual').text(formatNumber(kpi.total_produk_terjual));
    $('#rataRataTransaksi').text(formatRupiah(kpi.rata_rata_transaksi));
    $('#trendOmset').html(`${kpi.trend_omset > 0 ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>'} ${Math.abs(kpi.trend_omset)}% dari periode sebelumnya`);
    $('#trendTransaksi').html(`${kpi.trend_transaksi > 0 ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>'} ${Math.abs(kpi.trend_transaksi)}%`);
    $('#trendProduk').html(`${kpi.trend_produk > 0 ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>'} ${Math.abs(kpi.trend_produk)}%`);
}

function updateCharts(charts) {
    const ctx = document.getElementById('salesTrendChart').getContext('2d');

    if (salesChart) {
        salesChart.destroy();
    }

    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(25, 135, 84, 0.2)');
    gradient.addColorStop(1, 'rgba(25, 135, 84, 0.0)');

    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: charts.trend_labels || [],
            datasets: [{
                label: 'Pendapatan',
                data: charts.trend_revenue || [],
                borderColor: '#198754',
                backgroundColor: gradient,
                borderWidth: 3,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // ===== Doughnut =====
    const ctx2 = document.getElementById('categoryChart').getContext('2d');

    if (categoryChart) {
        categoryChart.destroy();
    }

    categoryChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: charts.kategori_labels || [],
            datasets: [{
                data: charts.kategori_values || []
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function updateTopProducts(products) {
    if (!products || !products.length) { $('#topProductsBody').html('<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>'); return; }
    let html = '';
    products.forEach((p, i) => {
        html += `<tr><td>${i+1}</td><td><strong>${escapeHtml(p.nama)}</strong></td><td>${escapeHtml(p.kategori)}</td><td>${formatNumber(p.total_terjual)}</td><td>${formatRupiah(p.total_omset)}</td><td>-</td></tr>`;
    });
    $('#topProductsBody').html(html);
}

function updateTopCustomers(customers) {
    if (!customers || !customers.length) { $('#topCustomersBody').html('<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>'); return; }
    let html = '';
    customers.forEach((c, i) => {
        html += `<tr><td>${i+1}</td><td><strong>${escapeHtml(c.nama)}</strong></td><td>${escapeHtml(c.telepon || '-')}</td><td>${formatNumber(c.total_transaksi)}</td><td>${formatRupiah(c.total_belanja)}</td></tr>`;
    });
    $('#topCustomersBody').html(html);
}

function updateTransactionsTable(transactions) {
    if (!transactions || !transactions.data || !transactions.data.length) {
        $('#transactionsBody').html('<tr><td colspan="7" class="text-center">Tidak ada data transaksi</td></tr>');
        $('#grandTotalSubtotal').text('Rp 0'); $('#grandTotalDiskon').text('Rp 0'); $('#grandTotal').text('Rp 0');
        return;
    }
    let html = '';
    let grandSubtotal = 0, grandDiskon = 0, grandTotal = 0;
    transactions.data.forEach(t => {
        grandSubtotal += t.subtotal || 0; grandDiskon += t.total_diskon || 0; grandTotal += t.total || 0;
        html += `<tr><td>${formatDateIndo(t.tanggal)}</td><td><span class="badge bg-light text-dark">${t.invoice_number}</span></td><td>${escapeHtml(t.pelanggan || 'Umum')}</td><td>${t.total_item}</td><td>${formatRupiah(t.subtotal)}</td><td class="text-danger">- ${formatRupiah(t.total_diskon)}</td><td><strong>${formatRupiah(t.total)}</strong></td></tr>`;
    });
    $('#transactionsBody').html(html);
    $('#grandTotalSubtotal').text(formatRupiah(grandSubtotal));
    $('#grandTotalDiskon').text('- ' + formatRupiah(grandDiskon));
    $('#grandTotal').text(formatRupiah(grandTotal));
}

function updatePagination(pagination) {
    if (!pagination || pagination.last_page <= 1) { $('#paginationLinks').html(''); return; }
    let html = '<nav><ul class="pagination justify-content-center mb-0">';
    if (pagination.current_page > 1) html += `<li class="page-item"><a class="page-link" href="#" onclick="filterLaporan(${pagination.current_page - 1})">«</a></li>`;
    for (let i=1;i<=pagination.last_page;i++) {
        if (i===pagination.current_page) html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
        else if (Math.abs(i-pagination.current_page) <=2 || i===1 || i===pagination.last_page) html += `<li class="page-item"><a class="page-link" href="#" onclick="filterLaporan(${i})">${i}</a></li>`;
        else if (Math.abs(i-pagination.current_page)===3) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    if (pagination.current_page < pagination.last_page) html += `<li class="page-item"><a class="page-link" href="#" onclick="filterLaporan(${pagination.current_page + 1})">»</a></li>`;
    html += '</ul></nav>';
    $('#paginationLinks').html(html);
}

function resetFilter() { setDefaultDates(); filterLaporan(); }

// Export/print disabled by request

$(document).ready(function() { setDefaultDates(); filterLaporan(); });
</script>
@endpush
