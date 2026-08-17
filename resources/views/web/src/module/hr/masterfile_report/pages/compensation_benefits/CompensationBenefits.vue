<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading compensation & benefits report..." />

        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Compensation &amp; Benefits Report"
            description="Masterfile report detailing base salaries, compensation schedules, and statutory government registration numbers (SSS, PhilHealth, HDMF, TIN, Bank Account)."
            icon-class="mdi-cash-multiple"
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
                    <form @submit.prevent="filterEmpCompBen(searchQuery, 'search')" class="relative flex-1 min-w-[220px] max-w-sm sm:w-72">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Search name, ID, position, unit, salary..."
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
                            @change="filterEmpCompBen($event.target.value, 'entries')">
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
                            @change="filterEmpCompBen($event.target.value, 'sort')">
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
                        @click="exportCompBen">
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
                <table class="w-full text-left text-xs border-collapse min-w-[1200px]">
                    <thead>
                        <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-4 sticky left-0 z-10 bg-slate-50 dark:bg-slate-900">Emp ID</th>
                            <th class="py-3.5 px-4">Employee Name</th>
                            <th class="py-3.5 px-3 text-center">Job Level</th>
                            <th class="py-3.5 px-4">Position</th>
                            <th class="py-3.5 px-4">Classification</th>
                            <th class="py-3.5 px-3 text-center">Hire Date</th>
                            <th class="py-3.5 px-3 text-center">Regular Date</th>
                            <th class="py-3.5 px-4 text-right">Monthly Base Salary</th>
                            <th class="py-3.5 px-3 text-center">SSS No.</th>
                            <th class="py-3.5 px-3 text-center">PhilHealth No.</th>
                            <th class="py-3.5 px-3 text-center">Pag-IBIG No.</th>
                            <th class="py-3.5 px-3 text-center">TIN No.</th>
                            <th class="py-3.5 px-3 text-center">Bank Account</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        <tr
                            v-for="emp in compben.data"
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

                            <!-- Job Level -->
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span v-if="emp.joblvl" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                    {{ emp.joblvl }}
                                </span>
                                <span v-else class="text-slate-400">-</span>
                            </td>

                            <!-- Position -->
                            <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-200 whitespace-nowrap">
                                {{ emp.position || '-' }}
                            </td>

                            <!-- Classification -->
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap font-medium">
                                {{ emp.unit || '-' }}
                            </td>

                            <!-- Hire Date -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ emp.hire_date || '-' }}
                            </td>

                            <!-- Regular Date -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ emp.regular_date || '-' }}
                            </td>

                            <!-- Monthly Salary (Monospace Currency) -->
                            <td class="py-3 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400 font-mono text-xs whitespace-nowrap">
                                ₱{{ formatCurrency(emp.salary) }}
                            </td>

                            <!-- SSS No. (Statutory Monospace) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ emp.sss_no || '-' }}
                            </td>

                            <!-- PhilHealth No. (Statutory Monospace) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ emp.philhealth_no || '-' }}
                            </td>

                            <!-- Pag-IBIG No. (Statutory Monospace) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ emp.hdmf_no || '-' }}
                            </td>

                            <!-- TIN No. (Statutory Monospace) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ emp.tin_no || '-' }}
                            </td>

                            <!-- Bank Account (Statutory Monospace) -->
                            <td class="py-3 px-3 text-center font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ emp.bank_acc_no || '-' }}
                            </td>
                        </tr>

                        <tr v-if="!compben.data || compben.data.length === 0">
                            <td colspan="13" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="mdi mdi-account-search-outline text-3xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="font-semibold">No compensation records found matching the filters.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Controls -->
        <Pagination
            v-if="compben.data && compben.data.length > 0"
            :data="compben"
            :current-page="compben.current_page ?? 1"
            :total-pages="compben.last_page ?? 1"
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
                    Employee Compensation &amp; Benefits Report
                </p>
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 10px;">
                <thead>
                    <tr style="background-color: #f1f5f9;">
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">EmpID</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">Employee Name</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">Job Level</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">Position</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: left;">Classification</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: right;">Base Salary</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">SSS No.</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">PhilHealth</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">Pag-IBIG</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">TIN</th>
                        <th style="border: 1px solid #cbd5e1; padding: 4px; text-align: center;">Bank Account</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in compben.data" :key="emp.id">
                        <td style="padding: 4px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.empid }}</td>
                        <td style="padding: 4px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.fullname }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.joblvl }}</td>
                        <td style="padding: 4px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.position }}</td>
                        <td style="padding: 4px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.unit }}</td>
                        <td style="padding: 4px; text-align: right; border: 1px solid #cbd5e1;">{{ formatCurrency(emp.salary) }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.sss_no }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.philhealth_no }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.hdmf_no }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.tin_no }}</td>
                        <td style="padding: 4px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.bank_acc_no }}</td>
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
    { label: "Compensation & Benefits" },
];

const isLoading = ref(false);
const compben = ref({ data: [] });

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
const exportCompBen = () => {
    if (proxy?.$exportTable) {
        proxy.$exportTable("printTable", "Employee Compensation Benefits.xlsx", "compensation");
    }
};

function formatCurrency(amount) {
    if (!amount) return "0.00";
    return Number(amount).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function getCompBenefits(params = {}) {
    isLoading.value = true;
    try {
        const res = await http.get("api/hr/masterFileReports/compBenefits", { params });
        compben.value = res.data.compbenefits ?? { data: [] }; // key: compbenefits (matches controller)
    } catch (err) {
        console.error("Error fetching compensation benefits report:", err);
    } finally {
        isLoading.value = false;
    }
}

const entriesPerPage = ref('10');
const searchQuery = ref('');
const sortDirection = ref('');
const filterCompBen = ref({});
let debounceTimer = null;

function onSearchInput() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterEmpCompBen(searchQuery.value, 'search');
    }, 350);
}

function clearSearch() {
    searchQuery.value = '';
    filterEmpCompBen('', 'search');
}

async function changePage(page) {
    let filterValue = filterCompBen.value;
    await getCompBenefits({ page, ...filterValue });
}

const filterEmpCompBen = async (filter, type) => {
    filterCompBen.value[type] = filter;
    if (type === 'entries') entriesPerPage.value = filter;
    if (type === 'sort') sortDirection.value = filter;
    let filterValue = filterCompBen.value;
    await getCompBenefits({ ...filterValue, page: 1 });
}

onMounted(() => {
    getCompBenefits();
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