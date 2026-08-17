<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading employment history report..." />

        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Employment History Report"
            description="Directory report recording prior external work experience, past company tenures, job positions, and professional backgrounds."
            icon-class="mdi-history"
            :breadcrumbs="breadcrumbs"
        >
            <template #actions>
                <router-link
                    to="/hr/employment-record"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/20 transition-all cursor-pointer"
                >
                    <i class="mdi mdi-arrow-left text-sm"></i>
                    <span>All Records</span>
                </router-link>
            </template>
        </HeaderBanner>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm p-3 md:p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <!-- Left: Search, Entries & Sort -->
                <div class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                    <!-- Search Input -->
                    <form @submit.prevent="filterEmpHistory(filter.search, 'search')" class="relative flex-1 min-w-[220px] max-w-sm sm:w-72">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                        <input
                            v-model="filter.search"
                            type="search"
                            placeholder="Search name, ID, company, position..."
                            class="w-full h-9.5 pl-8.5 pr-7.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all outline-none shadow-2xs"
                            @input="onSearchInput" />
                        <button
                            v-if="filter.search"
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
                            @change="filterEmpHistory($event.target.value, 'entries')">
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
                        <select :value="filter.sort" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
                            @change="filterEmpHistory($event.target.value, 'sort')">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>
                </div>

                <!-- Right: View Toggle, Print & Export -->
                <div class="flex items-center gap-2 shrink-0">
                    <!-- View Toggle -->
                    <div class="h-9.5 inline-flex items-center bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700/80 rounded-xl p-0.5 shadow-2xs">
                        <button
                            type="button"
                            :class="[
                                'h-8 px-2.5 rounded-lg text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1',
                                isGridViewVisible ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                            ]"
                            @click="isGridViewVisible = true">
                            <i class="mdi mdi-view-grid-outline text-sm"></i>
                            <span class="hidden sm:inline">Grid</span>
                        </button>
                        <button
                            type="button"
                            :class="[
                                'h-8 px-2.5 rounded-lg text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1',
                                !isGridViewVisible ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-slate-500 hover:text-slate-800 dark:text-slate-400'
                            ]"
                            @click="isGridViewVisible = false">
                            <i class="mdi mdi-format-list-bulleted text-sm"></i>
                            <span class="hidden sm:inline">Table</span>
                        </button>
                    </div>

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
                        @click="exportEmpHistory">
                        <i class="mdi mdi-file-excel text-emerald-600 text-sm"></i>
                        <span>Export</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Render Card Grid View -->
        <div v-if="isGridViewVisible" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
                v-for="emp in workexperience.data"
                :key="emp.id"
                class="rounded-2xl border border-slate-200/70 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between"
            >
                <div>
                    <!-- Employee Profile Header -->
                    <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100 dark:border-slate-700/60">
                        <div class="h-11 w-11 rounded-xl ring-2 ring-slate-100 dark:ring-slate-700 shadow-xs overflow-hidden shrink-0">
                            <img
                                class="w-full h-full object-cover"
                                :src="emp.profile ? (emp.profile.startsWith('http') || emp.profile.startsWith('/') ? emp.profile : `/assets/images/profile/${emp.profile}`) : '/assets/images/profile/default.webp'"
                                alt="Profile"
                            />
                        </div>
                        <div class="min-w-0">
                            <span class="inline-flex items-center font-mono text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 px-1.5 py-0.5 rounded border border-slate-200/60 dark:border-slate-600">
                                {{ emp.empid }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate mt-0.5">
                                {{ emp.fullname }}
                            </h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                {{ emp.position || emp.unit || 'Employee' }}
                            </p>
                        </div>
                    </div>

                    <!-- Work Experience Details List -->
                    <div class="mt-4 space-y-2.5">
                        <div
                            v-for="(work, wIdx) in emp.workexperience"
                            :key="wIdx"
                            class="rounded-xl bg-slate-50 dark:bg-slate-900/60 p-3 border border-slate-200/60 dark:border-slate-700/60 text-xs"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-teal-700 dark:text-teal-400 uppercase tracking-wider text-[10px]">
                                    {{ work.position || 'Role' }}
                                </span>
                                <span class="font-mono text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                                    {{ work.from || '-' }} - {{ work.to || '-' }}
                                </span>
                            </div>
                            <p class="font-semibold text-slate-900 dark:text-white mt-1">
                                {{ work.company || '-' }}
                            </p>
                            <p v-if="work.address" class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                {{ work.address }}
                            </p>
                        </div>

                        <div v-if="!emp.workexperience || emp.workexperience.length === 0" class="text-center py-4 text-xs text-slate-400">
                            No external employment history attached.
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="!workexperience.data || workexperience.data.length === 0" class="col-span-full py-12 text-center text-sm text-slate-500">
                <i class="mdi mdi-history text-3xl text-slate-300 dark:text-slate-600 block mb-2"></i>
                No employment history records found.
            </div>
        </div>

        <!-- Render Table View (with drag-to-scroll) -->
        <div v-else class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm overflow-hidden">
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
                            <th class="py-3.5 px-4">Past Position</th>
                            <th class="py-3.5 px-6">Company / Employer</th>
                            <th class="py-3.5 px-4 text-center">Period Covered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        <template v-for="emp in workexperience.data" :key="emp.id">
                            <tr
                                v-for="(work, wIdx) in (emp.workexperience && emp.workexperience.length > 0 ? emp.workexperience : [{}])"
                                :key="`${emp.id}-${wIdx}`"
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

                                <!-- Past Position -->
                                <td class="py-3 px-4 text-slate-700 dark:text-slate-300 whitespace-nowrap font-medium">
                                    <span v-if="work.position" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-400 border border-teal-100 dark:border-teal-800/40">
                                        {{ work.position }}
                                    </span>
                                    <span v-else class="text-slate-400">-</span>
                                </td>

                                <!-- Company -->
                                <td class="py-3 px-6 text-slate-800 dark:text-slate-200 font-medium">
                                    {{ work.company || '-' }}
                                </td>

                                <!-- Period Covered -->
                                <td class="py-3 px-4 text-center font-mono text-xs font-semibold text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                    {{ work.from || '-' }} - {{ work.to || '-' }}
                                </td>
                            </tr>
                        </template>

                        <tr v-if="!workexperience.data || workexperience.data.length === 0">
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="mdi mdi-history text-3xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="font-semibold">No employment history records found matching filters.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Controls -->
        <Pagination
            v-if="workexperience.data && workexperience.data.length > 0"
            :data="workexperience"
            :current-page="workexperience.current_page ?? 1"
            :total-pages="workexperience.last_page ?? 1"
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
                    Employment History Report
                </p>
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px;">
                <thead>
                    <tr style="background-color: #f1f5f9;">
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">EmpID</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Employee Name</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Position</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Company</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">From - To</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="emp in workexperience.data" :key="emp.id">
                        <tr v-for="(work, wIdx) in (emp.workexperience && emp.workexperience.length > 0 ? emp.workexperience : [{}])" :key="`${emp.id}-${wIdx}`">
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.empid }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.fullname }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ work.position }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ work.company }}</td>
                            <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ work.from }} - {{ work.to }}</td>
                        </tr>
                    </template>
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
    { label: "Employment Records", to: "/hr/employment-record" },
    { label: "Employment History" },
];

