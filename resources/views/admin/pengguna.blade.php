@extends('layouts.app')

@section('title', 'Pengguna - POSOnline')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun pengguna sistem')

@push('styles')
    <style>
        .dataTables_wrapper {
            margin-bottom: 0.5rem;
            margin-top: 0.2rem;
        }

        .dataTables_length,
        .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_paginate {
            margin-top: 1rem;
        }
    </style>
@endpush

@section('content')
    <div class="card card-custom">
        <div class="card-head">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-people-fill me-2 text-[18px]"></i>Daftar Pengguna
            </h6>
            <button class="btn btn-success p-2 d-flex align-items-center text-nowrap" data-bs-toggle="modal"
                data-bs-target="#modalTambahPengguna">
                <i class="bi bi-plus-lg me-2"></i>Tambah Pengguna
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="dt-responsive table table-striped table-hover w-100 align-middle" id="penggunaTable">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">No</th>
                            <th>Pengguna</th>
                            <th>Kontak</th>
                            <th>Role</th>
                            <th style="width: 140px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penggunas as $user)
                            @php
                                $roleColors = [
                                    'admin' => 'bg-red-600/70 text-white p-1 border rounded',
                                    'petugas' => 'bg-blue-600/70 text-white p-1 border rounded',
                                ];
                                $roleIcons = [
                                    'admin' => 'bi-shield-lock-fill',
                                    'petugas' => 'bi-person-fill',
                                ];
                                $avatarColors = [
                                    'admin' => '#dc3545',
                                    'petugas' => '#0d6efd',
                                ];
                                $displayRoleMap = [
                                    'petugas' => 'Petugas',
                                    'admin' => 'Administrator',
                                ];
                            @endphp
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration}}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3 cursor-default">
                                        <div class="user-avatar" style="background: {{ $avatarColors[$user->role] }}">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                            <small class="text-muted">ID:
                                                #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark mb-1"><i
                                            class="bi bi-envelope text-muted me-2"></i>{{ $user->email }}</div>
                                    @if ($user->last_login_at)
                                        <small class="text-muted"><i
                                                class="bi bi-globe me-2"></i>{{ $user->last_login_ip ?? 'IP Tidak Diketahui' }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-custom {{ $roleColors[$user->role] ?? 'badge-role-petugas' }}">
                                        <i class="{{ $roleIcons[$user->role] ?? 'bi-person-fill' }}"></i>
                                        {{ $displayRoleMap[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-success" onclick="editPengguna({{ json_encode($user) }})" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    @if ($user->id != auth()->id())
                                        <button class="btn btn-sm btn-danger"
                                            onclick="hapusPengguna({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                            data-bs-toggle="tooltip" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahPengguna" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-folder-plus me-2"></i>
                        <span id="modalTitleTambah">Tambah Pengguna Baru</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('pengguna.store') }}" id="formTambahPengguna">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Nama Lengkap</label>
                            <input type="text" name="name" id="penggunaNamaTambah" class="form-control form-control-lg"
                                required placeholder="Masukkan nama lengkap" style="font-size: 14px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Email</label>
                            <input type="email" name="email" id="penggunaEmailTambah" class="form-control form-control-lg"
                                required placeholder="contoh@email.com" style="font-size: 14px;">
                        </div>

                        <div class="mb-3" id="passwordFieldTambah">
                            <label class="form-label fw-semibold text-dark">Password</label>
                            <input type="password" name="password" id="penggunaPasswordTambah"
                                class="form-control form-control-lg" placeholder="Minimal 6 karakter"
                                style="font-size: 14px;">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-dark">Role</label>
                                <select name="role" id="penggunaRoleTambah" class="form-select form-select-lg" required
                                    style="font-size: 14px;">
                                    <option value="petugas">Petugas</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalEditPengguna" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        <span id="modalTitleEdit">Edit Pengguna</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('pengguna.update') }}" id="formEditPengguna">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="penggunaIdEdit">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Nama Lengkap</label>
                            <input type="text" name="name" id="penggunaNamaEdit" class="form-control form-control-lg"
                                required placeholder="Masukkan nama lengkap" style="font-size: 14px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Email</label>
                            <input type="email" name="email" id="penggunaEmailEdit" class="form-control form-control-lg"
                                required placeholder="contoh@email.com" style="font-size: 14px;">
                        </div>

                        <div class="mb-3" id="passwordFieldEdit">
                            <label class="form-label fw-semibold text-dark">Password</label>
                            <input type="password" name="password" id="penggunaPasswordEdit"
                                class="form-control form-control-lg" placeholder="Kosongkan jika tidak ingin mengubah password"
                                style="font-size: 14px;">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-dark">Role</label>
                                <select name="role" id="penggunaRoleEdit" class="form-select form-select-lg" required
                                    style="font-size: 14px;">
                                    <option value="petugas">Petugas</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusPengguna" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-2"></i>Hapus Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('pengguna.destroy') }}" method="POST">
                    @csrf @method('DELETE')
                    <input type="hidden" name="id" id="hapus_id">
                    <div class="modal-body text-center">
                        <p>Apakah Anda yakin ingin menghapus pengguna:</p>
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
        // Inisialisasi DataTables
        $(document).ready(function() {
            $('#penggunaTable').DataTable({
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
                    searchPlaceholder: "Cari pengguna...",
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
        });

        // Setup SweetAlert2 Toast  
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Reset Create Modal
        $('#modalTambahPengguna').on('hidden.bs.modal', function() {
            $('#modalTitleTambah').text('Tambah Pengguna Baru');
            $('#formTambahPengguna')[0].reset();
            $('#penggunaPasswordTambah').val('');
        });

        // Validasi Create Form Pengguna
        $('#formTambahPengguna').on('submit', function(e) {
            const password = $('#penggunaPasswordTambah').val();
            if (!password || password.length < 6) {
                e.preventDefault();
                Toast.fire({ icon: 'error', title: 'Password baru minimal 6 karakter!' });
                return false;
            }
        });

        // Edit Pengguna - populate edit modal (pass user object)
        function editPengguna(data) {
            $('#penggunaIdEdit').val(data.id);
            $('#penggunaNamaEdit').val(data.name || '');
            $('#penggunaEmailEdit').val(data.email || '');
            $('#penggunaRoleEdit').val(data.role || 'petugas');
            new bootstrap.Modal($('#modalEditPengguna')).show();
        }

        // Hapus Pengguna - fill modal
        function hapusPengguna(id, nama) {
            $('#hapus_id').val(id);
            $('#hapus_nama').text(nama);
            new bootstrap.Modal(document.getElementById('modalHapusPengguna')).show();
        }

        // Eksekusi Notifikasi Flash dari Laravel Session ke SweetAlert Toast
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}'
            });
        @endif
    </script>
@endpush
