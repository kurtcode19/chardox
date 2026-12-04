<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <title><?= esc($title ?? "Jer's Burger Portal") ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
</head>

<body class="admin-body">
    <div class="d-flex" id="wrapper">
        <!-- Dark Rail Sidebar -->
        <aside class="sidebar admin-sidebar" id="sidebar-wrapper">
            <div class="sidebar-brand">
                <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="42" class="rounded-3">
                <div>
                    <div class="sidebar-brand-title">JER'S BURGER</div>
                    <div class="sidebar-brand-sub">Store Operations</div>
                </div>
            </div>

            <div class="list-group list-group-flush px-3 py-2 flex-grow-1">
                <div class="sidebar-section-label">Overview</div>
                <a href="<?= site_url('dashboard') ?>" class="list-group-item list-group-item-action <?= (uri_string() === 'dashboard' ? 'active' : '') ?>">
                    <i class="fa-solid fa-grid-2 fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>

                <?php if (session('role') === 'staff' || session('role') === 'admin'): ?>
                <div class="sidebar-section-label">Counter & Kitchen</div>
                <a href="<?= site_url('staff/orders') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'staff/orders') !== false && strpos(uri_string(), 'list') === false ? 'active' : '') ?>">
                    <i class="fa-solid fa-cash-register"></i>
                    <span>POS Register</span>
                </a>
                <a href="<?= site_url('staff/orders/list') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'staff/orders/list') !== false ? 'active' : '') ?>">
                    <i class="fa-solid fa-fire-burner"></i>
                    <span>Kitchen Queue</span>
                </a>
                <?php endif; ?>

                <?php if (session('role') === 'admin'): ?>
                <div class="sidebar-section-label">Store Management</div>
                <a href="<?= site_url('admin/menu') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/menu') !== false ? 'active' : '') ?>">
                    <i class="fa-solid fa-burger"></i>
                    <span>Menu Items</span>
                </a>
                <a href="<?= site_url('admin/categories') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/categories') !== false ? 'active' : '') ?>">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Categories</span>
                </a>
                <a href="<?= site_url('admin/sales') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/sales') !== false ? 'active' : '') ?>">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Sales Reports</span>
                </a>
                <a href="<?= site_url('admin/users') ?>" class="list-group-item list-group-item-action <?= (strpos(uri_string(), 'admin/users') !== false ? 'active' : '') ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Staff Accounts</span>
                </a>
                <?php endif; ?>
            </div>

            <!-- Sidebar Bottom: Kiosk Link & User Card -->
            <div class="p-3 d-flex flex-column gap-2 border-top border-white border-opacity-10">
                <a href="<?= site_url('/') ?>" target="_blank" class="btn btn-sm w-100 text-start text-white-50 border border-white border-opacity-10 rounded-3 py-2 px-3 d-flex align-items-center justify-content-between">
                    <span><i class="fa-solid fa-display me-2 text-warning"></i>Customer Kiosk</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem;"></i>
                </a>

                <div class="sidebar-user-card">
                    <div class="sidebar-avatar">
                        <?= esc(strtoupper(substr((string) session('name'), 0, 1))) ?>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-white fw-semibold text-truncate" style="font-size: 0.84rem; line-height: 1.2;"><?= esc(session('name')) ?></div>
                        <div class="text-white-50 text-capitalize" style="font-size: 0.72rem;"><?= esc(session('role')) ?></div>
                    </div>
                    <form method="post" action="<?= site_url('logout') ?>" class="m-0">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm text-white-50 p-1" title="Sign out" aria-label="Sign out">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="admin-content-wrapper">
            <nav class="navbar navbar-expand-lg admin-top-nav px-4 py-2">
                <div class="container-fluid p-0">
                    <button class="action-icon-btn me-3" id="menu-toggle" type="button" aria-label="Toggle sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <div class="d-none d-sm-inline-flex align-items-center gap-2">
                        <span class="status-pill-monolith">
                            <i class="fa-regular fa-clock text-brand"></i>
                            <span id="live-clock">--:--:--</span>
                        </span>
                        <span class="status-pill-monolith d-none d-lg-inline-flex">
                            <span class="live-status-dot"></span>
                            <span>Kitchen Online</span>
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <a href="<?= site_url('staff/orders/list') ?>" class="btn btn-light btn-sm rounded-pill px-3 d-none d-md-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-fire-burner text-brand"></i> Queue
                        </a>
                        <a href="<?= site_url('staff/orders') ?>" class="btn btn-brand btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-plus"></i> New Order
                        </a>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4 portal-page-enter">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= base_url('js/custom.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
