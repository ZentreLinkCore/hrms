<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Breadcrumbs -->
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <a href="#"
                        class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">HR</a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span
                        class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Employees</span>
                </li>
            </ol>
        </nav>

        <!-- Loading State -->
        <LoadingState :is-visible="isLoading" message="Loading employees..." />

        <!-- Main Content (always rendered so SimpleBar keeps scroll position) -->
        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div class="max-w-[1600px] mx-auto space-y-6" :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">
                <!-- Header Section -->
                <employees-header :totalEmployees="totalEmployees" :statsData="statsData"
                    :isGridViewVisible="isGridViewVisible" @update:toggle="toggleGridView"
                    @add-employee="handleAddEmployee" @open-filter="openFilterModal" />

                <!-- Filter Bar & Bulk Actions -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden transition-all duration-300">
                    <div class="p-4 lg:p-5">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                            <!-- Search -->
                            <div class="relative flex-1 max-w-sm">
                                <i
                                    class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                                <input v-model="searchQuery" type="search" placeholder="Search employees..."
                                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border-0 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 transition-all duration-200" />
                            </div>

                            <!-- Filters -->
                            <div class="hidden lg:flex items-center gap-3 flex-1">
                                <div class="relative">
                                    <select v-model="selectedUnit"
                                        class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-900/50 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 transition-all cursor-pointer min-w-[140px]">
                                        <option value="">All Units</option>
                                        <option v-for="unit in filter.units" :key="unit" :value="unit">{{
                                            unit }}</option>
                                    </select>
                                    <i
                                        class="mdi mdi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 pointer-events-none"></i>
                                </div>
                                <div class="relative">
                                    <select v-model="selectedPosition"
                                        class="appearance-none pl-3 pr-9 py-2.5 bg-slate-50 dark:bg-slate-900/50 border-0 rounded-lg text-sm text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 transition-all cursor-pointer min-w-[140px]">
                                        <option value="">All Positions</option>
                                        <option v-for="pos in filter.positions" :key="pos" :value="pos">
                                            {{ pos }}</option>
                                    </select>
                                    <i
                                        class="mdi mdi-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 pointer-events-none"></i>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 ml-auto">
                                <button @click="openFilterModal"
                                    class="lg:hidden inline-flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium bg-slate-50 dark:bg-slate-900/50 text-slate-600 hover:bg-slate-100 transition-colors">
                                    <i class="mdi mdi-tune-variant"></i>
                                    Filters
                                </button>
                                <div class="hidden md:block w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1"></div>
                                <div
                                    class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-900/50 rounded-lg shrink-0">
                                    <button @click="isGridViewVisible = false"
                                        :class="[!isGridViewVisible ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm' : 'text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300', 'p-1.5 rounded-md transition-all']">
                                        <i class="mdi mdi-format-list-bulleted text-lg"></i>
                                    </button>
                                    <button @click="isGridViewVisible = true"
                                        :class="[isGridViewVisible ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm' : 'text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300', 'p-1.5 rounded-md transition-all']">
                                        <i class="mdi mdi-view-grid-outline text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <Transition enter-active-class="transition duration-300 ease-out"
                        enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
                        <div v-if="selectedEmployees.length > 0"
                            class="px-4 lg:px-5 py-3 bg-gradient-to-r from-teal-50 to-emerald-50 dark:from-teal-900/10 dark:to-emerald-900/10 border-t border-teal-100 dark:border-teal-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-inner">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-teal-600 text-white text-sm font-black flex items-center justify-center shadow-sm">
                                    {{ selectedEmployees.length }}
                                </div>
                                <span
                                    class="text-sm font-black text-teal-800 dark:text-teal-300 uppercase tracking-tight">
                                    {{ selectedEmployees.length > 1 ? 'Employees' : 'Employee' }} selected
                                </span>
                            </div>
                            <div class="flex items-center gap-2 flex-wrap text-sm">
                                <button
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 font-bold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-all hover:bg-white/50 dark:hover:bg-slate-700/50 rounded-lg">
                                    <i class="mdi mdi-download"></i>
                                    Export
                                </button>
                                <button
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 font-bold text-red-600 dark:text-red-400 hover:text-red-700 transition-all hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg">
                                    <i class="mdi mdi-account-remove"></i>
                                    Deactivate
                                </button>
                                <div class="w-px h-6 bg-teal-200 dark:bg-teal-700 mx-1 hidden sm:block"></div>
                                <button @click="selectedEmployees = []"
                                    class="font-bold text-slate-500 hover:text-slate-700 px-2 transition-colors">
                                    Clear selection
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>

                <!-- Employees List Card -->
                <transition enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 translate-y-4" enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100"
                    leave-to-class="opacity-0" mode="out-in">
                    <!-- Grid View -->
                    <div v-if="isGridViewVisible" key="grid">
                        <employees-grid-template :data="employeesStore" :is-loading="isLoading"
                            :selected-employees="selectedEmployees" @toggle-selection="toggleSelection" />
                    </div>

                    <!-- Table View -->
                    <div v-else key="table">
                        <employees-table-template :data="employeesStore" :is-loading="isLoading"
                            :selected-employees="selectedEmployees" @toggle-selection="toggleSelection"
                            @toggle-all="toggleAll" />
                    </div>
                </transition>
            </div>
        </main>

        <!-- Filter Modal -->
        <employees-filter-modal :data="employeesStore" v-model:show="isModalOpen" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { useEmployees } from "../script/useEmployees";

