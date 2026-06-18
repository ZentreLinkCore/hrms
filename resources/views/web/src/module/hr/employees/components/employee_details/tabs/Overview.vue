<template>
    <div v-if="!data?.id" class="space-y-6">
        <!-- Skeleton: Employment Summary -->
        <div
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 animate-pulse">
            <div class="flex items-center gap-2 mb-6">
                <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700"></div>
                <div class="h-5 w-40 bg-slate-100 dark:bg-slate-700 rounded"></div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div v-for="i in 6" :key="i">
                    <div class="h-3 w-16 bg-slate-50 dark:bg-slate-800 rounded mb-2"></div>
                    <div class="h-4 w-24 bg-slate-100 dark:bg-slate-700 rounded"></div>
                </div>
            </div>
        </div>

        <!-- Skeleton: Recent Applications -->
        <div
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 animate-pulse">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700"></div>
                    <div class="h-5 w-48 bg-slate-100 dark:bg-slate-700 rounded"></div>
                </div>
                <div class="h-4 w-16 bg-slate-100 dark:bg-slate-700 rounded"></div>
            </div>
            <div class="space-y-4">
                <div v-for="i in 4" :key="i" class="flex items-center gap-4 p-3 border border-transparent">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 shrink-0"></div>
                    <div class="flex-1">
                        <div class="h-4 w-32 bg-slate-100 dark:bg-slate-700 rounded mb-2"></div>
                        <div class="h-3 w-48 bg-slate-50 dark:bg-slate-800 rounded"></div>
                    </div>
                    <div class="w-20 h-6 rounded-full bg-slate-100 dark:bg-slate-700"></div>
                </div>
            </div>
        </div>
    </div>

    <template v-else>
        <!-- Employment Summary Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-briefcase text-cyan-600 dark:text-cyan-400"></i>
                </div>
                Employment Summary
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                        Position</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.position }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                        Department</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.unit }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Hire
                        Date</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ formatDate(data.hire_date) }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                        Employment Type</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.emptype || 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Work
                        Shift</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.wshift || 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">
                        Company</p>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.site_info?.name || 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 mt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                    <div
                        class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
                        <i class="fa fa-clipboard-list text-violet-600 dark:text-violet-400"></i>
                    </div>
                    Recent Applications
                </h2>
                <div
                    class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900/80 px-2 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700">
                    <button type="button" @click="goPrev" :disabled="isLoadingApplications"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa fa-chevron-left text-xs"></i>
                    </button>
                    <span
                        class="text-xs font-bold text-slate-700 dark:text-slate-300 font-mono px-2 min-w-[180px] text-center">
                        <template v-if="isLoadingApplications">
                            <i class="fa fa-spinner fa-spin text-violet-500 mr-1.5"></i>Loading...
                        </template>
                        <template v-else>
                            {{ formatCutoffDate(cutoff?.period_start) }} - {{ formatCutoffDate(cutoff?.period_end) }}
                        </template>
                    </span>
                    <button type="button" @click="goNext" :disabled="isLoadingApplications"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="space-y-3">
                <!-- Loading State (Skeleton) -->
                <template v-if="isLoadingApplications">
                    <div v-for="i in 3" :key="i" class="flex items-center gap-4 p-3 rounded-xl bg-slate-50/50 dark:bg-slate-800/30 animate-pulse">
                        <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700/50 shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <div class="h-4 w-24 bg-slate-200 dark:bg-slate-700/50 rounded mb-2"></div>
                            <div class="h-3 w-40 bg-slate-100 dark:bg-slate-800/50 rounded"></div>
                        </div>
                        <div class="w-20 h-6 rounded-full bg-slate-200 dark:bg-slate-700/50"></div>
                    </div>
                </template>

                <template v-else>
                    <!-- Empty State -->
                    <div v-if="!applications.length"
                        class="py-8 text-center text-slate-400 dark:text-slate-500 bg-slate-50/50 dark:bg-slate-800/30 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
                        <i class="fa fa-clipboard-list text-xl mb-2 opacity-50"></i>
                        <p class="text-xs font-bold">No recent applications found</p>
                    </div>

                    <!-- Application Items -->
                    <div v-for="app in applications" :key="app.id"
                        class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors">
                        <div
                            :class="['w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0', getIconBgClass(app.type)]">
                            <i :class="['fa text-base', getIconClass(app.type), getIconTextClass(app.type)]"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ app.str_type }}</p>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                {{ formatDate(app.date) }} &bull; Doc #: {{ app.docnumber }}
                            </p>
                        </div>
                        <span
                            :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border', getStatusBadgeClass(app.status)]">
                            <span :class="['w-1.5 h-1.5 rounded-full', getStatusDotClass(app.status)]"></span>
                            {{ getStatusLabel(app.status) }}
                        </span>
                    </div>
                </template>
            </div>
        </div>
    </template>
</template>

<script setup>
const props = defineProps({
    data: {
        type: Object,
        default: () => ({})
    },
    applications: {
        type: Array,
        default: () => []
    },
    options: {
        type: Object,
        default: () => ({})
    },
    cutoff: {
        type: Object,
        default: () => ({})
    },
    isLoadingApplications: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['view-all', 'filter-cutoff']);

const goPrev = () => {
    if (props.cutoff?.id) {
        emit('filter-cutoff', { idperiod: props.cutoff.id, prev: 1 });
    }
};

const goNext = () => {
    if (props.cutoff?.id) {
        emit('filter-cutoff', { idperiod: props.cutoff.id, next: 1 });
    }
};

const formatCutoffDate = (dateString) => {
    if (!dateString) return '...';
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

const getIconBgClass = (type) => {
    switch (type) {
        case 'leave': return 'bg-emerald-100 dark:bg-emerald-900/30';
        case 'ot': return 'bg-amber-100 dark:bg-amber-900/30';
        case 'obt': return 'bg-sky-100 dark:bg-sky-900/30';
        case 'cs': return 'bg-purple-100 dark:bg-purple-900/30';
        case 'aa': return 'bg-blue-100 dark:bg-blue-900/30';
        default: return 'bg-slate-100 dark:bg-slate-900/30';
    }
};

const getIconTextClass = (type) => {
    switch (type) {
        case 'leave': return 'text-emerald-600 dark:text-emerald-400';
        case 'ot': return 'text-amber-600 dark:text-amber-400';
        case 'obt': return 'text-sky-600 dark:text-sky-400';
        case 'cs': return 'text-purple-600 dark:text-purple-400';
        case 'aa': return 'text-blue-600 dark:text-blue-400';
        default: return 'text-slate-600 dark:text-slate-400';
    }
};

const getIconClass = (type) => {
    switch (type) {
        case 'leave': return 'fa-calendar-alt';
        case 'ot': return 'fa-clock';
        case 'obt': return 'fa-briefcase';
        case 'cs': return 'fa-sync';
        case 'aa': return 'fa-user-clock';
        default: return 'fa-file-alt';
    }
};

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800';
        case 2: return 'bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800';
        case 0: return 'bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800';
        default: return 'bg-slate-50 dark:bg-slate-900/20 text-slate-700 dark:text-slate-400 border-slate-200 dark:border-slate-800';
    }
};

const getStatusDotClass = (status) => {
    switch (status) {
        case 1: return 'bg-emerald-500';
        case 2: return 'bg-rose-500';
        case 0: return 'bg-amber-500';
        default: return 'bg-slate-500';
    }
};

const getStatusLabel = (status) => {
    switch (status) {
        case 1: return 'Approved';
        case 2: return 'Rejected';
        case 0: return 'Pending';
        default: return 'Cancelled';
    }
};
</script>