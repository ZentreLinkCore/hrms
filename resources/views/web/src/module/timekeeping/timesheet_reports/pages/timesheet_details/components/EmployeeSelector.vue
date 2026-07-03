<template>
  <div class="relative w-full md:w-80" ref="dropdownRef">
    <!-- Toggle Button displaying Selected Employee -->
    <button 
      type="button"
      class="w-full flex items-center justify-between gap-3 px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-teal-500 dark:hover:border-teal-600 focus:outline-none focus:ring-4 focus:ring-teal-500/10 transition-all text-left shadow-sm select-none"
      @click="isOpen = !isOpen"
    >
      <div class="flex items-center gap-3 min-w-0" v-if="selectedEmployee">
        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-xs font-black text-slate-700 dark:text-slate-200 overflow-hidden shrink-0">
          <img 
            v-if="hasCustomProfile(selectedEmployee.profile)"
            class="w-full h-full object-cover" 
            :src="getProfileImage(selectedEmployee.profile)" 
            alt=""
          />
          <span v-else>{{ getInitials(selectedEmployee.fullname) }}</span>
        </div>
        <div class="min-w-0">
          <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate leading-tight">
            {{ selectedEmployee.fullname }}
          </p>
          <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 mt-0.5 truncate uppercase tracking-wider">
            {{ selectedEmployee.empid }} • {{ selectedEmployee.position }}
          </p>
        </div>
      </div>
      
      <div class="flex items-center gap-2 text-slate-400" v-else>
        <i class="mdi mdi-account-search text-base"></i>
        <span class="text-xs font-medium">Select Employee...</span>
      </div>

      <i 
        class="mdi mdi-chevron-down text-slate-400 dark:text-slate-500 text-lg transition-transform duration-200"
        :class="{ 'rotate-180 text-teal-600': isOpen }"
      ></i>
    </button>

    <!-- Dropdown Menu Panel -->
    <transition
      enter-active-class="transition duration-100 ease-out"
      enter-from-class="transform scale-95 opacity-0"
      enter-to-class="transform scale-100 opacity-100"
      leave-active-class="transition duration-75 ease-in"
      leave-from-class="transform scale-100 opacity-100"
      leave-to-class="transform scale-95 opacity-0"
    >
      <div 
        v-show="isOpen"
        class="absolute left-0 right-0 z-50 mt-2 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xl overflow-hidden flex flex-col max-h-[360px]"
      >
        <!-- Search bar inside dropdown -->
        <div class="p-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 sticky top-0">
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Search by name, ID or position..." 
              class="w-full pl-9 pr-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
              @click.stop
            />
          </div>
        </div>

        <!-- Scrollable Employee Options List -->
        <div class="overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/50 grow scrollbar-thin">
          <div 
            v-for="item in employees" 
            :key="item.empid"
            class="flex items-center gap-3 p-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 cursor-pointer transition-colors"
            :class="{ 'bg-teal-500/5 dark:bg-teal-950/20 border-l-4 border-teal-500 pl-2': selectedEmployee?.empid === item.empid }"
            @click="onSelect(item)"
          >
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-xs font-black text-slate-700 dark:text-slate-200 overflow-hidden shrink-0">
              <img 
                v-if="hasCustomProfile(item.profile)"
                class="w-full h-full object-cover" 
                :src="getProfileImage(item.profile)" 
                alt=""
              />
              <span v-else>{{ getInitials(item.fullname) }}</span>
            </div>
            <div class="min-w-0 flex-1">
              <p 
                class="text-xs font-bold text-slate-800 dark:text-white truncate leading-tight"
                :class="{ 'text-teal-600 dark:text-teal-400': selectedEmployee?.empid === item.empid }"
              >
                {{ item.fullname }}
              </p>
              <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-400 dark:text-slate-500 font-semibold uppercase">
                <span class="tracking-wider">{{ item.empid }}</span>
                <span>•</span>
                <span class="truncate max-w-[120px]">{{ item.position }}</span>
                <span v-if="item.unit">•</span>
                <span v-if="item.unit" class="text-teal-600/70 dark:text-teal-500/70 truncate max-w-[80px]">{{ item.unit }}</span>
              </div>
            </div>
            <i class="mdi mdi-check-circle text-teal-500 text-base shrink-0" v-if="selectedEmployee?.empid === item.empid"></i>
          </div>
          
          <div v-if="employees.length === 0" class="p-8 text-center text-slate-400 dark:text-slate-500 text-xs font-medium">
            <i class="mdi mdi-account-search-outline text-xl block mb-1"></i>
            No matching employees found
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { onClickOutside } from '@vueuse/core';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const props = defineProps({
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  selectedEmployee: {
    type: Object,
    default: null
  },
  modelValue: {
    type: String,
    default: ""
  }
});

const emit = defineEmits(['selectEmployee', 'update:modelValue']);
const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const isOpen = ref(false);
const dropdownRef = ref(null);

// Bind search query text using computed property mapping update:modelValue
const searchQuery = ref("");
import { watch } from 'vue';
watch(searchQuery, (val) => {
  emit('update:modelValue', val);
});

onClickOutside(dropdownRef, () => {
  isOpen.value = false;
});

function onSelect(item) {
  emit('selectEmployee', item);
  isOpen.value = false;
}
</script>
