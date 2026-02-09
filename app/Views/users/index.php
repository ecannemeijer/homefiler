<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-muted">Manage system users and their access.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus me-2"></i>Add New User
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Username</th>
                        <th>Email</th>
                        <th>Created At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                No users found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= esc($user['username']) ?></div>
                                </td>
                                <td><?= esc($user['email']) ?></td>
                                <td class="text-muted small"><?= esc(date('M d, Y', strtotime($user['created_at']))) ?></td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-white btn-sm border edit-user-btn" 
                                                data-id="<?= esc($user['id']) ?>" 
                                                data-username="<?= esc($user['username']) ?>"
                                                data-email="<?= esc($user['email']) ?>"
                                                title="Edit">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </button>
                                        <?php if (session()->get('id') != $user['id']): ?>
                                            <a href="/users/delete/<?= esc($user['id']) ?>" class="btn btn-white btn-sm border" onclick="return confirm('Are you sure you want to delete this user?')" title="Delete">
                                                <i class="bi bi-trash text-danger"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?= form_open('/users/create') ?>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-medium small">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium small">Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium small">Password</label>
                        <input type="password" class="form-control" name="password" required>
                        <div class="form-text small text-muted">Min 8 chars, 1 upper, 1 lower, 1 number, 1 special (@$!%*?&).</div>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label fw-medium small">Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirm" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editUserForm" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="edit_username" class="form-label fw-medium small">Username</label>
                        <input type="text" class="form-control" id="edit_username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-medium small">Email Address</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label fw-medium small">Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control" id="edit_password" name="password">
                        <div class="form-text small text-muted">Min 8 chars, 1 upper, 1 lower, 1 number, 1 special (@$!%*?&).</div>
                    </div>
                    <div class="mb-4">
                        <label for="edit_password_confirm" class="form-label fw-medium small">Confirm New Password</label>
                        <input type="password" class="form-control" id="edit_password_confirm" name="password_confirm">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.edit-user-btn');
    const editForm = document.getElementById('editUserForm');
    const editUsername = document.getElementById('edit_username');
    const editEmail = document.getElementById('edit_email');
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const username = this.getAttribute('data-username');
            const email = this.getAttribute('data-email');

            editForm.action = '/users/edit/' + id;
            editUsername.value = username;
            editEmail.value = email;
            
            editModal.show();
        });
    });
});
</script>
<?= $this->endSection() ?>