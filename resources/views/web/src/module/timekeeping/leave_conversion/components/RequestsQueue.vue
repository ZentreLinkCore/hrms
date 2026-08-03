<template>
  <div class="space-y-6">
    <!-- Queue Control & Filter Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-4">
      <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
        <!-- Search bar -->
        <div class="relative w-full lg:max-w-xs">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search employee, ID, or unit..."
            class="w-full pl-10 pr-4 py-2 border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40 text-slate-800 dark:text-slate-200 rounded-xl text-xs focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
          />
        </div>

        <!-- Filter Dropdowns & Primary Action Button -->
        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end">
          <div class="w-36">
            <CSelect
              v-model="filters.leaveType"
              :options="leaveTypeOptions"
              placeholder="Leave Type"
            />
          </div>
          <div class="w-36">
            <CSelect
              v-model="filters.status"
              :options="statusOptions"
              placeholder="All Status"
            />
          </div>
          <button
            @click="exportCsv"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5 cursor-pointer"
          >
            <i class="mdi mdi-export text-sm text-slate-500"></i>
            <span>Export</span>
          </button>
          <button
            @click="$emit('openNewRequest')"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-xs inline-flex items-center gap-2 cursor-pointer"
          >
            <i class="mdi mdi-plus-circle-outline text-base"></i>
            <span>New Request</span>
          </button>
        </div>
      </div>

      <!-- Sticky Batch Action Toolbar (Appears when rows are selected) -->
      <div 
        v-if="selectedRequestIds.length > 0"
        class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-3 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs"
      >
        <div class="flex items-center gap-2 font-bold text-blue-700 dark:text-blue-400">
          <i class="mdi mdi-checkbox-multiple-marked-circle text-base"></i>
          <span>{{ selectedRequestIds.length }} request(s) selected</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
          <button
            @click="$emit('batchApprove')"
            class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs transition-colors cursor-pointer inline-flex items-center gap-1"
          >
            <i class="mdi mdi-check-all"></i> Batch Approve
          </button>
          <button
            @click="$emit('batchMarkPaid')"
            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs transition-colors cursor-pointer inline-flex items-center gap-1"
          >
            <i class="mdi mdi-cash-check"></i> Mark as Paid
          </button>
          <button
            @click="$emit('clearSelection')"
            class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold rounded-lg text-xs cursor-pointer"
          >
            Clear Selection
          </button>
        </div>
      </div>
    </div>

    <!-- Requests Queue Data Table Container (Supports Mouse Drag-to-Scroll) -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-sm overflow-hidden">
      <div 
        ref="tableContainer"
        class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table class="w-full border-collapse text-left text-xs whitespace-nowrap">
          <thead>
            <tr class="bg-slate-50/70 dark:bg-slate-900/30 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200/60 dark:border-slate-700/60 uppercase tracking-wider text-[10px]">
              <th class="px-4 py-3.5 text-center w-10">
                <input
                  type="checkbox"
                  :checked="isAllSelected"
                  @change="$emit('toggleSelectAll')"
                  class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                />
              </th>
              <th class="px-5 py-3.5">Employee</th>
              <th class="px-5 py-3.5">Leave Type</th>
              <th class="px-5 py-3.5 text-right">Credits</th>
              <th class="px-5 py-3.5 text-right">Daily Rate</th>
              <th class="px-5 py-3.5 text-right">Gross Amount</th>
              <th class="px-5 py-3.5 text-right">Net Payout</th>
              <th class="px-5 py-3.5 text-center">Status</th>
              <th class="px-5 py-3.5 text-center">Date Filed</th>
              <th class="px-5 py-3.5 text-right pr-6">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
            <tr 
              v-for="req in paginatedRequests" 
              :key="req.id" 
              class="hover:bg-slate-50/80 dark:hover:bg-slate-750/30 transition-colors"
              :class="{ 'bg-blue-500/5 dark:bg-blue-500/10': selectedRequestIds.includes(req.id) }"
            >
              <!-- Selection Checkbox -->
              <td class="px-4 py-3.5 text-center" @click.stop>
                <input
                  type="checkbox"
                  :checked="selectedRequestIds.includes(req.id)"
                  @change="$emit('toggleSelect', req.id)"
                  class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                />
              </td>

              <!-- Employee Profile -->
              <td class="px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold flex items-center justify-center text-xs shrink-0">
                    {{ getInitials(req.fullname) }}
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-850 dark:text-white">{{ req.fullname }}</h4>
                    <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
                      {{ req.empid }} • {{ req.unit }}
                    </p>
                  </div>
                </div>
              </td>

              <!-- Leave Type -->
              <td class="px-5 py-3.5">
                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                  {{ req.leaveType }}
                </span>
              </td>

              <!-- Converted Credits -->
              <td class="px-5 py-3.5 text-right font-mono font-bold text-slate-800 dark:text-slate-200">
                {{ req.creditsToConvert.toFixed(1) }} Days
              </td>

              <!-- Daily Rate -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-600 dark:text-slate-400">
                ₱{{ formatCurrency(req.dailyRate) }}
              </td>

              <!-- Gross Amount -->
              <td class="px-5 py-3.5 text-right font-mono text-slate-700 dark:text-slate-300">
                ₱{{ formatCurrency(req.grossAmount) }}
              </td>

              <!-- Net Payout -->
              <td class="px-5 py-3.5 text-right font-mono font-black text-blue-600 dark:text-blue-400">
                ₱{{ formatCurrency(req.netAmount) }}
              </td>

              <!-- Status Badge -->
              <td class="px-5 py-3.5 text-center">
                <span 
                  class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 border"
                  :class="getStatusBadgeClass(req.status)"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                  {{ req.status }}
                </span>
              </td>

              <!-- Date Filed -->
              <td class="px-5 py-3.5 text-center text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                {{ formatDate(req.dateSubmitted) }}
              </td>

              <!-- Row Action Buttons -->
              <td class="px-5 py-3.5 text-right pr-6" @click.stop>
                <div class="flex items-center justify-end gap-1.5">
                  <button 
                    @click="$emit('viewDetails', req)"
                    title="View Request Details"
                    class="p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-eye text-xs"></i>
                  </button>

                  <button 
                    v-if="req.status === 'Submitted' || req.status === 'Under Review'"
                    @click="$emit('review', req)"
                    title="Review & Audit Request"
                    class="p-1.5 rounded-lg border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-shield-check-outline text-xs"></i>
                  </button>

                  <button 
                    v-if="req.status === 'Approved'"
                    @click="$emit('payout', req)"
                    title="Mark as Paid / Disbursed"
                    class="p-1.5 rounded-lg border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-cash-check text-xs"></i>
                  </button>
                </div>
              </td>
            </tr>

            <!-- Empty Queue State -->
            <tr v-if="paginatedRequests.length === 0">
              <td colspan="10" class="py-12 text-center text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-file-document-outline text-4xl opacity-30"></i>
                <p class="text-xs font-bold mt-2">No Leave Conversion Requests Found</p>
                <p class="text-[10px] opacity-80 mt-0.5">Try adjusting your search query or filter options.</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
        <div>
          Showing <span class="font-bold text-slate-800 dark:text-white">{{ paginatedRequests.length }}</span> of <span class="font-bold text-slate-800 dark:text-white">{{ requests.length }}</span> requests
        </div>
        <div class="flex items-center gap-2">
          <button 
            :disabled="currentPage === 1"
            @click="currentPage--"
            class="px-3 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-40 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700"
          >
            Previous
          </button>
          <span class="font-bold text-slate-700 dark:text-slate-300">Page {{ currentPage }} of {{ totalPages }}</span>
          <button 
            :disabled="currentPage >= totalPages"
            @click="currentPage++"
            class="px-3 py-1 rounded-lg border border-slate-200 dark:border-slate-700 disabled:opacity-40 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  requests: { type: Array, required: true },
  filters: { type: Object, required: true },
  selectedRequestIds: { type: Array, default: () => [] },
  isAllSelected: { type: Boolean, default: false }
});

