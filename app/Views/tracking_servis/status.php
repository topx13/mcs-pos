<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Servis - MCS Computer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f1f5f9; font-family:Arial,sans-serif; }
        .header { background:#0d6efd; color:#fff; padding:28px 20px; }
        .main-card { border:0; border-radius:16px; box-shadow:0 5px 20px rgba(0,0,0,.05); }
        .status-badge { font-size:14px; padding:9px 14px; }
        .timeline { border-left:2px solid #dee2e6; margin-left:8px; padding-left:22px; }
        .timeline-item { position:relative; padding-bottom:22px; }
        .timeline-item:last-child { padding-bottom:0; }
        .timeline-item::before { content:""; position:absolute; left:-29px; top:4px; width:12px; height:12px; border-radius:50%; background:#0d6efd; border:2px solid #fff; box-shadow:0 0 0 1px #0d6efd; }
        .timeline-item.payment::before { background:#198754; box-shadow:0 0 0 1px #198754; }
        .timeline-item.part::before { background:#fd7e14; box-shadow:0 0 0 1px #fd7e14; }
        .timeline-item.work::before { background:#6f42c1; box-shadow:0 0 0 1px #6f42c1; }
        .timeline-description { white-space:pre-line; color:#495057; font-size:.94rem; }
        .amount { font-size:22px; font-weight:800; }
        .summary-label { color:#6c757d; }
    </style>
</head>
<body>
<div class="header">
    <div class="container">
        <div class="fw-bold fs-4">MCS COMPUTER</div>
        <div class="small opacity-75">Pelacakan Status Servis</div>
    </div>
</div>

<div class="container py-4" style="max-width:760px">
    <div class="card main-card mb-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <div class="text-muted small">Nomor Servis</div>
                    <h5 class="fw-bold mb-1"><?= esc($servis['no_servis']) ?></h5>
                </div>
                <?php
                    $warnaStatus = [
                        'Diterima'=>'secondary', 'Dalam Pemeriksaan'=>'info',
                        'Pemeriksaan'=>'info', 'Menunggu Persetujuan'=>'warning',
                        'Dalam Pengerjaan'=>'primary', 'Selesai'=>'success',
                        'Diambil'=>'dark', 'Batal'=>'danger'
                    ];
                    $warna = $warnaStatus[$servis['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= esc($warna) ?> status-badge"><?= esc($servis['status']) ?></span>
            </div>
            <hr>
            <h6 class="fw-bold mb-3">Informasi Perangkat</h6>
            <div class="row g-3">
                <div class="col-6">
                    <div class="text-muted small">Jenis Perangkat</div>
                    <div class="fw-semibold"><?= esc($servis['jenis_perangkat']) ?></div>
                </div>
                <div class="col-6">
                    <div class="text-muted small">Merek</div>
                    <div class="fw-semibold"><?= esc($servis['merek'] ?? '-') ?></div>
                </div>
                <div class="col-12">
                    <div class="text-muted small">Tipe / Model</div>
                    <div class="fw-semibold"><?= esc($servis['tipe'] ?? '-') ?></div>
                </div>
                <div class="col-12">
                    <div class="text-muted small">Keluhan</div>
                    <div><?= nl2br(esc($servis['keluhan'])) ?></div>
                </div>
            </div>
            <hr>
            <div class="row g-3">
                <div class="col-6">
                    <div class="text-muted small">Tanggal Masuk</div>
                    <div class="fw-semibold"><?= esc($servis['tanggal_masuk'] ?? '-') ?></div>
                </div>
                <div class="col-6">
                    <div class="text-muted small">Tanggal Selesai</div>
                    <div class="fw-semibold"><?= esc($servis['tanggal_selesai'] ?? '-') ?></div>
                </div>
                <?php if (!empty($servis['tanggal_diambil'])): ?>
                    <div class="col-12">
                        <div class="text-muted small">Tanggal Diambil</div>
                        <div class="fw-semibold"><?= esc($servis['tanggal_diambil']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- SELURUH AKTIVITAS DIGABUNG DALAM SATU TIMELINE -->
    <div class="card main-card mb-3">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4">Riwayat Servis</h6>
            <?php if (!empty($riwayat)): ?>
                <div class="timeline">
                    <?php foreach ($riwayat as $item): ?>
                        <?php
                            $tipeClass = match ($item['tipe'] ?? '') {
                                'pembayaran' => 'payment',
                                'sparepart' => 'part',
                                'pengerjaan' => 'work',
                                default => '',
                            };
                        ?>
                        <div class="timeline-item <?= esc($tipeClass) ?>">
                            <div class="fw-semibold"><?= esc($item['judul']) ?></div>
                            <?php if (!empty($item['deskripsi'])): ?>
                                <div class="timeline-description mt-1"><?= esc($item['deskripsi']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($item['tanggal'])): ?>
                                <div class="text-muted small mt-1">
                                    <?= esc(date('d/m/Y H:i', strtotime($item['tanggal']))) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">Belum ada riwayat servis.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card main-card mb-3">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Rincian Biaya dan Pembayaran</h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="summary-label">Total Biaya Jasa</span>
                <span class="fw-semibold">Rp <?= number_format($totalBiayaJasa, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="summary-label">Total Spare Part</span>
                <span class="fw-semibold">Rp <?= number_format($totalSparepart, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="summary-label">Total Tagihan Aktual</span>
                <span class="fw-semibold">Rp <?= number_format($totalTagihan, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="summary-label">Total Dibayar</span>
                <span class="fw-semibold text-success">Rp <?= number_format($totalPembayaran, 0, ',', '.') ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><?= $statusPembayaran === 'Kelebihan Bayar' ? 'Kelebihan Bayar' : 'Sisa Tagihan' ?></span>
                <span class="amount <?= $statusPembayaran === 'Hutang' ? 'text-danger' : ($statusPembayaran === 'Kelebihan Bayar' ? 'text-success' : 'text-primary') ?>">
                    Rp <?= number_format($statusPembayaran === 'Kelebihan Bayar' ? $kelebihanBayar : $sisaTagihan, 0, ',', '.') ?>
                </span>
            </div>
            <div class="mt-3">
                <?php
                    $warnaPembayaran = match ($statusPembayaran) {
                        'Lunas' => 'success',
                        'Belum Lunas' => 'warning',
                        'Hutang' => 'danger',
                        'Kelebihan Bayar' => 'info',
                        default => 'secondary',
                    };
                ?>
                <span class="badge bg-<?= esc($warnaPembayaran) ?> text-<?= $warnaPembayaran === 'warning' || $warnaPembayaran === 'info' ? 'dark' : 'white' ?> status-badge">
                    <?= esc($statusPembayaran) ?>
                </span>
            </div>
            <div class="text-muted small mt-2">
                Total tagihan dihitung dari seluruh biaya jasa sesi pengerjaan dan spare part. Estimasi awal bukan bagian dari tagihan aktual.
            </div>
        </div>
    </div>

    <div class="text-center py-3">
        <div class="fw-bold">MCS (Mandiri Cakra Solusindo)</div>
        <div class="text-muted small">Terima kasih telah mempercayakan perangkat Anda kepada kami.</div>
    </div>
</div>
</body>
</html>
