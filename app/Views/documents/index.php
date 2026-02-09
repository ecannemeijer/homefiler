<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">My Documents</h2>
            <p class="text-muted">Manage and organize your personal files securely.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-cloud-arrow-up me-2"></i>Upload Document
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form action="/documents" method="get" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Search..." value="<?= esc($searchQuery) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select bg-light">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= esc($category['id']) ?>" <?= ($selectedCategory == $category['id'] ? 'selected' : '') ?>>
                            <?= esc($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tag_id" class="form-select bg-light">
                    <option value="">All Tags</option>
                    <?php foreach ($allTags as $tag): ?>
                        <option value="<?= esc($tag['id']) ?>" <?= ($selectedTag == $tag['id'] ? 'selected' : '') ?>>
                            <?= esc($tag['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>
        </form>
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
                        <th>Size</th>
                        <th>Upload Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-x display-4 d-block mb-3"></i>
                                No documents found matching your criteria.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 fs-3">
                                            <?php if (strpos($document['file_type'], 'image') !== false): ?>
                                                <i class="bi bi-file-earmark-image text-info"></i>
                                            <?php elseif (strpos($document['file_type'], 'pdf') !== false): ?>
                                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                            <?php elseif (strpos($document['file_type'], 'word') !== false): ?>
                                                <i class="bi bi-file-earmark-word text-primary"></i>
                                            <?php else: ?>
                                                <i class="bi bi-file-earmark text-secondary"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= esc($document['original_name']) ?></div>
                                            <small class="text-muted d-block text-truncate" style="max-width: 250px;"><?= esc($document['description']) ?></small>
                                            <?php if (!empty($document['tags'])): ?>
                                                <div class="mt-1">
                                                    <?php foreach ($document['tags'] as $tag): ?>
                                                        <span class="badge bg-info bg-opacity-10 text-info fw-normal" style="font-size: 0.7rem;"><?= esc($tag['name']) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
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
                                    <span class="badge bg-light text-dark border fw-medium"><?= esc($catName) ?></span>
                                </td>
                                <td class="text-muted"><?= esc(round($document['file_size'] / 1024 / 1024, 2)) ?> MB</td>
                                <td class="text-muted small">
                                    <?php if (!empty($document['expiry_date'])): ?>
                                        <?php 
                                            $expiry = strtotime($document['expiry_date']);
                                            $isSoon = ($expiry - time()) < (30 * 24 * 60 * 60); // 30 days
                                        ?>
                                        <div class="<?= $isSoon ? 'text-warning fw-bold' : '' ?>">
                                            <i class="bi bi-calendar-event me-1"></i> Expires: <?= esc(date('M d, Y', $expiry)) ?>
                                        </div>
                                    <?php else: ?>
                                        <?= esc(date('M d, Y H:i', strtotime($document['created_at']))) ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-white btn-sm border view-document-btn" 
                                                data-id="<?= esc($document['id']) ?>" 
                                                data-name="<?= esc($document['original_name']) ?>"
                                                data-type="<?= esc($document['file_type']) ?>"
                                                title="View">
                                            <i class="bi bi-eye text-success"></i>
                                        </button>
                                        <button type="button" class="btn btn-white btn-sm border edit-document-btn" 
                                                data-id="<?= esc($document['id']) ?>" 
                                                data-name="<?= esc($document['original_name']) ?>"
                                                data-desc="<?= esc($document['description']) ?>"
                                                data-cat="<?= esc($document['category_id']) ?>"
                                                data-expiry="<?= esc($document['expiry_date']) ?>"
                                                data-tags="<?= esc(implode(', ', array_column($document['tags'] ?? [], 'name'))) ?>"
                                                title="Edit">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </button>
                                        <button type="button" class="btn btn-white btn-sm border share-document-btn" 
                                                data-id="<?= esc($document['id']) ?>" 
                                                data-name="<?= esc($document['original_name']) ?>"
                                                data-desc="<?= esc($document['description']) ?>"
                                                title="Share">
                                            <i class="bi bi-share text-info"></i>
                                        </button>
                                        <a href="/documents/download/<?= esc($document['id']) ?>" class="btn btn-white btn-sm border" title="Download">
                                            <i class="bi bi-download text-primary"></i>
                                        </a>
                                        <a href="/documents/delete/<?= esc($document['id']) ?>" class="btn btn-white btn-sm border" onclick="return confirm('Delete this document?')" title="Delete">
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
    <?php if (!empty($documents)): ?>
        <div class="card-footer bg-white py-3">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="uploadModalLabel">Upload New Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?= form_open_multipart('/documents/upload') ?>
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label for="document" class="form-label fw-medium small">Select File</label>
                        <input type="file" class="form-control" id="document" name="document" required>
                        <div class="form-text">PDF, DOC, XLS, ZIP, Images (Max 20MB)</div>
                    </div>
                    <div class="mb-4">
                        <label for="category_id" class="form-label fw-medium small">Category</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Select a category...</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= esc($category['id']) ?>"><?= esc($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="expiry_date" class="form-label fw-medium small">Expiry Date (Optional)</label>
                        <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                    </div>
                    <div class="mb-4">
                        <label for="description" class="form-label fw-medium small">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Add a short note about this document..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="tags" class="form-label fw-medium small">Tags (Optional)</label>
                        <input type="text" class="form-control" name="tags" placeholder="e.g. tax, 2023, urgent">
                        <div class="form-text small">Separate tags with commas</div>
                    </div>
                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up me-2"></i>Start Upload
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Document Modal -->
<div class="modal fade" id="editDocumentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editDocumentForm" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label class="form-label fw-medium small">File Name</label>
                        <input type="text" class="form-control bg-light" id="edit_doc_name" readonly disabled>
                    </div>
                    <div class="mb-4">
                        <label for="edit_doc_category" class="form-label fw-medium small">Category</label>
                        <select name="category_id" id="edit_doc_category" class="form-select">
                            <option value="">Select a category...</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= esc($category['id']) ?>"><?= esc($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="edit_doc_expiry" class="form-label fw-medium small">Expiry Date</label>
                        <input type="date" class="form-control" id="edit_doc_expiry" name="expiry_date">
                    </div>
                    <div class="mb-4">
                        <label for="edit_doc_description" class="form-label fw-medium small">Description</label>
                        <textarea class="form-control" id="edit_doc_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="edit_doc_tags" class="form-label fw-medium small">Tags</label>
                        <input type="text" class="form-control" id="edit_doc_tags" name="tags" placeholder="e.g. tax, 2023, urgent">
                        <div class="form-text small">Separate tags with commas</div>
                    </div>
                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="previewTitle">Document Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark" style="min-height: 500px;">
                <div id="previewContent" class="h-100">
                    <!-- Content will be injected by JS -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Share Modal (Fallback) -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Share Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="small text-muted mb-4" id="shareDocName"></p>
                <div class="d-grid gap-3">
                    <a href="#" id="shareWA" target="_blank" class="btn btn-success">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp
                    </a>
                    <a href="#" id="shareEmail" class="btn btn-secondary">
                        <i class="bi bi-envelope me-2"></i>Email / Gmail
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Document
    const editBtns = document.querySelectorAll('.edit-document-btn');
    const editForm = document.getElementById('editDocumentForm');
    const editName = document.getElementById('edit_doc_name');
    const editCat = document.getElementById('edit_doc_category');
    const editDesc = document.getElementById('edit_doc_description');
    const editExpiry = document.getElementById('edit_doc_expiry');
    const editTags = document.getElementById('edit_doc_tags');
    const editModalEl = document.getElementById('editDocumentModal');
    const editModal = new bootstrap.Modal(editModalEl);

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-desc');
            const cat = this.getAttribute('data-cat');
            const expiry = this.getAttribute('data-expiry');
            const tags = this.getAttribute('data-tags');

            editForm.action = '/documents/edit/' + id;
            editName.value = name;
            editCat.value = cat || "";
            editDesc.value = desc || "";
            editExpiry.value = expiry || "";
            editTags.value = tags || "";
            
            editModal.show();
        });
    });

    // Preview Document
    const viewBtns = document.querySelectorAll('.view-document-btn');
    const previewContent = document.getElementById('previewContent');
    const previewTitle = document.getElementById('previewTitle');
    const previewModalEl = document.getElementById('previewModal');
    const previewModal = new bootstrap.Modal(previewModalEl);

    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const type = this.getAttribute('data-type');
            const url = '/documents/view/' + id;

            previewTitle.textContent = 'Preview: ' + name;
            previewContent.innerHTML = '';

            if (type.includes('image')) {
                previewContent.innerHTML = `<img src="${url}" class="img-fluid" style="max-height: 80vh;">`;
            } else if (type.includes('pdf')) {
                previewContent.innerHTML = `<iframe src="${url}" width="100%" height="700px" style="border: none;"></iframe>`;
            } else {
                previewContent.innerHTML = `
                    <div class="p-5 text-white">
                        <i class="bi bi-file-earmark-lock display-1"></i>
                        <h3 class="mt-4">Preview not available</h3>
                        <p>This file type (${type}) cannot be previewed in the browser.</p>
                        <a href="/documents/download/${id}" class="btn btn-primary mt-3">Download File Instead</a>
                    </div>`;
            }
            
            previewModal.show();
        });
    });

    // Share Document
    const shareBtns = document.querySelectorAll('.share-document-btn');
    const shareModalEl = document.getElementById('shareModal');
    const shareModal = new bootstrap.Modal(shareModalEl);
    const shareDocNameText = document.getElementById('shareDocName');
    const shareWA = document.getElementById('shareWA');
    const shareEmail = document.getElementById('shareEmail');

    shareBtns.forEach(btn => {
        btn.addEventListener('click', async function() {
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-desc') || "";
            const shareText = `Check out this document: ${name}\n${desc}`;
            
            // Try Web Share API first (Native Mobile Share)
            if (navigator.share) {
                try {
                    await navigator.share({
                        title: 'Homefiler Document',
                        text: shareText,
                        url: window.location.origin // Shared info link
                    });
                } catch (err) {
                    console.log('Share cancelled or failed');
                }
            } else {
                // Fallback for Desktop / Unsupported browsers
                shareDocNameText.textContent = name;
                
                const encodedText = encodeURIComponent(shareText);
                shareWA.href = `https://wa.me/?text=${encodedText}`;
                shareEmail.href = `mailto:?subject=Document: ${encodeURIComponent(name)}&body=${encodedText}`;
                
                shareModal.show();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>