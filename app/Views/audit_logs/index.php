<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Audit Log</h2>
        <p class="text-muted">Track system activities and user actions.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No activity recorded yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark"><?= esc($log['username'] ?? 'System/Deleted') ?></span>
                                </td>
                                <td>
                                    <?php
                                        $badgeClass = 'bg-secondary';
                                        if (stripos($log['action'], 'login') !== false) $badgeClass = 'bg-success';
                                        elseif (stripos($log['action'], 'logout') !== false) $badgeClass = 'bg-secondary';
                                        elseif (stripos($log['action'], 'delete') !== false) $badgeClass = 'bg-danger';
                                        elseif (stripos($log['action'], 'upload') !== false) $badgeClass = 'bg-primary';
                                        elseif (stripos($log['action'], 'update') !== false) $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= esc($log['action']) ?></span>
                                </td>
                                <td class="small text-muted"><?= esc($log['details']) ?></td>
                                <td class="small text-muted"><?= esc($log['ip_address']) ?></td>
                                <td class="small text-muted"><?= esc(date('M d, Y H:i:s', strtotime($log['created_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!empty($logs)): ?>
        <div class="card-footer bg-white py-3">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>