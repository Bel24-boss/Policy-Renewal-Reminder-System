<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-primary"></i>Edit Policy: <?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?></h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= APP_URL ?>/index.php?route=policies&action=edit&id=<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Policy Number</label>
                            <input type="text" name="policy_number" class="form-control" value="<?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Client Name</label>
                            <input type="text" name="client_name" class="form-control" value="<?= htmlspecialchars($policy['client_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Insurance Type</label>
                            <select name="insurance_type" class="form-select" required>
                                <option value="Life Assurance" <?= $policy['insurance_type'] === 'Life Assurance' ? 'selected' : '' ?>>Life Assurance</option>
                                <option value="Motor Insurance" <?= $policy['insurance_type'] === 'Motor Insurance' ? 'selected' : '' ?>>Motor Insurance</option>
                                <option value="Home Insurance" <?= $policy['insurance_type'] === 'Home Insurance' ? 'selected' : '' ?>>Home Insurance</option>
                                <option value="Health Insurance" <?= $policy['insurance_type'] === 'Health Insurance' ? 'selected' : '' ?>>Health Insurance</option>
                                <option value="Travel Insurance" <?= $policy['insurance_type'] === 'Travel Insurance' ? 'selected' : '' ?>>Travel Insurance</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Premium Amount ($)</label>
                            <input type="number" step="0.01" name="premium_amount" class="form-control" value="<?= htmlspecialchars($policy['premium_amount'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= htmlspecialchars($policy['start_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Renewal Date</label>
                            <input type="date" name="renewal_date" id="renewal_date" class="form-control" value="<?= htmlspecialchars($policy['renewal_date'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Status</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="statusActive" value="Active" <?= $policy['status'] === 'Active' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="statusActive">Active</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="statusPending" value="Pending Renewal" <?= $policy['status'] === 'Pending Renewal' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="statusPending">Pending Renewal</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="statusExpired" value="Expired" <?= $policy['status'] === 'Expired' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="statusExpired">Expired</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                        <a href="<?= APP_URL ?>/index.php?route=policies" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>