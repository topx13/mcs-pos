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
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        body {
            margin: 0;
            padding: 20px;
            background: #e9eef5;
            color: #243247;
            font: 10px/1.35 Arial, Helvetica, sans-serif;
        }

        .print-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0 auto 15px;
        }

        .print-button {
            padding: 10px 16px;
            border: 0;
            border-radius: 5px;
            background: #1261a0;
            color: #fff;
            cursor: pointer;
            font: inherit;
        }

        .pdf-button {
            background: #15803d;
        }

        .sheet {
            display: grid;
            grid-template-rows: 1fr 1fr;
            width: 198mm;
            height: 285mm;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .12);
        }

        .copy {
            min-height: 0;
            overflow: hidden;
            padding: 5mm;
        }

        .customer-copy {
            border-bottom: 1px dashed #64748b;
        }

        .header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #1261a0;
        }

        .logo {
            flex: 0 0 48px;
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .company {
            min-width: 0;
        }

        .company h1 {
            margin: 0 0 3px;
            color: #1261a0;
            font-size: 19px;
        }

        .company p {
            margin: 2px 0;
            color: #64748b;
            font-size: 8px;
        }

        .header-tracking {
            flex: 0 0 18mm;
            margin-left: auto;
            text-align: center;
        }

        .header-tracking img {
            display: block;
            width: 16mm;
            height: 16mm;
            margin: 0 auto 2px;
            object-fit: contain;
        }

        .header-tracking span {
            display: block;
            color: #1261a0;
            font-size: 6px;
            font-weight: bold;
            white-space: nowrap;
        }

        .copy-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin: 6px 0;
        }

        .copy-heading h2 {
            margin: 0;
            color: #1261a0;
            font-size: 16px;
        }

        .copy-label,
        .unit-label {
            padding: 4px 7px;
            border: 1px solid #c9dff2;
            border-radius: 4px;
            color: #1261a0;
            font-size: 7px;
            font-weight: bold;
            text-align: center;
        }

        .service-number {
            margin-bottom: 6px;
            padding: 5px;
            border: 1px solid #c9dff2;
            border-radius: 5px;
            color: #1261a0;
            text-align: center;
        }

        .service-number span,
        .unit-number span {
            display: block;
            color: #64748b;
            font-size: 7px;
        }

        .service-number strong {
            font-size: 17px;
        }

        .columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .columns > div {
            min-width: 0;
        }

        .section-title {
            margin: 5px 0 3px;
            padding-bottom: 3px;
            border-bottom: 1px solid #cbd9e8;
            color: #1261a0;
            font-size: 8px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            padding: 2px;
            line-height: 1.25;
            overflow-wrap: anywhere;
            vertical-align: top;
        }

        td:first-child {
            width: 32%;
            color: #64748b;
        }

        .complaint-box {
            min-height: 24px;
            margin-top: 5px;
            padding: 6px;
            border: 1px solid #dbe4ee;
            border-radius: 4px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .notice {
            margin-top: 6px;
            padding: 6px 7px;
            border-left: 3px solid #e6a23c;
            background: #fff8e7;
            color: #72521a;
            font-size: 8px;
            line-height: 1.35;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            margin-top: 8px;
            text-align: center;
        }

        .signature {
            width: 50%;
        }

        .signature-space {
            height: 22px;
        }

        .signature strong {
            display: block;
            padding-top: 3px;
            border-top: 1px solid #64748b;
        }

        .unit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 6px;
            border-bottom: 2px solid #1261a0;
        }

        .unit-brand {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 8px;
        }

        .unit-brand img {
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .unit-brand h3 {
            margin: 0;
            color: #1261a0;
            font-size: 17px;
        }

        .unit-brand p {
            margin: 2px 0;
            color: #64748b;
            font-size: 7px;
        }

        .unit-label {
            border-color: #1261a0;
        }

        .unit-number {
            margin: 8px 0;
            padding: 7px;
            border: 2px solid #1261a0;
            border-radius: 5px;
            text-align: center;
        }

        .unit-number strong {
            display: block;
            margin-top: 2px;
            color: #1261a0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .unit-device {
            margin: 6px 0;
            color: #1261a0;
            font-size: 17px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .unit-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3px 12px;
            font-size: 9px;
        }

        .unit-details div {
            padding: 3px 0;
            border-bottom: 1px solid #e2e8f0;
            overflow-wrap: anywhere;
        }

        .unit-details strong {
            color: #475569;
        }

        .unit-complaint {
            min-height: 34px;
            margin-top: 7px;
            padding: 7px;
            border: 1px solid #cbd9e8;
            border-radius: 4px;
            overflow-wrap: anywhere;
        }

        .unit-complaint strong {
            display: block;
            margin-bottom: 3px;
            color: #1261a0;
            font-size: 8px;
        }

        .technician-section {
            margin-top: 7px;
            padding: 7px;
            border: 1px solid #cbd9e8;
            border-radius: 4px;
        }

        .technician-title {
            margin-bottom: 5px;
            color: #1261a0;
            font-size: 9px;
            font-weight: bold;
        }

        .technician-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            font-size: 8px;
            line-height: 1.8;
        }

        .technician-notes {
            margin-top: 6px;
            font-size: 8px;
        }

        .note-line {
            height: 17px;
            border-bottom: 1px solid #cbd9e8;
        }

        .unit-footer {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-top: 7px;
            color: #64748b;
            font-size: 7px;
        }

        @media screen and (max-width: 767px) {
            body {
                padding: 8px 0;
            }

            .sheet {
                zoom: .48;
            }

            .print-actions {
                padding: 0 8px;
            }
        }

        @media screen and (max-width: 374px) {
            .sheet {
                zoom: .42;
            }
        }

        @media print {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-actions {
                display: none !important;
            }

            .sheet {
                width: 198mm;
                height: 285mm;
                margin: 0;
                box-shadow: none;
                zoom: 1;
                break-inside: avoid;
            }

            .copy {
                break-inside: avoid;
            }

            body.pdf-customer .sheet {
                display: block;
                height: 285mm;
            }

            body.pdf-customer .customer-copy {
                width: 100%;
                height: 285mm;
                min-height: 285mm;
                border-bottom: 0;
                overflow: hidden;
            }

            body.pdf-customer .unit-copy {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="print-actions">
    <button class="print-button" type="button" onclick="window.print()">
        Cetak Tanda Terima A4 (Nota + Label Unit)
    </button>
    <button class="print-button pdf-button" type="button" onclick="saveCustomerPdf()">
        Simpan PDF (Nota Customer)
    </button>
</div>

<div class="sheet">

    <!-- NOTA ATAS: UNTUK PELANGGAN -->
    <section class="copy customer-copy">

        <div class="header">

            <img src="<?= base_url('assets/images/logo-mcs.png') ?>"
                class="logo" alt="Logo MCS">

            <div class="company">
                <h1>MANDIRI CAKRA SOLUSINDO</h1>
                <p>Penjualan, Servis Komputer, Laptop, Printer & CCTV</p>
                <p>Jl. Bukit Berbunga No. 116, Kota Batu</p>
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

<script>
    function saveCustomerPdf() {
        document.body.classList.add('pdf-customer');
        window.print();
    }

    // Kembalikan tampilan normal setelah dialog cetak ditutup.
    window.addEventListener('afterprint', function () {
        document.body.classList.remove('pdf-customer');
    });
</script>

</body>
</html>
