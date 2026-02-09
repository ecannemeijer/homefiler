<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h2><?= esc($title) ?></h2>

<?php if (isset($validation)): ?>
    <div class="alert alert-danger" role="alert">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<?= form_open_multipart('/documents/upload') ?>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="document" class="form-label">Select Document</label>
        <input type="file" class="form-control" id="document" name="document" required>
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Category (Optional)</label>
        <select name="category_id" id="category_id" class="form-control">
            <option value="">Select a category</option>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= esc($category['id']) ?>" <?= set_select('category_id', $category['id']) ?>>
                        <?= esc($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description (Optional)</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?= set_value('description') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Upload</button>
    <a href="/documents" class="btn btn-secondary">Cancel</a>
<?= form_close() ?>

<?= $this->endSection() ?>