<?php /** Site footer */ ?>
<footer class="footer" role="contentinfo">
    <div class="container footer__inner">
        <p class="footer__copy">
            &copy; <?= date('Y') ?> Ankit Singh. Crafted with precision.
        </p>

        <div class="footer__actions">
            <button class="theme-toggle theme-toggle--sm" id="themeToggleFooter" aria-label="Toggle dark and light mode">
                <span class="theme-toggle__track">
                    <span class="theme-toggle__thumb">
                        <i class="fa-solid fa-moon theme-toggle__icon theme-toggle__icon--dark" aria-hidden="true"></i>
                        <i class="fa-solid fa-sun theme-toggle__icon theme-toggle__icon--light" aria-hidden="true"></i>
                    </span>
                </span>
            </button>

            <button class="back-to-top" id="backToTop" aria-label="Back to top">
                <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</footer>

<!-- CDN Libraries -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.1.0/dist/typed.umd.js"></script> -->
<script src="assets/js/lib/gsap.min.js"></script>
<script src="assets/js/lib/ScrollTrigger.min.js"></script>
<script src="assets/js/lib/lenis.min.js"></script>
<script src="assets/js/lib/typed.umd.js"></script>

<!-- Application Scripts -->
<script src="assets/js/theme.js"></script>
<script src="assets/js/particles.js"></script>
<script src="assets/js/smooth-scroll.js"></script>
<script src="assets/js/animations.js"></script>
<script src="assets/js/interactions.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
