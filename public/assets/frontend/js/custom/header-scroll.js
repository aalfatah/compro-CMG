/**
 * Sticky transparent-to-solid header scroll handler & responsive navigation accordion.
 * Refactored from legacy template JS to vanilla DOM/CMS without Blazor interop dependencies.
 */
function handleHeaderScroll(defaultLogo, whiteLogo) {
    const navbar = document.querySelector("header");
    if (!navbar) return;

    const navbarSolid = document.querySelector(".header-solid");
    const navbarWrapper = document.querySelector(".header-wrapper");
    const topbar = document.querySelector("ul.top-bar");
    const logos = document.querySelectorAll("img.logo");
    const ctaButton = document.querySelector(".btn-header-cta");
    let offsetSection =
        document.querySelector("main > section")?.offsetHeight ||
        document.querySelector("main > div")?.offsetHeight ||
        300;
    offsetSection = offsetSection < 300 ? 300 : offsetSection;

    let prevExceedState = false;
    let exceedState = false;
    let exceedStateScrollTop = false;
    let prevIsScrollTopState = true;
    let isScrollTopState = false;
    let lastScrollTop = 0;

    if (navbarSolid) {
        logos.forEach((logo) => {
            if (defaultLogo) logo.src = defaultLogo;
        });
    }

    window.headerScrollListener = () => {
        const scrollTop = window.scrollY;
        exceedState = scrollTop > Math.min(offsetSection - 100, 160);
        exceedStateScrollTop = scrollTop > Math.min(offsetSection - 100, 160);

        if (prevExceedState !== exceedState) {
            const mobileMenuBar = document.querySelector(".mobile-menu-bar");
            toggleExceedState(
                navbar,
                navbarSolid,
                topbar,
                mobileMenuBar,
                navbarWrapper,
                ctaButton,
                logos,
                defaultLogo,
                whiteLogo,
                exceedState
            );
            prevExceedState = exceedState;
        }

        if ((scrollTop < lastScrollTop && scrollTop > 0) || !exceedStateScrollTop) {
            isScrollTopState = true;
        } else {
            isScrollTopState = false;
        }

        if (prevIsScrollTopState !== isScrollTopState && exceedStateScrollTop) {
            toggleStickyHeader(navbar, isScrollTopState);
            toggleTopStickyHeader(navbar, isScrollTopState);
            prevIsScrollTopState = isScrollTopState;
        }

        lastScrollTop = scrollTop;
    };

    window.addEventListener("scroll", window.headerScrollListener, { passive: true });
}

function handleHeaderScrollDispose() {
    if (window.headerScrollListener) {
        window.removeEventListener("scroll", window.headerScrollListener);
    }
}

function toggleExceedState(
    navbar,
    navbarSolid,
    topbar,
    mobileMenuBar,
    navbarWrapper,
    ctaButton,
    logos,
    defaultLogo,
    whiteLogo,
    exceeded
) {
    if (exceeded) {
        navbar.classList?.remove("bg-transparent", "text-white");
        navbar.classList?.add(
            "bg-white",
            "text-grey-900",
            "border-0",
            "border-b",
            "border-solid",
            "border-slate-200",
            "shadow-sm"
        );
        mobileMenuBar?.classList.remove("text-white");
        mobileMenuBar?.classList.add("text-grey-900");
        ctaButton?.classList?.remove("text-white", "border-slate-200");
        ctaButton?.classList?.add("text-navy", "border-navy/30");
        topbar?.classList?.remove("mb-2");
        topbar?.classList?.add("overflow-hidden", "h-0", "mb-0");
        navbarWrapper?.classList?.remove("py-5", "py-6");
        navbarWrapper?.classList?.add("py-3.5");
        if (defaultLogo) {
            logos.forEach((logo) => {
                logo.src = defaultLogo;
            });
        }
    } else {
        navbar?.classList?.add("-translate-y-full");
        navbar?.classList?.remove("translate-y-0");
        setTimeout(() => {
            navbar?.classList?.add("translate-y-0");
            navbar?.classList?.remove("-translate-y-full");
            if (!navbarSolid) {
                navbar.classList?.remove(
                    "bg-white",
                    "text-grey-900",
                    "border-0",
                    "border-b",
                    "border-solid",
                    "border-slate-200",
                    "shadow-sm"
                );
                navbar.classList?.add("bg-transparent", "text-white");
            }
            topbar?.classList?.add("mb-2");
            topbar?.classList?.remove("overflow-hidden", "h-0", "mb-0");
        }, 200);
        toggleStickyHeader(navbar, false);
        if (!navbarSolid) {
            mobileMenuBar?.classList.remove("text-grey-900");
            mobileMenuBar?.classList.add("text-white");
            ctaButton?.classList?.add("text-white", "border-slate-200");
            ctaButton?.classList?.remove("text-navy", "border-navy/30");
            if (whiteLogo) {
                logos.forEach((logo) => {
                    logo.src = whiteLogo;
                });
            }
        }
        navbarWrapper?.classList?.add("py-5");
        navbarWrapper?.classList?.remove("py-3.5");
    }
}

function toggleStickyHeader(navbar, isSticky) {
    if (isSticky) {
        navbar?.classList?.remove("absolute");
        navbar?.classList?.add("fixed");
    } else {
        setTimeout(() => {
            if (window.scrollY < 100) {
                navbar?.classList?.add("absolute");
                navbar?.classList?.remove("fixed");
            }
        }, 200);
    }
}

function toggleTopStickyHeader(navbar, isSticky) {
    if (isSticky) {
        navbar?.classList?.add("translate-y-0");
        navbar?.classList?.remove("-translate-y-full");
    } else {
        navbar?.classList?.add("-translate-y-full");
        navbar?.classList?.remove("translate-y-0");
    }
}

window.toggleHeaderMenu =
    window.toggleHeaderMenu ||
    function (parentId, id, hasChildren) {
        const parent = document.getElementById(`headermenu-${parentId}`);
        const content = document.getElementById(`headermenu-${id}`);
        const icon = document.getElementById(`headermenu-icon-${parentId}`);
        if (!parent || !content || !icon) return;

        const submenu = parent.querySelectorAll(".sub-menu");
        const submenuIcon = parent.querySelectorAll(".sub-menu-icon");
        if (content.style.maxHeight && content.style.maxHeight !== "0px") {
            content.style.maxHeight = "0";
            icon.classList?.add("ti-chevron-down");
            icon.classList?.remove("ti-chevron-up");
        } else {
            submenu.forEach((element) => {
                if (element.id !== `headermenu-${id}`) {
                    element.style.maxHeight = "0";
                } else {
                    content.style.maxHeight = hasChildren
                        ? "max-content"
                        : content.scrollHeight + "px";
                }
            });

            submenuIcon.forEach((element) => {
                if (element.id !== `headermenu-icon-${parentId}`) {
                    element.classList?.add("ti-chevron-down");
                    element.classList?.remove("ti-chevron-up");
                } else {
                    icon.classList?.remove("ti-chevron-down");
                    icon.classList?.add("ti-chevron-up");
                }
            });
        }
    };
