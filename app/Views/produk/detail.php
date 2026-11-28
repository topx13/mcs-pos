<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card card-info card-outline">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-box-seam me-2"></i>Detail Produk
        </h3>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Kode Produk</th>
                        <td><?= esc($produk['kode_produk']) ?></td>
                    </tr>
                    <tr>
                        <th>Barcode</th>
                        <td><?= esc($produk['barcode'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th>Nama Produk</th>
                        <td><?= esc($produk['nama_produk']) ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?= esc($produk['nama_kategori']) ?></td>
                    </tr>
                    <tr>
                        <th>Merek</th>
                        <td><?= esc($produk['nama_merek'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th>Satuan</th>
                        <td><?= esc($produk['satuan']) ?></td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Harga Beli</th>
                        <td>
                            Rp <?= number_format((float) $produk['harga_beli'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Harga Jual</th>
                        <td>
                            Rp <?= number_format((float) $produk['harga_jual'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td><?= esc($produk['stok']) ?> <?= esc($produk['satuan']) ?></td>
                    </tr>
                    <tr>
                        <th>Stok Minimum</th>
                        <td><?= esc($produk['stok_minimum']) ?> <?= esc($produk['satuan']) ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php if ($produk['status'] === 'aktif'): ?>
                                <span class="badge text-bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            <?php endif ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td><?= esc($produk['created_at'] ?: '-') ?></td>
                    </tr>
                </table>
            </div>

            <div class="col-12 mt-3">
                <label class="form-label fw-bold">Deskripsi Produk</label>
                <div class="border rounded p-3">
                    <?= nl2br(esc($produk['deskripsi'] ?: 'Tidak ada deskripsi.')) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>

        <?php if (auth()->user()->can('produk.manage')): ?>
            <a href="<?= site_url('produk/edit/' . $produk['id']) ?>"
               class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i>Edit Produk
            </a>
        <?php endif ?>
    </div>
</div>

<?= $this->endSection() ?>
