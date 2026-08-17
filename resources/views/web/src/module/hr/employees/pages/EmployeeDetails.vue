<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <!-- Loading Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading Profile..." />

        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
            <!-- Back Navigation -->
            <div class="mb-6">
                <button
                    type="button"
                    @click="router.push('/hr/employees')"
                    class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors group"
                >
                    <i class="mdi mdi-arrow-left text-base transition-transform group-hover:-translate-x-1"></i>
                    Back to Employee Directory
                </button>
            </div>

            <!-- Profile Header Card -->
            <EmployeeDetailsProfileHeader
                :data="data.employee || {}"
                v-model:active-tab="activeTab"
                @edit="openEditProfileModal"
                @upload-avatar="handleAvatarUpload"
            />

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">
                <div
                    v-for="stat in quickStats"
                    :key="stat.label"
                    class="rounded-2xl p-4 border transition-all bg-white dark:bg-slate-800 border-slate-200/60 dark:border-slate-700 shadow-sm"
                    :class="[
                        stat.editable ? 'cursor-pointer hover:shadow-md hover:border-emerald-500/30' : ''
                    ]"
                    @click="stat.editable && (stat.label === 'Employee Status' ? openEditStatusModal() : openEditAccountTypeModal())"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5 truncate">
                                {{ stat.label }}
                            </p>
                            <div class="flex items-baseline gap-1.5">
                                <span :class="['text-xl font-black', stat.colorClass]">
                                    {{ stat.value }}
                                </span>
                                <span v-if="stat.suffix" class="text-xs text-slate-400 dark:text-slate-500 font-bold">
                                    {{ stat.suffix }}
                                </span>
                            </div>
                        </div>
                        <div v-if="stat.editable" class="ml-2 flex-shrink-0 flex items-center justify-center w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700/50 text-slate-400 hover:text-emerald-600 transition-colors">
                            <i class="mdi mdi-pencil text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Content (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Overview Tab -->
                    <template v-if="activeTab === 'overview'">
                        <Overview
                            :data="data.employee || {}"
                            :applications="data.applications?.data || []"
                            :options="data.options"
                            :cutoff="data.cutoff"
                            :is-loading-applications="isApplicationsLoading"
                            @view-all="activeTab = 'leaves'"
                            @filter-cutoff="(params) => fetchEmployeeDetails({ empid: route.query.empid, ...params })"
                        />
                    </template>

                    <!-- Personal Tab -->
                    <template v-if="activeTab === 'personal'">
                        <Personal :data="data.employee || {}" />
                    </template>

                    <!-- Background Tab -->
                    <template v-if="activeTab === 'background'">
                        <Background :data="data" :is-loading="isLoading" />
                    </template>

                    <!-- Employment Tab -->
                    <template v-if="activeTab === 'employment'">
                        <Employment :data="data.employee || {}" />
                    </template>

                    <!-- Compensation Tab -->
                    <template v-if="activeTab === 'compensation'">
                        <Compensation :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />
                    </template>

                    <!-- Leaves Tab -->
                    <template v-if="activeTab === 'leaves'">
                        <Leaves :data="data" :is-loading="isProcessing" />
                    </template>

                    <!-- Documents Tab -->
                    <template v-if="activeTab === 'documents'">
                        <Documents :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />
                    </template>
                </div>

                <!-- Right Sidebar (1/3) -->
                <div class="space-y-6">
                    <!-- Account Restriction Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="mdi mdi-shield-alert-outline text-base text-rose-500"></i>
                            Account Restrictions
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-pause text-base"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Hold Account</p>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider rounded-lg"
                                    :class="restrictionForm.is_hold ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700'"
                                >
                                    {{ restrictionForm.is_hold ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                                        <i class="mdi mdi-cancel text-base"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Suspend Account</p>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider rounded-lg"
                                    :class="restrictionForm.is_suspended ? 'bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700'"
                                >
                                    {{ restrictionForm.is_suspended ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <button
                                type="button"
                                @click="openRestrictionModal"
                                class="w-full py-2.5 flex items-center justify-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all cursor-pointer"
                            >
                                <i class="mdi mdi-cog-outline text-sm"></i>
                                Manage Restrictions
                            </button>
                        </div>
                    </div>

                    <!-- Data Privacy Consent Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="mdi mdi-shield-check-outline text-base text-emerald-500"></i>
                            Data Privacy Consent
                        </h3>
                        <div class="space-y-3">
                            <div
                                class="flex items-center justify-between p-3 rounded-xl border"
                                :class="privacyForm.isprivacy ? 'bg-emerald-50/50 dark:bg-emerald-900/10 border-emerald-200/60 dark:border-emerald-800/40' : 'bg-slate-50 dark:bg-slate-700/30 border-slate-100 dark:border-slate-700/60'"
                            >
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                                        :class="privacyForm.isprivacy ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-slate-200 dark:bg-slate-700 text-slate-500'"
                                    >
                                        <i class="mdi text-lg" :class="privacyForm.isprivacy ? 'mdi-shield-check' : 'mdi-shield-outline'"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Consent Status</p>
                                        <p class="text-[10px] text-slate-400 truncate max-w-[130px]">
                                            <template v-if="privacyForm.fileName">
                                                <a :href="`/attachments/${privacyForm.fileName}`" target="_blank" class="text-emerald-600 hover:underline font-semibold flex items-center gap-1">
                                                    <i class="mdi mdi-open-in-new text-xs"></i> View Doc
                                                </a>
                                            </template>
                                            <template v-else>No document attached</template>
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider rounded-lg"
                                    :class="privacyForm.isprivacy ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700'"
                                >
                                    {{ privacyForm.isprivacy ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <button
                                type="button"
                                @click="openPrivacyModal"
                                class="w-full py-2.5 flex items-center justify-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all cursor-pointer"
                            >
                                <i class="mdi mdi-file-document-edit-outline text-sm"></i>
                                Update Consent
                            </button>
                        </div>
                    </div>

                    <!-- Recent Activity Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="mdi mdi-clock-outline text-base text-slate-400"></i>
                            Recent Activity
                        </h3>
                        <div class="space-y-3">
                            <div
                                v-for="(activity, index) in activities"
                                :key="index"
                                class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors"
                            >
                                <div
                                    class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 text-sm"
                                    :class="getActivityColor(activity.type)"
                                >
                                    <i :class="['mdi', getActivityIcon(activity.type)]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ activity.action }}</p>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">{{ activity.date }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modals -->
            <ProfileDetails v-model:show="isEditProfileModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />
            <EmployeeStatusModal v-model:show="isEditStatusModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />
            <AccountTypeModal v-model:show="isEditAccountTypeModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />
            <AccountRestriction v-model:show="isRestrictionModalVisible" :restriction-data="restrictionForm" :employee-id="data.employee?.id" @success="(updated) => restrictionForm = updated" />
            <DataPrivacyConcent v-model:show="isPrivacyModalVisible" :privacy-data="privacyForm" :employee-id="data.employee?.id" @success="(updated) => privacyForm = updated" />
        </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useEmployeesApi } from "../api/employees.api";
import { useEmployeesDetails } from "../composables/useEmployeesDetails";

import LoadingState from "@/src/components/LoadingState.vue";
import EmployeeDetailsProfileHeader from "../components/employee_details/EmployeeDetailsProfileHeader.vue";

// Tabs
import Overview from "../components/employee_details/tabs/Overview.vue";
import Personal from "../components/employee_details/tabs/Personal.vue";
import Employment from "../components/employee_details/tabs/Employment.vue";
import Compensation from "../components/employee_details/tabs/Compensation.vue";
import Leaves from "../components/employee_details/tabs/Leaves.vue";
import Background from "../components/employee_details/tabs/Background.vue";
import Documents from "../components/employee_details/tabs/Documents.vue";

// Modals
import ProfileDetails from "../components/employee_details/modals/ProfileDetailsModal.vue";
import AccountRestriction from "../components/employee_details/modals/AccountRestrictionModal.vue";
import DataPrivacyConcent from "../components/employee_details/modals/DataPrivacyConcentModal.vue";
import EmployeeStatusModal from "../components/employee_details/modals/EmployeeStatusModal.vue";
import AccountTypeModal from "../components/employee_details/modals/AccountTypeModal.vue";

const route = useRoute();
const router = useRouter();
const apiRequest = useEmployeesApi();
const { isProcessing, handleUpdateProfileImage } = useEmployeesDetails();

const data = ref({});
const isLoading = ref(false);
const isApplicationsLoading = ref(false);
const activeTab = ref(route.query.tab || "overview");

// Modals state
const isEditProfileModalVisible = ref(false);
const isEditStatusModalVisible = ref(false);
const isEditAccountTypeModalVisible = ref(false);
const isRestrictionModalVisible = ref(false);
const isPrivacyModalVisible = ref(false);

const restrictionForm = ref({
    is_hold: false,
    is_suspended: false,
});

const privacyForm = ref({
    isprivacy: false,
    fileName: null
});

// Sync tab with URL
watch(activeTab, (newTab) => {
    router.replace({
        query: {
            ...route.query,
            tab: newTab
        }
    });
});

const openEditProfileModal = () => {
    isEditProfileModalVisible.value = true;
};

const openEditStatusModal = () => {
    isEditStatusModalVisible.value = true;
};

const openEditAccountTypeModal = () => {
    isEditAccountTypeModalVisible.value = true;
};

const openRestrictionModal = () => {
    isRestrictionModalVisible.value = true;
};

const openPrivacyModal = () => {
    isPrivacyModalVisible.value = true;
};

const handleAvatarUpload = async (file) => {
    const res = await handleUpdateProfileImage(file, data.value.employee?.empid);
    if (res) {
        await fetchEmployeeDetails({ empid: route.query.empid });
        if (data.value.employee && data.value.employee.profile) {
            data.value.employee.profile = data.value.employee.profile + "?t=" + new Date().getTime();
        }
    }
};

const fetchEmployeeDetails = async (params = {}) => {
    const isFilter = "idperiod" in params || "prev" in params || "next" in params;
    if (isFilter) {
        isApplicationsLoading.value = true;
    } else {
        isLoading.value = true;
    }

    try {
        const res = await apiRequest.getEmployeeDetails(params);
        data.value = res;
        data.value.addr_flag = data.value.employee?.addr_flag === 1;

        restrictionForm.value = {
            is_hold: data.value.employee?.is_hold === 1,
            is_suspended: data.value.employee?.is_suspended === 1,
        };
        privacyForm.value = {
            isprivacy: data.value.employee?.isprivacy === 1,
            fileName: data.value.employee?.privacy_filename || null,
        };
    } finally {
        isLoading.value = false;
        isApplicationsLoading.value = false;
    }
};

const quickStats = computed(() => {
    const statusMap = {
        1: "Active",
        2: "Inactive",
        3: "Resigned"
    };
    const status = data.value.employee?.status || 1;

    return [
        {
            label: "Years of Service",
            value: data.value.employee?.years_of_service || "0",
            suffix: "yrs",
            colorClass: "text-emerald-600 dark:text-emerald-400",
            editable: false
        },
        {
            label: "Leave Balance",
            value: (data.value.leaves?.data || []).reduce((sum, item) => sum + (Number(item.balance) || 0), 0).toString(),
            suffix: "days",
            colorClass: "text-teal-600 dark:text-teal-400",
            editable: false
        },
        {
            label: "Employee Status",
            value: statusMap[status] || "Active",
            suffix: "",
            colorClass: status === 1 ? "text-emerald-600 dark:text-emerald-400" : "text-rose-600 dark:text-rose-400",
            editable: true
        },
        {
            label: "Account Type",
            value: data.value.employee?.access_type || "Employee",
            suffix: "",
            colorClass: "text-indigo-600 dark:text-indigo-400",
            editable: true
        }
    ];
});

const activities = [
    { type: "update", action: "Department transfer confirmed", date: "Oct 24, 2025" },
    { type: "leave", action: "Annual Sick Leave requested", date: "Oct 20, 2025" },
    { type: "review", action: "Quarterly review conducted", date: "Oct 15, 2025" },
    { type: "training", action: "Security Awareness completed", date: "Oct 10, 2025" }
];

const getActivityColor = (type) => {
    switch (type) {
        case "leave": return "bg-amber-500/10 text-amber-600 dark:text-amber-400";
        case "training": return "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400";
        case "update": return "bg-blue-500/10 text-blue-600 dark:text-blue-400";
        default: return "bg-indigo-500/10 text-indigo-600 dark:text-indigo-400";
    }
};

const getActivityIcon = (type) => {
    switch (type) {
        case "leave": return "mdi-calendar-check-outline";
        case "training": return "mdi-check-decagram-outline";
        case "update": return "mdi-account-edit-outline";
        default: return "mdi-chart-timeline-variant";
    }
};

onMounted(() => {
    fetchEmployeeDetails({ empid: route.query.empid });
});
</script>