<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Internal System Users</h5>
        <a href="<?= APP_URL ?>/index.php?route=users&action=create" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Add User
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table premium-table mb-0">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar me-2 bg-light text-primary p-2 rounded-circle text-center" style="width: 35px; height: 35px;">
                                    <?= htmlspecialchars(strtoupper(substr($user['full_name'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <span class="fw-semibold"><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="badge border text-dark bg-light px-3"><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></span>
                        </td>
                        <td>
                            <span class="badge <?= $user['status'] === 'Active' ? 'bg-success' : 'bg-secondary' ?> rounded-pill px-3">
                                <?= htmlspecialchars($user['status'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td class="small text-muted">
                            <?= $user['last_login'] ? date('M d, H:i', strtotime($user['last_login'])) : 'Never' ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= APP_URL ?>/index.php?route=users&action=edit&id=<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>" 
                               class="btn btn-sm btn-light" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <form action="<?= APP_URL ?>/index.php?route=users&action=toggle-status&id=<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>" method="POST" class="d-inline m-0">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm <?= $user['status'] === 'Active' ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $user['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>">
                                        <i class="fas <?= $user['status'] === 'Active' ? 'fa-user-slash' : 'fa-user-check' ?>"></i>
                                    </button>
                                </form>
                                <form action="<?= APP_URL ?>/index.php?route=users&action=delete&id=<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>" method="POST" class="d-inline m-0">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user? This action cannot be undone.');" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
