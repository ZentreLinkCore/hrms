<template>
  <Modal 
    :show="show" 
    @update:show="close"
    dialogClass="max-w-md"
  >
    <div>
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/60 flex items-center justify-between">
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-1.5">
          <i class="mdi mdi-calendar-edit text-lg text-blue-500"></i>
          <span>{{ isEdit ? 'Edit Holiday Details' : 'Configure New Holiday' }}</span>
        </h3>
        <button 
          type="button" 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body Form -->
      <form @submit.prevent="submit" class="px-6 py-6 space-y-4 text-xs text-slate-700 dark:text-slate-350">
        
        <!-- Holiday Name -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Holiday Name <span class="text-rose-500">*</span>
          </label>
          <input 
            type="text" 
            v-model="form.name"
            placeholder="e.g. Christmas Day"
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
            required
          />
        </div>

        <!-- Date selection -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Holiday Date <span class="text-rose-500">*</span>
          </label>
          <input 
            type="date" 
            v-model="form.date"
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors cursor-pointer"
            required
          />
        </div>

        <!-- Holiday Type & Rate row -->
        <div class="grid grid-cols-2 gap-3">
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Holiday Type
            </label>
            <select 
              v-model="form.type"
              class="w-full px-3 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
            >
              <option value="Regular">Regular Holiday</option>
              <option value="Special Non-Working">Special Non-Working</option>
              <option value="Special Working">Special Working</option>
              <option value="Company Holiday">Company Holiday</option>
            </select>
          </div>
          
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Wage Premium Rate (%)
            </label>
            <input 
              type="number" 
              v-model.number="form.rate"
              min="0"
              class="w-full px-3.5 py-2 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
              required
            />
          </div>
        </div>

        <!-- Description notes -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Description Notes
          </label>
          <textarea 
            rows="3" 
            v-model="form.description"
            placeholder="Type notes or details regarding holiday coverage..."
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          ></textarea>
        </div>
      </form>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-750/80 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/40">
        <button 
          type="button" 
          @click="close"
          class="px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-slate-650 hover:bg-slate-100 dark:text-slate-350 dark:hover:bg-slate-850/50 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button 
          type="button" 
          class="flex items-center gap-1.5 px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 transition-all cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
          :disabled="isLoading"
          @click="submit"
        >
          <i v-if="isLoading" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-check-bold text-sm"></i>
          <span>{{ isEdit ? 'Save Changes' : 'Create Holiday' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  holiday: {
    type: Object,
    default: null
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

const emit = defineEmits(["update:show", "submit-holiday"]);

const isEdit = computed(() => !!props.holiday);

function close() {
  emit("update:show", false);
}

function submit() {
  emit("submit-holiday");
}
</script>
