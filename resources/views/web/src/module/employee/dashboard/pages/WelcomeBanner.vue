<template>
  <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 md:p-8 shadow-lg text-white border border-indigo-500/10 mb-6">
    <!-- Decorative background shapes -->
    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/3 -mb-10 w-64 h-64 bg-pink-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="flex items-center gap-4 md:gap-6">
        <!-- Profile Avatar -->
        <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 overflow-hidden flex items-center justify-center shrink-0 shadow-inner group">
          <img 
            v-if="hasCustomProfile(user?.profile)" 
            :src="getProfileImage(user?.profile)" 
            alt="Profile Avatar"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
          />
          <div 
            v-else
            class="w-full h-full bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-black text-xl md:text-2xl shadow-inner uppercase"
          >
            {{ getInitials(user?.fullname) }}
          </div>
        </div>

        <div>
          <h1 class="text-xl md:text-2xl lg:text-3xl font-black tracking-tight text-white flex items-center gap-2">
            Hi, {{ user?.fname || 'Employee' }}! <span>{{ greetingEmoji }}</span>
          </h1>
          <p class="text-sm text-indigo-200/80 font-semibold mt-1">
            Employee ID: <span class="text-white">{{ user?.empid || '---' }}</span>
          </p>
          <!-- Current Period Card -->
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10 mt-3 text-xs font-bold text-indigo-100">
            <i class="mdi mdi-calendar-clock text-base text-indigo-300"></i>
            <span>Cutoff: {{ formattedPeriod || 'Loading Period...' }}</span>
          </div>
        </div>
      </div>

      <!-- Live Clock Display -->
      <div class="flex flex-col items-start md:items-end justify-center shrink-0 py-2 px-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md shadow-lg min-w-[200px]">
        <span class="text-[10px] font-bold text-indigo-300 uppercase tracking-widest leading-none mb-1">Live Server Time</span>
        <span class="text-2xl md:text-3xl font-black font-mono tracking-wider leading-none text-white drop-shadow">
          {{ currentTime }}
        </span>
        <span class="text-[11px] font-bold text-indigo-200/80 mt-1.5 leading-none">
          {{ currentDate }}
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  user: {
    type: Object,
    default: () => ({})
  },
  formattedPeriod: {
    type: String,
    default: ''
  }
});

const currentTime = ref('');
const currentDate = ref('');
let timer = null;

const greetingEmoji = computed(() => {
  const hour = new Date().getHours();
  if (hour < 12) return '🌅'; // Morning
  if (hour < 17) return '☀️'; // Afternoon
  return '🌙'; // Evening
});

const updateClock = () => {
  const now = new Date();
  currentTime.value = now.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: true
  });
  
  currentDate.value = now.toLocaleDateString('en-US', {
    weekday: 'short',
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
};

onMounted(() => {
  updateClock();
  timer = setInterval(updateClock, 1000);
});

onUnmounted(() => {
  if (timer) clearInterval(timer);
});
</script>
