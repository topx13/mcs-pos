<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4>Data Perangkat</h4>
            <p class="text-muted mb-0">
                Daftar perangkat terdaftar di MCS Computer & Security
            </p>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="get" action="<?= site_url('perangkat') ?>" class="mb-3">
                <div class="input-group">
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Cari kode QR, jenis, merek, tipe, atau serial number..."
                        value="<?= esc($keyword) ?>"
                    >
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <?php if ($keyword !== ''): ?>
                        <a href="<?= site_url('perangkat') ?>" class="btn btn-secondary">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Kode Perangkat</th>
                            <th>Jenis</th>
                            <th>Merek</th>
                            <th>Tipe</th>
                            <th>Serial Number</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($perangkat)): ?>
                            <?php $no = 1 + (10 * (service('pager')->getCurrentPage() - 1)); ?>

                            <?php foreach ($perangkat as $item): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= esc($item['kode_perangkat']) ?></strong>
                                    </td>
                                    <td><?= esc($item['jenis_perangkat']) ?></td>
                                    <td><?= esc($item['merek'] ?? '-') ?></td>
                                    <td><?= esc($item['tipe'] ?? '-') ?></td>
                                    <td><?= esc($item['serial_number'] ?? '-') ?></td>
                                    <td>
                                        <a
                                            href="<?= site_url('perangkat/detail/' . $item['id']) ?>"
                                            class="btn btn-sm btn-info"
                                            title="Detail perangkat"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (auth()->user()->can('servis.manage')): ?>
                                            <a
                                                href="<?= site_url('perangkat/edit/' . $item['id']) ?>"
                                                class="btn btn-sm btn-warning"
                                                title="Edit perangkat"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (auth()->user()->can('users.manage')): ?>
                                            <form action="<?= site_url('perangkat/hapus/' . $item['id']) ?>"
                                                method="post" class="d-inline"
                                                onsubmit="return confirm('Hapus data perangkat ini? Riwayat servis tetap tersimpan, tetapi tidak lagi terhubung ke perangkat ini.')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-trash me-1"></i> 
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data perangkat.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                <?= $pager->links() ?>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>