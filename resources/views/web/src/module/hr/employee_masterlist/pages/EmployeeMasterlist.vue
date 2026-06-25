<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Toast Notification -->
        <Toast />

        <!-- Loading State Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading masterlist..." />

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
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">HR</a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Employee Masterlist</span>
                </li>
            </ol>
        </nav>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/65 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg dark:border-slate-700 mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-emerald-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/employees.png" alt="Employees" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Employee <span class="text-teal-400">Masterlist</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            A centralized database containing key information about all employees, including names, job titles, departments, and contact details. It supports HR management by streamlining communication and record-keeping.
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
                        <select v-model="entriesPerPage" @change="filterEmpMasterlist(entriesPerPage, 'entries')" 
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
                        <select v-model="sortDirection" @change="filterEmpMasterlist(sortDirection, 'sort')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="">Relevance</option>
                            <option value="ASC">Name (A-Z)</option>
                            <option value="DESC">Name (Z-A)</option>
                        </select>
                    </div>
                </div>

                <!-- Right: Search, Print & Export -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full lg:w-auto">
                    <!-- Search Input -->
                    <form @submit.prevent="filterEmpMasterlist(searchQuery, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="searchQuery" type="search" placeholder="Search masterlist..."
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2">
                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="printContent('printTable')">
                            <i class="fas fa-print text-slate-400"></i>
                            <span>Print</span>
                        </button>
                        <button class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm cursor-pointer"
                                type="button" @click="exportEmployeeMasterlist">
                            <i class="fas fa-file-excel text-emerald-600 dark:text-emerald-500"></i>
                            <span>Export</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Masterlist Table Card -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50">
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">EmpID</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Last Name</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">First Name</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Middle Name</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Job Level</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Gender</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Position</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Pay Group</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Hire Date</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Regularization Date</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Separation Date</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Years in Service</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Classification</th>
                        <th class="px-4 py-3 text-left font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Superior</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">SSS No.</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">PhilHealth No.</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Pag-ibig No.</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">TIN No.</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Payroll Account</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Employment Type</th>
                        <th class="px-4 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    <tr v-for="emp in masterlist.data" :key="emp.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-4 py-3.5 text-left font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ emp.empid }}</td>
                        <td class="px-4 py-3.5 text-left font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.lname }}</td>
                        <td class="px-4 py-3.5 text-left font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.fname }}</td>
                        <td class="px-4 py-3.5 text-left text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.mname || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.joblvl || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.gender || '-' }}</td>
                        <td class="px-4 py-3.5 text-left font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.position || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.paygroup || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.hire_date || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.regular_date || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.separation_date || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.years_of_service || '0' }}</td>
                        <td class="px-4 py-3.5 text-left text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.unit || '-' }}</td>
                        <td class="px-4 py-3.5 text-left text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.head_name || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.sss_no || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.philhealth_no || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.hdmf_no || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.tin_no || '-' }}</td>
                        <td class="px-4 py-3.5 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.bank_acc_no || '-' }}</td>
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                {{ emp.emp_stat || '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm border',
                                emp.status === 1 
                                  ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border-emerald-100 dark:border-emerald-800/50' 
                                  : 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 border-rose-100 dark:border-rose-800/50'
                            ]">
                                <span :class="[
                                    'w-1.5 h-1.5 rounded-full animate-pulse',
                                    emp.status === 1 ? 'bg-emerald-500' : 'bg-rose-500'
                                ]"></span>
                                {{ emp.status === 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    <tr v-if="!masterlist.data || masterlist.data.length === 0">
                        <td colspan="21" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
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
        <div v-if="masterlist.data && masterlist.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ masterlist.from || 0 }}-{{ masterlist.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ masterlist.total || 0 }}</span> employees
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: masterlist.from ?? 0, 
                        to: masterlist.to ?? 0, 
                        total: masterlist.total ?? 0
                    }"
                    :currentPage="masterlist.current_page ?? 0" 
                    :totalPages="masterlist.last_page ?? 0" 
                    :limit="3"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>

        <!-- Hidden container optimized for Print / Export / PDF -->
        <div id="printTable" class="print-only">
            <div style="font-family: Verdana, Geneva, Tahoma, sans-serif; border-bottom: 2px solid black;">
                <p style="text-align: center; font-size: 20px; text-decoration: underline; font-weight: 600;">
                    Start Up Builder Software Solutions Inc.
                    <span style="font-size: 11px; font-weight: bold; text-align: left; text-decoration: none;"></span><br>
                </p>
                <p style="text-align: center; font-size: 16px; margin-top: -21px;">
                    Mandaue City Cebu
                </p><br>
                <p style="font-weight: 600; font-size: 16px;">
                    Employee's Masterlist Report
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black;">Last Name</th>
                        <th style="text-align: center;border: 1px solid black;">First Name</th>
                        <th style="text-align: center;border: 1px solid black;">Middle Name</th>
                        <th style="text-align: center;border: 1px solid black;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black;">Gender</th>
                        <th style="text-align: center;border: 1px solid black;">Position</th>
                        <th style="text-align: center;border: 1px solid black;">Pay Group</th>
                        <th style="text-align: center;border: 1px solid black;">Hire Date</th>
                        <th style="text-align: center;border: 1px solid black;">Regularization Date</th>
                        <th style="text-align: center;border: 1px solid black;">Separation Date</th>
                        <th style="text-align: center;border: 1px solid black;">Years in Service</th>
                        <th style="text-align: center;border: 1px solid black;">Classification</th>
                        <th style="text-align: center;border: 1px solid black;">Superior</th>
                        <th style="text-align: center;border: 1px solid black;">SSS No.</th>
                        <th style="text-align: center;border: 1px solid black;">PhilHealth No.</th>
                        <th style="text-align: center;border: 1px solid black;">Pag-ibig No.</th>
                        <th style="text-align: center;border: 1px solid black;">TIN No.</th>
                        <th style="text-align: center;border: 1px solid black;">Payroll Account</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Type</th>
                        <th style="text-align: center;border: 1px solid black;">Employment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in masterlist.data" :key="emp.id">
                        <td style="text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.lname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.fname }}</td>
                        <td style="text-align: left;border: 1px solid black;">{{ emp.mname }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.gender }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.paygroup }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.hire_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.regular_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.separation_date }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.years_of_service }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.head_name }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.sss_no }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.philhealth_no }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.hdmf_no }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.tin_no }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.bank_acc_no }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.emp_stat }}</td>
                        <td style="text-align: center;border: 1px solid black;">{{ emp.status_name }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const isLoading = ref(false);
const masterlist = ref({ data: [] });

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportEmployeeMasterlist = () => proxy.$exportTable("printTable", "Employee Masterlist.xlsx", "masterlist");

async function fetchEmployeeMasterlist(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/employeeMasterlist", { params }).then((res) => {
        masterlist.value = res.data.empmasterlists;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const searchQuery = ref('');
const sortDirection = ref('');
const filterMasterlist = ref({});

async function changePage(page) {
    let filterValue = filterMasterlist.value;
    await fetchEmployeeMasterlist({ page, ...filterValue });
}

const filterEmpMasterlist = async (filter, type) => {
    filterMasterlist.value[type] = filter;
    let filterValue = filterMasterlist.value;
    await fetchEmployeeMasterlist({ ...filterValue });
}

onMounted(async () => {
    fetchEmployeeMasterlist();
});
</script>

<style scoped>
.print-only {
    display: none;
}
</style>