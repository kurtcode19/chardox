<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Kiosk - Jer's Burger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark kiosk-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="50" class="rounded">
            </a>
            <div class="ms-auto">
                <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-sm px-3 border-0">Staff Portal</a>
            </div>
        </div>
    </nav>

    <div class="kiosk-welcome-banner text-center">
        <div class="container">
            <h1 class="display-4 fw-800 mb-0">ORDER KIOSK</h1>
            <p class="lead text-white-50 mt-2">Pick your favorites and we'll start cooking!</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <!-- Menu Grid -->
            <div class="col-lg-8">
                <div class="row g-4" id="menu-items-grid">
                    <?php foreach($menu_items as $item): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="kiosk-card" onclick="addToCart(<?= $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= $item['price'] ?>)">
                            <?php if($item['image']): ?>
                                <img src="<?= base_url('uploads/menu/'.$item['image']) ?>" class="kiosk-card-img" alt="<?= esc($item['name']) ?>">
                            <?php else: ?>
                                <div class="kiosk-card-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                    <i class="fas fa-hamburger fa-3x"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="kiosk-card-body">
                                <h5 class="fw-bold mb-1"><?= esc($item['name']) ?></h5>
                                <p class="text-muted small flex-grow-1"><?= esc($item['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="kiosk-price-tag">₱<?= number_format($item['price'], 2) ?></span>
                                </div>
                                <button class="btn btn-kiosk-add mt-3">Add to Order</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="col-lg-4">
                <div class="card shadow border-0 rounded-4 sticky-top" style="top: 100px; background: #fff;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-shopping-basket fa-2x text-gold me-3"></i>
                            <h3 class="fw-bold mb-0">My Order</h3>
                        </div>
                        
                        <div id="cart-items-container" style="min-height: 200px;">
                            <p class="text-muted text-center py-5" id="empty-cart-msg">Select items from the menu to build your order.</p>
                            <table class="table table-borderless align-middle" id="cart-table" style="display:none;">
                                <tbody id="cart-items"></tbody>
                            </table>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h4 fw-bold mb-0">Total</span>
                            <span class="h4 fw-bold text-dark">₱<span id="total-amount">0.00</span></span>
                        </div>
                        
                        <button class="btn btn-kiosk-add py-3 fs-5" id="place-order-btn" disabled onclick="placeOrder()">
                            PLACE ORDER NOW <i class="fas fa-check-circle ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container text-center">
            <img src="<?= base_url('images/jers_logo.jpg') ?>" height="40" class="rounded mb-3 opacity-50">
            <p class="mb-0 small text-white-50">&copy; 2026 Jer's Burger. Self-Service Order Terminal.</p>
        </div>
    </footer>

    <script>
        let cart = [];

        function addToCart(id, name, price) {
            let existing = cart.find(item => item.id == id);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({id, name, price, qty: 1});
            }
            renderCart();
            Swal.fire({
                toast: true, position: 'top-end', icon: 'success',
                title: 'Added ' + name,
                showConfirmButton: false, timer: 1000
            });
        }

        function renderCart() {
            let tbody = document.getElementById('cart-items');
            let total = 0;
            tbody.innerHTML = '';
            
            if (cart.length > 0) {
                document.getElementById('empty-cart-msg').style.display = 'none';
                document.getElementById('cart-table').style.display = 'table';
                document.getElementById('place-order-btn').disabled = false;
            } else {
                document.getElementById('empty-cart-msg').style.display = 'block';
                document.getElementById('cart-table').style.display = 'none';
                document.getElementById('place-order-btn').disabled = true;
            }

            cart.forEach((item, index) => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                tbody.innerHTML += `
                    <tr>
                        <td width="60%"><span class="fw-bold d-block">${item.name}</span></td>
                        <td width="20%" class="text-center">
                            <span class="badge bg-light text-dark px-3 py-2 border">x${item.qty}</span>
                        </td>
                        <td class="text-end fw-bold">₱${subtotal.toFixed(2)}</td>
                    </tr>`;
            });
            document.getElementById('total-amount').textContent = total.toFixed(2);
        }

        function placeOrder() {
            Swal.fire({
                title: 'Confirm Order?',
                text: "Send order to kitchen for ₱" + document.getElementById('total-amount').textContent + "?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#FFD700',
                cancelButtonColor: '#333',
                confirmButtonText: 'SEND TO KITCHEN',
                color: '#000'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= site_url('orders/store') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
                        },
                        body: JSON.stringify({items: cart})
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Order Placed!',
                                html: `<h4>Your Order Number:</h4><h1 class="display-3 fw-bold text-primary mt-2">${data.order_number.split('-').pop()}</h1><p class="mt-3">Please proceed to the counter for payment.</p>`,
                                icon: 'success'
                            });
                            cart = [];
                            renderCart();
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>