<template>
  <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-600 p-6 md:p-8 shadow-lg text-white border border-cyan-500/20">
    <div class="absolute top-0 right-0 -mt-16 -mr-16 w-56 h-56 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 -mb-12 w-72 h-72 bg-cyan-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="flex items-center gap-4 md:gap-5">
        <div class="w-16 h-16 md:w-[4.5rem] md:h-[4.5rem] rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shrink-0 shadow-inner">
          <img
            v-if="hasCustomProfile(user?.profile)"
            :src="getProfileImage(user?.profile)"
            alt="Profile"
            class="w-full h-full object-cover rounded-2xl"
          />
          <div
            v-else
            class="w-full h-full flex items-center justify-center text-white font-bold text-xl uppercase"
          >
            {{ getInitials(user?.fullname) }}
          </div>
        </div>

        <div>
          <p class="text-xs font-semibold text-cyan-100/80 uppercase tracking-wider">{{ timeGreeting }}</p>
          <h2 class="text-xl md:text-2xl lg:text-3xl font-bold tracking-tight text-white mt-0.5">
            Welcome back, {{ user?.fname || 'Payroll Officer' }}!
          </h2>
          <div class="flex flex-wrap items-center gap-2 mt-3">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-cyan-50">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ employeesIncluded.toLocaleString() }} in payroll
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-cyan-50">
              Period: {{ formattedPeriod || 'Loading…' }}
            </span>
            <span
              v-if="pendingApprovals > 0"
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-400/20 backdrop-blur-sm border border-amber-300/30 text-xs font-semibold text-amber-50"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
              {{ pendingApprovals }} pending approval{{ pendingApprovals !== 1 ? 's' : '' }}
            </span>
          </div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-stretch gap-3 shrink-0">
        <div class="flex flex-col items-center justify-center py-3 px-5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner min-w-[180px]">
          <span class="text-[10px] font-bold text-cyan-100/70 uppercase tracking-widest">Local Time</span>
          <span class="text-2xl md:text-3xl font-bold font-mono tracking-wide text-white mt-1 tabular-nums">{{ currentTime }}</span>
          <span class="text-[11px] font-medium text-cyan-100/80 mt-1">{{ currentDate }}</span>
        </div>

        <div class="flex items-center gap-3 py-3 px-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 min-w-[180px]">
          <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-cyan-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10px] font-semibold text-cyan-100/70 uppercase tracking-wide">Payroll Progress</p>
            <p class="text-xl font-bold text-white font-mono">{{ payrollProgress }}%</p>
            <p class="text-[10px] text-cyan-100/80 mt-0.5 capitalize">{{ statusLabel }}</p>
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
  employeesIncluded: { type: Number, default: 0 },
  pendingApprovals: { type: Number, default: 0 },
  payrollProgress: { type: Number, default: 0 },
  payrollStatus: { type: String, default: 'in_review' }
});

const currentTime = ref('');
const currentDate = ref('');
let timer = null;

const timeGreeting = computed(() => {
  const hour = new Date().getHours();
  if (hour < 12) return 'Good morning';
  if (hour < 17) return 'Good afternoon';
  return 'Good evening';
});

const statusLabel = computed(() => {
  const map = { in_review: 'In review', approved: 'Approved', draft: 'Draft', released: 'Released' };
  return map[props.payrollStatus] || 'In review';
});

const updateClock = () => {
  const now = new Date();
  currentTime.value = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
  currentDate.value = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
};

onMounted(() => {
  updateClock();
  timer = setInterval(updateClock, 1000);
});

onUnmounted(() => {
  if (timer) clearInterval(timer);
});
</script>
