<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="bi bi-box-seam me-2"></i>
            Daftar Produk
        </h3>

        <?php if (auth()->user()->can('produk.manage')): ?>
            <a href="<?= site_url('produk/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Produk
            </a>
        <?php endif ?>
    </div>

    <div class="card-body">

        <!-- Statistik Produk -->
        <div class="row mb-3">

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?= number_format($statistik['total_produk'] ?? 0) ?></h3>
                        <p>Total Produk</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?= number_format($statistik['produk_aktif'] ?? 0) ?></h3>
                        <p>Produk Aktif</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?= number_format($statistik['stok_menipis'] ?? 0) ?></h3>
                        <p>Stok Menipis</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3><?= number_format($statistik['stok_habis'] ?? 0) ?></h3>
                        <p>Stok Habis</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>

        </div>

        <form action="<?= site_url('produk') ?>" method="get" class="mb-3">
            <div class="row g-2">

                <!-- Pencarian -->
                <div class="col-md-5">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari kode, barcode, nama, merek..."
                        value="<?= esc($keyword ?? '') ?>"
                    >
                </div>

                <!-- Filter Kategori -->
                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>"
                                <?= ($kategoriId ?? '') == $kat['id'] ? 'selected' : '' ?>>
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <!-- Filter Status -->
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif"
                            <?= ($status ?? '') === 'aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>
                        <option value="nonaktif"
                            <?= ($status ?? '') === 'nonaktif' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <!-- Tombol -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>

                    <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>


        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif ?>        
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Produk</th>
                        <th>Barcode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Merek</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (! empty($produk)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($produk as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['kode_produk']) ?></td>
                                <td><?= esc($item['barcode'] ?? '-') ?></td>
                                <td><?= esc($item['nama_produk']) ?></td>
                                <td><?= esc($item['nama_kategori']) ?></td>
                                <td><?= esc($item['merek'] ?? '-') ?></td>
                                <td class="text-end">
                                    Rp <?= number_format((float) $item['harga_beli'], 0, ',', '.') ?>
                                </td>
                                <td class="text-end">
                                    Rp <?= number_format((float) $item['harga_jual'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <?php if ((int) $item['stok'] <= 0): ?>
                                        <span class="badge text-bg-danger">Habis</span>
                                    <?php elseif ((int) $item['stok'] <= (int) $item['stok_minimum']): ?>
                                        <span class="badge text-bg-warning">
                                            <?= esc($item['stok']) ?> (Menipis)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge text-bg-success">
                                            <?= esc($item['stok']) ?>
                                        </span>
                                    <?php endif ?>
                                </td>                                <td>
                                    <?php if ($item['status'] === 'aktif'): ?>
                                        <span class="badge text-bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                    <?php endif ?>
                                </td>

                                <td>
                                    <a href="<?= site_url('produk/detail/' . $item['id']) ?>"
                                    class="btn btn-info btn-sm"
                                    title="Detail Produk">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <?php if (auth()->user()->can('produk.manage')): ?>
                                        <a href="<?= site_url('produk/edit/' . $item['id']) ?>"
                                        class="btn btn-warning btn-sm"
                                        title="Edit Produk">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    <?php endif ?>

                                    <?php if ($item['status'] === 'aktif' && auth()->user()->can('produk.manage')): ?>
                                        <form action="<?= site_url('produk/nonaktifkan/' . $item['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan produk ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn btn-danger btn-sm" title="Nonaktifkan Produk">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    <?php endif ?>

                                    <?php if ($item['status'] === 'nonaktif' && auth()->user()->can('produk.manage')): ?>
                                        <form action="<?= site_url('produk/aktifkan/' . $item['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            onsubmit="return confirm('Aktifkan kembali produk ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn btn-success btn-sm" title="Aktifkan Produk">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                    <?php endif ?>

                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                Belum ada data produk.
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <?= $pager->only(['keyword'])->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
