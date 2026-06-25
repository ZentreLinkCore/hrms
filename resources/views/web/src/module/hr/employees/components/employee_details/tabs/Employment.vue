<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                <i class="fa fa-briefcase text-indigo-600 dark:text-indigo-400"></i>
            </div>
            Employment Details
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4 mb-6">
            <!-- <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Employee Status</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.status_str?.charAt(0).toUpperCase() + data.status_str?.slice(1) }}</p>
            </div> -->
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Employee ID</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.empid }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Position</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.position }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Department</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.unit }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Reports To</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.head }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Job Level</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.joblvltype }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Work Schedule</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.wshift }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Employment Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.emptype }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Shift Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.wshifttype }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Labor Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.labortype }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Hire Date</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    formatDate(data.hire_date) }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Regularization</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    formatDate(data.regular_date) }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30" v-if="data.separation_date">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Separation Date</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    formatDate(data.separation_date) }}</p>
            </div>
        </div>

        <!-- Company Location -->
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                <i class="fa fa-map-marker-alt text-indigo-600 dark:text-indigo-400"></i>
            </div>
            Company Location
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-2 gap-x-6 gap-y-4">
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Company</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.site_info?.name }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Province</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.site_info?.provDesc }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Region</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.site_info?.regDesc }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    City/Municipality</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{
                    data.site_info?.citymunDesc }}</p>
            </div>
        </div>
    </div>

    <!-- Government IDs -->
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                <i class="fa fa-id-card text-amber-600 dark:text-amber-400"></i>
            </div>
            Government IDs
        </h2>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div
                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                    <div class="pb-3 sm:pb-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            TIN</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{
                            data.tin_no ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:pt-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            Member Since</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.tin_date
                            ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <div
                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                    <div class="pb-3 sm:pb-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            SSS</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{
                            data.sss_no ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:pt-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            Member Since</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{ data.sss_date
                            ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <div
                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                    <div class="pb-3 sm:pb-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            PhilHealth</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{
                            data.philhealth_no ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:pt-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            Member Since</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                            data.philhealth_date ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            <div
                class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700 transition-all hover:border-amber-200 dark:hover:border-amber-900/50">
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-slate-700/50">
                    <div class="pb-3 sm:pb-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            PAG-IBIG</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono break-all">{{
                            data.hdmf_no ?? 'N/A' }}</p>
                    </div>
                    <div class="sm:pt-0">
                        <p
                            class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">
                            Member Since</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono">{{
                            data.pag_ibig_date ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                <i class="fa fa-id-card text-amber-600 dark:text-amber-400"></i>
            </div>
            ID Numbers
        </h2>

        <div class="grid grid-cols-3 gap-4">
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    PRC License</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.prc_licence ?? 'N/A' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Driver's License</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.driver_licence ?? 'N/A' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                    Passport Number</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{
                    data.passport ?? 'N/A' }}</p>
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
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};
</script>