<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading resigned employees report..." />

        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Resigned Employees Report"
            description="Historical audit register logging separated personnel, original onboarding hire dates, effective separation dates, and departments."
            icon-class="mdi-account-arrow-right-outline"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <router-link
                    to="/hr/masterfile-report"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/20 transition-all cursor-pointer"
                >
                    <i class="mdi mdi-arrow-left text-sm"></i>
                    <span>All Reports</span>
                </router-link>
            </template>
        </HeaderBanner>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <!-- Left: Search, Entries & Sort -->
                <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                    <!-- Search Input -->
                    <form @submit.prevent="filterEmpResignee(searchQuery, 'search')" class="relative flex-1 min-w-[220px] max-w-sm sm:w-72">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Search name, ID, position, unit, reason..."
                            class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                            @input="onSearchInput" />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
                            @click="clearSearch">
                            <i class="mdi mdi-close-circle text-sm"></i>
                        </button>
                    </form>

                    <!-- Entries Selector -->
                    <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">Show</span>
                        <select :value="entriesPerPage" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer pr-1"
                            @change="filterEmpResignee($event.target.value, 'entries')">
                            <option value="10">10 Rows</option>
                            <option value="20">20 Rows</option>
                            <option value="30">30 Rows</option>
                            <option value="50">50 Rows</option>
                            <option value="100">100 Rows</option>
                            <option value="500">500 Rows</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="h-9.5 flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl px-2.5 border border-slate-200/80 dark:border-slate-700/80 shadow-2xs shrink-0">
                        <i class="mdi mdi-sort-alphabetical-variant text-slate-400 dark:text-slate-500 text-sm"></i>
                        <select :value="sortDirection" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                            @change="filterEmpResignee($event.target.value, 'sort')">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>
                </div>

                <!-- Right: Print & Export Actions -->
                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer shadow-2xs"
                        @click="printContent('printTable')">
                        <i class="mdi mdi-printer text-slate-500 dark:text-slate-400 text-sm"></i>
                        <span>Print</span>
                    </button>

                    <button
                        type="button"
                        class="h-9.5 inline-flex items-center justify-center gap-1.5 px-3.5 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:text-emerald-700 dark:hover:text-emerald-400 hover:border-emerald-200/80 transition-all cursor-pointer shadow-2xs"
                        @click="exportResigned">
                        <i class="mdi mdi-file-excel text-emerald-600 text-sm"></i>
                        <span>Export</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Report Table with Drag-to-Scroll -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm overflow-hidden">
            <div
                ref="tableContainer"
                class="overflow-x-auto cursor-grab active:cursor-grabbing select-none scrollbar-thin"
                @mousedown="startDrag"
            >
                <table class="w-full text-left text-xs border-collapse min-w-[950px]">
                    <thead>
                        <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-4 sticky left-0 z-10 bg-slate-50 dark:bg-slate-900">Emp ID</th>
                            <th class="py-3.5 px-4">Employee Name</th>
                            <th class="py-3.5 px-4">Classification / Unit</th>
                            <th class="py-3.5 px-3 text-center">Hire Date</th>
                            <th class="py-3.5 px-3 text-center">Separation Date</th>
                            <th class="py-3.5 px-3 text-center">Tenure</th>
                            <th class="py-3.5 px-4 text-center">Separation Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        <tr
                            v-for="emp in resignee.data"
                            :key="emp.id"
                            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors group"
                        >
                            <!-- Emp ID (Sticky) -->
                            <td class="py-3 px-4 sticky left-0 z-1 bg-white dark:bg-slate-800 group-hover:bg-slate-50/70 dark:group-hover:bg-slate-700/30 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/60 px-2 py-0.5 rounded-md border border-slate-200 dark:border-slate-600">
                                    {{ emp.empid }}
                                </span>
                            </td>

                            <!-- Employee Name -->
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                {{ emp.fullname }}
                            </td>

                            <!-- Classification / Unit -->
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap font-medium">
                                {{ emp.unit || '-' }}
                            </td>

                            <!-- Hire Date -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ emp.hire_date || '-' }}
                            </td>

                            <!-- Separation Date (Rose Accent) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-rose-600 dark:text-rose-400 whitespace-nowrap">
                                {{ emp.separation_date || '-' }}
                            </td>

                            <!-- Tenure -->
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-0.5 rounded text-[10px]">
                                    {{ emp.years_of_service ?? 0 }} yrs
                                </span>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    {{ emp.status_name || 'Resigned' }}
                                </span>
                            </td>
                        </tr>

                        <tr v-if="!resignee.data || resignee.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="mdi mdi-account-search-outline text-3xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="font-semibold">No resigned employees found matching the filters.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Controls -->
        <Pagination
            v-if="resignee.data && resignee.data.length > 0"
            :data="resignee"
            :current-page="resignee.current_page ?? 1"
            :total-pages="resignee.last_page ?? 1"
            :is-loading="isLoading"
            @page-changed="changePage"
        />

        <!-- Hidden container optimized for Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Arial, sans-serif; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 12px;">
                <p style="text-align: center; font-size: 18px; font-weight: bold; margin: 0;">
                    Start Up Builder Software Solutions Inc.
                </p>
                <p style="text-align: center; font-size: 12px; color: #555; margin: 2px 0 0 0;">
                    Mandaue City, Cebu
                </p>
                <p style="font-weight: bold; font-size: 14px; text-align: center; margin: 10px 0 0 0; text-transform: uppercase;">
                    Resigned Employees Report
                </p>
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px;">
                <thead>
                    <tr style="background-color: #f1f5f9;">
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">EmpID</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Employee Name</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Classification</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">Hire Date</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">Separation Date</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">Years Service</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in resignee.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.hire_date }}</td>
                        <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.separation_date }}</td>
                        <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.years_of_service }}</td>
                        <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.status_name }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import Toast from "primevue/toast";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";

