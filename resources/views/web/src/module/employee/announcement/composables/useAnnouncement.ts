import { ref, computed, watch, onMounted } from "vue";
import { useAnnouncementApi } from "../api/announcement.api";

export function useAnnouncement() {
  const api = useAnnouncementApi();

  const announcements = ref([]);
  const isLoading = ref(false);
  const searchQuery = ref("");
  const selectedCategory = ref("All");
  const selectedSort = ref("newest");
  const viewMode = ref("grid");
  const isModalOpen = ref(false);
  const selectedAnnouncement = ref(null);

  // Initialize view mode from localStorage
  const initViewMode = () => {
    const savedMode = localStorage.getItem("announcement_view_mode");
    if (savedMode && (savedMode === "grid" || savedMode === "list")) {
      viewMode.value = savedMode;
    }
  };

  // Toggle view mode
  const toggleViewMode = () => {
    viewMode.value = viewMode.value === "grid" ? "list" : "grid";
    localStorage.setItem("announcement_view_mode", viewMode.value);
  };

  // Fetch announcements
  const fetchAnnouncements = async () => {
    isLoading.value = true;
    try {
      const res = await api.getAnnouncements();
      announcements.value = res.data || [];
    } catch (error) {
      console.error("Failed to fetch announcements:", error);
    } finally {
      isLoading.value = false;
    }
  };

  // Mark single announcement as read
  const markAsRead = async (id) => {
    const announcement = announcements.value.find(item => item.id === id);
    if (announcement && !announcement.read) {
      // Opt-in UI responsiveness: update local state first
      announcement.read = true;
      try {
        await api.markAsRead(id);
      } catch (error) {
        console.error(`Failed to mark announcement ${id} as read:`, error);
        announcement.read = false; // rollback on failure
      }
    }
  };

  // Mark all announcements as read
  const markAllAsRead = async () => {
    const unreadItems = announcements.value.filter(item => !item.read);
    if (unreadItems.length === 0) return;

    // Temporarily save previous read states in case of API failure
    const previousStates = announcements.value.map(item => ({ id: item.id, read: item.read }));
    
    // Opt-in UI responsiveness
    announcements.value.forEach(item => {
      item.read = true;
    });

    try {
      await api.markAllAsRead();
    } catch (error) {
      console.error("Failed to mark all announcements as read:", error);
      // rollback
      announcements.value.forEach(item => {
        const prevState = previousStates.find(p => p.id === item.id);
        if (prevState) item.read = prevState.read;
      });
    }
  };

  // Open details modal
  const openDetails = (announcement) => {
    selectedAnnouncement.value = announcement;
    isModalOpen.value = true;
    // Mark as read immediately when viewed
    if (!announcement.read) {
      markAsRead(announcement.id);
    }
  };

  // Close details modal
  const closeDetails = () => {
    isModalOpen.value = null;
    isModalOpen.value = false;
  };

  // Categories computed list
  const categories = computed(() => {
    const set = new Set(announcements.value.map(item => item.category));
    return ["All", ...Array.from(set)];
  });

  // Category unread counts lookup
  const getCategoryUnreadCount = (category) => {
    if (category === "All") {
      return unreadCount.value;
    }
    return announcements.value.filter(item => item.category === category && !item.read).length;
  };

  // Global unread count
  const unreadCount = computed(() => {
    return announcements.value.filter(item => !item.read).length;
  });

  // Pinned announcements count
  const pinnedCount = computed(() => {
    return announcements.value.filter(item => item.pinned).length;
  });

  // Filtered & sorted announcements
  const filteredAnnouncements = computed(() => {
    let list = [...announcements.value];

    // Filter by Category
    if (selectedCategory.value !== "All") {
      list = list.filter(item => item.category === selectedCategory.value);
    }

    // Filter by Search Query (title, content, or author name/role)
    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase().trim();
      list = list.filter(item => {
        return (
          item.title.toLowerCase().includes(q) ||
          item.summary.toLowerCase().includes(q) ||
          item.content.toLowerCase().includes(q) ||
          item.author.name.toLowerCase().includes(q) ||
          item.author.role.toLowerCase().includes(q)
        );
      });
    }

    // Apply Sorting
    list.sort((a, b) => {
      // Always put pinned announcements at the top regardless of search/category, unless sorting overrides it
      // Let's implement sticky pinned: within sorting, pinned items stay on top
      if (a.pinned && !b.pinned) return -1;
      if (!a.pinned && b.pinned) return 1;

      if (selectedSort.value === "newest") {
        return new Date(b.published_at) - new Date(a.published_at);
      } else if (selectedSort.value === "oldest") {
        return new Date(a.published_at) - new Date(b.published_at);
      } else if (selectedSort.value === "importance") {
        const weight = { Critical: 3, High: 2, Normal: 1 };
        const wA = weight[a.importance] || 0;
        const wB = weight[b.importance] || 0;
        if (wA !== wB) return wB - wA;
        return new Date(b.published_at) - new Date(a.published_at); // fallback to newest
      } else if (selectedSort.value === "unread") {
        if (!a.read && b.read) return -1;
        if (a.read && !b.read) return 1;
        return new Date(b.published_at) - new Date(a.published_at); // fallback to newest
      }
      return 0;
    });

    return list;
  });

  onMounted(() => {
    initViewMode();
    fetchAnnouncements();
  });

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
    toggleViewMode,
    fetchAnnouncements,
    markAsRead,
    markAllAsRead,
    openDetails,
    closeDetails,
    getCategoryUnreadCount
  };
}
