<div class="admin-card"><div class="card-header"><h5><i class="fas fa-user-circle"></i> My Profile</h5></div><div class="card-body">
<form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/profile/update" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user->name ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user->email ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Avatar</label><input type="file" class="form-control" name="avatar" accept="image/*"></div>
</div>
<h6 style="color:#fd79a8;font-weight:700;margin-top:32px;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-lock"></i> Change Password</h6>
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Current</label><input type="password" class="form-control" name="current_password"></div>
<div class="col-md-4"><label class="form-label">New</label><input type="password" class="form-control" name="new_password"></div>
<div class="col-md-4"><label class="form-label">Confirm</label><input type="password" class="form-control" name="confirm_password"></div>
</div>
<div class="mt-4"><button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Update Profile</button></div>
</form></div></div>