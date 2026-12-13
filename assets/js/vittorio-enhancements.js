document.addEventListener("DOMContentLoaded", function () {
    var contentAreas = document.querySelectorAll(".vittorio-prose");

    contentAreas.forEach(function (contentArea) {
        var blocks = Array.prototype.filter.call(contentArea.children, function (node) {
            return node.tagName && node.tagName !== "SCRIPT" && node.tagName !== "STYLE";
        });

        var firstHeading = contentArea.querySelector("h2");
        if (firstHeading) {
            firstHeading.classList.add("vittorio-page-intro-title");
        }

        var firstParagraph = contentArea.querySelector("p");
        if (firstParagraph) {
            firstParagraph.classList.add("vittorio-lead");
        }

        blocks.forEach(function (block, index) {
            block.classList.add("vittorio-reveal");
            block.style.setProperty("--reveal-delay", Math.min(index * 70, 420) + "ms");
        });
    });

    var revealTargets = Array.prototype.slice.call(document.querySelectorAll(
        ".vittorio-reveal, .footer-sidebar .widget, .page-header-title, .page-breadcrumb, .navbar .nav .menu-item"
    ));

    if (!("IntersectionObserver" in window)) {
        revealTargets.forEach(function (target) {
            target.classList.add("is-visible");
        });
        return;
    }

    var revealObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.14,
        rootMargin: "0px 0px -60px 0px"
    });

    revealTargets.forEach(function (target, index) {
        if (!target.classList.contains("vittorio-reveal")) {
            target.classList.add("vittorio-reveal");
            target.style.setProperty("--reveal-delay", Math.min(index * 40, 220) + "ms");
        }

        revealObserver.observe(target);
    });
});
