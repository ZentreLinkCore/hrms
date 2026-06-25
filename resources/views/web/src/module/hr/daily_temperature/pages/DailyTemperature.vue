<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading report..." />

        <!-- Back Navigation & Breadcrumbs -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm">
                    <li>
                        <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                            <i class="mdi mdi-home text-base"></i>
                        </a>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">HR</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Daily Temperature</span>
                    </li>
                </ol>
            </nav>

            <button @click="goBack"
                class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors group">
                <i class="fa fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
                Back
            </button>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/65 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg dark:border-slate-700 mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-emerald-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/hr_daily_temp.webp" alt="Daily Temperature" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Daily <span class="text-teal-400">Temperature</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            Informs employees of the current temperature, expected highs and lows, and significant weather events, helping them plan their attire and activities for the day.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries, Sort, and Date Range Filter -->
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Entries Selector -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                        <select v-model="entriesPerPage" @change="filterDailyTemperature(entriesPerPage, 'entries')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="10">10 Entries</option>
                            <option value="20">20 Entries</option>
                            <option value="30">30 Entries</option>
                            <option value="50">50 Entries</option>
                            <option value="100">100 Entries</option>
                            <option value="500">500 Entries</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sort</span>
                        <select v-model="filter.sort" @change="filterDailyTemperature(filter.sort, 'sort')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>

                    <!-- Divider -->
                    <div class="hidden lg:block w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1"></div>

                    <!-- Date Range Filter -->
                    <div class="flex flex-wrap items-center gap-2">
                        <VDatePicker
                            v-model:value="dateFrom"
                            valueType="format"
                            format="YYYY-MM-DD"
                            :placeholder="'Date From'"
                            inputClass="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer !h-[32px]"
                        />
                        <span class="text-xs text-slate-400 dark:text-slate-500 font-semibold">to</span>
                        <VDatePicker
                            v-model:value="dateTo"
                            valueType="format"
                            format="YYYY-MM-DD"
                            :placeholder="'Date To'"
                            inputClass="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer !h-[32px]"
                        />
                        <button @click="applyDateFilter"
                                class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all shadow-sm cursor-pointer h-[32px]">
                            <i class="fa fa-filter"></i>
                            <span>Apply</span>
                        </button>
                    </div>
                </div>

                <!-- Right: Search, Print & Export -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full lg:w-auto">
                    <!-- Search Input -->
                    <form @submit.prevent="filterDailyTemperature(filter.search, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="filter.search" type="search" placeholder="Search report..."
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="printContent('printTable')">
                            <i class="fas fa-print text-slate-400"></i>
                            <span>Print</span>
                        </button>
                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="exportDailyTemperature">
                            <i class="fas fa-file-excel text-emerald-600 dark:text-emerald-500"></i>
                            <span>Export</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap">EmpID</th>
                        <th class="px-6 py-3 whitespace-nowrap">Employee Name</th>
                        <th class="px-6 py-3 whitespace-nowrap">Classification</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Date</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Temperature</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="emp in dailytemp.data" :key="emp.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap" v-html="highlightMatch(emp.empid)"></td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white whitespace-nowrap" v-html="highlightMatch(emp.fullname)"></td>
                        <td class="px-6 py-4 font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap" v-html="highlightMatch(emp.unit)"></td>
                        <td class="px-6 py-4 text-center font-mono text-[11px] whitespace-nowrap text-slate-600 dark:text-slate-400" v-html="highlightMatch(emp.date)"></td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold font-mono border',
                                parseFloat(emp.temp) >= 37.5 
                                    ? 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-200/50 dark:border-rose-800/30' 
                                    : 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-200/50 dark:border-emerald-800/30'
                            ]">
                                <i :class="parseFloat(emp.temp) >= 37.5 ? 'fas fa-thermometer-full text-rose-500' : 'fas fa-thermometer-half text-emerald-500'"></i>
                                <span v-html="highlightMatch(emp.temp)"></span>°C
                            </span>
                        </td>
                    </tr>
                    <tr v-if="!dailytemp.data || dailytemp.data.length === 0">
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No temperature records found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="dailytemp.data && dailytemp.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ dailytemp.from || 0 }}-{{ dailytemp.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ dailytemp.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: dailytemp.from ?? 0, 
                        to: dailytemp.to ?? 0, 
                        total: dailytemp.total ?? 0
                    }"
                    :currentPage="dailytemp.current_page ?? 0" 
                    :totalPages="dailytemp.last_page ?? 0" 
                    :limit="3"
                    :isLoading="isLoading"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>

        <!-- For Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px;  margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Daily Temperature
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Employee Name</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Classification</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Date</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Temperature</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in dailytemp.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.date }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.temp }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>


<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";
import VDatePicker from 'vue-datepicker-next';
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const router = useRouter();

const isLoading = ref(false);
const dailytemp = ref({data:[]});

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportDailyTemperature = () => proxy.$exportTable("printTable", "Daily Temperature.xlsx", "daily_temp");

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
});

const goBack = () => {
    router.back();
};

async function getDailyTemperature(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/dailyTemperature", { params }).then((res) => {
        dailytemp.value = res.data.dailytemp;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterDailyTemp = ref({});

async function changePage(page) {
    let filterValue = filterDailyTemp.value;
    await getDailyTemperature({ page, ...filterValue });
}

const filterDailyTemperature = async (filterVal, type) => {
    filterDailyTemp.value[type] = filterVal;
    if (type === 'search') filter.value.search = filterVal;
    if (type === 'sort') filter.value.sort = filterVal;
    let filterValue = filterDailyTemp.value;
    await getDailyTemperature({ ...filterValue });
}

const today = new Date().toISOString().slice(0, 10);
const dateFrom = ref(today);
const dateTo = ref(today);

const applyDateFilter = async () => {
  filterDailyTemp.value.datefrom = dateFrom.value;
  filterDailyTemp.value.dateto = dateTo.value;

  const params = {
    entries: entriesPerPage.value,
    datefrom: dateFrom.value,
    dateto: dateTo.value,
    ...filterDailyTemp.value
  };

  await getDailyTemperature(params);
};

function highlightMatch(text) {
    const search = filter.value.search;
    if (!search) return text;

    const escapedSearch = search.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    const pattern = new RegExp(`(${escapedSearch})`, 'gi');
    return text?.toString().replace(pattern, '<mark>$1</mark>') || '';
}

onMounted(async () => {
    getDailyTemperature();
});
</script>