const isLoading = ref(false);
const isGridViewVisible = ref(false);
const workexperience = ref({ data: [] });

const filter = ref({
    search: '',
    sort: '',
    entries: 10
});
const entriesPerPage = ref('10');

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
const exportEmpHistory = () => {
    if (proxy?.$exportTable) {
        proxy.$exportTable("printTable", "Employment History.xlsx", "employment_history");
    }
};

async function getEmploymentHistory(params = {}) {
    isLoading.value = true;
    try {
        const res = await http.get("api/hr/employmentHistory", { params });
        workexperience.value = res.data.workexperience ?? { data: [] };
    } catch (err) {
        console.error("Error fetching employment history report:", err);
    } finally {
        isLoading.value = false;
    }
}

let debounceTimer = null;

function onSearchInput() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterEmpHistory(filter.value.search, 'search');
    }, 350);
}

function clearSearch() {
    filter.value.search = '';
    filterEmpHistory('', 'search');
}

async function changePage(page) {
    await getEmploymentHistory({ page, ...filter.value });
}

const filterEmpHistory = async (filterValue, type) => {
    filter.value[type] = filterValue;
    if (type === 'entries') entriesPerPage.value = filterValue;
    await getEmploymentHistory({ ...filter.value, page: 1 });
}

onMounted(() => {
    getEmploymentHistory();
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