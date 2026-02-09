<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h2><?= esc($title) ?></h2>

<?php if (isset($validation)): ?>
    <div class="alert alert-danger" role="alert">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<?= form_open('/categories/edit/' . esc($category['id'])) ?>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" class="form-control" id="name" name="name" value="<?= set_value('name', $category['name']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Category</button>
    <a href="/categories" class="btn btn-secondary">Cancel</a>
<?= form_close() ?>

<?= $this->endSection() ?>