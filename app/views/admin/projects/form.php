<?php $isEdit = isset($project); ?>
<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;"><?= $isEdit ? 'Edit' : 'Add' ?> Project</h5><a href="<?= APP_URL ?>/admin/projects" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
<div class="admin-card"><div class="card-body"><form class="admin-form" method="POST" action="<?= APP_URL ?>/admin/projects/<?= $isEdit ? 'update/' . $project->id : 'store' ?>" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Title *</label><input type="text" class="form-control" name="title" value="<?= htmlspecialchars($isEdit ? $project->title : '') ?>" required></div>
<div class="col-md-4"><label class="form-label">Category</label><input type="text" class="form-control" name="category" value="<?= htmlspecialchars($isEdit ? ($project->category ?? '') : '') ?>"></div>
<div class="col-12"><label class="form-label">Short Description</label><input type="text" class="form-control" name="short_description" value="<?= htmlspecialchars($isEdit ? ($project->short_description ?? '') : '') ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="5"><?= htmlspecialchars($isEdit ? ($project->description ?? '') : '') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Technologies</label><input type="text" class="form-control" name="technologies" value="<?= htmlspecialchars($isEdit ? ($project->technologies ?? '') : '') ?>"></div>
<div class="col-md-6"><label class="form-label">Image</label><input type="file" class="form-control" name="image" accept="image/*"></div>
<div class="col-md-6"><label class="form-label">Live URL</label><input type="url" class="form-control" name="live_url" value="<?= htmlspecialchars($isEdit ? ($project->live_url ?? '') : '') ?>"></div>
<div class="col-md-6"><label class="form-label">GitHub URL</label><input type="url" class="form-control" name="github_url" value="<?= htmlspecialchars($isEdit ? ($project->github_url ?? '') : '') ?>"></div>
<div class="col-md-4"><label class="form-label">Sort Order</label><input type="number" class="form-control" name="sort_order" value="<?= $isEdit ? $project->sort_order : 0 ?>"></div>
<div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" <?= ($isEdit && $project->status === 'active') ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($isEdit && $project->status === 'inactive') ? 'selected' : '' ?>>Inactive</option></select></div>
<div class="col-md-4 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?= ($isEdit && $project->is_featured) ? 'checked' : '' ?>><label class="form-check-label" for="isFeatured">Featured</label></div></div>
<div class="col-12 mt-4"><button type="submit" class="btn-admin btn-admin-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Create' ?></button></div>
</div></form></div></div>