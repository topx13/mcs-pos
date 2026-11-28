<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-plus-circle me-2"></i>Form Tambah Produk
        </h3>
    </div>

    <form action="<?= site_url('produk/store') ?>" method="post">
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
                    <input type="text" name="kode_produk"
                        class="form-control"
                        value="<?= old('kode_produk') ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode"
                        class="form-control"
                        value="<?= old('barcode') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="nama_produk"
                        class="form-control"
                        value="<?= old('nama_produk') ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori *</label>
                    <div class="input-group">
                        <select name="kategori_id" id="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $kat): ?>
                                <option value="<?= $kat['id'] ?>"
                                    <?= old('kategori_id') == $kat['id'] ? 'selected' : '' ?>>
                                    <?= esc($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <button type="button"
                            class="btn btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalKategori"
                            title="Tambah Kategori">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="merek_id" class="form-label">Merek</label>
                    <div class="input-group">
                        <select name="merek_id" id="merek_id" class="form-select">
                            <option value="">-- Pilih Merek --</option>
                            <?php foreach ($merek as $item): ?>
                                <option value="<?= $item['id']; ?>"
                                    <?= old('merek_id') == $item['id'] ? 'selected' : ''; ?>>
                                    <?= esc($item['nama_merek']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button"
                            class="btn btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalMerek"
                            title="Tambah Merek">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <input type="text" name="satuan"
                        class="form-control"
                        value="<?= old('satuan', 'pcs') ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Beli *</label>
                    <input type="number" name="harga_beli"
                        class="form-control"
                        min="0" step="0.01"
                        value="<?= old('harga_beli', 0) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual *</label>
                    <input type="number" name="harga_jual"
                        class="form-control"
                        min="0" step="0.01"
                        value="<?= old('harga_jual', 0) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Awal *</label>
                    <input type="number" name="stok"
                        class="form-control"
                        min="0"
                        value="<?= old('stok', 0) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Minimum *</label>
                    <input type="number" name="stok_minimum"
                        class="form-control"
                        min="0"
                        value="<?= old('stok_minimum', 0) ?>" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3"><?= esc(old('deskripsi')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan Produk
            </button>
        </div>
    </form>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formKategori">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="errorKategori"
                        class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori *</label>
                        <input type="text" name="nama_kategori"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                            class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH MEREK -->
<div class="modal fade" id="modalMerek" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formMerek">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Merek</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="errorMerek"
                        class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label class="form-label">Nama Merek *</label>
                        <input type="text" name="nama_merek"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                            class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Merek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Konfigurasi CSRF CodeIgniter
    const csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    // Fungsi umum untuk menyimpan kategori atau merek
    async function simpanData(formId, url, selectId, errorId, modalId, fieldName) {

        const form = document.getElementById(formId);
        const errorBox = document.getElementById(errorId);
        const modalElement = document.getElementById(modalId);
        const button = form.querySelector('button[type="submit"]');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            errorBox.classList.add('d-none');
            errorBox.innerHTML = '';

            const formData = new FormData(form);
            formData.append(csrfName, csrfHash);

            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                // Perbarui token CSRF
                if (result.csrfHash) {
                    csrfHash = result.csrfHash;

                    document.querySelectorAll(
                        'input[name="' + csrfName + '"]'
                    ).forEach(input => {
                        input.value = csrfHash;
                    });
                }

                if (!response.ok || !result.status) {
                    let pesan = '';

                    if (result.errors) {
                        pesan = Object.values(result.errors).join('<br>');
                    } else {
                        pesan = result.message || 'Data gagal disimpan.';
                    }

                    errorBox.innerHTML = pesan;
                    errorBox.classList.remove('d-none');
                    return;
                }

                // Tambahkan pilihan baru ke dropdown
                const select = document.getElementById(selectId);
                const option = document.createElement('option');

                option.value = result.data.id;
                option.textContent = result.data[fieldName];
                option.selected = true;

                select.add(option);
                select.value = result.data.id;

                // Tutup modal
                bootstrap.Modal.getOrCreateInstance(modalElement).hide();

                // Kosongkan form modal
                form.reset();

                alert(result.message);

            } catch (error) {
                console.error(error);

                errorBox.textContent = 'Terjadi kesalahan saat menghubungi server.';
                errorBox.classList.remove('d-none');

            } finally {
                button.disabled = false;
                button.innerHTML = fieldName === 'nama_kategori'
                    ? '<i class="bi bi-save me-1"></i>Simpan Kategori'
                    : '<i class="bi bi-save me-1"></i>Simpan Merek';
            }
        });
    }

    // AJAX Tambah Kategori
    simpanData(
        'formKategori',
        '<?= site_url('kategori/ajax-store') ?>',
        'kategori_id',
        'errorKategori',
        'modalKategori',
        'nama_kategori'
    );

    // AJAX Tambah Merek
    simpanData(
        'formMerek',
        '<?= site_url('merek/ajax-store') ?>',
        'merek_id',
        'errorMerek',
        'modalMerek',
        'nama_merek'
    );

});
</script>

<?= $this->endSection() ?>
