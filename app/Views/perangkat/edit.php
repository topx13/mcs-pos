<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">Edit Perangkat</h4>
            <p class="text-muted mb-0">Perbarui identitas perangkat yang terdaftar.</p>
        </div>
        <a href="<?= site_url('perangkat/detail/' . $perangkat['id']) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

    <form action="<?= site_url('perangkat/update/' . $perangkat['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <strong><i class="bi bi-hdd-network me-1"></i> Identitas Perangkat</strong>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="kode_perangkat" class="form-label">Kode Perangkat</label>
                            <input
                                type="text"
                                id="kode_perangkat"
                                class="form-control"
                                value="<?= esc($perangkat['kode_perangkat']) ?>"
                                readonly
                                disabled
                            >
                            <div class="form-text">
                                Kode perangkat dikunci agar QR Code dan riwayat servis tetap terhubung.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_perangkat" class="form-label">
                                Jenis Perangkat <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="jenis_perangkat"
                                id="jenis_perangkat"
                                class="form-control <?= isset($errors['jenis_perangkat']) ? 'is-invalid' : '' ?>"
                                maxlength="100"
                                required
                                value="<?= esc(old('jenis_perangkat', $perangkat['jenis_perangkat'] ?? '')) ?>"
                                placeholder="Contoh: Laptop, Printer, Komputer, CCTV"
                            >
                            <?php if (isset($errors['jenis_perangkat'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['jenis_perangkat']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="merek" class="form-label">Merek</label>
                                <input
                                    type="text"
                                    name="merek"
                                    id="merek"
                                    class="form-control <?= isset($errors['merek']) ? 'is-invalid' : '' ?>"
                                    maxlength="100"
                                    value="<?= esc(old('merek', $perangkat['merek'] ?? '')) ?>"
                                    placeholder="Contoh: Epson, Asus, Hikvision"
                                >
                                <?php if (isset($errors['merek'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['merek']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tipe" class="form-label">Tipe / Model</label>
                                <input
                                    type="text"
                                    name="tipe"
                                    id="tipe"
                                    class="form-control <?= isset($errors['tipe']) ? 'is-invalid' : '' ?>"
                                    maxlength="100"
                                    value="<?= esc(old('tipe', $perangkat['tipe'] ?? '')) ?>"
                                    placeholder="Contoh: L3110, ThinkPad T14"
                                >
                                <?php if (isset($errors['tipe'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['tipe']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="serial_number" class="form-label">Serial Number</label>
                            <input
                                type="text"
                                name="serial_number"
                                id="serial_number"
                                class="form-control <?= isset($errors['serial_number']) ? 'is-invalid' : '' ?>"
                                maxlength="150"
                                value="<?= esc(old('serial_number', $perangkat['serial_number'] ?? '')) ?>"
                                placeholder="Masukkan serial number perangkat"
                            >
                            <?php if (isset($errors['serial_number'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['serial_number']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                rows="4"
                                maxlength="1000"
                                class="form-control <?= isset($errors['keterangan']) ? 'is-invalid' : '' ?>"
                                placeholder="Tambahkan informasi atau catatan perangkat (opsional)"
                            ><?= esc(old('keterangan', $perangkat['keterangan'] ?? '')) ?></textarea>
                            <?php if (isset($errors['keterangan'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['keterangan']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Maksimal 1.000 karakter.</div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between flex-wrap gap-2">
                        <a href="<?= site_url('perangkat/detail/' . $perangkat['id']) ?>" class="btn btn-light border">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-3 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <strong>Informasi</strong>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Kode QR tidak akan berubah.
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-clock-history text-primary me-1"></i>
                            Riwayat servis tetap terhubung ke perangkat ini.
                        </p>
                        <p class="mb-0">
                            <i class="bi bi-camera text-secondary me-1"></i>
                            Dokumentasi foto tidak akan dihapus.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
