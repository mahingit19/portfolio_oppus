<div class="login-page">
    <div class="login-card">
        <h2>&lt;<span class="gradient-text">Admin</span>/&gt;</h2>
        <p class="login-subtitle">Sign in to manage your portfolio</p>
        <?php if (Session::hasFlash('error')): ?><div class="alert-admin alert-danger mb-3"><i class="fas fa-exclamation-circle"></i> <?= Session::getFlash('error') ?></div><?php endif; ?>
        <form method="POST" action="<?= APP_URL ?>/admin/login">
            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
            <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Sign In</button>
        </form>
        <div class="text-center mt-4"><a href="<?= APP_URL ?>" style="color:#6c6c8a;font-size:14px;"><i class="fas fa-arrow-left"></i> Back to Portfolio</a></div>
    </div>
</div>