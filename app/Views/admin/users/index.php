<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark"><i class="fa-solid fa-users-gear me-3 text-gold"></i>Staff Management</h4>
    <button class="btn btn-dark rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fa-solid fa-user-plus me-2"></i> Add Staff
    </button>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success border-0 shadow-sm rounded-4"><?= session('success') ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm rounded-4"><?= session('error') ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-sleek">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Username</th>
                <th>Role</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td class="fw-bold text-dark"><?= esc($user['name']) ?></td>
                <td class="text-muted"><?= esc($user['username']) ?></td>
                <td>
                    <span class="badge-sleek <?= $user['role'] == 'admin' ? 'badge-soft-danger' : 'badge-soft-info' ?>">
                        <?= strtoupper($user['role']) ?>
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-light rounded-circle edit-staff-btn shadow-sm" 
                                style="width: 35px; height: 35px;"
                                data-id="<?= $user['id'] ?>" 
                                data-name="<?= esc($user['name']) ?>"
                                data-username="<?= esc($user['username']) ?>"
                                data-role="<?= $user['role'] ?>">
                            <i class="fa-solid fa-user-pen text-warning"></i>
                        </button>
                        <?php if($user['id'] != session('user_id')): ?>
                        <a href="<?= site_url('admin/users/delete/'.$user['id']) ?>" 
                           class="btn btn-sm btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
                           style="width: 35px; height: 35px;"
                           onclick="return confirm('Delete this staff member?')">
                            <i class="fa-solid fa-trash text-danger"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('admin/users/store') ?>" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Add Staff Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" placeholder="e.g. John Doe" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" placeholder="e.g. johndoe123" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Minimum 6 characters" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">System Role</label>
                <select class="form-select" name="role" required>
                    <option value="staff">Staff Member</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Create Account</button>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="editUserForm" class="w-100">
    <?= csrf_field() ?>
    <div class="modal-content">
      <div class="modal-header">
        <h5>Edit Staff Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" id="editUserName" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="editUserUsername" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">New Password</label>
                <input type="password" class="form-control" name="password" placeholder="Leave blank to keep current">
            </div>
            <div class="col-md-12">
                <label class="form-label">System Role</label>
                <select class="form-select" name="role" id="editUserRole" required>
                    <option value="staff">Staff Member</option>
                    <option value="admin">Administrator</option>
                </select>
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
document.querySelectorAll('.edit-staff-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('editUserForm').action = '<?= site_url('admin/users/update/') ?>' + this.dataset.id;
        document.getElementById('editUserName').value = this.dataset.name;
        document.getElementById('editUserUsername').value = this.dataset.username;
        document.getElementById('editUserRole').value = this.dataset.role;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    });
});
</script>
<?= $this->endSection() ?>
