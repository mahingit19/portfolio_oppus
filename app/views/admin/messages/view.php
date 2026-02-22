<div class="d-flex justify-content-between align-items-center mb-4"><h5 style="color:white;margin:0;">View Message</h5><a href="<?= APP_URL ?>/admin/messages" class="btn-admin btn-admin-outline"><i class="fas fa-arrow-left"></i> Back</a></div>
<div class="message-view">
<div class="message-meta">
<div class="meta-item"><i class="fas fa-user"></i> <span>From:</span> <strong><?= htmlspecialchars($message->name) ?></strong></div>
<div class="meta-item"><i class="fas fa-envelope"></i> <span>Email:</span> <strong><a href="mailto:<?= htmlspecialchars($message->email) ?>" style="color:#a29bfe;"><?= htmlspecialchars($message->email) ?></a></strong></div>
<div class="meta-item"><i class="fas fa-tag"></i> <span>Subject:</span> <strong><?= htmlspecialchars($message->subject ?? 'No Subject') ?></strong></div>
<div class="meta-item"><i class="fas fa-clock"></i> <span>Date:</span> <strong><?= date('F d, Y H:i', strtotime($message->created_at)) ?></strong></div>
</div>
<div class="message-body"><?= nl2br(htmlspecialchars($message->message)) ?></div>
<div class="mt-4"><a href="mailto:<?= htmlspecialchars($message->email) ?>" class="btn-admin btn-admin-primary"><i class="fas fa-reply"></i> Reply</a>
<a href="<?= APP_URL ?>/admin/messages/delete/<?= $message->id ?>" class="btn-admin btn-admin-danger ms-2" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i> Delete</a></div>
</div>