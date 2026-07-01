/**
 * Main application bootstrap
 */
(function () {
  "use strict";

  // Lazy-load images when added
  document.addEventListener("DOMContentLoaded", () => {
    if ("loading" in HTMLImageElement.prototype) {
      document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
        if (img.dataset.src) img.src = img.dataset.src;
      });
    }

    // Refresh ScrollTrigger after fonts load
    if (document.fonts && typeof ScrollTrigger !== "undefined") {
      // document.fonts.ready.then(() => ScrollTrigger.refresh());
      window.addEventListener("load", () => {
        if (typeof ScrollTrigger !== "undefined") {
          requestAnimationFrame(() => {
            ScrollTrigger.refresh();
          });
        }
      });
    }
  });
})();
