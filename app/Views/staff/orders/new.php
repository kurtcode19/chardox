<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Left: Menu Grid -->
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-burger me-3 text-gold"></i>New Order</h4>
            <div class="badge-sleek badge-soft-info">Available Menu</div>
        </div>
        <div class="row g-3" id="menu-container">
            <?php foreach($menu_items as $item): ?>
            <div class="col-md-4 mb-2 menu-card-wrapper">
                <div class="admin-card-light shadow-sm p-0 overflow-hidden h-100 menu-card position-relative border-0" 
                     data-id="<?= $item['id'] ?>" 
                     data-name="<?= esc($item['name']) ?>" 
                     data-price="<?= $item['price'] ?>"
                     style="cursor: pointer; transition: transform 0.2s;"
                     onclick="addToCart(<?= $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= $item['price'] ?>)">
                    <?php if($item['image']): ?>
                        <div style="height: 140px; overflow: hidden;">
                            <img src="<?= base_url('uploads/menu/'.$item['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= esc($item['name']) ?>">
                        </div>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:140px;">
                            <i class="fa-solid fa-burger fa-3x opacity-25"></i>
                        </div>
                    <?php endif; ?>
                    <div class="p-3 text-center">
                        <h6 class="fw-bold text-dark mb-1"><?= esc($item['name']) ?></h6>
                        <p class="text-muted small mb-2 text-uppercase fw-600" style="font-size: 0.65rem; letter-spacing: 0.5px;"><?= esc($item['category_name'] ?? '') ?></p>
                        <span class="badge-sleek badge-soft-success">₱ <?= number_format($item['price'], 2) ?></span>
                    </div>
                    <div class="position-absolute top-0 end-0 p-2">
                        <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                            <i class="fa-solid fa-plus text-success" style="font-size: 0.8rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="col-md-4">
        <div class="admin-card-light shadow-sm sticky-top" style="top:90px; height: auto !important;">
            <div class="d-flex align-items-center mb-4">
                <div class="stat-icon-circle bg-dark text-white me-3" style="width: 40px; height: 40px; border-radius: 12px;">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 1rem;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-0">Current Order</h5>
            </div>
            
            <div id="cart-table" class="mb-4">
                <table class="table table-borderless align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th class="ps-0">Item</th>
                            <th>Qty</th>
                            <th class="text-end pe-0">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cart-items" class="text-dark fw-bold"></tbody>
                </table>
            </div>

            <div class="border-top pt-4" id="cart-total" style="display:none !important;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Amount Due</span>
                    <span class="h4 fw-bold text-dark mb-0">₱ <span id="total-amount">0.00</span></span>
                </div>
                <button class="btn btn-dark w-100 py-3 rounded-4 fw-bold shadow-sm" id="place-order-btn" disabled onclick="placeOrder()">
                    Confirm & Place Order <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </div>
            
            <div id="empty-cart-msg" class="text-center py-5">
                <i class="fa-solid fa-basket-shopping fa-3x mb-3 text-light"></i>
                <p class="text-muted mb-0">Your cart is empty.</p>
            </div>
        </div>
    </div>
</div>

<style>
.menu-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1) !important;
}
.extra-small {
    font-size: 0.65rem;
}
</style>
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
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1000,
            timerProgressBar: true,
        });
        Toast.fire({
            icon: 'success',
            title: 'Added ' + name
        });
    }

    function renderCart() {
        let tbody = document.getElementById('cart-items');
        let total = 0;
        tbody.innerHTML = '';
        
        if (cart.length === 0) {
            document.getElementById('empty-cart-msg').style.display = 'block';
            document.getElementById('cart-total').style.display = 'none';
            document.getElementById('cart-table').style.display = 'none';
        } else {
            document.getElementById('empty-cart-msg').style.display = 'none';
            document.getElementById('cart-total').style.display = 'block';
            document.getElementById('cart-table').style.display = 'block';
            
            cart.forEach((item, index) => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                tbody.innerHTML += `
                    <tr class="border-bottom border-light">
                        <td class="ps-0 py-3">
                            <div class="small fw-bold text-dark">${item.name}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">₱${item.price.toFixed(2)} / unit</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 20px; height: 20px;" onclick="changeQty(${index}, -1)">-</button>
                                <span class="small fw-bold">${item.qty}</span>
                                <button class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 20px; height: 20px;" onclick="changeQty(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-end pe-0 fw-bold">₱${subtotal.toFixed(2)}</td>
                        <td class="pe-0">
                            <button class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="removeItem(${index})"><i class="fa-solid fa-circle-xmark"></i></button>
                        </td>
                    </tr>`;
            });
        }
        
        document.getElementById('total-amount').textContent = total.toFixed(2);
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
                Swal.fire({
                    title: 'Order Successful!',
                    text: 'Order Number: ' + data.order_number,
                    icon: 'success',
                    confirmButtonColor: '#000',
                    confirmButtonText: 'Great!'
                });
                cart = [];
                renderCart();
            } else {
                Swal.fire('Error', data.message || 'Could not place order', 'error');
            }
        });
    }
</script>
<?= $this->endSection() ?>