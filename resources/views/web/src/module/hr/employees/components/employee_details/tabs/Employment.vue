<template>
    <div class="space-y-6">
        <!-- Employment Details Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                    <i class="mdi mdi-briefcase text-lg"></i>
                </div>
                Employment Details
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4 mb-6">
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Employee ID
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                        {{ data.empid || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Position
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.position || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Department / Unit
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.unit || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Reports To
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.head || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Job Level
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.joblvltype || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Work Schedule
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.wshift || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Employment Type
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.emptype || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Shift Type
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.wshifttype || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Labor Type
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.labortype || '—' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Hire Date
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white">
                        {{ formatDate(data.hire_date) }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Regularization Date
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white">
                        {{ formatDate(data.regular_date) }}
                    </p>
                </div>
                <div v-if="data.separation_date" class="p-3.5 rounded-xl bg-rose-50/50 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/30">
                    <p class="text-[10px] font-bold text-rose-500 uppercase tracking-wider mb-1">
                        Separation Date
                    </p>
                    <p class="text-xs font-bold text-rose-700 dark:text-rose-400">
                        {{ formatDate(data.separation_date) }}
                    </p>
                </div>
            </div>

            <!-- Company Location -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-4 flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-700/60">
                <i class="mdi mdi-map-marker-radius text-emerald-600 dark:text-emerald-400 text-base"></i>
                Company Location
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Company Name
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.site_info?.name || '—' }}
                    </p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Province
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.site_info?.provDesc || '—' }}
                    </p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Region
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.site_info?.regDesc || '—' }}
                    </p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        City / Municipality
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                        {{ data.site_info?.citymunDesc || '—' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Statutory & Government IDs Card (Follows UI Standard formatting) -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 flex items-center justify-center text-amber-600 dark:text-amber-400">
                    <i class="mdi mdi-card-account-details-outline text-lg"></i>
                </div>
                Statutory & Government IDs
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <!-- TIN -->
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">TIN</span>
                        <span class="text-[10px] text-slate-400">Since: {{ data.tin_date || '—' }}</span>
                    </div>
                    <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                        <i class="mdi mdi-identifier text-emerald-600 dark:text-emerald-400 shrink-0"></i>
                        <span>{{ data.tin_no || 'N/A' }}</span>
                    </div>
                </div>

                <!-- SSS -->
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">SSS</span>
                        <span class="text-[10px] text-slate-400">Since: {{ data.sss_date || '—' }}</span>
                    </div>
                    <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                        <i class="mdi mdi-shield-account text-blue-600 dark:text-blue-400 shrink-0"></i>
                        <span>{{ data.sss_no || 'N/A' }}</span>
                    </div>
                </div>

                <!-- PhilHealth -->
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">PhilHealth</span>
                        <span class="text-[10px] text-slate-400">Since: {{ data.philhealth_date || '—' }}</span>
                    </div>
                    <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                        <i class="mdi mdi-heart-pulse text-rose-600 dark:text-rose-400 shrink-0"></i>
                        <span>{{ data.philhealth_no || 'N/A' }}</span>
                    </div>
                </div>

                <!-- PAG-IBIG -->
                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">PAG-IBIG (HDMF)</span>
                        <span class="text-[10px] text-slate-400">Since: {{ data.pag_ibig_date || '—' }}</span>
                    </div>
                    <div class="font-mono text-xs font-bold whitespace-nowrap flex items-center gap-1.5 text-slate-900 dark:text-white">
                        <i class="mdi mdi-home-heart text-amber-600 dark:text-amber-400 shrink-0"></i>
                        <span>{{ data.hdmf_no || 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Other Licenses -->
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-4 flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-700/60">
                <i class="mdi mdi-badge-account-outline text-amber-600 dark:text-amber-400 text-base"></i>
                Professional & Other Licenses
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        PRC License
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                        {{ data.prc_licence || 'N/A' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Driver's License
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                        {{ data.driver_licence || 'N/A' }}
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">
                        Passport Number
                    </p>
                    <p class="text-xs font-bold text-slate-900 dark:text-white font-mono">
                        {{ data.passport || 'N/A' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    }
});

const formatDate = (dateString) => {
    if (!dateString) return "N/A";
    return new Date(dateString).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric"
    });
};
</script>