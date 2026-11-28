
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-3">

    <div class="col-lg-3 col-md-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>Rp 0</h3>
                <p>Penjualan Hari Ini</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>0</h3>
                <p>Total Produk</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>0</h3>
                <p>Stok Menipis</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3>0</h3>
                <p>Total Pelanggan</p>
            </div>
            <div class="small-box-icon">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            Selamat Datang di MCS POS
        </h3>
    </div>

    <div class="card-body">
        <h5>MCS Computer & Security</h5>
        <p>
            Sistem Point of Sale untuk pengelolaan
            penjualan, stok, pembelian, dan pelanggan.
        </p>
        <p class="text-muted mb-0">
            Dashboard awal berhasil ditampilkan.
        </p>
    </div>
</div>

<?= $this->endSection() ?>
