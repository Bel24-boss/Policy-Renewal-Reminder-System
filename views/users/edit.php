<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-primary"></i>Edit User</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= APP_URL ?>/index.php?route=users&action=edit&id=<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="Policy Officer" <?= $user['role'] === 'Policy Officer' ? 'selected' : '' ?>>Policy Officer</option>
                            <option value="Viewer" <?= $user['role'] === 'Viewer' ? 'selected' : '' ?>>Viewer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Active" <?= $user['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= $user['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">New Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave blank if not changing">
                        <small class="text-muted d-block mt-1">Password must be at least 8 characters with uppercase, lowercase, and number</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= APP_URL ?>/index.php?route=users" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
