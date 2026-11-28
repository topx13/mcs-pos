<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="bi bi-bookmark-star me-2"></i>Manajemen Merek
        </h3>

        <a href="<?= site_url('merek/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Merek
        </a>
    </div>

    <div class="card-body">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif ?>

        <form action="<?= site_url('merek') ?>" method="get" class="mb-3">
            <div class="row">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari nama atau deskripsi merek..."
                            value="<?= esc($keyword ?? '') ?>"
                        >

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>

                        <?php if (! empty($keyword)): ?>
                            <a href="<?= site_url('merek') ?>" class="btn btn-secondary">
                                Reset
                            </a>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Merek</th>
                        <th>Deskripsi</th>
                        <th width="110">Status</th>
                        <th width="90" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (! empty($merek)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($merek as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['nama_merek']) ?></td>
                                <td><?= esc($item['deskripsi'] ?: '-') ?></td>
                                <td>
                                    <?php if ($item['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="<?= site_url('merek/edit/' . $item['id']) ?>"
                                        class="btn btn-warning btn-sm"
                                        title="Edit Merek">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <?php if ($item['status'] === 'aktif'): ?>
                                            <form action="<?= site_url('merek/nonaktifkan/' . $item['id']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Yakin ingin menonaktifkan merek ini?')">
                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-danger btn-sm" title="Nonaktifkan">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form action="<?= site_url('merek/aktifkan/' . $item['id']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Aktifkan kembali merek ini?')">
                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-success btn-sm" title="Aktifkan">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        <?php endif ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Data merek belum tersedia.
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
