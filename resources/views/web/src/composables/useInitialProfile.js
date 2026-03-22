export function useInitialProfile() {
    const getInitials = (fullname) => {
        if (!fullname) return "";
        const names = fullname.split(" ").filter((n) => n.length > 0);
        if (names.length === 0) return "";

        if (names.length === 1) {
            return names[0].charAt(0).toUpperCase();
        }

        const firstInitial = names[0].charAt(0).toUpperCase();
        const lastInitial = names[names.length - 1].charAt(0).toUpperCase();
        return `${firstInitial}${lastInitial}`;
    };

    return {
        getInitials,
    };
}
