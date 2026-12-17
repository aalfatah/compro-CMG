/**
 * Responsive viewport device detector refactored from legacy detectDevice.js.
 */
window.detectDevice = () => {
    const width = window.innerWidth;
    const userAgent = navigator.userAgent.toLowerCase();

    const isMobile =
        /android|webos|iphone|ipod|blackberry|windows phone|mobile|nokia|bada/i.test(userAgent) ||
        width < 768;
    const isTablet =
        (/ipad|tablet/i.test(userAgent) && width < 1366) ||
        (width > 767 && width < 1024 && !isMobile);

    if (isMobile) return "mobile";
    if (isTablet) return "tablet";
    return "desktop";
};

window.addResizeListener = (callback) => {
    window.addEventListener("resize", () => {
        const detail = { width: window.innerWidth, device: window.detectDevice() };
        window.dispatchEvent(new CustomEvent("cmg:viewport-change", { detail }));
        if (typeof callback === "function") {
            callback(detail);
        }
    });
};
