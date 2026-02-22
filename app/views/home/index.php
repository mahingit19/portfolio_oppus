<section class="hero-section" id="hero">
    <div class="bg-shapes"><div class="bg-shape bg-shape-1"></div><div class="bg-shape bg-shape-2"></div></div>
    <div class="container"><div class="row align-items-center">
        <div class="col-lg-7">
            <div class="hero-content">
                <div class="hero-badge"><span class="pulse-dot"></span> Available for freelance work</div>
                <h1 class="hero-title"><?= $settings['hero_title'] ?? 'Hi, I\'m <span class="gradient-text">Developer</span>' ?></h1>
                <p class="hero-subtitle"><?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?></p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn-primary-custom"><i class="fas fa-rocket"></i> View My Work</a>
                    <a href="#contact" class="btn-outline-custom"><i class="fas fa-paper-plane"></i> Get In Touch</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat"><div class="stat-number"><?= htmlspecialchars($settings['about_experience_years'] ?? '5+') ?></div><div class="stat-label">Years Exp</div></div>
                    <div class="hero-stat"><div class="stat-number"><?= htmlspecialchars($settings['about_projects_completed'] ?? '50+') ?></div><div class="stat-label">Projects</div></div>
                    <div class="hero-stat"><div class="stat-number"><?= htmlspecialchars($settings['about_happy_clients'] ?? '30+') ?></div><div class="stat-label">Clients</div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5"><div class="hero-visual"><div class="hero-image-container">
            <div class="hero-image-wrapper">
                <?php if (!empty($settings['hero_image'])): ?><img src="<?= UPLOAD_URL . $settings['hero_image'] ?>" alt="Hero"><?php else: ?><div class="hero-image-placeholder"><i class="fas fa-code"></i></div><?php endif; ?>
            </div>
            <div class="hero-float-card card-1"><div class="card-icon purple"><i class="fas fa-code"></i></div><div class="card-text"><h4>Clean Code</h4><p>Best Practices</p></div></div>
            <div class="hero-float-card card-2"><div class="card-icon teal"><i class="fas fa-award"></i></div><div class="card-text"><h4><?= htmlspecialchars($settings['about_awards'] ?? '10+') ?></h4><p>Awards Won</p></div></div>
        </div></div></div>
    </div></div>
</section>

<section class="about-section section-padding" id="about"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// About Me</div><h2>About <span class="gradient-text">Me</span></h2></div>
    <div class="row align-items-center">
        <div class="col-lg-5 animate-on-scroll"><div class="about-image-box position-relative"><div class="about-image-wrapper">
            <?php if (!empty($settings['about_image'])): ?><img src="<?= UPLOAD_URL . $settings['about_image'] ?>" alt="About"><?php else: ?><div class="about-image-placeholder"><i class="fas fa-user"></i></div><?php endif; ?>
        </div><div class="about-experience-badge"><span class="number"><?= htmlspecialchars($settings['about_experience_years'] ?? '5+') ?></span><span class="label">Years Exp.</span></div></div></div>
        <div class="col-lg-7 animate-on-scroll"><div class="about-text ps-lg-5">
            <h3>Passionate Developer <span class="gradient-text">& Creative Thinker</span></h3>
            <p><?= nl2br(htmlspecialchars($settings['about_description'] ?? '')) ?></p>
            <div class="about-counters">
                <div class="counter-box"><div class="count"><?= htmlspecialchars($settings['about_experience_years'] ?? '5+') ?></div><div class="counter-label">Years Experience</div></div>
                <div class="counter-box"><div class="count"><?= htmlspecialchars($settings['about_projects_completed'] ?? '50+') ?></div><div class="counter-label">Projects Done</div></div>
                <div class="counter-box"><div class="count"><?= htmlspecialchars($settings['about_happy_clients'] ?? '30+') ?></div><div class="counter-label">Happy Clients</div></div>
                <div class="counter-box"><div class="count"><?= htmlspecialchars($settings['about_awards'] ?? '10+') ?></div><div class="counter-label">Awards Won</div></div>
            </div>
        </div></div>
    </div>
</div></section>

