<template>
  <!-- Unified Main Card Container -->
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    
    <!-- Filter Deck & Tabs Header Toolbar -->
    <div class="p-4 md:p-5 border-b border-slate-200/60 dark:border-slate-700 space-y-4">
      
      <!-- Upper Header Toolbar: Title on Left, Tabs & Controls on Right -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
        
        <!-- Left: Section Title & Subtitle Block -->
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center border border-blue-500/20 shrink-0">
            <i class="mdi mdi-radar text-xl"></i>
          </div>
          <div>
            <h4 class="font-black text-slate-900 dark:text-white text-xs uppercase tracking-wider flex items-center gap-2 leading-none">
              <span>Attendance Exceptions Auditor</span>
              <span class="px-2 py-0.5 text-[9px] font-bold rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                {{ (store.exceptionsList.value || []).length }} Filtered
              </span>
            </h4>
            <p class="text-[10px] text-slate-400 mt-1 leading-none">
              Real-time biometric punch variance auditor and exception resolver.
            </p>
          </div>
        </div>

        <!-- Right: Tab Navigation Pill Strip & Action Buttons -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          
          <!-- Tab Navigation Pill Strip -->
          <div class="flex items-center p-1 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 no-print">
            <!-- 1. System Exceptions Tab -->
            <button 
              type="button"
              @click="store.activeTab.value = 'exceptions'"
              :class="[
                'px-3 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                store.activeTab.value === 'exceptions'
                  ? 'bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 shadow-xs'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-alert-octagram-outline text-sm"></i>
              <span>System Exceptions</span>
              <span 
                v-if="store.stats.value.unresolvedExceptions > 0"
                class="text-[9px] font-bold px-1.5 py-0.5 rounded-full"
                :class="store.activeTab.value === 'exceptions' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-200 dark:border-rose-800' : 'bg-rose-500 text-white'"
              >
                {{ store.stats.value.unresolvedExceptions }}
              </span>
            </button>

            <!-- 2. Employee Disputes Tab -->
            <button 
              type="button"
              @click="store.activeTab.value = 'disputes'"
              :class="[
                'px-3 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-2',
                store.activeTab.value === 'disputes'
                  ? 'bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 shadow-xs'
                  : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
              ]"
            >
              <i class="mdi mdi-message-bulleted text-sm"></i>
              <span>Employee Disputes</span>
              <span 
                v-if="store.stats.value.pendingDisputes > 0"
                class="text-[9px] font-bold px-1.5 py-0.5 rounded-full"
                :class="store.activeTab.value === 'disputes' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-200 dark:border-amber-800' : 'bg-amber-500 text-white'"
              >
                {{ store.stats.value.pendingDisputes }}
              </span>
            </button>
          </div>

          <!-- Action Buttons (Reset & Scan) -->
          <button 
            type="button"
            class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 bg-slate-100 hover:bg-blue-50 dark:bg-slate-900/60 dark:hover:bg-blue-950/30 border border-slate-200 dark:border-slate-700 transition-all cursor-pointer"
            @click="store.resetFilters"
          >
            <i class="mdi mdi-refresh text-sm"></i>
            <span>Reset</span>
          </button>

          <button 
            type="button"
            class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-md shadow-blue-500/20 border border-blue-400/20 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
            :disabled="store.isScanning.value"
            @click="store.openScanModal"
          >
            <i v-if="store.isScanning.value" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-radar text-sm"></i>
            <span>{{ store.isScanning.value ? 'Scanning...' : 'Run Audit Scan' }}</span>
          </button>
        </div>
      </div>

      <!-- Lower Filter Grid: 6 Aligned Columns -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <!-- Search Input (Pixel-aligned with CSelect) -->
        <div class="relative min-w-0 flex items-center">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
            <i class="mdi mdi-magnify text-base"></i>
          </span>
          <input 
            type="text" 
            placeholder="Search employee or ID..." 
            v-model="store.searchQuery.value"
            class="w-full h-10 pl-9 pr-8 text-sm font-medium bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 placeholder:font-normal transition-all" 
          />
          <button 
            v-if="store.searchQuery.value" 
            @click="store.searchQuery.value = ''" 
            type="button" 
            class="absolute right-2.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer"
          >
            <i class="mdi mdi-close-circle text-xs"></i>
          </button>
        </div>

        <!-- Pay Period Selector -->
        <CSelect v-model="store.selectedPayPeriod.value" :options="store.payPeriodOptions.value" placeholder="All Pay Periods" />

        <!-- Unit Selector -->
        <CSelect v-model="store.selectedUnit.value" :options="unitOptions" placeholder="All Departments" clearable />

        <!-- Severity Selector -->
        <CSelect v-model="store.selectedSeverity.value" :options="severityOptions" placeholder="All Severities" clearable />

        <!-- Type Selector -->
        <CSelect v-model="store.selectedType.value" :options="issueTypeOptions" placeholder="All Issues" clearable />

        <!-- Status Selector -->
        <CSelect v-model="store.selectedStatus.value" :options="statusOptions" placeholder="All Statuses" clearable />
      </div>
    </div>

    <!-- Progressive Audit Scanning Bar -->
    <div 
      v-if="store.isScanning.value" 
      class="p-4 bg-blue-50 dark:bg-blue-950/30 border-b border-blue-200 dark:border-blue-800/60 flex flex-col gap-2 transition-all duration-300"
    >
      <div class="flex items-center justify-between text-xs text-blue-900 dark:text-blue-200 font-semibold">
        <span class="flex items-center gap-1.5">
          <i class="mdi mdi-radar text-blue-500 animate-spin text-sm"></i>
          {{ store.scanMessage.value }}
        </span>
        <span class="font-mono">{{ store.scanProgress.value }}%</span>
      </div>
      <div class="w-full h-1.5 bg-blue-200/50 dark:bg-blue-900/50 rounded-full overflow-hidden">
        <div 
          class="h-full bg-blue-600 dark:bg-blue-400 transition-all duration-200" 
          :style="{ width: `${store.scanProgress.value}%` }"
        ></div>
      </div>
    </div>

    <!-- Skeletons Loader -->
    <TableSkeleton v-if="store.isLoading.value" :columns="6" :rows="5" :hasAvatar="true" />

    <!-- Pure Scanner Display Table inside Card (ALWAYS KEEP TABLE HEADERS VISIBLE) -->
    <div v-else class="relative">
      <div
        ref="tableContainerRef"
        class="overflow-x-auto scrollbar-thin select-none cursor-grab active:cursor-grabbing"
        @mousedown="handleMouseDown"
        @mouseleave="handleMouseLeave"
        @mouseup="handleMouseUp"
        @mousemove="handleMouseMove"
      >
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/70 dark:bg-slate-900/50 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-widest">
              <th class="px-6 py-4">Employee</th>
              <th class="px-6 py-4">Exception Detail</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4">Severity</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <template v-if="(store.paginatedExceptions.value || []).length > 0">
              <tr 
                v-for="item in store.paginatedExceptions.value" 
                :key="item.id"
                class="hover:bg-slate-50/60 dark:hover:bg-slate-850/40 transition-colors duration-150"
              >
                <!-- Employee Profile Block -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center border border-blue-500/20 shadow-xs shrink-0 overflow-hidden">
                      <img v-if="hasCustomProfile(item.profile)" class="w-full h-full object-cover" :src="getProfileImage(item.profile)" :alt="item.fullname" />
                      <span v-else>{{ getInitials(item.fullname) }}</span>
                    </div>
                    <div class="min-w-0">
                      <p class="font-bold text-slate-900 dark:text-white leading-tight truncate">{{ item.fullname }}</p>
                      <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ item.empid }} • {{ item.position }}</p>
                    </div>
                  </div>
                </td>

                <!-- Exception Detail description -->
                <td class="px-6 py-4 max-w-sm">
                  <p class="font-black text-slate-900 dark:text-white leading-tight flex items-center gap-1.5">
                    <i class="mdi mdi-alert-circle-outline text-amber-500"></i>
                    <span>{{ item.issue_type }}</span>
                  </p>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 leading-normal">
                    {{ item.description }}
                  </p>
                  <div 
                    v-if="item.status === 'Resolved'"
                    class="mt-1.5 p-2 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-150 dark:border-slate-850 text-[10px] text-slate-500 dark:text-slate-400 leading-normal"
                  >
                    <span class="font-bold text-slate-800 dark:text-slate-200">Resolution:</span> {{ item.resolution_details }}
                    <span class="block mt-0.5 text-[9px] text-slate-400">By {{ item.resolved_by }} at {{ item.resolved_at }}</span>
                  </div>
                </td>

                <!-- Exception Date -->
                <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-semibold text-slate-800 dark:text-slate-200">
                  {{ item.date }}
                </td>

                <!-- Exception Severity -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <StatusBadge :status="getSeverityBadgeStatus(item.severity)" :customLabel="item.severity" />
                </td>

                <!-- Exception Status -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <StatusBadge :status="getExceptionBadgeStatus(item.status)" :customLabel="item.status" />
                </td>

                <!-- Quick action resolver button -->
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <!-- Case 1: Pending Leave Filing — Awaiting Manager/HR Approval (No manual HR action needed) -->
                  <span 
                    v-if="item.status !== 'Resolved' && (item.issue_type && item.issue_type.includes('Pending'))"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60"
                    title="Awaiting leave approval from Manager/HR. Auto-resolves once approved."
                  >
                    <i class="mdi mdi-clock-outline text-xs animate-pulse text-amber-500"></i>
                    <span>Awaiting Approval</span>
                  </span>

                  <!-- Case 2: Unresolved Exception — Active Manual Resolver Button -->
                  <button 
                    v-else-if="item.status !== 'Resolved'" 
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-white bg-blue-500/10 hover:bg-blue-600 dark:text-blue-400 dark:hover:text-white border border-blue-500/20 hover:border-transparent transition-all cursor-pointer shadow-xs"
                    @click="store.openResolveModal(item)"
                  >
                    <i class="mdi mdi-auto-fix"></i>
                    <span>Resolve</span>
                  </button>

                  <!-- Case 3: Resolved / Auto-cleared Exception -->
                  <span 
                    v-else 
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/60"
                  >
                    <i class="mdi mdi-check-circle text-xs"></i>
                    <span>Fixed</span>
                  </span>
                </td>
              </tr>
            </template>

            <!-- Inline Empty State Row inside Table -->
            <tr v-else>
              <td colspan="6" class="p-8 md:p-12 text-center">
                <EmptyState 
                  title="No Attendance Exceptions Found"
                  description="All employees have clean biometric swipes and schedules in this filter selection." 
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div v-if="(store.exceptionsList.value || []).length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select 
            v-model="store.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-blue-500 transition-colors shadow-sm cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination 
            :data="store.paginationData.value" 
            :current-page="store.currentPage.value"
            :total-pages="store.totalPages.value" 
            :limit="3" 
            :is-loading="store.isLoading.value"
            @page-changed="(page) => (store.currentPage.value = page)" 
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import CSelect from "@/src/components/select/CSelect.vue";
import TableSkeleton from "@/src/components/TableSkeleton.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

