document.addEventListener("DOMContentLoaded", () => {
    const STORAGE_KEY = "cmg_admin_sidebar_collapsed";
    const root = document.documentElement;
    const sidebar = document.getElementById("admin-sidebar");
    const backdrop = document.getElementById("admin-sidebar-backdrop");
    const toggleBtn = document.getElementById("admin-sidebar-toggle");
    const closeBtn = document.getElementById("admin-sidebar-close");
    const iconOpen = document.getElementById("sidebar-icon-open");
    const iconClose = document.getElementById("sidebar-icon-close");

    function isDesktop() {
        return window.innerWidth >= 1024;
    }

    function syncAriaAndIcons() {
        const collapsed = root.classList.contains("admin-sidebar-collapsed");
        const mobileOpen = sidebar ? !sidebar.classList.contains("-translate-x-full") : false;

        if (isDesktop()) {
            toggleBtn?.setAttribute("aria-expanded", collapsed ? "false" : "true");
            iconClose?.classList.toggle("hidden", collapsed);
            iconOpen?.classList.toggle("hidden", !collapsed);
        } else {
            toggleBtn?.setAttribute("aria-expanded", mobileOpen ? "true" : "false");
            iconClose?.classList.toggle("hidden", !mobileOpen);
            iconOpen?.classList.toggle("hidden", mobileOpen);
        }
    }

    function setMobileOpen(open) {
        if (!sidebar) return;
        sidebar.classList.toggle("-translate-x-full", !open);
        sidebar.classList.toggle("translate-x-0", open);
        if (backdrop) {
            backdrop.classList.toggle("opacity-0", !open);
            backdrop.classList.toggle("pointer-events-none", !open);
            backdrop.classList.toggle("opacity-100", open);
        }
        syncAriaAndIcons();
    }

    toggleBtn?.addEventListener("click", () => {
        if (isDesktop()) {
            const nextCollapsed = !root.classList.contains("admin-sidebar-collapsed");
            root.classList.toggle("admin-sidebar-collapsed", nextCollapsed);
            try {
                window.localStorage.setItem(STORAGE_KEY, nextCollapsed ? "1" : "0");
            } catch (_) {}
            syncAriaAndIcons();
        } else {
            const currentlyOpen = sidebar ? !sidebar.classList.contains("-translate-x-full") : false;
            setMobileOpen(!currentlyOpen);
        }
    });

    closeBtn?.addEventListener("click", () => setMobileOpen(false));
    backdrop?.addEventListener("click", () => setMobileOpen(false));

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && !isDesktop()) {
            setMobileOpen(false);
        }
    });

    window.addEventListener("resize", () => {
        if (isDesktop()) {
            backdrop?.classList.add("opacity-0", "pointer-events-none");
            backdrop?.classList.remove("opacity-100");
        }
        syncAriaAndIcons();
    });

    syncAriaAndIcons();

    // Live image preview for file upload inputs with data-preview-target
    document.querySelectorAll("input[type='file'][data-preview-target]").forEach((input) => {
        input.addEventListener("change", (e) => {
            const targetId = input.getAttribute("data-preview-target");
            const img = document.getElementById(targetId);
            const file = e.target.files?.[0];
            if (img && file) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    img.src = ev.target.result;
                    img.classList.remove("hidden");
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // Confirm delete forms
    document.querySelectorAll("form[data-confirm]").forEach((form) => {
        form.addEventListener("submit", (e) => {
            const msg = form.getAttribute("data-confirm") || "Are you sure you want to delete this item?";
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });
});
