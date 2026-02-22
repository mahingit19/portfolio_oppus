<?php $isEdit = isset($testimonial); ?>
<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;"><?= $isEdit ? 'Edit' : 'Add' ?> Testimonial</h5><a href="<?= APP_URL ?>/admin/testimonials" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
<div class="admin-card"><div class="card-body"><form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/testimonials/<?= $isEdit ? 'update/' . $testimonial->id : 'store' ?>" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Client Name *</label><input type="text" class="form-control" name="client_name" value="<?= htmlspecialchars($isEdit ? $testimonial->client_name : '') ?>" required></div>
<div class="col-md-4"><label class="form-label">Position</label><input type="text" class="form-control" name="client_position" value="<?= htmlspecialchars($isEdit ? ($testimonial->client_position ?? '') : '') ?>"></div>
<div class="col-md-4"><label class="form-label">Company</label><input type="text" class="form-control" name="client_company" value="<?= htmlspecialchars($isEdit ? ($testimonial->client_company ?? '') : '') ?>"></div>
<div class="col-12"><label class="form-label">Content *</label><textarea class="form-control" name="content" rows="4" required><?= htmlspecialchars($isEdit ? $testimonial->content : '') ?></textarea></div>
<div class="col-md-3"><label class="form-label">Rating</label><select class="form-select" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= ($isEdit && $testimonial->rating == $i) ? 'selected' : ($i == 5 ? 'selected' : '') ?>><?= $i ?> Stars</option><?php endfor; ?></select></div>
<div class="col-md-3"><label class="form-label">Photo</label><input type="file" class="form-control" name="client_image" accept="image/*"></div>
<div class="col-md-3"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= $isEdit ? $testimonial->sort_order : 0 ?>"></div>
<div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($isEdit && $testimonial->status === 'active') ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($isEdit && $testimonial->status === 'inactive') ? 'selected' : '' ?>>Inactive</option></select></div>
<div class="col-12 mt-4"><button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Create' ?></button></div>
</div></form></div></div>