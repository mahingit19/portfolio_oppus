<?php $isEdit = isset($skill); ?>
<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;"><?= $isEdit ? 'Edit' : 'Add' ?> Skill</h5><a href="<?= APP_URL ?>/admin/skills" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
<div class="admin-card"><div class="card-body"><form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/skills/<?= $isEdit ? 'update/' . $skill->id : 'store' ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input type="text" class="form-control" name="name" value="<?= htmlspecialchars($isEdit ? $skill->name : '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Percentage</label><input type="number" class="form-control" name="percentage" min="0" max="100" value="<?= $isEdit ? $skill->percentage : 80 ?>"></div>
<div class="col-md-4"><label class="form-label">Category</label><input type="text" class="form-control" name="category" value="<?= htmlspecialchars($isEdit ? $skill->category : 'General') ?>"></div>
<div class="col-md-4"><label class="form-label">Icon</label><input type="text" class="form-control" name="icon" value="<?= htmlspecialchars($isEdit ? ($skill->icon ?? '') : '') ?>"></div>
<div class="col-md-2"><label class="form-label">Order</label><input type="number" class="form-control" name="sort_order" value="<?= $isEdit ? $skill->sort_order : 0 ?>"></div>
<div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($isEdit && $skill->status === 'active') ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($isEdit && $skill->status === 'inactive') ? 'selected' : '' ?>>Inactive</option></select></div>
<div class="col-12 mt-4"><button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Create' ?></button></div>
</div></form></div></div>