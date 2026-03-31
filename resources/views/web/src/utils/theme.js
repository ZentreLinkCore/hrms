export const getStoredTheme = () => {
    return localStorage.getItem('theme');
};

export const getStoredSidebarStyle = () => {
    return localStorage.getItem('sidebar-style');
}


export const setTheme = (theme) => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);
};

export const setSidebarStyle = (style) => {
    localStorage.setItem('sidebar-style', style);
};