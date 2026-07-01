<?php /** Contact section with form */ ?>
<section class="contact section" id="contact" aria-labelledby="contact-heading">
    <div class="container">
        <header class="section-header section-header--center">
            <span class="section-label reveal-up">Get In Touch</span>
            <h2 class="section-title reveal-up section-title--large" id="contact-heading">Let's Build Something Together</h2>
        </header>

        <div class="contact__grid">
            <form class="contact__form glass-card reveal-left" id="contactForm" novalidate>
                <div class="form-group">
                    <label for="contactName">Name</label>
                    <input type="text" id="contactName" name="name" required autocomplete="name" placeholder="Your name">
                </div>
                <div class="form-group">
                    <label for="contactEmail">Email</label>
                    <input type="email" id="contactEmail" name="email" required autocomplete="email" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label for="contactSubject">Subject</label>
                    <input type="text" id="contactSubject" name="subject" required placeholder="Project inquiry">
                </div>
                <div class="form-group">
                    <label for="contactMessage">Message</label>
                    <textarea id="contactMessage" name="message" rows="5" required placeholder="Tell me about your project..."></textarea>
                </div>
                <button type="submit" class="btn btn--primary btn--ripple btn--full" id="contactSubmit">
                    <span class="btn__text">Send Message</span>
                    <span class="btn__loader" aria-hidden="true"></span>
                </button>
                <div class="form-feedback" id="formFeedback" role="alert" aria-live="polite"></div>
            </form>

            <div class="contact__info reveal-right">
                <p class="contact__intro">
                    Whether you have a project in mind, a job opportunity, or just want to connect — 
                    I'd love to hear from you. Let's create something exceptional together.
                </p>

                <div class="contact__socials">
                    <a href="https://github.com/ankitrox5813" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile">
                        <i class="fa-brands fa-github" aria-hidden="true"></i>
                        <span>GitHub</span>
                    </a>
                    <a href="https://linkedin.com/in/ankitrox5813" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile">
                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                        <span>LinkedIn</span>
                    </a>
                    <a href="mailto:ankitrox5813@gmail.com" class="social-link" aria-label="Send email">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>Email</span>
                    </a>
                    <a href="resume.pdf" class="social-link" download aria-label="Download resume">
                        <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                        <span>Resume</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success overlay -->
    <div class="success-overlay" id="successOverlay" aria-hidden="true" role="dialog" aria-labelledby="successTitle">
        <div class="success-overlay__content">
            <div class="success-overlay__icon">
                <i class="fa-solid fa-check" aria-hidden="true"></i>
            </div>
            <h3 id="successTitle">Message Sent!</h3>
            <p>Thank you for reaching out. I'll get back to you soon.</p>
            <button type="button" class="btn btn--primary btn--ripple" id="successClose">Awesome</button>
        </div>
    </div>
</section>
