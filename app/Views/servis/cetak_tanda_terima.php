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
    <link rel="stylesheet" href="<?= base_url('assets/css/servis/print-common.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/servis/cetak-tanda-terima.css') ?>">

    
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
