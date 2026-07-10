import { defineStore } from "pinia";
import { computed, ref } from "vue";
import { useAnnouncementApi } from "../api/announcement.api";
import type {
    AnnouncementItem,
    AnnouncementSortOption,
    AnnouncementViewMode,
} from "../types/types.announcement";
import {
    ANNOUNCEMENT_VIEW_MODE_KEY,
    filterAndSortAnnouncements,
    getAnnouncementCategories,
    getAnnouncementUnreadCount,
    getCategoryUnreadCount,
    isAnnouncementViewMode,
} from "../utils/announcement.utils";

export const useAnnouncementStore = defineStore("employeeAnnouncement", () => {
    const api = useAnnouncementApi();

    const announcements = ref<AnnouncementItem[]>([]);
    const isLoading = ref(false);
    const searchQuery = ref("");
    const selectedCategory = ref("All");
    const selectedSort = ref<AnnouncementSortOption>("newest");
    const viewMode = ref<AnnouncementViewMode>("grid");
    const isModalOpen = ref(false);
    const selectedAnnouncement = ref<AnnouncementItem | null>(null);

    const categories = computed(() => getAnnouncementCategories(announcements.value));
    const unreadCount = computed(() => getAnnouncementUnreadCount(announcements.value));
    const pinnedCount = computed(() => announcements.value.filter((item) => item.pinned).length);
    const filteredAnnouncements = computed(() =>
        filterAndSortAnnouncements(
            announcements.value,
            selectedCategory.value,
            searchQuery.value,
            selectedSort.value,
        ),
    );

    function initViewMode() {
        const savedMode = localStorage.getItem(ANNOUNCEMENT_VIEW_MODE_KEY);
        if (isAnnouncementViewMode(savedMode)) {
            viewMode.value = savedMode;
        }
    }

    function toggleViewMode() {
        viewMode.value = viewMode.value === "grid" ? "list" : "grid";
        localStorage.setItem(ANNOUNCEMENT_VIEW_MODE_KEY, viewMode.value);
    }

    async function fetchAnnouncements() {
        isLoading.value = true;
        try {
            const response = await api.getAnnouncements();
            announcements.value = response.data || [];
        } catch (error) {
            console.error("Failed to fetch announcements:", error);
        } finally {
            isLoading.value = false;
        }
    }

    async function markAsRead(id: string) {
        const announcement = announcements.value.find((item) => item.id === id);
        if (!announcement || announcement.read) {
            return;
        }

        announcement.read = true;
        try {
            await api.markAsRead(id);
        } catch (error) {
            console.error(`Failed to mark announcement ${id} as read:`, error);
            announcement.read = false;
        }
    }

    async function markAllAsRead() {
        const unreadItems = announcements.value.filter((item) => !item.read);
        if (unreadItems.length === 0) {
            return;
        }

        const previousStates = announcements.value.map((item) => ({ id: item.id, read: item.read }));
        announcements.value.forEach((item) => {
            item.read = true;
        });

        try {
            await api.markAllAsRead();
        } catch (error) {
            console.error("Failed to mark all announcements as read:", error);
            announcements.value.forEach((item) => {
                const previousState = previousStates.find((entry) => entry.id === item.id);
                if (previousState) {
                    item.read = previousState.read;
                }
            });
        }
    }

    function openDetails(announcement: AnnouncementItem) {
        selectedAnnouncement.value = announcement;
        isModalOpen.value = true;

        if (!announcement.read) {
            void markAsRead(announcement.id);
        }
    }

    function closeDetails() {
        selectedAnnouncement.value = null;
        isModalOpen.value = false;
    }

    function getUnreadCountForCategory(category: string) {
        return getCategoryUnreadCount(announcements.value, category);
    }

    return {
        announcements,
        isLoading,
        searchQuery,
        selectedCategory,
        selectedSort,
        viewMode,
        isModalOpen,
        selectedAnnouncement,
        categories,
        unreadCount,
        pinnedCount,
        filteredAnnouncements,
        initViewMode,
        toggleViewMode,
        fetchAnnouncements,
        markAsRead,
        markAllAsRead,
        openDetails,
        closeDetails,
        getUnreadCountForCategory,
    };
});