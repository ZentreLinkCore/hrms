<template>
  <div class="relative w-full" v-click-outside="closeDropdown">
    <!-- Search Input Bar -->
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
        <i class="mdi mdi-account-search text-xl"></i>
      </div>
      <input
        v-model="store.searchQuery.value"
        type="text"
        placeholder="Enter your name or Employee ID..."
        class="w-full pl-11 pr-10 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 text-sm font-medium shadow-inner"
        @focus="onFocus"
        @keydown.esc="closeDropdown"
      />
      <!-- Clear Button -->
      <button
        v-if="store.searchQuery.value"
        class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition duration-150"
        @click="clearSearch"
      >
        <i class="mdi mdi-close-circle text-lg"></i>
      </button>
    </div>

    <!-- Search Results Dropdown -->
    <transition name="fade-slide">
      <div
        v-if="store.showDropdown.value && store.searchResults.value.length > 0"
        class="absolute z-30 w-full mt-2 bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 rounded-2xl shadow-xl max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/50 backdrop-blur-md"
      >
        <div
          v-for="emp in store.searchResults.value"
          :key="emp.empid"
          class="flex items-center gap-3.5 p-3.5 cursor-pointer hover:bg-blue-50 dark:hover:bg-blue-900/30 transition duration-150 select-none group"
          @click="selectEmployee(emp)"
        >
          <!-- Initials Avatar -->
          <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0 border border-blue-200/50 dark:border-blue-900/30 shadow-sm transition-transform duration-200 group-hover:scale-105">
            {{ getInitials(emp.fullname) }}
          </div>
          
          <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between">
              <p class="text-sm font-bold text-slate-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-150">
                {{ emp.fullname }}
              </p>
              <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-full uppercase tracking-wider">
                {{ emp.empid }}
              </span>
            </div>
            <p class="text-xs text-slate-450 dark:text-slate-400 truncate mt-0.5">
              {{ emp.position }} &bull; <span class="font-medium text-slate-400">{{ emp.unit }}</span>
            </p>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

const closeDropdown = () => {
  props.store.showDropdown.value = false;
};

const onFocus = () => {
  if (props.store.searchQuery.value && props.store.searchResults.value.length > 0) {
    props.store.showDropdown.value = true;
  }
};

const clearSearch = () => {
  props.store.searchQuery.value = "";
  props.store.searchResults.value = [];
  props.store.showDropdown.value = false;
};

const selectEmployee = (emp) => {
  props.store.selectEmployee(emp);
};

const getInitials = (name) => {
  if (!name) return "?";
  return name
    .split(" ")
    .map((n) => n[0])
    .slice(0, 2)
    .join("")
    .toUpperCase();
};
</script>

<style scoped>
.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all 0.2s ease-out;
}

.fade-slide-enter-from {
  opacity: 0;
  transform: translateY(-8px);
}

.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

/* Custom Scrollbar for results dropdown */
::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
.dark ::-webkit-scrollbar-thumb {
  background: #475569;
}
</style>