const breadcrumbs = [
    { label: "HR Access", to: "/hr/dashboard" },
    { label: "Masterfile Reports", to: "/hr/masterfile-report" },
    { label: "Resigned Employees" },
];

const isLoading = ref(false);
const resignee = ref({ data: [] });

const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
    if (!tableContainer.value) return;
    if (e.target.closest("select") || e.target.closest("input") || e.target.closest("button") || e.target.closest("a")) return;
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;

    const onMouseMove = (moveEvent) => {
        if (!isDragging || !tableContainer.value) return;
        moveEvent.preventDefault();
        const x = moveEvent.pageX - tableContainer.value.offsetLeft;
        const walk = (x - startX) * 1.5;
        tableContainer.value.scrollLeft = scrollLeft - walk;
    };

    const onMouseUp = () => {
        isDragging = false;
        window.removeEventListener("mousemove", onMouseMove);
        window.removeEventListener("mouseup", onMouseUp);
    };

    window.addEventListener("mousemove", onMouseMove);
    window.addEventListener("mouseup", onMouseUp);
}

const printContent = inject('printContent', (id) => window.print());

const { proxy } = getCurrentInstance() || {};
const exportResigned = () => {
    if (proxy?.$exportTable) {
        proxy.$exportTable("printTable", "Resigned Employees.xlsx", "resigned");
    }
};

async function getResignee(params = {}) {
    isLoading.value = true;
    try {
        const res = await http.get("api/hr/masterFileReports/resignee", { params });
        resignee.value = res.data.resignee ?? { data: [] };
    } catch (err) {
        console.error("Error fetching resigned report:", err);
    } finally {
        isLoading.value = false;
    }
}

const entriesPerPage = ref('10');
const searchQuery = ref('');
const sortDirection = ref('');
const filterResignee = ref({});
let debounceTimer = null;

function onSearchInput() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterEmpResignee(searchQuery.value, 'search');
    }, 350);
}

function clearSearch() {
    searchQuery.value = '';
    filterEmpResignee('', 'search');
}

async function changePage(page) {
    let filterValue = filterResignee.value;
    await getResignee({ page, ...filterValue });
}

const filterEmpResignee = async (filter, type) => {
    filterResignee.value[type] = filter;
    if (type === 'entries') entriesPerPage.value = filter;
    if (type === 'sort') sortDirection.value = filter;
    let filterValue = filterResignee.value;
    await getResignee({ ...filterValue, page: 1 });
}

onMounted(() => {
    getResignee();
});
</script>

<style scoped>
.print-only {
    display: none;
}
@media print {
    .print-only {
        display: block !important;
    }
}
</style>