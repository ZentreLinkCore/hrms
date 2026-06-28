<template>
  <!-- Mobile View -->
  <DashboardMobile v-if="isMobile" />

  <!-- Desktop View -->
  <div v-else class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/40 dark:bg-slate-900/10 min-h-screen">
    
    <!-- 1. Welcome Banner component -->
    <WelcomeBanner 
      :user="user" 
      :formatted-period="formattedPeriod" 
      @refresh="handleRefresh"
    />

    <!-- 2. KPI Metrics Summary Cards -->
    <KpiCards 
      :pending-count="totalStats.pending" 
      :approved-count="totalStats.approved" 
      :active-loan-balance="loansMetrics.activeBalance" 
      :monthly-deduction="loansMetrics.nextDeductionAmount" 
    />

    <!-- 3. Main Split Grid (Actions on right, lists/announcements on left) -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      
      <!-- Left Column: Tables and feeds (2/3 width) -->
      <div class="xl:col-span-2 flex flex-col gap-6">
        <!-- Recent Applications -->
        <RecentApplications 
          :applications="recentApplications" 
          :loading="isLoadingTimekeeping"
          @view-details="viewAppDetails"
        />

        <!-- Announcements Feed -->
        <AnnouncementsFeed 
          :announcements="announcements"
          :loading="isLoadingAnnouncements"
          @select-announcement="viewAnnouncement"
        />
      </div>

      <!-- Right Column: Sidebar Actions & Limits (1/3 width) -->
      <div class="flex flex-col gap-6">
        <!-- Quick Actions shortcut cards -->
        <QuickActions />

        <!-- Leave Credits Progress -->
        <LeaveCredits 
          :credits="scheduleData.leaveCredits?.data" 
          :loading="isLoadingTimekeeping"
        />

        <!-- Upcoming Holidays -->
        <UpcomingHolidays 
          :holidays="scheduleData.holidays" 
          :loading="isLoadingTimekeeping"
        />
      </div>

    </div>

    <!-- Application Details Modal -->
    <Modal :show="showAppModal" @update:show="showAppModal = $event" dialog-class="max-w-lg">
      <div v-if="selectedApp">
        <!-- Modal Title Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="getStatusDotClass(selectedApp.status)"></span>
            <h3 class="text-sm font-black text-slate-900 dark:text-white">
              {{ selectedApp.str_type }} Details
            </h3>
          </div>
          <button @click="showAppModal = false" class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
            <i class="mdi mdi-close text-2xl"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-6 space-y-5">
          <div v-if="isLoadingAppDetails" class="space-y-4 py-8 flex flex-col items-center justify-center">
            <LoadingState :loading="true" />
            <span class="text-xs text-slate-400 font-semibold">Retrieving request details...</span>
          </div>
          
          <div v-else class="grid grid-cols-2 gap-4 text-xs">
            <!-- Ref ID -->
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Reference Number</p>
              <p class="text-slate-900 dark:text-white font-bold mt-1">#{{ appDetails.id }}</p>
            </div>
            <!-- Doc Number -->
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Document Number</p>
              <p class="text-slate-900 dark:text-white font-bold mt-1">{{ appDetails.docnumber || '---' }}</p>
            </div>
            <!-- Date Filed -->
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Filed / Applied</p>
              <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.date }}</p>
            </div>
            <!-- Status -->
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Status</p>
              <p class="mt-1">
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider', getStatusClass(appDetails.status)]">
                  {{ getStatusText(appDetails.status) }}
                </span>
              </p>
            </div>

            <!-- Type Specific Info -->
            <div class="col-span-2 border-t border-slate-100 dark:border-slate-800 pt-4 mt-2">
              <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-[10px] uppercase tracking-wider">Request Information</h5>
              
              <div class="grid grid-cols-2 gap-4 bg-slate-50/50 dark:bg-slate-900/20 p-3 rounded-xl border border-slate-100 dark:border-slate-800/80">
                <!-- Change Shift -->
                <template v-if="selectedApp.type === 'cs'">
                  <div>
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Original Shift</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.old_shift || '---' }}</p>
                  </div>
                  <div>
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Requested Shift</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1 text-indigo-650 dark:text-indigo-400">{{ appDetails.new_shift || '---' }}</p>
                  </div>
                </template>

                <!-- Attendance Adjustment (AA) / Overtime (OT) / Leave / Official Business (OBT) -->
                <template v-else>
                  <div v-if="appDetails.stime || appDetails.timein">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Start Time</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.stime || appDetails.timein }}</p>
                  </div>
                  <div v-if="appDetails.etime || appDetails.timeout">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">End Time</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.etime || appDetails.timeout }}</p>
                  </div>
                  <div v-if="appDetails.hrs || appDetails.planhrs">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Hours Claimed</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.hrs || appDetails.planhrs }} hrs</p>
                  </div>
                  <div v-if="appDetails.leave_type || appDetails.obt_type">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Category Detail</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1 text-indigo-650 dark:text-indigo-400">{{ appDetails.leave_type || appDetails.obt_type }}</p>
                  </div>
                </template>
              </div>
            </div>

            <!-- Remarks -->
            <div class="col-span-2 border-t border-slate-100 dark:border-slate-800 pt-4">
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Employee Notes / Remarks</p>
              <p class="text-slate-700 dark:text-slate-350 font-medium mt-1.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 leading-relaxed italic">
                "{{ appDetails.remarks || 'No remarks provided.' }}"
              </p>
            </div>

            <!-- Approver and Dates -->
            <div v-if="appDetails.approver || appDetails.date_approve || appDetails.cancel_at" class="col-span-2 grid grid-cols-2 gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
              <div v-if="appDetails.approver">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Approver</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.approver }}</p>
              </div>
              <div v-if="appDetails.date_approve">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Approved</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.date_approve }}</p>
              </div>
              <div v-if="appDetails.cancel_at">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Cancelled</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.cancel_at }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/20">
          <button 
            @click="showAppModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-150 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
          >
            Close
          </button>
          
          <button 
            v-if="appDetails.status === 0"
            @click="handleCancelApplication"
            class="px-4 py-2 text-xs font-bold text-white bg-rose-605 hover:bg-rose-700 rounded-xl transition-colors shadow-sm"
          >
            Cancel Request
          </button>
        </div>
      </div>
    </Modal>

    <!-- Announcement Details Modal -->
    <Modal :show="showAnnouncementModal" @update:show="showAnnouncementModal = $event" dialog-class="max-w-2xl">
      <div v-if="selectedAnnouncement">
        <!-- Modal Title Header -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400">
              {{ selectedAnnouncement.category }}
            </span>
            <span class="text-xs text-slate-400 font-semibold">Published on {{ selectedAnnouncement.published_at }}</span>
          </div>
          <button @click="showAnnouncementModal = false" class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
            <i class="mdi mdi-close text-2xl"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-6 space-y-6">
          <div>
            <h3 class="text-lg md:text-xl font-black text-slate-900 dark:text-white leading-snug">
              {{ selectedAnnouncement.title }}
            </h3>
            
            <div class="flex items-center gap-2 mt-3 text-xs text-slate-500 dark:text-slate-400">
              <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-350 flex items-center justify-center shrink-0">
                <i class="mdi mdi-account text-xs"></i>
              </div>
              <div>
                <span class="font-bold text-slate-800 dark:text-slate-200">{{ selectedAnnouncement.author?.name }}</span>
                <span class="mx-1.5 text-slate-450">&middot;</span>
                <span class="font-medium text-slate-450">{{ selectedAnnouncement.author?.role }}</span>
              </div>
            </div>
          </div>

          <!-- Announcement Content -->
          <div 
            class="prose prose-slate dark:prose-invert max-w-none text-xs leading-relaxed text-slate-600 dark:text-slate-350 border-t border-b border-slate-100 dark:border-slate-800 py-5 my-2" 
            v-html="selectedAnnouncement.content" 
          />

          <!-- Attachments -->
          <div v-if="selectedAnnouncement.attachments && selectedAnnouncement.attachments.length > 0">
            <h5 class="text-xs font-bold text-slate-850 dark:text-slate-300 uppercase tracking-wider mb-2.5">Attachments</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <a 
                v-for="(file, fIdx) in selectedAnnouncement.attachments" 
                :key="fIdx"
                :href="file.url"
                download
                class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-slate-750 bg-slate-50 dark:bg-slate-900/50 hover:bg-indigo-50/20 hover:border-indigo-200 dark:hover:border-indigo-900 transition-all text-xs font-bold group"
              >
                <div class="flex items-center gap-2 min-w-0">
                  <i class="mdi mdi-file-pdf-box text-xl text-rose-500 shrink-0"></i>
                  <span class="text-slate-700 dark:text-slate-300 truncate" :title="file.name">{{ file.name }}</span>
                </div>
                <span class="text-[10px] text-slate-400 shrink-0 ml-2 group-hover:text-indigo-650">{{ file.size }}</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/20">
          <button 
            @click="showAnnouncementModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-150 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
          >
            Close
          </button>
        </div>
      </div>
    </Modal>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue';
