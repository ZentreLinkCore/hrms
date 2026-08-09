import { ref, computed, onMounted } from 'vue';
import { useApplicationStatusApi, ApplicationStatusItem } from '../api/application_status.api';

export function useApplicationStatus() {
  const api = useApplicationStatusApi();
  const isLoading = ref(false);
  const activeCategory = ref('all');
  const searchQuery = ref('');
  const statusItems = ref<ApplicationStatusItem[]>([]);
  const totalItems = ref(0);

  const categories = [
    { id: 'all', label: 'All Statuses', icon: 'mdi-view-grid-outline' },
    { id: 'shifts_logs', label: 'Shifts & Logs', icon: 'mdi-account-edit-outline' },
    { id: 'overtime_travel', label: 'Overtime & Travel', icon: 'mdi-clock-edit-outline' },
    { id: 'leaves', label: 'Leaves', icon: 'mdi-calendar-minus' },
  ];

  const statusModules = [
    {
      name: 'Log Sheet',
      category: 'shifts_logs',
      categoryLabel: 'Shifts & Logs',
      icon: 'mdi mdi-clock-edit-outline',
      path: '/employee/application-status/log-sheet',
      featured: true,
      description: 'View attendance adjustment requests, missed log punch corrections, and track approval status.',
      colorClasses: 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 border-violet-200/60 dark:border-violet-800/50',
      tags: ['Attendance Adjustment', 'Missed Logs', 'Correction Status', 'Audit Trail'],
    },
    {
      name: 'Change Shift',
      category: 'shifts_logs',
      categoryLabel: 'Shifts & Logs',
      icon: 'mdi mdi-swap-horizontal',
      path: '/employee/application-status/change-shift',
      featured: false,
      description: 'Track shift change requests, schedule swap approvals, and monitor supervisor review stages.',
      colorClasses: 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/50',
      tags: ['Shift Swaps', 'Schedule Request', 'Approval Stages', 'Supervisor Review'],
    },
    {
      name: 'Overtime',
      category: 'overtime_travel',
      categoryLabel: 'Overtime & Travel',
      icon: 'mdi mdi-account-clock-outline',
      path: '/employee/application-status/overtime',
      featured: true,
      description: 'Monitor overtime filings, rendered OT hours, pre/post overtime approvals, and total hours claimed.',
      colorClasses: 'bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 border-orange-200/60 dark:border-orange-800/50',
      tags: ['OT Claims', 'Rendered Hours', 'Approval Workflow', 'Overtime Filings'],
    },
    {
      name: 'Official Business Trip',
      category: 'overtime_travel',
      categoryLabel: 'Overtime & Travel',
      icon: 'mdi mdi-briefcase-outline',
      path: '/employee/application-status/official-business-trip',
      featured: false,
      description: 'Track business trip requests, field duty approvals, and off-site travel itinerary status.',
      colorClasses: 'bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/50',
      tags: ['Field Work', 'Travel Filings', 'Itinerary Approval', 'Off-Site Duty'],
    },
    {
      name: 'Leaves',
      category: 'leaves',
      categoryLabel: 'Leaves',
      icon: 'mdi mdi-calendar-minus',
      path: '/employee/application-status/leaves',
      featured: true,
      description: 'View leave applications, monitor multi-tier approval stages, and inspect attachments & history.',
      colorClasses: 'bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/50',
      tags: ['Annual & Sick Leave', 'Approval Progress', 'Leave History', 'Attachment Review'],
    },
  ];

  function getCategoryCount(catId: string) {
    if (catId === 'all') return statusModules.length;
    return statusModules.filter((m) => m.category === catId).length;
  }

  const filteredModules = computed(() => {
    return statusModules.filter((m) => {
      const matchesCategory = activeCategory.value === 'all' || m.category === activeCategory.value;
      const q = searchQuery.value.trim().toLowerCase();
      const matchesSearch =
        !q ||
        m.name.toLowerCase().includes(q) ||
        m.description.toLowerCase().includes(q) ||
        m.categoryLabel.toLowerCase().includes(q) ||
        m.tags.some((t) => t.toLowerCase().includes(q));

      return matchesCategory && matchesSearch;
    });
  });

  async function fetchStatus(params: Record<string, any> = {}) {
    isLoading.value = true;
    try {
      const res = await api.getApplicationStatus(params);
      statusItems.value = res.data || [];
      totalItems.value = res.total || 0;
    } catch (err) {
      console.error('Failed to load application status:', err);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    fetchStatus();
  });

  return {
    isLoading,
    activeCategory,
    searchQuery,
    categories,
    statusModules,
    filteredModules,
    getCategoryCount,
    statusItems,
    totalItems,
    fetchStatus,
  };
}
