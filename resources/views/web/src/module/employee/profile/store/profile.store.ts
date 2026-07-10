import { defineStore } from "pinia";
import { computed, ref } from "vue";
import { useProfileApi } from "../api/profile.api";
import type { ProfileDataShape } from "../types/types.profile";
import { buildProfileQuickStats, normalizeProfileResponse } from "../utils/profile.utils";

export const useProfileStore = defineStore("employeeProfile", () => {
    const apiRequest = useProfileApi();

    const isLoading = ref(false);
    const data = ref<ProfileDataShape>({
        employee: {},
        leaves: { data: [] },
        applications: { data: [] },
        documents: { data: [] },
        background: {},
        allowance: [],
        dependents: [],
    });

    async function fetchProfile(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const response = await apiRequest.getProfile(params);
            data.value = normalizeProfileResponse(response);
        } catch (error) {
            console.error(error);
        } finally {
            isLoading.value = false;
        }
    }

    const quickStats = computed(() => buildProfileQuickStats(data.value));

    return {
        isLoading,
        data,
        fetchProfile,
        quickStats,
    };
});