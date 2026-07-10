import { ref, computed, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProfileApi } from "../api/profile.api";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

export function useProfile() {
  const route = useRoute();
  const router = useRouter();
  const apiRequest = useProfileApi();
  const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

  const isLoading = ref(false);
  // Normalised shape expected by the UI:
  // { employee, leaves: { data: [] }, applications: { data: [] }, documents: { data: [] } }
  const data = ref({});

  const activeTab = ref(route.query.tab || "overview");

  watch(activeTab, (newTab) => {
    router.replace({
      query: {
        ...route.query,
        tab: newTab,
      },
    });
  });

  async function fetchProfile(params = {}) {
    isLoading.value = true;
    try {
      // Backend returns: { user, background, leave, allowance, dependents }
      const res = await apiRequest.getProfile(params);

      // Normalise to UI-friendly shape
      data.value = {
        employee: res.user ?? {},
        leaves: res.leave?.data ? res.leave : { data: res.leave || [] },
        // applications not returned by this endpoint – keep empty until separate endpoint exists
        applications: { data: [] },
        // documents not returned by this endpoint – keep empty until separate endpoint exists
        documents: { data: [] },
        background: res.background ?? {},
        allowance: res.allowance ?? [],
        dependents: res.dependents ?? [],
      };
    } catch (err) {
      console.error(err);
    } finally {
      isLoading.value = false;
    }
  }

  const quickStats = computed(() => {
    const statusMap = { 1: "Active", 2: "Inactive", 3: "Resigned" };
    const statusColorMap = { 1: "emerald", 2: "amber", 3: "red" };
    const statusBgMap = {
      1: "bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30",
      2: "bg-amber-50 dark:bg-amber-900/10 border-amber-100 dark:border-amber-800/30",
      3: "bg-red-50 dark:bg-red-900/10 border-red-100 dark:border-red-800/30",
    };
    const status = data.value.employee?.status || 1;

    return [
      {
        label: "Years of Service",
        value: data.value.employee?.years_of_service || "0",
        suffix: "yrs",
        color: "cyan",
        bgClass: "bg-cyan-50 dark:bg-cyan-900/10 border-cyan-100 dark:border-cyan-800/30",
      },
      {
        label: "Leave Balance",
        value: (data.value.leaves?.data || [])
          .reduce((sum, item) => sum + (Number(item.balance) || 0), 0)
          .toString(),
        suffix: "days",
        color: "emerald",
        bgClass: "bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30",
      },
      {
        label: "Employment Status",
        value: statusMap[status] ?? "Active",
        suffix: "",
        color: statusColorMap[status] ?? "emerald",
        bgClass: statusBgMap[status] ?? statusBgMap[1],
      },
      {
        label: "Account Type",
        value: data.value.employee?.access_type || "—",
        suffix: "",
        color: "violet",
        bgClass: "bg-violet-50 dark:bg-violet-900/10 border-violet-100 dark:border-violet-800/30",
      },
    ];
  });

  onMounted(() => {
    fetchProfile();
  });

  return {
    isLoading,
    data,
    activeTab,
    quickStats,
    fetchProfile,
    getInitials,
    getProfileImage,
    hasCustomProfile,
  };
}
