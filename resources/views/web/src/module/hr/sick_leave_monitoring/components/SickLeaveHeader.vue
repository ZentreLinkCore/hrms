<template>
    <header class="space-y-6">
        <!-- Top Breadcrumbs and Back Button Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <li>
                        <router-link to="/hr/dashboard" class="hover:text-teal-600 dark:hover:text-teal-400 transition-colors flex items-center gap-1">
                            <i class="mdi mdi-home-outline text-sm"></i>
                            <span>HR Portal</span>
                        </router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px] font-bold">Leave & Attendance</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-emerald-700 dark:text-emerald-400 font-bold uppercase tracking-wider text-[10px]">Sick Leave Monitoring</span>
                    </li>
                </ol>
            </nav>
            <button
                type="button"
                class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors group cursor-pointer"
                @click="$emit('back')"
            >
                <i class="mdi mdi-arrow-left transition-transform group-hover:-translate-x-1"></i>
                <span>Back to Dashboard</span>
            </button>
        </div>

        <!-- Global Header Banner (HR Portal Emerald Gradient) -->
        <HeaderBanner
            portal="hr"
            title="Sick Leave Monitoring"
            description="Track medical absences, physician certifications, pending multi-step approval workflows, and active health-related leaves across the organization."
            icon="mdi-hospital-box-outline"
        />

        <!-- Metric KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Pending Applications -->
            <div class="group relative p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs hover:shadow-md transition-all">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200/60 dark:border-amber-900/40 flex items-center justify-center text-amber-600 dark:text-amber-400 shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-clock-alert-outline text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.total_pending ?? 0 }}</p>
                        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-0.5 truncate">Pending Applications</p>
                    </div>
                </div>
            </div>

            <!-- Approved This Month -->
            <div class="group relative p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs hover:shadow-md transition-all">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-900/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-calendar-check-outline text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.total_approved_this_month ?? 0 }}</p>
                        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-0.5 truncate">Approved This Month</p>
                    </div>
                </div>
            </div>

            <!-- On Sick Leave Today -->
            <div class="group relative p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-2xs hover:shadow-md transition-all">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200/60 dark:border-teal-900/40 flex items-center justify-center text-teal-600 dark:text-teal-400 shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-account-heart-outline text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ stats.total_today ?? 0 }}</p>
                        <p class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mt-0.5 truncate">On Sick Leave Today</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_pending: 0,
            total_approved_this_month: 0,
            total_today: 0,
        }),
    },
});

defineEmits(["back"]);
</script>
