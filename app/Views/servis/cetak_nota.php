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

    <style>
        @page {
            size: A5 portrait;
            margin: 7mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #222;
            margin: 0;
            background: #eee;
        }

        .nota {
            width: 148mm;
            min-height: 210mm;
            margin: 20px auto;
            padding: 10mm;
            background: #fff;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }


        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-mcs {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }

        .brand h2 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: bold;
        }

        .brand p {
            margin: 2px 0;
            font-size: 10px;
        }

        .judul {
            text-align: right;
        }

        .judul h3 {
            margin: 0;
            font-size: 17px;
        }

        .judul p {
            margin: 5px 0 0;
        }

        .section-title {
            font-weight: bold;
            margin: 14px 0 7px;
            padding-bottom: 4px;
            border-bottom: 1px solid #bbb;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 15px;
        }

        .info-item {
            line-height: 1.5;
        }

        .label {
            display: inline-block;
            width: 95px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 7px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f1f1f1;
        }

        .angka {
            text-align: right;
            white-space: nowrap;
        }

        .total {
            width: 60%;
            margin-left: auto;
        }

        .total td {
            padding: 7px;
        }

        .total-akhir {
            font-weight: bold;
            font-size: 13px;
            background: #f1f1f1;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #555;
        }

        .ttd {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            text-align: center;
        }

        .ttd div {
            width: 40%;
        }

        .ttd .garis {
            margin-top: 45px;
            border-top: 1px solid #555;
            padding-top: 5px;
        }

        .toolbar {
            text-align: center;
            padding: 15px;
        }


        @media print {
            body {
                background: #fff;
                font-size: 9px;
            }

            .nota {
                margin: 0;
                width: auto;
                min-height: auto;
                padding: 0;
            }

            .toolbar {
                display: none;
            }

            .header {
                padding-bottom: 6px;
                margin-bottom: 7px;
            }

            .logo-mcs {
                width: 55px;
                height: 55px;
            }

            .brand h2 {
                font-size: 15px;
            }

            .brand p {
                font-size: 8px;
                margin: 1px 0;
            }

            .judul h3 {
                font-size: 14px;
            }

            .section-title {
                margin: 8px 0 4px;
                padding-bottom: 3px;
            }

            p {
                margin: 5px 0;
            }

            table {
                margin-top: 4px;
            }

            th, td {
                padding: 4px;
            }

            .total td {
                padding: 4px;
            }

            .ttd {
                margin-top: 12px;
            }

            .ttd .garis {
                margin-top: 25px;
            }

            .footer {
                margin-top: 12px;
                font-size: 8px;
            }
        }


        /* =================================
        MCS CORPORATE MODERN BLUE
        ================================= */

        :root {
            --mcs-blue: #155eef;
            --mcs-dark: #173b78;
            --mcs-light: #eef5ff;
            --mcs-border: #d7e3f4;
            --mcs-text: #253247;
        }

        body {
            color: var(--mcs-text);
            font-size: 10px;
            line-height: 1.45;
        }

        .nota {
            border-top: 5px solid var(--mcs-blue);
        }

        /* HEADER */
        .header {
            border-bottom: 2px solid var(--mcs-blue);
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .brand-wrap {
            gap: 14px;
        }

        .logo-mcs {
            width: 72px;
            height: 72px;
        }

        .brand h2 {
            color: var(--mcs-dark);
            font-size: 19px;
            letter-spacing: .3px;
            font-weight: 800;
        }

        .brand p {
            color: #64748b;
            font-size: 9px;
        }

        .judul {
            background: var(--mcs-light);
            border: 1px solid var(--mcs-border);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .judul h3 {
            color: var(--mcs-blue);
            font-size: 17px;
            font-weight: 800;
        }

        .judul p {
            color: var(--mcs-dark);
            font-size: 10px;
        }

        /* JUDUL BAGIAN */
        .section-title {
            color: var(--mcs-dark);
            background: var(--mcs-light);
            border-left: 4px solid var(--mcs-blue);
            border-bottom: 1px solid var(--mcs-border);
            border-radius: 3px;
            padding: 6px 9px;
            margin: 13px 0 8px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .35px;
        }

        /* INFORMASI */
        .info-item {
            line-height: 1.7;
        }

        .label {
            color: #64748b;
        }

        /* TABEL */
        table {
            border-collapse: collapse;
            border-color: var(--mcs-border);
        }

        .nota table:not(.total) th {
            background: var(--mcs-dark);
            color: #fff;
            font-weight: 700;
            border-color: var(--mcs-dark);
        }

        .nota table:not(.total) td {
            border-color: var(--mcs-border);
        }

        .nota table:not(.total) tbody tr:nth-child(even) {
            background: #f5f8fd;
        }

        .nota table:not(.total) tbody tr:nth-child(odd) {
            background: #fff;
        }

        /* RINGKASAN TAGIHAN */
        .total {
            border: 1px solid var(--mcs-border);
            border-radius: 6px;
            overflow: hidden;
            margin-top: 10px;
        }

        .total td {
            border-color: var(--mcs-border);
            padding: 6px 8px;
        }

        .total tr:nth-child(odd):not(.total-akhir) {
            background: #f5f8fd;
        }

        .total-akhir td {
            background: var(--mcs-blue);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            border-color: var(--mcs-blue);
        }

        /* TANDA TANGAN */
        .ttd {
            margin-top: 22px;
            color: var(--mcs-dark);
            font-weight: 600;
        }

        .ttd .garis {
            border-top: 1px solid #94a3b8;
            margin-top: 38px;
            color: #64748b;
            font-weight: normal;
        }

        /* FOOTER */
        .footer {
            border-top: 1px solid var(--mcs-border);
            padding-top: 9px;
            margin-top: 17px;
            color: #64748b;
            line-height: 1.6;
        }

        /* TAMPILAN CETAK */
        @media print {
            body {
                font-size: 9.5px;
                color: #253247;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .nota {
                border-top: 4px solid var(--mcs-blue);
            }

            .logo-mcs {
                width: 65px;
                height: 65px;
            }

            .section-title {
                margin: 9px 0 6px;
                padding: 5px 8px;
            }

            .total td {
                padding: 5px 7px;
            }

            .ttd {
                margin-top: 16px;
            }

            .ttd .garis {
                margin-top: 28px;
            }

            .footer {
                margin-top: 12px;
            }

            .toolbar {
                display: none !important;
            }
        }


        /* FINAL PRINT OPTIMIZATION - A5 ONE PAGE */

        @page {
            size: A5 portrait;
            margin: 5mm;
        }

        @media print {
            body {
                font-size: 8.5px;
                line-height: 1.25;
            }

            .nota {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
            }

            .header {
                padding-bottom: 6px;
                margin-bottom: 8px;
            }

            .brand-wrap {
                gap: 9px;
            }

            .logo-mcs {
                width: 52px;
                height: 52px;
            }

            .brand h2 {
                font-size: 14px;
                margin-bottom: 3px;
            }

            .brand p {
                font-size: 7.5px;
                margin: 1px 0;
            }

            .judul {
                padding: 6px 8px;
            }

            .judul h3 {
                font-size: 13px;
            }

            .judul p {
                font-size: 8px;
            }

            .section-title {
                margin: 6px 0 4px;
                padding: 4px 7px;
                font-size: 8.5px;
            }

            .info-item {
                line-height: 1.35;
            }

            p {
                margin: 3px 0;
            }

            table {
                margin-top: 3px;
            }

            th, td {
                padding: 3px 5px;
                font-size: 8px;
            }

            .total {
                margin-top: 5px;
            }

            .total td {
                padding: 3px 5px;
            }

            .total-akhir td {
                font-size: 10px;
            }

            .ttd {
                margin-top: 10px;
                font-size: 8px;
            }

            .ttd .garis {
                margin-top: 22px;
                padding-top: 3px;
            }

            .footer {
                margin-top: 8px;
                padding-top: 5px;
                font-size: 7px;
            }

            .toolbar {
                display: none !important;
            }
        }
        .sesi-pengerjaan {
            margin-top: 5px;
        }

        .sesi-item {
            margin-top: 4px;
            padding-bottom: 4px;
            border-bottom: 1px dashed #ccc;
            page-break-inside: avoid;
        }

        .sesi-item small {
            display: block;
            font-size: 9px;
            color: #555;
            margin: 2px 0;
        }
    </style>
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
