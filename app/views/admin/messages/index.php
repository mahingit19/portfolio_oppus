<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;">All Messages</h5></div>
<div class="admin-card"><div class="card-body p-0"><table class="admin-table"><thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($messages as $msg): ?><tr><td><strong><?= htmlspecialchars($msg->name) ?></strong></td><td><?= htmlspecialchars($msg->email) ?></td><td><?= htmlspecialchars($msg->subject ?? 'No Subject') ?></td>
<td><?= $msg->is_read ? '<span class="badge-active">Read</span>' : '<span class="badge-unread">Unread</span>' ?></td>
<td><?= date('M d, Y', strtotime($msg->created_at)) ?></td>
<td><a href="<?= APP_URL ?>/admin/messages/view/<?= $msg->id ?>" class="btn-action"><i class="fas fa-eye"></i></a> <a href="<?= APP_URL ?>/admin/messages/delete/<?= $msg->id ?>" class="btn-action danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
</tr><?php endforeach; ?><?php if (empty($messages)): ?><tr><td colspan="6" class="text-center py-4" style="color:var(--admin-muted);">No messages.</td></tr><?php endif; ?></tbody></table></div></div>