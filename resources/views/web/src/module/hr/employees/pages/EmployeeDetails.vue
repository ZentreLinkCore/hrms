<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: all 0.3s ease-in-out;
}

.modal-fade-enter-from {
    opacity: 0;
    transform: translateX(20px);
}

.modal-fade-leave-to {
    opacity: 0;
    transform: translateX(-20px);
}

/* Ensure the modal content doesn't jump during resize */
:deep(.relative) {
    transition: all 0.3s ease-in-out;
}
</style>

<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <!-- Loading Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading Profile..." />

        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">

            <!-- Back Navigation -->
            <div class="mb-6">
                <button @click="router.push('/hr/employees')"
                    class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors group">
                    <i class="fa fa-arrow-left w-5 h-5 transition-transform group-hover:-translate-x-1"></i>
                    Back to Employee List
                </button>
            </div>

            <!-- Profile Header Card -->
            <EmployeeDetailsProfileHeader 
                :data="data.employee" 
                v-model:active-tab="activeTab"
                @edit="openEditProfileModal"
                @upload-avatar="handleAvatarUpload"
            />

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div v-for="stat in quickStats" :key="stat.label"
                    class="rounded-lg p-3 border transition-all bg-white dark:bg-slate-800"
                    :class="[
                        stat.bgClass,
                        stat.editable ? 'cursor-pointer hover:shadow-md' : 'border-slate-100 dark:border-slate-700/50'
                    ]"
                    @click="stat.editable && (stat.label === 'Employee Status' ? openEditStatusModal() : openEditAccountTypeModal())">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-xs font-medium text-slate-600 dark:text-slate-400 uppercase tracking-wide mb-2">{{
                                stat.label }}</p>
                            <div class="flex items-baseline gap-1">
                                <span :class="[
                                    'text-xl font-bold',
                                    stat.color === 'cyan' ? 'text-cyan-600 dark:text-cyan-400' : '',
                                    stat.color === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' : '',
                                    stat.color === 'amber' ? 'text-amber-600 dark:text-amber-400' : '',
                                    stat.color === 'violet' ? 'text-violet-600 dark:text-violet-400' : '',
                                ]">{{ stat.value }}</span>
                                <span v-if="stat.suffix" class="text-xs text-slate-400 dark:text-slate-500">{{ stat.suffix }}</span>
                            </div>
                        </div>
                        <div v-if="stat.editable" class="ml-2 flex-shrink-0 flex flex-col items-center">
                            <i class="fa fa-edit text-xs text-slate-400 dark:text-slate-500"></i>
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
                            :data="data.employee" 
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
                        <Personal :data="data.employee" />
                    </template>

                    <!-- Background Tab -->
                    <template v-if="activeTab === 'background'">
                        <Background :data="data" :is-loading="isLoading" />
                    </template>

                    <!-- Employment Tab -->
                    <template v-if="activeTab === 'employment'">
                        <Employment :data="data.employee" />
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
                    <!-- Account Restriction -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-exclamation-triangle w-4 h-4 text-red-500"></i>
                            Account Restriction
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/30">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/50 flex flex-shrink-0 items-center justify-center">
                                        <i class="fa fa-pause text-lg text-orange-600 dark:text-orange-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Hold Account</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                    :class="restrictionForm.is_hold ? 'bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400' : 'text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800'">
                                    {{ restrictionForm.is_hold ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/30">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/50 flex flex-shrink-0 items-center justify-center">
                                        <i class="fa fa-times-circle text-lg text-red-600 dark:text-red-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Suspend Account</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                    :class="restrictionForm.is_suspended ? 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'">
                                    {{ restrictionForm.is_suspended ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <button @click="openRestrictionModal"
                                class="w-full py-2 flex items-center justify-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                                <i class="fa fa-cog"></i>
                                Manage Restrictions
                            </button>
                        </div>
                    </div>

                    <!-- Data Privacy Consent -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-shield-alt w-4 h-4 text-emerald-500"></i>
                            Data Privacy Consent
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700/50"
                                :class="privacyForm.isprivacy ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30' : 'bg-slate-50 dark:bg-slate-900/50'">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg flex flex-shrink-0 items-center justify-center"
                                        :class="privacyForm.isprivacy ? 'bg-emerald-100 dark:bg-emerald-900/50' : 'bg-slate-200 dark:bg-slate-800'">
                                        <i class="fa text-lg"
                                            :class="privacyForm.isprivacy ? 'fa-shield-check text-emerald-600 dark:text-emerald-400' : 'fa-shield-alt text-slate-500'"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Consent
                                            Status</p>
                                        <p class="text-[10px] text-slate-500 truncate max-w-[120px]">
                                            <template v-if="privacyForm.fileName">
                                                <a :href="`/attachments/${privacyForm.fileName}`" target="_blank"
                                                    class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium underline flex items-center gap-1 cursor-pointer">
                                                    <i class="fa fa-external-link-alt text-[8px]"></i>
                                                    Consent Doc
                                                </a>
                                            </template>
                                            <template v-else>
                                                No document uploaded
                                            </template>
                                        </p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                    :class="privacyForm.isprivacy ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400' : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                                    {{ privacyForm.isprivacy ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <button @click="openPrivacyModal"
                                class="w-full py-2 flex items-center justify-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                                <i class="fa fa-file-alt"></i>
                                Update Consent
                            </button>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-clock w-4 h-4 text-slate-400"></i>
                            Recent Activity
                        </h3>
                        <div class="space-y-4">
                            <div v-for="(activity, index) in activities" :key="index" class="flex items-start gap-3">
                                <div :class="[
                                    'w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0',
                                    activity.type === 'leave' ? 'bg-amber-100 dark:bg-amber-900/30' : '',
                                    activity.type === 'training' ? 'bg-emerald-100 dark:bg-emerald-900/30' : '',
                                    activity.type === 'update' ? 'bg-blue-100 dark:bg-blue-900/30' : '',
                                    activity.type === 'review' ? 'bg-violet-100 dark:bg-violet-900/30' : '',
                                ]">
                                    <i :class="[
                                        'fa',
                                        activity.type === 'leave' ? 'fa-calendar-alt text-amber-600 dark:text-amber-400' : '',
                                        activity.type === 'training' ? 'fa-check-circle text-emerald-600 dark:text-emerald-400' : '',
                                        activity.type === 'update' ? 'fa-pencil-alt text-blue-600 dark:text-blue-400' : '',
                                        activity.type === 'review' ? 'fa-chart-bar text-violet-600 dark:text-violet-400' : '',
                                    ]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ activity.action }}</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500">{{ activity.date }}</p>
                                </div>
                                <span v-if="activity.status === 'pending'"
                                    class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                                    Pending
                                </span>
                            </div>

                            <!-- Empty State -->
                            <div v-if="activities.length === 0" class="py-12 flex flex-col items-center justify-center text-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-700/50 flex items-center justify-center mb-3">
                                    <i class="fa fa-clock text-slate-300 dark:text-slate-600 text-xl"></i>
                                </div>
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">No recent activity</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Modal -->
            <ProfileDetails v-model:show="isEditProfileModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />

            <!-- Edit Employee Status Modal -->
            <EmployeeStatusModal v-model:show="isEditStatusModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />

            <!-- Edit Account Type Modal -->
            <AccountTypeModal v-model:show="isEditAccountTypeModalVisible" :data="data" @success="fetchEmployeeDetails({ empid: route.query.empid })" />

            <AccountRestriction 
                v-model:show="isRestrictionModalVisible" 
                :restriction-data="restrictionForm"
                :employee-id="data.employee?.id"
                @success="(updated) => restrictionForm = updated" 
            />

            <DataPrivacyConcent 
                v-model:show="isPrivacyModalVisible" 
                :privacy-data="privacyForm"
                :employee-id="data.employee?.id"
                @success="(updated) => privacyForm = updated" 
            />

        </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRoute, useRouter } from "vue-router";
