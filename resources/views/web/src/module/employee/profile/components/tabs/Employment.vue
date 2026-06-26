<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                <i class="fa fa-briefcase text-cyan-600 dark:text-cyan-400"></i>
            </div>
            Employment Details
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Employee ID</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.empid || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Position</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.position || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Department</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.unit || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Hire Date</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ formatDate(data.hire_date) }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Employment Type</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.emptype || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Work Shift</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.wshift || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Company</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.site_info?.name || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Years of Service</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.years_of_service ? data.years_of_service + ' yrs' : '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Pay Frequency</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data.pay_frequency || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Salary</p>
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">
                        {{ isSalaryVisible ? formatSalary(data.salary) : '••••••' }}
                    </p>
                    <button @click="isSalaryVisible = !isSalaryVisible" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 ml-2 focus:outline-none cursor-pointer">
                        <i :class="['fa', isSalaryVisible ? 'fa-eye-slash' : 'fa-eye']"></i>
                    </button>
                </div>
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

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">SSS No.</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{ data.sss_no || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">PhilHealth No.</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{ data.ph_no || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">Pag-IBIG No.</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{ data.pagibig_no || '—' }}</p>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-700/30">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-500 uppercase tracking-wide mb-1">TIN No.</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white font-mono">{{ data.tin_no || '—' }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    data: { type: Object, default: () => ({}) }
});

const isSalaryVisible = ref(false);

const formatSalary = (salary) => {
    if (!salary) return '—';
    const num = Number(salary);
    if (isNaN(num)) return salary;
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'PHP' }).format(num);
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};
</script>
