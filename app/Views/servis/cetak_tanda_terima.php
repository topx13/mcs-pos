<?php
$esc = static fn ($value) => esc($value ?? '-');

$nomorServis = $servis['no_servis'] ?? '-';

$tanggalMasuk = !empty($servis['tanggal_masuk'])
    ? date('d/m/Y H:i', strtotime($servis['tanggal_masuk']))
    : '-';

$namaPelanggan = $servis['nama_pelanggan'] ?? '-';
$noHp = $servis['no_hp'] ?? '-';
$alamat = $servis['alamat'] ?? '-';
$jenisPerangkat = $servis['jenis_perangkat'] ?? '-';
$merek = $servis['merek'] ?? '-';
$tipe = $servis['tipe'] ?? '-';
$serial = $servis['serial_number'] ?? '-';
$kelengkapan = $servis['kelengkapan'] ?? '-';
$keluhan = $servis['keluhan'] ?? '-';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tanda Terima <?= $esc($nomorServis) ?></title>

    <style>
        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            background: #e9eef5;
            color: #243247;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
        }

        .sheet {
            width: 198mm;
            height: 285mm;
            margin: auto;
            background: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 3px 15px rgba(0,0,0,.12);
        }

        .copy {
            flex: 1 1 0;
            min-height: 0;
            padding: 5mm;
            overflow: hidden;
            position: relative;
        }

        .customer-copy {
            border-bottom: 1px dashed #64748b;
        }

        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 7px;
            border-bottom: 2px solid #1261a0;
        }

        .logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .company h1 {
            margin: 0 0 3px;
            color: #1261a0;
            font-size: 19px;
        }

        .company p {
            margin: 2px 0;
            color: #64748b;
            font-size: 9px;
        }

        .copy-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 8px 0;
        }

        .copy-heading h2 {
            margin: 0;
            color: #1261a0;
            font-size: 17px;
            letter-spacing: .5px;
        }

        .copy-label {
            padding: 5px 9px;
            border: 1px solid #c9dff2;
            border-radius: 4px;
            color: #1261a0;
            font-size: 9px;
            font-weight: bold;
        }

        .service-number {
            margin-bottom: 8px;
            padding: 7px;
            border: 1px solid #c9dff2;
            border-radius: 5px;
            text-align: center;
            color: #1261a0;
        }

        .service-number span {
            display: block;
            margin-bottom: 2px;
            font-size: 8px;
        }

        .service-number strong {
            font-size: 19px;
        }

        .columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .section-title {
            margin: 5px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #cbd9e8;
            color: #1261a0;
            font-size: 10px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 2px;
            line-height: 1.3;
            vertical-align: top;
        }

        td:first-child {
            width: 37%;
            color: #64748b;
        }

        .complaint-box {
            margin-top: 6px;
            padding: 7px;
            border: 1px solid #dbe4ee;
            border-radius: 4px;
            min-height: 30px;
            line-height: 1.4;
        }

        .notice {
            margin-top: 7px;
            padding: 6px 8px;
            background: #fff8e7;
            border-left: 3px solid #e6a23c;
            color: #72521a;
            font-size: 8px;
            line-height: 1.4;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 9px;
            text-align: center;
        }

        .signature {
            width: 50%;
        }

        .signature-space {
            height: 24px;
        }

        .signature strong {
            display: block;
            padding-top: 3px;
            border-top: 1px solid #64748b;
        }

        /* LABEL UNIT SERVIS */

        .unit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 7px;
            border-bottom: 2px solid #1261a0;
        }

        .unit-brand {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .unit-brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .unit-brand h3 {
            margin: 0;
            color: #1261a0;
            font-size: 16px;
        }

        .unit-brand p {
            margin: 2px 0;
            font-size: 8px;
            color: #64748b;
        }

        .unit-label {
            padding: 5px 9px;
            border: 1px solid #1261a0;
            border-radius: 4px;
            color: #1261a0;
            font-size: 9px;
            font-weight: bold;
        }

        .unit-number {
            margin: 10px 0;
            padding: 9px;
            border: 2px solid #1261a0;
            border-radius: 5px;
            text-align: center;
        }

        .unit-number span {
            display: block;
            font-size: 9px;
            color: #64748b;
        }

        .unit-number strong {
            display: block;
            margin-top: 3px;
            color: #1261a0;
            font-size: 27px;
            letter-spacing: 1px;
        }

        .unit-device {
            margin: 7px 0;
            color: #1261a0;
            font-size: 19px;
            font-weight: bold;
        }

        .unit-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 15px;
            font-size: 10px;
        }

        .unit-details div {
            padding: 4px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .unit-details strong {
            color: #475569;
        }

        .unit-complaint {
            margin-top: 9px;
            padding: 8px;
            border: 1px solid #cbd9e8;
            border-radius: 4px;
            min-height: 36px;
        }

        .unit-complaint strong {
            display: block;
            margin-bottom: 4px;
            color: #1261a0;
            font-size: 9px;
        }

        .unit-footer {
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            color: #64748b;
            font-size: 8px;
        }

        .print-button {
            display: block;
            margin: 0 auto 15px;
            padding: 10px 20px;
            background: #1261a0;
            color: white;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .sheet {
                width: 198mm;
                height: 285mm;
                margin: 0;
                box-shadow: none;
            }

            .print-button {
                display: none;
            }

            .copy {
                break-inside: avoid;
            }
        }

        /* ===== PENYEMPURNAAN VISUAL MCS ===== */

        /* Nota pelanggan */
        .customer-copy {
            padding: 6mm;
        }

        .customer-copy .logo {
            width: 55px;
            height: 55px;
        }

        .customer-copy .company h1 {
            font-size: 21px;
        }

        .customer-copy .company p {
            font-size: 10px;
        }

        .customer-copy .copy-heading h2 {
            font-size: 19px;
        }

        .customer-copy .section-title {
            font-size: 11px;
            margin-top: 7px;
        }

        .customer-copy td {
            font-size: 10px;
            padding: 4px 3px;
        }

        .customer-copy .complaint-box {
            min-height: 38px;
            font-size: 11px;
        }

        .customer-copy .notice {
            font-size: 9px;
            padding: 8px;
        }

        .customer-copy .signatures {
            margin-top: 12px;
            font-size: 10px;
        }

        /* Label unit servis */
        .unit-copy {
            padding: 6mm;
        }

        .unit-brand img {
            width: 45px;
            height: 45px;
        }

        .unit-brand h3 {
            font-size: 18px;
        }

        .unit-number {
            margin: 12px 0;
            padding: 11px;
        }

        .unit-number strong {
            font-size: 31px;
        }

        .unit-device {
            font-size: 21px;
            margin: 10px 0;
        }

        .unit-details {
            font-size: 11px;
            gap: 7px 18px;
        }

        .unit-details div {
            padding: 5px 0;
        }

        .unit-complaint {
            min-height: 45px;
            padding: 10px;
            font-size: 11px;
        }

        .unit-complaint strong {
            font-size: 10px;
        }

        /* =================================
        MCS - LARGE PRINT EDITION
        ================================= */

        /* NOTA PELANGGAN */
        .customer-copy {
            padding: 7mm;
        }

        .customer-copy .logo {
            width: 62px;
            height: 62px;
        }

        .customer-copy .company h1 {
            font-size: 24px;
        }

        .customer-copy .company p {
            font-size: 11px;
        }

        .customer-copy .copy-heading h2 {
            font-size: 22px;
        }

        .customer-copy .copy-label {
            font-size: 10px;
            padding: 6px 11px;
        }

        .customer-copy .service-number {
            padding: 10px;
            margin-bottom: 12px;
        }

        .customer-copy .service-number span {
            font-size: 10px;
        }

        .customer-copy .service-number strong {
            font-size: 23px;
        }

        .customer-copy .section-title {
            font-size: 12px;
            margin: 9px 0 6px;
        }

        .customer-copy td {
            font-size: 12px;
            padding: 5px 3px;
        }

        .customer-copy .complaint-box {
            min-height: 48px;
            padding: 10px;
            font-size: 13px;
        }

        .customer-copy .notice {
            font-size: 10px;
            padding: 9px;
            margin-top: 9px;
        }

        .customer-copy .signatures {
            margin-top: 14px;
            font-size: 12px;
        }

        .customer-copy .signature-space {
            height: 30px;
        }

        /* LABEL UNIT SERVIS */
        .unit-copy {
            padding: 7mm;
        }

        .unit-brand img {
            width: 55px;
            height: 55px;
        }

        .unit-brand h3 {
            font-size: 22px;
        }

        .unit-brand p {
            font-size: 10px;
        }

        .unit-label {
            font-size: 11px;
            padding: 7px 12px;
        }

        .unit-number {
            margin: 14px 0;
            padding: 13px;
        }

        .unit-number span {
            font-size: 11px;
        }

        .unit-number strong {
            font-size: 40px;
        }

        .unit-device {
            font-size: 27px;
            margin: 12px 0;
        }

        .unit-details {
            font-size: 14px;
            gap: 9px 20px;
        }

        .unit-details div {
            padding: 7px 0;
        }

        .unit-complaint {
            min-height: 58px;
            padding: 12px;
            font-size: 13px;
            margin-top: 12px;
        }

        .unit-complaint strong {
            font-size: 11px;
            margin-bottom: 6px;
        }

        /* KONTROL TEKNISI */
        .technician-section {
            margin-top: 12px;
            padding: 12px;
        }

        .technician-title {
            font-size: 13px;
            margin-bottom: 10px;
        }

        .technician-row {
            font-size: 12px;
            line-height: 2;
            gap: 15px;
        }

        .technician-notes {
            margin-top: 12px;
            font-size: 12px;
        }

        .note-line {
            height: 25px;
        }

        .unit-footer {
            margin-top: 12px;
            font-size: 9px;
        }

        /* QR CODE PELACAKAN SERVIS */
        .tracking-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
            padding: 7px 10px;
            border: 1px solid #c9dff2;
            border-radius: 5px;
            background: #f8fbff;
        }

        .tracking-qr {
            flex: 0 0 27mm;
            width: 27mm;
            height: 27mm;
        }

        .tracking-qr img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .tracking-info {
            flex: 1;
            font-size: 9px;
            line-height: 1.4;
            color: #334155;
        }

        .tracking-info strong {
            display: block;
            color: #1261a0;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .tracking-url {
            margin-top: 3px;
            color: #1261a0;
            font-size: 8px;
            overflow-wrap: anywhere;
        }

        .tracking-info small {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 8px;
        }

        /* QR CODE DI POJOK KANAN HEADER */
        .header-tracking {
            margin-left: auto;
            flex: 0 0 21mm;
            width: 21mm;
            text-align: center;
        }

        .header-tracking img {
            display: block;
            width: 19mm;
            height: 19mm;
            margin: 0 auto 2px;
            object-fit: contain;
        }

        .header-tracking span {
            display: block;
            color: #1261a0;
            font-size: 7px;
            font-weight: bold;
            white-space: nowrap;
        }        
    </style>
