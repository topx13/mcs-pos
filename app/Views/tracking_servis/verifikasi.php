<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak Servis - MCS Computer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .tracking-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #0d6efd;
        }

        .otp-input {
            letter-spacing: 12px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            padding: 14px;
        }
    </style>
</head>

<body>

<div class="card tracking-card">
    <div class="card-body p-4 p-md-5">

        <div class="text-center mb-4">
            <div class="brand">MCS COMPUTER</div>
            <div class="text-muted small">Layanan Pelacakan Servis</div>
        </div>

        <div class="text-center mb-4">
            <div class="mb-3">
                <span class="fs-1">🔐</span>
            </div>

            <h5 class="fw-bold">Verifikasi Pelanggan</h5>

            <p class="text-muted small">
                Masukkan 4 digit terakhir nomor HP yang
                digunakan saat mendaftarkan servis.
            </p>
        </div>

        <div class="bg-light rounded-3 p-3 text-center mb-4">
            <div class="text-muted small">Nomor Servis</div>
            <div class="fw-bold"><?= esc($noServis) ?></div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger small">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?= site_url('lacak-servis/' . rawurlencode($token) . '/verifikasi') ?>">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    4 Digit Terakhir Nomor HP
                </label>

                <input
                    type="text"
                    name="kode_verifikasi"
                    class="form-control otp-input"
                    placeholder="••••"
                    maxlength="4"
                    minlength="4"
                    inputmode="numeric"
                    pattern="[0-9]{4}"
                    autocomplete="off"
                    required
                    autofocus
                >
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                Verifikasi & Lacak Servis
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                MCS (Mandiri Cakra Solusindo)<br>
                Terima kasih telah mempercayakan servis kepada kami.
            </small>
        </div>

    </div>
</div>

</body>
</html>
