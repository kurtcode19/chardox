<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-utensils me-2"></i>Menu Items</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="fas fa-plus"></i> Add Item
    </button>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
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
                            <img src="<?= base_url('uploads/menu/'.$item['image']) ?>" alt="" width="50" class="rounded">
                        <?php else: ?>
                            <div class="bg-light rounded text-center" style="width: 50px; height: 50px; line-height: 50px;"><i class="fas fa-image text-muted"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($item['name']) ?></td>
                    <td><?= esc($item['category_name']) ?></td>
                    <td>$<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input toggle-status" type="checkbox" data-id="<?= $item['id'] ?>" <?= $item['is_available'] ? 'checked' : '' ?>>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning edit-item-btn" 
                                data-id="<?= $item['id'] ?>" 
                                data-name="<?= esc($item['name']) ?>"
                                data-category="<?= $item['category_id'] ?>"
                                data-price="<?= $item['price'] ?>"
                                data-desc="<?= esc($item['description']) ?>"
                                data-available="<?= $item['is_available'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= site_url('admin/menu/delete/'.$item['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this item?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/menu/store') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header"><h5>Add Menu Item</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" required>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" name="image" accept="image/*">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save Item</button>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="editItemForm" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header"><h5>Edit Menu Item</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="editItemName" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" id="editItemCategory" required>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" name="price" id="editItemPrice" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" id="editItemDesc" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Image (Leave blank to keep current)</label>
            <input type="file" class="form-control" name="image" accept="image/*">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update Item</button>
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
        new bootstrap.Modal(document.getElementById('editItemModal')).show();
    });
});

document.querySelectorAll('.toggle-status').forEach(toggle => {
    toggle.addEventListener('change', function() {
        fetch('<?= site_url('admin/menu/toggle/') ?>' + this.dataset.id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(res => res.json())
          .then(data => {
              if(!data.success) alert('Failed to update status');
          });
    });
});
</script>
<?= $this->endSection() ?>