</head>

<body>

<button class="print-button" onclick="window.print()">
    Cetak Tanda Terima A4
</button>

<div class="sheet">

    <!-- NOTA ATAS: UNTUK PELANGGAN -->
    <section class="copy customer-copy">

        <div class="header">

            <img src="<?= base_url('assets/images/logo-mcs.png') ?>"
                class="logo" alt="Logo MCS">

            <div class="company">
                <h1>MCS COMPUTER</h1>
                <p>Computer & Security</p>
                <p>Penjualan, Servis Komputer, Laptop, Printer & CCTV</p>
            </div>

            <!-- QR CODE PELACAKAN -->
            <div class="header-tracking">
                <img src="<?= esc($trackingQrSvg) ?>"
                    alt="QR Code Pelacakan Servis">
                <span>SCAN LACAK SERVIS</span>
            </div>

        </div>
        <div class="copy-heading">
            <h2>TANDA TERIMA SERVIS</h2>
            <span class="copy-label">SALINAN PELANGGAN</span>
        </div>

        <div class="service-number">
            <span>NOMOR SERVIS</span>
            <strong><?= $esc($nomorServis) ?></strong>
        </div>

        <div class="columns">

            <div>
                <div class="section-title">INFORMASI PELANGGAN</div>
                <table>
                    <tr><td>Nama</td><td>: <strong><?= $esc($namaPelanggan) ?></strong></td></tr>
                    <tr><td>No. HP</td><td>: <?= $esc($noHp) ?></td></tr>
                    <tr><td>Alamat</td><td>: <?= $esc($alamat) ?></td></tr>
                </table>
            </div>

            <div>
                <div class="section-title">INFORMASI PERANGKAT</div>
                <table>
                    <tr><td>Jenis</td><td>: <?= $esc($jenisPerangkat) ?></td></tr>
                    <tr><td>Merek</td><td>: <?= $esc($merek) ?></td></tr>
                    <tr><td>Tipe</td><td>: <?= $esc($tipe) ?></td></tr>
                    <tr><td>Serial</td><td>: <?= $esc($serial) ?></td></tr>
                    <tr><td>Kelengkapan</td><td>: <?= $esc($kelengkapan) ?></td></tr>
                    <tr><td>Tanggal</td><td>: <?= $esc($tanggalMasuk) ?></td></tr>
                </table>
            </div>

        </div>

        <div class="section-title">KELUHAN PELANGGAN</div>
        <div class="complaint-box">
            <?= nl2br($esc($keluhan)) ?>
        </div>

        <div class="notice">
            <strong>Informasi:</strong>
            Tanda terima ini merupakan bukti penerimaan perangkat,
            bukan bukti pelunasan biaya servis. Simpan untuk proses pengambilan perangkat.
        </div>

        <div class="signatures">
            <div class="signature">
                Pelanggan
                <div class="signature-space"></div>
                <strong>( ................................ )</strong>
            </div>

            <div class="signature">
                Petugas Penerima
                <div class="signature-space"></div>
                <strong><?= $esc($petugasPenerima) ?></strong>
            </div>
        </div>

    </section>



    <!-- NOTA BAWAH: DITEMPEL PADA UNIT -->
    <section class="copy unit-copy">

        <div class="unit-header">
            <div class="unit-brand">
                <img src="<?= base_url('assets/images/logo-mcs.png') ?>"
                    alt="Logo MCS">

                <div>
                    <h3>MCS COMPUTER</h3>
                    <p>COMPUTER & SECURITY | KONTROL UNIT SERVIS</p>
                </div>
            </div>

            <span class="unit-label">LABEL UNIT SERVIS</span>
        </div>

        <div class="unit-number">
            <span>NOMOR SERVIS</span>
            <strong><?= $esc($nomorServis) ?></strong>
        </div>

        <div class="unit-device">
            <?= $esc($jenisPerangkat) ?> - <?= $esc($merek) ?>
            <?= $esc($tipe) ?>
        </div>

        <div class="unit-details">
            <div><strong>Pelanggan:</strong> <?= $esc($namaPelanggan) ?></div>
            <div><strong>No. HP:</strong> <?= $esc($noHp) ?></div>
            <div><strong>Serial Number:</strong> <?= $esc($serial) ?></div>
            <div><strong>Kelengkapan:</strong> <?= $esc($kelengkapan) ?></div>
            <div><strong>Tanggal Masuk:</strong> <?= $esc($tanggalMasuk) ?></div>
            <div><strong>Status:</strong> Diterima</div>
        </div>

        <div class="unit-complaint">
            <strong>KELUHAN / KETERANGAN KERUSAKAN</strong>
            <?= nl2br($esc($keluhan)) ?>
        </div>

        <div class="technician-section">
            <div class="technician-title">DIISI OLEH TEKNISI</div>

            <div class="technician-row">
                <div>
                    <strong>Teknisi Pemeriksa:</strong>
                    ................................................
                </div>
                <div>
                    <strong>Tanggal Pemeriksaan:</strong>
                    ............................
                </div>
            </div>

            <div class="technician-notes">
                <strong>CATATAN / HASIL PEMERIKSAAN</strong>
                <div class="note-line"></div>
                <div class="note-line"></div>
            </div>
        </div>

        <div class="unit-footer">
            <span>MCS COMPUTER & SECURITY</span>
            <span>Gunakan nomor servis untuk identifikasi unit</span>
        </div>

    </section>

</div>

</body>
</html>
