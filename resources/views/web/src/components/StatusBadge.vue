<template>
  <span
    :class="[
      'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold select-none border transition-all duration-150',
      badgeStyles.container
    ]"
  >
    <span :class="['w-1.5 h-1.5 rounded-full', badgeStyles.dot]"></span>
    {{ badgeStyles.label }}
  </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: [String, Number],
    required: true
  },
  customLabel: {
    type: String,
    default: ''
  }
});

const badgeStyles = computed(() => {
  const normStatus = String(props.status).toLowerCase().trim();
  
  // Default configurations
  const styles = {
    // Green (Success / Active / Approved)
    active: {
      container: 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30',
      dot: 'bg-emerald-500',
      label: 'Active'
    },
    approved: {
      container: 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30',
      dot: 'bg-emerald-500',
      label: 'Approved'
    },
    success: {
      container: 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30',
      dot: 'bg-emerald-500',
      label: 'Success'
    },
    processed: {
      container: 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30',
      dot: 'bg-emerald-500',
      label: 'Processed'
    },
    1: { // Equivalent to Active/True
      container: 'bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30',
      dot: 'bg-emerald-500',
      label: 'Active'
    },

    // Amber/Yellow (Warning / Pending / Draft)
    draft: {
      container: 'bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30',
      dot: 'bg-amber-500',
      label: 'Draft'
    },
    pending: {
      container: 'bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30',
      dot: 'bg-amber-500',
      label: 'Pending'
    },
    warning: {
      container: 'bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30',
      dot: 'bg-amber-500',
      label: 'Warning'
    },

    // Indigo/Slate (Closed / Finalized)
    closed: {
      container: 'bg-indigo-50 text-indigo-700 border-indigo-200/50 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900/30',
      dot: 'bg-indigo-500',
      label: 'Closed'
    },
    finalized: {
      container: 'bg-indigo-50 text-indigo-700 border-indigo-200/50 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900/30',
      dot: 'bg-indigo-500',
      label: 'Finalized'
    },

    // Orange (Pending Retro — processed regular but retro is still unprocessed)
    'pending retro': {
      container: 'bg-orange-50 text-orange-700 border-orange-200/50 dark:bg-orange-950/25 dark:text-orange-400 dark:border-orange-900/30',
      dot: 'bg-orange-500',
      label: 'Pending Retro'
    },
    pending_retro: {
      container: 'bg-orange-50 text-orange-700 border-orange-200/50 dark:bg-orange-950/25 dark:text-orange-400 dark:border-orange-900/30',
      dot: 'bg-orange-500',
      label: 'Pending Retro'
    },
    'retro pending': {
      container: 'bg-orange-50 text-orange-700 border-orange-200/50 dark:bg-orange-950/25 dark:text-orange-400 dark:border-orange-900/30',
      dot: 'bg-orange-500',
      label: 'Pending Retro'
    },

    // Red (Danger / Inactive / Rejected / Cancelled / No Rate / No Timesheet)
    'no rate': {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'No Rate'
    },
    no_rate: {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'No Rate'
    },
    'no timesheet': {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'No Timesheet'
    },
    no_timesheet: {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'No Timesheet'
    },
    inactive: {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'Inactive'
    },
    rejected: {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'Rejected'
    },
    cancelled: {
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'Cancelled'
    },
    0: { // Equivalent to Inactive/False
      container: 'bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30',
      dot: 'bg-rose-500',
      label: 'Inactive'
    },

    // Blue/Indigo (Info / Processing / Ongoing)
    processing: {
      container: 'bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30',
      dot: 'bg-blue-500',
      label: 'Processing'
    },
    ongoing: {
      container: 'bg-indigo-50 text-indigo-700 border-indigo-200/50 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900/30',
      dot: 'bg-indigo-500',
      label: 'Ongoing'
    },
    info: {
      container: 'bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30',
      dot: 'bg-blue-500',
      label: 'Info'
    }
  };

  const selected = styles[normStatus] || {
    container: 'bg-slate-50 text-slate-700 border-slate-200/50 dark:bg-slate-800/40 dark:text-slate-400 dark:border-slate-700/30',
    dot: 'bg-slate-500',
    label: props.status
  };

  // Override label if customLabel is provided
  if (props.customLabel) {
    selected.label = props.customLabel;
  }

  return selected;
});
</script>