const emit = defineEmits([
  'review',
  'payout',
  'viewDetails',
  'openNewRequest',
  'toggleSelectAll',
  'toggleSelect',
  'batchApprove',
  'batchMarkPaid',
  'clearSelection',
  'exportCsv'
]);

const currentPage = ref(1);
const pageSize = ref(10);

const totalPages = computed(() => Math.ceil(props.requests.length / pageSize.value) || 1);

const paginatedRequests = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value;
  return props.requests.slice(start, start + pageSize.value);
});

const leaveTypeOptions = [
  { label: 'All Leave Types', value: 'All' },
  { label: 'Vacation Leave', value: 'Vacation Leave' },
  { label: 'Sick Leave', value: 'Sick Leave' }
];

const statusOptions = [
  { label: 'All Statuses', value: 'All' },
  { label: 'Submitted', value: 'Submitted' },
  { label: 'Under Review', value: 'Under Review' },
  { label: 'Approved', value: 'Approved' },
  { label: 'Paid', value: 'Paid' },
  { label: 'Rejected', value: 'Rejected' }
];

// Table Mouse Drag-to-Scroll Handler
const tableContainer = ref(null);
let isMouseDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.closest('button')) return;
  isMouseDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', stopDrag);
}

function onMouseMove(e) {
  if (!isMouseDown) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isMouseDown = false;
  window.removeEventListener('mousemove', onMouseMove);
  window.removeEventListener('mouseup', stopDrag);
}

function exportCsv() {
  emit('exportCsv');
}

function getInitials(name) {
  if (!name) return '';
  return name.split(' ').map(n => n[0]).join('').slice(0, 2);
}

function formatDate(dateStr) {
  if (!dateStr) return '-';
  return new Date(dateStr).toLocaleDateString(undefined, {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return '0.00';
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function getStatusBadgeClass(status) {
  switch (status) {
    case 'Paid':
      return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20';
    case 'Approved':
      return 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20';
    case 'Submitted':
      return 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20';
    case 'Under Review':
      return 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20';
    case 'Rejected':
      return 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20';
    default:
      return 'bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20';
  }
}
</script>
