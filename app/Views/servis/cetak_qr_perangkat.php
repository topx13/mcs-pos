
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            color: #172b4d;
            background: #f1f4f8;
        }

        .label {
            width: 70mm;
            min-height: 45mm;
            margin: 20px auto;
            padding: 5mm;
            background: #fff;
            border: 1px solid #d7deea;
            border-radius: 3mm;
            text-align: center;
        }

        .brand {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #1455a0;
        }

        .subtitle {
            margin-top: 2px;
            font-size: 9px;
            color: #667085;
        }

        .qr {
            margin: 5px auto;
            width: 25mm;
            height: 25mm;
        }

        .qr svg {
            width: 100%;
            height: 100%;
        }

        .kode {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        .perangkat {
            font-size: 9px;
            margin-top: 3px;
            color: #475467;
        }

        .footer {
            font-size: 8px;
            margin-top: 5px;
            color: #667085;
        }

        .actions {
            text-align: center;
            margin: 20px auto;
        }

        button {
            padding: 10px 20px;
            border: 0;
            border-radius: 6px;
            background: #1455a0;
            color: white;
            cursor: pointer;
        }

        @media print {
            @page {
                size: 70mm 45mm;
                margin: 0;
            }

            body {
                padding: 0;
                background: white;
            }

            .label {
                margin: 0;
                border: none;
                border-radius: 0;
                width: 70mm;
                min-height: 45mm;
                page-break-after: avoid;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="label">
        <div class="brand">MCS COMPUTER</div>
        <div class="subtitle">IDENTITAS PERANGKAT</div>

        <div class="qr">
            <img
                src="<?= esc($qrSvg, 'attr') ?>"
                alt="QR Code Perangkat"
                class="qr-image"
            >
        </div>

        <div class="kode">
            <?= esc($perangkat['kode_perangkat']) ?>
        </div>

        <div class="perangkat">
            <?= esc($perangkat['jenis_perangkat']) ?>
            <?= esc($perangkat['merek'] ?? '') ?>
            <?= esc($perangkat['tipe'] ?? '') ?>
        </div>

        <div class="footer">
            MCS Computer &amp; Security
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()">Cetak QR Code</button>
    </div>

</body>
</html>
