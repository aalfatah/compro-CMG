/**
 * Bilingual locale helper (ID / EN) refactored from legacy culture.js.
 */
window.setLocaleCookie = (locale) => {
    document.cookie = `cmg_locale=${locale}; path=/; max-age=31536000; SameSite=Lax`;
};

window.getLocaleCookie = () => {
    const cookies = document.cookie.split("; ");
    for (let i = 0; i < cookies.length; i++) {
        const parts = cookies[i].split("=");
        if (parts[0] === "cmg_locale") {
            return parts[1];
        }
    }
    return "en";
};

window.switchLocale = (locale) => {
    if (locale === "en" || locale === "id") {
        window.setLocaleCookie(locale);
    }
};
