<?php /** Sticky glassmorphism navigation */ ?>
<header class="navbar" id="navbar" role="banner">
    <nav class="navbar__inner" aria-label="Primary navigation">
        <a href="#home" class="navbar__logo" aria-label="Ankit Singh — Home">
            <span class="navbar__logo-mark">AS</span>
            <span class="navbar__logo-text">Ankit Singh</span>
        </a>

        <ul class="navbar__menu" id="navMenu" role="menubar">
            <li role="none"><a href="#home" class="nav-link active" data-section="home" role="menuitem">Home</a></li>
            <li role="none"><a href="#about" class="nav-link" data-section="about" role="menuitem">About</a></li>
            <li role="none"><a href="#experience" class="nav-link" data-section="experience" role="menuitem">Experience</a></li>
            <li role="none"><a href="#skills" class="nav-link" data-section="skills" role="menuitem">Skills</a></li>
            <li role="none"><a href="#projects" class="nav-link" data-section="projects" role="menuitem">Projects</a></li>
            <li role="none"><a href="#certifications" class="nav-link" data-section="certifications" role="menuitem">Certifications</a></li>
            <li role="none"><a href="#contact" class="nav-link" data-section="contact" role="menuitem">Contact</a></li>

            <li class="navbar__drawer-footer" role="none">
                <a href="resume.pdf" class="btn btn--outline btn--full navbar__drawer-resume" download>
                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                    <span>Download Resume</span>
                </a>
                <button class="theme-toggle theme-toggle--drawer" id="themeToggleDrawer" aria-label="Toggle dark and light mode">
                    <span class="theme-toggle__track">
                        <span class="theme-toggle__thumb">
                            <i class="fa-solid fa-moon theme-toggle__icon theme-toggle__icon--dark" aria-hidden="true"></i>
                            <i class="fa-solid fa-sun theme-toggle__icon theme-toggle__icon--light" aria-hidden="true"></i>
                        </span>
                    </span>
                    <span class="theme-toggle__label">Toggle theme</span>
                </button>
            </li>
        </ul>

        <div class="navbar__actions">
            <a href="resume.pdf" class="btn btn--sm btn--outline navbar__resume navbar__desktop-only" download aria-label="Download resume">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                <span>Resume</span>
            </a>

            <button class="theme-toggle navbar__desktop-only" id="themeToggle" aria-label="Toggle dark and light mode" aria-pressed="true">
                <span class="theme-toggle__track">
                    <span class="theme-toggle__thumb">
                        <i class="fa-solid fa-moon theme-toggle__icon theme-toggle__icon--dark" aria-hidden="true"></i>
                        <i class="fa-solid fa-sun theme-toggle__icon theme-toggle__icon--light" aria-hidden="true"></i>
                    </span>
                </span>
            </button>

            <button class="navbar__toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navMenu">
                <span class="navbar__toggle-bar"></span>
                <span class="navbar__toggle-bar"></span>
                <span class="navbar__toggle-bar"></span>
            </button>
        </div>
    </nav>
</header>

<div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>
