<?php $isEdit = isset($service); ?>
<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;"><?= $isEdit ? 'Edit' : 'Add' ?> Service</h5><a href="<?= APP_URL ?>/admin/services" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
<div class="admin-card"><div class="card-body"><form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/services/<?= $isEdit ? 'update/' . $service->id : 'store' ?>">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Title *</label><input type="text" class="form-control" name="title" value="<?= htmlspecialchars($isEdit ? $service->title : '') ?>" required></div>
<div class="col-md-4"><label class="form-label">Icon</label><input type="text" class="form-control" name="icon" value="<?= htmlspecialchars($isEdit ? ($service->icon ?? '') : '') ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($isEdit ? ($service->description ?? '') : '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= $isEdit ? $service->sort_order : 0 ?>"></div>
<div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($isEdit && $service->status === 'active') ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($isEdit && $service->status === 'inactive') ? 'selected' : '' ?>>Inactive</option></select></div>
<div class="col-12 mt-4"><button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Create' ?></button></div>
</div></form></div></div>