<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon purple"><i class="fas fa-folder-open"></i></div><h3><?= $projectCount ?></h3><p>Projects</p></div></div>
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon teal"><i class="fas fa-chart-bar"></i></div><h3><?= $skillCount ?></h3><p>Skills</p></div></div>
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon pink"><i class="fas fa-concierge-bell"></i></div><h3><?= $serviceCount ?></h3><p>Services</p></div></div>
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-envelope"></i></div><h3><?= $messageCount ?></h3><p>Messages</p></div></div>
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-envelope-open"></i></div><h3><?= $unreadMessages ?></h3><p>Unread</p></div></div>
    <div class="col-lg-4 col-md-6"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-quote-left"></i></div><h3><?= $testimonialCount ?></h3><p>Testimonials</p></div></div>
</div>
<div class="admin-card"><div class="card-header"><h5><i class="fas fa-envelope"></i> Recent Messages</h5><a href="<?= APP_URL ?>/admin/messages" class="btn-admin btn-admin-outline">View All</a></div>
<div class="card-body p-0"><table class="admin-table"><thead><tr><th>Name</th><th>Subject</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php $recent = array_slice($recentMessages, 0, 5); foreach ($recent as $msg): ?>
<tr><td><strong><?= htmlspecialchars($msg->name) ?></strong></td><td><?= htmlspecialchars($msg->subject ?? 'No Subject') ?></td>
<td><?= $msg->is_read ? '<span class="badge-active">Read</span>' : '<span class="badge-unread">Unread</span>' ?></td>
<td><?= date('M d, Y', strtotime($msg->created_at)) ?></td>
<td><a href="<?= APP_URL ?>/admin/messages/view/<?= $msg->id ?>" class="btn-action"><i class="fas fa-eye"></i></a></td></tr>
<?php endforeach; ?>
<?php if (empty($recentMessages)): ?><tr><td colspan="5" class="text-center py-4" style="color:var(--admin-muted);">No messages yet.</td></tr><?php endif; ?>
</tbody></table></div></div>