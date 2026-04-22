<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-shop"></i>
        </div>
        <div>
            <h6>PosOnline</h6>
            <small>Point of Sale v1</small>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-label">Menu Utama</li>
        <li><a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
        <li><a href="{{ route('kasir') }}" class="nav-link"><i class="bi bi-cart-check-fill"></i> Kasir / POS</a></li>
        <li><a href="{{ route('produk') }}" class="nav-link"><i class="bi bi-box-seam-fill"></i> Produk</a></li>
        <li><a href="{{ route('kategori') }}" class="nav-link"><i class="fas fa-boxes"></i> Kategori Barang</a></li>
        <li><a href="{{ route('stok') }}" class="nav-link"><i class="bi bi-archive-fill"></i> Stok Barang</a></li>

        <li class="menu-label">Pelanggan</li>
        <li><a href="{{ route('pelanggan') }}" class="nav-link"><i class="bi bi-people-fill"></i> Data Pelanggan</a>
        </li>

        <li class="menu-label">Laporan</li>
        <li><a href="{{ route('laporan') }}" class="nav-link"><i class="bi bi-graph-up-arrow"></i> Laporan</a></li>
        <li><a href="{{ route('transaksi') }}" class="nav-link"><i class="bi bi-receipt-cutoff me-2"></i> Transaksi</a></li>

        <li class="menu-label">Sistem</li>
        <li><a href="{{ route('pengguna') }}" class="nav-link"><i class="bi bi-person-gear"></i> Pengguna</a></li>
        {{-- <li><a href="{{ route('pengaturan') }}" class="nav-link"><i class="bi bi-gear-fill"></i> Pengaturan</a></li> --}}
        <li><a href="{{ route('barcode') }}" class="nav-link"><i class="bi bi-upc-scan"></i> Cetak Barcode</a></li>
    </ul>

    <div class="sidebar-logout">
        <a href="{{ route('logout') }}"><i class="bi bi-box-arrow-left me-2"></i>Keluar</a>
    </div>
</aside>
