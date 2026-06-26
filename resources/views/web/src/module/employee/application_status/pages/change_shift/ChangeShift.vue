<template>
    <div class="relative flex flex-col p-4 md:p-6 lg:p-8 gap-5 select-none h-full overflow-hidden">

        <!-- ── Page Header ──────────────────────────────── -->
        <header>
            <nav class="mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="#"
                            class="text-slate-400 dark:text-slate-500 hover:text-indigo-600 transition-colors"><i
                                class="mdi mdi-home text-base"></i></a></li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><router-link to="/application-status"
                            class="text-slate-400 dark:text-slate-500 hover:text-indigo-600 transition-colors text-[10px] font-bold uppercase tracking-wider">Application
                            Status</router-link></li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li><span
                            class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Change
                            Shift</span></li>
                </ol>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center shrink-0 shadow-sm">
                        <i
                            class="mdi mdi-swap-horizontal text-indigo-600 dark:text-indigo-400 text-2xl leading-none"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Change
                            Shift Status</h1>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-0.5">
                            Tracks approval and processing of shift change requests.
                        </p>
                    </div>
                </div>
                <button @click="goBack"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-sm font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm self-start sm:self-auto shrink-0">
                    <i class="mdi mdi-arrow-left text-base leading-none"></i>
                    Back
                </button>
            </div>
        </header>

        <!-- ── Toolbar: Entries + Search + Actions ──────── -->
        <div
            class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
            <div class="p-3 md:p-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <!-- Entries selector -->
                    <div class="flex items-center gap-2">
                        <span
                            class="text-xs text-slate-500 dark:text-slate-400 font-medium whitespace-nowrap">Show</span>
                        <select v-model="entriesPerPage" @change="filterAppChangeShift(entriesPerPage, 'entries')"
                            class="px-3 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span
                            class="text-xs text-slate-500 dark:text-slate-400 font-medium whitespace-nowrap">entries</span>
                    </div>

                    <!-- Search -->
                    <div class="relative flex-1 max-w-sm">
                        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                        <input v-model="searchQuery" @input="filterAppChangeShift(searchQuery, 'search')" type="search"
                            placeholder="Search applications..."
                            class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none" />
                    </div>

                    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button @click="printContent('printTable')"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                            <i class="mdi mdi-printer-outline text-base"></i>
                            <span class="hidden sm:inline">Print</span>
                        </button>
                        <button @click="exportAppChangeShift"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95">
                            <i class="mdi mdi-microsoft-excel text-base"></i>
                            <span class="hidden sm:inline">Export</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Data Table ───────────────────────────────── -->
        <div
            class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="printTable">
                    <thead>
                        <tr
                            class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
                            <th v-for="col in tableColumns" :key="col"
                                class="px-4 py-3 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 text-left whitespace-nowrap">
                                {{ col }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loading skeletons -->
                        <tr v-if="isLoading" v-for="n in 5" :key="n"
                            class="border-b border-slate-50 dark:border-slate-700/40 animate-pulse">
                            <td v-for="i in tableColumns.length" :key="i" class="px-4 py-3.5">
                                <div class="h-3.5 bg-slate-100 dark:bg-slate-700 rounded-lg"
                                    :style="{ width: i === tableColumns.length ? '64px' : `${80 + (i * 17) % 60}px` }">
                                </div>
                            </td>
                        </tr>

                        <!-- Data rows -->
                        <template v-else-if="appcs.data?.length">
                            <tr v-for="(row, i) in appcs.data" :key="i"
                                class="border-b border-slate-50 dark:border-slate-700/40 hover:bg-slate-50/60 dark:hover:bg-slate-700/20 transition-colors group">
                                <td
                                    class="px-4 py-3.5 text-sm font-medium text-slate-700 dark:text-slate-200 whitespace-nowrap">
                                    {{ row.date_formatted }}</td>
                                <td class="px-4 py-3.5 text-sm text-slate-600 dark:text-slate-300">{{ row.old_shift }}
                                </td>
                                <td class="px-4 py-3.5 text-sm text-slate-600 dark:text-slate-300">{{ row.new_shift }}
                                </td>
                                <td class="px-4 py-3.5 text-sm text-slate-500 dark:text-slate-400 max-w-xs truncate">{{
                                    row.remarks }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase"
                                        :class="statusClass(row.status)">
                                        {{ statusLabel(row.status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <button @click="openDetail(row)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800/50 text-indigo-600 dark:text-indigo-400 text-xs font-semibold rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-all">
                                        <i class="mdi mdi-eye-outline text-sm leading-none"></i>
                                        Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <!-- Empty state -->
                        <tr v-else>
                            <td :colspan="tableColumns.length" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center shadow-inner">
                                        <i
                                            class="mdi mdi-swap-horizontal text-slate-400 dark:text-slate-500 text-2xl"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No change shift
                                        applications found</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table footer: range + pagination -->
            <div v-if="!isLoading && appcs.data?.length"
                class="flex items-center justify-between px-4 py-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20">
                <span class="text-xs text-slate-500 dark:text-slate-400">
                    Showing <strong>{{ appcs.from }}–{{ appcs.to }}</strong> of {{ appcs.total }} entries
                </span>
                <div class="flex items-center gap-1">
                    <button @click="changePage(appcs.current_page - 1)" :disabled="appcs.current_page === 1"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                        <i class="mdi mdi-chevron-left leading-none"></i>
                    </button>
                    <span class="px-3 text-xs font-semibold text-slate-600 dark:text-slate-400">
                        {{ appcs.current_page }} / {{ appcs.last_page || 1 }}
                    </span>
                    <button @click="changePage(appcs.current_page + 1)"
                        :disabled="appcs.current_page === appcs.last_page"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                        <i class="mdi mdi-chevron-right leading-none"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- ── Detail Modal ─────────────────────────────── -->
        <Modal v-model:show="showDetailModal" dialog-class="max-w-lg">
            <div v-if="view" class="flex flex-col max-h-[85vh] rounded-2xl overflow-hidden">
                <!-- Modal header -->
                <div
                    class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center">
                            <i
                                class="mdi mdi-swap-horizontal text-indigo-600 dark:text-indigo-400 text-base leading-none"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100">Change Shift Details</h3>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ view.docnumber }}</p>
                        </div>
                    </div>
                    <button @click="showDetailModal = false"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <i class="mdi mdi-close text-lg leading-none"></i>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="flex-1 overflow-y-auto p-5 space-y-4 scrollbar">
                    <!-- Status banner -->
                    <div class="flex items-center gap-3 px-4 py-3 rounded-xl border"
                        :class="statusBannerClass(view.status)">
                        <i class="mdi text-xl leading-none" :class="statusIconClass(view.status)"></i>
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider">{{ statusLabel(view.status) }}</p>
                            <p class="text-[10px] mt-0.5 opacity-75">{{ statusDescription(view.status) }}</p>
                        </div>
                    </div>

                    <!-- Fields grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <DetailField label="Date Applied" :value="view.date_formatted" />
                        <DetailField label="Created At"
                            :value="view.created_at ? format(new Date(view.created_at), 'MMM d, yyyy h:mm a') : 'N/A'" />
                        <DetailField label="Old Shift" :value="view.old_shift" />
                        <DetailField label="New Shift" :value="view.new_shift" />
                        <DetailField label="File" :value="view.file || 'N/A'" />
                    </div>

                    <!-- Reason -->
                    <div v-if="view.remarks"
                        class="p-3.5 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-700/50">
                        <p
                            class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
                            Reason</p>
                        <p class="text-sm text-slate-700 dark:text-slate-300">{{ view.remarks }}</p>
                    </div>

                    <!-- Approvers timeline -->
                    <div v-if="view.approvers?.length">
                        <p
                            class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-3">
                            Approvers</p>
                        <div class="relative border-l border-slate-200 dark:border-slate-700 pl-4 ml-2 space-y-4">
                            <div v-for="(approver, i) in view.approvers" :key="i" class="relative">
                                <span
                                    class="absolute -left-[21px] top-0.5 h-3 w-3 rounded-full ring-4 ring-white dark:ring-slate-800 block"
                                    :class="approverDotClass(approver.status)"></span>
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                    {{ approver.order }}. {{ approver.approver_name }}
                                    <span class="ml-1.5 font-semibold" :class="approverTextClass(approver.status)">— {{
                                        approver.status }}</span>
                                </p>
                                <p v-if="approver.date_approve"
                                    class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                                    {{ format(new Date(approver.date_approve), 'MMM d, yyyy') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel info -->
                    <div v-if="view.cancelby"
                        class="p-3.5 bg-rose-50 dark:bg-rose-900/20 rounded-xl border border-rose-100 dark:border-rose-800/50 space-y-2">
                        <p class="text-[10px] font-bold uppercase text-rose-500 dark:text-rose-400 tracking-wider">
                            Cancellation
                            Info</p>
                        <div class="grid grid-cols-2 gap-3">
                            <DetailField label="Canceled By" :value="view.canceledbyname" />
                            <DetailField label="Date Canceled" :value="view.canceled_date_formatted" />
                        </div>
                        <DetailField label="Cancel Reason" :value="view.cancel_reason || 'N/A'" />
                    </div>
                </div>

                <!-- Modal footer -->
                <div
                    class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/60 flex justify-between items-center gap-2 bg-slate-50/50 dark:bg-slate-900/20 shrink-0">
                    <button @click="printContent('printDetails')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                        <i class="mdi mdi-printer-outline text-base leading-none"></i>
                        Print Details
                    </button>
                    <button @click="showDetailModal = false"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 hover:bg-slate-700 dark:bg-slate-700 dark:hover:bg-slate-600 text-white text-xs font-semibold rounded-xl transition-all">
                        Close
                    </button>
                </div>
            </div>
        </Modal>

        <!-- ── Print sections (unchanged) ──────────────── -->
        <div id="printDetails" class="print-only">
            <table
                style="border-collapse: collapse; font-family: Verdana, Geneva, Tahoma, sans-serif; font-size: 10px;">
                <thead>
                    <tr>
                        <th colspan="2" style="text-align: center; font-size: 16px;">CHANGE SHIFT APPLICATION DETAILS
                        </th>
                    </tr>
                    <tr>
                        <td colspan="2" style="height: 30px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: start; padding: 5px; font-size: 16px; font-weight: bold;">{{
                            accountname }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="height: 20px;"></td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" style="font-size: 12px; padding: 5px; font-weight: 900;">Document Number :</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px;">{{ view.docnumber }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px; padding: 5px; font-weight: 900;">Old Shift :</td>
                        <td style="font-size: 12px; padding: 5px; font-weight: 900;">New Shift :</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">{{ view.old_shift }}</td>
                        <td style="padding: 5px;">{{ view.new_shift }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px; padding: 5px; font-weight: 900;">Reason :</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px;">{{ view.remarks }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size: 12px; padding: 5px; font-weight: 900;">Application Status :
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px;">{{ view.status_name }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="font-size: 12px; padding: 5px; font-weight: 900;">Approvers :</td>
                    </tr>
                    <tr v-for="(approver, i) in view.approvers" :key="i">
                        <td colspan="2" style="padding: 5px;">{{ approver.order }}. {{ approver.approver_name }} - {{
                            approver.status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, inject, getCurrentInstance } from 'vue';
import { useRouter } from 'vue-router';
import { format } from 'date-fns';
import Modal from '@/src/components/Modal.vue';

const router = useRouter();
const printContent = inject('printContent');
const { proxy } = getCurrentInstance();

// ── State ──────────────────────────────────────────────
const isLoading = ref(false);
const appcs = ref({ data: [], from: 0, to: 0, total: 0, current_page: 1, last_page: 1 });
const companyinfo = ref({});
const accountname = ref('');
const entriesPerPage = ref('10');
const searchQuery = ref('');
const filterChangeShift = ref({});
const view = ref({});
const showDetailModal = ref(false);

// ── Table columns ─────────────────────────────────────
const tableColumns = ['Date Applied', 'Old Shift', 'New Shift', 'Reason', 'Status', 'Actions'];

// ── Shared helpers ────────────────────────────────────
const statusLabel = (s) => s == 1 ? 'Approved' : s == 2 ? 'Disapproved' : s == 3 ? 'Canceled' : 'Pending';
const statusClass = (s) => s == 1
    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
    : s == 2
        ? 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400'
        : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400';

const statusBannerClass = (s) => s == 1
    ? 'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-700/50 dark:text-emerald-400'
    : s == 2
        ? 'bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-700/50 dark:text-rose-400'
        : 'bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700/50 dark:text-amber-400';

const statusIconClass = (s) => s == 1
    ? 'mdi-check-circle text-emerald-600'
    : s == 2
        ? 'mdi-close-circle text-rose-600'
        : 'mdi-clock-outline text-amber-600';

const statusDescription = (s) => s == 1
    ? 'This application has been approved.'
    : s == 2
        ? 'This application was not approved.'
        : 'Waiting for manager review.';

const approverDotClass = (s) => s === 'Approved' ? 'bg-emerald-500' : s === 'Disapproved' ? 'bg-rose-500' : s === 'Canceled' ? 'bg-slate-400' : 'bg-amber-500';
const approverTextClass = (s) => s === 'Approved' ? 'text-emerald-600 dark:text-emerald-400' : s === 'Disapproved' ? 'text-rose-600 dark:text-rose-400' : s === 'Canceled' ? 'text-slate-500' : 'text-amber-600 dark:text-amber-400';

// Inline detail field component
const DetailField = {
    props: ['label', 'value'],
    template: `<div><p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">{{ label }}</p><p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ value || '—' }}</p></div>`
};

// ── Actions ───────────────────────────────────────────
const goBack = () => router.back();
const exportAppChangeShift = () => proxy.$exportTable('printTable', 'Employee Change Shift.xlsx', 'change_shift');
const openDetail = (row) => { view.value = row; showDetailModal.value = true; };

// ── API ───────────────────────────────────────────────
async function getCSStatus(params = {}) {
    isLoading.value = true;
    await http.get('api/employee/changeshift', { params }).then((res) => {
        appcs.value = res.data.csstat;
        companyinfo.value = res.data.company;
        accountname.value = res.data.accountname;
    }).finally(() => { isLoading.value = false; });
}

const changePage = (page) => getCSStatus({ page, ...filterChangeShift.value });

const filterAppChangeShift = (filter, type) => {
    filterChangeShift.value[type] = filter;
    getCSStatus({ ...filterChangeShift.value });
};

onMounted(() => getCSStatus());
</script>

<style scoped>
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(99, 102, 241, 0.2) transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.2);
    border-radius: 10px;
}
</style>
