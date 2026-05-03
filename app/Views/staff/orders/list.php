<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark"><i class="fa-solid fa-rectangle-list me-3 text-gold"></i>Today's Orders</h4>
</div>

<div class="table-responsive">
    <table class="table table-sleek">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Time</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody id="order-table-body">
            <?php foreach($orders as $order): ?>
            <tr id="order-row-<?= $order['id'] ?>">
                <td class="fw-bold text-dark">#<?= esc($order['order_number']) ?></td>
                <td class="text-muted"><?= date('h:i A', strtotime($order['created_at'])) ?></td>
                <td class="small text-muted" style="max-width: 300px;">
                    <?php 
                    $items = (new \App\Models\OrderItemModel())->where('order_id', $order['id'])->findAll();
                    $names = array_column($items, 'item_name');
                    echo esc(implode(', ', $names));
                    ?>
                </td>
                <td class="fw-bold text-dark">₱<?= number_format($order['total_amount'], 2) ?></td>
                <td>
                    <?php
                    $status_class = 'badge-soft-info';
                    if($order['status'] == 'completed') $status_class = 'badge-soft-success';
                    if($order['status'] == 'pending') $status_class = 'badge-soft-warning';
                    if($order['status'] == 'preparing') $status_class = 'badge-soft-info';
                    if($order['status'] == 'ready') $status_class = 'badge-soft-primary';
                    ?>
                    <span class="badge-sleek <?= $status_class ?> text-capitalize order-status">
                        <?= esc($order['status']) ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-light rounded-pill px-3 shadow-sm update-status-btn" 
                            data-id="<?= $order['id'] ?>" 
                            data-status="<?= esc($order['status']) ?>">
                        <i class="fa-solid fa-pen-to-square text-primary me-1"></i> Update
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header"><h5>Update Status</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <select class="form-select" id="new-status">
            <option value="pending">Pending</option>
            <option value="preparing">Preparing</option>
            <option value="ready">Ready</option>
            <option value="completed">Completed</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="save-status">Save</button>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
let currentOrderId = null;
document.querySelectorAll('.update-status-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        currentOrderId = this.dataset.id;
        document.getElementById('new-status').value = this.dataset.status;
        new bootstrap.Modal('#statusModal').show();
    });
});

document.getElementById('save-status').addEventListener('click', function() {
    let newStatus = document.getElementById('new-status').value;
    fetch('<?= site_url('staff/orders/') ?>' + currentOrderId + '/status', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        },
        body: JSON.stringify({status: newStatus})
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update the row badge
            let badge = document.querySelector(`#order-row-${currentOrderId} .order-status`);
            badge.className = `order-status ${newStatus} text-capitalize`;
            badge.textContent = newStatus;
            bootstrap.Modal.getInstance('#statusModal').hide();
            Swal.fire('Updated!', '', 'success');
        }
    });
});
</script>
<?= $this->endSection() ?>