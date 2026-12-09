<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b8b">
    <title>Masuk | MCS POS</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-mcs.png') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>">
    <style>
        :root {
            --mcs-blue: #1557c0;
            --mcs-blue-dark: #123b8b;
            --mcs-ink: #17243b;
            --mcs-muted: #718096;
            --mcs-border: #dce4ef;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--mcs-ink);
            background: #f4f7fb;
        }
        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(420px, .95fr);
        }
        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 64px 7%;
            background:
                radial-gradient(circle at 15% 15%, rgba(37, 116, 220, .09), transparent 32%),
                radial-gradient(circle at 90% 85%, rgba(28, 83, 185, .08), transparent 30%),
                #fff;
        }
        .brand-panel::before, .brand-panel::after {
            content: "";
            position: absolute;
            width: 310px;
            height: 310px;
            border: 1px solid rgba(21, 87, 192, .08);
            border-radius: 50%;
            pointer-events: none;
        }
        .brand-panel::before { top: -185px; left: -130px; }
        .brand-panel::after { right: -190px; bottom: -190px; width: 430px; height: 430px; }
        .brand-content {
            position: relative;
            z-index: 1;
            width: min(100%, 540px);
            text-align: center;
        }
        .brand-logo {
            display: block;
            width: min(100%, 460px);
            height: auto;
            margin: 0 auto 34px;
            object-fit: contain;
        }
        .brand-heading {
            margin: 0;
            color: #18345f;
            font-size: clamp(22px, 2.3vw, 30px);
            font-weight: 750;
            letter-spacing: -.7px;
        }
        .brand-description {
            max-width: 420px;
            margin: 12px auto 0;
            color: #718096;
            font-size: 15px;
            line-height: 1.75;
        }
        .brand-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 30px;
            padding: 9px 15px;
            border: 1px solid #e2eaf5;
            border-radius: 999px;
            color: #45618a;
            background: rgba(255,255,255,.8);
            font-size: 12px;
            font-weight: 650;
            letter-spacing: .4px;
        }
        .brand-tag span {
            width: 7px; height: 7px; border-radius: 50%;
            background: #1e9b69;
            box-shadow: 0 0 0 4px rgba(30,155,105,.12);
        }
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px clamp(28px, 7vw, 100px);
            background: #f7f9fc;
        }
        .login-card { width: 100%; max-width: 420px; }
        .mobile-logo { display: none; }
        .eyebrow {
            margin: 0 0 12px;
            color: var(--mcs-blue);
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }
        h1 {
            margin: 0;
            color: #17243b;
            font-size: clamp(28px, 3vw, 36px);
            font-weight: 760;
            letter-spacing: -1.2px;
        }
        .intro {
            margin: 11px 0 30px;
            color: var(--mcs-muted);
            font-size: 14px;
            line-height: 1.7;
        }
        .alert {
            margin: 0 0 18px;
            padding: 12px 14px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.55;
        }
        .alert-danger { color: #9b2632; background: #fff0f1; border-color: #ffd5d9; }
        .alert-success { color: #176a49; background: #eaf8f1; border-color: #c9edda; }
        .field { margin-bottom: 19px; }
        .field label {
            display: block;
            margin-bottom: 8px;
            color: #34445e;
            font-size: 13px;
            font-weight: 650;
        }
        .input-wrap { position: relative; }
        .field input[type="email"], .field input[type="password"], .field input[type="text"] {
            display: block;
            width: 100%;
            height: 51px;
            padding: 0 15px;
            border: 1px solid var(--mcs-border);
            border-radius: 10px;
            outline: none;
            color: #1c2b43;
            background: #fff;
            font: inherit;
            font-size: 14px;
            transition: border-color .18s, box-shadow .18s;
        }
        .field input:focus {
            border-color: #4a83db;
            box-shadow: 0 0 0 4px rgba(37, 99, 190, .11);
        }
        .password-input { padding-right: 58px !important; }
        .toggle-password {
            position: absolute;
            top: 50%; right: 10px;
            transform: translateY(-50%);
            padding: 7px 8px;
            border: 0;
            border-radius: 6px;
            color: #65758e;
            background: transparent;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
        }
        .toggle-password:hover { color: var(--mcs-blue); background: #f1f5fb; }
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 2px 0 23px;
        }
        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #65758e;
            font-size: 13px;
        }
        .remember input { accent-color: var(--mcs-blue); }
        a { color: var(--mcs-blue); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .forgot { font-size: 13px; font-weight: 650; }
        .submit-button {
            display: block;
            width: 100%;
            min-height: 51px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(110deg, #1765cf, #1746a2);
            box-shadow: 0 8px 18px rgba(21, 78, 168, .2);
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .18s, box-shadow .18s;
        }
        .submit-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 11px 22px rgba(21, 78, 168, .26);
        }
        .security-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin: 26px 0 0;
            color: #8793a5;
            font-size: 12px;
        }
        .copyright {
            margin: 42px 0 0;
            color: #9aa5b5;
            font-size: 11px;
            text-align: center;
        }
        @media (max-width: 850px) {
            .login-shell { grid-template-columns: minmax(0, 1fr) minmax(360px, .9fr); }
            .brand-panel { padding: 40px 5%; }
            .brand-logo { width: min(100%, 360px); }
        }
        @media (max-width: 680px) {
            .login-shell { display: block; }
            .brand-panel { display: none; }
            .form-panel {
                min-height: 100vh;
                padding: 34px 24px;
                background: #fff;
            }
            .login-card { max-width: 430px; }
            .mobile-logo {
                display: block;
                width: min(220px, 70%);
                height: auto;
                margin: 0 auto 34px;
            }
            .intro { margin-bottom: 26px; }
            .copyright { margin-top: 34px; }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="brand-panel" aria-label="Identitas MCS">
        <div class="brand-content">
            <img class="brand-logo"
                 src="<?= base_url('assets/images/logo-mcs.webp') ?>"
                 alt="MCS Computer & Security">
            <h2 class="brand-heading">Teknologi untuk Mendukung Bisnis Anda</h2>
            <p class="brand-description">
                Kelola operasional toko dan layanan servis dengan lebih mudah,
                terstruktur, dan efisien.
            </p>
            <div class="brand-tag"><span></span> MCS POINT OF SALE</div>
        </div>
    </section>

    <section class="form-panel">
        <div class="login-card">
            <img class="mobile-logo"
                 src="<?= base_url('assets/images/logo-mcs.webp') ?>"
                 alt="MCS Computer & Security">

            <p class="eyebrow">MCS Point of Sale</p>
            <h1>Selamat datang</h1>
            <p class="intro">Masuk menggunakan akun Anda untuk melanjutkan ke sistem MCS POS.</p>

            <?php if (session('error') !== null) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= esc(session('error')) ?>
                </div>
            <?php elseif (session('errors') !== null) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php if (is_array(session('errors'))) : ?>
                        <?php foreach (session('errors') as $error) : ?>
                            <div><?= esc($error) ?></div>
                        <?php endforeach ?>
                    <?php else : ?>
                        <?= esc(session('errors')) ?>
                    <?php endif ?>
                </div>
            <?php endif ?>

            <?php if (session('message') !== null) : ?>
                <div class="alert alert-success" role="alert">
                    <?= esc(session('message')) ?>
                </div>
            <?php endif ?>

            <form action="<?= url_to('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        inputmode="email"
                        autocomplete="email"
                        placeholder="nama@email.com"
                        value="<?= old('email') ?>"
                        required
                        autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            class="password-input"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            required>
                        <button class="toggle-password" type="button" id="togglePassword"
                                aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-options">
                    <?php if (setting('Auth.sessionConfig')['allowRemembering']) : ?>
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1"
                                <?php if (old('remember')) : ?>checked<?php endif ?>>
                            Ingat saya
                        </label>
                    <?php else : ?>
                        <span></span>
                    <?php endif ?>

                    <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
                        <a class="forgot" href="<?= url_to('magic-link') ?>">Lupa password?</a>
                    <?php endif ?>
                </div>

                <button type="submit" class="submit-button">Masuk ke MCS POS</button>
            </form>

            <p class="security-note">Akses terbatas untuk pengguna MCS yang terdaftar.</p>
            <p class="copyright">&copy; <?= date('Y') ?> MCS Computer &amp; Security</p>
        </div>
    </section>
</main>

<script>
    (() => {
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');

        if (!password || !toggle) return;

        toggle.addEventListener('click', () => {
            const isPassword = password.type === 'password';
            password.type = isPassword ? 'text' : 'password';
            toggle.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
            toggle.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    })();
</script>
</body>
</html>