<section class="skills-section section-padding" id="skills"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// My Skills</div><h2>Technical <span class="gradient-text">Skills</span></h2></div>
    <div class="row"><?php foreach ($skills as $category => $categorySkills): ?>
    <div class="col-lg-6 animate-on-scroll">
        <h3 class="skill-category-title"><i class="fas fa-layer-group"></i> <?= htmlspecialchars($category) ?></h3>
        <?php foreach ($categorySkills as $skill): ?>
        <div class="skill-item"><div class="skill-info"><span class="skill-name"><?php if ($skill->icon): ?><i class="<?= htmlspecialchars($skill->icon) ?>"></i><?php endif; ?> <?= htmlspecialchars($skill->name) ?></span><span class="skill-percentage"><?= $skill->percentage ?>%</span></div>
        <div class="skill-bar"><div class="skill-bar-fill" data-width="<?= $skill->percentage ?>"></div></div></div>
        <?php endforeach; ?>
    </div><?php endforeach; ?></div>
</div></section>

<section class="services-section section-padding" id="services"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// What I Do</div><h2>My <span class="gradient-text">Services</span></h2></div>
    <div class="row g-4"><?php foreach ($services as $service): ?>
    <div class="col-lg-4 col-md-6 animate-on-scroll"><div class="service-card">
        <div class="service-icon"><i class="<?= htmlspecialchars($service->icon ?? 'fas fa-cog') ?>"></i></div>
        <h3><?= htmlspecialchars($service->title) ?></h3><p><?= htmlspecialchars($service->description) ?></p>
    </div></div><?php endforeach; ?></div>
</div></section>

<section class="projects-section section-padding" id="projects"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// Portfolio</div><h2>Featured <span class="gradient-text">Projects</span></h2></div>
    <div class="row g-4"><?php foreach ($projects as $project): ?>
    <div class="col-lg-4 col-md-6 animate-on-scroll"><div class="project-card">
        <div class="project-image">
            <?php if ($project->image): ?><img src="<?= UPLOAD_URL . $project->image ?>" alt="<?= htmlspecialchars($project->title) ?>"><?php else: ?><div class="project-image-placeholder"><i class="fas fa-laptop-code"></i></div><?php endif; ?>
            <div class="project-overlay">
                <?php if ($project->live_url): ?><a href="<?= htmlspecialchars($project->live_url) ?>" target="_blank"><i class="fas fa-external-link-alt"></i></a><?php endif; ?>
                <?php if ($project->github_url): ?><a href="<?= htmlspecialchars($project->github_url) ?>" target="_blank"><i class="fab fa-github"></i></a><?php endif; ?>
                <a href="<?= APP_URL ?>/project/<?= $project->slug ?>"><i class="fas fa-info-circle"></i></a>
            </div>
        </div>
        <div class="project-body">
            <span class="project-category"><?= htmlspecialchars($project->category ?? 'Project') ?></span>
            <h3><?= htmlspecialchars($project->title) ?></h3>
            <p><?= htmlspecialchars($project->short_description ?? '') ?></p>
            <div class="project-tech"><?php $techs = explode(',', $project->technologies ?? ''); foreach ($techs as $tech): $tech = trim($tech); if ($tech): ?><span><?= htmlspecialchars($tech) ?></span><?php endif; endforeach; ?></div>
        </div>
    </div></div><?php endforeach; ?></div>
</div></section>

<section class="experience-section section-padding" id="experience"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// Experience</div><h2>Work <span class="gradient-text">& Education</span></h2></div>
    <div class="row">
        <div class="col-lg-6 animate-on-scroll">
            <h3 class="skill-category-title"><i class="fas fa-briefcase"></i> Work Experience</h3>
            <div class="timeline"><?php foreach ($workExperience as $exp): ?>
            <div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content">
                <h4><?= htmlspecialchars($exp->title) ?></h4>
                <div class="company"><i class="fas fa-building"></i> <?= htmlspecialchars($exp->company ?? '') ?></div>
                <div class="date"><i class="far fa-calendar-alt"></i> <?= $exp->start_date ? date('M Y', strtotime($exp->start_date)) : '' ?> - <?= $exp->is_current ? '<span class="current-badge">Present</span>' : ($exp->end_date ? date('M Y', strtotime($exp->end_date)) : '') ?></div>
                <p><?= htmlspecialchars($exp->description ?? '') ?></p>
            </div></div><?php endforeach; ?></div>
        </div>
        <div class="col-lg-6 animate-on-scroll">
            <h3 class="skill-category-title"><i class="fas fa-graduation-cap"></i> Education</h3>
            <div class="timeline"><?php foreach ($education as $edu): ?>
            <div class="timeline-item"><div class="timeline-dot"></div><div class="timeline-content">
                <h4><?= htmlspecialchars($edu->title) ?></h4>
                <div class="company"><i class="fas fa-university"></i> <?= htmlspecialchars($edu->company ?? '') ?></div>
                <div class="date"><i class="far fa-calendar-alt"></i> <?= $edu->start_date ? date('M Y', strtotime($edu->start_date)) : '' ?> - <?= $edu->end_date ? date('M Y', strtotime($edu->end_date)) : '' ?></div>
                <p><?= htmlspecialchars($edu->description ?? '') ?></p>
            </div></div><?php endforeach; ?></div>
        </div>
    </div>
