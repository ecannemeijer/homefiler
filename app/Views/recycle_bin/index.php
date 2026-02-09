<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Recycle Bin</h2>
        <p class="text-muted">Restore accidentally deleted documents or permanently remove them.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Document</th>
                        <th>Category</th>
                        <th>Deleted At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-trash display-4 d-block mb-3"></i>
                                Recycle bin is empty.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 fs-3">
                                            <i class="bi bi-file-earmark-x text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-decoration-line-through text-muted"><?= esc($document['original_name']) ?></div>
                                            <small class="text-muted d-block text-truncate" style="max-width: 250px;"><?= esc($document['description']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        $catName = 'Uncategorized';
                                        foreach($categories as $cat) {
                                            if($cat['id'] == $document['category_id']) {
                                                $catName = $cat['name'];
                                                break;
                                            }
                                        }
                                    ?>
                                    <span class="badge bg-light text-secondary border"><?= esc($catName) ?></span>
                                </td>
                                <td class="text-muted small"><?= esc(date('M d, Y H:i', strtotime($document['deleted_at']))) ?></td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <a href="/recycle-bin/restore/<?= esc($document['id']) ?>" class="btn btn-white btn-sm border" title="Restore">
                                            <i class="bi bi-arrow-counterclockwise text-success"></i> Restore
                                        </a>
                                        <a href="/recycle-bin/delete/<?= esc($document['id']) ?>" class="btn btn-white btn-sm border" onclick="return confirm('This will PERMANENTLY delete the file. This action cannot be undone. Are you sure?')" title="Permanently Delete">
                                            <i class="bi bi-x-circle text-danger"></i> Delete Forever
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