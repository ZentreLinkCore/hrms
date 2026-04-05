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
                <button @click="emit('back')"
                    class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors group">
                    <i class="fa fa-arrow-left w-5 h-5 transition-transform group-hover:-translate-x-1"></i>
                    Back to Employee List
                </button>
            </div>

            <!-- Profile Header Card -->
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden mb-6">
                <!-- Gradient Banner -->
                <div class="h-32 bg-gradient-to-r from-cyan-500 via-cyan-600 to-blue-600 relative">
                    <div
                        class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50">
                    </div>

                    <!-- Action buttons -->
                    <div class="absolute top-4 right-4 flex items-center gap-2">
                        <button
                            class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                            <i class="fa fa-pencil-alt text-lg"></i>
                        </button>
                        <button
                            class="p-2.5 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white transition-colors">
                            <i class="fa fa-ellipsis-v text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="px-6 pb-6">
                    <div class="flex flex-col lg:flex-row lg:items-end gap-6 -mt-16 relative">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            <div
                                :class="['w-32 h-32 rounded-2xl bg-gradient-to-br flex items-center justify-center text-white text-4xl font-bold ring-4 ring-white dark:ring-slate-800 shadow-xl', getAvatarColor(data.employee?.fname + ' ' + data.employee?.lname)]">
                                {{ getInitials(data.employee?.fullname) }}
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="flex-1 pt-4 lg:pt-0 lg:pb-2">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-1">
                                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{
                                            data.employee?.fullname }}
                                        </h1>
                                        <span
                                            :class="['inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold', getStatusConfig(data.employee?.status_str).light, getStatusConfig(data.employee?.status_str).border]">
                                            <span
                                                :class="['w-2 h-2 rounded-full', getStatusConfig(data.employee?.status_str).bg]"></span>
                                            <span :class="getStatusConfig(data.employee?.status_str).text">{{
                                                data.employee?.status_str
                                                }}</span>
                                        </span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 font-medium">{{ data.employee?.position
                                        }}
                                    </p>
                                    <div
                                        class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-sm text-slate-500 dark:text-slate-400">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa fa-building w-4 h-4"></i>
                                            {{ data.employee?.unit }}
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa fa-map-marker-alt w-4 h-4"></i>
                                            {{ data.employee?.address }}
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa fa-id-badge w-4 h-4"></i>
                                            {{ data.employee?.empid }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Quick Actions -->
                                <div class="flex items-center gap-2">
                                    <button
                                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors">
                                        <i class="fa fa-envelope w-4 h-4"></i>
                                        Message
                                    </button>
                                    <button @click="openEditProfileModal"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                                        <i class="fa fa-pencil-alt w-4 h-4"></i>
                                        Edit Profile
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Navigation -->
                    <div class="mt-6 border-t border-slate-200 dark:border-slate-700 pt-4">
                        <nav class="flex gap-1 overflow-x-auto pb-1 -mb-px">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-xl whitespace-nowrap transition-all',
                                activeTab === tab.id
                                    ? 'bg-cyan-50 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400'
                                    : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50'
                            ]">
                                <i :class="['fa', tab.icon, 'w-4 h-4']"></i>
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div v-for="stat in quickStats" :key="stat.label"
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">{{
                        stat.label }}</p>
                    <div class="flex items-baseline gap-1">
                        <span :class="[
                            'text-2xl font-bold',
                            stat.color === 'cyan' ? 'text-cyan-600 dark:text-cyan-400' : '',
                            stat.color === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' : '',
                            stat.color === 'amber' ? 'text-amber-600 dark:text-amber-400' : '',
                            stat.color === 'violet' ? 'text-violet-600 dark:text-violet-400' : '',
                        ]">{{ stat.value }}</span>
                        <span class="text-sm text-slate-400 dark:text-slate-500">{{ stat.suffix }}</span>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Content (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Overview Tab -->
                    <template v-if="activeTab === 'overview'">
                        <Overview :data="data.employee" />
                    </template>

                    <!-- Personal Tab -->
                    <template v-if="activeTab === 'personal'">
                        <Personal :data="data.employee" />
                    </template>

                    <!-- Background Tab -->
                    <template v-if="activeTab === 'background'">
                        <Background :data="data" />
                    </template>

                    <!-- Employment Tab -->
                    <template v-if="activeTab === 'employment'">
                        <Employment :data="data.employee" />
                    </template>

                    <!-- Compensation Tab -->
                    <template v-if="activeTab === 'compensation'">
                        <Compensation :data="data.employee" />
                    </template>
                    <!-- Leaves Tab -->
                    <template v-if="activeTab === 'leaves'">
                        <Leaves :data="data" :is-loading="isProcessing" />
                    </template>

                    <!-- Documents Tab -->
                    <template v-if="activeTab === 'documents'">
                        <Documents :data="data" />
                    </template>
                </div>

                <!-- Right Sidebar (1/3) -->
                <div class="space-y-6">
                    <!-- Account Restriction -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-exclamation-triangle w-4 h-4 text-red-500"></i>
                            Account Restriction
                        </h3>
                        <div class="space-y-4">
                            <div
                                class="flex items-center justify-between p-3 rounded-xl bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/30">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/50 flex flex-shrink-0 items-center justify-center">
                                        <i class="fa fa-pause text-lg text-orange-600 dark:text-orange-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Hold Account
                                        </p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                    :class="restrictionForm.is_hold ? 'bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400' : 'text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800'">
                                    {{ restrictionForm.is_hold ? 'Yes' : 'No' }}
                                </span>
                            </div>

                            <div
                                class="flex items-center justify-between p-3 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/30">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/50 flex flex-shrink-0 items-center justify-center">
                                        <i class="fa fa-times-circle text-lg text-red-600 dark:text-red-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Suspend
                                            Account</p>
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
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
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
                                        <p class="text-[10px] text-slate-500 truncate max-w-[120px]">{{
                                            privacyForm.fileName || 'No document uploaded' }}</p>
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
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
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

            <ProfileDetails v-model:show="isEditProfileModalVisible" :data="data"
                @success="fetchEmployeeDetails({ empid: route.query.empid })" />

            <AccountRestriction v-model:show="isRestrictionModalVisible" :restriction-data="restrictionForm"
                @success="(updated) => restrictionForm = updated" />

            <DataPrivacyConcent v-model:show="isPrivacyModalVisible" :privacy-data="privacyForm"
                @success="(updated) => privacyForm = updated" />

        </div>
    </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRoute } from "vue-router";
