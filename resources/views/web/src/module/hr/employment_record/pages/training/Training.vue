<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading trainings report..." />

        <!-- Global Portal Header Banner -->
        <HeaderBanner
            portal="hr"
            title="Trainings Taken Report"
            description="Directory report recording internal and external corporate trainings, seminars, technical bootcamps, and workshops."
            icon-class="mdi-certificate-outline"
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
                    <form @submit.prevent="filterEmpTrainings(filter.search, 'search')" class="relative flex-1 min-w-[220px] max-w-sm sm:w-72">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                        <input
                            v-model="filter.search"
                            type="search"
                            placeholder="Search name, ID, training, facilitator, org..."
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
                            @change="filterEmpTrainings($event.target.value, 'entries')">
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
                            @change="filterEmpTrainings($event.target.value, 'sort')">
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
                        @click="exportTrainings">
                        <i class="mdi mdi-file-excel text-emerald-600 text-sm"></i>
                        <span>Export</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Render Card Grid View -->
        <div v-if="isGridViewVisible" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
                v-for="emp in trainings.data"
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

                    <!-- Trainings Details List -->
                    <div class="mt-4 space-y-2.5">
                        <div
                            v-for="(train, tIdx) in emp.trainingstaken"
                            :key="tIdx"
                            class="rounded-xl bg-slate-50 dark:bg-slate-900/60 p-3 border border-slate-200/60 dark:border-slate-700/60 text-xs"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-violet-700 dark:text-violet-400 uppercase tracking-wider text-[10px]">
                                    {{ train.issueorg || 'Training' }}
                                </span>
                                <span class="font-mono text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                                    {{ train.date || '-' }}
                                </span>
                            </div>
                            <p class="font-semibold text-slate-900 dark:text-white mt-1">
                                {{ train.description || '-' }}
                            </p>
                            <p v-if="train.facilitator" class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                Facilitator: <span class="font-medium text-slate-700 dark:text-slate-300">{{ train.facilitator }}</span>
                            </p>
                        </div>

                        <div v-if="!emp.trainingstaken || emp.trainingstaken.length === 0" class="text-center py-4 text-xs text-slate-400">
                            No training records attached.
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="!trainings.data || trainings.data.length === 0" class="col-span-full py-12 text-center text-sm text-slate-500">
                <i class="mdi mdi-certificate-outline text-3xl text-slate-300 dark:text-slate-600 block mb-2"></i>
                No training records found.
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
                            <th class="py-3.5 px-4">Training Description</th>
                            <th class="py-3.5 px-4">Issuing Organization</th>
                            <th class="py-3.5 px-4">Facilitator</th>
                            <th class="py-3.5 px-4 text-center">Date Taken</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        <template v-for="emp in trainings.data" :key="emp.id">
                            <tr
                                v-for="(train, tIdx) in (emp.trainingstaken && emp.trainingstaken.length > 0 ? emp.trainingstaken : [{}])"
                                :key="`${emp.id}-${tIdx}`"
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

                                <!-- Description -->
                                <td class="py-3 px-4 text-slate-800 dark:text-slate-200 font-medium">
                                    {{ train.description || '-' }}
                                </td>

                                <!-- Org -->
                                <td class="py-3 px-4 text-slate-700 dark:text-slate-300 font-medium">
                                    <span v-if="train.issueorg" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-violet-50 dark:bg-violet-950/40 text-violet-700 dark:text-violet-400 border border-violet-100 dark:border-violet-800/40">
                                        {{ train.issueorg }}
                                    </span>
                                    <span v-else class="text-slate-400">-</span>
                                </td>

                                <!-- Facilitator -->
                                <td class="py-3 px-4 text-slate-700 dark:text-slate-300">
                                    {{ train.facilitator || '-' }}
                                </td>

                                <!-- Date -->
                                <td class="py-3 px-4 text-center font-mono text-xs font-semibold text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                    {{ train.date || '-' }}
                                </td>
                            </tr>
                        </template>

                        <tr v-if="!trainings.data || trainings.data.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="mdi mdi-certificate-outline text-3xl text-slate-300 dark:text-slate-600"></i>
                                    <span class="font-semibold">No training records found matching filters.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Controls -->
        <Pagination
            v-if="trainings.data && trainings.data.length > 0"
            :data="trainings"
            :current-page="trainings.current_page ?? 1"
            :total-pages="trainings.last_page ?? 1"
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
                    Trainings Taken Report
                </p>
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px;">
                <thead>
                    <tr style="background-color: #f1f5f9;">
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">EmpID</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Employee Name</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Description</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Issuing Organization</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: left;">Facilitator</th>
                        <th style="border: 1px solid #cbd5e1; padding: 5px; text-align: center;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="emp in trainings.data" :key="emp.id">
                        <tr v-for="(train, tIdx) in (emp.trainingstaken && emp.trainingstaken.length > 0 ? emp.trainingstaken : [{}])" :key="`${emp.id}-${tIdx}`">
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.empid }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ emp.fullname }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ train.description }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ train.issueorg }}</td>
                            <td style="padding: 5px; text-align: left; border: 1px solid #cbd5e1;">{{ train.facilitator }}</td>
                            <td style="padding: 5px; text-align: center; border: 1px solid #cbd5e1;">{{ train.date }}</td>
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
    { label: "Trainings Taken" },
];

const isLoading = ref(false);
const isGridViewVisible = ref(false);
const trainings = ref({ data: [] });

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
const exportTrainings = () => {
    if (proxy?.$exportTable) {
        proxy.$exportTable("printTable", "Trainings.xlsx", "trainings");
    }
};

async function getTrainings(params = {}) {
    isLoading.value = true;
    try {
        const res = await http.get("api/hr/trainings", { params });
        trainings.value = res.data.trainings ?? { data: [] };
    } catch (err) {
        console.error("Error fetching trainings report:", err);
    } finally {
        isLoading.value = false;
    }
}

let debounceTimer = null;

function onSearchInput() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterEmpTrainings(filter.value.search, 'search');
    }, 350);
}

function clearSearch() {
    filter.value.search = '';
    filterEmpTrainings('', 'search');
}

async function changePage(page) {
    await getTrainings({ page, ...filter.value });
}

const filterEmpTrainings = async (filterValue, type) => {
    filter.value[type] = filterValue;
    if (type === 'entries') entriesPerPage.value = filterValue;
    await getTrainings({ ...filter.value, page: 1 });
}

onMounted(() => {
    getTrainings();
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