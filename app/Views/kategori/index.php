<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="bi bi-tags me-2"></i>Manajemen Kategori
        </h3>

        <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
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

        <form action="<?= site_url('kategori') ?>" method="get" class="mb-3">
            <div class="row">
                <div class="col-md-5">
                    <div class="input-group">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari nama atau deskripsi kategori..."
                            value="<?= esc($keyword ?? '') ?>"
                        >

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>

                        <?php if (! empty($keyword)): ?>
                            <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">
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
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="100" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (! empty($kategori)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($kategori as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['nama_kategori']) ?></td>
                                <td><?= esc($item['deskripsi'] ?: '-') ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= site_url('kategori/edit/' . $item['id']) ?>"
                                        class="btn btn-warning btn-sm"
                                        title="Edit Kategori">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="<?= site_url('kategori/delete/' . $item['id']) ?>"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori <?= esc($item['nama_kategori'], 'js') ?>?')">
                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Data kategori tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
