<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Jer\'s Burger') ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js (only for dashboard) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- jsPDF for PDF Export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.6.0/jspdf.plugin.autotable.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
</head>

<body class="admin-body">
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="sidebar admin-sidebar" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-5">
                <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="50" class="rounded shadow-sm">
            </div>
            <div class="list-group list-group-flush my-2 px-3">
                <div class="px-4 py-2 small text-white-50 text-uppercase fw-bold mt-2" style="font-size: 0.65rem; letter-spacing: 1.5px;">Menu</div>
                <a href="<?= site_url('dashboard') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (uri_string()=='dashboard'?'active':'') ?>">
                    <i class="fa-solid fa-grip-vertical me-3"></i> Dashboard
                </a>
                
                <?php if (session('role') == 'admin'): ?>
                <a href="<?= site_url('admin/categories') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'admin/categories')!==false?'active':'') ?>">
                    <i class="fa-solid fa-shapes me-3"></i> Categories
                </a>
                <a href="<?= site_url('admin/menu') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'admin/menu')!==false?'active':'') ?>">
                    <i class="fa-solid fa-burger me-3"></i> Menu Items
                </a>
                <a href="<?= site_url('admin/sales') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'admin/sales')!==false?'active':'') ?>">
                    <i class="fa-solid fa-chart-pie me-3"></i> Sales Analysis
                </a>
                <a href="<?= site_url('admin/users') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'admin/users')!==false?'active':'') ?>">
                    <i class="fa-solid fa-users-gear me-3"></i> Staff Accounts
                </a>
                <?php endif; ?>

                <?php if (session('role') == 'staff' || session('role') == 'admin'): ?>
                <div class="px-4 py-2 small text-white-50 text-uppercase fw-bold mt-4" style="font-size: 0.65rem; letter-spacing: 1.5px;">Operations</div>
                <a href="<?= site_url('staff/orders') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'staff/orders')!==false && strpos(uri_string(),'list')===false ?'active':'') ?>">
                    <i class="fa-solid fa-circle-plus me-3"></i> New Order
                </a>
                <a href="<?= site_url('staff/orders/list') ?>" class="list-group-item list-group-item-action rounded-3 mb-1 <?= (strpos(uri_string(),'staff/orders/list')!==false?'active':'') ?>">
                    <i class="fa-solid fa-rectangle-list me-3"></i> Order Queue
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="admin-content-wrapper">
            <nav class="navbar navbar-expand-lg admin-top-nav px-4 py-3 shadow-sm">
                <div class="container-fluid p-0">
                    <button class="btn btn-outline-dark border-0 me-3" id="menu-toggle"><i class="fa-solid fa-bars-staggered"></i></button>
                    
                    <div class="d-flex align-items-center ms-auto">
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-bold mb-0 text-dark"><?= esc(session('name')) ?></div>
                            <small class="text-muted text-uppercase" style="font-size: 0.65rem;"><?= esc(session('role')) ?></small>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown">
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fa-solid fa-circle-user" style="font-size: 1.2rem;"></i>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-4 p-2">
                                <li><a class="dropdown-item py-2 rounded-3" href="<?= site_url('logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket me-2 text-danger"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?= base_url('js/custom.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
    <script>
        $(document).ajaxSend(function(e, xhr, options) {
            xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
        });
    </script>
</body>
</html>