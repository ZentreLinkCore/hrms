<template>
  <Modal v-model:show="showValue" dialogClass="max-w-lg">
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-2xl transition-all duration-300">
      <!-- Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-filter-variant text-blue-600 dark:text-blue-400"></i>
          Search Filters : Employees
        </h3>
        <button @click="showValue = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
          <i class="mdi mdi-close text-2xl"></i>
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
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex items-center justify-end gap-3">
        <button 
          @click.prevent="handleReset"
          class="inline-flex items-center px-4 py-2 text-sm font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/20 border border-rose-200 dark:border-rose-800 rounded-lg transition-all duration-200">
          <i class="mdi mdi-refresh-circle mr-1.5 text-lg"></i>
          Reset All
        </button>
        <button 
          @click.prevent="handleSearch"
          class="inline-flex items-center px-6 py-2 text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 rounded-lg shadow-md shadow-teal-500/20 transition-all duration-200">
          <i class="mdi mdi-magnify mr-1.5 text-lg"></i>
          Apply Filters
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed } from "vue";
import { useRouter } from "vue-router";
import Modal from "@/src/components/Modal.vue";

const router = useRouter();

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