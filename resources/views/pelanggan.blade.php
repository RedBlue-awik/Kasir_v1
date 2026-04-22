@extends('layouts.app')

@section('title', 'Pelanggan - POSOnline')
@section('page-title', 'Manajemen Pelanggan')
@section('page-subtitle', 'Kelola data pelanggan toko')

@push('styles')
    <style>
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

        /* Mempercantik Avatar in Table */
        .avatar-sm {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
    <div class="card card-custom shadow-sm">
        <div class="card-head bg-white d-flex justify-content-between align-items-center p-3 border-bottom">
            <h6 class="m-0 font-weight-bold"><i class="bi bi-people-fill me-2 text-[18px]"></i>Daftar Pelanggan</h6>
            <div class="d-flex gap-2">
                <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
                </button>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover w-100 dt-responsive nowrap" id="pelangganTable">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Pelanggan</th>
                        <th>Kontak</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $pelanggan)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm bg-success text-white">
                                        {{ strtoupper(substr($pelanggan->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $pelanggan->nama }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                @if ($pelanggan->phone)
                                    <i class="bi bi-telephone-fill me-1 text-muted"></i> {{ $pelanggan->phone }}<br>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-info text-white" onclick="lihatDetail({{ $pelanggan->id }})"
                                    data-bs-toggle="tooltip" title="Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-success text-white"
                                    onclick="editPelanggan({{ json_encode($pelanggan) }})" data-bs-toggle="tooltip" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-danger"
                                    onclick="hapusPelanggan({{ $pelanggan->id }}, '{{ addslashes($pelanggan->nama) }}')"
                                    data-bs-toggle="tooltip" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahPelanggan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-folder-plus me-2"></i>Tambah Pelanggan Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('pelanggan.store') }}" id="formTambahPelanggan">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label required fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" id="pelangganNamaTambah" class="form-control" required
                                    placeholder="Masukkan nama pelanggan">
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <input type="text" name="phone" id="pelangganTeleponTambah" class="form-control"
                                    placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditPelanggan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Edit Pelanggan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="formEditPelanggan" action="{{ route('pelanggan.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="pelangganIdEdit">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label required">Nama Pelanggan</label>
                                <input type="text" name="nama" id="pelangganNamaEdit" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="phone" id="pelangganPhoneEdit" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusPelanggan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Hapus Pelanggan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('pelanggan.destroy') }}" method="POST">
                    @csrf @method('DELETE')
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body text-center">
                        <p>Apakah Anda yakin ingin menghapus pelanggan:</p>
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

    <div class="modal fade" id="modalDetailPelanggan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-person-vcard-fill me-2"></i>Detail Pelanggan</h5>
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
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Konfigurasi SweetAlert2 Toast
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        $(document).ready(function() {
            // Initialize DataTables
            $('#pelangganTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari pelanggan...",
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

            // Setup Ajax CSRF
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Tooltip Initialize
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(
                tooltipTriggerEl))
        });

        // Reset Create Modal when closed
        $('#modalTambahPelanggan').on('hidden.bs.modal', function() {
            $('#formTambahPelanggan')[0].reset();
            $('#pelangganNamaTambah').val('');
            $('#pelangganTeleponTambah').val('');
            $('.is-invalid').removeClass('is-invalid');
        });

        function editPelanggan(data) {
            $('#pelangganIdEdit').val(data.id);
            $('#pelangganNamaEdit').val(data.nama);
            $('#pelangganPhoneEdit').val(data.phone);
            new bootstrap.Modal($('#modalEditPelanggan')).show();
        }
        
        function lihatDetail(id) {
            $('#modalDetailPelanggan').modal('show');
            $('#detailContent').html('<div class="text-center py-4"><div class="spinner-border text-info"></div></div>');

            $.get(`{{ url('pelanggan') }}/${id}`, function(data) {
                const html = `
                <table class="table table-borderless table-sm">
                    <tr><td width="30%" class="text-muted">Nama</td><td>: <strong>${escapeHtml(data.nama)}</strong></td></tr>
                    <tr><td class="text-muted">Telepon</td><td>: ${escapeHtml(data.phone) || '-'}</td></tr>
                    <tr><td class="text-muted">Terdaftar</td><td>: ${new Date(data.created_at).toLocaleDateString('id-ID')}</td></tr>
                </table>
            `;
                $('#detailContent').html(html);
            }).fail(function() {
                $('#detailContent').html('<div class="alert alert-danger">Gagal memuat data pelanggan</div>');
            });
        }

        // SweetAlert2 Konfirmasi Hapus Langsung
        function hapusPelanggan(id, nama) {
            $('#hapus_id').val(id);
            $('#hapus_nama').text(nama);
            new bootstrap.Modal(document.getElementById('modalHapusPelanggan')).show();
        }

        // Helper functions
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

    </script>
@endpush
