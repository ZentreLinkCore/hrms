export const getStoredTheme = () => {
    return localStorage.getItem('theme');
};

export const getStoredSidebarStyle = () => {
    return localStorage.getItem('sidebar-style');
}


export const setTheme = (theme) => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
};

export const setSidebarStyle = (style) => {
    document.querySelector('.navbar').classList.add('navbar-'+style);
    localStorage.setItem('sidebar-style', style);
};