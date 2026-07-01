<template>
  <Modal v-model:show="showValue" dialogClass="max-w-lg">
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-2xl transition-all duration-300">
      <!-- Header -->
      <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
            <i class="mdi mdi-tune-vertical text-blue-600 dark:text-blue-400 text-xl"></i>
          </div>
          <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
            Search Filters
          </h3>
        </div>
        <button @click="showValue = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-all p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/50">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Body -->
      <div class="px-6 py-6 space-y-6 overflow-y-auto max-h-[70vh]">
        <div class="space-y-5">
          <!-- Employee Select -->
          <div class="space-y-2">
            <label class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider ml-1">Search Employee</label>
            <CSelect 
              :options="data.filter.value.employees" 
              v-model="search.employee"
              placeholder="Select specific employee..." 
              class="w-full"
            />
          </div>

          <!-- Position and Unit Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2">
              <label class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider ml-1">Position / Role</label>
              <CSelect 
                :options="data.filter.value.positions" 
                v-model="search.position"
                placeholder="All Positions" 
              />
            </div>
            <div class="space-y-2">
              <label class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider ml-1">Classification / Unit</label>
              <CSelect 
                :options="data.filter.value.units" 
                v-model="search.unit"
                placeholder="All Classifications" 
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="px-6 py-5 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex items-center justify-end gap-3">
        <button 
          @click.prevent="handleReset"
          class="inline-flex items-center justify-center px-5 py-2.5 text-xs font-black text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/20 border border-slate-200 dark:border-slate-800 rounded-xl transition-all duration-200 uppercase tracking-widest">
          <i class="mdi mdi-refresh text-lg mr-2"></i>
          Reset All
        </button>
        <button 
          @click.prevent="handleSearch"
          class="inline-flex items-center justify-center px-8 py-2.5 text-xs font-black text-white bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 rounded-xl shadow-lg shadow-teal-500/20 transition-all duration-200 uppercase tracking-widest transform hover:-translate-y-0.5 active:translate-y-0">
          <i class="mdi mdi-magnify text-lg mr-2"></i>
          Apply Filters
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import Modal from "@/src/components/Modal.vue";

const router = useRouter();
const route = useRoute();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    show: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['update:show']);

const showValue = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const search = ref({
    employee: '',
    position: '',
    unit: ''
});

// Sync input search values with url params on modal open
watch(showValue, (newVal) => {
    if (newVal) {
        search.value = {
            employee: route.query.empid || '',
            position: route.query.position || '',
            unit: route.query.unit || ''
        };
    }
});

async function handleSearch() {
    const urlData = {
        empid: search.value.employee,
        position: search.value.position,
        unit: search.value.unit,
    };
    
    await props.data.fetchEmployees(urlData);
    
    router.push({
        path: "/hr/employees",
        query: urlData,
    });
}

async function handleReset() {
    search.value = {
        employee: '',
        position: '',
        unit: ''
    };
    await props.data.fetchEmployees();
    
    router.push({
        path: "/hr/employees"
    });
}
</script>