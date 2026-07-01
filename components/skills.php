<?php /** Interactive skill universe */ ?>
<section class="skills section" id="skills" aria-labelledby="skills-heading">
    <div class="container">
        <header class="section-header">
            <span class="section-label reveal-up">Expertise</span>
            <h2 class="section-title reveal-up" id="skills-heading">Skill Universe</h2>
            <p class="section-subtitle reveal-up">Click any skill to explore my experience</p>
        </header>

        <div class="skills__universe">
            <div class="skills__detail glass-card" id="skillDetail" aria-live="polite">
                <div class="skills__detail-icon" id="skillDetailIcon" aria-hidden="true">
                    <i class="fa-solid fa-code"></i>
                </div>
                <h3 class="skills__detail-title" id="skillDetailTitle">Select a Skill</h3>
                <p class="skills__detail-desc" id="skillDetailDesc">
                    Hover over or click any skill chip to see how I've applied it in real projects.
                </p>
            </div>

            <div class="skills__categories">
                <?php
                $skillCategories = [
                    'Frontend' => [
                        ['name' => 'HTML', 'icon' => 'fa-brands fa-html5', 'desc' => 'Semantic markup, accessibility-first structure, and SEO-optimized layouts across all projects.'],
                        ['name' => 'CSS', 'icon' => 'fa-brands fa-css3-alt', 'desc' => 'Modern CSS with custom properties, glassmorphism, animations, and responsive grid systems.'],
                        ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js', 'desc' => 'ES6+ for interactive UIs, DOM manipulation, API integration, and animation orchestration.'],
                    ],
                    'Backend' => [
                        ['name' => 'PHP', 'icon' => 'fa-brands fa-php', 'desc' => 'Enterprise PHP development — MVC patterns, REST APIs, authentication, and query optimization.'],
                        ['name' => 'Node.js', 'icon' => 'fa-brands fa-node-js', 'desc' => 'Server-side JavaScript for APIs and microservices in MERN stack projects.'],
                        ['name' => 'Express', 'icon' => 'fa-solid fa-server', 'desc' => 'Lightweight REST API development with middleware, routing, and JWT authentication.'],
                    ],
                    'Database' => [
                        ['name' => 'MySQL', 'icon' => 'fa-solid fa-database', 'desc' => 'Schema design, stored procedures, indexing strategies, and performance tuning.'],
                        ['name' => 'SQL', 'icon' => 'fa-solid fa-table', 'desc' => 'Complex queries, joins, aggregations, and query optimization for enterprise datasets.'],
                    ],
                    'Cloud' => [
                        ['name' => 'Google Cloud', 'icon' => 'fa-brands fa-google', 'desc' => 'Deploying and managing applications on GCP with Cloud Run and IAM.'],
                        ['name' => 'Cloud SQL', 'icon' => 'fa-solid fa-cloud', 'desc' => 'Managed database instances with automated backups and high availability.'],
                        ['name' => 'Cloud Storage', 'icon' => 'fa-solid fa-bucket', 'desc' => 'Object storage for assets, documents, and static file delivery.'],
                    ],
                    'Tools' => [
                        ['name' => 'Git', 'icon' => 'fa-brands fa-git-alt', 'desc' => 'Version control workflows, branching strategies, and collaborative development.'],
                        ['name' => 'GitHub', 'icon' => 'fa-brands fa-github', 'desc' => 'Code hosting, pull requests, CI/CD integration, and project management.'],
                        ['name' => 'VS Code', 'icon' => 'fa-solid fa-code', 'desc' => 'Primary IDE with extensions for PHP, debugging, and productivity workflows.'],
                    ],
                ];

                foreach ($skillCategories as $category => $skills): ?>
                <div class="skills__category reveal-up">
                    <h3 class="skills__category-title"><?= htmlspecialchars($category) ?></h3>
                    <div class="skills__chips">
                        <?php foreach ($skills as $skill): ?>
                        <button class="skill-chip"
                                type="button"
                                data-skill="<?= htmlspecialchars($skill['name']) ?>"
                                data-desc="<?= htmlspecialchars($skill['desc']) ?>"
                                data-icon="<?= htmlspecialchars($skill['icon']) ?>"
                                aria-label="<?= htmlspecialchars($skill['name']) ?> skill">
                            <i class="<?= htmlspecialchars($skill['icon']) ?>" aria-hidden="true"></i>
                            <span><?= htmlspecialchars($skill['name']) ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
