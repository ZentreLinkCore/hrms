<template>
  <div class="flex items-center gap-2">
    <!-- Unified Date Navigation & Picker Control Group -->
    <div
      class="period-picker-group flex items-center bg-slate-100 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 rounded-xl h-9 px-1 gap-1 shadow-sm shrink-0">
      <!-- Prev Button -->
      <button type="button"
        class="w-7 h-7 flex items-center justify-center hover:bg-white dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shrink-0 cursor-pointer"
        @click="getPeriod({ prev: 'prev', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
        :disabled="!change_period_flag" title="Previous Period">
        <i class="mdi mdi-chevron-left text-lg"></i>
      </button>

      <!-- Seamless Date Range Input -->
      <v-date-picker v-model:value="data.selectedCutoffPeriod" type="date" range format="YYYY-MM-DD" separator=" ~ "
        placeholder="Select date range"
        :input-class="'!h-7 !p-0 !bg-transparent !border-0 !shadow-none !text-xs !font-bold text-center !text-slate-800 dark:!text-slate-100 cursor-pointer focus:outline-none !whitespace-nowrap'"
        :clearable="false" :render-input-text="renderInputText"
        @change="getPeriod({ period: data.selectedCutoffPeriod.map(date => normalizeDate(date)) })"></v-date-picker>

      <!-- Next Button -->
      <button type="button"
        class="w-7 h-7 flex items-center justify-center hover:bg-white dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shrink-0 cursor-pointer"
        @click="getPeriod({ next: 'next', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
        :disabled="!change_period_flag" title="Next Period">
        <i class="mdi mdi-chevron-right text-lg"></i>
      </button>
    </div>

    <!-- Standalone Reload Button (Matches modern toolbars) -->
    <button type="button"
      class="w-9 h-9 flex items-center justify-center bg-slate-100 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 hover:bg-white dark:hover:bg-slate-800 rounded-xl text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all shadow-sm shrink-0 cursor-pointer"
      v-if="reload" @click="emit('update:change_period_flag', false); getPeriod({ reload: 'reload' })"
      title="Reload Period">
      <i class="mdi mdi-reload text-base"></i>
    </button>
  </div>
</template>

<script setup>
const emit = defineEmits(["periodChanged", "update:change_period_flag"]);
const props = defineProps({
  data: { type: [Object, Array], default: () => ({}) },
  change_period_flag: { type: Boolean, default: false },
  reload: { type: Boolean, default: true },
});

const normalizeDate = (value) => {
  if (!value) return "";

  const date = value instanceof Date ? value : new Date(value);
  if (Number.isNaN(date.getTime())) return "";

  const year = date.getFullYear();
  const month = `${date.getMonth() + 1}`.padStart(2, "0");
  const day = `${date.getDate()}`.padStart(2, "0");

  return `${year}-${month}-${day}`;
};

const renderInputText = (value) => {
  if (!Array.isArray(value) || value.length < 2 || !value[0] || !value[1]) {
    return "Select date range";
  }

  const parseDate = (val) => {
    if (!val) return null;
    if (val instanceof Date) return Number.isNaN(val.getTime()) ? null : val;
    const str = String(val).trim();
    const d = new Date(str.includes("-") ? str.replace(/-/g, "/") : str);
    return Number.isNaN(d.getTime()) ? null : d;
  };

  const d1 = parseDate(value[0]);
  const d2 = parseDate(value[1]);

  if (!d1 || !d2) {
    return "Select date range";
  }

  const format = (d) => {
    return new Intl.DateTimeFormat("en-US", {
      month: "short",
      day: "numeric",
    }).format(d);
  };

  const start = format(d1);
  const end = format(d2);
  const year = d2.getFullYear();

  return `${start} – ${end}, ${year}`;
};

const getPeriod = (params) => {
  emit("periodChanged", params);
};
</script>

<style scoped>
/* Scoped adjustments targeting only this component to prevent global leakage */
.period-picker-group :deep(.mx-datepicker) {
  width: auto !important;
  min-width: 12.5rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Completely hide input border/shadow on this seamless instance */
.period-picker-group :deep(.mx-datepicker .mx-input) {
  border: none !important;
  background: transparent !important;
  box-shadow: none !important;
  padding: 0 0.25rem !important;
  text-align: center !important;
}

/* Hide the overlapping calendar icon rendered inside mx-datepicker */
.period-picker-group :deep(.mx-icon-calendar),
.period-picker-group :deep(svg.mx-icon-calendar),
.period-picker-group :deep(.mx-icon-clear) {
  display: none !important;
}
</style>