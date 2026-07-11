<template>
  <div class="page-content p-6 space-y-6">
    <!-- Loading Screen -->
    <LoadingState :isVisible="isLoading" message="Loading absences records..." />

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <nav class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-sm mb-2 font-medium">
          <span class="hover:text-teal-600 cursor-pointer">Manager Portal</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="hover:text-teal-600 cursor-pointer">Management Reports</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="text-teal-600 dark:text-teal-400">Absences Report</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
          Absences Report
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
          Monitor team members who were absent or flagged as AWOL.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-wrap items-center gap-2">
        <button 
          @click="refresh" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
          title="Sync Records"
        >
          <i class="mdi mdi-sync text-lg"></i>
          <span>Refresh</span>
        </button>
        <button 
          @click="print" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-printer text-lg"></i>
          <span>Print</span>
        </button>
        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
        <button 
          @click="exportToExcel('absencesTable', 'AbsencesReport.xlsx')" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 hover:text-emerald-600 dark:hover:text-emerald-400 border border-transparent hover:border-emerald-200 dark:hover:border-emerald-800"
        >
          <i class="mdi mdi-file-excel text-lg text-emerald-600 dark:text-emerald-400"></i>
          <span>Export Excel</span>
        </button>
        <button 
          @click="exportToPDF('absencesTable', 'Absences Report', 'AbsencesReport.pdf')" 
          class="btn-primary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-file-pdf-box text-lg"></i>
          <span>Export PDF</span>
        </button>
      </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Absences Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Absences</p>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
              {{ statistics.total_absences || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700/50 rounded-xl flex items-center justify-center text-slate-600 dark:text-slate-300">
            <i class="mdi mdi-account-off text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-400 dark:bg-slate-600"></div>
      </div>

      <!-- Unexcused Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Unexcused / AWOL</p>
            <h3 class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 mt-1">
              {{ statistics.unexcused_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-rose-50 dark:bg-rose-950/20 rounded-xl flex items-center justify-center text-rose-600 dark:text-rose-400">
            <i class="mdi mdi-account-alert text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
      </div>

      <!-- Excused Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Excused Absences</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">
              {{ statistics.excused_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-950/20 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400">
            <i class="mdi mdi-account-check text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
      </div>

      <!-- AWOL Count Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Active AWOLs</p>
            <h3 class="text-3xl font-extrabold text-indigo-650 dark:text-indigo-400 mt-1">
              {{ statistics.awol_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-950/20 rounded-xl flex items-center justify-center text-indigo-600 dark:text-indigo-400">
            <i class="mdi mdi-police-badge text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-indigo-500"></div>
      </div>
    </div>

    <!-- Filter & Toolbar Panel -->
    <div class="card p-4 flex flex-col md:flex-row gap-4 items-center justify-between bg-white dark:bg-slate-800">
      <!-- Search Field -->
      <div class="relative w-full md:w-80">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
          <i class="mdi mdi-magnify text-xl"></i>
        </span>
        <input 
          v-model="searchQuery" 
          type="search" 
          placeholder="Search employee, position..." 
          class="input-field pl-10 pr-8"
        />
        <button 
          v-if="searchQuery" 
          @click="searchQuery = ''"
          class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
        >
          <i class="mdi mdi-close-circle text-lg"></i>
        </button>
      </div>

      <!-- Filters Group -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
        <!-- Pay Period Filter -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Cutoff:</span>
          <select v-model="selectedPeriodId" class="input-field py-2 text-sm w-full sm:w-52">
            <option v-for="period in payPeriods" :key="period.id" :value="period.id">
              {{ period.label }}
            </option>
          </select>
        </div>

        <!-- Department Filter -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Department:</span>
          <select v-model="departmentFilter" class="input-field py-2 text-sm w-full sm:w-44">
            <option value="">All Departments</option>
            <option value="Engineering">Engineering</option>
            <option value="Product & Design">Product & Design</option>
            <option value="Human Resources">Human Resources</option>
            <option value="Sales">Sales</option>
          </select>
        </div>

        <!-- Absence Type Filter -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Type:</span>
          <select v-model="typeFilter" class="input-field py-2 text-sm w-full sm:w-40">
            <option value="all">All Types</option>
            <option value="excused">Excused</option>
            <option value="unexcused">Unexcused</option>
            <option value="awol">AWOL</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="card overflow-hidden bg-white dark:bg-slate-800">
      <div class="overflow-x-auto scrollbar-thin">
        <table id="absencesTable" class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
              <th class="py-4 px-6">Emp ID</th>
              <th class="py-4 px-6">Employee</th>
              <th class="py-4 px-6">Job Details</th>
              <th class="py-4 px-6">Date of Absence</th>
              <th class="py-4 px-6 text-center">Absence Type</th>
              <th class="py-4 px-6 text-center">Linked Leave App</th>
              <th class="py-4 px-6">Reason / Explanation</th>
              <th class="py-4 px-6 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr 
              v-for="item in dataList" 
              :key="item.id"
              class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors duration-150"
            >
              <!-- Emp ID -->
              <td class="py-4 px-6 font-mono text-sm text-slate-655 dark:text-slate-300">
                {{ item.emp_id }}
              </td>

              <!-- Employee Profile -->
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div :class="[item.avatar_bg, 'w-10 h-10 rounded-full flex items-center justify-center text-white font-extrabold text-sm shadow-inner shrink-0']">
                    {{ item.initials }}
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-850 dark:text-white text-sm">
                      {{ item.name }}
                    </h4>
                  </div>
                </div>
              </td>

              <!-- Job Details -->
              <td class="py-4 px-6">
                <div class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                  {{ item.position }}
                </div>
                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                  {{ item.department }}
                </div>
              </td>

              <!-- Date -->
              <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">
                {{ formatDate(item.date) }}
              </td>

              <!-- Absence Type -->
              <td class="py-4 px-6 text-center">
                <span :class="[
                  typeBadgeClass(item.type),
                  'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider'
                ]">
                  <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                  {{ item.type }}
                </span>
              </td>

              <!-- Linked Leave Application -->
              <td class="py-4 px-6 text-center text-sm text-slate-655 dark:text-slate-300">
                <span :class="item.leave_applied !== 'None' ? 'text-teal-650 dark:text-teal-400 font-semibold' : 'text-slate-400'">
                  {{ item.leave_applied }}
                </span>
              </td>

              <!-- Reason / Explanation -->
              <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-350 max-w-xs truncate" :title="item.reason">
                {{ item.reason }}
              </td>

              <!-- Actions -->
              <td class="py-4 px-6 text-right whitespace-nowrap">
                <button 
                  v-if="item.type === 'Unexcused' || item.type === 'AWOL'"
                  @click="openWaiverDrawer(item)"
                  class="btn-primary py-1 px-3 text-xs gap-1 cursor-pointer shrink-0"
                >
                  <span>File Waiver</span>
                </button>
                <span v-else class="text-xs font-medium text-slate-400 dark:text-slate-500">
                  Documented
                </span>
              </td>
            </tr>

            <!-- Empty State -->
            <tr v-if="!dataList.length">
              <td colspan="8" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center space-y-3">
                  <i class="mdi mdi-account-multiple-check-outline text-slate-300 dark:text-slate-600 text-5xl"></i>
                  <p class="text-slate-500 dark:text-slate-400 font-semibold text-sm">No absences found matching selected filters.</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div v-if="dataList.length" class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-800">
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Showing <span class="font-bold text-slate-700 dark:text-slate-200">{{ paginationData.from }}</span> to 
          <span class="font-bold text-slate-700 dark:text-slate-200">{{ paginationData.to }}</span> of 
          <span class="font-bold text-slate-700 dark:text-slate-200">{{ paginationData.total }}</span> items
        </p>
        
        <div class="flex items-center gap-2">
          <button 
            @click="currentPage > 1 ? currentPage-- : null"
            :disabled="currentPage === 1"
            class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed transition-all cursor-pointer"
          >
            <i class="mdi mdi-chevron-left text-lg"></i>
          </button>
          <button 
            v-for="page in totalPages" 
            :key="page"
            @click="currentPage = page"
            :class="[
              currentPage === page 
                ? 'bg-teal-600 text-white border-teal-600 font-bold' 
                : 'border-slate-200 dark:border-slate-700 text-slate-655 hover:bg-slate-50 dark:hover:bg-slate-800',
              'w-8 h-8 rounded-lg border flex items-center justify-center text-sm transition-all cursor-pointer'
            ]"
          >
            {{ page }}
          </button>
          <button 
            @click="currentPage < totalPages ? currentPage++ : null"
            :disabled="currentPage === totalPages"
            class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed transition-all cursor-pointer"
          >
            <i class="mdi mdi-chevron-right text-lg"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Toast Notification (Self-implemented inline toast for premium experience) -->
    <transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="toastMessage" class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-slate-100 dark:border-slate-700/60 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-950/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
          <i class="mdi mdi-checkbox-marked-circle text-lg"></i>
        </div>
        <div class="flex-1">
          <p class="text-sm font-bold text-slate-800 dark:text-white">Action Successful</p>
          <p class="text-xs text-slate-500 dark:text-slate-400">{{ toastMessage }}</p>
        </div>
        <button @click="toastMessage = ''" class="text-slate-400 hover:text-slate-600 dark:hover:text-white cursor-pointer">
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>
    </transition>

    <!-- DETAILS MODAL (Using shared Modal component) -->
    <Modal :show="isDrawerOpen" @update:show="isDrawerOpen = $event" dialogClass="max-w-md">
      <!-- Modal Header -->
      <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/30">
        <div>
          <span class="text-xs font-mono font-bold text-slate-400">FILE ABSENCE WAIVER</span>
          <h3 class="text-lg font-black text-slate-850 dark:text-white mt-0.5">Waiver Request</h3>
        </div>
        <button @click="closeWaiverDrawer" class="w-8 h-8 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400 cursor-pointer">
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Content -->
      <div class="p-6 space-y-6 overflow-y-auto max-h-[70vh]">
        <!-- Employee Details Card -->
        <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800/60 bg-slate-50/30 dark:bg-slate-950/20 flex items-center gap-3">
          <div :class="[selectedAbsence.avatar_bg, 'w-12 h-12 rounded-full flex items-center justify-center text-white font-extrabold text-base shadow-inner shrink-0']">
            {{ selectedAbsence.initials }}
          </div>
          <div>
            <h4 class="font-bold text-slate-900 dark:text-white text-base">{{ selectedAbsence.name }}</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">{{ selectedAbsence.position }} • {{ selectedAbsence.department }}</p>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">Emp ID: {{ selectedAbsence.emp_id }}</p>
          </div>
        </div>

        <!-- Dispute Details -->
        <div class="space-y-4">
          <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-800/60 pb-3">
            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Absence Date</label>
              <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ formatDate(selectedAbsence.date) }}</p>
            </div>
            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1 text-right">Status</label>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-rose-50 dark:bg-rose-950/20 text-rose-700 dark:text-rose-450 border border-rose-250 dark:border-rose-900/40">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                {{ selectedAbsence.type }}
              </span>
            </div>
          </div>

          <!-- Notes Area -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Resolution / Excuse Comments</label>
            <textarea 
              v-model="waiverReason" 
              rows="4"
              placeholder="Explain why this absence is excused (e.g. medical emergency, pre-approved verbal waiver, etc.)..."
              class="input-field py-2 text-xs w-full resize-none"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30 flex justify-end gap-2 shrink-0">
        <button @click="closeWaiverDrawer" class="btn-secondary px-4 py-2.5 text-xs font-bold cursor-pointer">
          Cancel
        </button>
        <button 
          @click="submitWaiver" 
          :disabled="!waiverReason.trim() || isSubmitting"
          class="btn-primary px-5 py-2.5 text-xs font-bold gap-1 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
        >
          <i class="mdi mdi-checkbox-marked-circle text-base"></i>
          <span>File & Approve Waiver</span>
        </button>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { onMounted, watch, ref } from "vue";
import { useRouter } from "vue-router";
import { useManagementReports } from "../../composables/useManagementReports";
import LoadingState from "@/src/components/LoadingState.vue";
import Modal from "@/src/components/Modal.vue";

const router = useRouter();
const {
  isLoading,
  dataList,
  statistics,
  payPeriods,
  selectedPeriodId,
  searchQuery,
  departmentFilter,
  typeFilter,
  currentPage,
  totalPages,
  paginationData,
  fetchPayPeriods,
  fetchAbsences,
  fileWaiver,
  exportToExcel,
  exportToPDF,
  print
} = useManagementReports();

// Drawer and Waiver filing state
const isDrawerOpen = ref(false);
const selectedAbsence = ref({});
const waiverReason = ref("");
const isSubmitting = ref(false);
const toastMessage = ref("");

onMounted(() => {
  fetchPayPeriods().then(() => {
    fetchAbsences();
  });
});

watch([searchQuery, departmentFilter, typeFilter, currentPage, selectedPeriodId], () => {
  fetchAbsences();
});

function refresh() {
  fetchAbsences();
}

function formatDate(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr);
  return d.toLocaleDateString("en-US", { year: 'numeric', month: 'short', day: 'numeric' });
}

function typeBadgeClass(type) {
  switch (type.toLowerCase()) {
    case "excused":
      return "bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-450 border border-emerald-200 dark:border-emerald-900/30";
    case "unexcused":
      return "bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-450 border border-amber-200 dark:border-amber-900/30";
    case "awol":
      return "bg-rose-50 dark:bg-rose-950/20 text-rose-700 dark:text-rose-450 border border-rose-250 dark:border-rose-900/40";
    default:
      return "bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-850";
  }
}

function openWaiverDrawer(item) {
  selectedAbsence.value = item;
  waiverReason.value = "";
  isDrawerOpen.value = true;
}

function closeWaiverDrawer() {
  isDrawerOpen.value = false;
}

async function submitWaiver() {
  if (!waiverReason.value.trim() || isSubmitting.value) return;

  isSubmitting.value = true;
  try {
    const payload = {
      emp_id: selectedAbsence.value.emp_id,
      date: selectedAbsence.value.date,
      reason: waiverReason.value
    };
    const res = await fileWaiver(payload);
    if (res.success) {
      toastMessage.value = res.message;
      closeWaiverDrawer();
      refresh();
      setTimeout(() => {
        toastMessage.value = "";
      }, 4000);
    }
  } catch (err) {
    console.error("Failed to file waiver:", err);
  } finally {
    isSubmitting.value = false;
  }
}
</script>