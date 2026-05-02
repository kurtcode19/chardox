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
        <div class="admin-card-light stat-card h-100">
            <div>
                <p class="stat-label mb-1">Total Sales Today</p>
                <h2 class="fw-800 text-dark mb-0">₱<?= number_format($today_sales, 2) ?></h2>
            </div>
            <div class="stat-icon-circle bg-gold text-dark"><i class="fas fa-coins"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card-light stat-card h-100">
            <div>
                <p class="stat-label mb-1">Total Orders</p>
                <h2 class="fw-800 text-dark mb-0"><?= $today_orders ?></h2>
            </div>
            <div class="stat-icon-circle bg-primary bg-opacity-10 text-primary"><i class="fas fa-shopping-bag"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card-light stat-card h-100">
            <div>
                <p class="stat-label mb-1">Registered Staff</p>
                <h2 class="fw-800 text-dark mb-0">Active</h2>
            </div>
            <div class="stat-icon-circle bg-success bg-opacity-10 text-success"><i class="fas fa-user-check"></i></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card-light mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Live Order Activity</h5>
                <a href="<?= site_url('staff/orders/list') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Queue</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th class="border-0">Order ID</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-dark">
                        <?php if(empty($recent_orders)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No orders recorded today yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach($recent_orders as $order): ?>
                        <tr>
                            <td class="py-3 fw-bold"><?= $order['order_number'] ?></td>
                            <td><span class="badge rounded-pill badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                            <td class="fw-bold text-end">₱<?= number_format($order['total_amount'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card-light mb-4">
            <h5 class="fw-bold text-dark mb-4">Performance Highlights</h5>
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon-circle bg-warning bg-opacity-10 text-warning me-3"><i class="fas fa-star"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark">Jersey Burger</h6>
                    <small class="text-muted">Top selling item this week</small>
                </div>
            </div>
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon-circle bg-info bg-opacity-10 text-info me-3"><i class="fas fa-chart-line"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark">Morning Peak</h6>
                    <small class="text-muted">Highest traffic at 11:00 AM</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="stat-icon-circle bg-danger bg-opacity-10 text-danger me-3"><i class="fas fa-clock"></i></div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark">Avg. Prep Time</h6>
                    <small class="text-muted">12 minutes per order</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>