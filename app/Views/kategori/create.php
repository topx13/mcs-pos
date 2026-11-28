<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Kategori</h3>
    </div>

    <form action="<?= site_url('kategori/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="card-body">

            <div class="mb-3">
                <label for="nama_kategori" class="form-label">
                    Nama Kategori <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    id="nama_kategori"
                    class="form-control"
                    value="<?= old('nama_kategori') ?>"
                    placeholder="Contoh: Aksesoris Komputer"
                    required
                >

                <?php if (session('errors.nama_kategori')): ?>
                    <div class="text-danger small mt-1">
                        <?= esc(session('errors.nama_kategori')) ?>
                    </div>
                <?php endif ?>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    class="form-control"
                    rows="3"
                    placeholder="Keterangan kategori (opsional)"
                ><?= old('deskripsi') ?></textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan
            </button>

            <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