import { useToast } from 'vue-toastification';

// Sub-components
import WelcomeBanner from './WelcomeBanner.vue';
import KpiCards from './KpiCards.vue';
import LeaveCredits from './LeaveCredits.vue';
import QuickActions from './QuickActions.vue';
import RecentApplications from './RecentApplications.vue';
import AnnouncementsFeed from './AnnouncementsFeed.vue';
import UpcomingHolidays from './UpcomingHolidays.vue';

// Global Components
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';

// Composables & API
import { useMobileTimekeeping } from '../../composables/useMobileTimekeeping';
import { useAnnouncement } from '../../announcement/script/useAnnouncement';
import { useLoans } from '../../loans/script/useLoans';
import { useApiRequest as useTimekeepingApi } from '../../timekeeping_applications/script/useApiRequest';

// Mobile View
import DashboardMobile from '@mobile/src/module/employee/dashboard/pages/DashboardMobile.vue';

// Injections
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
const user = inject('user', ref({}));

const toast = useToast();
const timekeepingApi = useTimekeepingApi();

// Composables State
const { 
  scheduleData, 
  formattedPeriod, 
  initialize: initTimekeeping, 
  loadSchedule, 
  isLoading: isLoadingTimekeeping 
} = useMobileTimekeeping();

const { 
  announcements, 
  fetchAnnouncements, 
  isLoading: isLoadingAnnouncements, 
  markAsRead 
} = useAnnouncement();

