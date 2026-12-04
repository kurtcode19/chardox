<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="font-display fw-bold text-dark mb-0" style="font-size: 1.9rem;">Menu Items</h2>
        <p class="text-muted small mb-0">Manage pricing, photos, and live kiosk availability.</p>
    </div>
    <button class="btn btn-brand rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="fa-solid fa-plus me-2"></i> Add Item
    </button>
</div>

<?php if (session('success')): ?>
    <div class="alert alert-success border-0 shadow-sm rounded-4"><?= esc(session('success')) ?></div>
<?php endif; ?>
<?php if (session('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm rounded-4"><?= esc(session('error')) ?></div>
<?php endif; ?>

<div class="table-card">
<div class="table-responsive">
    <table class="table table-sleek">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td>
                    <?php if($item['image']): ?>
                        <img src="<?= base_url('uploads/menu/'.$item['image']) ?>" alt="" width="55" class="rounded-4 shadow-sm">
                    <?php else: ?>
                        <div class="bg-light rounded-4 text-center d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px;">
                            <i class="fa-solid fa-image text-muted opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td class="fw-bold text-dark"><?= esc($item['name']) ?></td>
                <td><span class="badge-sleek badge-soft-info"><?= esc($item['category_name']) ?></span></td>
                <td class="fw-bold">₱<?= number_format($item['price'], 2) ?></td>
                <td>
                    <label class="jb-switch" title="Toggle availability">
                        <input class="toggle-status" type="checkbox" data-id="<?= $item['id'] ?>" <?= $item['is_available'] ? 'checked' : '' ?>>
                        <span class="jb-switch-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="action-icon-btn edit-item-btn"
                                title="Edit item"
                                data-id="<?= $item['id'] ?>" 
                                data-name="<?= esc($item['name']) ?>"
                                data-category="<?= $item['category_id'] ?>"
                                data-price="<?= $item['price'] ?>"
                                data-desc="<?= esc($item['description']) ?>"
                                data-available="<?= $item['is_available'] ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <form method="post" action="<?= site_url('admin/menu/delete/' . $item['id']) ?>" class="d-inline m-0" onsubmit="return confirm('Delete this item?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="action-icon-btn danger" title="Delete item">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('admin/menu/store') ?>" enctype="multipart/form-data" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Add New Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" name="name" placeholder="e.g. Jersey Special" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Price (₱)</label>
                <input type="number" step="0.01" class="form-control" name="price" placeholder="0.00" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Short description of the item..."></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Item Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <div class="form-text mt-2 small text-muted">Recommended: Square image (500x500px)</div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Create Item</button>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="editItemForm" enctype="multipart/form-data" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Edit Menu Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" name="name" id="editItemName" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select" name="category_id" id="editItemCategory" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Price (₱)</label>
                <input type="number" step="0.01" class="form-control" name="price" id="editItemPrice" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" id="editItemDesc" rows="3"></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Change Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <div class="form-text mt-2 small text-muted">Leave blank to keep current image.</div>
            </div>
            <div class="col-md-12">
                <input type="hidden" name="is_available_present" value="1">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_available" value="1" id="editItemAvailable">
                    <label class="form-check-label" for="editItemAvailable">Available for ordering</label>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Save Changes</button>
      </div>
    </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.edit-item-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('editItemForm').action = '<?= site_url('admin/menu/update/') ?>' + this.dataset.id;
        document.getElementById('editItemName').value = this.dataset.name;
        document.getElementById('editItemCategory').value = this.dataset.category;
        document.getElementById('editItemPrice').value = this.dataset.price;
        document.getElementById('editItemDesc').value = this.dataset.desc;
        document.getElementById('editItemAvailable').checked = this.dataset.available === '1';
        new bootstrap.Modal(document.getElementById('editItemModal')).show();
    });
});

document.querySelectorAll('.toggle-status').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const checkbox = this;
        const itemId = checkbox.dataset.id;
        fetch('<?= site_url('admin/menu/toggle/') ?>' + itemId, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': window.getCsrfToken()
            }
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (data.csrf_hash) window.updateCsrfToken(data.csrf_hash);
            if (!ok || !data.success) {
                checkbox.checked = !checkbox.checked;
                Swal.fire('Error', data.message || 'Failed to update status', 'error');
                return;
            }
            const editBtn = document.querySelector(`.edit-item-btn[data-id="${itemId}"]`);
            if (editBtn) {
                editBtn.dataset.available = data.is_available ? '1' : '0';
            }
        })
        .catch(() => {
            checkbox.checked = !checkbox.checked;
            Swal.fire('Error', 'Network error while updating status.', 'error');
        });
    });
});
</script>
<?= $this->endSection() ?>
