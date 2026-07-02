<template>
  <div class="flex items-center gap-2 select-none">
    <!-- Unified Date Navigation & Picker Control Group -->
    <div
      class="period-picker-group flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl h-[38px] px-1 gap-1 shadow-sm shrink-0">
      <!-- Prev Button -->
      <button type="button"
        class="w-7 h-7 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shrink-0"
        @click="getPeriod({ prev: 'prev', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
        :disabled="!change_period_flag" title="Previous Period">
        <i class="mdi mdi-chevron-left text-base"></i>
      </button>

      <!-- Seamless Date Range Input -->
      <v-date-picker v-model:value="data.selectedCutoffPeriod" type="date" range format="YYYY-MM-DD" separator=" ~ "
        placeholder="Select date range"
        :input-class="'!h-6 !p-0 !bg-transparent !border-0 !shadow-none !text-[11px] !font-bold text-center !text-slate-700 dark:!text-slate-200 cursor-pointer focus:outline-none !whitespace-nowrap'"
        :clearable="false" :render-input-text="renderInputText"
        @change="getPeriod({ period: data.selectedCutoffPeriod.map(date => normalizeDate(date)) })"></v-date-picker>

      <!-- Next Button -->
      <button type="button"
        class="w-7 h-7 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all disabled:opacity-40 disabled:cursor-not-allowed shrink-0"
        @click="getPeriod({ next: 'next', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
        :disabled="!change_period_flag" title="Next Period">
        <i class="mdi mdi-chevron-right text-base"></i>
      </button>
    </div>

    <!-- Standalone Reload Button (Matches modern toolbars) -->
    <button type="button"
      class="w-[38px] h-[38px] flex items-center justify-center bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-all shadow-sm shrink-0"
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
  if (!Array.isArray(value) || value.length < 2) {
    return "Select date range";
  }

  const format = (date) => {
    return new Intl.DateTimeFormat("en-US", {
      month: "short",
      day: "numeric",
    }).format(new Date(date));
  };

  const start = format(value[0]);
  const end = format(value[1]);

  const year = new Date(value[1]).getFullYear();

  return `${start} – ${end}, ${year}`;
};

const getPeriod = (params) => {
  emit("periodChanged", params);
}
</script>

<style scoped>
/* Scoped adjustments targeting only this component to prevent global leakage */
.period-picker-group :deep(.mx-datepicker) {
  width: 14.5rem !important;
}

/* Completely hide input border/shadow on this seamless instance */
.period-picker-group :deep(.mx-datepicker .mx-input) {
  border: none !important;
  background: transparent !important;
  box-shadow: none !important;
  padding: 0 !important;
}
</style>