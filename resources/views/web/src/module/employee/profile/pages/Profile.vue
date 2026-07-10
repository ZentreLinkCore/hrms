<template>
    <div class="flex-1 flex flex-col relative h-full min-h-0">
        <!-- Loading Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading Profile..." />

        <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">

            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                    <span class="font-medium">Employee</span>
                    <i class="fa fa-chevron-right text-xs"></i>
                    <span class="font-semibold text-slate-900 dark:text-white">My Profile</span>
                </nav>
            </div>

            <!-- Profile Header -->
            <ProfileHeader
                :data="data.employee"
                v-model:active-tab="activeTab"
                @edit="isEditProfileVisible = true"
                @upload-avatar="handleAvatarUpload"
            />

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div v-for="stat in quickStats" :key="stat.label"
                    class="rounded-xl p-4 border transition-all bg-white dark:bg-slate-800"
                    :class="stat.bgClass">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-2">{{ stat.label }}</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-bold"
                            :class="{
                                'text-cyan-600 dark:text-cyan-400': stat.color === 'cyan',
                                'text-emerald-600 dark:text-emerald-400': stat.color === 'emerald',
                                'text-amber-600 dark:text-amber-400': stat.color === 'amber',
                                'text-red-600 dark:text-red-400': stat.color === 'red',
                                'text-violet-600 dark:text-violet-400': stat.color === 'violet',
                            }">{{ stat.value }}</span>
                        <span v-if="stat.suffix" class="text-xs text-slate-400 dark:text-slate-500">{{ stat.suffix }}</span>
                    </div>
                </div>
            </div>

            <!-- Main Content + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Content (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <template v-if="activeTab === 'overview'">
                        <OverviewTab
                            :data="data.employee"
                            :applications="data.applications?.data || []"
                            @view-all="activeTab = 'leaves'"
                        />
                    </template>

                    <template v-if="activeTab === 'personal'">
                        <PersonalTab :data="data.employee" />
                    </template>

                    <template v-if="activeTab === 'employment'">
                        <EmploymentTab :data="data.employee" />
                    </template>

                    <template v-if="activeTab === 'leaves'">
                        <LeavesTab :leaves="data.leaves?.data || []" />
                    </template>

                    <template v-if="activeTab === 'documents'">
                        <DocumentsTab :documents="data.documents?.data || []" />
                    </template>
                </div>

                <!-- Right Sidebar (1/3) -->
                <div class="space-y-6">

                    <!-- Data Privacy Consent -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-shield-alt w-4 h-4 text-emerald-500"></i>
                            Data Privacy Consent
                        </h3>
                        <div class="flex items-center justify-between p-3 rounded-xl border"
                            :class="privacyConsent
                                ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800/30'
                                : 'bg-slate-50 dark:bg-slate-900/30 border-slate-100 dark:border-slate-700'">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg flex flex-shrink-0 items-center justify-center"
                                    :class="privacyConsent ? 'bg-emerald-100 dark:bg-emerald-900/50' : 'bg-slate-200 dark:bg-slate-800'">
                                    <i class="fa text-lg"
                                        :class="privacyConsent ? 'fa-shield-check text-emerald-600 dark:text-emerald-400' : 'fa-shield-alt text-slate-500'"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Consent Status</p>
                                    <p class="text-[10px] text-slate-500">{{ privacyConsent ? 'Consent given' : 'Not yet consented' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md"
                                :class="privacyConsent
                                    ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400'
                                    : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                                {{ privacyConsent ? 'Yes' : 'No' }}
                            </span>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-clock w-4 h-4 text-slate-400"></i>
                            Recent Activity
                        </h3>

                        <div class="space-y-4">
                            <div v-for="(activity, index) in recentActivities" :key="index" class="flex items-start gap-3">
                                <div :class="[
                                    'w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0',
                                    activity.type === 'leave' ? 'bg-amber-100 dark:bg-amber-900/30' : '',
                                    activity.type === 'update' ? 'bg-blue-100 dark:bg-blue-900/30' : '',
                                    activity.type === 'review' ? 'bg-violet-100 dark:bg-violet-900/30' : '',
                                    activity.type === 'document' ? 'bg-emerald-100 dark:bg-emerald-900/30' : '',
                                ]">
                                    <i :class="[
                                        'fa text-sm',
                                        activity.type === 'leave' ? 'fa-calendar-alt text-amber-600 dark:text-amber-400' : '',
                                        activity.type === 'update' ? 'fa-pencil-alt text-blue-600 dark:text-blue-400' : '',
                                        activity.type === 'review' ? 'fa-chart-bar text-violet-600 dark:text-violet-400' : '',
                                        activity.type === 'document' ? 'fa-file-alt text-emerald-600 dark:text-emerald-400' : '',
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

                            <div v-if="!recentActivities.length" class="py-8 flex flex-col items-center justify-center text-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-700/50 flex items-center justify-center mb-3">
                                    <i class="fa fa-clock text-slate-300 dark:text-slate-600 text-xl"></i>
                                </div>
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">No recent activity</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa fa-link w-4 h-4 text-indigo-400"></i>
                            Quick Links
                        </h3>
                        <div class="space-y-2">
                            <a v-for="link in quickLinks" :key="link.label"
                                :href="link.href"
                                class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
                                    :class="link.bgClass">
                                    <i class="fa text-xs" :class="link.iconClass"></i>
                                </div>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ link.label }}</span>
                                <i class="fa fa-chevron-right text-xs text-slate-300 dark:text-slate-600 ml-auto"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Modal -->
        <EditProfileModal
            v-model:show="isEditProfileVisible"
            :employee="data.employee"
            @submitted="fetchProfile"
        />
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useProfile } from '../composables/useProfile';
import { useProfileApi } from '../api/profile.api';
import LoadingState from '@/src/components/LoadingState.vue';

