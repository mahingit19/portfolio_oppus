<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;">All Projects</h5><a href="<?= APP_URL ?>/admin/projects/create" class="btn-admin btn-admin-primary"><i class="fas fa-plus"></i> Add New</a></div>
<div class="admin-card"><div class="card-body p-0"><table class="admin-table"><thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($projects as $project): ?><tr>
<td><?php if ($project->image): ?><img src="<?= UPLOAD_URL . $project->image ?>" class="table-image"><?php else: ?><div class="table-image d-flex align-items-center justify-content-center" style="background:rgba(108,92,231,0.1);color:#a29bfe;"><i class="fas fa-image"></i></div><?php endif; ?></td>
<td><strong><?= htmlspecialchars($project->title) ?></strong></td><td><?= htmlspecialchars($project->category ?? '-') ?></td>
<td><span class="badge-<?= $project->status ?>"><?= ucfirst($project->status) ?></span></td>
<td><a href="<?= APP_URL ?>/admin/projects/edit/<?= $project->id ?>" class="btn-action"><i class="fas fa-edit"></i></a> <a href="<?= APP_URL ?>/admin/projects/delete/<?= $project->id ?>" class="btn-action danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
</tr><?php endforeach; ?>
<?php if (empty($projects)): ?><tr><td colspan="5" class="text-center py-4" style="color:var(--admin-muted);">No projects.</td></tr><?php endif; ?>
</tbody></table></div></div>