<section class="project-detail-section"><div class="container">
    <?php if ($project->image): ?><div class="project-detail-image"><img src="<?= UPLOAD_URL . $project->image ?>" alt="<?= htmlspecialchars($project->title) ?>"></div><?php endif; ?>
    <div class="project-detail-content">
        <span class="project-category"><?= htmlspecialchars($project->category ?? 'Project') ?></span>
        <h1><?= htmlspecialchars($project->title) ?></h1>
        <div class="project-tech mb-4"><?php $techs = explode(',', $project->technologies ?? ''); foreach ($techs as $tech): $tech = trim($tech); if ($tech): ?><span><?= htmlspecialchars($tech) ?></span><?php endif; endforeach; ?></div>
        <div class="description"><?= nl2br(htmlspecialchars($project->description ?? '')) ?></div>
        <div class="project-detail-links">
            <?php if ($project->live_url): ?><a href="<?= htmlspecialchars($project->live_url) ?>" class="btn-primary-custom" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a><?php endif; ?>
            <?php if ($project->github_url): ?><a href="<?= htmlspecialchars($project->github_url) ?>" class="btn-outline-custom" target="_blank"><i class="fab fa-github"></i> Source Code</a><?php endif; ?>
            <a href="<?= APP_URL ?>" class="btn-outline-custom"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div></section>