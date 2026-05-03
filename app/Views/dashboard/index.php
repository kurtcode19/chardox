<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark mb-1">Welcome Back, <?= esc(session('name')) ?>!</h2>
        <p class="text-muted">Here's what's happening today at Jer's Burger.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="admin-card-light stat-card shadow-sm h-100">
            <div>
                <p class="stat-label mb-2">Total Sales Today</p>
                <h2 class="fw-bold text-dark mb-0">₱<?= number_format($today_sales, 2) ?></h2>
            </div>
            <div class="stat-icon-circle bg-gold text-white shadow-sm"><i class="fa-solid fa-coins"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card-light stat-card shadow-sm h-100">
            <div>
                <p class="stat-label mb-2">Total Orders</p>
                <h2 class="fw-bold text-dark mb-0"><?= $today_orders ?></h2>
            </div>
            <div class="stat-icon-circle bg-gold text-white shadow-sm"><i class="fa-solid fa-bag-shopping"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card-light stat-card shadow-sm h-100">
            <div>
                <p class="stat-label mb-2">Service Status</p>
                <h2 class="fw-bold text-dark mb-0">Online</h2>
            </div>
            <div class="stat-icon-circle bg-success text-white shadow-sm"><i class="fa-solid fa-signal"></i></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card-light shadow-sm mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-bolt-lightning me-2 text-gold"></i>Live Order Activity</h5>
                <a href="<?= site_url('staff/orders/list') ?>" class="btn btn-sm btn-dark rounded-pill px-3">View Queue</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sleek mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recent_orders)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No orders recorded today yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach($recent_orders as $order): ?>
                        <tr>
                            <td class="fw-bold text-dark">#<?= $order['order_number'] ?></td>
                            <td>
                                <span class="badge-sleek <?= $order['status'] == 'completed' ? 'badge-soft-success' : ($order['status'] == 'pending' ? 'badge-soft-warning' : 'badge-soft-primary') ?>">
                                    <?= strtoupper($order['status']) ?>
                                </span>
                            </td>
                            <td class="fw-bold text-end text-dark">₱<?= number_format($order['total_amount'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card-light shadow-sm mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chart-line me-2 text-gold"></i>Performance Today</h5>
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon-circle bg-light text-warning me-3 shadow-sm border" style="background: #FFF9F0 !important;"><i class="fa-solid fa-fire-flame-curved"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark"><?= esc($top_item) ?></h6>
                    <small class="text-muted">Top selling item today</small>
                </div>
            </div>
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon-circle bg-light text-info me-3 shadow-sm border" style="background: #F0F9FF !important;"><i class="fa-solid fa-bolt"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark"><?= esc($peak_hour) ?></h6>
                    <small class="text-muted">Peak traffic hour</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="stat-icon-circle bg-light text-danger me-3 shadow-sm border" style="background: #FFF5F5 !important;"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark"><?= esc($avg_prep_time) ?></h6>
                    <small class="text-muted">Avg. Prep Time</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>