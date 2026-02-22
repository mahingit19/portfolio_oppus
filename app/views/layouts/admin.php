<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= $pageTitle ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/public/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand"><h3>&lt;<span>Admin</span>/&gt;</h3><small>Portfolio Management</small></div>
        <nav class="sidebar-nav">
            <div class="nav-item"><a class="nav-link <?= ($pageTitle ?? '') === 'Dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/dashboard"><i class="fas fa-th-large"></i> Dashboard</a></div>
            <div class="nav-item"><a class="nav-link <?= strpos($pageTitle ?? '', 'Project') !== false ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/projects"><i class="fas fa-folder-open"></i> Projects</a></div>
            <div class="nav-item"><a class="nav-link <?= strpos($pageTitle ?? '', 'Skill') !== false ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/skills"><i class="fas fa-chart-bar"></i> Skills</a></div>
            <div class="nav-item"><a class="nav-link <?= strpos($pageTitle ?? '', 'Service') !== false ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/services"><i class="fas fa-concierge-bell"></i> Services</a></div>
            <div class="nav-item"><a class="nav-link <?= strpos($pageTitle ?? '', 'Experience') !== false ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/experiences"><i class="fas fa-briefcase"></i> Experience</a></div>
            <div class="nav-item"><a class="nav-link <?= strpos($pageTitle ?? '', 'Testimonial') !== false ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/testimonials"><i class="fas fa-quote-left"></i> Testimonials</a></div>
            <div class="nav-divider"></div>
            <div class="nav-item"><a class="nav-link <?= ($pageTitle ?? '') === 'Messages' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/messages"><i class="fas fa-envelope"></i> Messages</a></div>
            <div class="nav-item"><a class="nav-link <?= ($pageTitle ?? '') === 'Site Settings' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/settings"><i class="fas fa-cog"></i> Settings</a></div>
            <div class="nav-item"><a class="nav-link <?= ($pageTitle ?? '') === 'My Profile' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/profile"><i class="fas fa-user-circle"></i> Profile</a></div>
        </nav>
        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr(Session::get('user_name', 'A'), 0, 1)) ?></div>
            <div class="user-info"><h5><?= htmlspecialchars(Session::get('user_name', 'Admin')) ?></h5></div>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3"><h4><?= $pageTitle ?? 'Dashboard' ?></h4></div>
            <div class="header-actions">
                <a href="<?= APP_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="<?= APP_URL ?>/admin/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>
        <div class="admin-content">
            <?php if (Session::hasFlash('success')): ?><div class="alert-admin alert-success"><i class="fas fa-check-circle"></i> <?= Session::getFlash('success') ?></div><?php endif; ?>
            <?php if (Session::hasFlash('error')): ?><div class="alert-admin alert-danger"><i class="fas fa-exclamation-circle"></i> <?= Session::getFlash('error') ?></div><?php endif; ?>
            <?= $content ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= APP_URL ?>/public/js/admin.js"></script>
</body>
</html>