const unitOptions = ["Engineering", "HR", "Product", "Operations", "Marketing", "Finance"];
const severityOptions = ["High", "Medium", "Low"];
const issueTypeOptions = ["Missing Punch-Out", "Overtime Variance", "Schedule Deviation", "Double Punch-In", "Grace Period Violation"];
const statusOptions = ["Unresolved", "Resolved"];

const getSeverityBadgeStatus = (severity) => {
  if (severity === "High") return "rejected";
  if (severity === "Medium") return "warning";
  return "low";
};

const getExceptionBadgeStatus = (status) => (status === "Resolved" ? "approved" : "pending");

// Table horizontal drag-to-scroll handlers
const tableContainerRef = ref(null);
const isMouseDown = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);

const handleMouseDown = (e) => {
  const target = e.target;
  if (target && target.closest && target.closest("button, input, a, select, label")) return;

  isMouseDown.value = true;
  if (!tableContainerRef.value) return;
  startX.value = e.pageX - tableContainerRef.value.offsetLeft;
  scrollLeft.value = tableContainerRef.value.scrollLeft;
};

const handleMouseLeave = () => {
  isMouseDown.value = false;
};

const handleMouseUp = () => {
  isMouseDown.value = false;
};

const handleMouseMove = (e) => {
  if (!isMouseDown.value || !tableContainerRef.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainerRef.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  tableContainerRef.value.scrollLeft = scrollLeft.value - walk;
};
</script>
