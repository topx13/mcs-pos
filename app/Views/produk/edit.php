<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card card-warning card-outline">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-pencil-square me-2"></i>Edit Produk
        </h3>
    </div>

    <form action="<?= site_url('produk/update/' . $produk['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="card-body">

            <?php if (session()->has('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Produk *</label>
                    <input type="text" name="kode_produk" class="form-control"
                        value="<?= esc(old('kode_produk', $produk['kode_produk'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" class="form-control"
                        value="<?= esc(old('barcode', $produk['barcode'] ?? '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="nama_produk" class="form-control"
                        value="<?= esc(old('nama_produk', $produk['nama_produk'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori *</label>
                    <div class="input-group">
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $kat): ?>
                                <option value="<?= $kat['id'] ?>"
                                    <?= old('kategori_id', $produk['kategori_id']) == $kat['id'] ? 'selected' : '' ?>>
                                    <?= esc($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <a href="<?= site_url('kategori/create') ?>"
                            target="_blank" class="btn btn-outline-primary"
                            title="Tambah Kategori">
                            <i class="bi bi-plus-lg"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="merek_id" class="form-label">Merek</label>
                    <div class="input-group">
                        <select name="merek_id" id="merek_id" class="form-select">
                            <option value="">-- Pilih Merek --</option>
                            <?php foreach ($merek as $item): ?>
                                <option value="<?= $item['id']; ?>"
                                    <?= old('merek_id', $produk['merek_id'] ?? '') == $item['id'] ? 'selected' : ''; ?>>
                                    <?= esc($item['nama_merek']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <a href="<?= site_url('merek/create') ?>"
                            target="_blank" class="btn btn-outline-primary"
                            title="Tambah Merek">
                            <i class="bi bi-plus-lg"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <input type="text" name="satuan" class="form-control"
                        value="<?= esc(old('satuan', $produk['satuan'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="harga_beli" class="form-control"
                        min="0" step="0.01"
                        value="<?= esc(old('harga_beli', $produk['harga_beli'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="harga_jual" class="form-control"
                        min="0" step="0.01"
                        value="<?= esc(old('harga_jual', $produk['harga_jual'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stok" class="form-control"
                        min="0"
                        value="<?= esc(old('stok', $produk['stok'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Minimum *</label>
                    <input type="number" name="stok_minimum" class="form-control"
                        min="0"
                        value="<?= esc(old('stok_minimum', $produk['stok_minimum'])) ?>" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3"><?= esc(old('deskripsi', $produk['deskripsi'] ?? '')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>

            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save me-1"></i>Update Produk
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
