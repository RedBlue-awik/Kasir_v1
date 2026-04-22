@extends('layouts.app')

@section('title', 'Laporan Transaksi - POSOnline')
@section('page-title', 'Laporan Transaksi')
@section('page-subtitle', 'Riwayat dan detail hasil transaksi pelanggan')

@push('styles')
    <style>
        /* Badge & Status */
        .badge-custom {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-lunas {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-pending {
            background: #fef08a;
            color: #a16207;
        }

        .status-batal {
            background: #fee2e2;
            color: #dc2626;
        }

        .badge-metode {
            background: #e0f2fe;
            color: #0284c7;
        }

        /* Filter Section */
        .filter-wrapper {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .filter-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            font-size: 14px;
            min-width: 150px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }

        .filter-select:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Penyesuaian jarak standar DataTables */
        .dataTables_wrapper .row {
            margin-bottom: 0.5rem;
        }

        .dataTables_length,
        .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_paginate {
            margin-top: 1rem;
        }

        .dtr-details {
            width: 100%;
        }

        .dtr-details li {
            display: flex;
            gap: 10px;
        }

        /* Modal Summary Detail */
        .summary-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 16px;
            color: #1e293b;
            border-top: 1px dashed #cbd5e1;
            padding-top: 8px;
            margin-top: 8px;
        }
    </style>
@endpush

@section('content')
    <div class="card card-custom max-w-[119vh]">
        <div class="card-head">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-receipt-cutoff me-2 text-[18px]"></i>Data Transaksi
            </h6>

            <div class="filter-wrapper">
                <select id="filterMetode" class="form-select filter-select">
                    <option value="">Semua Metode Bayar</option>
                    <option value="tunai">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped table-hover dt-responsive text-nowrap w-100" id="transaksiTable">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-nowrap">Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th class="text-nowrap">Total Belanja</th>
                        <th class="text-nowrap">Uang Pembayaran</th>
                        <th class="text-nowrap">Kembalian</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksis as $trx)
                        <tr class="align-middle text-nowrap">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $trx->kode_transaksi }}</div>
                            </td>
                            <td>
                                <div class="text-dark"><i
                                        class="bi bi-calendar3 text-muted me-2"></i>{{ $trx->created_at->format('d M Y') }}
                                </div>
                                <small class="text-muted">{{ $trx->created_at->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $trx->pelanggan ? $trx->pelanggan->nama : 'Umum' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #0f172a;">Rp
                                    {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #16a34a;">Rp
                                    {{ number_format($trx->total_bayar, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #dc2626;">Rp
                                    {{ number_format($trx->kembalian, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <span class="badge-custom badge-metode">
                                    <i class="bi bi-wallet2"></i> {{ strtoupper($trx->metode_bayar) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusClass = match (strtolower($trx->status)) {
                                        'lunas' => 'status-lunas',
                                        'pending' => 'status-pending',
                                        'batal' => 'status-batal',
                                        default => 'status-pending',
                                    };
                                    $statusIcon = match (strtolower($trx->status)) {
                                        'lunas' => 'bi-check-circle-fill',
                                        'pending' => 'bi-clock-fill',
                                        'batal' => 'bi-x-circle-fill',
                                        default => 'bi-circle-fill',
                                    };
                                @endphp
                                <span class="badge-custom {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info text-white" onclick="showDetail({{ $trx->id }})"
                                    title="Detail Transaksi">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-secondary" onclick="cetakStruk({{ $trx->id }})"
                                    title="Cetak Struk">
                                    <i class="bi bi-printer-fill"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalDetailTransaksi" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Detail Transaksi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-info" role="status"></div>
                        <p class="mt-2 text-muted">Memuat data...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-dark" id="btnModalCetak">Cetak Struk</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Formatter Rupiah Javascript
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        // Formatter Tanggal
        const formatDate = (dateString) => {
            const options = {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        };

        // Inisialisasi DataTables
        $(document).ready(function() {
            $('#transaksiTable').DataTable({
                responsive: true,
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'Semua']
                ],
                order: [
                    [0, 'asc']
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari transaksi...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    },
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    zeroRecords: "Tidak ada data yang ditemukan",
                },
                columnDefs: [{
                    orderable: false,
                    targets: -1
                }]
            });
            $('#filterMetode').on('change', function() {
                let value = $(this).val().toLowerCase();

                let table = $('#transaksiTable').DataTable();

                if (value) {
                    table.column(7).search(value).draw(); // kolom ke-7 = metode
                } else {
                    table.column(7).search('').draw();
                }
            });
        });

        // Setup SweetAlert2 Toast
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // Ambil dan Tampilkan Detail Transaksi via AJAX (menggunakan pola seperti modal pelanggan)
        function showDetail(id) {
            $('#modalDetailTransaksi').modal('show');
            $('#detailContent').html(
                '<div class="text-center py-4"><div class="spinner-border text-info" role="status"></div><p class="mt-2 text-muted">Memuat data...</p></div>'
                );

            $.get(`{{ url('transaksi') }}/${id}`, function(data) {
                let pelangganNama = data.pelanggan ? data.pelanggan.nama : 'Umum';
                let header = `
                <div class="mb-3">
                    <h6 class="m-0">Kode: <strong>${ data.kode_transaksi }</strong></h6>
                    <small class="text-muted">${formatDate(data.created_at)} • Pelanggan: ${pelangganNama}</small>
                </div>`;

                let itemsTable = `
                <div class="table-responsive">
                    <table class="table table-sm mb-2">
                        <thead class="table-light"><tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>`;

                if (data.transaksi_item && data.transaksi_item.length > 0) {
                    data.transaksi_item.forEach(item => {
                        let namaProduk = item.produk ? item.produk.nama : (item.nama_produk || `Produk`);
                        itemsTable +=
                            `<tr><td>${namaProduk}</td><td class="text-center">${item.qty || 0}</td><td class="text-end">${formatRupiah((item.harga_satuan || 0) * (item.qty || 0))}</td><td class="text-end fw-semibold">${formatRupiah(item.subtotal || 0)}</td></tr>`;
                    });
                } else {
                    itemsTable += `<tr><td colspan="4" class="text-center text-muted">Tidak ada item</td></tr>`;
                }

                itemsTable += `</tbody></table></div>`;

                let summary = `
                <div class="summary-box">
                    <div class="summary-row"><span class="text-muted">Subtotal (Sebelum Diskon)</span><span>${formatRupiah(data.subtotal_sebelum_diskon || 0)}</span></div>
                    <div class="summary-row text-danger"><span>Diskon <small>${data.diskon_persen ? `(${data.diskon_persen}%)` : ''}</small></span><span>- ${formatRupiah(data.diskon_nominal || 0)}</span></div>
                    <div class="summary-row total"><span>Total Harga</span><span>${formatRupiah(data.total_harga || 0)}</span></div>
                    <div class="summary-row mt-3"><span class="text-muted">Total Bayar (${(data.metode_bayar||'').toUpperCase()})</span><span class="fw-bold text-success">${formatRupiah(data.total_bayar || 0)}</span></div>
                    <div class="summary-row"><span class="text-muted">Kembalian</span><span>${formatRupiah(data.kembalian || 0)}</span></div>
                </div>`;

                $('#detailContent').html(header + itemsTable + summary);

                // attach print handler
                $('#btnModalCetak').off('click').on('click', function() {
                    cetakStruk(data.id);
                });
            }).fail(function() {
                $('#detailContent').html('<div class="alert alert-danger">Gagal memuat detail transaksi.</div>');
            });
        }

        // Fungsi Cetak Struk menggunakan Window Web Print
        function cetakStruk(id) {
            $.get(`{{ url('transaksi') }}/${id}`, function(data) {
                let metode = (data.metode_bayar || '').toUpperCase();
                let strukHtml = `
            <html>
            <head>
                <title>Struk Transaksi #TRX-${data.id}</title>
                <style>
                    body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 0 auto; font-size: 12px; color: #000; }
                    .text-center { text-align: center; }
                    .text-right { text-align: right; }
                    .bold { font-weight: bold; }
                    .border-dash { border-bottom: 1px dashed #000; margin: 10px 0; }
                    table { width: 100%; border-collapse: collapse; font-size: 12px; }
                    td { vertical-align: top; padding: 2px 0; }
                </style>
            </head>
            <body>
                <div class="text-center">
                    <h3 style="margin-bottom: 2px;">POS ONLINE</h3>
                    <p style="margin-top: 0;">UjungPangkah Gresik<br>Telp: 08123456789</p>
                </div>
                <div class="border-dash"></div>
                <table>
                    <tr><td>Kode</td><td>: ${data.kode_transaksi}</td></tr>
                    <tr><td>Tgl</td><td>: ${formatDate(data.created_at)}</td></tr>
                    <tr><td>Kasir</td><td>: Admin</td></tr>
                    <tr><td>Pelanggan</td><td>: ${data.pelanggan ? data.pelanggan.nama : 'Umum'}</td></tr>
                </table>
                <div class="border-dash"></div>
                <table>
        `;

                // Looping Items
                if (data.transaksi_item && data.transaksi_item.length > 0) {
                    data.transaksi_item.forEach(item => {
                        let namaProduk = item.produk ? item.produk.nama : (item.nama_produk || `Produk`);
                        strukHtml += `
                    <tr>
                        <td colspan="3">${namaProduk}</td>
                    </tr>
                    <tr>
                        <td>${item.jumlah || 0} x </td>
                        <td>${formatRupiah(item.harga_satuan || 0)}</td>
                        <td class="text-right">${formatRupiah(item.subtotal || 0)}</td>
                    </tr>
                `;
                    });
                }

                strukHtml += `
                </table>
                <div class="border-dash"></div>
                <table>
                    <tr><td>Subtotal</td><td class="text-right">${formatRupiah(data.subtotal_sebelum_diskon || 0)}</td></tr>
                    <tr><td>Diskon</td><td class="text-right">- ${formatRupiah(data.diskon_nominal || 0)}</td></tr>
                    <tr class="bold"><td>Total</td><td class="text-right">${formatRupiah(data.total_harga || 0)}</td></tr>
                    <tr><td>Bayar (${metode})</td><td class="text-right">${formatRupiah(data.total_bayar || 0)}</td></tr>
                    <tr><td>Kembali</td><td class="text-right">${formatRupiah(data.kembalian || 0)}</td></tr>
                </table>
                <div class="border-dash"></div>
                <div class="text-center">
                    <p>Terima Kasih Atas Kunjungan Anda!</p>
                </div>
                <script>
                    window.onload = function() { window.print(); window.close(); }
                <\/script>
            </body>
            </html>
        `;

                let printWindow = window.open('', '_blank', 'width=400,height=600');
                printWindow.document.write(strukHtml);
                printWindow.document.close();
            }).fail(function() {
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal mengambil data untuk dicetak.'
                });
            });
        }
    </script>
@endpush
