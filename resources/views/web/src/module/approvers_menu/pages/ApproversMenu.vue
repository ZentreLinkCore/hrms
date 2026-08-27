<template>
    <div class="flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Global Header Banner -->
        <HeaderBanner
            :portal="portalInfo.key"
            :breadcrumbs="breadcrumbs"
            title="Approvers Menu"
            description="Centralized approval portal — review, approve, or disapprove team applications, cancellations, and attendance log sheets."
            icon-class="mdi-shield-check-outline"
        >
            <template #actions>
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1 text-[11px] font-black uppercase tracking-wider backdrop-blur-md border shadow-sm"
                        :class="portalBadgeClass"
                    >
                        <i class="mdi mdi-account-tie-outline text-sm"></i>
                        {{ portalInfo.name }} Approver Access
                    </span>
                </div>
            </template>
        </HeaderBanner>

        <!-- Top Metrics Overview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div
                v-for="stat in summaryStats"
                :key="stat.title"
                class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-4 shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-between group"
            >
                <div>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        {{ stat.title }}
                    </p>
                    <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                        {{ stat.value }}
                    </h3>
                    <p class="mt-0.5 text-[11px] font-semibold" :class="stat.subColor">
                        {{ stat.subtitle }}
                    </p>
                </div>
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-2xl border shadow-inner transition-transform group-hover:scale-105 shrink-0"
                    :class="[stat.bg, stat.color, stat.border]"
                >
                    <i class="mdi text-2xl leading-none" :class="stat.icon"></i>
                </div>
            </div>
        </div>

        <!-- Main Category Hub Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <router-link
                v-for="cat in categories"
                :key="cat.name"
                :to="cat.path"
                class="group relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-lg p-6 flex flex-col justify-between gap-6 transition-all duration-300 hover:-translate-y-0.5 overflow-hidden"
            >
                <!-- Card Background Accent Glow -->
                <div
                    class="absolute -top-16 -right-16 w-36 h-36 rounded-full blur-2xl pointer-events-none opacity-40 transition-opacity group-hover:opacity-70"
                    :class="cat.glowColor"
                ></div>

                <div>
                    <!-- Top Icon + Badge -->
                    <div class="flex items-start justify-between mb-5">
                        <div
                            class="w-14 h-14 rounded-2xl flex items-center justify-center border shadow-inner transition-transform group-hover:scale-105 duration-200"
                            :class="[cat.bgColor, cat.iconColor, cat.borderColor]"
                        >
                            <i class="mdi text-2xl leading-none" :class="cat.icon"></i>
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider border shadow-xs"
                            :class="[cat.badgeBg, cat.badgeText, cat.badgeBorder]"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="cat.dotColor"></span>
                            {{ cat.badgeTextLabel }}
                        </span>
                    </div>

                    <!-- Title & Description -->
                    <h3 class="text-base font-black text-slate-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                        {{ cat.name }}
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed font-medium">
                        {{ cat.description }}
                    </p>
                </div>

                <!-- Footer / Action Callout -->
                <div class="pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                        Manage Approvals
                    </span>
                    <div class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-700/60 flex items-center justify-center group-hover:bg-teal-600 group-hover:border-teal-600 transition-all duration-200 shadow-xs">
                        <i class="mdi mdi-arrow-right text-slate-600 dark:text-slate-300 text-sm leading-none group-hover:text-white transition-colors"></i>
                    </div>
                </div>
            </router-link>
        </div>

        <!-- Workflow Guidelines Banner -->
        <div class="rounded-2xl border border-slate-200/70 dark:border-slate-700/80 bg-white dark:bg-slate-800 p-6 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-teal-950/60 border border-teal-200/60 dark:border-teal-800/40 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 shadow-inner">
                        <i class="mdi mdi-information-outline text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-900 dark:text-white">
                            Multi-Tier Approval Policy & Guidelines
                        </h4>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                            Application approvals follow multi-level supervisory chains. Once all tiers approve, roster schedules and timesheets automatically synchronize with real-time employee attendance records.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <router-link
                        :to="`${portalInfo.prefix}/approvers-menu/applications-request`"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-md shadow-teal-500/20 transition-all active:scale-[0.97]"
                    >
                        <i class="mdi mdi-clipboard-check-outline text-sm"></i>
                        Review Applications
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { resolvePortal } from '../composables/useApprovers';

const route = useRoute();
const portalInfo = computed(() => resolvePortal(route));

const breadcrumbs = computed(() => [
    { label: portalInfo.value.name, link: portalInfo.value.homeLink },
    { label: 'Approvers Menu' },
]);

