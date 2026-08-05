<template>
  <Modal 
    :show="show" 
    @update:show="close"
    dialogClass="max-w-xl"
  >
    <div>
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/60 flex items-center justify-between">
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-radar text-xl text-blue-500"></i>
          <span>Manual Audit Scan</span>
        </h3>
        <button 
          type="button" 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-6 space-y-6 text-slate-700 dark:text-slate-300 text-xs">
        
        <!-- 1. Select Time Period Coverage -->
        <div class="space-y-3">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            1. Select Time Period Coverage
          </label>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.period === 'today' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.period = 'today'"
            >
              <i class="mdi mdi-calendar-today text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Today</span>
            </button>

            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.period === 'yesterday' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.period = 'yesterday'"
            >
              <i class="mdi mdi-calendar-minus text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Yesterday</span>
            </button>

            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.period === 'date_range' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.period = 'date_range'"
            >
              <i class="mdi mdi-calendar-range text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Date Range</span>
            </button>

            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.period === 'current_pay_period' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.period = 'current_pay_period'"
            >
              <i class="mdi mdi-clock-check-outline text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Pay Period</span>
            </button>
          </div>

          <!-- Date Range Pickers if date_range selected -->
          <div v-if="form.period === 'date_range'" class="grid grid-cols-2 gap-3 p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-150 dark:border-slate-800 mt-2">
            <div>
              <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">Start Date</label>
              <input 
                type="date" 
                v-model="form.startDate"
                class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-250 dark:border-slate-700 rounded-lg focus:outline-none focus:border-blue-500 text-slate-700 dark:text-slate-200"
              />
            </div>
            <div>
              <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">End Date</label>
              <input 
                type="date" 
                v-model="form.endDate"
                class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-250 dark:border-slate-700 rounded-lg focus:outline-none focus:border-blue-500 text-slate-700 dark:text-slate-200"
              />
            </div>
          </div>
        </div>

        <!-- 2. Select Target Entity Coverage -->
        <div class="space-y-3">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            2. Select Target Scope
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.coverage === 'entire_company' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.coverage = 'entire_company'"
            >
              <i class="mdi mdi-domain text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Entire Company</span>
            </button>

            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.coverage === 'department' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.coverage = 'department'"
            >
              <i class="mdi mdi-account-group text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Department</span>
            </button>

            <button 
              type="button"
              class="flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.coverage === 'employee' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-400 font-bold' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-600 dark:text-slate-400'"
              @click="form.coverage = 'employee'"
            >
              <i class="mdi mdi-account text-lg mb-0.5"></i>
              <span class="text-[10px] uppercase tracking-wide">Specific Employee</span>
            </button>
          </div>

          <!-- Conditional Inputs for Department / Employee -->
          <div v-if="form.coverage === 'department'" class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-150 dark:border-slate-800 mt-2">
            <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">Select Department</label>
            <c-select 
              v-model="form.department" 
              :options="departmentOptions" 
              placeholder="Select Department" 
            />
          </div>

          <div v-if="form.coverage === 'employee'" class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-150 dark:border-slate-800 mt-2 space-y-1">
            <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">Search Employee ID / Name</label>
            <input 
              type="text" 
              v-model="form.employeeSearch"
              placeholder="Type employee name or ID..."
              class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-250 dark:border-slate-700 rounded-lg focus:outline-none focus:border-blue-500 text-slate-700 dark:text-slate-200"
            />
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700/80 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/40">
        <button 
          type="button" 
          @click="close"
          class="px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button 
          type="button" 
          class="flex items-center gap-2 px-5 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 transition-all cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed shadow-md shadow-blue-500/20"
          :disabled="isLoading"
          @click="submit"
        >
          <i v-if="isLoading" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-radar text-sm"></i>
          <span>Run Audit Scan</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  form: {
    type: Object,
    required: true
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:show", "submit-scan"]);

const departmentOptions = ["Engineering", "HR", "Product", "Operations", "Marketing", "Finance"];

function close() {
  emit("update:show", false);
}

function submit() {
  emit("submit-scan");
}
</script>
