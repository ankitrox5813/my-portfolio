<?php /** Interactive experience timeline */ ?>
<section class="experience section" id="experience" aria-labelledby="experience-heading">
    <div class="container">
        <header class="section-header">
            <span class="section-label reveal-up">Career</span>
            <h2 class="section-title reveal-up" id="experience-heading">Professional Journey</h2>
        </header>

        <div class="timeline">
            <div class="timeline__line" aria-hidden="true"></div>

            <article class="timeline__item glass-card reveal-up is-current" data-expanded="true">
                <button class="timeline__header" aria-expanded="true" aria-controls="exp-content-1">
                    <div class="timeline__marker">
                        <span class="timeline__dot"></span>
                    </div>
                    <div class="timeline__meta">
                        <span class="timeline__badge">Current</span>
                        <h3 class="timeline__role">Associate Analyst – Dev</h3>
                        <p class="timeline__company">Tech Mahindra</p>
                        <p class="timeline__period">2023 — Present</p>
                    </div>
                    <i class="fa-solid fa-chevron-down timeline__chevron" aria-hidden="true"></i>
                </button>
                <div class="timeline__body" id="exp-content-1">
                    <p class="timeline__desc">
                        Leading development on enterprise tools including Vendor Management systems 
                        and Pharma CRM platforms. Architecting secure REST APIs, implementing RBAC 
                        with Keycloak SSO, and optimizing database queries for high-traffic applications 
                        deployed on Google Cloud.
                    </p>
                    <ul class="timeline__tags">
                        <li>Vendor Management Tool</li>
                        <li>Pharma CRM</li>
                        <li>PHP Development</li>
                        <li>JavaScript</li>
                        <li>SQL</li>
                        <li>Google Cloud</li>
                        <li>Keycloak SSO</li>
                        <li>RBAC</li>
                        <li>REST APIs</li>
                        <li>Query Optimization</li>
                    </ul>
                </div>
            </article>

            <article class="timeline__item glass-card reveal-up" data-expanded="false">
                <button class="timeline__header" aria-expanded="false" aria-controls="exp-content-2">
                    <div class="timeline__marker">
                        <span class="timeline__dot"></span>
                    </div>
                    <div class="timeline__meta">
                        <h3 class="timeline__role">Full Stack Developer</h3>
                        <p class="timeline__company">Freelance & Personal Projects</p>
                        <p class="timeline__period">2022 — 2023</p>
                    </div>
                    <i class="fa-solid fa-chevron-down timeline__chevron" aria-hidden="true"></i>
                </button>
                <div class="timeline__body" id="exp-content-2" hidden>
                    <p class="timeline__desc">
                        Built full-stack web applications including portfolio sites, survey microsites, 
                        and location-based services. Gained hands-on experience with MERN stack, 
                        responsive design, and deployment workflows.
                    </p>
                    <ul class="timeline__tags">
                        <li>PHP</li>
                        <li>MySQL</li>
                        <li>React Basics</li>
                        <li>Node.js</li>
                        <li>Responsive UI</li>
                    </ul>
                </div>
            </article>

            <article class="timeline__item glass-card reveal-up" data-expanded="false">
                <button class="timeline__header" aria-expanded="false" aria-controls="exp-content-3">
                    <div class="timeline__marker">
                        <span class="timeline__dot"></span>
                    </div>
                    <div class="timeline__meta">
                        <h3 class="timeline__role">Software Engineering Intern</h3>
                        <p class="timeline__company">Academic Projects</p>
                        <p class="timeline__period">2021 — 2022</p>
                    </div>
                    <i class="fa-solid fa-chevron-down timeline__chevron" aria-hidden="true"></i>
                </button>
                <div class="timeline__body" id="exp-content-3" hidden>
                    <p class="timeline__desc">
                        Developed foundational projects in web development, database design, and 
                        Android application development. Earned certifications in Azure, MERN, and Android.
                    </p>
                    <ul class="timeline__tags">
                        <li>Java</li>
                        <li>Android</li>
                        <li>SQL</li>
                        <li>Git</li>
                    </ul>
                </div>
            </article>
        </div>
    </div>
</section>
