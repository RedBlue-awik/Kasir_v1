@extends('layouts.app')

@section('title', 'Cetak Barcode - POSOnline')
@section('page-title', 'Cetak Barcode Produk')
@section('page-subtitle', 'Generate dan cetak label barcode untuk produk Anda')

@push('styles')
    <style>
        .barcode-item {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: all 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        .barcode-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: translateY(-3px);
        }

        .barcode-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .barcode-price {
            font-size: 15px;
            font-weight: 700;
            color: #16a34a;
            margin-bottom: 12px;
        }

        .modal-barcode-preview {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .detail-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }

        .detail-value {
            font-size: 0.95rem;
            color: #1e293b;
            font-weight: 600;
        }

        /* --- Print Setup --- */
        @media print {
            /* Sembunyikan elemen UI Laravel/Dashboard */
            .navbar, .sidebar, .sidebar-wrapper, .card-head, 
            .btn, footer, .no-print, .modal-header, .modal-footer {
                display: none !important;
            }

            body {
                background-color: #fff !important;
                margin: 0; padding: 0;
            }

            .card-custom { border: none !important; box-shadow: none !important; }
            
            .col-lg-3, .col-md-4, .col-sm-6, .col-6 {
                width: 25% !important;
                float: left !important;
                padding: 5px !important;
            }

            .barcode-item {
                border: 1px solid #000 !important;
                page-break-inside: avoid;
            }
        }
    </style>
@endpush

@section('content')
    <div class="card card-custom shadow-sm">
        <div class="card-head bg-white d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 border-bottom">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-upc-scan me-2"></i>Daftar Label Barcode
            </h6>

            <div class="d-flex gap-2 no-print">
                <button type="button" class="btn btn-dark px-4 fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Cetak Semua Halaman
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3" id="print-area">
                @forelse ($produks as $produk)
                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="barcode-item" onclick="lihatDetailProduk({{ $produk->id }})">
                            <div class="barcode-title text-truncate w-100">{{ $produk->nama }}</div>
                            <div class="barcode-price text-success">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</div>
                            
                            <div class="barcode-svg-wrapper">
                                <svg class="barcode-generate" 
                                    jsbarcode-format="CODE128"
                                    jsbarcode-value="{{ $produk->barcode }}" 
                                    jsbarcode-width="1.5" 
                                    jsbarcode-height="40"
                                    jsbarcode-displayvalue="false">
                                </svg>
                            </div>
                            <div class="text-dark fw-bold small mt-1">{{ $produk->barcode }}</div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted no-print">
                        <i class="bi bi-inboxes display-4 d-block mb-3"></i>
                        Tidak ada data produk.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="modal fade no-print" id="modalDetailProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Preview Label</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div id="detailProdukContent"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <script>
        $(document).ready(function() {
            // Render barcode pada halaman utama saat load
            JsBarcode(".barcode-generate").init();
        });

        function lihatDetailProduk(id) {
            const modal = new bootstrap.Modal(document.getElementById('modalDetailProduk'));
            modal.show();

            $('#detailProdukContent').html(`
                <div class="modal-body text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted">Memuat data produk...</p>
                </div>
            `);

            $.get(`{{ url('produk') }}/${id}`, function(data) {
                const hargaFormatted = new Intl.NumberFormat('id-ID', {
                    style: 'currency', currency: 'IDR', maximumFractionDigits: 0
                }).format(data.harga_jual);

                const html = `
                    <div class="modal-body">
                        <div class="modal-barcode-preview text-center mb-4">
                            <h4 class="fw-bold text-dark mb-1">${data.nama}</h4>
                            <h5 class="text-success fw-bold mb-3">${hargaFormatted}</h5>
                            
                            <div class="bg-white p-3 d-inline-block rounded border shadow-sm">
                                <svg id="modal-barcode-canvas"></svg>
                                <div class="mt-2 fw-bold font-monospace">${data.barcode}</div>
                            </div>
                        </div>

                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="detail-label">KODE PRODUK</div>
                                <div class="detail-value text-break">${data.kode_produk}</div>
                            </div>
                            <div class="col-4 border-start border-end">
                                <div class="detail-label">STOK</div>
                                <div class="detail-value">
                                    <span class="badge ${data.stok > 0 ? 'bg-primary' : 'bg-danger'}">${data.stok} ${data.satuan || ''}</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="detail-label">KATEGORI</div>
                                <div class="detail-value">${data.kategori ? data.kategori.nama : 'Umum'}</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light">
                        <button type="button" class="btn btn-dark w-100 fw-bold py-2" 
                            onclick="cetakBarcodeSatuan('${data.nama}', '${data.barcode}', '${hargaFormatted}')">
                            <i class="bi bi-printer-fill me-2"></i>CETAK LABEL INI
                        </button>
                    </div>
                `;

                $('#detailProdukContent').html(html);

                // Render Barcode di Modal
                JsBarcode("#modal-barcode-canvas", data.barcode, {
                    format: "CODE128",
                    width: 2.5,
                    height: 60,
                    displayValue: false
                });

            }).fail(function() {
                $('#detailProdukContent').html('<div class="alert alert-danger m-3">Gagal mengambil data.</div>');
            });
        }

        function cetakBarcodeSatuan(nama, barcode, harga) {
            const printWindow = window.open('', '_blank', 'width=500,height=500');
            
            printWindow.document.write(`
                <html>
                <head>
                    <title>Cetak Label - ${nama}</title>
                    <style>
                        body { 
                            margin: 0; padding: 20px; 
                            display: flex; justify-content: center; align-items: center; 
                            height: 100vh; font-family: sans-serif; 
                        }
                        .label-card { 
                            border: 2px solid #000; padding: 15px; 
                            text-align: center; width: 280px; 
                            border-radius: 10px;
                        }
                        .title { font-weight: bold; font-size: 16px; margin-bottom: 5px; }
                        .price { font-weight: bold; font-size: 18px; margin-bottom: 10px; color: #000; }
                        .barcode-txt { font-family: monospace; font-size: 14px; margin-top: 5px; font-weight: bold; }
                        svg { width: 100% !important; height: auto !important; }
                    </style>
                </head>
                <body>
                    <div class="label-card">
                        <div class="title">${nama}</div>
                        <div class="price">${harga}</div>
                        <svg id="barcode_target"></svg>
                        <div class="barcode-txt">${barcode}</div>
                    </div>
                    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>
                    <script>
                        window.onload = function() {
                            JsBarcode("#barcode_target", "${barcode}", {
                                format: "CODE128",
                                width: 2,
                                height: 60,
                                displayValue: false
                            });
                            setTimeout(() => {
                                window.print();
                                window.close();
                            }, 400);
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
@endpush