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
            <div class="max-w-[1600px] mx-auto space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }">
                <!-- Header Section -->
                <employees-header :totalEmployees="totalEmployees" :statsData="statsData"
                    :isGridViewVisible="isGridViewVisible" @update:toggle="toggleGridView"
                    @add-employee="handleAddEmployee" @open-filter="openFilterModal" />

                <!-- Filter Bar & Bulk Actions -->
                <div
                    class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl overflow-hidden transition-all duration-300 ring-1 ring-slate-100 dark:ring-slate-800">
                    <div class="p-3 md:p-4">
                        <div class="flex flex-col md:flex-row md:items-center gap-3">
                            <!-- Search -->
                            <div class="relative w-full md:w-[350px] lg:w-[450px] xl:w-[550px]">
                                <i
                                    class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                                <input v-model="searchQuery" type="search" placeholder="Search employees..."
                                    class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                            </div>

                            <!-- Mobile Quick Actions -->
                            <div class="flex items-center gap-2 md:hidden">
                                <button @click="openFilterModal"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                                    <i class="mdi mdi-filter-variant text-base"></i> Filters
                                </button>
                            </div>

                            <!-- Desktop Filters & Actions -->
                            <div class="hidden md:flex items-center gap-3 flex-1 justify-between">
                                <!-- Desktop Filters -->
                                <div class="flex items-center gap-3">
                                    <div class="relative group w-[140px] lg:w-[160px] xl:w-[250px] flex-shrink-0">
                                        <CSelect :options="filter.units" v-model="selectedUnit" placeholder="All Units"
                                            clearable class="w-full filter-select" />
                                    </div>
                                    <div class="relative group w-[140px] lg:w-[160px] xl:w-[250px] flex-shrink-0">
                                        <CSelect :options="filter.positions" v-model="selectedPosition"
                                            placeholder="All Positions" clearable class="w-full filter-select" />
                                    </div>
                                </div>

                                <!-- Desktop Actions -->
                                <div class="flex items-center gap-3">
                                    <!-- View Toggles -->
                                    <div
                                        class="flex items-center p-0.5 bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700/60 shadow-inner">
                                        <button @click="isGridViewVisible = false"
                                            :class="[!isGridViewVisible ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm ring-1 ring-slate-200/50 dark:ring-transparent' : 'text-slate-500 cursor-pointer hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200', 'p-1.5 rounded-md transition-all']"
                                            title="List View">
                                            <i class="mdi mdi-format-list-bulleted text-lg leading-none"></i>
                                        </button>
                                        <button @click="isGridViewVisible = true"
                                            :class="[isGridViewVisible ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm ring-1 ring-slate-200/50 dark:ring-transparent' : 'text-slate-500 cursor-pointer hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200', 'p-1.5 rounded-md transition-all']"
                                            title="Grid View">
                                            <i class="mdi mdi-view-grid-outline text-lg leading-none"></i>
                                        </button>
                                    </div>

                                    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1"></div>

                                    <button
                                        class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm whitespace-nowrap">
                                        <i class="mdi mdi-tray-arrow-up text-base"></i>
                                        Import
                                    </button>
                                    <button @click.prevent="handleAddEmployee"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95 whitespace-nowrap">
                                        <i class="mdi mdi-plus text-base"></i>
                                        New Employee
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employees List Card -->
                <transition enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 translate-y-4" enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-200 ease-in" leave-from-class="opacity-100"
                    leave-to-class="opacity-0" mode="out-in">
                    <!-- Grid View -->
                    <div v-if="effectiveGridViewVisible" key="grid">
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

        <!-- Floating Action Button (Mobile Only) -->
        <button @click.prevent="handleAddEmployee"
            class="lg:hidden fixed right-6 bottom-6 w-14 h-14 rounded-full bg-gradient-to-br from-teal-600 to-emerald-600 text-white shadow-2xl shadow-teal-500/40 flex items-center justify-center z-40 transition-all hover:scale-110 active:scale-95 active:rotate-12 transform"
            aria-label="Add employee">
            <i class="mdi mdi-plus text-3xl"></i>
        </button>
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { useEmployees } from "../composables/useEmployees";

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

const windowWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1024);
const updateWidth = () => {
    if (typeof window !== 'undefined') {
        windowWidth.value = window.innerWidth;
    }
};

const effectiveGridViewVisible = computed(() => {
    return windowWidth.value < 768 ? true : isGridViewVisible.value;
});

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
    if (typeof window !== 'undefined') {
        window.addEventListener('resize', updateWidth);
    }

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

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('resize', updateWidth);
    }
});
</script>

<style>
/* Base Styles */
.filter-select .c-select-control {
    background-color: #f8fafc;
    border-color: #e2e8f0;
    border-radius: 0.5rem;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    transition-property: all;
    transition-duration: 200ms;
}

.filter-select .c-select-control:hover {
    background-color: #ffffff;
    border-color: #0d9488;
}

.filter-select.is-open .c-select-control {
    background-color: #ffffff;
    border-color: #0d9488;
    box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
}

.filter-select .c-select-value,
.filter-select .c-select-search {
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: #334155;
    font-weight: 500;
}

.filter-select .c-select-value.is-placeholder {
    color: #94a3b8;
    font-weight: 400;
}

.filter-select .c-select-arrow {
    color: #94a3b8;
    transition-property: color;
    transition-duration: 150ms;
}

.filter-select:hover .c-select-arrow,
.filter-select.is-open .c-select-arrow {
    color: #0d9488;
}

/* Dark Mode Styles */
html.dark .filter-select .c-select-control,
[data-bs-theme="dark"] .filter-select .c-select-control,
.c-select-options {
    background-color: #0f172a;
    border-color: rgba(51, 65, 85, 0.6);
}

/* html.dark .filter-select .c-select-control:hover,
[data-bs-theme="dark"] .filter-select .c-select-control:hover {
    background-color: #1e293b;
} */

html.dark .filter-select.is-open .c-select-control,
[data-bs-theme="dark"] .filter-select.is-open .c-select-control,
.c-select-options {
    /* background-color: #1e293b; */
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
}

html.dark .filter-select .c-select-value,
html.dark .filter-select .c-select-search,
[data-bs-theme="dark"] .filter-select .c-select-value,
[data-bs-theme="dark"] .filter-select .c-select-search {
    color: #e2e8f0;
}

html.dark .filter-select .c-select-value.is-placeholder,
[data-bs-theme="dark"] .filter-select .c-select-value.is-placeholder {
    color: #64748b;
}
</style>