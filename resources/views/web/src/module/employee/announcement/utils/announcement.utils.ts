import type {
    AnnouncementImportance,
    AnnouncementItem,
    AnnouncementSortOption,
    AnnouncementViewMode,
} from "../types/types.announcement";

export const ANNOUNCEMENT_VIEW_MODE_KEY = "announcement_view_mode";

export const ANNOUNCEMENT_IMPORTANCE_WEIGHT: Record<AnnouncementImportance, number> = {
    Critical: 3,
    High: 2,
    Normal: 1,
};

export function isAnnouncementViewMode(value: string | null): value is AnnouncementViewMode {
    return value === "grid" || value === "list";
}

export function getAnnouncementCategories(announcements: AnnouncementItem[]): string[] {
    return ["All", ...Array.from(new Set(announcements.map((item) => item.category)))];
}

export function getAnnouncementUnreadCount(announcements: AnnouncementItem[]): number {
    return announcements.filter((item) => !item.read).length;
}

export function getCategoryUnreadCount(announcements: AnnouncementItem[], category: string): number {
    if (category === "All") {
        return getAnnouncementUnreadCount(announcements);
    }

    return announcements.filter((item) => item.category === category && !item.read).length;
}

export function filterAndSortAnnouncements(
    announcements: AnnouncementItem[],
    selectedCategory: string,
    searchQuery: string,
    selectedSort: AnnouncementSortOption,
): AnnouncementItem[] {
    let list = [...announcements];

    if (selectedCategory !== "All") {
        list = list.filter((item) => item.category === selectedCategory);
    }

    if (searchQuery.trim()) {
        const query = searchQuery.toLowerCase().trim();
        list = list.filter((item) =>
            item.title.toLowerCase().includes(query) ||
            item.summary.toLowerCase().includes(query) ||
            item.content.toLowerCase().includes(query) ||
            item.author.name.toLowerCase().includes(query) ||
            item.author.role.toLowerCase().includes(query)
        );
    }

    list.sort((a, b) => {
        if (a.pinned && !b.pinned) return -1;
        if (!a.pinned && b.pinned) return 1;

        if (selectedSort === "newest") {
            return new Date(b.published_at).getTime() - new Date(a.published_at).getTime();
        }

        if (selectedSort === "oldest") {
            return new Date(a.published_at).getTime() - new Date(b.published_at).getTime();
        }

        if (selectedSort === "importance") {
            const weightA = ANNOUNCEMENT_IMPORTANCE_WEIGHT[a.importance] || 0;
            const weightB = ANNOUNCEMENT_IMPORTANCE_WEIGHT[b.importance] || 0;
            if (weightA !== weightB) {
                return weightB - weightA;
            }

            return new Date(b.published_at).getTime() - new Date(a.published_at).getTime();
        }

        if (selectedSort === "unread") {
            if (!a.read && b.read) return -1;
            if (a.read && !b.read) return 1;
            return new Date(b.published_at).getTime() - new Date(a.published_at).getTime();
        }

        return 0;
    });

    return list;
}