// Components
import LoadingState from "@/src/components/LoadingState.vue";

// Employees Components
import EmployeesHeader from "../components/employees/EmployeesHeader.vue";
import EmployeesGridTemplate from "../components/employees/EmployeesGridTemplate.vue";
import EmployeesTableTemplate from "../components/employees/EmployeesTableTemplate.vue";
import EmployeesFilterModal from "../components/employees/EmployeesFilterModal.vue";

// State
const employeesStore = useEmployees();
const {
    isLoading,
    employees,
    filter,
    totalEmployees,
    isModalOpen,
    searchQuery,
    selectedUnit,
    selectedPosition,
    fetchEmployees
} = employeesStore;

const isGridViewVisible = ref(true);
const selectedEmployees = ref([]);

// Stats Data
const statsData = ref({
    active: 0,
    departments: 0,
    newThisMonth: 0
});

// Methods
const toggleGridView = () => {
    isGridViewVisible.value = !isGridViewVisible.value;
};

// Auto-save grid/table preference to localStorage on any change
watch(isGridViewVisible, (val) => {
    localStorage.setItem('isGridView', val);
});

const toggleSelection = (id) => {
    const index = selectedEmployees.value.indexOf(id);
    if (index > -1) {
        selectedEmployees.value.splice(index, 1);
    } else {
        selectedEmployees.value.push(id);
    }
};

const toggleAll = () => {
    const data = employees.value.data;
    if (!data) return;

    const allInViewSelected = data.every(emp => selectedEmployees.value.includes(emp.id));

    if (allInViewSelected) {
        // Deselect all in current view
        const idsInView = data.map(emp => emp.id);
        selectedEmployees.value = selectedEmployees.value.filter(id => !idsInView.includes(id));
    } else {
        // Select all in current view
        data.forEach(emp => {
            if (!selectedEmployees.value.includes(emp.id)) {
                selectedEmployees.value.push(emp.id);
            }
        });
    }
};

const handleAddEmployee = () => {
    // Implement add employee logic
    console.log('Add employee clicked');
};

const openFilterModal = () => {
    isModalOpen.value = true;
};

onMounted(() => {
    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }

    // Calculate stats from employee data
    const employeesData = employees.value.data;
    if (employeesData && Array.isArray(employeesData)) {
        statsData.value.active = employeesData.filter(emp => emp.status_str === 'active' || emp.status_str === 'Active').length;

        // Count unique departments/units
        const uniqueDepts = new Set(employeesData.map(emp => emp.unit).filter(Boolean));
        statsData.value.departments = uniqueDepts.size;

        // Mock new this month
        statsData.value.newThisMonth = employeesData.filter(emp => {
            if (!emp.created_at) return false;
            const date = new Date(emp.created_at);
            const now = new Date();
            return date.getMonth() === now.getMonth() && date.getFullYear() === now.getFullYear();
        }).length;
    }
});
</script>