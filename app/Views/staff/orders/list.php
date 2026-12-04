<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$counts = ['all' => count($orders), 'pending' => 0, 'preparing' => 0, 'ready' => 0, 'completed' => 0];
foreach ($orders as $o) {
    if (isset($counts[$o['status']])) {
        $counts[$o['status']]++;
    }
}
$nextStageMap = [
    'pending'   => ['status' => 'preparing', 'label' => 'Start Preparing', 'icon' => 'fa-fire-burner',   'btn' => 'btn-primary'],
    'preparing' => ['status' => 'ready',     'label' => 'Mark Ready',      'icon' => 'fa-bell-concierge','btn' => 'btn-success'],
    'ready'     => ['status' => 'completed', 'label' => 'Bump & Complete', 'icon' => 'fa-check-double',  'btn' => 'btn-dark'],
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="font-display fw-bold mb-0" style="font-size: 2rem; line-height: 1;">Kitchen Display (KDS)</h2>
        <p class="text-muted small mb-0 mt-1">Color-coded live tickets with aging alerts and one-tap bump bar.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <!-- Tactile Segmented Status Filter -->
        <div class="segmented-track" id="kds-status-filters" role="tablist">
            <button type="button" class="segmented-btn kds-filter-btn active" data-filter="all">
                All <span class="segmented-count" data-count="all"><?= $counts['all'] ?></span>
            </button>
            <button type="button" class="segmented-btn kds-filter-btn" data-filter="pending">
                Pending <span class="segmented-count" data-count="pending"><?= $counts['pending'] ?></span>
            </button>
            <button type="button" class="segmented-btn kds-filter-btn" data-filter="preparing">
                Preparing <span class="segmented-count" data-count="preparing"><?= $counts['preparing'] ?></span>
            </button>
            <button type="button" class="segmented-btn kds-filter-btn" data-filter="ready">
                Ready <span class="segmented-count" data-count="ready"><?= $counts['ready'] ?></span>
            </button>
            <button type="button" class="segmented-btn kds-filter-btn" data-filter="completed">
                Done <span class="segmented-count" data-count="completed"><?= $counts['completed'] ?></span>
            </button>
        </div>

        <button type="button" class="action-icon-btn" id="kds-theme-toggle" title="Toggle Dark Kitchen Mode" aria-label="Toggle Dark Kitchen Mode">
            <i class="fa-solid fa-moon"></i>
        </button>
        <button type="button" class="action-icon-btn" onclick="window.location.reload()" title="Refresh queue" aria-label="Refresh queue">
            <i class="fa-solid fa-rotate-right"></i>
        </button>
    </div>
</div>

<?php if (empty($orders)): ?>
    <div class="bento-card text-center py-5 text-muted">
        <i class="fa-solid fa-fire-burner fa-3x mb-3 opacity-25"></i>
        <h5 class="fw-bold text-dark mb-1">No orders in the kitchen queue</h5>
        <p class="small mb-3">Orders from the customer kiosk and counter POS will stream here.</p>
        <a href="<?= site_url('staff/orders') ?>" class="btn btn-brand rounded-pill px-4">Open POS Register</a>
    </div>
<?php else: ?>
    <div id="kds-stage">
        <div class="kds-grid" id="kds-board">
            <?php foreach ($orders as $order): ?>
                <?php
                $orderId = (int) $order['id'];
                $status = $order['status'];
                $items = $order_items[$orderId] ?? [];
                $next = $nextStageMap[$status] ?? null;
                $isKiosk = empty($order['staff_id']);
                ?>
                <article class="kds-ticket" id="order-card-<?= $orderId ?>" data-status="<?= esc($status) ?>" data-created="<?= esc(date('c', strtotime($order['created_at']))) ?>">
                    <div class="kds-ticket-header status-<?= esc($status) ?>">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="kds-source-tag">
                                    <i class="fa-solid <?= $isKiosk ? 'fa-tablet-screen-button' : 'fa-cash-register' ?>"></i>
                                    <?= $isKiosk ? 'Kiosk' : 'POS' ?>
                                </span>
                                <span class="small opacity-90 ticket-elapsed fw-semibold"></span>
                            </div>
                            <div class="kds-ticket-number">#<?= esc(substr($order['order_number'], -6)) ?></div>
                        </div>
                        <div class="text-end">
                            <span class="badge rounded-pill bg-white text-dark fw-bold text-capitalize ticket-status-label px-2 py-1">
                                <?= esc($status) ?>
                            </span>
                            <div class="small opacity-75 mt-1"><?= date('h:i A', strtotime($order['created_at'])) ?></div>
                        </div>
                    </div>

                    <div class="kds-ticket-body">
                        <?php foreach ($items as $item): ?>
                            <div class="kds-item-row">
                                <span class="kds-item-qty"><?= (int) $item['quantity'] ?>&times;</span>
                                <span class="fw-semibold text-dark flex-grow-1"><?= esc($item['item_name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="kds-ticket-footer">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted small me-1">Total</span>
                                <span class="font-display fw-bold text-dark" style="font-size: 1.3rem;">₱<?= number_format($order['total_amount'], 2) ?></span>
                            </div>
                            <select class="form-select form-select-sm status-select" data-id="<?= $orderId ?>" style="width: auto;" aria-label="Change order status">
                                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="preparing" <?= $status === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                <option value="ready" <?= $status === 'ready' ? 'selected' : '' ?>>Ready</option>
                                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>

                        <!-- Fitts's Law Full-Width Bump Bar -->
                        <button type="button"
                                class="kds-bump-btn next-stage-btn <?= $next ? $next['btn'] : 'btn-light d-none' ?>"
                                data-id="<?= $orderId ?>"
                                data-next="<?= $next ? esc($next['status']) : '' ?>">
                            <?php if ($next): ?>
                                <i class="fa-solid <?= $next['icon'] ?>"></i>
                                <span><?= esc($next['label']) ?></span>
                            <?php endif; ?>
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const nextStageConfig = {
    pending:   { status: 'preparing', label: 'Start Preparing', icon: 'fa-fire-burner',    btnClass: 'btn-primary' },
    preparing: { status: 'ready',     label: 'Mark Ready',      icon: 'fa-bell-concierge', btnClass: 'btn-success' },
    ready:     { status: 'completed', label: 'Bump & Complete', icon: 'fa-check-double',   btnClass: 'btn-dark' }
};

let activeFilter = 'all';

// Adaptive Dark Kitchen Mode (persisted in localStorage)
const kdsStage = document.getElementById('kds-stage');
const themeToggle = document.getElementById('kds-theme-toggle');
if (kdsStage && themeToggle) {
    const applyKdsTheme = (isDark) => {
        kdsStage.classList.toggle('kds-dark-stage', isDark);
        themeToggle.innerHTML = isDark ? '<i class="fa-solid fa-sun text-warning"></i>' : '<i class="fa-solid fa-moon"></i>';
    };
    let darkKds = localStorage.getItem('jb_kds_dark') === '1';
    applyKdsTheme(darkKds);
    themeToggle.addEventListener('click', () => {
        darkKds = !darkKds;
        localStorage.setItem('jb_kds_dark', darkKds ? '1' : '0');
        applyKdsTheme(darkKds);
    });
}

// Live Elapsed Wait Timers + Temporal Ticket Aging (5m warn, 10m urgent)
function updateElapsedTimers() {
    const now = Date.now();
    document.querySelectorAll('.kds-ticket').forEach(card => {
        const el = card.querySelector('.ticket-elapsed');
        card.classList.remove('aging-warn', 'aging-urgent');
        if (!el) return;
        if (card.dataset.status === 'completed') {
            el.textContent = '';
            return;
        }
        const created = Date.parse(card.dataset.created);
        if (Number.isNaN(created)) return;
        const mins = Math.max(0, Math.floor((now - created) / 60000));
        el.textContent = mins < 1 ? 'Just now' : `${mins}m ago`;

        if (mins >= 10) {
            card.classList.add('aging-urgent');
        } else if (mins >= 5) {
            card.classList.add('aging-warn');
        }
    });
}
updateElapsedTimers();
setInterval(updateElapsedTimers, 30000);

function applyKdsFilter() {
    document.querySelectorAll('.kds-ticket').forEach(card => {
        const shouldShow = (activeFilter === 'all' || card.dataset.status === activeFilter);
        if (shouldShow) {
            card.style.display = '';
            card.style.opacity = '1';
        } else {
            card.style.opacity = '0';
            setTimeout(() => {
                if (activeFilter !== 'all' && card.dataset.status !== activeFilter) {
                    card.style.display = 'none';
                }
            }, 220);
        }
    });
}

function recountStatuses() {
    const counts = { all: 0, pending: 0, preparing: 0, ready: 0, completed: 0 };
    document.querySelectorAll('.kds-ticket').forEach(card => {
        counts.all++;
        if (counts[card.dataset.status] !== undefined) {
            counts[card.dataset.status]++;
        }
    });
    Object.keys(counts).forEach(key => {
        const el = document.querySelector(`[data-count="${key}"]`);
        if (el) el.textContent = counts[key];
    });
}

document.querySelectorAll('.kds-filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.kds-filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activeFilter = this.dataset.filter;
        applyKdsFilter();
    });
});

