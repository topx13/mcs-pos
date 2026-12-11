<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .status-card {
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .status-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.18) !important;
    }
</style>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Manajemen Servis</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Manajemen Servis
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistik Status Servis -->
        <div class="row mb-3">

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Diterima') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-secondary h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Diterima' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Diterima</h6>
                            <h3><?= $statistik['Diterima'] ?? 0 ?></h3>
                            <i class="bi bi-inbox float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Diterima'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Pemeriksaan') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-info h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Pemeriksaan' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Pemeriksaan</h6>
                            <h3><?= $statistik['Pemeriksaan'] ?? 0 ?></h3>
                            <i class="bi bi-search float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Pemeriksaan'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Menunggu Persetujuan') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-warning h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Menunggu Persetujuan' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Menunggu Persetujuan</h6>
                            <h3><?= $statistik['Menunggu Persetujuan'] ?? 0 ?></h3>
                            <i class="bi bi-hourglass-split float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Menunggu Persetujuan'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Dalam Pengerjaan') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-primary h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Dalam Pengerjaan' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Dalam Pengerjaan</h6>
                            <h3><?= $statistik['Dalam Pengerjaan'] ?? 0 ?></h3>
                            <i class="bi bi-tools float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Dalam Pengerjaan'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Selesai') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-success h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Selesai' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Selesai</h6>
                            <h3><?= $statistik['Selesai'] ?? 0 ?></h3>
                            <i class="bi bi-check-circle float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Selesai'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Diambil') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-dark h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Diambil' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Sudah Diambil</h6>
                            <h3><?= $statistik['Diambil'] ?? 0 ?></h3>
                            <i class="bi bi-box-seam float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Diambil'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <a href="<?= site_url('servis') . '?status=' . rawurlencode('Batal') ?>"
                   class="text-decoration-none d-block h-100">
                    <div class="card text-bg-danger h-100 shadow-sm status-card <?= ($statusFilter ?? '') === 'Batal' ? 'border border-3 border-light' : '' ?>">
                        <div class="card-body">
                            <h6>Batal</h6>
                            <h3><?= $statistik['Batal'] ?? 0 ?></h3>
                            <i class="bi bi-x-circle float-end fs-2"></i>
                            <?php if (($statusFilter ?? '') === 'Batal'): ?>
                                <small><i class="bi bi-funnel-fill me-1"></i>Filter aktif</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <!-- Tabel Servis -->
        <div class="card">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0">
                        <i class="bi bi-wrench-adjustable me-1"></i>
                        Daftar Transaksi Servis
                    </h3>
                </div>
            </div>

            <div class="card-body">

                <?php if (!empty($statusFilter) || ($keyword ?? '') !== ''): ?>
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="status">
                        <i class="bi bi-check-circle fs-5"></i>
                        <div>
                            <strong>Filter transaksi servis aktif.</strong>
                            <span class="ms-1">Menampilkan data</span>
                            <?php if (!empty($statusFilter)): ?>
                                dengan status <strong><?= esc($statusFilter === 'Diambil' ? 'Sudah Diambil' : $statusFilter) ?></strong>
                            <?php endif; ?>
                            <?php if (($keyword ?? '') !== ''): ?>
                                <?= !empty($statusFilter) ? 'dan ' : 'dengan ' ?>kata kunci <strong>&ldquo;<?= esc($keyword) ?>&rdquo;</strong>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <!-- Pencarian -->
            <form method="get" action="<?= site_url('servis') ?>" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Cari nomor servis, pelanggan, perangkat..."
                            value="<?= esc($keyword) ?>"
                        >
                        <?php if (!empty($statusFilter)): ?>
                            <input type="hidden" name="status" value="<?= esc($statusFilter) ?>">
                        <?php endif; ?>
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="<?= site_url('servis') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>

                        <a href="<?= site_url('servis/create') ?>" class="btn btn-success">
                            <i class="bi bi-plus-circle me-1"></i> Terima Servis
                        </a>
                    </div>
                </div>
            </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No. Servis</th>
                                <th>Kode Perangkat</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Status Pembayaran</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($servis)): ?>
                                <?php foreach ($servis as $row): ?>

                                    <?php
                                    $statusClass = [
                                        'Diterima'              => 'secondary',
                                        'Pemeriksaan'           => 'info',
                                        'Menunggu Persetujuan'  => 'warning',
                                        'Dalam Pengerjaan'      => 'primary',
                                        'Selesai'               => 'success',
                                        'Diambil'               => 'dark',
                                        'Batal'                 => 'danger',
                                    ];

                                    $badge = $statusClass[$row['status']] ?? 'secondary';
                                    $paymentStatusClass = [
                                        'Belum Bayar'     => 'secondary',
                                        'Belum Lunas'     => 'warning',
                                        'Lunas'           => 'success',
                                        'Hutang'          => 'danger',
                                        'Kelebihan Bayar' => 'info',
                                    ];
                                    $paymentBadge = $paymentStatusClass[$row['status_pembayaran']] ?? 'secondary';
                                    ?>

                                    <tr>
                                        <td>
                                            <strong>
                                                <?= esc($row['no_servis']) ?>
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                <?= !empty($row['tanggal_masuk'])
                                                    ? date('d/m/Y H:i', strtotime($row['tanggal_masuk']))
                                                    : '-' ?>
                                            </small>
                                        </td>
                                        <td><strong><?= esc($row['kode_perangkat'] ?? '-') ?></strong></td>

                                        <td>
                                            <?= esc($row['nama_pelanggan'] ?? '-') ?>
                                            <br>
                                            <small class="text-muted">
                                                <?= esc($row['no_hp'] ?? '-') ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?= esc($row['jenis_perangkat']) ?>
                                            <br>
                                            <small class="text-muted">
                                                <?= esc(trim(($row['merek'] ?? '') . ' ' . ($row['tipe'] ?? '')) ?: '-') ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= esc($row['keluhan']) ?>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-<?= $badge ?>">
                                                <?= esc($row['status']) ?>
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                <?= !empty($row['tanggal_status'])
                                                    ? date('d/m/Y H:i', strtotime($row['tanggal_status']))
                                                    : '-' ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-<?= $paymentBadge ?>">
                                                <?= esc($row['status_pembayaran']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?= site_url('servis/detail/' . $row['id']) ?>"
                                                class="btn btn-info btn-sm"
                                                title="Detail Servis">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <?php if (auth()->user()->can('users.manage')): ?>
                                                <form action="<?= site_url('servis/hapus/' . $row['id']) ?>"
                                                    method="post" class="d-inline"
                                                    onsubmit="return confirm('Hapus data servis ini beserta pembayaran dan seluruh riwayat terkait? Spare part akan dikembalikan ke stok kecuali servis berstatus Diambil.')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash me-1"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                
                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="bi bi-inbox fs-2 text-muted"></i>
                                        <p class="mb-0 mt-2">
                                            <?= ($keyword !== '' || !empty($statusFilter))
                                                ? 'Tidak ada transaksi servis yang sesuai dengan filter.'
                                                : 'Belum ada data servis.' ?>
                                        </p>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    <?= $pager->only(['q', 'status'])->links('default', 'bootstrap_full') ?>
                </div>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
