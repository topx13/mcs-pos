<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$statusClass = [
    'Diterima'             => 'secondary',
    'Pemeriksaan'          => 'info',
    'Menunggu Persetujuan' => 'warning',
    'Dalam Pengerjaan'     => 'primary',
    'Selesai'              => 'success',
    'Diambil'        => 'dark',
    'Batal'                => 'danger',
];

$status = $servis['status'] ?? 'Diterima';
$badge = $statusClass[$status] ?? 'secondary';
$statusPembayaran = $statusPembayaran ?? 'Belum Bayar';

$badgePembayaran = [
    'Belum Bayar' => 'danger',
    'Belum Lunas' => 'warning',
    'Hutang'       => 'danger',
    'Kelebihan Bayar' => 'info',
    'Lunas'        => 'success',
];

$badgePembayaranClass = $badgePembayaran[$statusPembayaran] ?? 'secondary';
?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Servis</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= site_url('servis') ?>">Manajemen Servis</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Servis</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- HEADER SERVIS -->
        <div class="card card-primary card-outline mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h4 class="fw-bold mb-1">
                            <small class="text-muted">No. Servis :</small>
                            <?= esc($servis['no_servis']) ?>
                        </h4>
                        <h4 class="fw-bold mb-1">
                            <small class="text-muted">No. Perangkat :</small>
                            <?= esc($servis['kode_perangkat'] ?? '-') ?>
                        </h4>

                        <small class="text-muted">
                            Tanggal Masuk:
                            <?= date('d/m/Y H:i', strtotime($servis['tanggal_masuk'])) ?>
                        </small>
                    </div>

                    <div class="text-end">
                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                            <span class="badge text-bg-<?= $badge ?> fs-6">
                                <?= esc($status) ?>
                            </span>

                            <span class="badge text-bg-<?= $badgePembayaranClass ?> fs-6">
                                <?= esc($statusPembayaran) ?>
                            </span>
                        </div>
                        <div class="mt-2">
                            <?php if (auth()->user()->can('users.manage')): ?>
                                <form action="<?= site_url('servis/hapus/' . $servis['id']) ?>"
                                    method="post" class="d-inline"
                                    onsubmit="return confirm('Hapus data servis ini beserta pembayaran dan seluruh riwayat terkait? Spare part akan dikembalikan ke stok kecuali servis berstatus Diambil.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash me-1"></i>
                                        Hapus Data Servis
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a href="<?= site_url('servis') ?>"
                                class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">

            <!-- KOLOM KIRI -->
            <div class="col-lg-8">

                <!-- DATA PELANGGAN -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-person me-2"></i>
                            Informasi Pelanggan
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nama Pelanggan</small>
                                <div class="fw-bold">
                                    <?= esc($servis['nama_pelanggan'] ?? '-') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nomor HP / WhatsApp</small>

                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold">
                                        <?= esc($servis['no_hp'] ?? '-') ?>
                                    </span>

                                    <?php
                                        $nomorWA = preg_replace(
                                            '/[^0-9]/',
                                            '',
                                            $servis['no_hp'] ?? ''
                                        );

                                        // Normalisasi nomor Indonesia
                                        if (str_starts_with($nomorWA, '0')) {
                                            $nomorWA = '62' . substr($nomorWA, 1);
                                        } elseif (str_starts_with($nomorWA, '8')) {
                                            $nomorWA = '62' . $nomorWA;
                                        }
                                    ?>

                                    <?php if (!empty($nomorWA)): ?>
                                        <a href="https://wa.me/<?= esc($nomorWA) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-success btn-sm"
                                        title="Hubungi pelanggan melalui WhatsApp">

                                            <i class="bi bi-whatsapp me-1"></i>
                                            WhatsApp
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Email</small>
                                <div>
                                    <?= esc($servis['email'] ?? '-') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Alamat</small>
                                <div>
                                    <?= esc($servis['alamat'] ?? '-') ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- DATA PERANGKAT -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-laptop me-2"></i>
                            Informasi Perangkat
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Jenis Perangkat</small>
                                <div class="fw-bold">
                                    <?= esc($servis['jenis_perangkat']) ?>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Merek</small>
                                <div class="fw-bold">
                                    <?= esc($servis['nama_merek'] ?: ($servis['merek'] ?: '-')) ?>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Tipe / Model</small>
                                <div class="fw-bold">
                                    <?= esc($servis['tipe'] ?: '-') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Serial Number</small>
                                <div>
                                    <?= esc($servis['serial_number'] ?: '-') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Kelengkapan</small>
                                <div>
                                    <?= esc($servis['kelengkapan'] ?: '-') ?>
                                </div>
                            </div>

                            <div class="col-12">
                                <small class="text-muted">Keluhan Pelanggan</small>
                                <div class="border rounded p-3 bg-body-tertiary">
                                    <?= nl2br(esc($servis['keluhan'])) ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <!-- DOKUMENTASI FOTO SERVIS -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-camera me-2"></i>
                            Dokumentasi Foto Servis
                        </h3>
                        <span class="badge text-bg-primary float-end">
                            <?= count($fotoServis ?? []) ?> Foto
                        </span>
                    </div>

                    <div class="card-body">
                        <?php if (!empty($fotoServis)): ?>
                            <div class="row g-3">
                                <?php foreach ($fotoServis as $foto): ?>
                                    <div class="col-6 col-md-4">
                                        <div class="border rounded p-2 h-100">

                                            <a href="#"
                                            class="d-block"
                                            onclick="tampilkanFotoServis('<?= site_url('servis/foto/' . $foto['id']) ?>'); return false;">

                                                <img
                                                    src="<?= site_url('servis/foto/' . $foto['id']) ?>"
                                                    class="img-fluid rounded"
                                                    style="width:100%; height:160px; object-fit:cover; cursor:zoom-in;"
                                                    alt="Dokumentasi servis"
                                                    loading="lazy">
                                            </a>

                                            <div class="mt-2">
                                                <div class="fw-semibold small">
                                                    <i class="bi bi-person-circle me-1"></i>
                                                    <?= esc($foto['nama_pengunggah'] ?? 'Tidak diketahui') ?>
                                                </div>

                                                <small class="text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?php if (!empty($foto['created_at'])): ?>
                                                        <?= date('d/m/Y H:i', strtotime($foto['created_at'])) ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </small>
                                            </div>

                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-camera fs-1 d-block mb-2"></i>
                                Belum ada dokumentasi foto servis.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- PEMERIKSAAN -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Hasil Pemeriksaan
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if (
                            auth()->user()->can('servis.manage')
                            && ($servis['persetujuan_pelanggan'] ?? 'Belum') !== 'Disetujui'
                            && in_array($servis['status'], ['Diterima', 'Pemeriksaan', 'Menunggu Persetujuan'])
                        ): ?>
                            <div class="d-flex gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPemeriksaan">
                                    <i class="bi bi-pencil-square me-1"></i>Edit Hasil Pemeriksaan
                                </button>
                                <?php if (!empty($servis['diagnosa'])): ?>
                                    <form method="post" action="<?= site_url('servis/pemeriksaan/hapus/' . $servis['id']) ?>" onsubmit="return confirm('Hapus hasil pemeriksaan dan estimasi?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>



                        <div class="mb-3">
                            <small class="text-muted">Diagnosis Teknisi</small>

                            <div class="border rounded p-3">
                                <?= !empty($servis['diagnosa'])
                                    ? nl2br(esc($servis['diagnosa']))
                                    : '<span class="text-muted">Belum ada pemeriksaan.</span>' ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">Estimasi Biaya</small>
                                <h5 class="fw-bold">
                                    Rp <?= number_format((float) $servis['estimasi_biaya'], 2, ',', '.') ?>
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Biaya Servis</small>
                                <h5 class="fw-bold">
                                    Rp <?= number_format((float) ($totalBiayaJasa ?? 0), 0, ',', '.') ?>
                                </h5>
                            </div>
                        </div>

                        <hr>

                        <!-- PERSETUJUAN PELANGGAN -->
                        <div class="mt-3">
                            <small class="text-muted">Persetujuan Pelanggan</small>

                            <?php
                            $persetujuan = $servis['persetujuan_pelanggan'] ?? 'Belum';

                            $persetujuanClass = [
                                'Belum'     => 'secondary',
                                'Disetujui' => 'success',
                                'Ditolak'   => 'danger',
                            ];

                            $badgePersetujuan = $persetujuanClass[$persetujuan] ?? 'secondary';
                            ?>

                            <div class="mt-1 mb-3">
                                <span class="badge text-bg-<?= $badgePersetujuan ?> fs-6">
                                    <?= esc($persetujuan) ?>
                                </span>
                            </div>

                            <?php if ($servis['status'] === 'Menunggu Persetujuan'): ?>
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Menunggu keputusan pelanggan. Gunakan tombol pada
                                    panel Aksi Servis untuk mencatat persetujuan.
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

                <!-- RIWAYAT SESI PENGERJAAN -->
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-tools me-2"></i>
                            Riwayat Sesi Pengerjaan
                        </h3>

                        <span class="badge text-bg-primary">
                            <?= count($pengerjaan ?? []) ?> Sesi
                        </span>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($pengerjaan)): ?>

                            <div class="list-group list-group-flush">

                                <?php foreach ($pengerjaan as $item): ?>
                                    <div class="list-group-item px-0 py-3">

                                        <div class="d-flex justify-content-between flex-wrap gap-2">
                                            <strong>
                                                Sesi Pengerjaan #<?= $item['nomor_pengerjaan'] ?>
                                            </strong>

                                            <span class="text-muted small">
                                                <?= date(
                                                    'd/m/Y H:i',
                                                    strtotime($item['tanggal_pengerjaan'])
                                                ) ?>
                                            </span>
                                        </div>

                                        <div class="mt-2">
                                            <?= nl2br(esc($item['hasil_pengerjaan'])) ?>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                                            <small class="text-muted">
                                                <i class="bi bi-person-circle me-1"></i>
                                                <?= esc($item['nama_teknisi'] ?? 'Tidak diketahui') ?>
                                            </small>

                                            <strong class="text-primary">
                                                Rp <?= number_format(
                                                    (float) $item['biaya_jasa'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ) ?>
                                            </strong>
                                        </div>

                                    </div>
                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="text-center text-muted py-4">
                                <i class="bi bi-tools fs-1 d-block mb-2"></i>
                                Belum ada sesi pengerjaan.
                            </div>

                        <?php endif; ?>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Biaya Jasa</strong>
                            <h5 class="fw-bold text-primary mb-0">
                                Rp <?= number_format(
                                    (float) ($totalBiayaJasa ?? 0),
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </h5>
                        </div>

                    </div>
                </div>

                <!-- DAFTAR SPARE PART YANG DIGUNAKAN -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-box-seam me-2"></i>
                            Spare Part yang Digunakan
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($sparepart)): ?>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Nama Spare Part</th>
                                            <th width="12%" class="text-center">Qty</th>
                                            <th width="18%" class="text-end">Harga</th>
                                            <th width="18%" class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $totalSparepart = 0;
                                        ?>

                                        <?php foreach ($sparepart as $index => $item): ?>
                                            <?php
                                            $totalSparepart += (float) $item['subtotal'];
                                            ?>

                                            <tr>
                                                <td><?= $index + 1 ?></td>

                                                <td>
                                                    <div class="fw-bold">
                                                        <?= esc($item['nama_item']) ?>
                                                    </div>

                                                    <?php if (!empty($item['keterangan'])): ?>
                                                        <small class="text-muted">
                                                            <?= esc($item['keterangan']) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>

                                                <td class="text-center">
                                                    <?= rtrim(rtrim(number_format((float) $item['qty'], 2, ',', '.'), '0'), ',') ?>
                                                </td>

                                                <td class="text-end">
                                                    Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?>
                                                </td>

                                                <td class="text-end fw-bold">
                                                    Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>
                                    </tbody>

                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4" class="text-end">
                                                Total Spare Part
                                            </th>
                                            <th class="text-end text-primary">
                                                Rp <?= number_format($totalSparepart, 0, ',', '.') ?>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        <?php else: ?>

                            <div class="text-center text-muted py-3">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Belum ada spare part yang digunakan.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>
                
                <!-- RIWAYAT PEMBAYARAN -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Pembayaran
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($pembayaran)): ?>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Jenis</th>
                                            <th>Metode</th>
                                            <th class="text-end">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pembayaran as $index => $bayar): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td>
                                                    <?= date('d/m/Y H:i', strtotime($bayar['tanggal_bayar'])) ?>
                                                </td>
                                                <td><?= esc($bayar['jenis_pembayaran']) ?></td>
                                                <td><?= esc($bayar['metode_pembayaran']) ?></td>
                                                <td class="text-end fw-bold">
                                                    Rp <?= number_format((float) $bayar['nominal'], 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                        <?php else: ?>

                            <div class="text-center text-muted py-3">
                                <i class="bi bi-wallet2 fs-3 d-block mb-2"></i>
                                Belum ada pembayaran.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

                <!-- RIWAYAT -->
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h3 class="card-title fw-bold mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Riwayat Servis
                        </h3>
                        <?php if (auth()->user()->can('servis.manage')): ?>
                            <div class="d-flex flex-wrap gap-1">
                                <?php if (in_array($servis['status'], ['Diterima', 'Pemeriksaan'], true)): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPemeriksaan"><i class="bi bi-clipboard-check me-1"></i>Pemeriksaan</button>
                                <?php endif; ?>
                                <?php if ($servis['status'] === 'Dalam Pengerjaan'): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPengerjaan"><i class="bi bi-plus-lg me-1"></i>Sesi</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalSparepart"><i class="bi bi-plus-lg me-1"></i>Spare Part</button>
                                <?php elseif ($servis['status'] === 'Selesai'): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalSparepart"><i class="bi bi-plus-lg me-1"></i>Spare Part</button>
                                <?php endif; ?>
                                <?php if (($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui' && in_array($servis['status'], ['Dalam Pengerjaan','Selesai','Diambil']) && (($batasPembayaran ?? 0) > 0 || $sisaTagihan <= 0)): ?>
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalPembayaran"><i class="bi bi-plus-lg me-1"></i>Pembayaran</button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($riwayat)): ?>

                            <div class="list-group list-group-flush">

                                <?php foreach ($riwayat as $r): ?>
                                    <div class="list-group-item px-0">

                                        <div class="d-flex justify-content-between flex-wrap">
                                            <strong>
                                                <?= esc($r['status_baru']) ?>
                                            </strong>

                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?>
                                            </small>
                                        </div>

                                        <small class="text-muted">
                                            Oleh: <?= esc($r['username'] ?? 'Sistem') ?>
                                        </small>

                                        <?php if (!empty($r['keterangan'])): ?>
                                            <div class="mt-1">
                                                <?= esc($r['keterangan']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (auth()->user()->can('servis.manage') && !empty($r['jenis_aktivitas']) && ($servis['status'] !== 'Diambil' || $r['jenis_aktivitas'] === 'pembayaran')): ?>
                                            <div class="mt-2 d-flex flex-wrap gap-2 align-items-start">
                                                <?php if ($r['jenis_aktivitas'] === 'pemeriksaan'): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPemeriksaan">Edit Pemeriksaan</button>
                                                    <form method="post" action="<?= site_url('servis/pemeriksaan/hapus/' . $servis['id']) ?>" onsubmit="return confirm('Hapus hasil pemeriksaan dan estimasi?')">
                                                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus Pemeriksaan</button>
                                                    </form>
                                                <?php elseif ($r['jenis_aktivitas'] === 'pengerjaan'): ?>
                                                    <?php foreach ($pengerjaan as $editItem): if ((int)$editItem['id'] !== (int)$r['id']) continue; ?>
                                                        <details class="w-100"><summary class="small text-primary" style="cursor:pointer">Edit sesi pengerjaan</summary>
                                                            <form method="post" action="<?= site_url('servis/pengerjaan/edit/' . $servis['id'] . '/' . $editItem['id']) ?>" class="border rounded p-3 mt-2">
                                                                <?= csrf_field() ?>
                                                                <label class="form-label">Hasil pengerjaan</label>
                                                                <textarea name="hasil_pengerjaan" class="form-control mb-2" rows="3" required><?= esc($editItem['hasil_pengerjaan']) ?></textarea>
                                                                <label class="form-label">Biaya jasa (Rp)</label>
                                                                <input type="number" name="biaya_jasa" class="form-control mb-2" min="0" step="1" value="<?= esc($editItem['biaya_jasa']) ?>" required>
                                                                <button class="btn btn-sm btn-primary">Simpan Perubahan</button>
                                                            </form>
                                                        </details>
                                                        <form method="post" action="<?= site_url('servis/pengerjaan/hapus/' . $servis['id'] . '/' . $editItem['id']) ?>" onsubmit="return confirm('Hapus sesi pengerjaan ini?')">
                                                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus Sesi</button>
                                                        </form>
                                                    <?php endforeach; ?>
                                                <?php elseif ($r['jenis_aktivitas'] === 'sparepart'): ?>
                                                    <?php foreach ($sparepart as $editItem): if ((int)$editItem['id'] !== (int)$r['id']) continue; ?>
                                                        <details><summary class="small text-primary" style="cursor:pointer">Edit spare part</summary>
                                                            <form method="post" action="<?= site_url('servis/sparepart/edit/' . $servis['id'] . '/' . $editItem['id']) ?>" class="border rounded p-3 mt-2">
                                                                <?= csrf_field() ?>
                                                                <div class="small fw-semibold mb-2"><?= esc($editItem['nama_item']) ?> · Harga Rp <?= number_format((float)$editItem['harga'],0,',','.') ?></div>
                                                                <label class="form-label">Jumlah</label><input type="number" name="qty" class="form-control mb-2" min="1" step="1" value="<?= esc($editItem['qty']) ?>" required>
                                                                <label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control mb-2" rows="2"><?= esc($editItem['keterangan'] ?? '') ?></textarea>
                                                                <button class="btn btn-sm btn-primary">Simpan Perubahan</button>
                                                            </form>
                                                        </details>
                                                        <form method="post" action="<?= site_url('servis/sparepart/hapus/' . $servis['id'] . '/' . $editItem['id']) ?>" onsubmit="return confirm('Hapus spare part dan kembalikan stok?')">
                                                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus Spare Part</button>
                                                        </form>
                                                    <?php endforeach; ?>
                                                <?php elseif ($r['jenis_aktivitas'] === 'pembayaran'): ?>
                                                    <?php foreach ($pembayaran as $editItem): if ((int)$editItem['id'] !== (int)$r['id']) continue; ?>
                                                        <details class="w-100"><summary class="small text-primary" style="cursor:pointer">Edit penerimaan pembayaran</summary>
                                                            <form method="post" action="<?= site_url('servis/pembayaran/edit/' . $servis['id'] . '/' . $editItem['id']) ?>" class="border rounded p-3 mt-2">
                                                                <?= csrf_field() ?>
                                                                <label class="form-label">Nominal (Rp)</label><input type="number" name="nominal" class="form-control mb-2" min="1" step="1" value="<?= esc($editItem['nominal']) ?>" required>
                                                                <label class="form-label">Metode</label><select name="metode_pembayaran" class="form-select mb-2"><?php foreach (['Tunai','Transfer','QRIS','Debit','Lainnya'] as $metodeEdit): ?><option value="<?= $metodeEdit ?>" <?= $editItem['metode_pembayaran'] === $metodeEdit ? 'selected' : '' ?>><?= $metodeEdit ?></option><?php endforeach; ?></select>
                                                                <label class="form-label">Referensi</label><input name="referensi" class="form-control mb-2" value="<?= esc($editItem['referensi'] ?? '') ?>">
                                                                <label class="form-label">Catatan</label><textarea name="catatan" class="form-control mb-2" rows="2"><?= esc($editItem['catatan'] ?? '') ?></textarea>
                                                                <button class="btn btn-sm btn-primary">Simpan Perubahan</button>
                                                            </form>
                                                        </details>
                                                        <form method="post" action="<?= site_url('servis/pembayaran/hapus/' . $servis['id'] . '/' . $editItem['id']) ?>" onsubmit="return confirm('Hapus transaksi pembayaran ini?')">
                                                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus Pembayaran</button>
                                                        </form>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="text-center text-muted py-3">
                                Belum ada riwayat servis.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN -->
            <div class="col-lg-4">

                <!-- CETAK DOKUMEN -->
                <div class="card card-secondary card-outline mb-3 shadow-sm">

                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-printer me-2"></i>
                            Cetak Dokumen
                        </h3>
                    </div>

                    <div class="card-body p-3">

                        <div class="d-grid gap-2">

                            <!-- NOTA SERVIS -->
                            <a href="<?= site_url('servis/cetak-nota/' . $servis['id']) ?>"
                                target="_blank"
                                class="btn btn-outline-primary d-flex align-items-center text-start py-2 px-3">

                                <i class="bi bi-receipt fs-5 me-3"></i>

                                <span class="flex-grow-1">
                                    <span class="d-block fw-semibold">
                                        Nota / Faktur Servis
                                    </span>
                                    <small class="text-muted">
                                        Cetak rincian biaya dan pembayaran
                                    </small>
                                </span>

                                <i class="bi bi-box-arrow-up-right ms-2"></i>
                            </a>

                            <!-- TANDA TERIMA -->
                            <a href="<?= site_url('servis/cetak-tanda-terima/' . $servis['id']) ?>"
                                target="_blank"
                                class="btn btn-outline-success d-flex align-items-center text-start py-2 px-3">

                                <i class="bi bi-clipboard-check fs-5 me-3"></i>

                                <span class="flex-grow-1">
                                    <span class="d-block fw-semibold">
                                        Tanda Terima Servis
                                    </span>
                                    <small class="text-muted">
                                        Bukti penerimaan perangkat
                                    </small>
                                </span>

                                <i class="bi bi-box-arrow-up-right ms-2"></i>
                            </a>

                            <!-- BAST -->
                            <?php if (
                                in_array($servis['status'], ['Selesai', 'Diambil'])
                                && auth()->user()->can('servis.manage')
                            ): ?>

                                <a href="<?= site_url('servis/cetak-bast/' . $servis['id']) ?>"
                                    target="_blank"
                                    class="btn btn-outline-dark d-flex align-items-center text-start py-2 px-3">

                                    <i class="bi bi-file-earmark-check fs-5 me-3"></i>

                                    <span class="flex-grow-1">
                                        <span class="d-block fw-semibold">
                                            Berita Acara Serah Terima
                                        </span>
                                        <small class="text-muted">
                                            Dokumen resmi penyerahan perangkat
                                        </small>
                                    </span>

                                    <i class="bi bi-box-arrow-up-right ms-2"></i>
                                </a>

                            <?php endif; ?>

                        </div>

                        <div class="border-top mt-3 pt-2">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Dokumen akan dibuka pada tab baru untuk dicetak.
                            </small>
                        </div>

                    </div>
                </div>
    
                <!-- PANEL AKSI SERVIS -->
                <div class="card card-primary card-outline mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-lightning-charge me-2"></i>
                            Aksi Servis
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if (auth()->user()->can('servis.manage')): ?>

                            <?php if (in_array($servis['status'], ['Diterima', 'Pemeriksaan', 'Menunggu Persetujuan', 'Dalam Pengerjaan', 'Selesai'], true)): ?>
                                <button type="button"
                                    class="btn btn-outline-danger w-100 mb-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBatalServis">
                                    <i class="bi bi-x-octagon me-2"></i>
                                    Batal Servis
                                </button>
                            <?php endif; ?>

                            <?php if (in_array($servis['status'], ['Diterima', 'Pemeriksaan'])): ?>
                                <button type="button"
                                    class="btn btn-primary w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPemeriksaan">
                                    <i class="bi bi-clipboard-check me-2"></i>
                                    Pemeriksaan Perangkat
                                </button>
                            <?php endif; ?>

                            <?php if ($servis['status'] === 'Menunggu Persetujuan'): ?>

                                <button type="button"
                                    class="btn btn-success w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSetujuiEstimasi">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Setujui Estimasi
                                </button>

                                <button type="button"
                                    class="btn btn-outline-danger w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTolakEstimasi">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Tolak Estimasi
                                </button>

                            <?php endif; ?>

                            <?php if ($servis['status'] === 'Dalam Pengerjaan'): ?>
                                <button type="button"
                                    class="btn btn-primary w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTambahPengerjaan">
                                    <i class="bi bi-tools me-2"></i>
                                    Tambah Sesi Pengerjaan
                                </button>

                                <button type="button"
                                    class="btn btn-outline-primary w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSparepart">
                                    <i class="bi bi-box-seam me-2"></i>
                                    Tambah Spare Part
                                </button>

                                <button type="button"
                                    class="btn btn-success w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSelesaikanServis">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Selesaikan Servis
                                </button>
                            <?php endif; ?>

                            <?php if (
                                ($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui'
                                && in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai', 'Diambil'])
                            ): ?>
                                <button type="button"
                                    class="btn btn-success w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPembayaran">
                                    <i class="bi bi-cash-coin me-2"></i>
                                    Catat Pembayaran
                                </button>
                            <?php endif; ?>

                            <!-- SERAH TERIMA BARANG -->

                            <?php if ($servis['status'] === 'Diambil'): ?>

                                <div class="alert alert-success mb-0">
                                    <div class="fw-semibold mb-2">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Barang sudah diserahkan kepada pelanggan.
                                    </div>

                                    <?php if (!empty($servis['tanggal_diambil'])): ?>
                                        <div class="small">
                                            <strong>Tanggal Diambil:</strong>
                                            <?= date('d/m/Y H:i', strtotime($servis['tanggal_diambil'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            <?php elseif (
                                in_array($servis['status'], ['Selesai', 'Batal'], true)
                                && auth()->user()->can('servis.manage')
                            ): ?>

                                <?php if ($servis['status'] === 'Batal'): ?>
                                    <div class="alert alert-secondary">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Servis telah dibatalkan. Jika unit belum diambil, proses pengambilan tetap dapat dicatat melalui tombol di bawah.
                                    </div>
                                <?php elseif ($sisaTagihan > 0): ?>
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        Barang boleh diserahkan. Sisa tagihan akan dicatat sebagai hutang.

                                        <div class="mt-2">
                                            <strong>Sisa Hutang:</strong>
                                            Rp <?= number_format($sisaTagihan, 0, ',', '.') ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-success">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Pembayaran sudah lunas. Barang siap diserahkan.
                                    </div>
                                <?php endif; ?>

                                <button type="button"
                                    class="btn btn-success w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalKonfirmasiSerahTerima">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Konfirmasi Serah Terima
                                </button>

                            <?php endif; ?>

                        <?php else: ?>
                            <div class="text-muted small">
                                Anda tidak memiliki izin untuk mengelola servis.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- PEMBAYARAN SERVIS -->
                <div class="card card-success card-outline mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-wallet2 me-2"></i>
                            Pembayaran Servis
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php
                        $badgePembayaran = [
                            'Belum Bayar' => 'danger',
                            'Belum Lunas' => 'warning',
                            'Hutang'       => 'danger',
                            'Kelebihan Bayar' => 'info',
                            'Lunas'        => 'success',
                        ];
                        ?>

                        <div class="mb-3">
                            <small class="text-muted">Biaya Jasa</small>
                            <div class="fw-bold">
                                Rp <?= number_format((float) ($totalBiayaJasa ?? 0), 0, ',', '.') ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Total Spare Part</small>
                            <div class="fw-bold">
                                Rp <?= number_format((float) $totalSparepart, 0, ',', '.') ?>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <small class="text-muted">Total Tagihan</small>
                            <h4 class="fw-bold text-primary mb-0">
                                Rp <?= number_format((float) $totalTagihan, 0, ',', '.') ?>
                            </h4>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Total Dibayar</small>
                            <h5 class="fw-bold text-success mb-0">
                                Rp <?= number_format((float) $totalPembayaran, 0, ',', '.') ?>
                            </h5>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Sisa Tagihan</small>
                            <h5 class="fw-bold text-danger mb-0">
                                Rp <?= number_format((float) ($batasPembayaran ?? $sisaTagihan), 0, ',', '.') ?>
                            </h5>
                        </div>

                        <hr>

                        <?php if (
                            ($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui'
                            && in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai', 'Diambil'])
                            && (($batasPembayaran ?? $sisaTagihan) > 0 || $sisaTagihan <= 0)
                            && auth()->user()->can('servis.manage')
                        ): ?>

                            <div class="alert alert-info mt-3 mb-0 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Pembayaran dapat dicatat kapan saja setelah estimasi disetujui.
                                Saat pengerjaan berlangsung, gunakan DP atau Angsuran.
                            </div>

                        <?php elseif (($servis['persetujuan_pelanggan'] ?? 'Belum') !== 'Disetujui'): ?>

                            <div class="alert alert-info mt-3 mb-0 small">
                                Pembayaran dapat dicatat setelah pelanggan menyetujui estimasi.
                            </div>

                        <?php elseif ($statusPembayaran === 'Hutang'): ?>

                            <div class="alert alert-warning mt-3 mb-0 small">
                                Barang sudah diambil. Sisa tagihan masih tercatat sebagai hutang pelanggan.
                            </div>

                        <?php elseif ($statusPembayaran === 'Lunas'): ?>

                            <div class="alert alert-success mt-3 mb-0 small">
                                <i class="bi bi-check-circle me-1"></i>
                                Pembayaran sudah lunas.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

                
                <!-- TEKNISI -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-people me-2"></i>
                            Tim Teknisi
                        </h3>
                    </div>

                    <div class="card-body">

                        <small class="text-muted">Penanggung Jawab</small>

                        <div class="fw-bold mb-3">
                            <i class="bi bi-person-badge me-1"></i>
                            <?= esc($servis['nama_teknisi'] ?? 'Belum ditentukan') ?>
                        </div>

                        <hr>

                        <small class="text-muted">Teknisi yang Terlibat</small>

                        <?php if (!empty($teknisi)): ?>

                            <?php foreach ($teknisi as $t): ?>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span><?= esc($t['username'] ?? '-') ?></span>

                                    <span class="badge text-bg-secondary">
                                        <?= esc($t['peran']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="text-muted small mt-2">
                                Belum ada teknisi yang ditugaskan.
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

                <!-- CATATAN -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="bi bi-sticky me-2"></i>
                            Catatan Internal
                        </h3>
                    </div>

                    <div class="card-body">
                        <?= !empty($servis['catatan'])
                            ? nl2br(esc($servis['catatan']))
                            : '<span class="text-muted">Belum ada catatan.</span>' ?>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- MODAL PEMERIKSAAN -->
<?php if (
    in_array($servis['status'], ['Diterima', 'Pemeriksaan', 'Menunggu Persetujuan'])
    && ($servis['persetujuan_pelanggan'] ?? 'Belum') !== 'Disetujui'
    && auth()->user()->can('servis.manage')
): ?>
<div class="modal fade" id="modalPemeriksaan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/pemeriksaan/' . $servis['id']) ?>">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Pemeriksaan Perangkat
                    </h5>
                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Diagnosis Teknisi
                        </label>
                        <textarea name="diagnosa"
                            class="form-control"
                            rows="4"
                            required><?= esc($servis['diagnosa'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Estimasi Biaya (Rp)
                        </label>
                        <input type="text"
                            name="estimasi_biaya"
                            id="estimasi_biaya"
                            class="form-control"
                            inputmode="numeric"
                            value="<?= esc(number_format((float) ($servis['estimasi_biaya'] ?? 0), 0, ',', '.')) ?>"
                            required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Pemeriksaan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL LIGHTBOX FOTO SERVIS -->
<div class="modal fade" id="modalFotoServis" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content bg-dark">
                            <div class="modal-header border-0">
                                <button type="button"
                                        class="btn-close btn-close-white ms-auto"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center pt-0">
                                <img id="gambarModalServis"
                                    src=""
                                    class="img-fluid rounded"
                                    style="max-height:80vh;"
                                    alt="Dokumentasi servis">
                            </div>
                        </div>
                    </div>
</div>

<!-- MODAL TAMBAH SESI PENGERJAAN -->
<div class="modal fade" id="modalTambahPengerjaan" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form method="post"
                                action="<?= site_url('servis/pengerjaan/' . $servis['id']) ?>">

                                <?= csrf_field() ?>

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">
                                        <i class="bi bi-tools me-2"></i>
                                        Tambah Sesi Pengerjaan
                                    </h5>

                                    <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            Hasil / Tindakan Pengerjaan
                                        </label>

                                        <textarea name="hasil_pengerjaan"
                                            class="form-control"
                                            rows="4"
                                            required
                                            placeholder="Tuliskan tindakan perbaikan yang dilakukan..."></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">
                                            Biaya Jasa (Rp)
                                        </label>

                                        <input type="number"
                                            name="biaya_jasa"
                                            class="form-control"
                                            min="0"
                                            step="1"
                                            value="0"
                                            required>
                                    </div>

                                    <div class="alert alert-info mb-0 small">
                                        Setiap sesi akan tersimpan sebagai riwayat tersendiri.
                                        Biaya jasa akan dijumlahkan otomatis.
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i>
                                        Simpan Sesi
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
</div>

<!-- MODAL SPAREPART -->
<?php if (
    in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai'], true)
    && auth()->user()->can('servis.manage')
): ?>
<div class="modal fade" id="modalSparepart" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">
                                    <i class="bi bi-box-seam me-2"></i>
                                    Tambah Spare Part
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">

                                <?php if (!empty($produk)): ?>

                                    <form method="post"
                                        action="<?= site_url('servis/sparepart/' . $servis['id']) ?>"
                                        id="formSparepart">

                                        <?= csrf_field() ?>

                                        <div id="sparepart-container">

                                            <!-- BARIS PRODUK PERTAMA -->
                                            <div class="sparepart-row border rounded p-3 mb-3">

                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <strong class="nomor-baris">Spare Part 1</strong>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Pilih Produk</label>
                                                    <select name="produk_id[]"
                                                        class="form-select sparepart-produk"
                                                        required>
                                                        <option value="">-- Pilih Spare Part --</option>

                                                        <?php foreach ($produk as $p): ?>
                                                            <option
                                                                value="<?= $p['id'] ?>"
                                                                data-harga="<?= $p['harga_jual'] ?>"
                                                                data-stok="<?= $p['stok'] ?>"
                                                                data-satuan="<?= esc($p['satuan']) ?>"
                                                                <?= (float) $p['stok'] <= 0 ? 'disabled' : '' ?>>
                                                                <?= esc($p['kode_produk']) ?> -
                                                                <?= esc($p['nama_produk']) ?>
                                                                (Stok: <?= $p['stok'] ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Harga Satuan (Rp)</label>
                                                        <input type="text"
                                                            class="form-control sparepart-harga"
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Stok Tersedia</label>
                                                        <input type="text"
                                                            class="form-control sparepart-stok"
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Jumlah Pemakaian</label>
                                                        <input type="number"
                                                            name="qty[]"
                                                            class="form-control sparepart-qty"
                                                            min="1"
                                                            step="1"
                                                            value="1"
                                                            disabled
                                                            required>

                                                        <small class="text-muted sparepart-satuan"></small>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Subtotal (Rp)</label>
                                                        <input type="text"
                                                            class="form-control sparepart-subtotal fw-bold"
                                                            readonly>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label">Keterangan</label>
                                                        <textarea name="keterangan[]"
                                                            class="form-control"
                                                            rows="2"
                                                            placeholder="Catatan penggunaan spare part..."></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- TEMPLATE BARIS PRODUK TAMBAHAN -->
                                        <template id="template-sparepart">
                                            <div class="sparepart-row border rounded p-3 mb-3">

                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <strong class="nomor-baris"></strong>

                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger hapus-sparepart">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Pilih Produk</label>
                                                    <select name="produk_id[]"
                                                        class="form-select sparepart-produk"
                                                        required>
                                                        <option value="">-- Pilih Spare Part --</option>

                                                        <?php foreach ($produk as $p): ?>
                                                            <option
                                                                value="<?= $p['id'] ?>"
                                                                data-harga="<?= $p['harga_jual'] ?>"
                                                                data-stok="<?= $p['stok'] ?>"
                                                                data-satuan="<?= esc($p['satuan']) ?>"
                                                                <?= (float) $p['stok'] <= 0 ? 'disabled' : '' ?>>
                                                                <?= esc($p['kode_produk']) ?> -
                                                                <?= esc($p['nama_produk']) ?>
                                                                (Stok: <?= $p['stok'] ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Harga Satuan (Rp)</label>
                                                        <input type="text"
                                                            class="form-control sparepart-harga"
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Stok Tersedia</label>
                                                        <input type="text"
                                                            class="form-control sparepart-stok"
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Jumlah Pemakaian</label>
                                                        <input type="number"
                                                            name="qty[]"
                                                            class="form-control sparepart-qty"
                                                            min="1"
                                                            step="1"
                                                            value="1"
                                                            disabled
                                                            required>

                                                        <small class="text-muted sparepart-satuan"></small>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Subtotal (Rp)</label>
                                                        <input type="text"
                                                            class="form-control sparepart-subtotal fw-bold"
                                                            readonly>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label">Keterangan</label>
                                                        <textarea name="keterangan[]"
                                                            class="form-control"
                                                            rows="2"
                                                            placeholder="Catatan penggunaan spare part..."></textarea>
                                                    </div>
                                                </div>

                                            </div>
                                        </template>

                                        <button type="button"
                                            id="tambah-baris-sparepart"
                                            class="btn btn-outline-primary mb-3">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Tambah Baris Produk
                                        </button>

                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Periksa semua produk dan jumlah pemakaian sebelum disimpan.
                                        </div>

                                        <div class="card bg-body-tertiary mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <strong>Total Spare Part</strong>
                                                    <h4 class="fw-bold mb-0 text-primary" id="sparepart-total">
                                                        Rp 0
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-1"></i>
                                            Simpan Semua Spare Part
                                        </button>

                                    </form>

                                    <hr class="my-4">

                                    
                                <?php else: ?>

                                    <div class="alert alert-warning mb-0">
                                        Belum ada produk aktif di inventori.
                                    </div>

                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
</div>
<?php endif; ?>

<!-- MODAL PEMBAYARAN -->
<?php if (
    ($servis['persetujuan_pelanggan'] ?? 'Belum') === 'Disetujui'
    && in_array($servis['status'], ['Dalam Pengerjaan', 'Selesai', 'Diambil'])
    && auth()->user()->can('servis.manage')
): ?>

<div class="modal fade" id="modalPembayaran" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/pembayaran/' . $servis['id']) ?>"
                onsubmit="return confirm('Simpan pembayaran ini?')">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-cash-coin me-2"></i>
                        Catat Pembayaran
                    </h5>
                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-info d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <?php if ($servis['status'] === 'Dalam Pengerjaan'): ?>
                                <div class="small">Batas Pembayaran Sementara (berdasarkan estimasi)</div>
                            <?php else: ?>
                                <div class="small">Sisa Tagihan</div>
                            <?php endif; ?>
                            <h4 class="fw-bold mb-0">
                                Rp <?= number_format((float) ($batasPembayaran ?? $sisaTagihan), 0, ',', '.') ?>
                            </h4>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary text-nowrap"
                            id="isiNominalBatasPembayaran"
                            data-nominal="<?= esc((string) (float) ($batasPembayaran ?? $sisaTagihan)) ?>">
                            <i class="bi bi-arrow-down-circle me-1"></i> Isi Nominal
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nominal Pembayaran (Rp)
                        </label>
                        <input type="number"
                            name="nominal"
                            class="form-control"
                            min="0"
                            max="<?= (float) ($batasPembayaran ?? $sisaTagihan) ?>"
                            step="1"
                            required>
                        <small class="text-muted">
                            Klik <b>Isi Nominal</b> untuk mengisi sebesar sisa tagihan. Saat pengerjaan, pembayaran sementara dapat mengikuti estimasi. Tagihan final dihitung dari biaya jasa dan spare part aktual.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Debit">Debit</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <small class="text-muted">Jenis pembayaran ditentukan otomatis: DP, Angsuran, atau Pelunasan.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Referensi</label>
                        <input type="text"
                            name="referensi"
                            class="form-control"
                            maxlength="100"
                            placeholder="Opsional">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan"
                            class="form-control"
                            rows="2"
                            placeholder="Catatan pembayaran (opsional)"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>
                        Simpan Pembayaran
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php endif; ?>

<!-- MODAL SETUJUI ESTIMASI -->
<?php if (
    $servis['status'] === 'Menunggu Persetujuan'
    && auth()->user()->can('servis.manage')
): ?>

<div class="modal fade" id="modalSetujuiEstimasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/persetujuan/' . $servis['id']) ?>">

                <?= csrf_field() ?>

                <input type="hidden" name="persetujuan" value="Disetujui">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Setujui Estimasi Servis
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Apakah pelanggan sudah menyetujui estimasi biaya servis ini?

                    <div class="alert alert-info mt-3 mb-0">
                        Estimasi Biaya:
                        <strong>
                            Rp <?= number_format(
                                (float) $servis['estimasi_biaya'],
                                0, ',', '.'
                            ) ?>
                        </strong>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Ya, Setujui
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL TOLAK ESTIMASI -->
<div class="modal fade" id="modalTolakEstimasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/persetujuan/' . $servis['id']) ?>">

                <?= csrf_field() ?>

                <input type="hidden" name="persetujuan" value="Ditolak">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-x-circle text-danger me-2"></i>
                        Tolak Estimasi Servis
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Apakah pelanggan benar-benar menolak estimasi biaya servis ini?

                    <div class="alert alert-warning mt-3 mb-0">
                        Servis akan diproses sesuai alur penolakan yang sudah berlaku.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        Ya, Tolak
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php endif; ?>
<div class="modal fade" id="modalSelesaikanServis" tabindex="-1"
    aria-labelledby="modalSelesaikanServisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/selesaikan/' . $servis['id']) ?>">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="modalSelesaikanServisLabel">
                        Selesaikan Servis
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Yakin menyelesaikan servis ini?
                        Pastikan semua sesi pengerjaan sudah dicatat.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Ya, Selesaikan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<div class="modal fade" id="modalKonfirmasiSerahTerima"
    tabindex="-1"
    aria-labelledby="modalKonfirmasiSerahTerimaLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                action="<?= site_url('servis/serah-terima/' . $servis['id']) ?>">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold"
                        id="modalKonfirmasiSerahTerimaLabel">
                        Konfirmasi Serah Terima
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <?php if ($sisaTagihan > 0): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Pembayaran belum lunas. Sisa tagihan
                            <strong>Rp <?= number_format((float) $sisaTagihan, 0, ',', '.') ?></strong>
                            akan tetap tercatat sebagai hutang pelanggan.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Pembayaran sudah lunas.
                        </div>
                    <?php endif; ?>

                    Pastikan perangkat sudah benar-benar diterima
                    oleh pelanggan sebelum melanjutkan.

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Ya, Barang Sudah Diserahkan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<script>

document.addEventListener('DOMContentLoaded', function () {

    // FORMAT ESTIMASI BIAYA
    const input = document.getElementById('estimasi_biaya');

    if (input) {
        function formatAngka(nilai) {
            const angka = nilai.replace(/\D/g, '');

            if (angka === '') return '';

            return Number(angka).toLocaleString('id-ID');
        }

        // Format nilai awal
        input.value = formatAngka(input.value);

        // Format saat mengetik
        input.addEventListener('input', function () {
            this.value = formatAngka(this.value);
        });

        // Bersihkan pemisah ribuan sebelum dikirim
        input.closest('form').addEventListener('submit', function () {
            input.value = input.value.replace(/\D/g, '');
        });
    }

    // FORM SPARE PART
    // MULTI SPARE PART
    const container = document.getElementById('sparepart-container');
    const template = document.getElementById('template-sparepart');
    const tombolTambah = document.getElementById('tambah-baris-sparepart');
    const totalElement = document.getElementById('sparepart-total');
    const formSparepart = document.getElementById('formSparepart');

    if (container && template && tombolTambah) {

        function formatRupiah(nilai) {
            return Number(nilai).toLocaleString('id-ID');
        }

        function hitungTotal() {
            let total = 0;

            container.querySelectorAll('.sparepart-row').forEach(row => {
                const subtotal = row.querySelector('.sparepart-subtotal');
                total += Number(subtotal.dataset.nilai || 0);
            });

            totalElement.textContent = 'Rp ' + formatRupiah(total);
        }

        function perbaruiNomor() {
            container.querySelectorAll('.sparepart-row').forEach((row, index) => {
                row.querySelector('.nomor-baris').textContent =
                    'Spare Part ' + (index + 1);

                const tombolHapus = row.querySelector('.hapus-sparepart');

                if (tombolHapus) {
                    tombolHapus.disabled =
                        container.querySelectorAll('.sparepart-row').length <= 1;
                }
            });
        }

        function hitungSubtotal(row) {
            const hargaInput = row.querySelector('.sparepart-harga');
            const qtyInput = row.querySelector('.sparepart-qty');
            const subtotalInput = row.querySelector('.sparepart-subtotal');

            const harga = Number(hargaInput.dataset.nilai || 0);
            const qty = Number(qtyInput.value) || 0;
            const subtotal = harga * qty;

            subtotalInput.dataset.nilai = subtotal;
            subtotalInput.value = formatRupiah(subtotal);

            hitungTotal();
        }

        function resetBaris(row) {
            row.querySelector('.sparepart-harga').value = '';
            row.querySelector('.sparepart-harga').dataset.nilai = 0;

            row.querySelector('.sparepart-stok').value = '';

            const qty = row.querySelector('.sparepart-qty');
            qty.value = 1;
            qty.disabled = true;
            qty.removeAttribute('max');

            row.querySelector('.sparepart-satuan').textContent = '';

            const subtotal = row.querySelector('.sparepart-subtotal');
            subtotal.value = '';
            subtotal.dataset.nilai = 0;

            hitungTotal();
        }

        container.addEventListener('change', function (event) {
            if (!event.target.classList.contains('sparepart-produk')) {
                return;
            }

            const select = event.target;
            const row = select.closest('.sparepart-row');
console.log('Produk dipilih:', select.value);
console.log('Data produk:', select.options[select.selectedIndex].dataset);
            if (!select.value) {
                resetBaris(row);
                return;
            }

            // Cegah produk yang sama dipilih dua kali
            const produkTerpilih = Array.from(
                container.querySelectorAll('.sparepart-produk')
            ).filter(item => item !== select && item.value === select.value);

            if (produkTerpilih.length > 0) {
                alert('Produk ini sudah dipilih pada baris lain.');
                select.value = '';
                resetBaris(row);
                return;
            }

            const option = select.options[select.selectedIndex];

            const harga = Number(option.dataset.harga);
            const stok = Number(option.dataset.stok);

            const hargaInput = row.querySelector('.sparepart-harga');
            hargaInput.value = formatRupiah(harga);
            hargaInput.dataset.nilai = harga;

            row.querySelector('.sparepart-stok').value = stok;

            const qty = row.querySelector('.sparepart-qty');
            qty.disabled = false;
            qty.max = stok;
            qty.value = 1;

            row.querySelector('.sparepart-satuan').textContent =
                'Satuan: ' + option.dataset.satuan;

            hitungSubtotal(row);
        });

        container.addEventListener('input', function (event) {
            if (!event.target.classList.contains('sparepart-qty')) {
                return;
            }

            const qty = event.target;
            const row = qty.closest('.sparepart-row');
            const stok = Number(qty.max);

            if (Number(qty.value) > stok) {
                qty.value = stok;
            }

            hitungSubtotal(row);
        });

        tombolTambah.addEventListener('click', function () {
            const baris = template.content.cloneNode(true);
            container.appendChild(baris);
            perbaruiNomor();
        });

        container.addEventListener('click', function (event) {
            const tombol = event.target.closest('.hapus-sparepart');

            if (!tombol) return;

            tombol.closest('.sparepart-row').remove();

            perbaruiNomor();
            hitungTotal();
        });

        formSparepart.addEventListener('submit', function (event) {
            let valid = true;

            container.querySelectorAll('.sparepart-row').forEach(row => {
                const produk = row.querySelector('.sparepart-produk');
                const qty = row.querySelector('.sparepart-qty');

                if (!produk.value || !qty.value || Number(qty.value) <= 0 ||
                    Number(qty.value) > Number(qty.max)) {
                    valid = false;
                }
            });

            if (!valid) {
                event.preventDefault();
                alert('Periksa kembali pilihan produk dan jumlah pemakaian.');
            }
        });

        perbaruiNomor();
    }

});


    function tampilkanFotoServis(url) {
        document.getElementById('gambarModalServis').src = url;

        const modal = new bootstrap.Modal(
            document.getElementById('modalFotoServis')
        );

        modal.show();
    }
</script>
<script>
document.addEventListener('click', function (event) {
    const tombol = event.target.closest('#isiNominalBatasPembayaran');
    if (!tombol) return;

    const modal = tombol.closest('.modal');
    const inputNominal = modal ? modal.querySelector('input[name="nominal"]') : null;
    if (!inputNominal) return;

    inputNominal.value = tombol.dataset.nominal || '';
    inputNominal.dispatchEvent(new Event('input', { bubbles: true }));
});
</script>


<!-- MODAL BATAL SERVIS -->
<?php if (
    auth()->user()->can('servis.manage')
    && in_array($servis['status'], ['Diterima', 'Pemeriksaan', 'Menunggu Persetujuan', 'Dalam Pengerjaan', 'Selesai'], true)
): ?>
<div class="modal fade" id="modalBatalServis" tabindex="-1"
    aria-labelledby="modalBatalServisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= site_url('servis/batal/' . $servis['id']) ?>">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="modalBatalServisLabel">
                        <i class="bi bi-x-octagon me-2"></i>
                        Konfirmasi Batal Servis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Perhatian!</strong> Servis akan diubah menjadi <strong>Batal</strong>
                        dan status pembayaran ditutup sebagai <strong>Lunas</strong>.
                        Riwayat transaksi pembayaran yang sudah ada tidak akan dihapus atau diubah.
                    </div>

                    <div class="mb-3">
                        <label for="alasanBatalServis" class="form-label">
                            Alasan pembatalan <span class="text-danger">*</span>
                        </label>
                        <textarea
                            class="form-control"
                            id="alasanBatalServis"
                            name="alasan"
                            rows="3"
                            maxlength="500"
                            required
                            placeholder="Tuliskan alasan pembatalan servis..."></textarea>
                        <small class="text-muted">Maksimal 500 karakter.</small>
                    </div>

                    <p class="mb-0 small text-muted">
                        Tindakan ini tidak dapat dibatalkan melalui tombol yang sama.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Kembali
                    </button>
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Yakin membatalkan servis ini?')">
                        <i class="bi bi-x-circle me-1"></i>
                        Ya, Batalkan Servis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
