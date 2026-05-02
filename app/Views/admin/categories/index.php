<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-tags me-2"></i>Categories</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus"></i> Add Category
    </button>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>

<table class="table table-white shadow-sm rounded">
    <thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach($categories as $cat): ?>
    <tr>
        <td><?= $cat['id'] ?></td>
        <td><?= esc($cat['name']) ?></td>
        <td>
            <button class="btn btn-sm btn-warning edit-btn" data-id="<?= $cat['id'] ?>" data-name="<?= esc($cat['name']) ?>">
                <i class="fas fa-edit"></i>
            </button>
            <a href="<?= site_url('admin/categories/delete/'.$cat['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">
                <i class="fas fa-trash"></i>
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/categories/store') ?>">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header"><h5>Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="text" class="form-control" name="name" placeholder="Category name" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- Edit Modal (dynamically filled via JS) -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="editCategoryForm">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header"><h5>Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="text" class="form-control" name="name" id="editCategoryName" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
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