</div></section>

<?php if (!empty($testimonials)): ?>
<section class="testimonials-section section-padding" id="testimonials"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// Testimonials</div><h2>What Clients <span class="gradient-text">Say</span></h2></div>
    <div class="row g-4"><?php foreach ($testimonials as $t): ?>
    <div class="col-lg-4 col-md-6 animate-on-scroll"><div class="testimonial-card">
        <div class="testimonial-quote">&ldquo;</div>
        <div class="testimonial-stars"><?php for ($i = 0; $i < $t->rating; $i++): ?><i class="fas fa-star"></i><?php endfor; ?></div>
        <p class="testimonial-text"><?= htmlspecialchars($t->content) ?></p>
        <div class="testimonial-author">
            <div class="testimonial-avatar"><div class="testimonial-avatar-placeholder"><?= strtoupper(substr($t->client_name, 0, 1)) ?></div></div>
            <div class="testimonial-info"><h5><?= htmlspecialchars($t->client_name) ?></h5><p><?= htmlspecialchars($t->client_position ?? '') ?></p></div>
        </div>
    </div></div><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<section class="contact-section section-padding" id="contact"><div class="container">
    <div class="section-header animate-on-scroll"><div class="section-label">// Get In Touch</div><h2>Contact <span class="gradient-text">Me</span></h2></div>
    <div class="row">
        <div class="col-lg-5 animate-on-scroll">
            <?php if (!empty($settings['email'])): ?><div class="contact-info-card"><div class="contact-info-icon"><i class="fas fa-envelope"></i></div><div class="contact-info-text"><h4>Email</h4><p><?= htmlspecialchars($settings['email']) ?></p></div></div><?php endif; ?>
            <?php if (!empty($settings['phone'])): ?><div class="contact-info-card"><div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div><div class="contact-info-text"><h4>Phone</h4><p><?= htmlspecialchars($settings['phone']) ?></p></div></div><?php endif; ?>
            <?php if (!empty($settings['address'])): ?><div class="contact-info-card"><div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div><div class="contact-info-text"><h4>Location</h4><p><?= htmlspecialchars($settings['address']) ?></p></div></div><?php endif; ?>
            <div class="social-links">
                <?php if (!empty($settings['github_url'])): ?><a href="<?= htmlspecialchars($settings['github_url']) ?>" class="social-link" target="_blank"><i class="fab fa-github"></i></a><?php endif; ?>
                <?php if (!empty($settings['linkedin_url'])): ?><a href="<?= htmlspecialchars($settings['linkedin_url']) ?>" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
            </div>
        </div>
        <div class="col-lg-7 animate-on-scroll">
            <form class="contact-form" id="contactForm">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Your Name *</label><input type="text" class="form-control" name="name" required></div>
                    <div class="col-md-6"><label class="form-label">Your Email *</label><input type="email" class="form-control" name="email" required></div>
                    <div class="col-12"><label class="form-label">Subject</label><input type="text" class="form-control" name="subject"></div>
                    <div class="col-12"><label class="form-label">Message *</label><textarea class="form-control" name="message" rows="5" required></textarea></div>
                    <div class="col-12"><button type="submit" class="btn-primary-custom" id="contactBtn"><i class="fas fa-paper-plane"></i> Send Message</button></div>
                </div>
            </form>
        </div>
    </div>
</div></section>