import { useEmployeesApi } from '../api/employees.api';
import { useEmployeesDetails } from "../composables/useEmployeesDetails";
import LoadingState from "@/src/components/LoadingState.vue";
import Swal from 'sweetalert2';

// components
import Overview from "../components/employee_details/tabs/Overview.vue";
import Personal from "../components/employee_details/tabs/Personal.vue";
import Employment from "../components/employee_details/tabs/Employment.vue";
import Compensation from "../components/employee_details/tabs/Compensation.vue";
import Leaves from "../components/employee_details/tabs/Leaves.vue";
import Background from "../components/employee_details/tabs/Background.vue";
import Documents from "../components/employee_details/tabs/Documents.vue";
import ProfileDetails from "../components/employee_details/modals/ProfileDetailsModal.vue";
import AccountRestriction from "../components/employee_details/modals/AccountRestrictionModal.vue";
import DataPrivacyConcent from "../components/employee_details/modals/DataPrivacyConcentModal.vue";
import EmployeeDetailsProfileHeader from "../components/employee_details/EmployeeDetailsProfileHeader.vue";
import EmployeeStatusModal from "../components/employee_details/modals/EmployeeStatusModal.vue";
import AccountTypeModal from "../components/employee_details/modals/AccountTypeModal.vue";   

const props = defineProps({
    employee: {
        type: Object,
        default: () => ({})
    }
})