// Components
import ProfileHeader from '../components/ProfileHeader.vue';
import EditProfileModal from '../components/EditProfileModal.vue';
import OverviewTab from '../components/tabs/Overview.vue';
import PersonalTab from '../components/tabs/Personal.vue';
import EmploymentTab from '../components/tabs/Employment.vue';
import LeavesTab from '../components/tabs/Leaves.vue';
import DocumentsTab from '../components/tabs/Documents.vue';

const { isLoading, data, activeTab, quickStats, fetchProfile } = useProfile();
const apiRequest = useProfileApi();

const isEditProfileVisible = ref(false);
const privacyConsent = ref(false);

const handleAvatarUpload = async (file) => {
    const formData = new FormData();
    // Backend ProfileController@updateProfileImage expects `pic` field
    formData.append('pic', file);
    try {
        await apiRequest.updateProfileImage(formData);
        await fetchProfile();
        // Bust cache so the browser re-fetches the updated image
        if (data.value.employee?.profile) {
            data.value.employee.profile = data.value.employee.profile + '?t=' + new Date().getTime();
        }
    } catch (err) {
        console.error('Avatar upload failed', err);
    }
};

const recentActivities = [
    { type: 'leave', action: 'Leave application submitted', date: 'Jun 20, 2026', status: 'pending' },
    { type: 'update', action: 'Profile information updated', date: 'Jun 15, 2026' },
    { type: 'document', action: 'Document uploaded', date: 'Jun 10, 2026' },
];

const quickLinks = [
    { label: 'Apply for Leave', href: '#', bgClass: 'bg-emerald-100 dark:bg-emerald-900/30', iconClass: 'fa-calendar-plus text-emerald-600 dark:text-emerald-400' },
    { label: 'File Overtime', href: '#', bgClass: 'bg-amber-100 dark:bg-amber-900/30', iconClass: 'fa-clock text-amber-600 dark:text-amber-400' },
    { label: 'View Payslip', href: '#', bgClass: 'bg-indigo-100 dark:bg-indigo-900/30', iconClass: 'fa-file-invoice-dollar text-indigo-600 dark:text-indigo-400' },
    { label: 'Timesheet', href: '#', bgClass: 'bg-sky-100 dark:bg-sky-900/30', iconClass: 'fa-table text-sky-600 dark:text-sky-400' },
];

// Reactively sync privacyConsent when employee data loads from the API
watch(
    () => data.value?.employee?.isprivacy,
    (isprivacy) => {
        privacyConsent.value = isprivacy === 1;
    }
);
</script>
