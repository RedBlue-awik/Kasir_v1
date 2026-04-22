@extends('layouts.app')

@section('title', 'Produk - POS Sumber Rejeki')
@section('page-title', 'Manajemen Produk')

@push('styles')
    <style>
        .dataTables_wrapper .row {
            margin-bottom: 0.5rem;
        }

        .required:after {
            content: " *";
            color: #dc3545;
        }

        .barcode-img svg {
            width: 100% !important;
            height: 40px !important;
        }

        .margin-info {
            font-size: 0.85rem;
            font-weight: bold;
            transition: all 0.3s;
        }
    </style>
@endpush

@section('content')
    <div class="card card-custom shadow-sm">
        <div class="card-head bg-white text-dark">
            <h6 class="m-0 font-weight-bold"><i class="bi bi-box-seam me-2 text-[18px]"></i>Daftar Produk</h6>
            <button class="btn btn-success p-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="bi bi-plus-lg me-2"></i>Tambah Produk
            </button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover w-100 dt-responsive nowrap" id="produkTable">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode</th>
                        <th>Barcode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produks as $p)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td><small class="fw-bold">{{ $p->kode_produk }}</small></td>
                            <td class="text-center">
                                @if ($p->barcode)
                                    <div class="barcode-img mb-1">
                                        {!! DNS1D::getBarcodeSVG($p->barcode, 'C128', 1, 33) !!}
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><strong>{{ $p->nama }}</strong></td>
                            <td><span class="badge bg-light text-dark border">{{ $p->kategori->nama ?? 'Umum' }}</span></td>
                            <td><strong class="text-success">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <span
                                    class="fw-bold {{ $p->stok <= ($p->stok_minimal ?? 0) ? 'text-danger' : 'text-dark' }}">
                                    {{ $p->stok }} <small class="text-muted">{{ $p->satuan }}</small>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-success" onclick="editProduk({{ json_encode($p) }})">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-danger"
                                    onclick="confirmDelete({{ $p->id }}, '{{ addslashes($p->nama) }}')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahProduk" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-folder-plus me-2"></i>Tambah Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <input type="hidden" name="kode_produk" value="">
                            <div class="col-md-6">
                                <label class="form-label required">Nama Produk</label>
                                <input type="text" name="nama" class="form-control" required
                                    placeholder="Contoh: Aqua 600ml">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Barcode (Opsional)</label>
                                <input type="text" name="barcode" class="form-control"
                                    placeholder="Scan barcode atau ketik manual">
                                <small class="text-danger">Bisa di isi atau tidak (Otomatis terisi jika kosong)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    @foreach ($kategoris as $kat)
                                        <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Satuan</label>
                                <select name="satuan" class="form-select" required>
                                    <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)
                                    </option>
                                    <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>Gram (g)
                                    </option>
                                    <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>Pack</option>
                                    <option value="dus" {{ old('satuan') == 'dus' ? 'selected' : '' }}>Dus</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Harga Beli (Modal)</label>
                                <input type="number" name="harga_beli" id="tambah_harga_beli" class="form-control h-calc"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Harga Jual</label>
                                <input type="number" name="harga_jual" id="tambah_harga_jual" class="form-control h-calc"
                                    required>
                                <div id="tambah_margin_info" class="margin-info mt-1 text-muted">Margin: Rp 0 (0%)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Stok Awal</label>
                                <input type="number" name="stok" class="form-control" value="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stok Minimal</label>
                                <input type="number" name="stok_minimal" class="form-control" value="5">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditProduk" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-warning">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('produk.update') }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required">Nama Produk</label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Barcode</label>
                                <input type="text" name="barcode" id="edit_barcode"
                                    class="form-control cursor-not-allowed" readonly>
                                <small class="text-danger">Barcode tidak bisa di ubah</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Harga Beli (Modal)</label>
                                <input type="number" name="harga_beli" id="edit_harga_beli"
                                    class="form-control h-calc-edit" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Harga Jual</label>
                                <input type="number" name="harga_jual" id="edit_harga_jual"
                                    class="form-control h-calc-edit" required>
                                <div id="edit_margin_info" class="margin-info mt-1 text-muted">Margin: Rp 0 (0%)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Kategori</label>
                                <select name="kategori_id" id="edit_kategori" class="form-select">
                                    @foreach ($kategoris as $kat)
                                        <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Satuan</label>
                                <select name="satuan" id="edit_satuan" class="form-select" required>
                                    <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)
                                    </option>
                                    <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>Gram (g)
                                    </option>
                                    <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>Pack</option>
                                    <option value="dus" {{ old('satuan') == 'dus' ? 'selected' : '' }}>Dus</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Stok</label>
                                <input type="number" name="stok" id="edit_stok" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stok Minimal</label>
                                <input type="number" name="stok_minimal" id="edit_stok_minimal" class="form-control"
                                    value="5">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusProduk" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Hapus Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('produk.destroy') }}" method="POST">
                    @csrf @method('DELETE')
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body text-center">
                        <p>Apakah Anda yakin ingin menghapus produk:</p>
                        <h5 id="hapus_nama" class="text-danger"></h5>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#produkTable').DataTable({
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
                    orderable: false,
                    targets: -1
                }]
            });

            // Event listener untuk kalkulasi margin di modal Tambah
            $('.h-calc').on('input', function() {
                calculateMargin('tambah');
            });

            // Event listener untuk kalkulasi margin di modal Edit
            $('.h-calc-edit').on('input', function() {
                calculateMargin('edit');
            });
        });

        function calculateMargin(type) {
            let beli = parseFloat($(`#${type}_harga_beli`).val()) || 0;
            let jual = parseFloat($(`#${type}_harga_jual`).val()) || 0;
            let marginInfo = $(`#${type}_margin_info`);

            let untung = jual - beli;
            let persen = beli > 0 ? (untung / beli) * 100 : 0;

            if (untung > 0) {
                marginInfo.html(
                    `Margin: <span class="text-success">Rp ${untung.toLocaleString('id-ID')} (${persen.toFixed(1)}%)</span>`
                );
            } else if (untung < 0) {
                marginInfo.html(
                    `Margin: <span class="text-danger">Rugi Rp ${Math.abs(untung).toLocaleString('id-ID')} (${persen.toFixed(1)}%)</span>`
                );
            } else {
                marginInfo.html(`Margin: Rp 0 (0%)`).removeClass('text-success text-danger');
            }
        }

        function editProduk(data) {
            $('#edit_id').val(data.id);
            $('#edit_nama').val(data.nama);
            $('#edit_kategori').val(data.kategori_id);
            $('#edit_satuan').val(data.satuan);
            $('#edit_harga_beli').val(data.harga_beli);
            $('#edit_harga_jual').val(data.harga_jual);
            $('#edit_stok').val(data.stok);
            $('#edit_stok_minimal').val(data.stok_minimal);
            $('#edit_barcode').val(data.barcode);

            // Trigger kalkulasi margin setelah data diisi
            calculateMargin('edit');

            new bootstrap.Modal($('#modalEditProduk')).show();
        }

        function confirmDelete(id, nama) {
            $('#hapus_id').val(id);
            $('#hapus_nama').text(nama);
            new bootstrap.Modal($('#modalHapusProduk')).show();
        }
    </script>
@endpush
