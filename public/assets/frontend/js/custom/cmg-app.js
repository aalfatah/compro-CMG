/**
 * Main CMG frontend interactions: AOS initialization, sticky header binding,
 * accessible search modal, mobile drawer, and project image lightbox.
 */
document.addEventListener("DOMContentLoaded", () => {
    // Dismiss optional preloader smoothly
    const preloader = document.getElementById("cmg-preloader");
    if (preloader) {
        preloader.classList.add("opacity-0", "pointer-events-none");
        setTimeout(() => preloader.remove(), 350);
    }

    // Initialize AOS scroll animations
    if (window.AOS) {
        window.AOS.init({
            duration: 650,
            easing: "ease-out-cubic",
            once: true,
            offset: 60,
        });
    }

    // Initialize transparent-to-white sticky header
    const headerEl = document.querySelector("header[data-logo-dark]");
    if (headerEl && typeof handleHeaderScroll === "function") {
        handleHeaderScroll(
            headerEl.getAttribute("data-logo-dark"),
            headerEl.getAttribute("data-logo-white")
        );
    }

    // Search overlay controls (WCAG keyboard + Esc support)
    const searchOpenBtn = document.getElementById("search-button");
    const searchMobileBtn = document.getElementById("search-button-mobile");
    const searchOverlay = document.getElementById("search-overlay");
    const searchBackdrop = document.getElementById("search-backdrop");
    const searchCloseBtn = document.getElementById("search-close");
    const searchBox = document.getElementById("search-box");

    function openSearch() {
        if (!searchOverlay) return;
        searchOverlay.classList.remove("-z-50", "opacity-0", "pointer-events-none");
        searchOverlay.classList.add("z-[999]", "opacity-100", "pointer-events-auto");
        searchOverlay.setAttribute("aria-hidden", "false");
        setTimeout(() => searchBox?.focus(), 80);
    }

    function closeSearch() {
        if (!searchOverlay) return;
        searchOverlay.classList.add("-z-50", "opacity-0", "pointer-events-none");
        searchOverlay.classList.remove("z-[999]", "opacity-100", "pointer-events-auto");
        searchOverlay.setAttribute("aria-hidden", "true");
    }

    searchOpenBtn?.addEventListener("click", openSearch);
    searchMobileBtn?.addEventListener("click", openSearch);
    searchBackdrop?.addEventListener("click", closeSearch);
    searchCloseBtn?.addEventListener("click", closeSearch);

    // Mobile navigation drawer
    const mobileToggle = document.getElementById("mobile-menu-toggle");
    const mobileClose = document.getElementById("mobile-menu-close");
    const mobileDrawer = document.getElementById("mobile-menu-drawer");

    function toggleMobileMenu(open) {
        if (!mobileDrawer) return;
        if (open) {
            mobileDrawer.classList.remove("translate-x-full", "pointer-events-none");
            mobileDrawer.classList.add("translate-x-0", "pointer-events-auto");
            mobileToggle?.setAttribute("aria-expanded", "true");
            document.body.classList.add("overflow-hidden");
        } else {
            mobileDrawer.classList.add("translate-x-full", "pointer-events-none");
            mobileDrawer.classList.remove("translate-x-0", "pointer-events-auto");
            mobileToggle?.setAttribute("aria-expanded", "false");
            document.body.classList.remove("overflow-hidden");
        }
    }

    mobileToggle?.addEventListener("click", () => toggleMobileMenu(true));
    mobileClose?.addEventListener("click", () => toggleMobileMenu(false));
    mobileDrawer?.querySelectorAll("a[href^='#'], a[href*='/#']").forEach((link) => {
        link.addEventListener("click", () => toggleMobileMenu(false));
    });

    // Global image lightbox modal
    const modal = document.getElementById("cmg-lightbox-modal");
    const modalImg = document.getElementById("cmg-lightbox-img");
    const modalTitle = document.getElementById("cmg-lightbox-title");
    const modalClose = document.getElementById("cmg-lightbox-close");

    function openLightbox(src, title) {
        if (!modal || !modalImg) return;
        modalImg.src = src;
        modalImg.alt = title || "Preview";
        if (modalTitle) modalTitle.textContent = title || "";
        modal.classList.remove("opacity-0", "pointer-events-none");
        modal.classList.add("opacity-100", "pointer-events-auto");
        modal.setAttribute("aria-hidden", "false");
    }

    function closeLightbox() {
        if (!modal) return;
        modal.classList.add("opacity-0", "pointer-events-none");
        modal.classList.remove("opacity-100", "pointer-events-auto");
        modal.setAttribute("aria-hidden", "true");
    }

    document.querySelectorAll("[data-lightbox-src]").forEach((trigger) => {
        trigger.addEventListener("click", (e) => {
            e.preventDefault();
            openLightbox(
                trigger.getAttribute("data-lightbox-src"),
                trigger.getAttribute("data-lightbox-title")
            );
        });
    });

    modalClose?.addEventListener("click", closeLightbox);
    modal?.addEventListener("click", (e) => {
        if (e.target === modal) closeLightbox();
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            closeSearch();
            closeLightbox();
            toggleMobileMenu(false);
        }
    });
});