const route = useRoute();
const router = useRouter();
const apiRequest = useEmployeesApi();
const { isProcessing, handleUpdateProfileImage } = useEmployeesDetails();

const data = ref({});

// Edit Profile Modal Logic
const isEditProfileModalVisible = ref(false);
const openEditProfileModal = () => {
    isEditProfileModalVisible.value = true;
};

// Edit Employee Status Modal Logic
const isEditStatusModalVisible = ref(false);
const openEditStatusModal = () => {
    isEditStatusModalVisible.value = true;
};

// Edit Account Type Modal Logic
const isEditAccountTypeModalVisible = ref(false);
const openEditAccountTypeModal = () => {
    isEditAccountTypeModalVisible.value = true;
};

const handleAvatarUpload = async (file) => {
    const res = await handleUpdateProfileImage(file, data.value.employee.empid);
    if (res) {
        await fetchEmployeeDetails({ empid: route.query.empid });
        // Force the browser to re-render the image by adding a cache-buster
        if (data.value.employee && data.value.employee.profile) {
            data.value.employee.profile = data.value.employee.profile + '?t=' + new Date().getTime();
        }
    }
};



const restrictionForm = ref({
    is_hold: false,
    is_suspended: false,
});
const isRestrictionModalVisible = ref(false);

const openRestrictionModal = () => {
    isRestrictionModalVisible.value = true;
};

const privacyForm = ref({
    isprivacy: false,
    fileName: null
});
const isPrivacyModalVisible = ref(false);

const openPrivacyModal = () => {
    isPrivacyModalVisible.value = true;
};

const isLoading = ref(false);
const isApplicationsLoading = ref(false);
const activeTab = ref(route.query.tab || 'overview');

// Sync tab with URL
import { watch } from 'vue';
watch(activeTab, (newTab) => {
    router.replace({
        query: {
            ...route.query,
            tab: newTab
        }
    });
});


const fetchEmployeeDetails = async (params = {}) => {
    const isFilter = 'idperiod' in params || 'prev' in params || 'next' in params;
    if (isFilter) {
        isApplicationsLoading.value = true;
    } else {
        isLoading.value = true;
    }
    
    try {
        const res = await apiRequest.getEmployeeDetails(params);
        data.value = res;
        data.value.addr_flag = data.value.employee.addr_flag === 1 ? true : false;

        // Sync restrictions and privacy forms with employee data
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

// Quick stats
const quickStats = computed(() => {
    const statusMap = {
        1: 'Active',
        2: 'Inactive',
        3: 'Resigned'
    };
    const statusColorMap = {
        1: 'emerald',
        2: 'amber',
        3: 'red'
    };
    const statusBgMap = {
        1: 'bg-emerald-50 dark:bg-emerald-900/10',
        2: 'bg-amber-50 dark:bg-amber-900/10',
        3: 'bg-red-50 dark:bg-red-900/10'
    };
    
    const status = data.value.employee?.status || 1;
    
    return [
        { 
            label: 'Years of Service', 
            value: data.value.employee?.years_of_service || '0', 
            suffix: 'yrs', 
            color: 'cyan',
            bgClass: 'bg-cyan-50 dark:bg-cyan-900/10 border border-slate-100 dark:border-slate-700/50',
            editable: false
        },
        { 
            label: 'Leave Balance', 
            value: (data.value.leaves?.data || []).reduce((sum, item) => sum + (Number(item.balance) || 0), 0).toString(), 
            suffix: 'days', 
            color: 'emerald',
            bgClass: 'bg-emerald-50 dark:bg-emerald-900/10 border border-slate-100 dark:border-slate-700/50',
            editable: false
        },
        { 
            label: 'Employee Status', 
            value: statusMap[status], 
            suffix: '', 
            color: statusColorMap[status],
            bgClass: statusBgMap[status] + ' border border-slate-100 dark:border-slate-700/50',
            editable: true
        },
        { 
            label: 'Account Type', 
            value: data.value.employee?.access_type || 'Not set', 
            suffix: '', 
            color: 'violet',
            bgClass: 'bg-violet-50 dark:bg-violet-900/10 border border-slate-100 dark:border-slate-700/50',
            editable: true
        }
    ];
})

// Recent activities
const activities = [
    { type: 'update', action: 'Department transfer confirmed', date: 'Oct 24, 2025' },
    { type: 'leave', action: 'Annual Sick Leave requested', date: 'Oct 20, 2025', status: 'pending' },
    { type: 'review', action: 'Quarterly review conducted', date: 'Oct 15, 2025' },
    { type: 'training', action: 'Security Awareness completed', date: 'Oct 10, 2025' }
];

onMounted(async () => {
    fetchEmployeeDetails({ empid: route.query.empid });
});
</script>