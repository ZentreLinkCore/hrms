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
                        <router-link to="/hr/employment-record" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">Employment Records</router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Trainings Taken</span>
                    </li>
                </ol>
            </nav>

            <button @click="goBack"
                class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors group">
                <i class="fa fa-arrow-left transition-transform group-hover:-translate-x-1"></i>
                Back to Reports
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
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/hr_trainings_taken.webp" alt="Trainings Taken" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Trainings <span class="text-teal-400">Taken</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            Refers to completed educational programs or courses aimed at enhancing skills and knowledge in a specific area.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries & Sort -->
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Entries Selector -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                        <select v-model="entriesPerPage" @change="filterEmpTrainings(entriesPerPage, 'entries')" 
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
                        <select v-model="filter.sort" @change="filterEmpTrainings(filter.sort, 'sort')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>
                </div>

                <!-- Right: Search, Grid Toggle, Print & Export -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full lg:w-auto">
                    <!-- Search Input -->
                    <form @submit.prevent="filterEmpTrainings(filter.search, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="filter.search" type="search" placeholder="Search report..."
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <!-- View Toggle -->
                        <button @click="toggleGridView" 
                                class="inline-flex items-center justify-center p-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-all shadow-inner cursor-pointer"
                                :title="isGridViewVisible ? 'Switch to Grid View' : 'Switch to List View'">
                            <i :class="[isGridViewVisible ? 'mdi mdi-view-grid-outline' : 'mdi mdi-format-list-bulleted', 'text-lg leading-none']"></i>
                        </button>

                        <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1"></div>

                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="printContent('printTable')">
                            <i class="fas fa-print text-slate-400"></i>
                            <span>Print</span>
                        </button>
                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="exportTrainings">
                            <i class="fas fa-file-excel text-emerald-600 dark:text-emerald-500"></i>
                            <span>Export</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Render Card Grid View -->
        <div v-if="!isGridViewVisible" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="emp in training.data" :key="emp.id"
                 class="card p-5 flex flex-col justify-between hover:border-teal-500/35 transition-all duration-300">
                <div>
                    <!-- Profile Header -->
                    <div class="flex items-center gap-4 mb-4">
                        <div class="h-12 w-12 rounded-xl ring-2 ring-slate-100 dark:ring-slate-700 shadow-sm overflow-hidden">
                            <img class="w-full h-full object-cover" 
                                 :src="emp.profile ? (emp.profile.startsWith('http') || emp.profile.startsWith('/') ? emp.profile : `/assets/images/profile/${emp.profile}`) : '/assets/images/profile/default.webp'" 
                                 alt="Profile" />
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider" v-html="highlightMatch(emp.empid)"></h4>
                            <h3 class="text-sm font-black text-slate-900 dark:text-white" v-html="highlightMatch(emp.fullname)"></h3>
                        </div>
                        <span :class="[
                            'ml-auto inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border',
                            emp.status === 1 ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800/30' :
                            emp.status === 3 ? 'bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 border-rose-100 dark:border-rose-800/30' :
                            'bg-slate-50 dark:bg-slate-800 text-slate-500 border-slate-200'
                        ]">
                            {{ getStatusLabel(emp.status) }}
                        </span>
                    </div>

                    <!-- Inner Table List of Trainings -->
                    <div class="border border-slate-100 dark:border-slate-700/60 rounded-xl overflow-hidden bg-slate-50/50 dark:bg-slate-900/30">
                        <table class="w-full text-left text-[11px] border-collapse">
                            <thead>
                                <tr class="bg-slate-100/60 dark:bg-slate-800/40 border-b border-slate-200/50 dark:border-slate-700/50 text-[9px] uppercase font-black text-slate-400 dark:text-slate-500 tracking-wider">
                                    <th class="px-3 py-2">Training & Org</th>
                                    <th class="px-3 py-2 text-center">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/30 text-slate-700 dark:text-slate-300">
                                <tr v-for="tt in emp.trainingstaken" :key="tt.description">
                                    <td class="px-3 py-2.5">
                                        <div class="font-bold text-slate-900 dark:text-white" v-html="highlightMatch(tt.description)"></div>
                                        <div class="text-[10px] text-slate-400 mt-0.5" v-html="highlightMatch(`${tt.issueorg} • ${tt.location} • Fac: ${tt.facilitator || '-'}`)"></div>
                                    </td>
                                    <td class="px-3 py-2.5 text-center font-mono text-[10px]" v-html="highlightMatch(tt.date || '-')"></td>
                                </tr>
                                <tr v-if="!emp.trainingstaken || emp.trainingstaken.length === 0">
                                    <td colspan="2" class="px-3 py-4 text-center text-slate-400">No records listed</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div v-else class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap">EmpID</th>
                        <th class="px-6 py-3 whitespace-nowrap">Employee Name</th>
                        <th class="px-6 py-3 whitespace-nowrap">Organization</th>
                        <th class="px-6 py-3 whitespace-nowrap">Training</th>
                        <th class="px-6 py-3 whitespace-nowrap">Location</th>
                        <th class="px-6 py-3 whitespace-nowrap">Facilitator</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="emp in training.data" :key="emp.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ emp.empid }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.fullname }}</td>
                        <td class="px-6 py-4 whitespace-nowrap leading-relaxed font-semibold">
                            <div v-for="tt in emp.trainingstaken" :key="tt.description">
                                {{ tt.issueorg || '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap leading-relaxed">
                            <div v-for="tt in emp.trainingstaken" :key="tt.description">
                                {{ tt.description || '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap leading-relaxed">
                            <div v-for="tt in emp.trainingstaken" :key="tt.description">
                                {{ tt.location || '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap leading-relaxed">
                            <div v-for="tt in emp.trainingstaken" :key="tt.description">
                                {{ tt.facilitator || '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center font-mono text-[11px] leading-relaxed whitespace-nowrap">
                            <div v-for="tt in emp.trainingstaken" :key="tt.description">
                                {{ tt.date || '-' }}
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!training.data || training.data.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No employees found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="training.data && training.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ training.from || 0 }}-{{ training.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ training.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: training.from ?? 0, 
                        to: training.to ?? 0, 
                        total: training.total ?? 0
                    }"
                    :currentPage="training.current_page ?? 0" 
                    :totalPages="training.last_page ?? 0" 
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
                    Trainings Taken Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 50px;">EmpID</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 150px;">Employee Name</th>
                        <th style="padding: 3px; text-align: center;border: 1px solid black; width: 100px;" colspan="2">Trainings</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="tt in training.data" :key="tt.id">
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.empid }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">{{ tt.fullname }}</td>
                        <td style="padding: 3px; text-align: center;border: 1px solid black;">
                            <div>
                                <table style="width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px;">
                                    <tbody>
                                        <tr>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Organization</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Training</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Location</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Facilitator</td>
                                            <td style="padding: 3px; font-weight: 900; text-decoration: underline; text-align: center;">Date</td>
                                        </tr>
                                        <tr v-for="tr in tt.trainingstaken" :key="tr.description" style="padding-bottom: 10px;">
                                            <td style="padding: 3px; text-align: left;">{{ tr.issueorg }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ tr.description }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ tr.location }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ tr.facilitator }}</td>
                                            <td style="padding: 3px; text-align: left;">{{ tr.date }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import { useRouter } from "vue-router";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const router = useRouter();

defineProps({
    type: { type: String, default: null }
});

const isLoading = ref(false);
const training = ref({data:[]});

const filter = ref({
    entries: 10,
    sort: "",
    search: "",
})

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportTrainings = () => proxy.$exportTable("printTable", "Employee Trainings Taken.xlsx", "trainings");

async function getTrainingsTaken(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/trainings", { params }).then((res) => {
        training.value = res.data.trainings;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const filterTrainings = ref({});

async function changePage(page) {
    let filterValue = filterTrainings.value;
    await getTrainingsTaken({ page, ...filterValue });
}

const filterEmpTrainings = async (filterVal, type) => {
    filterTrainings.value[type] = filterVal;
    if (type === 'search') filter.value.search = filterVal;
    if (type === 'sort') filter.value.sort = filterVal;
    let filterValue = filterTrainings.value;
    await getTrainingsTaken({ ...filterValue });
}

const isGridViewVisible = ref(true);

function toggleGridView() {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
}

function highlightMatch(text) {
    const search = filter.value.search;
    if (!search) return text;

    const escapedSearch = search.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    const pattern = new RegExp(`(${escapedSearch})`, 'gi');
    return text?.toString().replace(pattern, '<mark>$1</mark>') || '';
}

function getStatusLabel(status) {
    if (status === 1) return 'Active';
    if (status === 3) return 'Resigned';
    return 'Inactive';
}
function getStatusClass(status) {
    if (status === 1) return 'border-emerald-500/30 text-emerald-600 dark:text-emerald-400 bg-emerald-50/50 dark:bg-emerald-950/20';
    if (status === 3) return 'border-rose-500/30 text-rose-600 dark:text-rose-400 bg-rose-50/50 dark:bg-rose-950/20';
    return 'border-slate-500/30 text-slate-600 bg-slate-50';
}

onMounted(async () => {
    getTrainingsTaken();

    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }
});
</script>