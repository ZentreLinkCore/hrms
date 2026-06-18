<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Spinner Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading transaction logs..." />

        <!-- Breadcrumbs & Navigation -->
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
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">HR Access</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">Organizational Data</span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-800 dark:text-slate-200 font-bold uppercase tracking-wider text-[10px]">Transaction Logs</span>
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg mb-6">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-indigo-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div class="flex items-center gap-5">
                    <!-- Icon Container -->
                    <div class="hidden sm:flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-800/80 border border-slate-700/50 shadow-inner">
                        <img class="h-10 w-10 object-contain" src="/public/assets/images/illustrations/translog.png" alt="Transaction Logs" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white tracking-tight">
                            Transaction <span class="text-teal-400">Logs</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-400 max-w-3xl leading-relaxed">
                            A record-keeping mechanism that captures all changes made to a database, ensuring data integrity, recovery, and auditing.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Actions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm mb-6 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Left: Show entries & Search -->
                <div class="flex flex-wrap items-center gap-4 w-full lg:w-auto">
                    <!-- Entries Selector -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Show</span>
                        <select v-model="entriesPerPage" @change="filterLogs(entriesPerPage, 'entries')" 
                                class="px-3 py-1.5 text-xs font-medium border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all cursor-pointer">
                            <option value="10">10 Entries</option>
                            <option value="20">20 Entries</option>
                            <option value="30">30 Entries</option>
                            <option value="50">50 Entries</option>
                            <option value="100">100 Entries</option>
                            <option value="500">500 Entries</option>
                        </select>
                    </div>

                    <!-- Search Input -->
                    <form @submit.prevent="filterLogs(filterLogSearch, 'search')" class="relative flex-1 sm:w-80 lg:w-96">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                        <input v-model="filterLogSearch" type="search" placeholder="Search transaction logs..."
                            @input="filterLogs(filterLogSearch, 'search')"
                            class="w-full pl-9 pr-3 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 transition-all duration-200 shadow-sm" />
                    </form>
                </div>
            </div>
        </div>

        <!-- Render List (Table) View -->
        <div class="overflow-x-auto scrollbar-thin border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 shadow-sm">
            <table class="w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700/50 text-slate-400 dark:text-slate-500 uppercase tracking-wider font-black">
                        <th class="px-6 py-3 whitespace-nowrap text-center">Created at</th>
                        <th class="px-6 py-3 whitespace-nowrap text-center">Module</th>
                        <th class="px-6 py-3 whitespace-nowrap">Description</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Action Type</th>
                        <th class="px-6 py-3 text-center whitespace-nowrap">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    <tr v-for="row in translog.data" :key="row.id"
                        class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4 text-center whitespace-nowrap text-slate-500 dark:text-slate-400">
                            {{ row.created_at }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap font-semibold">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                {{ row.module }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-900 dark:text-white" v-html="row.action"></td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                row.action_type === 1 
                                    ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                    : row.action_type === 0
                                        ? 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30'
                                        : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-455 border-rose-100/50 dark:border-rose-900/30'
                            ]">
                                {{ row.action_type_str }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button @click="showModal('detail', row)"
                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm transition-all hover:scale-105 active:scale-95 cursor-pointer">
                                <span>View</span>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="!translog.data || translog.data.length === 0">
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-users-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                <span>No transaction logs found matching the filters.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="translog.data && translog.data.length > 0" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
            <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 text-center sm:text-left">
                Showing <span class="text-slate-900 dark:text-white">{{ translog.from || 0 }}-{{ translog.to || 0 }}</span> of <span class="text-slate-900 dark:text-white">{{ translog.total || 0 }}</span> entries
            </div>
            <div class="flex justify-center sm:justify-end">
                <center-pagination
                    :data="{ 
                        from: translog.from ?? 0, 
                        to: translog.to ?? 0, 
                        total: translog.total ?? 0
                    }"
                    :currentPage="translog.current_page ?? 0" 
                    :totalPages="translog.last_page ?? 0" 
                    :limit="3"
                    :isLoading="isLoading"
                    @page-changed="changePage">
                </center-pagination>
            </div>
        </div>
        
        <!-- Details Modal -->
        <div class="modal fade" id="modalDetails" tabindex="-1" data-bs-focus="false" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content !bg-white dark:!bg-slate-900 border border-slate-200 dark:border-slate-800 !rounded-3xl shadow-xl overflow-hidden">
                    <div class="modal-header border-b border-slate-100 dark:border-slate-800/80 p-4">
                        <h5 class="modal-title text-sm font-black text-slate-800 dark:text-white">Transaction Log Details</h5>
                        <button type="button" class="btn-close dark:invert border-0" data-bs-dismiss="modal" aria-label="Close" @click="handleReset"></button>
                    </div>
                    <div class="modal-body p-5 space-y-6">
                        <!-- Top Metadata Row -->
                        <div class="bg-slate-50 dark:bg-slate-950 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h6 class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                                    {{ view.action_type === 0 ? 'Inserted By' : view.action_type === 1 ? 'Updated By' : 'Deleted By' }}
                                </h6>
                                <p class="text-sm font-extrabold text-slate-800 dark:text-white mt-0.5">{{ view.createdby }}</p>
                            </div>
                            <div class="text-sm sm:text-right">
                                <h6 class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Timestamp</h6>
                                <p class="text-slate-600 dark:text-slate-400 font-semibold mt-0.5">
                                    {{ view.created_at ? format(new Date(view.created_at), 'MMMM d, yyyy h:mm a') : 'N/A' }}
                                </p>
                            </div>
                        </div>

                        <!-- Changes / Action Values Section -->
                        <div class="space-y-3">
                            <!-- Updates Comparison -->
                            <div v-if="view.action_type === 1">
                                <h6 class="text-[10px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">Changes Made:</h6>
                                <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                    <div v-for="(value, key) in view.displayvalue" :key="key" 
                                         class="grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                        <div class="sm:col-span-3 font-bold text-slate-500 dark:text-slate-400 text-capitalize">{{ value.key }}</div>
                                        <div class="sm:col-span-9 flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">{{ value.old }}</span>
                                            <i class="mdi mdi-arrow-right text-slate-400"></i>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 font-semibold">{{ value.new }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Inserted Comparison -->
                            <div v-if="view.action_type === 0">
                                <h6 class="text-[10px] font-bold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-2">Inserted Values:</h6>
                                <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                    <div v-for="(value, key) in view.displayvalue" :key="key" 
                                         class="grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                        <div class="sm:col-span-3 font-bold text-slate-500 dark:text-slate-400 text-capitalize">{{ value.key }}</div>
                                        <div class="sm:col-span-9 font-semibold text-emerald-600 dark:text-emerald-400">{{ value.new }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Deleted Comparison -->
                            <div v-if="view.action_type === 2">
                                <h6 class="text-[10px] font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider mb-2">Deleted Values:</h6>
                                <div class="border border-slate-100 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                                    <div v-for="(value, key) in view.displayvalue" :key="key" 
                                         class="grid grid-cols-1 sm:grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                        <div class="sm:col-span-3 font-bold text-slate-500 dark:text-slate-400 text-capitalize">{{ value.key }}</div>
                                        <div class="sm:col-span-9 font-semibold text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">{{ value.old }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Details Fields -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                            <div>
                                <h6 class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Module</h6>
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 mt-1">{{ view.module || 'N/A' }}</p>
                            </div>
                            <div>
                                <h6 class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Action Type</h6>
                                <div class="mt-1">
                                    <span :class="[
                                        'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border',
                                        view.action_type === 1 
                                            ? 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30'
                                            : view.action_type === 0
                                                ? 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30'
                                                : 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30'
                                    ]">
                                        {{ view.action_type_str || 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Description Box -->
                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800/80">
                            <h6 class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Description</h6>
                            <div class="p-4 bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-xl text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-mono" 
                                 v-html="view.action || 'N/A'"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-t border-slate-100 dark:border-slate-800/80 p-4 flex justify-end">
                        <button class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 transition-all cursor-pointer" type="button" data-bs-dismiss="modal" @click="handleReset">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, getCurrentInstance } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { format } from 'date-fns';

const isLoading = ref(false);
const translog = ref([]);
const filterLog = ref({});

const entriesPerPage = ref('10');
const filterLogSearch = ref("");

async function getTranslog(params = {}) {
    isLoading.value = true;
    await http.get("api/transLogs", { params }).then((res) => {
        translog.value = res.data.translog;
        
        translog.value.data = translog.value.data.map((item) => {
            if (Object.keys(item.oldvalue).length === 0) {
                item.displayvalue = Object.keys(item.newvalue).map((key) => {
                    return {
                        key: key,
                        new: item.newvalue[key]
                    };
                });
            } else {
                item.displayvalue = Object.keys(item.oldvalue).map((key) => {
                    if (item.oldvalue[key] !== item.newvalue[key]) {
                        return {
                            key: key,
                            old: item.oldvalue[key],
                            new: item.newvalue[key]
                        };
                    }
                }).filter(Boolean);
            }
            return {
                ...item,
                created_at: format(new Date(item.created_at), 'yyyy-MM-dd HH:mm:ss')
            };
        });
        isLoading.value = false;
    }).catch(() => {
        isLoading.value = false;
    });
}

async function changePage(page) {
    let filterValue = filterLog.value;
    await getTranslog({ page, entries: entriesPerPage.value, ...filterValue });
}

const filterLogs = async (filter, type) => {
    filterLog.value[type] = filter;
    let filterValue = filterLog.value;
    await getTranslog({ ...filterValue });
}

const view = ref({});
const showModal = (type, data) => {
    if (type === 'detail') {
        $("#modalDetails").modal("show");
        view.value = data;
    }
};

const handleReset = () => {
    view.value = {};
};

onMounted(() => {
    getTranslog();
    const instance = getCurrentInstance();
    const makeDraggable = instance.appContext.config.globalProperties.$makeDraggable;
    const modal = document.getElementById('modalDetails');
    if (modal) makeDraggable(modal);
});
</script>