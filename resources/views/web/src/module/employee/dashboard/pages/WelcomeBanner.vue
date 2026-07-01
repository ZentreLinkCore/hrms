<template>
  <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-700 via-amber-600 to-orange-600 p-6 md:p-8 shadow-lg text-white border border-amber-500/20">
    <!-- Decorative shapes -->
    <div class="absolute top-0 right-0 -mt-16 -mr-16 w-56 h-56 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 -mb-12 w-72 h-72 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-60 pointer-events-none"></div>

    <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="flex items-center gap-4 md:gap-5">
        <!-- Avatar -->
        <div class="w-16 h-16 md:w-[4.5rem] md:h-[4.5rem] rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 overflow-hidden flex items-center justify-center shrink-0 shadow-inner group">
          <img
            v-if="hasCustomProfile(user?.profile)"
            :src="getProfileImage(user?.profile)"
            alt="Profile Avatar"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
          />
          <div
            v-else
            class="w-full h-full bg-gradient-to-br from-white/30 to-white/10 flex items-center justify-center text-white font-bold text-xl md:text-2xl uppercase"
          >
            {{ getInitials(user?.fullname) }}
          </div>
        </div>

        <div>
          <p class="text-xs font-semibold text-amber-100/80 uppercase tracking-wider">{{ timeGreeting }}</p>
          <h2 class="text-xl md:text-2xl lg:text-3xl font-bold tracking-tight text-white mt-0.5">
            Welcome back, {{ user?.fname || 'Employee' }}!
          </h2>
          <div class="flex flex-wrap items-center gap-2 mt-3">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-amber-50">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
              </svg>
              ID: {{ user?.empid || '---' }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-amber-50">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              Cutoff: {{ formattedPeriod || 'Loading…' }}
            </span>
            <span
              v-if="pendingCount > 0"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-400/20 backdrop-blur-sm border border-amber-300/30 text-xs font-semibold text-amber-50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              {{ pendingCount }} pending request{{ pendingCount !== 1 ? 's' : '' }}
            </span>
          </div>
        </div>
      </div>

      <!-- Right side: clock + next holiday -->
      <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-stretch gap-3 shrink-0">
        <!-- Live clock -->
        <div class="flex flex-col items-center justify-center py-3 px-5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner min-w-[180px]">
          <span class="text-[10px] font-bold text-amber-100/70 uppercase tracking-widest">Local Time</span>
          <span class="text-2xl md:text-3xl font-bold font-mono tracking-wide text-white mt-1 tabular-nums">
            {{ currentTime }}
          </span>
          <span class="text-[11px] font-medium text-amber-100/80 mt-1">{{ currentDate }}</span>
        </div>

        <!-- Next holiday teaser -->
        <div
          v-if="nextHoliday"
          class="flex items-center gap-3 py-3 px-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 min-w-[180px]"
        >
          <div class="w-10 h-10 rounded-lg bg-white/15 flex flex-col items-center justify-center shrink-0">
            <span class="text-[8px] font-bold uppercase leading-none text-amber-100">{{ nextHoliday.monthname }}</span>
            <span class="text-sm font-bold font-mono leading-none text-white">{{ nextHoliday.day }}</span>
          </div>
          <div class="min-w-0">
            <p class="text-[10px] font-semibold text-amber-100/70 uppercase tracking-wide">Next Holiday</p>
            <p class="text-xs font-bold text-white truncate">{{ nextHoliday.title }}</p>
            <p v-if="daysUntilHoliday !== null" class="text-[10px] text-amber-100/80 mt-0.5">
              {{ daysUntilHoliday === 0 ? 'Today!' : daysUntilHoliday === 1 ? 'Tomorrow' : `In ${daysUntilHoliday} days` }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  user: { type: Object, default: () => ({}) },
  formattedPeriod: { type: String, default: '' },
  pendingCount: { type: Number, default: 0 },
  nextHoliday: { type: Object, default: null }
});

defineEmits(['refresh']);

const currentTime = ref('');
const currentDate = ref('');
let timer = null;

const timeGreeting = computed(() => {
  const hour = new Date().getHours();
  if (hour < 12) return 'Good morning';
  if (hour < 17) return 'Good afternoon';
  return 'Good evening';
});

const daysUntilHoliday = computed(() => {
  if (!props.nextHoliday?.monthname || !props.nextHoliday?.day) return null;
  const now = new Date();
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const monthIdx = monthNames.findIndex(m => m.toLowerCase() === props.nextHoliday.monthname.toLowerCase().slice(0, 3));
  if (monthIdx < 0) return null;
  const holidayDate = new Date(now.getFullYear(), monthIdx, parseInt(props.nextHoliday.day));
  if (holidayDate < now) holidayDate.setFullYear(now.getFullYear() + 1);
  const diff = Math.ceil((holidayDate - now) / (1000 * 60 * 60 * 24));
  return diff >= 0 ? diff : null;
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
    weekday: 'long',
    month: 'short',
    day: 'numeric'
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
