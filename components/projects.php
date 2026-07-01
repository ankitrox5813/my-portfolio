<?php /** Cinematic project showcase */ ?>
<section class="projects section" id="projects" aria-labelledby="projects-heading">
    <div class="container">
        <header class="section-header">
            <span class="section-label reveal-up">Portfolio</span>
            <h2 class="section-title reveal-up" id="projects-heading">Featured Projects</h2>
        </header>
    </div>

    <div class="projects__showcase">
        <?php
        $projects = [
            [
                'title' => 'Vendor Management Tool',
                'desc' => 'Enterprise vendor lifecycle management platform with role-based access control, automated workflows, and real-time analytics dashboard for procurement teams.',
                'tech' => ['PHP', 'MySQL', 'JavaScript', 'Keycloak', 'GCP'],
                'gradient' => 'linear-gradient(135deg, #8B5CF6 0%, #06B6D4 100%)',
                'layout' => 'left',
            ],
            [
                'title' => 'Pharma CRM',
                'desc' => 'Customer relationship management system tailored for pharmaceutical sales teams with territory mapping, sample tracking, and compliance reporting.',
                'tech' => ['PHP', 'REST API', 'SQL', 'RBAC', 'Google Cloud'],
                'gradient' => 'linear-gradient(135deg, #06B6D4 0%, #8B5CF6 100%)',
                'layout' => 'right',
            ],
            [
                'title' => 'Portfolio Website',
                'desc' => 'Premium interactive portfolio built with vanilla PHP, GSAP animations, and glassmorphism design — optimized for performance and recruiter impact.',
                'tech' => ['PHP', 'CSS', 'JavaScript', 'GSAP', 'Lenis'],
                'gradient' => 'linear-gradient(135deg, #6366F1 0%, #EC4899 100%)',
                'layout' => 'left',
            ],
            [
                'title' => 'PG/Hostel Locator',
                'desc' => 'Location-based service helping students find paying guest accommodations with map integration, filters, and verified listings.',
                'tech' => ['PHP', 'MySQL', 'Maps API', 'Responsive UI'],
                'gradient' => 'linear-gradient(135deg, #10B981 0%, #06B6D4 100%)',
                'layout' => 'right',
            ],
            [
                'title' => 'PHP Survey Microsite',
                'desc' => 'Lightweight survey platform with dynamic form builder, response analytics, and export capabilities for market research campaigns.',
                'tech' => ['PHP', 'MySQL', 'Chart.js', 'CSV Export'],
                'gradient' => 'linear-gradient(135deg, #F59E0B 0%, #EF4444 100%)',
                'layout' => 'left',
            ],
        ];

        foreach ($projects as $i => $project):
            $layoutClass = $project['layout'] === 'right' ? 'project-card--reverse' : '';
        ?>
        <article class="project-card <?= $layoutClass ?> reveal-up" data-tilt>
            <div class="project-card__visual">
                <div class="project-card__image" style="background: <?= $project['gradient'] ?>;" role="img" aria-label="<?= htmlspecialchars($project['title']) ?> screenshot placeholder">
                    <div class="project-card__mockup">
                        <div class="project-card__mockup-bar">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="project-card__mockup-content">
                            <div class="project-card__mockup-line project-card__mockup-line--long"></div>
                            <div class="project-card__mockup-line"></div>
                            <div class="project-card__mockup-line project-card__mockup-line--short"></div>
                            <div class="project-card__mockup-blocks">
                                <span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="project-card__shine" aria-hidden="true"></div>
            </div>

            <div class="project-card__content glass-card">
                <h3 class="project-card__title"><?= htmlspecialchars($project['title']) ?></h3>
                <p class="project-card__desc"><?= htmlspecialchars($project['desc']) ?></p>
                <div class="project-card__tech">
                    <?php foreach ($project['tech'] as $tech): ?>
                    <span class="project-card__badge"><?= htmlspecialchars($tech) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="project-card__actions">
                    <button type="button" class="btn btn--sm btn--primary btn--ripple project-btn-details">
                        <span>View Details</span>
                    </button>
                    <a href="#" class="btn btn--sm btn--outline btn--ripple" aria-label="Live demo of <?= htmlspecialchars($project['title']) ?>">
                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        <span>Live Demo</span>
                    </a>
                    <a href="#" class="btn btn--sm btn--ghost btn--ripple" aria-label="GitHub repository for <?= htmlspecialchars($project['title']) ?>">
                        <i class="fa-brands fa-github" aria-hidden="true"></i>
                        <span>GitHub</span>
                    </a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