const { 
  fetchLoans, 
  metrics: loansMetrics 
} = useLoans();

// Modals state
const showAppModal = ref(false);
const selectedApp = ref(null);
const isLoadingAppDetails = ref(false);
const appDetails = ref({});

const showAnnouncementModal = ref(false);
const selectedAnnouncement = ref(null);

// Computed stats mapped from timekeeping app Status
const totalStats = computed(() => {
  const stats = { pending: 0, approved: 0, declined: 0 };
  if (scheduleData.appStatus) {
    scheduleData.appStatus.forEach(status => {
      stats.pending += parseInt(status.pending) || 0;
      stats.approved += parseInt(status.approved) || 0;
      stats.declined += parseInt(status.declined) || 0;
    });
  }
  return stats;
});

// Computed list of recent requests
const recentApplications = computed(() => {
  const apps = scheduleData.application_status?.data || [];
  return apps;
});

// Fetch detailed app properties
const viewAppDetails = async (app) => {
  selectedApp.value = app;
  showAppModal.value = true;
  isLoadingAppDetails.value = true;
  
  try {
    const details = await timekeepingApi.getApplicationDetails(app.id, app.type);
    
    // Process formatting matching mobile formatters
    const formatTime = (time) => {
      if (!time) return '';
      return time.substring(0, 5);
    };

    const buildDetails = {
      id: details.id,
      docnumber: details.docnumber,
      date: details.date || app.date,
      remarks: details.remarks,
      status: details.status,
      approver: details.approver,
      cancel_at: details.cancel_at,
      date_approve: details.date_approve
    };

    // Format specific attributes depending on application category
    if (app.type === 'cs') {
      buildDetails.old_shift = details.oldshift_str || '---';
      buildDetails.new_shift = details.newshift_str || '---';
    } else if (app.type === 'aa') {
      buildDetails.timein = formatTime(details.stime);
      buildDetails.timeout = formatTime(details.etime);
      buildDetails.hrs = details.hrs;
    } else if (app.type === 'ot') {
      buildDetails.stime = formatTime(details.stime);
      buildDetails.etime = formatTime(details.etime);
      buildDetails.planhrs = details.planhrs;
    } else if (app.type === 'obt') {
      buildDetails.obt_type = details.obt_type;
      buildDetails.hrs = details.hrs;
    } else if (app.type === 'leave') {
      buildDetails.shift = details.shift_str;
      buildDetails.stime = formatTime(details.stime);
      buildDetails.etime = formatTime(details.etime);
      buildDetails.hrs = details.hrs;
      buildDetails.leave_type = details.leavetype_str || details.type || 'Leave';
    }

    appDetails.value = buildDetails;
  } catch (error) {
    console.error('Failed to load details:', error);
    // Fallback block
    appDetails.value = {
      id: app.id,
      docnumber: app.docnumber || '---',
      date: app.date,
      remarks: app.remarks || '---',
      status: app.status
    };
  } finally {
    isLoadingAppDetails.value = false;
  }
};

