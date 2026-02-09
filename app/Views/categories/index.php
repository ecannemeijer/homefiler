<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Categories</h2>
            <p class="text-muted">Organize your documents into logical groups.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-circle me-2"></i>New Category
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Category Name</th>
                        <th>Created At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-tags display-4 d-block mb-3"></i>
                                No categories created yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= esc($category['name']) ?></div>
                                </td>
                                <td class="text-muted small"><?= esc(date('M d, Y H:i', strtotime($category['created_at']))) ?></td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-white btn-sm border edit-category-btn" 
                                                data-id="<?= esc($category['id']) ?>" 
                                                data-name="<?= esc($category['name']) ?>"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editCategoryModal">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </button>
                                        <a href="/categories/delete/<?= esc($category['id']) ?>" class="btn btn-white btn-sm border" onclick="return confirm('Are you sure? Documents in this category will be unassigned.')">
                                            <i class="bi bi-trash text-danger"></i>
                                        </a>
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
<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Create New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?= form_open('/categories/create') ?>
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label for="create_name" class="form-label fw-medium small">Category Name</label>
                        <input type="text" class="form-control" id="create_name" name="name" placeholder="e.g. Identity, Finance, Medical" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Create Category</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editCategoryForm" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label for="edit_name" class="form-label fw-medium small">Category Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.edit-category-btn');
    const editForm = document.getElementById('editCategoryForm');
    const editNameInput = document.getElementById('edit_name');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            editForm.action = '/categories/edit/' + id;
            editNameInput.value = name;
        });
    });
});
</script>
<?= $this->endSection() ?>