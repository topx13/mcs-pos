<?php
    $formatRupiah = static function ($angka) {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    };

    $tanggalMasuk = !empty($servis['tanggal_masuk'])
        ? date('d/m/Y H:i', strtotime($servis['tanggal_masuk']))
        : '-';

    $tanggalSelesai = !empty($servis['tanggal_selesai'])
        ? date('d/m/Y H:i', strtotime($servis['tanggal_selesai']))
        : '-';

    $tanggalDiambil = !empty($servis['tanggal_diambil'])
        ? date('d/m/Y H:i', strtotime($servis['tanggal_diambil']))
        : '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Servis - <?= esc($servis['no_servis']) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/servis/print-common.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/servis/cetak-nota.css') ?>">

    
</head>

<body>

<div class="toolbar">
    <button onclick="window.print()">Cetak Nota / Simpan PDF</button>
</div>

<div class="nota">


<div class="header">

    <div class="brand-wrap">
            <img
                src="<?= base_url('assets/images/logo-mcs.png') ?>"
                alt="Logo MCS"
                class="logo-mcs"
            >

            <div class="brand">
                <h2>MCS COMPUTER & SECURITY</h2>
                <p>Computer, Laptop, Printer & CCTV</p>
                <p>Kota Batu, Jawa Timur</p>
            </div>
        </div>

        <div class="judul">
            <h3>NOTA SERVIS</h3>
            <p><strong><?= esc($servis['no_servis']) ?></strong></p>
        </div>

    </div>

    <div class="section-title">INFORMASI PELANGGAN</div>

    <div class="info">
        <div class="info-item">
            <span class="label">Nama</span>:
            <?= esc($servis['nama_pelanggan'] ?? '-') ?>
        </div>

        <div class="info-item">
            <span class="label">No. HP</span>:
            <?= esc($servis['no_hp'] ?? '-') ?>
        </div>

        <div class="info-item">
            <span class="label">Tanggal Masuk</span>:
            <?= esc($tanggalMasuk) ?>
        </div>

        <div class="info-item">
            <span class="label">Tanggal Selesai</span>:
            <?= esc($tanggalSelesai) ?>
        </div>
    </div>

    <div class="section-title">INFORMASI PERANGKAT</div>

    <div class="info">
        <div class="info-item">
            <span class="label">Perangkat</span>:
            <?= esc($servis['jenis_perangkat']) ?>
        </div>

        <div class="info-item">
            <span class="label">Merek</span>:
            <?= esc($servis['merek'] ?? '-') ?>
        </div>

        <div class="info-item">
            <span class="label">Tipe</span>:
            <?= esc($servis['tipe'] ?? '-') ?>
        </div>

        <div class="info-item">
            <span class="label">Serial Number</span>:
            <?= esc($servis['serial_number'] ?? '-') ?>
        </div>

        <div class="info-item">
            <span class="label">Kelengkapan</span>:
            <?= esc($servis['kelengkapan'] ?? '-') ?>
        </div>
    </div>

    <div class="section-title">KELUHAN & HASIL PENGERJAAN</div>

    <p>
        <strong>Keluhan:</strong><br>
        <?= nl2br(esc($servis['keluhan'] ?? '-')) ?>
    </p>

    <div class="sesi-pengerjaan">
        <strong>Riwayat Pengerjaan:</strong>

        <?php if (!empty($pengerjaan)): ?>
            <?php foreach ($pengerjaan as $sesi): ?>
                <div class="sesi-item">
                    <strong>
                        Sesi #<?= esc($sesi['nomor_pengerjaan']) ?>
                    </strong>

                    <small>
                        <?= date('d/m/Y H:i', strtotime($sesi['tanggal_pengerjaan'])) ?>
                        |
                        Teknisi: <?= esc($sesi['nama_teknisi'] ?? '-') ?>
                    </small>

                    <div>
                        <?= nl2br(esc($sesi['hasil_pengerjaan'])) ?>
                    </div>

                    <small>
                        Biaya jasa:
                        <?= $formatRupiah($sesi['biaya_jasa']) ?>
                    </small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Belum ada sesi pengerjaan.</p>
        <?php endif; ?>
    </div>

    <div class="section-title">RINCIAN BIAYA</div>

    <table>
        <thead>
            <tr>
                <th>Nama Item</th>
                <th class="angka">Qty</th>
                <th class="angka">Harga</th>
                <th class="angka">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($sparepart as $item): ?>
                <tr>
                    <td><?= esc($item['nama_item']) ?></td>
                    <td class="angka"><?= esc($item['qty']) ?></td>
                    <td class="angka"><?= $formatRupiah($item['harga']) ?></td>
                    <td class="angka"><?= $formatRupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($sparepart)): ?>
                <tr>
                    <td colspan="4" style="text-align:center">
                        Tidak ada spare part
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="total">
        <tr>
            <td>Biaya Jasa</td>
            <td class="angka"><?= $formatRupiah($totalBiayaJasa) ?></td>
        </tr>

        <tr>
            <td>Total Spare Part</td>
            <td class="angka"><?= $formatRupiah($totalSparepart) ?></td>
        </tr>

        <tr class="total-akhir">
            <td>TOTAL TAGIHAN</td>
            <td class="angka"><?= $formatRupiah($totalTagihan) ?></td>
        </tr>

        <tr>
            <td>Total Dibayar</td>
            <td class="angka"><?= $formatRupiah($totalPembayaran) ?></td>
        </tr>

        <tr>
            <td>Sisa Tagihan</td>
            <td class="angka"><?= $formatRupiah($sisaTagihan) ?></td>
        </tr>

        <tr>
            <td>Status Pembayaran</td>
            <td class="angka"><strong><?= esc($statusPembayaran) ?></strong></td>
        </tr>
    </table>

    <div class="section-title">RIWAYAT PEMBAYARAN</div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Jenis</th>
                <th class="angka">Nominal</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($pembayaran as $bayar): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($bayar['tanggal_bayar'])) ?></td>
                    <td><?= esc($bayar['metode_pembayaran']) ?></td>
                    <td><?= esc($bayar['jenis_pembayaran']) ?></td>
                    <td class="angka"><?= $formatRupiah($bayar['nominal']) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($pembayaran)): ?>
                <tr>
                    <td colspan="4" style="text-align:center">
                        Belum ada pembayaran
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd">
        <div>
            Pelanggan
            <div class="garis">(...........................)</div>
        </div>

        <div>
            Petugas MCS
            <div class="garis">(...........................)</div>
        </div>
    </div>

    <div class="footer">
        Terima kasih telah mempercayakan servis perangkat Anda kepada MCS Computer & Security.
        <br>
        Barang yang telah diambil menjadi tanggung jawab pelanggan.
    </div>

</div>

</body>
</html>