// Cancel application handler
const handleCancelApplication = async () => {
  if (!selectedApp.value) return;
  
  if (confirm('Are you sure you want to cancel this application?')) {
    try {
      const res = await timekeepingApi.cancelApplication(selectedApp.value.id, selectedApp.value.type);
      toast.success(res?.message || 'Application cancelled successfully.');
      showAppModal.value = false;
      await loadSchedule(); // Refresh dashboard stats
    } catch (error) {
      toast.error(error.response?.data?.message || 'Failed to cancel application.');
    }
  }
};

// Open details for company announcement
const viewAnnouncement = async (announcement) => {
  selectedAnnouncement.value = announcement;
  showAnnouncementModal.value = true;
  
  // Mark as read immediately when viewed if it's unread
  if (!announcement.read) {
    try {
      announcement.read = true;
      await markAsRead(announcement.id);
    } catch (e) {
      console.error(e);
    }
  }
};

// Refresh action
const handleRefresh = async () => {
  try {
    await Promise.all([
      loadSchedule(),
      fetchAnnouncements(),
      fetchLoans()
    ]);
    toast.success('Dashboard data refreshed.');
  } catch (err) {
    toast.error('Failed to refresh data.');
  }
};

// Status Helpers
const getStatusText = (status) => {
  const statuses = {
    0: 'Pending',
    1: 'Approved',
    2: 'Declined',
    3: 'Cancelled'
  };
  return statuses[status] || 'Unknown';
};

const getStatusClass = (status) => {
  if (status === 0) return 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400';
  if (status === 1) return 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400';
  if (status === 2) return 'bg-rose-100 dark:bg-rose-900/40 text-rose-750 dark:text-rose-455';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
};

const getStatusDotClass = (status) => {
  if (status === 0) return 'bg-amber-500 dark:bg-amber-400';
  if (status === 1) return 'bg-emerald-500 dark:bg-emerald-400';
  if (status === 2) return 'bg-rose-500 dark:bg-rose-455';
  return 'bg-slate-400 dark:bg-slate-500';
};

// Lifecycle
onMounted(async () => {
  if (!isMobile.value) {
    await Promise.all([
      initTimekeeping(),
      fetchAnnouncements(),
      fetchLoans()
    ]);
  }
});
</script>