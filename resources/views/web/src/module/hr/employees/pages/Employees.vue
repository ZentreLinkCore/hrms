<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Loading State -->
        <LoadingState :is-visible="isLoading" message="Loading employees..." />

        <!-- Main Content -->
        <main class="flex-1" :class="{ 'pointer-events-none': isLoading }">
            <div
                class="max-w-[1600px] mx-auto space-y-6"
                :style="{ opacity: isLoading ? 0.4 : 1, transition: 'opacity 0.2s ease' }"
            >
                <!-- Header Section -->
                <EmployeesHeader
                    :total-employees="totalEmployees"
                    :stats-data="statsData"
                    :is-grid-view-visible="isGridViewVisible"
                />

                <!-- Toolbar & Filter Bar -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-3.5 md:p-4">
                    <div class="flex flex-col md:flex-row md:items-center gap-3">
                        <!-- Search Input -->
                        <div class="relative w-full md:w-[320px] lg:w-[400px]">
                            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                            <input
                                v-model="searchQuery"
                                type="search"
                                placeholder="Search employees by name or ID..."
                                class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all duration-200 shadow-2xs"
                            />
                        </div>

                        <!-- Mobile Filter Button -->
                        <div class="flex items-center gap-2 md:hidden">
                            <button
                                type="button"
                                @click="openFilterModal"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                            >
                                <i class="mdi mdi-tune-vertical text-base text-emerald-600"></i>
                                Filters
                            </button>
                        </div>

                        <!-- Desktop Filters & View Switchers -->
                        <div class="hidden md:flex items-center gap-3 flex-1 justify-between">
                            <!-- Dropdown Filters -->
                            <div class="flex items-center gap-2.5">
                                <div class="w-[170px] lg:w-[210px] shrink-0">
                                    <CSelect
                                        :options="filter.units || []"
                                        v-model="selectedUnit"
                                        placeholder="All Units"
                                        clearable
                                        class="w-full"
                                    />
                                </div>
                                <div class="w-[170px] lg:w-[210px] shrink-0">
                                    <CSelect
                                        :options="filter.positions || []"
                                        v-model="selectedPosition"
                                        placeholder="All Positions"
                                        clearable
                                        class="w-full"
                                    />
                                </div>
                                <button
                                    type="button"
                                    @click="openFilterModal"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0"
                                    title="More Filters"
                                >
                                    <i class="mdi mdi-tune-vertical text-sm text-emerald-600"></i>
                                    Advanced
                                </button>
                            </div>

                            <!-- Actions & View Toggles -->
                            <div class="flex items-center gap-2.5 shrink-0">
                                <!-- View Toggle Switcher -->
                                <div class="flex items-center p-1 bg-slate-100 dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-700">
                                    <button
                                        type="button"
                                        @click="isGridViewVisible = false"
                                        :class="[
                                            !isGridViewVisible
                                                ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-xs'
                                                : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200',
                                            'p-1.5 rounded-lg transition-all cursor-pointer'
                                        ]"
                                        title="Table View"
                                    >
                                        <i class="mdi mdi-format-list-bulleted text-base leading-none"></i>
                                    </button>
                                    <button
                                        type="button"
                                        @click="isGridViewVisible = true"
                                        :class="[
                                            isGridViewVisible
                                                ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-xs'
                                                : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200',
                                            'p-1.5 rounded-lg transition-all cursor-pointer'
                                        ]"
                                        title="Grid View"
                                    >
                                        <i class="mdi mdi-view-grid-outline text-base leading-none"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content: Grid or Table View -->
                <transition
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                    mode="out-in"
                >
                    <div v-if="effectiveGridViewVisible" key="grid">
                        <EmployeesGridTemplate
                            :data="employeesStore"
                            :is-loading="isLoading"
                        />
                    </div>
                    <div v-else key="table">
                        <EmployeesTableTemplate
                            :data="employeesStore"
                            :is-loading="isLoading"
                        />
                    </div>
                </transition>
            </div>
        </main>

        <!-- Advanced Filter Modal -->
        <EmployeesFilterModal :data="employeesStore" v-model:show="isModalOpen" />
    </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { useEmployees } from "../composables/useEmployees";

import LoadingState from "@/src/components/LoadingState.vue";
import EmployeesHeader from "../components/employees/EmployeesHeader.vue";
import EmployeesGridTemplate from "../components/employees/EmployeesGridTemplate.vue";
import EmployeesTableTemplate from "../components/employees/EmployeesTableTemplate.vue";
import EmployeesFilterModal from "../components/employees/EmployeesFilterModal.vue";

const employeesStore = useEmployees();
const {
    isLoading,
    employees,
    filter,
    totalEmployees,
    isModalOpen,
    searchQuery,
    selectedUnit,
    selectedPosition
} = employeesStore;

const isGridViewVisible = ref(false);

const windowWidth = ref(typeof window !== "undefined" ? window.innerWidth : 1024);
const updateWidth = () => {
    if (typeof window !== "undefined") {
        windowWidth.value = window.innerWidth;
    }
};

const effectiveGridViewVisible = computed(() => {
    return windowWidth.value < 768 ? true : isGridViewVisible.value;
});

const statsData = ref({
    active: 0,
    departments: 0,
    newThisMonth: 0
});

watch(isGridViewVisible, (val) => {
    if (typeof localStorage !== "undefined") {
        localStorage.setItem("isEmployeesGridView", String(val));
    }
});

const openFilterModal = () => {
    isModalOpen.value = true;
};

// Calculate stats when employee data loads
watch(
    () => employees.value?.data,
    (employeesData) => {
        if (employeesData && Array.isArray(employeesData)) {
            statsData.value.active = employeesData.filter(
                (emp) => String(emp.status_str || "").toLowerCase() === "active" || emp.status === 1
            ).length;

            const uniqueDepts = new Set(employeesData.map((emp) => emp.unit).filter(Boolean));
            statsData.value.departments = uniqueDepts.size;

            statsData.value.newThisMonth = employeesData.filter((emp) => {
                if (!emp.created_at) return false;
                const date = new Date(emp.created_at);
                const now = new Date();
                return date.getMonth() === now.getMonth() && date.getFullYear() === now.getFullYear();
            }).length;
        }
    },
    { immediate: true, deep: true }
);

onMounted(() => {
    if (typeof window !== "undefined") {
        window.addEventListener("resize", updateWidth);
    }

    if (typeof localStorage !== "undefined") {
        const savedView = localStorage.getItem("isEmployeesGridView");
        if (savedView !== null) {
            isGridViewVisible.value = savedView === "true";
        }
    }
});

onUnmounted(() => {
    if (typeof window !== "undefined") {
        window.removeEventListener("resize", updateWidth);
    }
});
</script>