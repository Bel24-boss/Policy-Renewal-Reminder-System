<div class="row g-4">
    <!-- Policy Details -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Policy Details</h5>
                <?php if ($_SESSION['user_role'] !== 'Viewer'): ?>
                    <a href="<?= APP_URL ?>/index.php?route=policies&action=edit&id=<?= $policy['id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="text-muted small d-block">Policy Number</label>
                        <span class="fw-bold fs-5"><?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="col-6">
                        <label class="text-muted small d-block">Status</label>
                        <?php 
                            $statusClass = 'badge-active';
                            if ($policy['status'] === 'Expired') $statusClass = 'badge-expired';
                            if ($policy['status'] === 'Pending Renewal') $statusClass = 'badge-pending';
                        ?>
                        <span class="badge <?= $statusClass ?> rounded-pill px-3"><?= htmlspecialchars($policy['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="col-12"><hr></div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Client Name</label>
                        <span class="fw-semibold"><?= htmlspecialchars($policy['client_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Insurance Type</label>
                        <span class="fw-semibold"><?= htmlspecialchars($policy['insurance_type'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Premium Amount</label>
                        <span class="fw-bold text-success">$<?= number_format($policy['premium_amount'], 2) ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Created Date</label>
                        <span class="fw-semibold"><?= date('M d, Y', strtotime($policy['created_at'])) ?></span>
                    </div>
                    <div class="col-12"><hr></div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small d-block">Start Date</label>
                            <span class="fw-bold"><i class="fas fa-calendar-alt me-2 text-primary"></i><?= date('M d, Y', strtotime($policy['start_date'])) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <label class="text-muted small d-block">Renewal Date</label>
                            <span class="fw-bold"><i class="fas fa-calendar-check me-2 text-warning"></i><?= date('M d, Y', strtotime($policy['renewal_date'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Section -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">System Documents</h5>
                <?php if ($_SESSION['user_role'] !== 'Viewer'): ?>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="fas fa-upload me-1"></i>Upload
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($documents)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-folder-open text-muted mb-2" style="font-size: 2rem;"></i>
                        <p class="text-muted small">No documents attached to this policy.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($documents as $doc): ?>
                        <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-2 rounded me-3">
                                    <i class="fas <?= $doc['file_type'] === 'application/pdf' ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary' ?> fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-truncate" style="max-width: 150px;"><?= htmlspecialchars($doc['original_name'], ENT_QUOTES, 'UTF-8') ?></h6>
                                    <small class="text-muted"><?= date('M d, Y', strtotime($doc['created_at'])) ?> by <?= htmlspecialchars($doc['uploader'], ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                            </div>
                            <div class="btn-group">
                                <a href="<?= APP_URL ?>/index.php?route=documents&action=download&id=<?= htmlspecialchars($doc['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-light"><i class="fas fa-download"></i></a>
                                <?php if ($_SESSION['user_role'] !== 'Viewer'): ?>
                                    <form action="<?= APP_URL ?>/index.php?route=documents&action=delete&id=<?= htmlspecialchars($doc['id'], ENT_QUOTES, 'UTF-8') ?>&policy_id=<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>" method="POST" class="m-0 d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this document?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= APP_URL ?>/index.php?route=documents&action=upload" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="policy_id" value="<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="modal-header">
                <h5 class="modal-title">Upload Policy Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Select File (PDF, JPG, PNG)</label>
                    <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    <small class="text-muted">Max file size: 5MB</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Upload Document</button>
            </div>
        </form>
    </div>
</div>
