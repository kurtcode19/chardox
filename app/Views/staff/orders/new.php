<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Left: Menu Grid -->
    <div class="col-md-8">
        <h4 class="mb-3"><i class="fas fa-utensils me-2"></i>Menu</h4>
        <div class="row" id="menu-container">
            <!-- Dynamically loaded via JS or rendered via PHP -->
            <?php foreach($menu_items as $item): ?>
            <div class="col-md-4 mb-3 menu-card-wrapper">
                <div class="card menu-card h-100" 
                     data-id="<?= $item['id'] ?>" 
                     data-name="<?= esc($item['name']) ?>" 
                     data-price="<?= $item['price'] ?>"
                     onclick="addToCart(<?= $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= $item['price'] ?>)">
                    <?php if($item['image']): ?>
                        <img src="<?= base_url('uploads/menu/'.$item['image']) ?>" class="card-img-top" alt="<?= esc($item['name']) ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white" style="height:150px;">
                            <i class="fas fa-hamburger fa-3x"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <h6 class="card-title"><?= esc($item['name']) ?></h6>
                        <p class="text-muted small mb-1"><?= esc($item['category_name'] ?? '') ?></p>
                        <span class="badge bg-success">₱ <?= number_format($item['price'], 2) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 sticky-top" style="top:20px;">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-shopping-cart me-2"></i>Current Order</h5>
                <div id="cart-table">
                    <table class="table table-sm table-borderless align-middle">
                        <thead><tr><th>Item</th><th>Qty</th><th>Sub</th><th></th></tr></thead>
                        <tbody id="cart-items"></tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-3" id="cart-total" style="display:none !important;">
                    <span class="fw-bold">Total: ₱ <span id="total-amount">0.00</span></span>
                </div>
                <button class="btn btn-primary w-100 mt-2" id="place-order-btn" disabled onclick="placeOrder()">
                    <i class="fas fa-check me-1"></i> Place Order
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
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
        // quick animation feedback
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Added ' + name,
            showConfirmButton: false,
            timer: 1000
        });
    }

    function renderCart() {
        let tbody = document.getElementById('cart-items');
        let total = 0;
        tbody.innerHTML = '';
        cart.forEach((item, index) => {
            let subtotal = item.price * item.qty;
            total += subtotal;
            tbody.innerHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary py-0" onclick="changeQty(${index}, -1)">-</button>
                        <span class="mx-1">${item.qty}</span>
                        <button class="btn btn-sm btn-outline-secondary py-0" onclick="changeQty(${index}, 1)">+</button>
                    </td>
                    <td>₱${subtotal.toFixed(2)}</td>
                    <td><button class="btn btn-sm btn-danger text-white py-0" onclick="removeItem(${index})"><i class="fas fa-times"></i></button></td>
                </tr>`;
        });
        document.getElementById('total-amount').textContent = total.toFixed(2);
        document.getElementById('cart-total').style.display = cart.length ? 'flex' : 'none';
        document.getElementById('place-order-btn').disabled = cart.length === 0;
    }

    function changeQty(index, delta) {
        cart[index].qty += delta;
        if (cart[index].qty < 1) cart.splice(index, 1);
        renderCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function placeOrder() {
        fetch('<?= site_url('staff/orders/store') ?>', {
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
                Swal.fire('Order Placed!', 'Order #' + data.order_number, 'success');
                cart = [];
                renderCart();
            } else {
                Swal.fire('Error', data.message || 'Could not place order', 'error');
            }
        });
    }

    // CSRF token may update after each request; this is handled by CI AJAX setup.
    // Better: add a global AJAX setup to update CSRF token automatically.
</script>
<?= $this->endSection() ?>