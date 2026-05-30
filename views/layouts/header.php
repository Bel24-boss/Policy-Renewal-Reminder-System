<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?> - Policy Renewal Reminder System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Zimnat Life</h5>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="<?= APP_URL ?>/index.php?route=dashboard" class="sidebar-link <?= ($route ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= APP_URL ?>/index.php?route=policies" class="sidebar-link <?= ($route ?? '') === 'policies' ? 'active' : '' ?>">
                        <i class="fas fa-file-invoice"></i> Policies
                    </a>
                </li>
                <?php if ($_SESSION['user_role'] === 'Admin'): ?>
                <li>
                    <a href="<?= APP_URL ?>/index.php?route=users" class="sidebar-link <?= ($route ?? '') === 'users' ? 'active' : '' ?>">
                        <i class="fas fa-users-cog"></i> User Management
                    </a>
                </li>
                <?php endif; ?>
                <li>
                    <a href="<?= APP_URL ?>/index.php?route=documents" class="sidebar-link <?= ($route ?? '') === 'documents' ? 'active' : '' ?>">
                        <i class="fas fa-folder-open"></i> Documents
                    </a>
                </li>
                <li class="mt-4">
                    <hr class="mx-3 opacity-25">
                    <a href="<?= APP_URL ?>/index.php?route=logout" class="sidebar-link text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <header class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <button type="button" id="sidebarCollapse" class="btn btn-outline-navy me-3 d-lg-none">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h3 class="fw-bold mb-0 text-navy"><?= htmlspecialchars($title ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="text-muted small mb-0">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($_SESSION['user_role'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        <div class="d-flex align-items-center cursor-pointer" data-bs-toggle="dropdown">
                            <div class="avatar me-2 bg-primary text-white p-2 rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                <?= htmlspecialchars(strtoupper(substr($_SESSION['user_name'] ?? '', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <span class="fw-semibold"><?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?> <i class="fas fa-chevron-down ms-1 small"></i></span>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/index.php?route=logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <?php
                $__success = $_SESSION['flash']['success'] ?? null;
                if ($__success) unset($_SESSION['flash']['success']);
                $__error   = $_SESSION['flash']['error']   ?? null;
                if ($__error)   unset($_SESSION['flash']['error']);
            ?>
            <?php if ($__success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($__success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($__error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($__error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