import { useApiRequest } from "../script/useApiRequest";
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import { useEmployeesDetails } from "../script/useEmployeesDetails";
import LoadingState from "@/src/components/LoadingState.vue";
import { format } from 'date-fns';

// components
import Overview from "../components/employee_details/tabs/Overview.vue";
import Personal from "../components/employee_details/tabs/Personal.vue";
import Employment from "../components/employee_details/tabs/Employment.vue";
import Compensation from "../components/employee_details/tabs/Compensation.vue";
import Leaves from "../components/employee_details/tabs/Leaves.vue";
import Background from "../components/employee_details/tabs/Background.vue";
import Documents from "../components/employee_details/tabs/Documents.vue";
import ProfileDetails from "../components/employee_details/modals/ProfileDetails.vue";
import AccountRestriction from "../components/employee_details/modals/AccountRestriction.vue";
import DataPrivacyConcent from "../components/employee_details/modals/DataPrivacyConcent.vue";

const props = defineProps({
    employee: {
        type: Object,
        default: () => ({})
    }
})

const emit = defineEmits(['back'])

const route = useRoute();
const apiRequest = useApiRequest();
const { getInitials } = useInitialProfile();
const { isProcessing } = useEmployeesDetails();

const data = ref({});

// Edit Profile Modal Logic
const isEditProfileModalVisible = ref(false);
const openEditProfileModal = () => {
    isEditProfileModalVisible.value = true;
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
const activeTab = ref('overview');

const getAvatarColor = (name) => {
    const colors = [
        'from-cyan-500 to-blue-600',
        'from-emerald-500 to-teal-600',
        'from-violet-500 to-purple-600',
        'from-rose-500 to-pink-600',
        'from-amber-500 to-orange-600',
    ]
    const index = name?.charCodeAt(0) % colors.length || 0
    return colors[index]
}

const getStatusConfig = (status) => {
    const configs = {
        'Active': { bg: 'bg-emerald-500', text: 'text-emerald-600', light: 'bg-emerald-50 dark:bg-emerald-900/30', border: 'border-emerald-200 dark:border-emerald-800' },
        'On Leave': { bg: 'bg-amber-500', text: 'text-amber-600', light: 'bg-amber-50 dark:bg-amber-900/30', border: 'border-amber-200 dark:border-amber-800' },
        'Remote': { bg: 'bg-sky-500', text: 'text-sky-600', light: 'bg-sky-50 dark:bg-sky-900/30', border: 'border-sky-200 dark:border-sky-800' },
        'Inactive': { bg: 'bg-slate-400', text: 'text-slate-500', light: 'bg-slate-100 dark:bg-slate-800', border: 'border-slate-200 dark:border-slate-700' },
    }
    return configs[status] || configs['Active']
}

const fetchEmployeeDetails = async (params = {}) => {
    isLoading.value = true;
    await apiRequest.getEmployeeDetails(params).then((res) => {
        data.value = res;
        data.value.addr_flag = data.value.employee.addr_flag === 1 ? true : false;
        isLoading.value = false;
    })
};

// Tab configuration
const tabs = [
    { id: 'overview', label: 'Overview', icon: 'fa-home' },
    { id: 'personal', label: 'Personal', icon: 'fa-user' },
    { id: 'employment', label: 'Employment', icon: 'fa-briefcase' },
    { id: 'compensation', label: 'Compensation', icon: 'fa-money-bill-wave' },
    { id: 'leaves', label: 'Leaves', icon: 'fa-calendar-alt' },
    { id: 'documents', label: 'Documents', icon: 'fa-file-alt' },
    { id: 'background', label: 'Background', icon: 'fa-graduation-cap' },
]

// Quick stats
const quickStats = computed(() => [
    { label: 'Years of Service', value: data.value.employee?.years_of_service, suffix: 'yrs', color: 'cyan' },
    { label: 'Leave Balance', value: '15', suffix: 'days', color: 'emerald' },
    { label: 'Performance', value: '4.8', suffix: '/5', color: 'amber' },
    { label: 'Projects', value: '12', suffix: 'done', color: 'violet' },
])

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