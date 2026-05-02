<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4 class="mb-4"><i class="fas fa-clipboard-list me-2"></i>Today's Orders</h4>
<div class="table-responsive">
    <table class="table table-hover bg-white rounded shadow-sm">
        <thead class="table-light">
            <tr>
                <th>Order #</th>
                <th>Time</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="order-table-body">
            <?php foreach($orders as $order): ?>
            <tr id="order-row-<?= $order['id'] ?>">
                <td class="fw-bold"><?= esc($order['order_number']) ?></td>
                <td><?= date('h:i A', strtotime($order['created_at'])) ?></td>
                <td>
                    <?php 
                    $items = (new \App\Models\OrderItemModel())->where('order_id', $order['id'])->findAll();
                    $names = array_column($items, 'item_name');
                    echo esc(implode(', ', $names));
                    ?>
                </td>
                <td>₱<?= number_format($order['total_amount'], 2) ?></td>
                <td>
                    <span class="order-status <?= esc($order['status']) ?> text-capitalize">
                        <?= esc($order['status']) ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-info update-status-btn" 
                            data-id="<?= $order['id'] ?>" 
                            data-status="<?= esc($order['status']) ?>">
                        <i class="fas fa-edit"></i> Update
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