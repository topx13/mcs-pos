<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Tambah Servis</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('servis') ?>">Manajemen Servis</a>
                    </li>
                    <li class="breadcrumb-item active">Tambah Servis</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <form id="formServis"
            method="post"
            action="<?= site_url('servis/store') ?>"
            enctype="multipart/form-data"
            novalidate>
                <?= csrf_field() ?>

            <div class="row">

                <!-- KOLOM KIRI: PERANGKAT DAN DOKUMENTASI -->
                <div class="col-lg-8">
                    <!-- DATA PERANGKAT -->
            <div class="card card-primary card-outline mb-3 panel-perangkat">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-laptop me-2"></i>
                        Data Perangkat
                    </h3>
                </div>

                <div class="card-body">
                    <!-- PENCARIAN PERANGKAT DENGAN QR -->
                    <div class="p-3 mb-4 border rounded bg-light">
                        <h6 class="fw-bold">
                            <i class="bi bi-qr-code-scan me-2"></i>
                            Cari Perangkat Terdaftar
                        </h6>

<div class="mb-2">
        <input type="text"
            id="kode_qr"
            class="form-control"
            placeholder="Contoh: MCS-UNIT-000001"
            autocomplete="off">
    </div>

    <!-- TOMBOL DI BAWAH FIELD -->
    <div class="d-flex gap-2">
        <button type="button"
            id="btnScanQR"
            class="btn btn-success flex-fill">
            <i class="bi bi-camera me-1"></i>
            Scan QR
        </button>

        <button type="button"
            id="btnCariPerangkat"
            class="btn btn-primary flex-fill">
            <i class="bi bi-search me-1"></i>
            Cari
        </button>
    </div>
                        <div id="hasilCariPerangkat" class="mt-2"></div>
                        <input type="hidden" name="perangkat_id" id="perangkat_id">
                        <input type="hidden" name="perangkat_baru" id="perangkat_baru" value="0">

                        <small class="text-muted">
                            Masukkan kode QR perangkat yang sudah terdaftar.
                            Spesifikasi perangkat akan ditampilkan untuk dikonfirmasi.
                        </small>
                    </div>             

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Jenis Perangkat <span class="text-danger">*</span>
                            </label>

                            <select name="jenis_perangkat" class="form-select" required disabled>
                                <option value="">Pilih Perangkat</option>
                                <option value="Laptop">Laptop</option>
                                <option value="Komputer">Komputer / PC</option>
                                <option value="Printer">Printer</option>
                                <option value="CCTV">CCTV</option>
                                <option value="Monitor">Monitor</option>
                                <option value="UPS">UPS</option>
                                <option value="Jaringan">Perangkat Jaringan</option>
                                <option value="Elektronik Lainnya">Elektronik Lainnya</option>
                            </select>
                        </div>


                        <div class="col-md-4 mb-3">
                            <label class="form-label">Merek Perangkat</label>

                            <div class="input-group">
                                <select name="merek_id" id="merek_id" class="form-select" required disabled>
                                    <option value="">-- Pilih Merek --</option>

                                    <?php foreach ($merek as $item): ?>
                                        <option value="<?= $item['id'] ?>">
                                            <?= esc($item['nama_merek']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipe / Model</label>
                            <input type="text" name="tipe"
                                class="form-control"
                                disabled>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Serial Number</label>
                            <div class="input-group">
                                <input type="text" name="serial_number" id="serial_number_servis"
                                    class="form-control"
                                    placeholder="Nomor seri perangkat">
                                <button type="button" class="btn btn-outline-success" id="btnScanBarcode">
                                    <i class="bi bi-upc-scan me-1"></i>Scan Barcode
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelengkapan</label>
                            <input type="text" name="kelengkapan"
                                class="form-control"
                                placeholder="Contoh: Charger, kabel power, tas">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">
                                Keluhan Pelanggan <span class="text-danger">*</span>
                            </label>

                            <textarea name="keluhan" class="form-control"
                                rows="3" required
                                placeholder="Jelaskan keluhan perangkat menurut pelanggan..."></textarea>
                        </div>

                    </div>
                </div>
            </div>

            

                    <!-- FOTO KONDISI PERANGKAT -->
            <div class="card card-primary card-outline mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-camera me-2"></i>
                        Dokumentasi Kondisi Perangkat
                    </h3>
                </div>

                <div class="card-body">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Dokumentasi foto bersifat opsional untuk sementara.
                        Jika mengunggah foto, jumlahnya minimal 3 dan maksimal 8 foto.
                        Foto akan tersimpan sebagai dokumentasi transaksi servis ini.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Foto Perangkat <span class="text-muted">(Opsional)</span>
                        </label>

                        <input
                            type="file"
                            name="foto_servis[]"
                            id="foto_servis"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <small class="text-muted">
                            Format JPG, PNG, WEBP. Maksimal 5 MB per foto.
                            Pada HP, pilih kamera atau galeri melalui pemilih file.
                        </small>
                    </div>

                    <div id="previewFoto" class="row g-3"></div>

                    <div id="infoJumlahFoto" class="mt-3 text-muted">
                        Belum ada foto dipilih.
                    </div>

                    <!-- TOMBOL KAMERA -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button"
                            id="btnBukaKamera"
                            class="btn btn-primary">
                            <i class="bi bi-camera-fill me-1"></i>
                            Ambil Foto dengan Kamera
                        </button>
                    </div>

                    <!-- MODAL KAMERA -->
                    <div class="modal fade" id="modalKamera" tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">
                                        <i class="bi bi-camera me-2"></i>
                                        Kamera Dokumentasi Perangkat
                                    </h5>
                                    <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="ratio ratio-4x3 bg-dark rounded overflow-hidden">
                                        <video id="videoKamera"
                                            autoplay
                                            playsinline
                                            muted
                                            style="width:100%;height:100%;object-fit:contain;">
                                        </video>
                                    </div>

                                    <canvas id="canvasKamera" class="d-none"></canvas>

                                    <div id="statusKamera"
                                        class="small text-muted mt-2">
                                        Kamera belum diaktifkan.
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                        id="btnAmbilFoto"
                                        class="btn btn-primary"
                                        disabled>
                                        <i class="bi bi-camera-fill me-1"></i>
                                        Ambil Foto
                                    </button>

                                    <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Tutup
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            
                </div>

                <!-- KOLOM KANAN: PELANGGAN DAN PENUGASAN -->
                <div class="col-lg-4">
                    <!-- DATA PELANGGAN -->
            <div class="card card-primary card-outline mb-3 panel-pelanggan">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-person me-2"></i>
                        Data Pelanggan
                    </h3>
                </div>

                <div class="card-body">

                    <input type="hidden" name="pelanggan_id" id="pelanggan_id" required>

                    <div class="mb-3">
                        <label class="form-label">Pilih Pelanggan</label>

                        <div class="input-group">
                            <input type="text"
                                id="cariPelanggan"
                                class="form-control"
                                placeholder="Cari nama atau nomor HP pelanggan..."
                                autocomplete="off">

                            <button type="button"
                                class="btn btn-outline-secondary"
                                id="btnBersihkanPelanggan">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div id="hasilPencarianPelanggan"
                            class="list-group mt-1"
                            style="max-height: 220px; overflow-y: auto;">
                        </div>

                        <div id="pelangganTerpilih"
                            class="alert alert-success mt-2 d-none mb-2">
                            <i class="bi bi-check-circle me-1"></i>
                            <span id="infoPelangganTerpilih"></span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPelanggan">
                            <i class="bi bi-person-plus me-1"></i>
                            Tambah Pelanggan Baru
                        </button>

                        <small class="text-muted">
                            Cari pelanggan berdasarkan nama atau nomor HP.
                        </small>
                    </div>

                </div>
            </div>

            

                    <!-- PENANGGUNG JAWAB -->
            <div class="card card-primary card-outline mb-3 panel-teknisi">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-people me-2"></i>
                        Penugasan Teknisi
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teknisi Penanggung Jawab</label>

                            <select name="teknisi_id" class="form-select">
                                <option value="">-- Belum Ditentukan --</option>

                                <?php foreach ($teknisi as $t): ?>
                                    <option value="<?= $t['id'] ?>">
                                        <?= esc($t['username']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teknisi Pendamping</label>

                            <select name="teknisi_pendamping[]" class="form-select"
                                multiple size="4">

                                <?php foreach ($teknisi as $t): ?>
                                    <option value="<?= $t['id'] ?>">
                                        <?= esc($t['username']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <small class="text-muted">
                                Gunakan Ctrl (Windows) untuk memilih lebih dari satu.
                            </small>
                        </div>

                    </div>
                </div>
            </div>

            
                </div>

                <!-- TOMBOL FORM -->
                <div class="col-12">
                    <!-- TOMBOL -->
            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="<?= site_url('servis') ?>"
                    class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Servis
                </button>
            </div>

        
                </div>

            </div>
</form>


        <!-- MODAL SCANNER QR PERANGKAT -->
        <div class="modal fade" id="modalScanQR" tabindex="-1"
            aria-labelledby="modalScanQRLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalScanQRLabel">
                            <i class="bi bi-qr-code-scan me-2"></i><span id="judulScanQR">Scan QR Perangkat</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="alert alert-info py-2" id="instruksiScanQR">
                            Arahkan kamera ke QR Code perangkat. Scanner mendukung webcam desktop
                            dan kamera belakang smartphone.
                        </div>

                        <div class="mb-3">
                            <label for="pilihKameraQR" class="form-label">Pilih Kamera</label>
                            <select id="pilihKameraQR" class="form-select">
                                <option value="">Mendeteksi kamera...</option>
                            </select>
                        </div>

                        <div id="qrReader"
                            class="w-100 overflow-hidden rounded border bg-dark"></div>

                        <div id="statusScanQR" class="small text-muted mt-3" aria-live="polite">
                            Menyiapkan kamera...
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            id="btnUlangiScanQR">
                            <i class="bi bi-arrow-clockwise me-1"></i>Mulai Ulang
                        </button>
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL DAFTAR PERANGKAT DARI QR FISIK -->
        <div class="modal fade" id="modalPerangkat" tabindex="-1"
            aria-labelledby="modalPerangkatLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPerangkatLabel">
                            <i class="bi bi-laptop me-2"></i>Daftarkan Perangkat Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form id="formPerangkat" novalidate>
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <div class="alert alert-info py-2">
                                QR fisik yang dipindai akan digunakan sebagai identitas permanen perangkat.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kode QR Fisik</label>
                                <input type="text" name="kode_perangkat" id="kodePerangkatModal"
                                    class="form-control" maxlength="30" readonly required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jenis Perangkat <span class="text-danger">*</span></label>
                                <select name="jenis_perangkat" class="form-select" required>
                                    <option value="">Pilih Perangkat</option>
                                    <option value="Laptop">Laptop</option>
                                    <option value="Komputer">Komputer / PC</option>
                                    <option value="Printer">Printer</option>
                                    <option value="CCTV">CCTV</option>
                                    <option value="Monitor">Monitor</option>
                                    <option value="UPS">UPS</option>
                                    <option value="Jaringan">Perangkat Jaringan</option>
                                    <option value="Elektronik Lainnya">Elektronik Lainnya</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Merek</label>
                                <div class="input-group">
                                    <select name="merek_id" id="merek_id_perangkat" class="form-select" required>
                                        <option value="">-- Pilih Merek --</option>
                                        <?php foreach ($merek as $item): ?>
                                            <option value="<?= $item['id'] ?>"><?= esc($item['nama_merek']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-outline-primary" id="btnTambahMerekDariPerangkat">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Merek
                                    </button>
                                </div>
                                <small class="text-muted">Jika merek belum tersedia, tambahkan tanpa meninggalkan pendaftaran perangkat.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipe / Model</label>
                                <input type="text" name="tipe" class="form-control" maxlength="100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Serial Number</label>
                                <input type="text" name="serial_number" class="form-control" maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kelengkapan / Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="2"></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btnSimpanPerangkat">
                                <i class="bi bi-save me-1"></i> Simpan Perangkat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH MEREK -->
        <div class="modal fade" id="modalMerek" tabindex="-1"
            aria-labelledby="modalMerekLabel" aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalMerekLabel">
                            <i class="bi bi-tags me-2"></i>
                            Tambah Merek
                        </h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <form id="formMerek" novalidate>
                        <?= csrf_field() ?>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Merek</label>
                                <input type="text" name="nama_merek"
                                    class="form-control" required
                                    placeholder="Contoh: Epson, Asus, HP">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi"
                                    class="form-control" rows="3"
                                    placeholder="Deskripsi merek (opsional)"></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-primary"
                                id="btnSimpanMerek">
                                <i class="bi bi-save me-1"></i>
                                Simpan Merek
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH PELANGGAN -->
        <div class="modal fade" id="modalPelanggan" tabindex="-1"
            aria-labelledby="modalPelangganLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPelangganLabel">
                            <i class="bi bi-person-plus me-2"></i>
                            Tambah Pelanggan Baru
                        </h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <form id="formPelanggan" novalidate>
                        <?= csrf_field() ?>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Pelanggan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Nama lengkap pelanggan"
                                    maxlength="150"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor HP / WhatsApp <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    name="no_hp"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                    maxlength="20"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Email (opsional)"
                                    maxlength="150">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat"
                                    class="form-control"
                                    rows="2"
                                    placeholder="Alamat pelanggan (opsional)"
                                    maxlength="255"></textarea>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit"
                                class="btn btn-primary"
                                id="btnSimpanPelanggan">
                                <i class="bi bi-save me-1"></i>
                                Simpan Pelanggan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>
</div>

<!-- Library scanner QR: webcam desktop dan kamera mobile -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function tampilkanDaftarPesan(icon, title, messages) {
        const daftar = document.createElement('ul');
        daftar.className = 'text-start mb-0';

        messages.filter(Boolean).forEach(function (message) {
            const item = document.createElement('li');
            item.textContent = String(message);
            daftar.appendChild(item);
        });

        return Swal.fire({
            icon: icon,
            title: title,
            html: daftar,
            confirmButtonText: 'Mengerti'
        });
    }

    function kumpulkanPesanRespons(result, pesanDefault) {
        const messages = result && result.message ? [result.message] : [];

        if (result && result.errors && typeof result.errors === 'object') {
            Object.values(result.errors).forEach(function (message) {
                (Array.isArray(message) ? message : [message]).forEach(function (item) {
                    if (item && !messages.includes(item)) {
                        messages.push(item);
                    }
                });
            });
        }

        return messages.length > 0 ? messages : [pesanDefault];
    }

    const flashError = <?= json_encode(
        session()->getFlashdata('error') ?? '',
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const flashErrors = <?= json_encode(
        session()->getFlashdata('errors') ?? [],
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const flashMessages = [
        flashError,
        ...Object.values(flashErrors || {})
    ].filter(Boolean);

    if (flashMessages.length > 0) {
        tampilkanDaftarPesan('error', 'Periksa kembali data servis', flashMessages);
    }

    // =========================================
    // PENCARIAN DAN TAMBAH PELANGGAN AJAX
    // =========================================

    const daftarPelanggan = <?= json_encode(
        array_map(function ($p) {
            return [
                'id'    => $p['id'],
                'nama'  => $p['nama'],
                'no_hp' => $p['no_hp'],
            ];
        }, $pelanggan),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    console.log('Jumlah pelanggan:', daftarPelanggan.length);

    const inputCariPelanggan = document.getElementById('cariPelanggan');
    const inputPelangganId = document.getElementById('pelanggan_id');
    const hasilPelanggan = document.getElementById('hasilPencarianPelanggan');
    const pelangganTerpilih = document.getElementById('pelangganTerpilih');
    const infoPelanggan = document.getElementById('infoPelangganTerpilih');
    const btnBersihkanPelanggan = document.getElementById('btnBersihkanPelanggan');

    const formPelanggan = document.getElementById('formPelanggan');
    const modalPelangganElement = document.getElementById('modalPelanggan');
    const btnSimpanPelanggan = document.getElementById('btnSimpanPelanggan');

    function perbaruiCsrfToken(hash) {
        if (!hash) return;

        document.querySelectorAll(
            'input[name="<?= csrf_token() ?>"]'
        ).forEach(input => input.value = hash);
    }

    function pilihPelanggan(p) {
        inputPelangganId.value = p.id;
        inputCariPelanggan.value = p.nama + ' - ' + p.no_hp;

        infoPelanggan.textContent = p.nama + ' | ' + p.no_hp;
        pelangganTerpilih.classList.remove('d-none');
        hasilPelanggan.innerHTML = '';
    }

    function tampilkanPelanggan(keyword = '') {
        hasilPelanggan.innerHTML = '';

        const kata = keyword.trim().toLowerCase();

        const hasil = daftarPelanggan.filter(p =>
            String(p.nama).toLowerCase().includes(kata) ||
            String(p.no_hp).toLowerCase().includes(kata)
        );

        if (hasil.length === 0) {
            const kosong = document.createElement('div');
            kosong.className = 'list-group-item text-muted';
            kosong.textContent = 'Pelanggan tidak ditemukan.';
            hasilPelanggan.appendChild(kosong);
            return;
        }

        hasil.slice(0, 30).forEach(p => {
            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'list-group-item list-group-item-action';

            const nama = document.createElement('strong');
            nama.textContent = p.nama;

            const nomor = document.createElement('small');
            nomor.className = 'd-block text-muted';
            nomor.textContent = p.no_hp;

            tombol.append(nama, nomor);

            tombol.addEventListener('click', () => pilihPelanggan(p));

            hasilPelanggan.appendChild(tombol);
        });
    }

    inputCariPelanggan.addEventListener('input', function () {
        inputPelangganId.value = '';
        pelangganTerpilih.classList.add('d-none');
        tampilkanPelanggan(this.value);
    });

    inputCariPelanggan.addEventListener('focus', function () {
        tampilkanPelanggan(this.value);
    });

    btnBersihkanPelanggan.addEventListener('click', function () {
        inputPelangganId.value = '';
        inputCariPelanggan.value = '';
        pelangganTerpilih.classList.add('d-none');
        hasilPelanggan.innerHTML = '';
        inputCariPelanggan.focus();
    });

    formPelanggan.addEventListener('submit', async function (e) {
        e.preventDefault();

        btnSimpanPelanggan.disabled = true;
        btnSimpanPelanggan.textContent = 'Menyimpan...';

        try {
            const response = await fetch(
                '<?= site_url('servis/ajax-store-pelanggan') ?>',
                {
                    method: 'POST',
                    body: new FormData(formPelanggan),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            perbaruiCsrfToken(result.csrfHash);

            if (!response.ok || !result.success) {
                await tampilkanDaftarPesan(
                    'error',
                    'Gagal menyimpan pelanggan',
                    kumpulkanPesanRespons(result, 'Periksa kembali data pelanggan.')
                );
                return;
            }

            const pelangganBaru = {
                id: result.data.id,
                nama: result.data.nama,
                no_hp: result.data.no_hp
            };

            daftarPelanggan.push(pelangganBaru);
            pilihPelanggan(pelangganBaru);

            bootstrap.Modal.getOrCreateInstance(
                modalPelangganElement
            ).hide();

            formPelanggan.reset();

        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Gagal menyimpan pelanggan',
                text: 'Terjadi kesalahan koneksi server.'
            });

        } finally {
            btnSimpanPelanggan.disabled = false;
            btnSimpanPelanggan.innerHTML =
                '<i class="bi bi-save me-1"></i> Simpan Pelanggan';
        }
    });

    const formMerek = document.getElementById('formMerek');
    const selectMerek = document.getElementById('merek_id');
    const selectMerekPerangkat = document.getElementById('merek_id_perangkat');
    const btnSimpan = document.getElementById('btnSimpanMerek');
    const modalElement = document.getElementById('modalMerek');
    const modalPerangkatElement = document.getElementById('modalPerangkat');
    const btnTambahMerekDariPerangkat = document.getElementById('btnTambahMerekDariPerangkat');
    let kembaliKeModalPerangkat = false;

    // Berpindah modal secara berurutan agar backdrop Bootstrap tidak bertumpuk.
    btnTambahMerekDariPerangkat.addEventListener('click', function () {
        kembaliKeModalPerangkat = true;
        bootstrap.Modal.getOrCreateInstance(modalPerangkatElement).hide();
    });

    modalPerangkatElement.addEventListener('hidden.bs.modal', function () {
        if (kembaliKeModalPerangkat) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    });

    modalElement.addEventListener('hidden.bs.modal', function () {
        if (kembaliKeModalPerangkat) {
            kembaliKeModalPerangkat = false;
            bootstrap.Modal.getOrCreateInstance(modalPerangkatElement).show();
        }
    });

    // PENCARIAN PERANGKAT BERDASARKAN QR
    const inputKodeQR = document.getElementById('kode_qr');
    const btnCariPerangkat = document.getElementById('btnCariPerangkat');
    const hasilCariPerangkat = document.getElementById('hasilCariPerangkat');
    const inputPerangkatId = document.getElementById('perangkat_id');

    function tampilkanPeringatanQR(pesan, servis = null) {
        const messages = [pesan];
        if (servis) {
            messages.push('No. servis: ' + (servis.no_servis || '-'));
            messages.push('Status: ' + (servis.status || '-'));
            messages.push('Tanggal masuk: ' + (servis.tanggal_masuk || '-'));
        }

        return tampilkanDaftarPesan('warning', 'Peringatan QR Perangkat', messages);
    }

    inputKodeQR.addEventListener('input', function () {
        inputPerangkatId.value = '';
        document.getElementById('perangkat_baru').value = '0';
        hasilCariPerangkat.innerHTML = '';
    });

    btnCariPerangkat.addEventListener('click', async function () {
        const kode = inputKodeQR.value.trim();

        if (!kode) {
            tampilkanPeringatanQR('Masukkan atau pindai kode QR perangkat terlebih dahulu.');
            inputKodeQR.focus();
            return;
        }

        btnCariPerangkat.disabled = true;
        btnCariPerangkat.innerHTML = 'Mencari...';

        hasilCariPerangkat.innerHTML = '';

        try {
            const response = await fetch(
                '<?= site_url('servis/cari-perangkat') ?>/' +
                encodeURIComponent(kode),
                {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            // QR terdaftar tetapi perangkat masih memiliki servis aktif.
            if (result.code === 'perangkat_masih_diservis') {
                inputPerangkatId.value = '';
                document.getElementById('perangkat_baru').value = '0';
                hasilCariPerangkat.innerHTML = '';
                tampilkanPeringatanQR(result.message, result.servis || null);
                return;
            }

            if (!response.ok || !result.success) {
                inputPerangkatId.value = '';

                const konfirmasi = await Swal.fire({
                    icon: 'warning',
                    title: 'QR belum terdaftar',
                    text: 'QR belum terdaftar sebagai perangkat. Daftarkan perangkat ini?',
                    showCancelButton: true,
                    confirmButtonText: 'Daftarkan Perangkat',
                    cancelButtonText: 'Batal'
                });

                if (konfirmasi.isConfirmed) {
                    document.getElementById('formPerangkat').reset();
                    document.getElementById('kodePerangkatModal').value = kode;
                    bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('modalPerangkat')
                    ).show();
                }
                return;
            }

            const p = result.perangkat;

            // Isi identitas perangkat
            inputPerangkatId.value = p.id;
            document.getElementById('perangkat_baru').value = '0';
            const selectJenis = document.querySelector('[name="jenis_perangkat"]');

            const jenisPerangkat = (p.jenis_perangkat || '').trim();

            const opsiJenis = Array.from(selectJenis.options).find(
                option => option.value.toLowerCase() === jenisPerangkat.toLowerCase()
            );

            if (opsiJenis) {
                selectJenis.value = opsiJenis.value;
                selectJenis.dispatchEvent(new Event('change', { bubbles: true }));
            } else {
                selectJenis.value = '';
                tampilkanPeringatanQR('Jenis perangkat dari database tidak cocok dengan pilihan yang tersedia. Silakan periksa data master perangkat.');
            }
            
            document.querySelector('[name="merek_id"]').value =
                p.merek_id || '';

            document.querySelector('[name="tipe"]').value =
                p.tipe || '';

            document.querySelector('[name="serial_number"]').value =
                p.serial_number || '';

            document.querySelector('[name="kelengkapan"]').value =
                p.keterangan || '';

            hasilCariPerangkat.innerHTML = `
                <div class="alert alert-success mb-0">
                    <strong>Perangkat ditemukan!</strong><br>
                    Kode: ${p.kode_perangkat}<br>
                    Jenis: ${p.jenis_perangkat || '-'}<br>
                    Merek: ${p.merek || '-'}<br>
                    Tipe: ${p.tipe || '-'}<br>
                    Silakan periksa kembali spesifikasinya.
                </div>
            `;

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Pencarian perangkat gagal',
                text: 'Gagal menghubungi server.'
            });
        } finally {
            btnCariPerangkat.disabled = false;
            btnCariPerangkat.innerHTML =
                '<i class="bi bi-search me-1"></i> Cari QR';
        }
    });    

    // =========================================
    // SCANNER QR PERANGKAT (DESKTOP + MOBILE)
    // =========================================
    const btnScanQR = document.getElementById('btnScanQR');
    const modalScanQRElement = document.getElementById('modalScanQR');
    const pilihKameraQR = document.getElementById('pilihKameraQR');
    const statusScanQR = document.getElementById('statusScanQR');
    const btnUlangiScanQR = document.getElementById('btnUlangiScanQR');
    const btnScanBarcode = document.getElementById('btnScanBarcode');
    const judulScanQR = document.getElementById('judulScanQR');
    const instruksiScanQR = document.getElementById('instruksiScanQR');

    const modalScanQR = bootstrap.Modal.getOrCreateInstance(modalScanQRElement);
    let scannerQR = null;
    let scannerQRBerjalan = false;
    let prosesHasilScan = false;
    let modeScan = 'qr';
    let inputTujuanScan = inputKodeQR;
    let kameraQR = [];

    function aturStatusScanQR(pesan, tipe = 'muted') {
        statusScanQR.className = 'small mt-3 text-' + tipe;
        statusScanQR.textContent = pesan;
    }

    async function hentikanScannerQR() {
        if (scannerQR && scannerQRBerjalan) {
            try {
                await scannerQR.stop();
            } catch (error) {
                console.warn('Scanner QR tidak dapat dihentikan secara normal:', error);
            }
        }

        scannerQRBerjalan = false;

        if (scannerQR) {
            try {
                await scannerQR.clear();
            } catch (error) {
                console.warn('Area scanner QR gagal dibersihkan:', error);
            }
            scannerQR = null;
        }
    }

    function pilihKameraUtama(daftarKamera) {
        if (!daftarKamera.length) return '';

        const kameraBelakang = daftarKamera.find(kamera =>
            /back|rear|environment|belakang/i.test(kamera.label || '')
        );

        // Jangan menebak kamera pertama: di iPhone kamera itu bisa kamera depan.
        return kameraBelakang ? kameraBelakang.id : '';
    }

    function tampilkanPilihanKameraQR(daftarKamera, kameraTerpilih = '') {
        pilihKameraQR.innerHTML = '';

        const otomatis = document.createElement('option');
        otomatis.value = '';
        otomatis.textContent = 'Otomatis (utamakan kamera belakang)';
        otomatis.selected = !kameraTerpilih;
        pilihKameraQR.appendChild(otomatis);

        daftarKamera.forEach(function (kamera, index) {
            const option = document.createElement('option');
            option.value = kamera.id;
            option.textContent = kamera.label || ('Kamera ' + (index + 1));
            option.selected = kamera.id === kameraTerpilih;
            pilihKameraQR.appendChild(option);
        });

        pilihKameraQR.disabled = daftarKamera.length <= 1;
    }

    async function mulaiScannerQR(cameraId = '') {
        await hentikanScannerQR();

        if (typeof Html5Qrcode === 'undefined') {
            aturStatusScanQR(
                'Library scanner gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.',
                'danger'
            );
            return;
        }

        scannerQR = new Html5Qrcode('qrReader', {
            verbose: false,
            formatsToSupport: modeScan === 'barcode'
                ? [
                    Html5QrcodeSupportedFormats.CODE_128,
                    Html5QrcodeSupportedFormats.CODE_39,
                    Html5QrcodeSupportedFormats.CODE_93,
                    Html5QrcodeSupportedFormats.CODABAR,
                    Html5QrcodeSupportedFormats.EAN_13,
                    Html5QrcodeSupportedFormats.EAN_8,
                    Html5QrcodeSupportedFormats.ITF,
                    Html5QrcodeSupportedFormats.UPC_A,
                    Html5QrcodeSupportedFormats.UPC_E
                ]
                : [Html5QrcodeSupportedFormats.QR_CODE]
        });

        aturStatusScanQR('Meminta izin kamera. Silakan izinkan akses kamera pada browser...', 'muted');

        const konfigurasi = {
            fps: 10,
            qrbox: function (viewfinderWidth, viewfinderHeight) {
                const sisi = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.75);
                return { width: sisi, height: sisi };
            },
            aspectRatio: 1
        };

        try {
            const sumberKamera = cameraId
                ? cameraId
                : { facingMode: 'environment' };

            await scannerQR.start(
                sumberKamera,
                konfigurasi,
                async function (decodedText) {
                    if (prosesHasilScan) return;
                    prosesHasilScan = true;

                    const kodeTerbaca = String(decodedText || '').trim();

                    if (!kodeTerbaca) {
                        prosesHasilScan = false;
                        return;
                    }

                    // Hentikan kamera sebelum menjalankan pencarian perangkat.
                    aturStatusScanQR(
                        modeScan === 'barcode'
                            ? 'Barcode terbaca: ' + kodeTerbaca
                            : 'QR terbaca: ' + kodeTerbaca + '. Mencari perangkat...',
                        'success'
                    );
                    await hentikanScannerQR();

                    inputTujuanScan.value = kodeTerbaca;
                    inputTujuanScan.dispatchEvent(new Event('input', { bubbles: true }));

                    if (modeScan === 'qr') {
                        modalScanQRElement.addEventListener('hidden.bs.modal', function setelahModalScanTertutup() {
                            modalScanQRElement.removeEventListener(
                                'hidden.bs.modal',
                                setelahModalScanTertutup
                            );
                            btnCariPerangkat.click();
                            prosesHasilScan = false;
                        });
                    }

                    modalScanQR.hide();
                },
                function () {
                    // Callback ini dipanggil terus-menerus saat QR belum terbaca.
                    // Tidak perlu menampilkan pesan untuk setiap frame.
                }
            );

            scannerQRBerjalan = true;
            aturStatusScanQR(
                modeScan === 'barcode'
                    ? 'Kamera aktif. Arahkan barcode ke dalam kotak pemindaian.'
                    : 'Kamera aktif. Arahkan QR Code ke dalam kotak pemindaian.',
                'success'
            );

            // Setelah izin kamera diberikan, browser biasanya menampilkan label kamera.
            try {
                kameraQR = await Html5Qrcode.getCameras();
                const kameraAktifId = cameraId || pilihKameraUtama(kameraQR);
                tampilkanPilihanKameraQR(kameraQR, kameraAktifId);
            } catch (error) {
                console.warn('Daftar kamera tidak dapat dibaca:', error);
                pilihKameraQR.disabled = true;
            }

        } catch (error) {
            scannerQRBerjalan = false;

            let pesan = 'Tidak dapat mengaktifkan kamera.';
            if (error && error.name === 'NotAllowedError') {
                pesan = 'Akses kamera ditolak. Izinkan kamera melalui pengaturan izin browser.';
            } else if (error && error.name === 'NotFoundError') {
                pesan = 'Kamera tidak ditemukan pada perangkat ini.';
            } else if (error && error.name === 'NotReadableError') {
                pesan = 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut lalu coba lagi.';
            } else if (error && error.name === 'OverconstrainedError') {
                pesan = 'Kamera yang dipilih tidak tersedia. Silakan pilih kamera lain.';
            } else if (window.location.protocol !== 'https:' && location.hostname !== 'localhost') {
                pesan = 'Akses kamera membutuhkan HTTPS. Buka aplikasi melalui alamat HTTPS.';
            } else if (error && error.message) {
                pesan += ' ' + error.message;
            }

            aturStatusScanQR(pesan, 'danger');
            console.error('Kesalahan scanner QR:', error);
        }
    }

    function bukaPemindai(mode, inputTujuan) {
        modeScan = mode;
        inputTujuanScan = inputTujuan;
        prosesHasilScan = false;
        pilihKameraQR.disabled = true;
        pilihKameraQR.innerHTML = '<option value="">Mendeteksi kamera...</option>';
        judulScanQR.textContent = modeScan === 'barcode' ? 'Scan Barcode Serial Number' : 'Scan QR Perangkat';
        instruksiScanQR.textContent = modeScan === 'barcode'
            ? 'Arahkan kamera ke barcode serial number perangkat.'
            : 'Arahkan kamera ke QR Code perangkat. Scanner mendukung webcam desktop dan kamera belakang smartphone.';
        modalScanQR.show();
    }

    btnScanQR.addEventListener('click', function () {
        bukaPemindai('qr', inputKodeQR);
    });

    btnScanBarcode.addEventListener('click', function () {
        bukaPemindai('barcode', document.getElementById('serial_number_servis'));
    });

    modalScanQRElement.addEventListener('shown.bs.modal', async function () {
        // Minta akses dengan facingMode environment sebelum mencari ID kamera.
        // Safari baru menampilkan label kamera setelah izin diberikan.
        await mulaiScannerQR();
    });

    pilihKameraQR.addEventListener('change', async function () {
        if (prosesHasilScan) return;
        await mulaiScannerQR(this.value);
    });

    btnUlangiScanQR.addEventListener('click', async function () {
        prosesHasilScan = false;
        const kameraTerpilih = pilihKameraQR.value;
        await mulaiScannerQR(kameraTerpilih);
    });

    modalScanQRElement.addEventListener('hidden.bs.modal', async function () {
        await hentikanScannerQR();
        prosesHasilScan = false;
        pilihKameraQR.disabled = true;
        aturStatusScanQR('Kamera belum diaktifkan.', 'muted');
    });

    // PENDAFTARAN PERANGKAT BARU DENGAN KODE QR FISIK
    const formPerangkat = document.getElementById('formPerangkat');
    const btnSimpanPerangkat = document.getElementById('btnSimpanPerangkat');

    formPerangkat.addEventListener('submit', async function (e) {
        e.preventDefault();
        btnSimpanPerangkat.disabled = true;
        btnSimpanPerangkat.textContent = 'Menyimpan...';

        try {
            const response = await fetch('<?= site_url('servis/ajax-store-perangkat') ?>', {
                method: 'POST',
                body: new FormData(formPerangkat),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();
            perbaruiCsrfToken(result.csrfHash);

            if (!response.ok || !result.success) {
                await tampilkanDaftarPesan(
                    'error',
                    'Gagal mendaftarkan perangkat',
                    kumpulkanPesanRespons(result, 'Periksa kembali data perangkat.')
                );
                return;
            }

            const p = result.perangkat;
            inputPerangkatId.value = p.id;
            document.getElementById('perangkat_baru').value = '1';

            const selectJenis = document.querySelector('[name="jenis_perangkat"]');
            selectJenis.value = p.jenis_perangkat || '';

            document.querySelector('[name="merek_id"]').value = p.merek_id || '';
            document.querySelector('[name="tipe"]').value = p.tipe || '';
            document.querySelector('[name="serial_number"]').value = p.serial_number || '';
            document.querySelector('[name="kelengkapan"]').value = p.keterangan || '';

            hasilCariPerangkat.innerHTML = `
                <div class="alert alert-success mb-0">
                    <strong>Perangkat berhasil didaftarkan dan dipilih.</strong><br>
                    Kode: ${p.kode_perangkat}<br>
                    Jenis: ${p.jenis_perangkat || '-'}<br>
                    Merek: ${p.merek || '-'}<br>
                    Tipe: ${p.tipe || '-'}
                </div>
            `;

            bootstrap.Modal.getOrCreateInstance(modalPerangkatElement).hide();
            formPerangkat.reset();
        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Gagal mendaftarkan perangkat',
                text: 'Terjadi kesalahan koneksi server.'
            });
        } finally {
            btnSimpanPerangkat.disabled = false;
            btnSimpanPerangkat.innerHTML = '<i class="bi bi-save me-1"></i> Simpan Perangkat';
        }
    });

    formMerek.addEventListener('submit', async function (e) {
        e.preventDefault();

        btnSimpan.disabled = true;
        btnSimpan.innerHTML = 'Menyimpan...';

        const formData = new FormData(formMerek);

        try {
            const response = await fetch(
                '<?= site_url('merek/ajax-store') ?>',
                {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            // Perbarui CSRF token jika dikirim server
            if (result.csrfHash) {
                const csrfInput = formMerek.querySelector(
                    'input[name="<?= csrf_token() ?>"]'
                );

                if (csrfInput) {
                    csrfInput.value = result.csrfHash;
                }
            }

            if (!response.ok || !result.status) {
                await tampilkanDaftarPesan(
                    'error',
                    'Gagal menyimpan merek',
                    kumpulkanPesanRespons(result, 'Periksa kembali data merek.')
                );
                return;
            }

            // Tambahkan merek baru ke dropdown halaman servis dan modal perangkat.
            [selectMerek, selectMerekPerangkat].forEach(function (select) {
                if (!select) return;
                let option = Array.from(select.options).find(
                    item => item.value === String(result.data.id)
                );
                if (!option) {
                    option = new Option(result.data.nama_merek, result.data.id);
                    select.add(option);
                }
                option.selected = true;
                select.value = String(result.data.id);
                select.dispatchEvent(new Event('change', { bubbles: true }));
            });

            // Tutup modal merek. Jika dibuka dari modal perangkat,
            // event hidden.bs.modal akan mengembalikan pengguna ke modal perangkat.
            bootstrap.Modal.getOrCreateInstance(modalElement).hide();
            formMerek.reset();

        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Gagal menyimpan merek',
                text: 'Terjadi kesalahan koneksi server.'
            });

        } finally {
            btnSimpan.disabled = false;
            btnSimpan.innerHTML =
                '<i class="bi bi-save me-1"></i> Simpan Merek';
        }
    });

    // =========================================
    // PREVIEW DAN VALIDASI FOTO SERVIS
    // =========================================

    const inputFoto = document.getElementById('foto_servis');
    const previewFoto = document.getElementById('previewFoto');
    const infoJumlahFoto = document.getElementById('infoJumlahFoto');
    const formServis = document.getElementById('formServis');

    let daftarFoto = [];

    // ========================================
    // KAMERA DOKUMENTASI PERANGKAT
    // ========================================
    const btnBukaKamera = document.getElementById('btnBukaKamera');
    const btnAmbilFoto = document.getElementById('btnAmbilFoto');
    const videoKamera = document.getElementById('videoKamera');
    const canvasKamera = document.getElementById('canvasKamera');
    const statusKamera = document.getElementById('statusKamera');
    const modalKameraElement = document.getElementById('modalKamera');

    let streamKamera = null;

    const modalKamera = bootstrap.Modal.getOrCreateInstance(
        modalKameraElement
    );

    // Buka kamera
    btnBukaKamera.addEventListener('click', async function () {
        if (daftarFoto.length >= 8) {
            Swal.fire({
                icon: 'warning',
                title: 'Batas foto tercapai',
                text: 'Maksimal 8 foto dokumentasi.'
            });
            return;
        }

        modalKamera.show();
        statusKamera.textContent = 'Mengaktifkan kamera...';

        try {
            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera.');
            }

            try {
                streamKamera = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' }
                    },
                    audio: false
                });
            } catch (error) {
                streamKamera = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false
                });
            }

            videoKamera.srcObject = streamKamera;
            await videoKamera.play();

            btnAmbilFoto.disabled = false;
            statusKamera.textContent = 'Kamera aktif. Silakan ambil foto.';
        } catch (error) {
            statusKamera.textContent = 'Gagal mengaktifkan kamera: ' + error.message;
            btnAmbilFoto.disabled = true;
            Swal.fire({
                icon: 'error',
                title: 'Kamera gagal diaktifkan',
                text: 'Gagal mengaktifkan kamera: ' + error.message
            });
        }
    });

    // Ambil foto
    btnAmbilFoto.addEventListener('click', function () {
        if (daftarFoto.length >= 8) {
            Swal.fire({
                icon: 'warning',
                title: 'Batas foto tercapai',
                text: 'Maksimal 8 foto dokumentasi.'
            });
            return;
        }

        if (!streamKamera) {
            Swal.fire({
                icon: 'warning',
                title: 'Kamera belum aktif',
                text: 'Aktifkan kamera terlebih dahulu sebelum mengambil foto.'
            });
            return;
        }

        const lebar = videoKamera.videoWidth;
        const tinggi = videoKamera.videoHeight;

        if (!lebar || !tinggi) {
            Swal.fire({
                icon: 'warning',
                title: 'Kamera belum siap',
                text: 'Silakan tunggu sebentar sebelum mengambil foto.'
            });
            return;
        }

        canvasKamera.width = lebar;
        canvasKamera.height = tinggi;

        const context = canvasKamera.getContext('2d');
        context.drawImage(videoKamera, 0, 0, lebar, tinggi);

        canvasKamera.toBlob(function (blob) {
            if (!blob) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal mengambil foto',
                    text: 'Kamera tidak dapat menghasilkan file foto.'
                });
                return;
            }

            if (blob.size > 5 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ukuran foto terlalu besar',
                    text: 'Ukuran setiap foto maksimal 5 MB.'
                });
                return;
            }

            const file = new File(
                [blob],
                `kamera_${Date.now()}.jpg`,
                { type: 'image/jpeg' }
            );

            daftarFoto.push(file);

            perbaruiFoto();
            perbaruiInputFoto();

            statusKamera.textContent =
                `Foto berhasil ditambahkan. Total ${daftarFoto.length} foto.`;

            if (daftarFoto.length >= 8) {
                btnAmbilFoto.disabled = true;
                statusKamera.textContent =
                    'Maksimal 8 foto sudah tercapai.';
            }
        }, 'image/jpeg', 0.88);
    });

    // Matikan kamera saat modal ditutup
    modalKameraElement.addEventListener('hidden.bs.modal', function () {
        if (streamKamera) {
            streamKamera.getTracks().forEach(track => track.stop());
            streamKamera = null;
        }

        videoKamera.srcObject = null;
        btnAmbilFoto.disabled = true;
        statusKamera.textContent = 'Kamera belum diaktifkan.';
    });    

    if (inputFoto) {

        inputFoto.addEventListener('change', function () {

            const files = Array.from(this.files);
            const errors = [];

            if (daftarFoto.length + files.length > 8) {
                errors.push('Maksimal hanya boleh memilih 8 foto.');
            }

            for (const file of files) {

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    errors.push(file.name + ': format harus JPG, PNG, atau WEBP.');
                }

                if (file.size > 5 * 1024 * 1024) {
                    errors.push(file.name + ': ukuran foto maksimal 5 MB.');
                }
            }

            if (errors.length > 0) {
                perbaruiInputFoto();
                tampilkanDaftarPesan('warning', 'Foto tidak dapat ditambahkan', errors);
                return;
            }

            daftarFoto = daftarFoto.concat(files);

            perbaruiFoto();
            perbaruiInputFoto();
        });

        function perbaruiInputFoto() {

            const dataTransfer = new DataTransfer();

            daftarFoto.forEach(file => {
                dataTransfer.items.add(file);
            });

            inputFoto.files = dataTransfer.files;
        }

        function perbaruiFoto() {

            previewFoto.innerHTML = '';

            daftarFoto.forEach((file, index) => {

                const url = URL.createObjectURL(file);

                const kolom = document.createElement('div');
                kolom.className = 'col-6 col-md-3';

                const card = document.createElement('div');
                card.className = 'card h-100 shadow-sm';

                const gambar = document.createElement('img');
                gambar.src = url;
                gambar.className = 'card-img-top';
                gambar.style.height = '150px';
                gambar.style.objectFit = 'cover';

                gambar.onload = () => URL.revokeObjectURL(url);

                const body = document.createElement('div');
                body.className = 'card-body p-2';

                const nama = document.createElement('small');
                nama.className = 'd-block text-truncate mb-2';
                nama.textContent = file.name;

                const ukuran = document.createElement('small');
                ukuran.className = 'text-muted d-block mb-2';
                ukuran.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

                const tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.className = 'btn btn-sm btn-outline-danger w-100';
                tombol.innerHTML = '<i class="bi bi-trash"></i> Hapus';

                tombol.addEventListener('click', function () {
                    daftarFoto.splice(index, 1);
                    perbaruiFoto();
                    perbaruiInputFoto();
                });

                body.appendChild(nama);
                body.appendChild(ukuran);
                body.appendChild(tombol);

                card.appendChild(gambar);
                card.appendChild(body);
                kolom.appendChild(card);

                previewFoto.appendChild(kolom);
            });

            const jumlah = daftarFoto.length;

            if (jumlah === 0) {
                infoJumlahFoto.textContent =
                    'Belum ada foto dipilih. Foto dokumentasi boleh dikosongkan.';
                infoJumlahFoto.className = 'mt-3 text-muted';
            } else if (jumlah < 3) {
                infoJumlahFoto.textContent =
                    jumlah + ' dari 8 foto dipilih. Jika mengunggah foto, minimal 3 foto.';
                infoJumlahFoto.className = 'mt-3 text-warning fw-bold';
            } else {
                infoJumlahFoto.textContent =
                    jumlah + ' dari 8 foto dipilih.';
                infoJumlahFoto.className = 'mt-3 text-success fw-bold';
            }
        }

        formServis.addEventListener('submit', async function (e) {
            e.preventDefault();

            const errors = [];
            const pesanPelanggan =
                'Nama dan nomor HP pelanggan wajib diisi. Silakan pilih pelanggan yang sudah terdaftar atau tambahkan pelanggan baru.';
            const inputPerangkatId = document.getElementById('perangkat_id');
            const selectJenisPerangkat = formServis.querySelector('[name="jenis_perangkat"]');
            const inputKeluhan = formServis.querySelector('[name="keluhan"]');

            if (!inputPelangganId.value.trim()) {
                errors.push(pesanPelanggan);
            }

            if (!inputPerangkatId.value.trim()) {
                errors.push('Pindai QR dan pilih perangkat terdaftar terlebih dahulu.');
            }

            if (!selectJenisPerangkat.value.trim()) {
                errors.push('Jenis perangkat wajib dipilih.');
            }

            if (!inputKeluhan.value.trim()) {
                errors.push('Keluhan pelanggan wajib diisi.');
            }

            if (daftarFoto.length > 0 && daftarFoto.length < 3) {
                errors.push('Jika mengunggah foto, minimal harus memilih 3 foto kondisi perangkat.');
            }

            if (daftarFoto.length > 8) {
                errors.push('Maksimal hanya boleh memilih 8 foto.');
            }

            daftarFoto.forEach(function (file) {
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    errors.push(file.name + ': format foto harus JPG, PNG, atau WEBP.');
                }

                if (file.size > 5 * 1024 * 1024) {
                    errors.push(file.name + ': ukuran foto maksimal 5 MB.');
                }
            });

            if (errors.length > 0) {
                await tampilkanDaftarPesan('warning', 'Periksa kembali data servis', errors);
                return;
            }

            perbaruiInputFoto();

            const formData = new FormData(formServis);
            formData.set('jenis_perangkat', selectJenisPerangkat.value);
            formData.set(
                'merek_id',
                formServis.querySelector('[name="merek_id"]').value
            );
            formData.set(
                'tipe',
                formServis.querySelector('[name="tipe"]').value
            );

            const tombolSimpan = formServis.querySelector('button[type="submit"]');
            const labelTombolSimpan = tombolSimpan.innerHTML;
            tombolSimpan.disabled = true;
            tombolSimpan.textContent = 'Menyimpan...';

            try {
                const response = await fetch(formServis.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();
                perbaruiCsrfToken(result.csrfHash);

                if (!response.ok || !result.success) {
                    await tampilkanDaftarPesan(
                        'error',
                        'Gagal menyimpan transaksi servis',
                        kumpulkanPesanRespons(result, 'Silakan periksa kembali data servis.')
                    );
                    return;
                }

                if (!result.redirect) {
                    throw new Error('URL halaman detail tidak tersedia pada respons server.');
                }

                window.location.assign(result.redirect);
            } catch (error) {
                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal menyimpan transaksi servis',
                    text: 'Terjadi kendala saat mengirim data. Data form dan foto tetap tersedia; silakan coba lagi.'
                });
            } finally {
                tombolSimpan.disabled = false;
                tombolSimpan.innerHTML = labelTombolSimpan;
            }
        });
    }

});
</script>

<?= $this->endSection() ?>
