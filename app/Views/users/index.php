<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="bi bi-people me-2"></i>
            Daftar Pengguna
        </h3>

        <div>
            <a href="<?= site_url('users/create') ?>"
            class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Pengguna
            </a>

            <span class="badge text-bg-primary ms-2">
                <?= count($users) ?> Pengguna
            </span>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th width="60">No.</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role / Grup</th>
                        <th>ID</th>
                        <th>Aksi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (! empty($users)): ?>
                        <?php foreach ($users as $index => $user): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?= esc($user['username']) ?>
                                </td>
                                <td><?= esc($user['email'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $groups = explode(',', $user['user_groups'] ?? '');
                                    foreach ($groups as $group):
                                        $group = trim($group);
                                        if ($group === '') continue;

                                        $color = match ($group) {
                                            'superadmin' => 'danger',
                                            'kasir' => 'success',
                                            'teknisi' => 'warning',
                                            default => 'secondary',
                                        };
                                    ?>
                                        <span class="badge text-bg-<?= $color ?> me-1">
                                            <?= esc($group) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </td>
                                <td><?= esc($user['id']) ?></td>

                                <td>
                                    <?php if ((int) $user['id'] === 1): ?>
                                        <span class="badge text-bg-secondary">Dilindungi</span>
                                    <?php else: ?>

                                        <a href="<?= site_url('users/edit/' . $user['id']) ?>"
                                        class="btn btn-warning btn-sm mb-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button type="button"
                                            class="btn btn-info btn-sm mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#resetPassword<?= $user['id'] ?>"
                                            title="Reset Password">
                                            <i class="bi bi-key"></i>
                                        </button>
                                     
                                        <?php if ((int) $user['active'] === 1): ?>

                                            <form action="<?= site_url('users/deactivate/' . $user['id']) ?>"
                                                method="post" class="d-inline"
                                                onsubmit="return confirm('Nonaktifkan akun ini?')">
                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-danger btn-sm mb-1">
                                                    <i class="bi bi-person-x"></i>
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <form action="<?= site_url('users/activate/' . $user['id']) ?>"
                                                method="post" class="d-inline"
                                                onsubmit="return confirm('Aktifkan akun ini?')">
                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-success btn-sm mb-1">
                                                    <i class="bi bi-person-check"></i>
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int) $user['active'] === 1): ?>
                                        <span class="badge text-bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>                                
                            </tr>


                            <div class="modal fade" id="resetPassword<?= $user['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="<?= site_url('users/reset-password/' . $user['id']) ?>"
                                            method="post">

                                            <?= csrf_field() ?>

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-key me-2"></i>
                                                    Reset Password Pengguna
                                                </h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p>
                                                    Reset password untuk:
                                                    <strong><?= esc($user['username']) ?></strong>
                                                </p>

                                                <div class="mb-3">
                                                    <label class="form-label">Password Baru</label>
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

                                                <div class="alert alert-warning mb-0">
                                                    Pengguna akan diwajibkan mengganti password
                                                    saat login berikutnya.
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-key me-1"></i>
                                                    Reset Password
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>
                            
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
