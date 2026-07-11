import type { LeaveMasterItem, LeaveMasterFilters } from '../types/types.leave_master';
// State management composable for the Leave Master (Policies) module
import { ref, reactive, computed, onMounted, watch, onUnmounted } from "vue";
import { useLeaveMasterApi } from '../api/leave_master.api';
import { useToast } from "vue-toastification";
import { debounce } from "@/src/utils/debounce";

export function useLeaveMaster() {
  const api = useLeaveMasterApi();
  const toast = useToast();

  // Core loading states
  const isLoading = ref<boolean>(false);

  // Filters parameters
  const searchQuery = ref("");
  const selectedPaidFilter = ref("All");
  const selectedStatusFilter = ref("All");

  // Loaded data lists
  const policiesList = ref<LeaveMasterItem[]>([]);
  const stats = ref({
    total: 0,
    active: 0,
    paid: 0,
    unpaid: 0,
    averageCredits: 0
  });

  // Modal dialog states
  const isPolicyModalOpen = ref<boolean>(false);
  const selectedPolicy = ref<LeaveMasterItem | null>(null); // Contains policy record if editing

  const policyForm = reactive<Record<string, any>>({ code: "",
    name: "",
    credits: 15.0,
    accrual: "Lump Sum", // 'Lump Sum' or 'Monthly'
    paid: true,
    eligibility: "All", // 'All', 'Male', 'Female'
    attachment_threshold: 0,
    description: ""
  });

  // Debounced search trigger to prevent excessive queries
  const debouncedFetchPolicies = debounce(async () => {
    await fetchPolicies();
  }, 300);

  // Watchers to trigger reload on filter updates
  watch(
    [selectedPaidFilter, selectedStatusFilter],
    () => {
      fetchPolicies();
      fetchStats();
    }
  );

  watch(searchQuery, () => {
    debouncedFetchPolicies();
  });

  // Fetch functions
  async function fetchPolicies() {
    isLoading.value = true;
    try {
      const res = await api.getPolicies({
        search: searchQuery.value,
        paid: selectedPaidFilter.value,
        status: selectedStatusFilter.value
      });
      if (res.success) {
        policiesList.value = res.data;
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to load leave policy listings.");
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchStats() {
    try {
      const res = await api.getStatistics();
      if (res.success) {
        stats.value = res.data;
      }
    } catch (err) {
      console.error(err);
    }
  }

  // Dialog triggers
  function openAddModal() {
    selectedPolicy.value = null;
    policyForm.code = "";
    policyForm.name = "";
    policyForm.credits = 15.0;
    policyForm.accrual = "Lump Sum";
    policyForm.paid = true;
    policyForm.eligibility = "All";
    policyForm.attachment_threshold = 0;
    policyForm.description = "";
    isPolicyModalOpen.value = true;
  }

  function openEditModal(policy: LeaveMasterItem | null) {
    if (!policy) return;
    selectedPolicy.value = policy;
    policyForm.code = policy.code;
    policyForm.name = policy.name;
    policyForm.credits = policy.credits;
    policyForm.accrual = policy.accrual;
    policyForm.paid = policy.paid;
    policyForm.eligibility = policy.eligibility;
    policyForm.attachment_threshold = policy.attachment_threshold;
    policyForm.description = policy.description || "";
    isPolicyModalOpen.value = true;
  }

  async function submitPolicy() {
    if (!policyForm.code.trim()) {
      toast.warning("Please specify the leave policy code.");
      return;
    }
    if (!policyForm.name.trim()) {
      toast.warning("Please specify the leave policy name.");
      return;
    }

    isLoading.value = true;
    try {
      if (selectedPolicy.value) {
        // Edit Action
        const res = await api.updatePolicy(selectedPolicy.value.id, { ...policyForm });
        if (res.success) {
          toast.success(`Successfully updated leave policy: ${policyForm.code}`);
          isPolicyModalOpen.value = false;
          await fetchPolicies();
          await fetchStats();
        } else {
          toast.error(res.message);
        }
      } else {
        // Create Action
        const res = await api.createPolicy({ ...policyForm });
        if (res.success) {
          toast.success(`Successfully registered leave policy: ${policyForm.code}`);
          isPolicyModalOpen.value = false;
          await fetchPolicies();
          await fetchStats();
        } else {
          toast.error(res.message);
        }
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to submit policy configuration.");
    } finally {
      isLoading.value = false;
    }
  }

  async function deletePolicyRecord(id: number | string) {
    if (!confirm("Are you sure you want to delete this leave policy config? Existing employee records tied to this code may be affected.")) {
      return;
    }

    isLoading.value = true;
    try {
      const res = await api.deletePolicy(id);
      if (res.success) {
        toast.success("Leave policy config successfully removed.");
        await fetchPolicies();
        await fetchStats();
      } else {
        toast.error(res.message);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to delete policy configuration.");
    } finally {
      isLoading.value = false;
    }
  }

  async function togglePolicyActive(id: number | string) {
    isLoading.value = true;
    try {
      const res = await api.togglePolicyStatus(id);
      if (res.success) {
        toast.success(`Successfully updated policy status to ${res.data.status}`);
        await fetchPolicies();
        await fetchStats();
      } else {
        toast.error(res.message);
      }
    } catch (err) {
      console.error(err);
      toast.error("Failed to toggle policy active status.");
    } finally {
      isLoading.value = false;
    }
  }

  function resetFilters() {
    searchQuery.value = "";
    selectedPaidFilter.value = "All";
    selectedStatusFilter.value = "All";
    fetchPolicies();
    fetchStats();
  }

  onMounted(() => {
    fetchPolicies();
    fetchStats();
  });

  onUnmounted(() => {
    debouncedFetchPolicies.cancel();
  });

  return {
    isLoading,
    searchQuery,
    selectedPaidFilter,
    selectedStatusFilter,
    policiesList,
    stats,
    isPolicyModalOpen,
    selectedPolicy,
    policyForm,
    openAddModal,
    openEditModal,
    submitPolicy,
    deletePolicyRecord,
    togglePolicyActive,
    resetFilters,
    fetchPolicies
  };
}
