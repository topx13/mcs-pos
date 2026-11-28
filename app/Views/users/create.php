<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Pengguna</h3>
    </div>

    <form action="<?= site_url('users/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="card-body">

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                       class="form-control"
                       value="<?= old('username') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="<?= old('email') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control"
                       minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirm"
                       class="form-control"
                       minlength="8" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Pilih Role</option>
                    <option value="kasir">Kasir</option>
                    <option value="teknisi">Teknisi</option>
                    <option value="superadmin">Administrator</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <a href="<?= site_url('users') ?>" class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Pengguna
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
