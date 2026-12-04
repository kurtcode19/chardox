<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Left: POS Touch Menu -->
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="font-display fw-bold mb-0" style="font-size: 2rem; line-height: 1;">POS Register</h2>
                <p class="text-muted small mb-0 mt-1">Tap any item to add to the current counter ticket.</p>
            </div>
            <div class="kiosk-search-wrap" style="max-width: 260px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="pos-search" class="kiosk-search-input bg-white pe-5" placeholder="Search menu...">
                <span class="kbd-hint">/</span>
            </div>
        </div>

        <!-- Tactile Segmented Category Control -->
        <?php if (! empty($categories)): ?>
        <div class="mb-4">
            <div class="segmented-track" id="category-filters" role="tablist">
                <button type="button" class="segmented-btn category-filter-btn active" data-category="all">
                    All Menu
                </button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="segmented-btn category-filter-btn" data-category="<?= (int) $cat['id'] ?>">
                        <?= esc($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="row g-3" id="menu-container">
            <?php foreach ($menu_items as $item): ?>
            <div class="col-6 col-md-4 menu-card-wrapper"
                 data-id="<?= (int) $item['id'] ?>"
                 data-category-id="<?= (int) $item['category_id'] ?>"
                 data-search="<?= esc(strtolower($item['name'] . ' ' . ($item['category_name'] ?? ''))) ?>">
                <div class="pos-tile d-flex flex-column"
                     onclick="addToCart(<?= (int) $item['id'] ?>, '<?= esc($item['name'], 'js') ?>', <?= (float) $item['price'] ?>)">
                    <span class="kiosk-card-qty-badge" id="pos-badge-<?= (int) $item['id'] ?>">0</span>

                    <?php if ($item['image']): ?>
                        <div style="height: 126px; overflow: hidden; background: #FAF9F7;">
                            <img src="<?= base_url('uploads/menu/' . $item['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= esc($item['name']) ?>" loading="lazy">
                        </div>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 126px;">
                            <i class="fa-solid fa-burger fa-2x opacity-25"></i>
                        </div>
                    <?php endif; ?>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="fw-bold text-dark small mb-1"><?= esc($item['name']) ?></div>
                        <div class="text-muted mb-2" style="font-size: 0.72rem;"><?= esc($item['category_name'] ?? '') ?></div>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="font-display fw-bold text-dark" style="font-size: 1.3rem;">₱<?= number_format($item['price'], 2) ?></span>
                            <span class="recessed-icon-well" style="width: 30px; height: 30px; border-radius: 9px; font-size: 0.8rem;">
                                <i class="fa-solid fa-plus text-brand"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right: Thermal-Receipt-Inspired Register -->
    <div class="col-lg-4">
        <div class="pos-receipt-card sticky-top" style="top: 84px;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="recessed-icon-well text-brand" style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                    <div>
                        <h5 class="font-display fw-bold mb-0" style="font-size: 1.45rem; line-height: 1;">Counter Ticket</h5>
                        <div class="text-muted small"><span id="pos-item-count">0</span> items</div>
                    </div>
                </div>
                <button type="button" class="action-icon-btn danger" id="pos-clear-btn" style="display: none;" onclick="clearCart()" title="Clear ticket" aria-label="Clear ticket">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>

            <hr class="pos-receipt-divider">

            <div id="cart-items-wrap" style="max-height: 310px; overflow-y: auto;">
                <div id="empty-cart-msg" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-cash-register fa-2x mb-2 opacity-25"></i>
                    <p class="small mb-0">Tap menu tiles to build an order.</p>
                </div>
                <div id="cart-items"></div>
            </div>

            <hr class="pos-receipt-divider">

            <!-- Quick Cash / Change Calculator -->
            <div id="cash-helper-wrap" class="mb-3" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted" style="font-size: 0.76rem; font-weight: 600;">Quick Cash Helper</span>
                    <span class="small fw-bold text-success" id="cash-change-display"></span>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    <button type="button" class="tender-chip" onclick="calcChange('exact')">Exact</button>
                    <button type="button" class="tender-chip" onclick="calcChange(200)">₱200</button>
                    <button type="button" class="tender-chip" onclick="calcChange(500)">₱500</button>
                    <button type="button" class="tender-chip" onclick="calcChange(1000)">₱1,000</button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-baseline mb-3">
                <span class="fw-semibold text-muted">Amount Due</span>
                <span class="font-display fw-bold text-dark" style="font-size: 2rem;">₱<span id="total-amount">0.00</span></span>
            </div>

            <button type="button" class="btn btn-brand w-100 py-3 rounded-3 fw-bold" id="place-order-btn" disabled onclick="placeOrder()">
                <i class="fa-solid fa-paper-plane me-2"></i> Send Order to Kitchen
            </button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let cart = [];
    let activeCategory = 'all';
    let lastAddedId = null;
    let currentTotal = 0;

    function applyPosFilters() {
        const query = document.getElementById('pos-search').value.trim().toLowerCase();
        document.querySelectorAll('.menu-card-wrapper').forEach(card => {
            const matchCat = activeCategory === 'all' || card.dataset.categoryId === activeCategory;
            const matchSearch = query === '' || card.dataset.search.includes(query);
            card.style.display = (matchCat && matchSearch) ? '' : 'none';
        });
    }

    document.querySelectorAll('.category-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.dataset.category;
            applyPosFilters();
        });
    });

    document.getElementById('pos-search').addEventListener('input', applyPosFilters);

    // Quick keyboard shortcut: press "/" to focus menu search
    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            document.getElementById('pos-search').focus();
        }
    });

    function addToCart(id, name, price) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price, qty: 1 });
        }
        lastAddedId = id;
        renderCart();
        const badge = document.getElementById('pos-badge-' + id);
        if (badge) window.pulseElement(badge, 'badge-pop');
        window.pulseElement(document.getElementById('total-amount'), 'total-bump');
    }

    function changeQty(index, delta) {
        cart[index].qty += delta;
        if (cart[index].qty < 1) cart.splice(index, 1);
        lastAddedId = null;
        renderCart();
        window.pulseElement(document.getElementById('total-amount'), 'total-bump');
    }

    function clearCart() {
        cart = [];
        lastAddedId = null;
        document.getElementById('cash-change-display').textContent = '';
        renderCart();
    }

    function calcChange(amount) {
        const display = document.getElementById('cash-change-display');
        if (amount === 'exact') {
            display.className = 'small fw-bold text-success';
            display.textContent = 'Exact cash';
            return;
        }
        const diff = amount - currentTotal;
        if (diff < 0) {
            display.className = 'small fw-bold text-danger';
            display.textContent = `Short ₱${Math.abs(diff).toFixed(2)}`;
        } else {
            display.className = 'small fw-bold text-success';
            display.textContent = `Change: ₱${diff.toFixed(2)}`;
        }
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        container.textContent = '';

        let total = 0;
        let totalQty = 0;

        document.querySelectorAll('.menu-card-wrapper .pos-tile').forEach(tile => {
            tile.classList.remove('in-cart');
            const badge = tile.querySelector('.kiosk-card-qty-badge');
            if (badge) badge.textContent = '0';
        });

        if (cart.length === 0) {
            document.getElementById('empty-cart-msg').style.display = 'block';
            document.getElementById('pos-clear-btn').style.display = 'none';
            document.getElementById('cash-helper-wrap').style.display = 'none';
            document.getElementById('place-order-btn').disabled = true;
        } else {
            document.getElementById('empty-cart-msg').style.display = 'none';
            document.getElementById('pos-clear-btn').style.display = 'inline-flex';
            document.getElementById('cash-helper-wrap').style.display = 'block';
            document.getElementById('place-order-btn').disabled = false;

            cart.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                totalQty += item.qty;

                const wrapper = document.querySelector(`.menu-card-wrapper[data-id="${item.id}"]`);
                if (wrapper) {
                    const tile = wrapper.querySelector('.pos-tile');
                    if (tile) tile.classList.add('in-cart');
                    const badge = document.getElementById('pos-badge-' + item.id);
                    if (badge) badge.textContent = item.qty;
                }

                const row = document.createElement('div');
                row.className = 'kiosk-bag-row' + (item.id === lastAddedId ? ' row-enter' : '');

                const info = document.createElement('div');
                info.style.minWidth = '0';
                const nameDiv = document.createElement('div');
                nameDiv.className = 'fw-bold text-dark small text-truncate';
                nameDiv.textContent = item.name;
                const priceDiv = document.createElement('div');
                priceDiv.className = 'text-muted';
                priceDiv.style.fontSize = '0.75rem';
                priceDiv.textContent = `₱${item.price.toFixed(2)} each`;
                info.append(nameDiv, priceDiv);

                const right = document.createElement('div');
                right.className = 'd-flex flex-column align-items-end gap-1 flex-shrink-0';

                const subDiv = document.createElement('div');
                subDiv.className = 'font-display fw-bold text-dark';
                subDiv.style.fontSize = '1.1rem';
                subDiv.textContent = `₱${subtotal.toFixed(2)}`;

                const stepper = document.createElement('div');
                stepper.className = 'kiosk-qty-stepper';

                const minus = document.createElement('button');
                minus.type = 'button';
                minus.className = 'kiosk-qty-btn';
                minus.textContent = '−';
                minus.addEventListener('click', () => changeQty(index, -1));

                const qtySpan = document.createElement('span');
                qtySpan.className = 'small fw-bold px-1';
                qtySpan.textContent = item.qty;

                const plus = document.createElement('button');
                plus.type = 'button';
                plus.className = 'kiosk-qty-btn';
                plus.textContent = '+';
                plus.addEventListener('click', () => changeQty(index, 1));

                stepper.append(minus, qtySpan, plus);
                right.append(subDiv, stepper);
                row.append(info, right);
                container.appendChild(row);
            });
        }

        currentTotal = total;
        document.getElementById('pos-item-count').textContent = totalQty;
        document.getElementById('total-amount').textContent = total.toFixed(2);
    }

    function placeOrder() {
        const btn = document.getElementById('place-order-btn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Sending to Kitchen...';

        fetch('<?= site_url('staff/orders/store') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': window.getCsrfToken()
            },
            body: JSON.stringify({ items: cart.map(({ id, qty }) => ({ id, qty })) })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            btn.innerHTML = originalHtml;
            if (data.csrf_hash) window.updateCsrfToken(data.csrf_hash);
            if (ok && data.success) {
                Swal.fire({
                    title: 'Order Sent to Kitchen',
                    text: 'Ticket #' + data.order_number,
                    icon: 'success',
                    confirmButtonColor: '#D62300',
                    confirmButtonText: 'Next Order'
                });
                clearCart();
            } else {
                btn.disabled = false;
                Swal.fire('Error', data.message || 'Could not place order.', 'error');
            }
        })
        .catch(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            Swal.fire('Error', 'Network error while placing order.', 'error');
        });
    }
</script>
<?= $this->endSection() ?>
