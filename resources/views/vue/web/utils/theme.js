export const getStoredTheme = () => {
    return localStorage.getItem('theme');
};

export const setTheme = (theme) => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
};