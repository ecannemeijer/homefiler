<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Welcome back, <?= esc($username) ?>!</h2>
        <p class="text-muted">Here's what's happening with your documents today.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Total Documents Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-file-earmark-text text-primary fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 fw-medium">Total Documents</h6>
                        <h3 class="fw-bold mb-0"><?= esc($totalDocuments) ?></h3>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/documents" class="btn btn-light btn-sm w-100 fw-medium">
                        View All Documents <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Expiring Soon Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-calendar-event text-warning fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 fw-medium">Expiring Soon</h6>
                        <h3 class="fw-bold mb-0"><?= esc($expiringSoon) ?></h3>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/documents" class="btn btn-light btn-sm w-100 fw-medium">
                        Check Expiring <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Storage Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-hdd-network text-success fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted mb-0 fw-medium">Storage Used</h6>
                        <h3 class="fw-bold mb-0"><?= esc($storageUsedMB) ?> MB</h3>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 8px;">
                        <?php 
                            // Assume a 500MB limit for the progress bar display
                            $percent = min(($storageUsedMB / 500) * 100, 100);
                        ?>
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percent ?>%" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted small"><?= $percent ?>% of 500MB used</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Upload Card -->
    <div class="col-md-12 col-xl-4">
        <div class="card shadow-sm border-0 h-100 bg-primary">
            <div class="card-body p-4 d-flex flex-column justify-content-center text-white text-center">
                <h5 class="fw-bold mb-2">Need to save a file?</h5>
                <p class="small opacity-75 mb-3">Upload your documents quickly and keep them organized.</p>
                <div>
                    <a href="/documents" class="btn btn-white bg-white text-primary fw-bold px-4 rounded-pill shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Manage Files
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 py-3 ps-4">
                <h5 class="fw-bold mb-0">System Overview</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <i class="bi bi-shield-check text-info fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold mb-1">Secure Storage</h6>
                            <p class="small text-muted mb-0">Your files are encrypted and stored safely.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <i class="bi bi-lightning-charge text-warning fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold mb-1">Fast Access</h6>
                            <p class="small text-muted mb-0">Retrieve your documents anytime, anywhere.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <i class="bi bi-phone text-secondary fs-1 d-block mb-2"></i>
                            <h6 class="fw-bold mb-1">Fully Responsive</h6>
                            <p class="small text-muted mb-0">Manage documents on your phone or tablet.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 py-3 ps-4">
                <h5 class="fw-bold mb-0">Storage by Category</h5>
            </div>
            <div class="card-body p-4 text-center">
                <?php if (empty($chartLabels)): ?>
                    <div class="py-5 text-muted small">No data to display</div>
                <?php else: ?>
                    <canvas id="storageChart" style="max-height: 250px;"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($chartLabels)): ?>
    const ctx = document.getElementById('storageChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                data: <?= json_encode($chartValues) ?>,
                backgroundColor: [
                    '#4361ee', '#3f37c9', '#4cc9f0', '#4895ef', '#480ca8', '#560bad', '#b5179e', '#f72585'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 11 }
                    }
                }
            },
            cutout: '70%'
        }
    });
    <?php endif; ?>
});
</script>

<?= $this->endSection() ?>