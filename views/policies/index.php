<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">All Insurance Policies</h5>
        <?php if ($_SESSION['user_role'] !== 'Viewer'): ?>
            <a href="<?= APP_URL ?>/index.php?route=policies&action=create" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Policy
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <!-- Search and Filter -->
        <form action="<?= APP_URL ?>/index.php" method="GET" class="row g-3 mb-4">
            <input type="hidden" name="route" value="policies">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by Policy # or Client Name..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Expired" <?= $status === 'Expired' ? 'selected' : '' ?>>Expired</option>
                    <option value="Pending Renewal" <?= $status === 'Pending Renewal' ? 'selected' : '' ?>>Pending Renewal</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-navy w-100" style="background-color: var(--primary-navy); color: white;">Filter</button>
            </div>
            <div class="col-12 col-md-2">
                <a href="<?= APP_URL ?>/index.php?route=policies" class="btn btn-light w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table premium-table mb-0">
                <thead>
                    <tr>
                        <th>Policy Number</th>
                        <th>Client Name</th>
                        <th>Type</th>
                        <th>Premium</th>
                        <th>Renewal Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($policies as $policy): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($policy['client_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($policy['insurance_type'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>$<?= number_format($policy['premium_amount'], 2) ?></td>
                        <td><?= date('M d, Y', strtotime($policy['renewal_date'])) ?></td>
                        <td>
                            <?php 
                                $statusClass = 'badge-active';
                                if ($policy['status'] === 'Expired') $statusClass = 'badge-expired';
                                if ($policy['status'] === 'Pending Renewal') $statusClass = 'badge-pending';
                            ?>
                            <span class="badge <?= $statusClass ?> rounded-pill px-3"><?= htmlspecialchars($policy['status'], ENT_QUOTES, 'UTF-8') ?></span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="<?= APP_URL ?>/index.php?route=policies&action=view&id=<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-info" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if ($_SESSION['user_role'] !== 'Viewer'): ?>
                                    <a href="<?= APP_URL ?>/index.php?route=policies&action=edit&id=<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete" onclick="confirmDelete(<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>, '<?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; if (empty($policies)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No policies found matching your criteria.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete policy <span id="policyNum" class="fw-bold"></span>? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('policyDeleteForm').submit();">Delete Policy</button>
            </div>
        </div>
    </div>
</div>
<form id="policyDeleteForm" action="" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
</form>

<script>
function confirmDelete(id, policyNumber) {
    document.getElementById('policyNum').innerText = policyNumber;
    document.getElementById('policyDeleteForm').action = '<?= APP_URL ?>/index.php?route=policies&action=delete&id=' + encodeURIComponent(id);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