function updateOrderStatus(orderId, newStatus) {
    const card = document.getElementById('order-card-' + orderId);
    const select = card.querySelector('.status-select');
    const prevStatus = card.dataset.status;

    fetch('<?= site_url('staff/orders/') ?>' + orderId + '/status', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': window.getCsrfToken()
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(res => res.json().then(data => ({ ok: res.ok, data })))
    .then(({ ok, data }) => {
        if (data.csrf_hash) window.updateCsrfToken(data.csrf_hash);
        if (!ok || !data.success) {
            select.value = prevStatus;
            Swal.fire('Error', data.message || 'Could not update order status.', 'error');
            return;
        }

        card.dataset.status = newStatus;
        select.value = newStatus;

        const header = card.querySelector('.kds-ticket-header');
        header.className = 'kds-ticket-header status-' + newStatus;
        card.querySelector('.ticket-status-label').textContent = newStatus;

        const nextBtn = card.querySelector('.next-stage-btn');
        const next = nextStageConfig[newStatus];
        if (next) {
            nextBtn.className = `kds-bump-btn next-stage-btn ${next.btnClass}`;
            nextBtn.dataset.next = next.status;
            nextBtn.innerHTML = `<i class="fa-solid ${next.icon}"></i><span>${next.label}</span>`;
        } else {
            nextBtn.className = 'kds-bump-btn next-stage-btn btn-light d-none';
            nextBtn.dataset.next = '';
        }

        window.pulseElement(card, 'ticket-updated');
        recountStatuses();
        updateElapsedTimers();
        applyKdsFilter();
    })
    .catch(() => {
        select.value = prevStatus;
        Swal.fire('Error', 'Network error while updating status.', 'error');
    });
}

document.querySelectorAll('.next-stage-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        if (this.dataset.next) {
            updateOrderStatus(this.dataset.id, this.dataset.next);
        }
    });
});

document.querySelectorAll('.status-select').forEach(sel => {
    sel.addEventListener('change', function () {
        updateOrderStatus(this.dataset.id, this.value);
    });
});
</script>
<?= $this->endSection() ?>
