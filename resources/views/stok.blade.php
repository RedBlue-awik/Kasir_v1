@extends('layouts.app')

@section('title', 'Stok Barang - POS Sumber Rejeki')
@section('page-title', 'Manajemen Stok')

@section('content')
    <style>
        .badge-stok-aman {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-stok-menipis {
            background: #fff3cd;
            color: #856404;
        }

        .badge-stok-habis {
            background: #f8d7da;
            color: #842029;
        }

        .dataTables_wrapper {
            margin-bottom: 0.5rem !important;
        }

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
    </style>

    <div class="card card-custom shadow-sm">
        <div class="card-head bg-white text-dark">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-box-seam text-[18px] me-2"></i>Daftar Stok Produk
            </h6>
            <button type="button" class="btn btn-success p-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAdjustStok">
                <i class="bi bi-plus-slash-minus me-1"></i>Adjust Stok Baru
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="stokTable" class="table table-hover table-striped responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Minimal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stok as $item)
                            @php
                                if ($item->stok <= 0) {
                                    $status = 'Habis';
                                    $badge = 'badge-stok-habis';
                                } elseif ($item->stok <= $item->stok_minimal) {
                                    $status = 'Menipis';
                                    $badge = 'badge-stok-menipis';
                                } else {
                                    $status = 'Aman';
                                    $badge = 'badge-stok-aman';
                                }
                            @endphp
                            <tr>
                                <td><code class="fw-bold">{{ $item->kode_produk }}</code></td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kategori->nama ?? 'Umum' }}</td>
                                <td class="fw-bold text-success">{{ number_format($item->stok) }} {{ $item->satuan }}</td>
                                <td>{{ number_format($item->stok_minimal) }}</td>
                                <td><span class="badge {{ $badge }}">{{ $status }}</span></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-success"
                                            onclick="quickAdjust({{ $item->id }}, '{{ $item->nama }}', 'tambah')"
                                            title="Tambah Stok">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <button class="btn btn-outline-danger"
                                            onclick="quickAdjust({{ $item->id }}, '{{ $item->nama }}', 'kurang')"
                                            title="Kurangi Stok">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAdjustStok" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-sliders me-2"></i>Penyesuaian Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formAdjustStok">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Produk</label>
                            <select name="product_id" id="productSelect" class="form-select select2" required
                                style="width: 100%">
                                <option value="">-- Cari Produk --</option>
                                @foreach ($allProducts as $p)
                                    <option value="{{ $p->id }}">{{ $p->kode_produk }} - {{ $p->nama }}
                                        (Sisa: {{ $p->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Penyesuaian</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="jenis" id="typePlus" value="tambah"
                                    checked>
                                <label class="btn btn-outline-success" for="typePlus"><i
                                        class="bi bi-plus-circle me-1"></i>Tambah</label>

                                <input type="radio" class="btn-check" name="jenis" id="typeMinus" value="kurang">
                                <label class="btn btn-outline-danger" for="typeMinus"><i
                                        class="bi bi-dash-circle me-1"></i>Kurang</label>

                                <input type="radio" class="btn-check" name="jenis" id="typeSet" value="set">
                                <label class="btn btn-outline-warning" for="typeSet"><i class="bi bi-pencil me-1"></i>Set
                                    Baru</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Angka</label>
                            <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah..."
                                required min="1">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables Responsive
            $('#stokTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari produk...",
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
                        responsivePriority: 1,
                        targets: 1
                    },
                    {
                        responsivePriority: 2,
                        targets: 3
                    },
                    {
                        responsivePriority: 3,
                        targets: -1
                    }
                ]
            });

            // Handle Form Submit AJAX
            $('#formAdjustStok').on('submit', function(e) {
                e.preventDefault();

                const btnSubmit = $(this).find('button[type="submit"]');
                btnSubmit.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span>Proses...');

                $.ajax({
                    url: "{{ route('stok.adjust') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil!', res.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function(err) {
                        Swal.fire('Gagal!', err.responseJSON?.message ||
                            'Terjadi kesalahan sistem', 'error');
                        btnSubmit.prop('disabled', false).html('Simpan Perubahan');
                    }
                });
            });
        });

        // Fungsi tombol cepat di tabel
        function quickAdjust(id, nama, jenis) {
            $('#productSelect').val(id).trigger('change');
            if (jenis === 'tambah') $('#typePlus').prop('checked', true);
            if (jenis === 'kurang') $('#typeMinus').prop('checked', true);

            $('#modalAdjustStok').modal('show');
        }
    </script>
@endpush
