<template>
    <header class="space-y-6">
        <!-- Standard HR Portal Header Banner with Action Button -->
        <HeaderBanner
            portal="hr"
            :breadcrumbs="breadcrumbs"
            title="Incident Reports"
            description="Log, track, and review workplace incidents. Clear status and severity at a glance."
            icon-class="mdi-clipboard-alert-outline"
        >
            <template #actions>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-sm transition-all active:scale-95 cursor-pointer backdrop-blur-md"
                    @click="$emit('create')"
                >
                    <i class="mdi mdi-plus text-lg"></i>
                    <span>Report Incident</span>
                </button>
            </template>
        </HeaderBanner>

        <!-- Metric Stat Cards (Outside HeaderBanner) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4">
            <div
                v-for="stat in statItems"
                :key="stat.key"
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-200 group"
            >
                <div :class="['w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-105', stat.iconBg, stat.iconColor]">
                    <i :class="['mdi text-xl', stat.icon]"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-black text-slate-900 dark:text-white leading-none tracking-tight">{{ stats[stat.key] }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-1.5">{{ stat.label }}</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup lang="ts">
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineProps({
    stats: { type: Object, required: true },
});

defineEmits(["create"]);

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Compliance & Safety" },
    { label: "Incident Reports" },
];

const statItems = [
    { key: "total",         label: "Total",         icon: "mdi-file-document-multiple", iconBg: "bg-slate-500/10 dark:bg-slate-500/20",     iconColor: "text-slate-600 dark:text-slate-400" },
    { key: "open",          label: "Open",          icon: "mdi-alert-circle-outline",   iconBg: "bg-amber-500/10 dark:bg-amber-500/20",     iconColor: "text-amber-600 dark:text-amber-400" },
    { key: "investigating", label: "Investigating", icon: "mdi-magnify-scan",            iconBg: "bg-blue-500/10 dark:bg-blue-500/20",       iconColor: "text-blue-600 dark:text-blue-400" },
    { key: "critical",      label: "Critical",      icon: "mdi-alert-octagon-outline",  iconBg: "bg-rose-500/10 dark:bg-rose-500/20",       iconColor: "text-rose-600 dark:text-rose-400" },
    { key: "resolved",      label: "Resolved",      icon: "mdi-check-decagram",         iconBg: "bg-emerald-500/10 dark:bg-emerald-500/20", iconColor: "text-emerald-600 dark:text-emerald-400" },
];
</script>
