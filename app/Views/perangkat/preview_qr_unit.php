<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    @page {
        size: <?= esc($paper) ?> <?= esc($orientation) ?>;
        margin: <?= esc(number_format((float) $margin, 1, '.', '')) ?>mm;
    }

    .print-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    #printArea {
        display: grid;
        grid-template-columns: repeat(<?= (int) $columns ?>, minmax(0, 1fr));
        gap: <?= esc(number_format((float) $gap, 1, '.', '')) ?>mm;
    }

    .qr-label {
        min-width: 0;
        min-height: calc(<?= (int) $qrSize ?>mm + 18mm);
        padding: 2mm;
        border: 0.25mm solid #aeb7c2;
        border-radius: 2mm;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1mm;
        text-align: center;
        color: #172b4d;
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .qr-image {
        display: block;
        width: <?= (int) $qrSize ?>mm;
        height: <?= (int) $qrSize ?>mm;
        object-fit: contain;
    }

    .unit-code {
        max-width: 100%;
        font-size: 9pt;
        line-height: 1.15;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .unit-status {
        max-width: 100%;
        font-size: 7.5pt;
        line-height: 1.2;
        color: #475467;
        overflow-wrap: anywhere;
    }

    @media print {
        html,
        body {
            width: 100%;
            min-height: 0;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        body * {
            visibility: hidden !important;
        }

        #printArea,
        #printArea * {
            visibility: visible !important;
        }

        #printArea {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .print-toolbar {
            display: none !important;
        }

        .qr-label {
            border-radius: 0;
            box-shadow: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="container-fluid">
    <div class="print-toolbar">
        <div>
            <h4 class="mb-1">Pratinjau Cetak QR Code Unit Baru</h4>
            <p class="text-muted mb-0">
                <?= count($perangkat) ?> label · <?= esc($paper) ?> <?= esc(ucfirst($orientation)) ?>
                · <?= (int) $columns ?> kolom · QR <?= (int) $qrSize ?> mm
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('perangkat/cetak-qr-unit') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
        </div>
    </div>

    <div id="printArea">
        <?php foreach ($perangkat as $item): ?>
            <article class="qr-label">
                <img
                    class="qr-image"
                    src="<?= esc($item['qr_data'], 'attr') ?>"
                    alt="QR Code <?= esc($item['kode_perangkat']) ?>"
                >
                <div class="unit-code"><?= esc($item['kode_perangkat']) ?></div>
                <div class="unit-status">Hubungi : 085179813321</div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
