<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (session('error')): ?>
    <div class="alert alert-danger border-0 rounded-3 mb-4"><?= esc(session('error')) ?></div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2 class="font-display fw-bold text-dark mb-0" style="font-size: 2.1rem; line-height: 1;">Store Command</h2>
        <p class="text-muted small mb-0 mt-1"><?= date('l, F j, Y') ?> &middot; Active shift for <?= esc(session('name')) ?></p>
    </div>
</div>

<!-- Asymmetric Bento Grid -->
<div class="row g-3 mb-4">
    <!-- Hero Dark Revenue Bento -->
    <div class="col-lg-6 stagger-1">
        <div class="bento-hero-dark h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-white-50 small fw-semibold">Completed Sales Today</span>
                <span class="status-pill-dark">
                    <span class="live-status-dot"></span>
                    <span>Live Shift</span>
                </span>
            </div>

            <div class="my-2">
                <div class="font-display fw-bold text-white" style="font-size: 3.3rem; line-height: 1;" data-countup="<?= (float) $today_sales ?>" data-format="currency">
                    ₱<?= number_format($today_sales, 2) ?>
                </div>
                <div class="text-white-50 small mt-2">
                    <span class="text-warning fw-semibold"><?= (int) $today_orders ?></span> total orders logged today
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="<?= site_url('staff/orders') ?>" class="btn btn-brand btn-sm rounded-pill px-4 py-2">
                    <i class="fa-solid fa-cash-register me-2"></i> Open POS Register
                </a>
                <a href="<?= site_url('staff/orders/list') ?>" class="btn btn-sm rounded-pill px-4 py-2 text-white border border-white border-opacity-25">
                    <i class="fa-solid fa-fire-burner me-2 text-warning"></i> Kitchen Queue
                </a>
            </div>
        </div>
    </div>

    <!-- Right Companion Bento Metrics (2x2) -->
    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-sm-6 stagger-2">
                <div class="bento-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-label">Orders Today</span>
                        <span class="recessed-icon-well text-brand"><i class="fa-solid fa-receipt"></i></span>
                    </div>
                    <div class="mt-3">
                        <div class="stat-value" data-countup="<?= (int) $today_orders ?>"><?= (int) $today_orders ?></div>
                        <div class="small text-muted mt-1">Kiosk & counter combined</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 stagger-2">
                <div class="bento-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-label">Top Seller</span>
                        <span class="recessed-icon-well text-gold"><i class="fa-solid fa-fire"></i></span>
                    </div>
                    <div class="mt-3">
                        <div class="fw-bold text-dark" style="font-size: 1.25rem; line-height: 1.2;"><?= esc($top_item) ?></div>
                        <div class="small text-muted mt-1">Most ordered item today</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 stagger-3">
                <div class="bento-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-label">Peak Order Hour</span>
                        <span class="recessed-icon-well text-primary"><i class="fa-solid fa-bolt"></i></span>
                    </div>
                    <div class="mt-3">
                        <div class="font-display fw-bold text-dark" style="font-size: 1.85rem; line-height: 1;"><?= esc($peak_hour) ?></div>
                        <div class="small text-muted mt-1">Highest order volume</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 stagger-3">
                <div class="bento-card h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-label">Avg. Prep Time</span>
                        <span class="recessed-icon-well text-success"><i class="fa-solid fa-stopwatch"></i></span>
                    </div>
                    <div class="mt-3">
                        <div class="font-display fw-bold text-dark" style="font-size: 1.85rem; line-height: 1;"><?= esc($avg_prep_time) ?></div>
                        <div class="small text-muted mt-1">Order to completion</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Order Activity Bento -->
<div class="table-card stagger-3">
    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
        <div>
            <h5 class="font-display fw-bold text-dark mb-0" style="font-size: 1.4rem;">Recent Orders Today</h5>
            <div class="text-muted small">Latest 5 tickets from kiosk and counter</div>
        </div>
        <a href="<?= site_url('staff/orders/list') ?>" class="btn btn-sm btn-light rounded-pill px-3">View All Tickets</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sleek">
            <thead>
                <tr>
                    <th>Ticket #</th>
                    <th>Channel</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted">No orders recorded today yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($recent_orders as $order): ?>
                <tr>
                    <td>
                        <div class="fw-bold text-dark">#<?= esc(substr($order['order_number'], -6)) ?></div>
                        <div class="text-muted" style="font-size: 0.74rem;"><?= esc($order['order_number']) ?></div>
                    </td>
                    <td>
                        <?php if (empty($order['staff_id'])): ?>
                            <span class="status-pill-monolith py-1 px-2" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-tablet-screen-button text-brand"></i> Kiosk
                            </span>
                        <?php else: ?>
                            <span class="status-pill-monolith py-1 px-2" style="font-size: 0.74rem;">
                                <i class="fa-solid fa-cash-register text-muted"></i> Counter POS
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $badgeClass = $order['status'] === 'completed'
                            ? 'badge-soft-success'
                            : ($order['status'] === 'pending' ? 'badge-soft-warning' : 'badge-soft-info');
                        ?>
                        <span class="badge-sleek <?= $badgeClass ?> text-capitalize">
                            <?= esc($order['status']) ?>
                        </span>
                    </td>
                    <td class="font-display fw-bold text-end text-dark" style="font-size: 1.25rem;">₱<?= number_format($order['total_amount'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
