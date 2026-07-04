<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Reports' },
      { label: 'Daily Monitoring' }
    ]"
    title="Daily Attendance Monitoring"
    description="Track live check-ins, analyze departmental attendance health metrics, review automated exception logs, and inspect detailed employee Daily Time Records."
    icon-class="mdi-monitor-shimmer"
  >
    <template #actions>
      <!-- Real-time Clock Widget -->
      <div class="hidden md:flex flex-col items-end gap-1 px-4 py-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10 shadow-inner">
        <div class="flex items-center gap-1.5 text-white font-black text-sm tracking-widest font-mono">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
          <span>{{ currentTime }}</span>
        </div>
        <div class="text-[9px] uppercase font-bold text-blue-100 tracking-wider">
          {{ currentDate }}
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const currentTime = ref('');
const currentDate = ref('');
let intervalId = null;

const updateClock = () => {
  const now = new Date();
  currentTime.value = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
  currentDate.value = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' });
};

onMounted(() => {
  updateClock();
  intervalId = setInterval(updateClock, 1000);
});

onUnmounted(() => {
  if (intervalId) clearInterval(intervalId);
});
</script>
