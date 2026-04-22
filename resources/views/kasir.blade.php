@extends('layouts.app')

@section('title', 'Kasir - POS Sumber Rejeki')
@section('page-title', 'Kasir / POS')
@section('page-subtitle', 'Halaman transaksi penjualan')

@section('content')
    <div class="row g-3">

        {{-- KIRI: PRODUK --}}
        <div class="col-lg-7">
            <div class="card card-custom shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="bi bi-grid-fill me-2"></i>Daftar Produk</h6>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="kasirSearch"
                            placeholder="Cari nama, kode, atau scan barcode..." autofocus>
                    </div>

                    <div class="row g-2 overflow-auto" id="kasirProductGrid" style="max-height: 65vh; padding: 2px;">
                        @foreach ($produks as $p)
                            <div class="col-6 col-md-4 col-xl-3 item-produk" data-nama="{{ strtolower($p->nama) }}"
                                data-kode="{{ strtolower($p->kode_produk) }}" data-barcode="{{ strtolower($p->barcode) }}">
                                <div class="kasir-product-card" onclick="addToCart({{ json_encode($p) }})">
                                    <div class="prod-icon text-success"><i class="bi bi-box-seam"></i></div>
                                    <div class="prod-name" title="{{ $p->nama }}">{{ $p->nama }}</div>
                                    <div class="prod-price">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</div>
                                    <div
                                        class="prod-stock {{ $p->stok <= ($p->stok_minimal ?? 5) ? 'text-danger fw-bold' : 'text-muted' }}">
                                        Stok: {{ $p->stok }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: KERANJANG --}}
        <div class="col-lg-5">
            <div class="card-custom" style="position: sticky; top: 70px;">
                <div class="card-head">
                    <h6><i class="bi bi-cart4 me-2"></i>Keranjang <span class="badge bg-success ms-1"
                            id="cartCount">0</span></h6>
                    <button class="period-btn" style="font-size: 11px; color: #dc3545; border-color: #f8d7da;"
                        onclick="clearCart()">
                        <i class="bi bi-trash3 me-1"></i>Hapus Semua
                    </button>
                </div>

                <div class="card-body-custom" id="cartItems" style="min-height: 200px;">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-cart-x" style="font-size: 36px;"></i>
                        <p class="mt-2 mb-0" style="font-size: 13px;">Keranjang kosong</p>
                    </div>
                </div>

                {{-- PELANGGAN & DISKON --}}
                <div style="padding: 0 22px;">
                    <div class="border-top pt-3 mb-3">

                        {{-- Pilih Pelanggan (Menggunakan Select) --}}
                        <label class="form-label" style="font-size: 12px; font-weight: 600;">
                            <i class="bi bi-person-fill me-1"></i>Pelanggan
                        </label>
                        <select class="form-select" id="customerSelect" onchange="handleCustomerSelect(this)">
                            <option value="">-- Pelanggan Umum --</option>
                            @foreach ($pelanggans as $pel)
                                <option value="{{ $pel->id }}" data-nama="{{ $pel->nama }}"
                                    data-phone="{{ $pel->phone ?? '-' }}">
                                    {{ $pel->nama }} {{ $pel->phone ? '(' . $pel->phone . ')' : '' }}
                                </option>
                            @endforeach
                        </select>

                        <div id="customerInfo" class="customer-info d-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold" id="customerNama"></div>
                                    <div class="small text-muted" id="customerDetail"></div>
                                </div>
                                <span class="badge-status" id="customerBadge"></span>
                            </div>
                        </div>

                        {{-- Diskon --}}
                        <div class="row g-2 mt-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Diskon %</label>
                                <input type="number" class="form-control" id="diskonPersen" placeholder="0" min="0"
                                    max="100" value="0" oninput="hitungTotal()">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Diskon Rp</label>
                                <input type="number" class="form-control" id="diskonNominal" placeholder="0" min="0"
                                    value="0" oninput="hitungTotal()">
                            </div>
                        </div>
                        
                        <div class="mt-2">
                            <label class="form-label small fw-bold">Metode Pembayaran</label>
                            <select class="form-select" id="metodePembayaran">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">Qris</option>
                            </select>
                        </div>
                    </div>

                    {{-- TOTAL & BAYAR --}}
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal:</span>
                            <span id="subtotalText">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" id="diskonRow" style="display: none;">
                            <span class="text-danger">Diskon:</span>
                            <span class="text-danger fw-bold" id="diskonText">- Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total:</span>
                            <strong class="text-success fs-4" id="cartTotal">Rp 0</strong>
                        </div>

                        <div class="mb-2">
                            <input type="number" class="form-control" id="kasirBayar" placeholder="Jumlah bayar..."
                                oninput="hitungKembalian()">
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Kembalian:</span>
                            <strong id="kasirKembalian">Rp 0</strong>
                        </div>

                        <button class="btn btn-success w-100 py-2 fw-bold" onclick="prosesBayar()">
                            <i class="bi bi-check-circle me-2"></i>Proses Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .kasir-product-card {
            background: #fff;
            border: 1px solid #e0e3e8;
            border-radius: 10px;
            padding: 12px 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 8px;
        }

        .kasir-product-card:hover {
            border-color: #10b981;
            background: #f8fffe;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .kasir-product-card .prod-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .kasir-product-card .prod-name {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .kasir-product-card .prod-price {
            font-size: 13px;
            font-weight: 700;
            color: #10b981;
        }

        .kasir-product-card .prod-stock {
            font-size: 10px;
            margin-top: 4px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f2f5;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: #f0f2f5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .cart-qty-btn:hover {
            background: #10b981;
            color: #fff;
        }

        .customer-info {
            background: #f0f2f5;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 8px;
        }

        .badge-aktif {
            color: #0d6efd;
        }

        .badge-nonaktif {
            color: #6c757d;
        }

        .alert-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #fff;
            border-left: 4px solid #198754;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            animation: slideIn 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        let cart = [];
        let selectedCustomer = null;
        let searchTimeout;

        // Nonaktifkan input diskon saat awal (default: Pelanggan Umum)
        $(function() {
            $('#diskonPersen, #diskonNominal').prop('disabled', true);
        });

        // ── CARI PRODUK ──
        $('#kasirSearch').on('input', function() {
            clearTimeout(searchTimeout);
            const query = $(this).val();

            searchTimeout = setTimeout(() => {
                if (query.length < 2) {
                    $('#kasirProductGrid').html(`
                        <div class="col-12 text-center text-muted py-4">
                            <i class="bi bi-upc-scan" style="font-size: 36px;"></i>
                            <p class="mt-2 mb-0">Ketik minimal 2 karakter untuk mencari produk</p>
                        </div>
                    `);
                    return;
                }

                $.get(`{{ route('kasir.cari') }}?q=${encodeURIComponent(query)}`, (data) => {
                    let html = '';
                    if (data.length === 0) {
                        html =
                            '<div class="col-12 text-center text-muted py-3">Produk tidak ditemukan</div>';
                    } else {
                        $.each(data, (i, p) => {
                            const stokColor = p.stok <= (p.stok_minimal || 5) ? '#dc3545' :
                                '#888';
                            html += `
                            <div class="col-6 col-md-4 col-xl-3">
                                <div class="kasir-product-card" onclick="addToCart(${p.id})">
                                    <div class="prod-icon"><i class="bi bi-box-seam"></i></div>
                                    <div class="prod-name" title="${p.nama}">${p.nama}</div>
                                    <div class="prod-price">Rp ${Number(p.harga_jual).toLocaleString('id-ID')}</div>
                                    <div class="prod-stock" style="color: ${stokColor};">Stok: ${p.stok}</div>
                                </div>
                            </div>`;
                        });
                    }
                    $('#kasirProductGrid').html(html);
                }).fail(() => {
                    $('#kasirProductGrid').html(
                        '<div class="col-12 text-center text-danger py-3">Gagal memuat data</div>'
                    );
                });
            }, 300);
        });

        // ── KERANJANG ──
        function addToCart(product) {
            // Jika yang dikirim ID dari hasil pencarian ajax (angka), kita fetch datanya 
            if (typeof product === 'number') {
                $.get(`{{ route('kasir.cari') }}?q=`, (products) => {
                    const p = products.find(i => i.id === product);
                    if (p) processAddToCart(p.id, p.nama, p.harga_jual, p.stok);
                });
            } else {
                // Jika dari grid langsung kirim objek product (json)
                processAddToCart(product.id, product.nama, product.harga_jual, product.stok);
            }
        }

        function processAddToCart(id, nama, harga, maxStok) {
            const existing = cart.find(item => item.product_id === id);

            if (existing) {
                if (existing.qty < maxStok) {
                    existing.qty++;
                    renderCart();
                } else {
                    showToast('Stok tidak mencukupi!', true);
                }
                return;
            }

            cart.push({
                product_id: id,
                nama: nama,
                harga: harga,
                qty: 1,
                maxStok: maxStok
            });
            renderCart();
        }

        function renderCart() {
            if (cart.length === 0) {
                $('#cartItems').html(`
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-cart-x" style="font-size: 36px;"></i>
                        <p class="mt-2 mb-0">Keranjang kosong</p>
                    </div>
                `);
                $('#cartCount').text('0');
                $('#subtotalText').text('Rp 0');
                $('#cartTotal').text('Rp 0');
                $('#diskonRow').hide();
                hitungKembalian();
                return;
            }

            let totalQty = 0;
            let subtotal = 0;
            let html = '';

            $.each(cart, (i, item) => {
                totalQty += item.qty;
                subtotal += item.harga * item.qty;

                html += `
                    <div class="cart-item">
                        <div style="flex: 1;">
                            <div class="fw-bold" style="font-size: 13px;">${item.nama}</div>
                            <div class="text-muted" style="font-size: 12px;">Rp ${Number(item.harga).toLocaleString('id-ID')}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="cart-qty-btn" onclick="changeQty(${i}, -1)">−</span>
                            <span style="min-width: 30px; text-align: center; font-weight: 600;">${item.qty}</span>
                            <span class="cart-qty-btn" onclick="changeQty(${i}, 1)">+</span>
                            <span style="min-width: 85px; text-align: right; font-weight: 600;">Rp ${Number(item.harga * item.qty).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `;
            });

            $('#cartCount').text(totalQty);
            $('#cartItems').html(html);
            $('#subtotalText').text(`Rp ${Number(subtotal).toLocaleString('id-ID')}`);
            hitungTotal();
        }

        function changeQty(index, delta) {
            const newQty = cart[index].qty + delta;
            if (newQty <= 0) {
                cart.splice(index, 1);
            } else if (newQty > cart[index].maxStok) {
                showToast('Stok maksimal tercapai!', true);
                return;
            } else {
                cart[index].qty = newQty;
            }
            renderCart();
        }

        function clearCart() {
            Swal.fire({
                title: "Kamu yakin ingin mengosongkan keranjang?",
                showCancelButton: true,
                icon: "warning",
                confirmButtonText: "Hapus",
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = [];
                    renderCart();
                    Swal.mixin({
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.onmouseenter = Swal.stopTimer;
                            toast.onmouseleave = Swal.resumeTimer;
                        }
                    }).fire({
                        icon: "success",
                        title: "Keranjang berhasil dikosongkan!"
                    });
                }
            });
        }

        // ── DISKON & TOTAL ──
        function hitungTotal() {
            const subtotal = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            // Jika belum memilih pelanggan (umum), diskon tidak berlaku
            let diskonPersen = 0;
            let diskonNominal = 0;
            if (selectedCustomer) {
                diskonPersen = parseFloat($('#diskonPersen').val()) || 0;
                diskonNominal = parseFloat($('#diskonNominal').val()) || 0;
            } else {
                // pastikan nilai input kembali ke 0 saat tidak ada pelanggan
                $('#diskonPersen').val(0);
                $('#diskonNominal').val(0);
            }

            const potonganPersen = (subtotal * diskonPersen) / 100;
            const totalDiskon = potonganPersen + diskonNominal;
            const totalAkhir = Math.max(0, subtotal - totalDiskon);

            if (totalDiskon > 0) {
                $('#diskonRow').show();
                $('#diskonText').text(`- Rp ${Math.round(totalDiskon).toLocaleString('id-ID')}`);
            } else {
                $('#diskonRow').hide();
            }

            $('#cartTotal').text(`Rp ${Math.round(totalAkhir).toLocaleString('id-ID')}`);
            hitungKembalian();
        }

        function hitungKembalian() {
            const total = parseInt($('#cartTotal').text().replace(/[^0-9]/g, '')) || 0;
            const bayar = parseInt($('#kasirBayar').val()) || 0;
            const kembalian = bayar - total;

            const $kembalian = $('#kasirKembalian');
            $kembalian.text(`Rp ${Math.max(0, kembalian).toLocaleString('id-ID')}`);
            $kembalian.css('color', kembalian < 0 ? '#dc3545' : '#198754');
        }

        // ── PELANGGAN (Dari SELECT) ──
        function handleCustomerSelect(select) {
            const selectedOption = select.options[select.selectedIndex];

            // Jika memilih "Pelanggan Umum" (Kosong)
            if (!selectedOption.value) {
                clearCustomer();
                return;
            }

            // Ambil data atribut dari option (sesuai fields yang tersedia)
            const id = selectedOption.value;
            const nama = selectedOption.getAttribute('data-nama');
            const phone = selectedOption.getAttribute('data-phone');

            selectCustomer(id, nama, phone);
        }

        function selectCustomer(id, nama, phone) {
            selectedCustomer = id;
            $('#customerInfo').removeClass('d-none');
            $('#customerNama').text(nama);
            $('#customerDetail').text(phone || '-');

            // Tampilkan badge sederhana (tidak ada flag member di data saat ini)
            $('#customerBadge')
                .html('Pelanggan')
                .removeClass('badge-nonaktif')
                .addClass('badge-aktif');

            // Aktifkan input diskon ketika pelanggan dipilih
            $('#diskonPersen, #diskonNominal').prop('disabled', false);
        }

        function clearCustomer() {
            selectedCustomer = null;
            $('#customerSelect').val('');
            $('#customerInfo').addClass('d-none');

            // Nonaktifkan dan reset diskon saat pelanggan dihapus / umum
            $('#diskonPersen, #diskonNominal').prop('disabled', true).val(0);
            $('#diskonRow').hide();
            hitungTotal();
        }

        // ── PROSES PEMBAYARAN ──
        function prosesBayar() {
            if (cart.length === 0) {
                Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                }).fire({
                    icon: "warning",
                    title: "Keranjang masih kosong!"
                });
                return;
            }

            const total = parseInt($('#cartTotal').text().replace(/[^0-9]/g, '')) || 0;
            const bayar = parseInt($('#kasirBayar').val()) || 0;

            if (bayar < total) {
                Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                }).fire({
                    icon: "warning",
                    title: "Jumlah uang bayar kurang!"
                });
                return;
            }

            const items = cart.map(item => ({
                id: item.product_id,
                qty: item.qty,
                harga: item.harga
            }));

            $.ajax({
                url: '{{ route('kasir.bayar') }}',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    customer_id: selectedCustomer,
                    items: items,
                    // Kirim diskon hanya jika pelanggan dipilih
                    diskon_persen: selectedCustomer ? (parseFloat($('#diskonPersen').val()) || 0) : 0,
                    diskon_nominal: selectedCustomer ? (parseFloat($('#diskonNominal').val()) || 0) : 0,
                    metode_bayar: $('#metodePembayaran').val() || 'tunai',
                    bayar: bayar,
                }),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: (res) => {
                    Swal.mixin({
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.onmouseenter = Swal.stopTimer;
                            toast.onmouseleave = Swal.resumeTimer;
                        }
                    }).fire({
                        icon: "success",
                        title: `Transaksi ${res.kode} berhasil! Kembalian: Rp ${Number(res.kembalian).toLocaleString('id-ID')}`
                    });

                    // Reset form
                    cart = [];
                    clearCustomer();
                    $('#kasirBayar').val('');
                    $('#diskonPersen').val(0);
                    $('#diskonNominal').val(0);
                    $('#metodePembayaran').val('tunai');

                    renderCart();
                    $('#kasirSearch').val('').focus();
                    $('#kasirProductGrid').html(`
                        <div class="col-12 text-center text-muted py-4">
                            <i class="bi bi-upc-scan" style="font-size: 36px;"></i>
                            <p class="mt-2 mb-0">Ketik minimal 2 karakter untuk mencari produk</p>
                        </div>
                    `);
                },
                error: (xhr) => {
                    const error = xhr.responseJSON;
                    showToast(error.pesan || 'Terjadi kesalahan saat memproses transaksi', true);
                }
            });
        }

        // ── HELPER ──
        function showToast(message, isError = false) {
            const toast = $(`
                <div class="alert-toast" style="border-left-color: ${isError ? '#dc3545' : '#198754'}">
                    <i class="bi bi-${isError ? 'exclamation-circle' : 'check-circle'}-fill me-2" style="color: ${isError ? '#dc3545' : '#198754'}"></i>
                    ${message}
                </div>
            `);

            $('body').append(toast);
            setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
        }
    </script>
@endpush
