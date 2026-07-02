/**
 * Main application bootstrap
 */
// (function () {
//     'use strict';

//     // Lazy-load images when added
//     document.addEventListener('DOMContentLoaded', () => {
//         if ('loading' in HTMLImageElement.prototype) {
//             document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
//                 if (img.dataset.src) img.src = img.dataset.src;
//             });
//         }

//         // Refresh ScrollTrigger after fonts load
//         if (document.fonts && typeof ScrollTrigger !== 'undefined') {
//             document.fonts.ready.then(() => ScrollTrigger.refresh());
//         }
//     });
// })();

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        // Lazy-load images and notify ScrollTrigger
        if ('loading' in HTMLImageElement.prototype) {
            document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    
                    // NEW: Tell GSAP to recalculate when this specific image finishes rendering
                    img.onload = () => {
                        if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
                    };
                }
            });
        }

        // Refresh ScrollTrigger after fonts load
        if (document.fonts && typeof ScrollTrigger !== 'undefined') {
            document.fonts.ready.then(() => ScrollTrigger.refresh());
        }
    });
})();