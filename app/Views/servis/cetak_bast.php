<?php
$rupiah = static function ($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
};

$tanggal = static function ($value) {
    if (empty($value)) {
        return '-';
    }

    return date('d-m-Y H:i', strtotime($value));
};

$esc = static function ($value) {
    return esc($value ?? '-');
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #222;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #222;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 22px;
            margin: 0 0 5px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .judul {
            text-align: center;
            margin: 20px 0;
        }

        .judul h2 {
            font-size: 17px;
            margin: 0 0 5px;
            text-decoration: underline;
        }

        .judul p {
            margin: 0;
        }

        .section-title {
            font-weight: bold;
            background: #eee;
            padding: 7px;
            margin-top: 15px;
            border: 1px solid #bbb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .identitas td {
            padding: 5px 6px;
            vertical-align: top;
        }

        .identitas td:first-child {
            width: 145px;
        }

        .identitas td:nth-child(2) {
            width: 10px;
        }

        .data-table {
            margin-top: 5px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #aaa;
            padding: 6px;
            vertical-align: top;
        }

        .data-table th {
            background: #eee;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-table {
            width: 55%;
            margin: 10px 0 0 auto;
        }

        .total-table td {
            padding: 5px;
        }

        .pernyataan {
            margin-top: 20px;
            line-height: 1.6;
            text-align: justify;
        }

        .ttd {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 5px 15px;
        }

        .ttd .ruang {
            height: 75px;
        }

        .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer {
            margin-top: 20px;
            padding-top: 7px;
            border-top: 1px solid #aaa;
            text-align: center;
            font-size: 9px;
        }

        .no-print {
            margin: 15px auto;
            text-align: center;
        }

        .btn-print {
            padding: 9px 20px;
            background: #198754;
            color: white;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">
        Cetak BAST
    </button>
</div>

<div class="header">
    <h1>MCS COMPUTER & SECURITY</h1>
    <p>MANDIRI CAKRA SOLUSINDO</p>
    <p>Computer • Laptop • Printer • CCTV • Service & Maintenance</p>
</div>

<div class="judul">
    <h2>BERITA ACARA SERAH TERIMA</h2>
    <p>Nomor: <?= $esc($nomorBast) ?></p>
</div>

<p>
    Pada hari ini, berdasarkan transaksi servis dengan nomor
    <strong><?= $esc($servis['no_servis']) ?></strong>,
    telah dibuat berita acara serah terima perangkat dengan rincian berikut:
</p>

<div class="section-title">A. IDENTITAS PELANGGAN</div>
<table class="identitas">
    <tr>
        <td>Nama Pelanggan</td>
        <td>:</td>
        <td><?= $esc($servis['nama_pelanggan']) ?></td>
    </tr>
    <tr>
        <td>Nomor HP</td>
        <td>:</td>
        <td><?= $esc($servis['no_hp']) ?></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td><?= $esc($servis['alamat']) ?></td>
    </tr>
</table>

<div class="section-title">B. IDENTITAS PERANGKAT</div>
<table class="identitas">
    <tr>
        <td>Jenis Perangkat</td>
        <td>:</td>
        <td><?= $esc($servis['jenis_perangkat']) ?></td>
    </tr>
    <tr>
        <td>Merek</td>
        <td>:</td>
        <td><?= $esc($servis['merek']) ?></td>
    </tr>
    <tr>
        <td>Tipe / Model</td>
        <td>:</td>
        <td><?= $esc($servis['tipe']) ?></td>
    </tr>
    <tr>
        <td>Serial Number</td>
        <td>:</td>
        <td><?= $esc($servis['serial_number']) ?></td>
    </tr>
    <tr>
        <td>Kelengkapan</td>
        <td>:</td>
        <td><?= nl2br($esc($servis['kelengkapan'])) ?></td>
    </tr>
    <tr>
        <td>Keluhan</td>
        <td>:</td>
        <td><?= nl2br($esc($servis['keluhan'])) ?></td>
    </tr>
    <tr>
        <td>Diagnosa</td>
        <td>:</td>
        <td><?= nl2br($esc($servis['diagnosa'])) ?></td>
    </tr>
</table>

<div class="section-title">C. RIWAYAT PENGERJAAN SERVIS</div>
<table class="data-table">
    <thead>
        <tr>
            <th width="35">No.</th>
            <th width="105">Tanggal</th>
            <th>Hasil Pengerjaan</th>
            <th width="100">Teknisi</th>
            <th width="100">Biaya Jasa</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($pengerjaan)): ?>
            <?php foreach ($pengerjaan as $i => $item): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= $tanggal($item['tanggal_pengerjaan']) ?></td>
                    <td><?= nl2br($esc($item['hasil_pengerjaan'])) ?></td>
                    <td><?= $esc($item['nama_teknisi'] ?? '-') ?></td>
                    <td class="text-right"><?= $rupiah($item['biaya_jasa']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data pengerjaan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="section-title">D. RINCIAN SPARE PART</div>
<table class="data-table">
    <thead>
        <tr>
            <th width="35">No.</th>
            <th>Nama Spare Part</th>
            <th width="55">Qty</th>
            <th width="110">Harga</th>
            <th width="110">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($sparepart)): ?>
            <?php foreach ($sparepart as $i => $item): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= $esc($item['nama_item']) ?></td>
                    <td class="text-center"><?= $esc($item['qty']) ?></td>
                    <td class="text-right"><?= $rupiah($item['harga']) ?></td>
                    <td class="text-right"><?= $rupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada penggantian spare part.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="section-title">E. RINCIAN PEMBAYARAN</div>
<table class="data-table">
    <thead>
        <tr>
            <th width="35">No.</th>
            <th width="125">Tanggal Bayar</th>
            <th>Jenis Pembayaran</th>
            <th>Metode</th>
            <th width="120">Nominal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($pembayaran)): ?>
            <?php foreach ($pembayaran as $i => $bayar): ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= $tanggal($bayar['tanggal_bayar']) ?></td>
                    <td><?= $esc($bayar['jenis_pembayaran']) ?></td>
                    <td><?= $esc($bayar['metode_pembayaran']) ?></td>
                    <td class="text-right"><?= $rupiah($bayar['nominal']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data pembayaran.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<table class="total-table">
    <tr>
        <td>Total Biaya Jasa</td>
        <td class="text-right"><?= $rupiah($totalBiayaJasa) ?></td>
    </tr>
    <tr>
        <td>Total Spare Part</td>
        <td class="text-right"><?= $rupiah($totalSparepart) ?></td>
    </tr>
    <tr>
        <td><strong>Total Tagihan</strong></td>
        <td class="text-right"><strong><?= $rupiah($totalTagihan) ?></strong></td>
    </tr>
    <tr>
        <td>Total Pembayaran</td>
        <td class="text-right"><?= $rupiah($totalPembayaran) ?></td>
    </tr>
    <tr>
        <td><strong>Sisa Tagihan</strong></td>
        <td class="text-right"><strong><?= $rupiah(max(0, $totalTagihan - $totalPembayaran)) ?></strong></td>
    </tr>
    <tr>
        <td>Status Pembayaran</td>
        <td class="text-right"><strong>LUNAS</strong></td>
    </tr>
</table>

<div class="section-title">F. PERNYATAAN SERAH TERIMA</div>

<div class="pernyataan">
    Dengan ditandatanganinya berita acara ini, pihak MCS Computer & Security
    menyatakan telah menyelesaikan pekerjaan servis sebagaimana tercantum
    dalam dokumen ini dan menyerahkan perangkat kepada pihak pelanggan.

    Pihak pelanggan menyatakan telah menerima perangkat tersebut beserta
    kelengkapannya sesuai dengan kondisi pada saat serah terima.

    Berita acara ini dibuat sebagai bukti dokumentasi penyelesaian pekerjaan
    dan serah terima perangkat.
</div>

<table class="ttd">
    <tr>
        <td>
            Pihak MCS Computer & Security,
            <div class="ruang"></div>
            <div class="nama-ttd">
                <?= $esc($petugasSerahTerima) ?>
            </div>
            Petugas
        </td>
        <td>
            Pihak Pelanggan,
            <div class="ruang"></div>
            <div class="nama-ttd">
                <?= $esc($servis['nama_pelanggan']) ?>
            </div>
            Pelanggan
        </td>
    </tr>
</table>

<div class="footer">
    <?= $esc($nomorBast) ?> |
    Nomor Servis: <?= $esc($servis['no_servis']) ?> |
    MCS Computer & Security
</div>

</body>
</html>
