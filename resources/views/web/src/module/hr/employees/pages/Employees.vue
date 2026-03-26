<template>
    <div class="relative flex-1 flex flex-col">
        <!-- Loading State using LoadingState.vue -->
        <LoadingState :is-visible="employeesStore.isLoading.value" message="Loading employees..." />

        <!-- Main Content -->
        <main v-show="!employeesStore.isLoading.value" class="flex-1 p-4 md:p-6 lg:p-8">
            <div class="max-w-[1600px] mx-auto space-y-6">
                <!-- Header Section -->
                <employees-header :totalEmployees="totalEmployees" :isGridViewVisible="isGridViewVisible"
                    @update:toggle="toggleGridView" @add-employee="handleAddEmployee" @open-filter="openFilterModal" />

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-5 hover:shadow-lg transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Total Employees</p>
                                <p class="text-2xl font-bold text-slate-900 dark:text-white mt-2">{{ totalEmployees }}
                                </p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                <i class="mdi mdi-account-group text-2xl text-blue-600 dark:text-blue-400"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-5 hover:shadow-lg transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Active</p>
                                <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-2">{{
                                    statsData.active }}</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                <i class="mdi mdi-check-circle text-2xl text-green-600 dark:text-green-400"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-5 hover:shadow-lg transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Departments</p>
                                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400 mt-2">{{
                                    statsData.departments }}</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                <i class="mdi mdi-domain text-2xl text-purple-600 dark:text-purple-400"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-5 hover:shadow-lg transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    New This Month</p>
                                <p class="text-2xl font-bold text-orange-600 dark:text-orange-400 mt-2">{{
                                    statsData.newThisMonth }}</p>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                                <i class="mdi mdi-account-plus text-2xl text-orange-600 dark:text-orange-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employees List Card -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    <!-- Grid View -->
                    <div v-if="isGridViewVisible" class="p-6">
                        <employees-grid-template :data="employeesStore" :isLoading="employeesStore.isLoading.value" />
                    </div>

                    <!-- Table View -->
                    <div v-else>
                        <employees-table-template :data="employeesStore" :isLoading="employeesStore.isLoading.value" />
                    </div>
                </div>
            </div>
        </main>

        <!-- Filter Modal -->
        <employees-filter-modal :data="employeesStore" v-model:show="employeesStore.isModalOpen.value" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useEmployees } from "../script/useEmployees";

// Components
import LoadingState from "@/src/components/LoadingState.vue";

// Employees Components
import EmployeesHeader from "../components/employees/EmployeesHeader.vue";
import EmployeesGridTemplate from "../components/employees/EmployeesGridTemplate.vue";
import EmployeesTableTemplate from "../components/employees/EmployeesTableTemplate.vue";
import EmployeesFilterModal from "../components/employees/EmployeesFilterModal.vue";

const employeesStore = useEmployees();

const totalEmployees = computed(() => employeesStore.totalEmployees.value);

const isGridViewVisible = ref(true);

// Mock stats data - Replace with real data from API
const statsData = ref({
    active: 0,
    departments: 0,
    newThisMonth: 0
});

const toggleGridView = () => {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
};

const handleAddEmployee = () => {
    // Implement add employee logic
    console.log('Add employee clicked');
};

const openFilterModal = () => {
    employeesStore.isModalOpen.value = true;
};

onMounted(() => {
    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }

    // Calculate stats from employee data
    if (employeesStore.employees.value.data) {
        statsData.value.active = employeesStore.employees.value.data.filter(emp => emp.status_str === 'active').length;

        // Count unique departments/units
        const uniqueDepts = new Set(employeesStore.employees.value.data.map(emp => emp.unit).filter(Boolean));
        statsData.value.departments = uniqueDepts.size;

        // Mock new this month - replace with actual logic
        statsData.value.newThisMonth = Math.floor(Math.random() * 10);
    }
});
</script>