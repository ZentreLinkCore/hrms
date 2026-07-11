export const getStoredTheme = (): string | null => {
    return localStorage.getItem('theme');
};

export const getStoredSidebarStyle = (): string | null => {
    return localStorage.getItem('sidebar-style');
}

export const setTheme = (theme: string): void => {
    document.documentElement.setAttribute('data-bs-theme', theme);
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);
};

export const setSidebarStyle = (style: string): void => {
    localStorage.setItem('sidebar-style', style);
};
