<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup sidebar">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            <!-- Notification Center -->
            <li class="nav-item dropdown" id="notificationDropdown">
                <a class="nav-link position-relative" href="#" id="notificationBell"
                   role="button" data-bs-toggle="dropdown" aria-expanded="false"
                   aria-label="Notifikasi">
                    <i class="bi bi-bell fs-5"></i>
                    <span id="notificationBadge"
                          class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                        0
                    </span>
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0"
                     aria-labelledby="notificationBell"
                     style="width: min(360px, calc(100vw - 24px));">
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                        <strong>Notifikasi</strong>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none p-0"
                                id="markAllNotificationsRead">
                            Tandai semua dibaca
                        </button>
                    </div>

                    <div id="notificationList" class="list-group list-group-flush"
                         style="max-height: 360px; overflow-y: auto;">
                        <div class="px-3 py-4 text-center text-body-secondary small">
                            Memuat notifikasi...
                        </div>
                    </div>

                    <div class="border-top px-3 py-2 text-center">
                        <span class="small text-body-secondary">Menampilkan 10 notifikasi terbaru</span>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <?php if (auth()->user()->can('users.manage')): ?>
                    <a class="nav-link" href="<?= site_url('users/edit/' . auth()->user()->id) ?>">
                        <i class="bi bi-person-circle"></i>
                        <?= esc(auth()->user()->username ?? 'Administrator') ?>
                    </a>
                <?php else: ?>
                    <span class="nav-link">
                    <i class="bi bi-person-circle"></i>
                    <?= esc(auth()->user()->username ?? 'Administrator') ?>
                    </span>
                <?php endif; ?>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('logout') ?>" class="nav-link text-danger"
                   onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<script>
(() => {
    'use strict';

    const latestUrl = <?= json_encode(site_url('notifications/latest')) ?>;
    const unreadUrl = <?= json_encode(site_url('notifications/unread-count')) ?>;
    const markReadUrl = <?= json_encode(site_url('notifications')) ?>;
    const listEl = document.getElementById('notificationList');
    const badgeEl = document.getElementById('notificationBadge');
    const markAllBtn = document.getElementById('markAllNotificationsRead');

    if (!listEl || !badgeEl || !markAllBtn) return;

    const escapeText = (value) => String(value ?? '');

    function updateBadge(count) {
        const total = Number(count) || 0;
        badgeEl.textContent = total > 99 ? '99+' : String(total);
        badgeEl.classList.toggle('d-none', total < 1);
    }

    function formatDate(value) {
        if (!value) return '';
        const date = new Date(String(value).replace(' ', 'T'));
        if (Number.isNaN(date.getTime())) return String(value);
        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit'
        }).format(date);
    }

    function iconFor(type) {
        const icons = {
            success: 'bi-check-circle-fill text-success',
            warning: 'bi-exclamation-triangle-fill text-warning',
            danger: 'bi-x-circle-fill text-danger',
            info: 'bi-info-circle-fill text-primary'
        };
        return icons[type] || icons.info;
    }

    function renderNotifications(items) {
        listEl.replaceChildren();

        if (!Array.isArray(items) || items.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-4 text-center text-body-secondary small';
            empty.textContent = 'Belum ada notifikasi.';
            listEl.appendChild(empty);
            return;
        }

        items.forEach((item) => {
            const link = document.createElement('a');
            link.href = item.url ? String(item.url) : '#';
            link.className = 'list-group-item list-group-item-action px-3 py-3';
            if (Number(item.is_read) === 0 || item.is_read === false) {
                link.classList.add('bg-body-tertiary');
            }

            const row = document.createElement('div');
            row.className = 'd-flex gap-2';

            const icon = document.createElement('i');
            icon.className = 'bi ' + iconFor(item.type) + ' mt-1';

            const content = document.createElement('div');
            content.className = 'flex-grow-1';

            const title = document.createElement('div');
            title.className = 'fw-semibold small';
            title.textContent = escapeText(item.title);

            const message = document.createElement('div');
            message.className = 'small text-body-secondary';
            message.textContent = escapeText(item.message);

            const date = document.createElement('div');
            date.className = 'small text-body-tertiary mt-1';
            date.textContent = formatDate(item.created_at);

            content.append(title, message, date);
            row.append(icon, content);
            link.appendChild(row);

            link.addEventListener('click', async (event) => {
                event.preventDefault();
                const targetUrl = item.url ? String(item.url) : '';
                try {
                    await fetch(markReadUrl + '/' + encodeURIComponent(item.id) + '/read', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });
                } catch (error) {
                    console.error('Gagal menandai notifikasi sebagai dibaca:', error);
                }

                if (targetUrl) {
                    window.location.href = targetUrl;
                } else {
                    await loadLatest();
                }
            });

            listEl.appendChild(link);
        });
    }

    async function loadLatest() {
        try {
            const response = await fetch(latestUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);

            const data = await response.json();
            renderNotifications(data.notifications || []);
            updateBadge(data.unread_count ?? data.count ?? 0);
        } catch (error) {
            console.error('Gagal memuat notifikasi:', error);
            listEl.replaceChildren();
            const errorEl = document.createElement('div');
            errorEl.className = 'px-3 py-4 text-center text-danger small';
            errorEl.textContent = 'Notifikasi gagal dimuat. Muat ulang halaman untuk mencoba lagi.';
            listEl.appendChild(errorEl);
        }
    }

    async function loadUnreadCount() {
        try {
            const response = await fetch(unreadUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const data = await response.json();
            updateBadge(data.unread_count ?? data.count ?? 0);
        } catch (error) {
            console.error('Gagal memuat jumlah notifikasi:', error);
        }
    }

    markAllBtn.addEventListener('click', async () => {
        markAllBtn.disabled = true;
        try {
            const response = await fetch(markReadUrl + '/read-all', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            await loadLatest();
        } catch (error) {
            console.error('Gagal menandai semua notifikasi:', error);
            alert('Notifikasi gagal diperbarui. Silakan coba lagi.');
        } finally {
            markAllBtn.disabled = false;
        }
    });

    document.getElementById('notificationBell')?.addEventListener('shown.bs.dropdown', loadLatest);

    loadUnreadCount();
    window.setInterval(loadUnreadCount, 30000);
})();
</script>
