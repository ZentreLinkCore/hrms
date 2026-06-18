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
                        <router-link to="/hr/masterfile-report" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">Masterfile Reports</router-link>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Contacts</span>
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
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/hr_contacts.webp" alt="Contacts" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Employee <span class="text-teal-400">Contacts</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            A report including addresses, active phone numbers, email addresses, and key organizational tags.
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
                        <select v-model="entriesPerPage" @change="filterEmpContacts(entriesPerPage, 'entries')" 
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
                        <select v-model="sortDirection" @change="filterEmpContacts(sortDirection, 'sort')" 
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
                    <form @submit.prevent="filterEmpContacts(searchQuery, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="searchQuery" type="search" placeholder="Search report..."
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
                                type="button" @click="exportContacts">
                            <i class="fas fa-file-excel text-emerald-600 dark:text-emerald-500"></i>
                            <span>Export</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Table Card -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200/60 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50">
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">EmpID</th>
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Employee Name</th>
                        <th class="px-6 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Job Level</th>
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Classification</th>
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Position</th>
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Address</th>
                        <th class="px-6 py-3 text-center font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Contact Number</th>
                        <th class="px-6 py-3 font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    <tr v-for="emp in contact.data" :key="emp.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ emp.empid }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.fullname }}</td>
                        <td class="px-6 py-4 text-center text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.joblvl || '-' }}</td>
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ emp.unit || '-' }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ emp.position || '-' }}</td>
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-400 whitespace-nowrap max-w-xs truncate" :title="emp.address">{{ emp.address || '-' }}</td>
                        <td class="px-6 py-4 text-center text-slate-600 dark:text-slate-400 font-mono whitespace-nowrap">{{ emp.contact_number || '-' }}</td>
                        <td class="px-6 py-4 font-medium text-teal-600 dark:text-teal-400 whitespace-nowrap">{{ emp.email || '-' }}</td>
                    </tr>
                    <tr v-if="!contact.data || contact.data.length === 0">
                        <td colspan="8" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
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
        <div v-if="contact.data && contact.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ contact.from || 0 }}-{{ contact.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ contact.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: contact.from ?? 0, 
                        to: contact.to ?? 0, 
                        total: contact.total ?? 0
                    }"
                    :currentPage="contact.current_page ?? 0" 
                    :totalPages="contact.last_page ?? 0" 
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
                    Employee's Contacts
                </p>
            </div><br>
            <table style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 11px;">
                <thead>
                    <tr>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">EmpID</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Employee Name</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Job Level</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Classification</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Position</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Address</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Contact Number</th>
                        <th style="text-align: center;border: 1px solid black; padding: 5px;">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="emp in contact.data" :key="emp.id">
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.empid }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.fullname }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.joblvl }}</td>
                        <td style="padding: 5px; text-align: left;border: 1px solid black;">{{ emp.unit }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.position }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.address }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.contact_number }}</td>
                        <td style="padding: 5px; text-align: center;border: 1px solid black;">{{ emp.email }}</td>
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

const isLoading = ref(false);
const contact = ref({ data: [] });

const goBack = () => {
    router.back();
};

const printContent = inject('printContent');

const { proxy } = getCurrentInstance();
const exportContacts = () => proxy.$exportTable("printTable", "Employee Contacts.xlsx", "contacts");

async function getContacts(params = {}) {
    isLoading.value = true;
    
    await http.get("api/hr/masterFileReports/contacts", { params }).then((res) => {
        contact.value = res.data.contacts;
        isLoading.value = false;
    })
}

const entriesPerPage = ref('10');
const searchQuery = ref('');
const sortDirection = ref('');
const filterContacts = ref({});

async function changePage(page) {
    let filterValue = filterContacts.value;
    await getContacts({ page, ...filterValue });
}

const filterEmpContacts = async (filter, type) => {
    filterContacts.value[type] = filter;
    let filterValue = filterContacts.value;
    await getContacts({ ...filterValue });
}

onMounted(async () => {
    getContacts();
});
</script>