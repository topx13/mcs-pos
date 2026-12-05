<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4>Detail Perangkat</h4>
            <p class="text-muted mb-0">
                Informasi perangkat dan riwayat servis
            </p>
        </div>

        <div class="d-flex gap-2">
            <?php if (auth()->user()->can('servis.manage')): ?>
                <a href="<?= site_url('perangkat/edit/' . $perangkat['id']) ?>" class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i> Edit Perangkat
                </a>
            <?php endif; ?>
            <?php if (auth()->user()->can('users.manage')): ?>
                <form action="<?= site_url('perangkat/hapus/' . $perangkat['id']) ?>"
                    method="post"
                    onsubmit="return confirm('Hapus data perangkat ini? Riwayat servis tetap tersimpan, tetapi tidak lagi terhubung ke perangkat ini.')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Hapus Data
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?= site_url('perangkat') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <strong>Identitas Perangkat</strong>
                </div>

                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Kode Perangkat</th>
                            <td>
                                <strong><?= esc($perangkat['kode_perangkat']) ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td><?= esc($perangkat['jenis_perangkat']) ?></td>
                        </tr>
                        <tr>
                            <th>Merek</th>
                            <td><?= esc($perangkat['merek'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Tipe</th>
                            <td><?= esc($perangkat['tipe'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Serial Number</th>
                            <td><?= esc($perangkat['serial_number'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td><?= esc($perangkat['keterangan'] ?? '-') ?></td>
                        </tr>
                    </table>

                    <a
                        href="<?= site_url('servis/cetak-qr-perangkat/' . $perangkat['id']) ?>"
                        target="_blank"
                        class="btn btn-primary btn-sm"
                    >
                        <i class="fas fa-qrcode"></i> Cetak QR
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <strong>Foto Permanen Perangkat</strong>
                </div>

                <div class="card-body">
                    <?php if (!empty($foto)): ?>
                        <div class="row">
                    <?php foreach ($foto as $item): ?>
                        <div class="col-md-4 col-6 mb-3">
                            <div class="card h-100 shadow-sm">

                                    <a
                                        href="#"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalFoto"
                                        data-foto="<?= site_url('perangkat/foto/' . $item['id']) ?>"
                                        onclick="tampilkanFoto(this); return false;"
                                    >
                                    <img
                                        src="<?= site_url('perangkat/foto/' . $item['id']) ?>"
                                        class="card-img-top"
                                        alt="Foto perangkat"
                                        style="height: 160px; object-fit: cover;"
                                        loading="lazy"
                                    >
                                </a>

                                <div class="card-body p-2">
                                    <small class="text-muted">
                                        <?= esc($item['keterangan'] ?? 'Foto perangkat') ?>
                                    </small>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">
                            Belum ada dokumentasi foto permanen.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content bg-dark">

                        <div class="modal-header border-0">
                            <h5 class="modal-title text-white">Foto Perangkat</h5>
                            <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body text-center">
                            <img
                                id="gambarBesar"
                                src=""
                                class="img-fluid rounded"
                                style="max-height: 80vh;"
                                alt="Foto perangkat"
                            >
                        </div>

                    </div>
                </div>
            </div>            
        </div>

    </div>

    <div class="card mt-3">
        <div class="card-header">
            <strong>Riwayat Servis Perangkat</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No. Servis</th>
                        <th>Tanggal Masuk</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($riwayat)): ?>
                        <?php foreach ($riwayat as $item): ?>
                            <tr>
                                <td><?= esc($item['no_servis'] ?? $item['id']) ?></td>
                                <td><?= esc($item['tanggal_masuk'] ?? '-') ?></td>
                                <td><?= esc($item['keluhan'] ?? '-') ?></td>
                                <td><?= esc($item['status'] ?? '-') ?></td>
                                <td>
                                    <a
                                        href="<?= site_url('servis/detail/' . $item['id']) ?>"
                                        class="btn btn-info btn-sm"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada riwayat servis.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- DOKUMENTASI FOTO SETIAP TRANSAKSI SERVIS -->
    <div class="card mt-3">
        <div class="card-header">
            <strong>
                <i class="fas fa-images"></i>
                Dokumentasi Foto Riwayat Servis
            </strong>
        </div>

        <div class="card-body">

            <?php if (!empty($riwayat)): ?>

                <?php foreach ($riwayat as $transaksi): ?>

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between flex-wrap mb-3">
                            <div>
                                <strong>
                                    Servis #<?= esc($transaksi['no_servis'] ?? $transaksi['id']) ?>
                                </strong>
                                <div class="text-muted small">
                                    <?= esc($transaksi['tanggal_masuk'] ?? '-') ?>
                                </div>
                            </div>

                            <span class="badge bg-info">
                                <?= esc($transaksi['status'] ?? '-') ?>
                            </span>
                        </div>

                        <?php
                        $fotoTransaksi = $fotoServis[$transaksi['id']] ?? [];
                        ?>

                        <?php if (!empty($fotoTransaksi)): ?>

                            <div class="row">

                                <?php foreach ($fotoTransaksi as $itemFoto): ?>

                                    <div class="col-md-3 col-6 mb-3">

                                        <div class="card h-100 shadow-sm">

                                            <a
                                                href="#"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalFoto"
                                                data-foto="<?= site_url('perangkat/foto-servis/' . $itemFoto['id']) ?>"
                                                onclick="tampilkanFoto(this); return false;"
                                            >
                                                <img
                                                    src="<?= site_url('perangkat/foto-servis/' . $itemFoto['id']) ?>"
                                                    class="card-img-top"
                                                    alt="Foto servis"
                                                    style="height: 150px; object-fit: cover;"
                                                    loading="lazy"
                                                >
                                            </a>

                                            <div class="card-body p-2">
                                                <small class="text-muted">
                                                    <?= esc($itemFoto['keterangan'] ?? 'Dokumentasi servis') ?>
                                                </small>
                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <p class="text-muted mb-0">
                                Belum ada foto dokumentasi untuk transaksi ini.
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-muted mb-0">
                    Belum ada riwayat servis.
                </p>

            <?php endif; ?>

        </div>
    </div>    
</div>


<script>
function tampilkanFoto(element) {
    const url = element.getAttribute('data-foto');
    document.getElementById('gambarBesar').src = url;
}
</script>

<?= $this->endSection() ?>