const portalBadgeClass = computed(() => {
    const map: Record<string, string> = {
        manager: 'bg-red-500/20 text-red-100 border-red-400/30',
        hr: 'bg-emerald-500/20 text-emerald-100 border-emerald-400/30',
        employee: 'bg-amber-500/20 text-amber-100 border-amber-400/30',
        timekeeping: 'bg-blue-500/20 text-blue-100 border-blue-400/30',
        payroll: 'bg-cyan-500/20 text-cyan-100 border-cyan-400/30',
        admin: 'bg-indigo-500/20 text-indigo-100 border-indigo-400/30',
    };
    return map[portalInfo.value.key] || 'bg-white/20 text-white border-white/30';
});

const summaryStats = computed(() => [
    {
        title: 'Application Requests',
        value: 'Applications',
        subtitle: 'Shifts, OT, Leaves, OBT',
        subColor: 'text-teal-600 dark:text-teal-400',
        icon: 'mdi-clipboard-check-outline',
        bg: 'bg-teal-50 dark:bg-teal-950/40',
        color: 'text-teal-600 dark:text-teal-400',
        border: 'border-teal-200/60 dark:border-teal-800/40',
    },
    {
        title: 'Cancellations',
        value: 'Filings',
        subtitle: 'Employee cancellation requests',
        subColor: 'text-amber-600 dark:text-amber-400',
        icon: 'mdi-cancel',
        bg: 'bg-amber-50 dark:bg-amber-950/40',
        color: 'text-amber-600 dark:text-amber-400',
        border: 'border-amber-200/60 dark:border-amber-800/40',
    },
    {
        title: 'Log Sheet Corrections',
        value: 'Time Logs',
        subtitle: 'Missed clock-in/out fixes',
        subColor: 'text-violet-600 dark:text-violet-400',
        icon: 'mdi-clock-check-outline',
        bg: 'bg-violet-50 dark:bg-violet-950/40',
        color: 'text-violet-600 dark:text-violet-400',
        border: 'border-violet-200/60 dark:border-violet-800/40',
    },
    {
        title: 'System Integration',
        value: 'Auto-Sync',
        subtitle: 'Live timesheet synchronization',
        subColor: 'text-blue-600 dark:text-blue-400',
        icon: 'mdi-sync',
        bg: 'bg-blue-50 dark:bg-blue-950/40',
        color: 'text-blue-600 dark:text-blue-400',
        border: 'border-blue-200/60 dark:border-blue-800/40',
    },
]);

const categories = computed(() => [
    {
        name: 'Applications Request',
        description: 'Review and approve or disapprove change shift, overtime, leave, attendance adjustments, and official business trip applications.',
        icon: 'mdi-clipboard-check-outline',
        bgColor: 'bg-teal-50 dark:bg-teal-950/50',
        iconColor: 'text-teal-600 dark:text-teal-400',
        borderColor: 'border-teal-200/60 dark:border-teal-800/40',
        glowColor: 'bg-teal-500/20',
        path: `${portalInfo.value.prefix}/approvers-menu/applications-request`,
        badgeTextLabel: 'Active Module',
        badgeBg: 'bg-teal-50 dark:bg-teal-950/50',
        badgeText: 'text-teal-700 dark:text-teal-300',
        badgeBorder: 'border-teal-200/60 dark:border-teal-800/40',
        dotColor: 'bg-teal-500',
    },
    {
        name: 'Application Cancellation',
        description: 'Review employee requests to cancel previously submitted or approved filings with complete justification history.',
        icon: 'mdi-cancel',
        bgColor: 'bg-amber-50 dark:bg-amber-950/50',
        iconColor: 'text-amber-600 dark:text-amber-400',
        borderColor: 'border-amber-200/60 dark:border-amber-800/40',
        glowColor: 'bg-amber-500/20',
        path: `${portalInfo.value.prefix}/approvers-menu/appcancellation`,
        badgeTextLabel: 'Cancellation Review',
        badgeBg: 'bg-amber-50 dark:bg-amber-950/50',
        badgeText: 'text-amber-700 dark:text-amber-300',
        badgeBorder: 'border-amber-200/60 dark:border-amber-800/40',
        dotColor: 'bg-amber-500',
    },
    {
        name: 'Logsheet Approvals',
        description: 'Approve or decline attendance log corrections, biometric adjustments, and missed clock-in/out timestamp requests.',
        icon: 'mdi-clock-check-outline',
        bgColor: 'bg-violet-50 dark:bg-violet-950/50',
        iconColor: 'text-violet-600 dark:text-violet-400',
        borderColor: 'border-violet-200/60 dark:border-violet-800/40',
        glowColor: 'bg-violet-500/20',
        path: `${portalInfo.value.prefix}/approvers-menu/logsheet`,
        badgeTextLabel: 'Log Approvals',
        badgeBg: 'bg-violet-50 dark:bg-violet-950/50',
        badgeText: 'text-violet-700 dark:text-violet-300',
        badgeBorder: 'border-violet-200/60 dark:border-violet-800/40',
        dotColor: 'bg-violet-500',
    },
]);
</script>
