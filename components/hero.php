<?php /** Hero section with animated background */ ?>
<section class="hero section" id="home" aria-label="Introduction">
    <div class="hero__bg" aria-hidden="true">
        <div class="hero__blob hero__blob--1"></div>
        <div class="hero__blob hero__blob--2"></div>
        <div class="hero__blob hero__blob--3"></div>
        <canvas class="hero__particles" id="heroParticles"></canvas>
        <div class="hero__glow"></div>
    </div>

    <div class="hero__content">
        <p class="hero__greeting reveal-text">Hi, I'm</p>
        <h1 class="hero__name reveal-text">
            <span class="hero__name-inner">Ankit Singh</span>
        </h1>
        <p class="hero__tagline reveal-text">Building enterprise-grade web applications.</p>

        <div class="hero__typed reveal-text">
            <span class="hero__typed-label">I'm a</span>
            <span id="typedRoles" class="hero__typed-text" aria-live="polite"></span>
        </div>

        <div class="hero__role reveal-text">
            <span class="hero__role-title">Associate Analyst – Dev</span>
            <span class="hero__role-company">Tech Mahindra</span>
        </div>

        <div class="hero__actions reveal-text">
            <a href="#projects" class="btn btn--primary btn--ripple">
                <span>View Projects</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="resume.pdf" class="btn btn--ghost btn--ripple" download>
                <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                <span>Download Resume</span>
            </a>
        </div>
    </div>

    <a href="#about" class="hero__scroll" aria-label="Scroll to about section">
        <span class="hero__scroll-text">Scroll</span>
        <span class="hero__scroll-line"></span>
    </a>
</section>
