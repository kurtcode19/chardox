<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark"><i class="fa-solid fa-shapes me-3 text-gold"></i>Categories</h4>
    <button class="btn btn-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fa-solid fa-circle-plus me-2"></i> Add Category
    </button>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success border-0 shadow-sm rounded-4"><?= session('success') ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-sleek">
        <thead>
            <tr>
                <th width="100">ID</th>
                <th>Name</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($categories as $cat): ?>
            <tr>
                <td class="text-muted fw-bold">#<?= $cat['id'] ?></td>
                <td class="fw-bold text-dark"><?= esc($cat['name']) ?></td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-light rounded-circle edit-btn shadow-sm" 
                                style="width: 35px; height: 35px;"
                                data-id="<?= $cat['id'] ?>" 
                                data-name="<?= esc($cat['name']) ?>">
                            <i class="fa-solid fa-pen-to-square text-warning"></i>
                        </button>
                        <a href="<?= site_url('admin/categories/delete/'.$cat['id']) ?>" 
                           class="btn btn-sm btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
                           style="width: 35px; height: 35px;"
                           onclick="return confirm('Delete this category?')">
                            <i class="fa-solid fa-trash text-danger"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('admin/categories/store') ?>" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Add New Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="name" placeholder="e.g. Burgers, Drinks" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Create Category</button>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- Edit Modal (dynamically filled via JS) -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="editCategoryForm" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="name" id="editCategoryName" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Update Changes</button>
      </div>
    </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('editCategoryForm').action = '<?= site_url('admin/categories/update/') ?>' + this.dataset.id;
        document.getElementById('editCategoryName').value = this.dataset.name;
        new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
    });
});
</script>
<?= $this->endSection() ?>