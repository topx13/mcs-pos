<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Ringkasan statistik hari ini -->
<div class="row g-3 mb-3">
    <div class="col-xl-4 col-md-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= number_format($totalToday) ?></h3>
                <p>Total Aktivitas Hari Ini</p>
            </div>
            <i class="small-box-icon bi bi-activity"></i>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= number_format($activeUsersToday) ?></h3>
                <p>Pengguna Aktif Hari Ini</p>
            </div>
            <i class="small-box-icon bi bi-people"></i>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3><?= number_format($serviceActivitiesToday) ?></h3>
                <p>Aktivitas Servis Hari Ini</p>
            </div>
            <i class="small-box-icon bi bi-tools"></i>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clock-history me-1"></i>
            Riwayat Aktivitas Pengguna
        </h3>
        <div class="card-tools">
            <span class="badge text-bg-primary">
                <?= number_format(count($logs)) ?> data pada halaman ini
            </span>
        </div>
    </div>

    <div class="card-body">
        <form method="get" action="<?= site_url('activity-log') ?>" class="mb-4">
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <label for="q" class="form-label">Pencarian</label>
                    <input type="text" name="q" id="q" class="form-control"
                           value="<?= esc($keyword) ?>"
                           placeholder="Nama, aktivitas, keterangan, atau IP">
                </div>

                <div class="col-lg-2 col-md-6">
                    <label for="username" class="form-label">Pengguna</label>
                    <select name="username" id="username" class="form-select">
                        <option value="">Semua pengguna</option>
                        <?php foreach ($usernames as $item): ?>
                            <option value="<?= esc($item['username']) ?>"
                                <?= $username === $item['username'] ? 'selected' : '' ?>>
                                <?= esc($item['username']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label for="activity" class="form-label">Jenis Aktivitas</label>
                    <select name="activity" id="activity" class="form-select">
                        <option value="">Semua aktivitas</option>
                        <?php foreach ($activities as $item): ?>
                            <option value="<?= esc($item['activity']) ?>"
                                <?= $activity === $item['activity'] ? 'selected' : '' ?>>
                                <?= esc($item['activity']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-1 col-md-3">
                    <label for="date_from" class="form-label">Dari</label>
                    <input type="date" name="date_from" id="date_from"
                           class="form-control" value="<?= esc($dateFrom) ?>">
                </div>

                <div class="col-lg-1 col-md-3">
                    <label for="date_to" class="form-label">Sampai</label>
                    <input type="date" name="date_to" id="date_to"
                           class="form-control" value="<?= esc($dateTo) ?>">
                </div>

                <div class="col-lg-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" title="Terapkan filter">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div class="mt-3">
                <a href="<?= site_url('activity-log') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th style="min-width: 130px;">Waktu</th>
                        <th style="min-width: 110px;">Pengguna</th>
                        <th style="min-width: 190px;">Aktivitas</th>
                        <th style="min-width: 280px;">Keterangan</th>
                        <th style="min-width: 120px;">Alamat IP</th>
                        <th style="min-width: 240px;">Perangkat / Browser</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($logs)): ?>
                        <?php foreach ($logs as $index => $log): ?>
                            <tr>
                                <td><?= esc(($pager->getCurrentPage() - 1) * 20 + $index + 1) ?></td>
                                <td class="text-nowrap">
                                    <?= esc(date('d-m-Y H:i:s', strtotime($log['created_at']))) ?>
                                </td>
                                <td>
                                    <span class="badge text-bg-secondary">
                                        <?= esc($log['username'] ?? 'Guest') ?>
                                    </span>
                                </td>
                                <td><code><?= esc($log['activity']) ?></code></td>
                                <td><?= esc($log['description'] ?? '-') ?></td>
                                <td><?= esc($log['ip_address'] ?? '-') ?></td>
                                <td>
                                    <small class="text-muted">
                                        <?= esc($log['user_agent'] ?? '-') ?>
                                    </small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada aktivitas yang sesuai dengan filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <small class="text-muted">
                Menampilkan <?= count($logs) ?> data per halaman.
            </small>
            <?= $pager->links('default', 'default_full') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
