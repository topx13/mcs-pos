<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= $isOwnProfile ? 'Profil Pengguna' : 'Edit Pengguna' ?></h3>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success mx-3 mt-3"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger mx-3 mt-3"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger mx-3 mt-3">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($isOwnProfile): ?>
        <div class="card-body">
            <p class="mb-1"><strong>Username:</strong> <?= esc($user->username) ?></p>
            <p class="mb-0"><strong>Email:</strong> <?= esc($user->email) ?></p>
        </div>

        <form action="<?= site_url('users/change-password') ?>" method="post">
            <?= csrf_field() ?>
            <div class="card-body border-top">
                <h5 class="mb-3">Ganti Password</h5>

                <div class="mb-3">
                    <label class="form-label" for="password">Password Baru</label>
                    <input type="password" id="password" name="password"
                        class="form-control" minlength="8" autocomplete="new-password" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password_confirm">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirm" name="password_confirm"
                        class="form-control" minlength="8" autocomplete="new-password" required>
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= site_url('/') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-key me-1"></i>
                    Ganti Password
                </button>
            </div>
        </form>
    <?php else: ?>
        <form action="<?= site_url('users/update/' . $user->id) ?>" method="post">
            <?= csrf_field() ?>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        class="form-control"
                        value="<?= esc(old('username', $user->username)) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="<?= esc(old('email', $user->email)) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="kasir" <?= old('role', $role) === 'kasir' ? 'selected' : '' ?>>
                            Kasir
                        </option>
                        <option value="teknisi" <?= old('role', $role) === 'teknisi' ? 'selected' : '' ?>>
                            Teknisi
                        </option>
                    </select>
                </div>

                <div class="alert alert-info">
                    Password tidak diubah melalui formulir ini.
                    Gunakan fitur reset password pada daftar pengguna.
                </div>
            </div>

            <div class="card-footer">
                <a href="<?= site_url('users') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
