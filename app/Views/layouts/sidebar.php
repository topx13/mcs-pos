
<aside class="app-sidebar bg-dark shadow"
       data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="<?= site_url('admin') ?>"
           class="brand-link">

            <img src="<?= base_url('assets/images/logo-mcs.webp') ?>"
                 alt="MCS Computer & Security"
                 style="height: 38px; width: auto; max-width: 210px; object-fit: contain;">

        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="<?= site_url('admin') ?>"
                       class="nav-link active">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">
                    MANAJEMEN SERVIS
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('servis') ?>" class="nav-link">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard Servis</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('servis/create') ?>" class="nav-link">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Terima Servis</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('perangkat') ?>" class="nav-link">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Data Perangkat</p>
                    </a>    
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('perangkat/cetak-qr-unit') ?>" class="nav-link">
                        <i class="nav-icon bi bi-qr-code"></i>
                        <p>Cetak QR Code Unit</p>
                    </a>
                </li>
                <li class="nav-header">
                    MASTER DATA
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('produk') ?>" class="nav-link">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('kategori') ?>" class="nav-link">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="<?= site_url('merek') ?>" class="nav-link">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Merek</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="#"
                       class="nav-link">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#"
                       class="nav-link">
                        <i class="nav-icon bi bi-truck"></i>
                        <p>Supplier</p>
                    </a>
                </li>

                <li class="nav-header">
                    TRANSAKSI
                </li>

                <li class="nav-item">
                    <a href="#"
                       class="nav-link">
                        <i class="nav-icon bi bi-cart3"></i>
                        <p>Kasir / POS</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#"
                       class="nav-link">
                        <i class="nav-icon bi bi-bag-check"></i>
                        <p>Pembelian</p>
                    </a>
                </li>

                <li class="nav-header">
                    LAPORAN
                </li>

                <li class="nav-item">
                    <a href="#"
                       class="nav-link">
                        <i class="nav-icon bi bi-graph-up"></i>
                        <p>Laporan Penjualan</p>
                    </a>
                </li>

                <li class="nav-header">
                    PENGATURAN
                </li>

                <?php if (auth()->user()->can('users.manage')): ?>
                <li class="nav-item">
                    <a href="<?= site_url('users') ?>"
                    class="nav-link">
                        <i class="nav-icon bi bi-person-gear"></i>
                        <p>Manajemen Pengguna</p>
                    </a>
                </li>
                <?php endif; ?>
                <?php if (auth()->user()->can('users.manage')): ?>
                <li class="nav-item">
                    <a href="<?= site_url('activity-log') ?>" class="nav-link">
                        <i class="nav-icon bi bi-clock-history"></i>
                        <p>Riwayat Aktivitas</p>
                    </a>
                </li>
                <?php endif; ?>

            </ul>

        </nav>
    </div>
</aside>
