<template>
    <header class="mb-6 space-y-6">
        <HeaderBanner
            :portal="portal"
            :title="title"
            :description="description"
            :iconClass="iconClass"
            :breadcrumbs="breadcrumbs"
        />

        <!-- Dynamic Statistics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ stats.total_today }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">Today's Actions</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-plus-circle-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ stats.total_inserts }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">Total Inserts</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-pencil-circle-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ stats.total_updates }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">Total Updates</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-delete-circle-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ stats.total_deletes }}</p>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">Total Deletes</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import HeaderBanner from "@/src/components/HeaderBanner.vue";

defineProps({
    stats: { type: Object, required: true },
    portal: { type: String, default: "hr" },
    title: { type: String, default: "Transaction Logs" },
    description: {
        type: String,
        default: "A secure record-keeping mechanism capturing all organizational, employee, and database updates to ensure transparency, data integrity, and compliance.",
    },
    iconClass: { type: String, default: "mdi-database-eye-outline" },
    breadcrumbs: {
        type: Array,
        default: () => [
            { label: "HR Access" },
            { label: "Audit Trail" },
            { label: "Transaction Logs" },
        ],
    },
});

defineEmits(["back"]);
</script>
