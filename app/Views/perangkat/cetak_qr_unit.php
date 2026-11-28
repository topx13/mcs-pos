<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">Cetak QR Code Unit Baru</h4>
            <p class="text-muted mb-0">
                Buat dan cetak kode QR sebelum unit didaftarkan.
            </p>
        </div>
        <a href="<?= site_url('perangkat') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Data Perangkat
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-warning">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card mb-3">
        <div class="card-body">
            <form method="get" action="<?= site_url('perangkat/cetak-qr-unit') ?>">
                <div class="input-group">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        placeholder="Cari kode unit QR..."
                        value="<?= esc($keyword) ?>"
                    >
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= site_url('perangkat/cetak-qr-unit') ?>" class="btn btn-secondary">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <form
        id="formQrUnit"
        method="post"
        action="<?= site_url('perangkat/cetak-qr-unit/preview') ?>"
        target="_blank"
    >
        <?= csrf_field() ?>
        <div id="selectedQrInputs"></div>

        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title mb-0">Buat QR untuk Unit Baru</h3>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php if (auth()->user()->can('servis.manage')): ?>
                    <div class="col-md-3">
                        <label for="quantity" class="form-label">Jumlah QR Baru</label>
                        <input
                            id="quantity"
                            name="quantity"
                            class="form-control"
                            type="number"
                            min="1"
                            max="100"
                            step="1"
                            value="1"
                        >
                        <small class="form-text text-muted">Buat 1–100 kode dalam satu batch.</small>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-2">
                        <label for="paper" class="form-label">Ukuran Kertas</label>
                        <select id="paper" name="paper" class="form-select">
                            <option value="A4" selected>A4</option>
                            <option value="A5">A5</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="orientation" class="form-label">Orientasi</label>
                        <select id="orientation" name="orientation" class="form-select">
                            <option value="portrait" selected>Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="columns" class="form-label">Jumlah Kolom</label>
                        <select id="columns" name="columns" class="form-select">
                            <option value="2">2 kolom</option>
                            <option value="3" selected>3 kolom</option>
                            <option value="4">4 kolom</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="qr_size" class="form-label">Ukuran QR</label>
                        <select id="qr_size" name="qr_size" class="form-select">
                            <option value="20">20 mm</option>
                            <option value="25">25 mm</option>
                            <option value="30" selected>30 mm</option>
                            <option value="35">35 mm</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="gap" class="form-label">Jarak Antarlabel (mm)</label>
                        <input id="gap" name="gap" class="form-control" type="number" min="0" max="20" step="1" value="3">
                    </div>
                    <div class="col-md-3">
                        <label for="margin" class="form-label">Margin Kertas (mm)</label>
                        <input id="margin" name="margin" class="form-control" type="number" min="0" max="20" step="1" value="8">
                    </div>
                </div>
            </div>
            <?php if (auth()->user()->can('servis.manage')): ?>
            <div class="card-footer text-end">
                <button
                    type="submit"
                    name="operation"
                    value="generate"
                    formaction="<?= site_url('perangkat/cetak-qr-unit/generate') ?>"
                    class="btn btn-success"
                >
                    <i class="bi bi-qr-code me-1"></i> Buat QR Baru &amp; Pratinjau
                </button>
            </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3 class="card-title mb-0">QR yang Menunggu Pendaftaran</h3>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted">
                        Dipilih: <strong id="jumlahQrDipilih">0</strong>
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="pilihSemuaQr">
                        Pilih Semua di Halaman Ini
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="batalPilihQr">
                        Batal Pilihan
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 55px">Pilih</th>
                                <th>Kode Unit</th>
                                <th>Status</th>
                                <th>Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($perangkat)): ?>
                                <?php foreach ($perangkat as $item): ?>
                                    <tr>
                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                class="form-check-input qr-unit-checkbox"
                                                value="<?= esc($item['id']) ?>"
                                                aria-label="Pilih <?= esc($item['kode_perangkat']) ?>"
                                            >
                                        </td>
                                        <td><strong><?= esc($item['kode_perangkat']) ?></strong></td>
                                        <td><span class="badge text-bg-warning">Menunggu pendaftaran</span></td>
                                        <td>
                                            <?= !empty($item['created_at'])
                                                ? date('d/m/Y H:i', strtotime($item['created_at']))
                                                : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada QR unit yang menunggu pendaftaran.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end">
                    <?= $pager->only(['q'])->links('default', 'bootstrap_full') ?>
                </div>
            </div>
            <div class="card-footer text-end">
                <button
                    type="submit"
                    name="operation"
                    value="preview"
                    class="btn btn-primary"
                    id="pratinjauQrTerpilih"
                    disabled
                >
                    <i class="bi bi-printer me-1"></i> Pratinjau QR Terpilih
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'mcs-cetak-qr-unit-pending';
    const stored = sessionStorage.getItem(storageKey) || '';
    const selectedIds = new Set(stored.split(',').filter(Boolean));
    const checkboxes = Array.from(document.querySelectorAll('.qr-unit-checkbox'));
    const form = document.getElementById('formQrUnit');
    const hiddenInputs = document.getElementById('selectedQrInputs');
    const count = document.getElementById('jumlahQrDipilih');
    const previewButton = document.getElementById('pratinjauQrTerpilih');

    function updateSelection() {
        sessionStorage.setItem(storageKey, Array.from(selectedIds).join(','));
        count.textContent = String(selectedIds.size);
        previewButton.disabled = selectedIds.size === 0;
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.checked = selectedIds.has(checkbox.value);
        checkbox.addEventListener('change', function () {
            if (checkbox.checked) {
                selectedIds.add(checkbox.value);
            } else {
                selectedIds.delete(checkbox.value);
            }
            updateSelection();
        });
    });

    document.getElementById('pilihSemuaQr').addEventListener('click', function () {
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = true;
            selectedIds.add(checkbox.value);
        });
        updateSelection();
    });

    document.getElementById('batalPilihQr').addEventListener('click', function () {
        selectedIds.clear();
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });
        updateSelection();
    });

    form.addEventListener('submit', function (event) {
        if (event.submitter && event.submitter.value === 'generate') {
            hiddenInputs.replaceChildren();
            return;
        }

        if (selectedIds.size === 0) {
            event.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Belum ada QR dipilih',
                text: 'Pilih QR yang menunggu pendaftaran atau buat QR unit baru.'
            });
            return;
        }

        hiddenInputs.replaceChildren();
        selectedIds.forEach(function (id) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ids[]';
            input.value = id;
            hiddenInputs.appendChild(input);
        });
    });

    updateSelection();
});
</script>

<?= $this->endSection() ?>
