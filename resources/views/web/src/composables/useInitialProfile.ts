export function useInitialProfile() {
    const getInitials = (fullname: string): string => {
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

    const getProfileImage = (profile: string | null): string => {
        if (!profile) return '/assets/images/profile/default.webp';
        if (profile.startsWith('http://') || profile.startsWith('https://') || profile.startsWith('/') || profile.startsWith('data:')) {
            return profile;
        }
        return `/assets/images/profile/${profile}`;
    };

    const hasCustomProfile = (profile: string | null): boolean => {
        if (!profile) return false;
        const resolved = profile.toLowerCase();
        return resolved !== 'default.webp' && resolved !== '/assets/images/profile/default.webp';
    };

    return {
        getInitials,
        getProfileImage,
        hasCustomProfile,
    };
}
