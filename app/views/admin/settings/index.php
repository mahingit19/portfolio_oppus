<div class="admin-card"><div class="card-header"><h5><i class="fas fa-cog"></i> Site Settings</h5></div><div class="card-body">
<form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/settings/update" enctype="multipart/form-data">
<h6 style="color:#a29bfe;font-weight:700;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-home"></i> Hero</h6>
<div class="row g-3 mb-4">
<div class="col-md-6"><label class="form-label">Site Title</label><input type="text" class="form-control" name="site_title" value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Hero Subtitle</label><input type="text" class="form-control" name="hero_subtitle" value="<?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?>"></div>
<div class="col-12"><label class="form-label">Hero Title (HTML)</label><input type="text" class="form-control" name="hero_title" value="<?= htmlspecialchars($settings['hero_title'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Hero Image</label><input type="file" class="form-control" name="hero_image" accept="image/*"></div>
<div class="col-md-6"><label class="form-label">About Image</label><input type="file" class="form-control" name="about_image" accept="image/*"></div>
</div>
<h6 style="color:#00cec9;font-weight:700;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-user"></i> About</h6>
<div class="row g-3 mb-4">
<div class="col-12"><label class="form-label">About Description</label><textarea class="form-control" name="about_description" rows="3"><?= htmlspecialchars($settings['about_description'] ?? '') ?></textarea></div>
<div class="col-md-3"><label class="form-label">Years Exp</label><input type="text" class="form-control" name="about_experience_years" value="<?= htmlspecialchars($settings['about_experience_years'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Projects</label><input type="text" class="form-control" name="about_projects_completed" value="<?= htmlspecialchars($settings['about_projects_completed'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Clients</label><input type="text" class="form-control" name="about_happy_clients" value="<?= htmlspecialchars($settings['about_happy_clients'] ?? '') ?>"></div>
<div class="col-md-3"><label class="form-label">Awards</label><input type="text" class="form-control" name="about_awards" value="<?= htmlspecialchars($settings['about_awards'] ?? '') ?>"></div>
</div>
<h6 style="color:#fd79a8;font-weight:700;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-address-card"></i> Contact</h6>
<div class="row g-3 mb-4">
<div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($settings['email'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($settings['phone'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Address</label><input type="text" class="form-control" name="address" value="<?= htmlspecialchars($settings['address'] ?? '') ?>"></div>
</div>
<h6 style="color:#fdcb6e;font-weight:700;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-share-alt"></i> Social</h6>
<div class="row g-3 mb-4">
<div class="col-md-4"><label class="form-label">GitHub</label><input type="url" class="form-control" name="github_url" value="<?= htmlspecialchars($settings['github_url'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">LinkedIn</label><input type="url" class="form-control" name="linkedin_url" value="<?= htmlspecialchars($settings['linkedin_url'] ?? '') ?>"></div>
<div class="col-md-4"><label class="form-label">Twitter</label><input type="url" class="form-control" name="twitter_url" value="<?= htmlspecialchars($settings['twitter_url'] ?? '') ?>"></div>
</div>
<h6 style="color:#74b9ff;font-weight:700;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:10px;"><i class="fas fa-search"></i> SEO</h6>
<div class="row g-3 mb-4">
<div class="col-12"><label class="form-label">Meta Description</label><textarea class="form-control" name="meta_description" rows="2"><?= htmlspecialchars($settings['meta_description'] ?? '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Meta Keywords</label><input type="text" class="form-control" name="meta_keywords" value="<?= htmlspecialchars($settings['meta_keywords'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Footer Text</label><input type="text" class="form-control" name="footer_text" value="<?= htmlspecialchars($settings['footer_text'] ?? '') ?>"></div>
</div>
<button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> Save Settings</button>
</form></div></div>