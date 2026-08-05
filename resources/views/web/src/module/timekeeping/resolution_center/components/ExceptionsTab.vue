<template>
  <div class="space-y-6">
    <!-- Filter Deck -->
    <div
      class="p-4 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 w-full">
        <!-- Search Input -->
        <div class="relative min-w-0">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <i class="mdi mdi-magnify text-lg"></i>
          </span>
          <input type="text" placeholder="Search employee or ID..." v-model="store.searchQuery.value"
            class="w-full pl-10 pr-4 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors" />
        </div>

        <!-- Unit Selector -->
        <c-select v-model="store.selectedUnit.value" :options="unitOptions" placeholder="All Departments" clearable />

        <!-- Severity Selector -->
        <c-select v-model="store.selectedSeverity.value" :options="severityOptions" placeholder="All Severities" clearable />

        <!-- Type Selector -->
        <c-select v-model="store.selectedType.value" :options="issueTypeOptions" placeholder="All Issues" clearable />

        <!-- Status Selector -->
        <c-select v-model="store.selectedStatus.value" :options="statusOptions" placeholder="All Statuses" clearable />
      </div>

      <!-- Reset button -->
      <button type="button"
        class="shrink-0 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-450 bg-slate-100 hover:bg-blue-50 dark:bg-slate-900/50 dark:hover:bg-blue-950/20 border border-slate-250/50 dark:border-slate-800 transition-all cursor-pointer"
        @click="store.resetFilters">
        <i class="mdi mdi-refresh text-sm"></i>
        <span>Reset</span>
      </button>
    </div>

    <!-- Skeletons Loader -->
    <TableSkeleton v-if="store.isLoading.value" :columns="6" :rows="4" :hasAvatar="true" />

    <!-- Table content -->
    <div v-else-if="store.exceptionsList.value.length > 0"
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 overflow-hidden shadow-sm">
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
            <tr
              class="bg-slate-50/50 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 text-[10px] font-black text-slate-450 uppercase tracking-widest">
              <th class="px-6 py-4">Employee</th>
              <th class="px-6 py-4">Exception Detail</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4">Severity</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40 text-xs text-slate-700 dark:text-slate-350">
            <tr v-for="item in store.paginatedExceptions.value" :key="item.id"
              class="hover:bg-slate-50/40 dark:hover:bg-slate-850/20 transition-all duration-150">
              <!-- Employee Profile Block -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div
                    class="w-9 h-9 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center border border-blue-500/20 shadow-xs shrink-0 overflow-hidden">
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
                <p class="text-[10px] text-slate-400 dark:text-slate-400 mt-1 leading-normal">
                  {{ item.description }}
                </p>
                <div v-if="item.status === 'Resolved'"
                  class="mt-1.5 p-1.5 bg-slate-50 dark:bg-slate-900/60 rounded border border-slate-100 dark:border-slate-850 text-[10px] text-slate-500 dark:text-slate-400 leading-normal">
                  <span class="font-bold">Resolution:</span> {{ item.resolution_details }}
                  <span class="block mt-0.5 text-slate-400 dark:text-slate-500">By {{ item.resolved_by }} at {{
                    item.resolved_at }}</span>
                </div>
              </td>

              <!-- Exception Date -->
              <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-900 dark:text-white">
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
                <button v-if="item.status !== 'Resolved'" type="button"
                  class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-white bg-blue-500/10 hover:bg-blue-600 dark:text-blue-400 dark:hover:text-white border border-blue-500/20 hover:border-transparent transition-all cursor-pointer"
                  @click="store.openResolveModal(item)">
                  <i class="mdi mdi-auto-fix"></i>
                  <span>Resolve</span>
                </button>
                <span v-else class="text-[10px] text-slate-400 dark:text-slate-500 italic">
                  Complete
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="store.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-blue-500 transition-colors shadow-sm cursor-pointer">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="store.paginationData.value" :current-page="store.currentPage.value"
            :total-pages="store.totalPages.value" :limit="3" :is-loading="store.isLoading.value"
            @page-changed="(page) => (store.currentPage.value = page)" />
        </div>
      </div>
    </div>

    <!-- Empty Results layout -->
    <EmptyState v-else title="No Attendance Exceptions Found"
      description="All employees have clean biometric swipes and schedules in this filter selection." />
  </div>
</template>

<script setup>
import { ref } from "vue";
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

// Map severity/status text to StatusBadge's known status keys, keeping the original text as the label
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
