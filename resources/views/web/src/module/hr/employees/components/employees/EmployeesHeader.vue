<template>
    <header class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Title Section -->
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                    <span class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                        <i class="mdi mdi-account-group text-white text-xl"></i>
                    </span>
                    Employees Directory
                </h1>
                <p class="mt-2 text-slate-500 dark:text-slate-400">
                    Manage and view all employees • <span class="font-semibold text-slate-700 dark:text-slate-300">{{ totalEmployees }} total</span>
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 flex-wrap">
                <!-- View Toggle -->
                <button 
                    @click.prevent="emit('update:toggle')"
                    class="inline-flex items-center justify-center cursor-pointer px-4 py-2.5 text-sm font-medium rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200 shadow-sm hover:shadow"
                    :title="isGridViewVisible ? 'Switch to List View' : 'Switch to Grid View'">
                    <i :class="isGridViewVisible ? 'mdi mdi-view-list' : 'mdi mdi-view-grid'" class="text-lg"></i>
                    <span class="ml-2 hidden sm:inline">{{ isGridViewVisible ? 'List' : 'Grid' }}</span>
                </button>

                <!-- Filter Button -->
                <button 
                    @click.prevent="emit('open-filter')"
                    class="inline-flex items-center justify-center cursor-pointer px-4 py-2.5 text-sm font-medium rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200 shadow-sm hover:shadow">
                    <i class="mdi mdi-filter-variant text-lg"></i>
                    <span class="ml-2 hidden sm:inline">Filter</span>
                </button>

                <!-- Export Button -->
                <button 
                    class="inline-flex items-center justify-center cursor-pointer px-4 py-2.5 text-sm font-medium rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-200 shadow-sm hover:shadow">
                    <i class="mdi mdi-download text-lg"></i>
                    <span class="ml-2 hidden sm:inline">Export</span>
                </button>

                <!-- Add Employee Button -->
                <button 
                    @click.prevent="emit('add-employee')"
                    class="inline-flex items-center justify-center cursor-pointer px-4 py-2.5 text-sm font-medium rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all duration-200">
                    <i class="mdi mdi-plus-circle text-lg"></i>
                    <span class="ml-2">Add Employee</span>
                </button>
            </div>
        </div>
    </header>
</template>

<script setup>
const emit = defineEmits(['update:toggle', 'add-employee', 'open-filter']);

const props = defineProps({
    totalEmployees: {
        type: Number,
        required: true
    },
    isGridViewVisible: {
        type: Boolean,
        default: true
    }
});
</script>