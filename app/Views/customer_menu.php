<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <title>Order Kiosk - Jer's Burger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
</head>
<body class="kiosk-body">

    <!-- Kiosk Top Bar -->
    <header class="kiosk-topbar d-flex align-items-center px-3 px-lg-4 gap-3">
        <a href="<?= site_url('/') ?>" class="d-flex align-items-center gap-2 text-decoration-none me-2">
            <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="44" class="rounded-3">
            <div class="d-none d-sm-block">
                <div class="kiosk-brand-name">JER'S BURGER</div>
                <div class="text-muted" style="font-size: 0.72rem; line-height: 1;">Self-Order Kiosk</div>
            </div>
        </a>

        <!-- Dine-In / Take-Out Switch -->
        <div class="kiosk-order-type" role="group" aria-label="Order type">
            <button type="button" class="kiosk-order-type-btn active" data-type="Dine-In">
                <i class="fa-solid fa-utensils me-1"></i> Dine-In
            </button>
            <button type="button" class="kiosk-order-type-btn" data-type="Take-Out">
                <i class="fa-solid fa-bag-shopping me-1"></i> Take-Out
            </button>
        </div>

        <!-- Search -->
        <div class="kiosk-search-wrap ms-auto d-none d-md-block">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="kiosk-search" class="kiosk-search-input" placeholder="Search burgers, pizza, drinks...">
        </div>

        <a href="<?= site_url('login') ?>" class="btn btn-light btn-sm rounded-pill px-3 ms-auto ms-md-0 text-nowrap">
            <i class="fa-solid fa-lock me-1 text-muted"></i> Staff Portal
        </a>
    </header>

    <!-- 3-Column Big-Chain Kiosk Shell -->
    <div class="kiosk-shell">
        <!-- Left: Category Rail -->
        <aside class="kiosk-rail" aria-label="Menu categories">
            <button type="button" class="kiosk-rail-btn active" data-category="all" data-label="Full Menu">
                <span class="kiosk-rail-icon"><i class="fa-solid fa-fire"></i></span>
                <span>All Menu</span>
            </button>
            <?php
            $categoryIcons = [
                'burgers' => 'fa-burger',
                'pizza'   => 'fa-pizza-slice',
                'sides'   => 'fa-bowl-food',
                'drinks'  => 'fa-mug-saucer',
            ];
            foreach ($categories as $cat):
                $iconClass = $categoryIcons[strtolower($cat['name'])] ?? 'fa-utensils';
            ?>
            <button type="button" class="kiosk-rail-btn" data-category="<?= (int) $cat['id'] ?>" data-label="<?= esc($cat['name']) ?>">
                <span class="kiosk-rail-icon"><i class="fa-solid <?= $iconClass ?>"></i></span>
                <span><?= esc($cat['name']) ?></span>
            </button>
            <?php endforeach; ?>
        </aside>

        <!-- Center: Menu Stage -->
        <main class="kiosk-stage">
            <div class="kiosk-promo-strip">
                <div>
                    <h1 class="kiosk-promo-title">Fresh off the grill, made to order</h1>
                    <p class="mb-0 opacity-75" style="font-size: 0.92rem;">Tap any item to add it to your tray, then pay at the counter with your order number.</p>
                </div>
                <span class="kiosk-promo-pill d-none d-sm-inline-block">
                    <i class="fa-solid fa-bolt me-1"></i> Fast Counter Pickup
                </span>
            </div>

            <div class="d-flex align-items-baseline justify-content-between mb-3">
                <h2 class="kiosk-section-heading" id="active-category-title">Full Menu</h2>
                <span class="text-muted small fw-semibold" id="visible-item-count"><?= count($menu_items) ?> items</span>
            </div>

            <div class="kiosk-grid" id="menu-items-grid">
                <?php foreach ($menu_items as $item): ?>
                <article class="kiosk-card kiosk-item-wrapper"
                         data-id="<?= (int) $item['id'] ?>"
                         data-category-id="<?= (int) $item['category_id'] ?>"
                         data-search="<?= esc(strtolower($item['name'] . ' ' . ($item['description'] ?? '') . ' ' . ($item['category_name'] ?? ''))) ?>">
                    <span class="kiosk-card-qty-badge" id="card-badge-<?= (int) $item['id'] ?>">0</span>

                    <div class="kiosk-card-media" onclick="addToCart(<?= (int) $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= (float) $item['price'] ?>)">
                        <?php if ($item['image']): ?>
                            <img src="<?= base_url('uploads/menu/' . $item['image']) ?>" class="kiosk-card-img" alt="<?= esc($item['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <i class="fa-solid fa-burger fa-3x text-muted opacity-25"></i>
                        <?php endif; ?>
                    </div>

                    <div class="kiosk-card-body">
                        <h3 class="kiosk-card-title"><?= esc($item['name']) ?></h3>
                        <p class="kiosk-card-desc"><?= esc($item['description']) ?></p>
                        <div class="kiosk-card-footer">
                            <span class="kiosk-price-tag">₱<?= number_format($item['price'], 2) ?></span>
                            <button type="button" class="btn-kiosk-add" onclick="addToCart(<?= (int) $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= (float) $item['price'] ?>)">
                                <i class="fa-solid fa-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div id="no-search-results" class="text-center py-5 text-muted" style="display: none;">
                <i class="fa-solid fa-magnifying-glass fa-2x mb-2 opacity-50"></i>
                <p class="mb-0 fw-semibold">No menu items match your search.</p>
            </div>
        </main>

        <!-- Right: Order Bag Tray -->
        <aside class="kiosk-bag" aria-label="My order">
            <div class="kiosk-bag-header">
                <div>
                    <h3 class="font-display fw-bold mb-0" style="font-size: 1.5rem;">My Order</h3>
                    <span class="badge-sleek badge-soft-danger mt-1" id="bag-order-type-label">Dine-In</span>
                </div>
                <button type="button" class="btn btn-sm btn-light rounded-pill px-3" id="clear-cart-btn" style="display: none;" onclick="clearCart()">
                    Clear
                </button>
            </div>

            <div class="kiosk-bag-items">
                <div id="empty-cart-msg" class="text-center py-5 text-muted">
                    <div class="mb-3 opacity-25"><i class="fa-solid fa-bag-shopping fa-3x"></i></div>
                    <p class="fw-semibold text-dark mb-1">Your tray is empty</p>
                    <p class="small mb-0">Tap any burger, pizza, side, or drink to start your order.</p>
                </div>
                <div id="cart-items"></div>
            </div>

            <div class="kiosk-bag-footer">
                <div class="d-flex justify-content-between align-items-center mb-2 text-muted small">
                    <span>Items in tray</span>
                    <span class="fw-bold text-dark" id="bag-item-count">0</span>
                </div>
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <span class="fw-bold text-dark">Total</span>
                    <span class="font-display fw-bold text-dark" style="font-size: 1.85rem;">₱<span id="total-amount">0.00</span></span>
                </div>

                <button type="button" class="btn-kiosk-checkout" id="place-order-btn" disabled onclick="placeOrder()">
                    <span>Place Order</span>
                    <span class="font-display" style="font-size: 1.25rem;" id="checkout-btn-total">₱0.00</span>
                </button>
            </div>
        </aside>
    </div>

    <script>
        let cart = [];
        let orderType = 'Dine-In';
        let activeCategory = 'all';

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        function updateCsrfToken(token) {
            if (!token) return;
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) meta.setAttribute('content', token);
        }

        // Dine-In / Take-Out toggle
        document.querySelectorAll('.kiosk-order-type-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.kiosk-order-type-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                orderType = this.dataset.type;
                document.getElementById('bag-order-type-label').textContent = orderType;
            });
        });

        // Category rail & search filtering
        function applyFilters() {
            const searchInput = document.getElementById('kiosk-search');
            const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            let visible = 0;

            document.querySelectorAll('.kiosk-item-wrapper').forEach(card => {
                const matchCategory = activeCategory === 'all' || card.dataset.categoryId === activeCategory;
                const matchSearch = query === '' || card.dataset.search.includes(query);
                const show = matchCategory && matchSearch;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            document.getElementById('visible-item-count').textContent = visible + (visible === 1 ? ' item' : ' items');
            document.getElementById('no-search-results').style.display = visible === 0 ? 'block' : 'none';
        }

        document.querySelectorAll('.kiosk-rail-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.kiosk-rail-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeCategory = this.dataset.category;
                document.getElementById('active-category-title').textContent = this.dataset.label;
                applyFilters();
            });
        });

        const searchEl = document.getElementById('kiosk-search');
        if (searchEl) {
            searchEl.addEventListener('input', applyFilters);
        }

        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            renderCart();
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty < 1) cart.splice(index, 1);
            renderCart();
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            container.textContent = '';

            let total = 0;
            let totalQty = 0;

            // Reset all card badges
            document.querySelectorAll('.kiosk-item-wrapper').forEach(card => {
                card.classList.remove('in-cart');
                const badge = card.querySelector('.kiosk-card-qty-badge');
                if (badge) badge.textContent = '0';
            });

            if (cart.length === 0) {
                document.getElementById('empty-cart-msg').style.display = 'block';
                document.getElementById('clear-cart-btn').style.display = 'none';
                document.getElementById('place-order-btn').disabled = true;
            } else {
                document.getElementById('empty-cart-msg').style.display = 'none';
                document.getElementById('clear-cart-btn').style.display = 'inline-block';
                document.getElementById('place-order-btn').disabled = false;

                cart.forEach((item, index) => {
                    const subtotal = item.price * item.qty;
                    total += subtotal;
                    totalQty += item.qty;

                    // Update card highlight badge
                    const card = document.querySelector(`.kiosk-item-wrapper[data-id="${item.id}"]`);
                    if (card) {
                        card.classList.add('in-cart');
                        const badge = document.getElementById('card-badge-' + item.id);
                        if (badge) badge.textContent = item.qty;
                    }

                    const row = document.createElement('div');
                    row.className = 'kiosk-bag-row';

                    const info = document.createElement('div');
                    info.style.minWidth = '0';
                    const title = document.createElement('div');
                    title.className = 'fw-bold text-dark text-truncate';
                    title.textContent = item.name;
                    const unitPrice = document.createElement('div');
                    unitPrice.className = 'small text-muted';
                    unitPrice.textContent = `₱${item.price.toFixed(2)} each`;
                    info.append(title, unitPrice);

                    const controls = document.createElement('div');
                    controls.className = 'd-flex flex-column align-items-end gap-1 flex-shrink-0';

                    const sub = document.createElement('div');
                    sub.className = 'font-display fw-bold text-dark';
                    sub.style.fontSize = '1.15rem';
                    sub.textContent = `₱${subtotal.toFixed(2)}`;

                    const stepper = document.createElement('div');
                    stepper.className = 'kiosk-qty-stepper';

                    const minus = document.createElement('button');
                    minus.type = 'button';
                    minus.className = 'kiosk-qty-btn';
                    minus.setAttribute('aria-label', 'Decrease quantity');
                    minus.textContent = '−';
                    minus.addEventListener('click', () => changeQty(index, -1));

                    const qty = document.createElement('span');
                    qty.className = 'fw-bold small px-1';
                    qty.textContent = item.qty;

                    const plus = document.createElement('button');
                    plus.type = 'button';
                    plus.className = 'kiosk-qty-btn';
                    plus.setAttribute('aria-label', 'Increase quantity');
                    plus.textContent = '+';
                    plus.addEventListener('click', () => changeQty(index, 1));

                    stepper.append(minus, qty, plus);
                    controls.append(sub, stepper);
                    row.append(info, controls);
                    container.appendChild(row);
                });
            }

            document.getElementById('bag-item-count').textContent = totalQty;
            document.getElementById('total-amount').textContent = total.toFixed(2);
            document.getElementById('checkout-btn-total').textContent = '₱' + total.toFixed(2);
        }

        function placeOrder() {
            const totalText = document.getElementById('total-amount').textContent;
            Swal.fire({
                title: 'Send Order to Kitchen?',
                text: `${orderType} order totaling ₱${totalText}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#D62300',
                cancelButtonColor: '#52525B',
                confirmButtonText: 'Place Order',
                cancelButtonText: 'Review Tray'
            }).then((result) => {
                if (!result.isConfirmed) return;

                const btn = document.getElementById('place-order-btn');
                btn.disabled = true;

                fetch('<?= site_url('orders/store') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ items: cart.map(({ id, qty }) => ({ id, qty })) })
                })
                .then(res => res.json().then(data => ({ ok: res.ok, data })))
                .then(({ ok, data }) => {
                    if (data.csrf_hash) updateCsrfToken(data.csrf_hash);
                    if (ok && data.success) {
                        const shortCode = document.createElement('span');
                        shortCode.textContent = data.order_number.split('-').pop();
                        const typeSpan = document.createElement('span');
                        typeSpan.textContent = orderType;

                        Swal.fire({
                            icon: 'success',
                            title: 'Order Sent to Kitchen',
                            html: `
                                <div class="my-2">
                                    <span class="badge rounded-pill text-bg-warning px-3 py-2 fw-bold">${typeSpan.innerHTML}</span>
                                </div>
                                <div class="text-muted small mt-3">Your pickup number</div>
                                <div class="font-display fw-bold text-dark" style="font-size: 4rem; line-height: 1; color: #D62300 !important;">${shortCode.innerHTML}</div>
                                <p class="mt-3 mb-0 text-muted small">Please proceed to the counter to pay and collect your order.</p>
                            `,
                            confirmButtonColor: '#D62300',
                            confirmButtonText: 'Start New Order'
                        });
                        cart = [];
                        renderCart();
                    } else {
                        btn.disabled = false;
                        Swal.fire('Order Failed', data.message || 'Could not place your order.', 'error');
                    }
                })
                .catch(() => {
                    btn.disabled = false;
                    Swal.fire('Connection Error', 'Unable to reach the server. Please try again.', 'error');
                });
            });
        }
    </script>
</body>
</html>
