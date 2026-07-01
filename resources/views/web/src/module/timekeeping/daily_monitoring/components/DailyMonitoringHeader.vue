<template>
  <header class="space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Reports</span>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Daily Monitoring</span>
        </li>
      </ol>
    </nav>

    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-800 to-slate-800 p-6 md:p-8 shadow-sm">
      <!-- Decorative background svg grid pattern -->
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
            <i class="mdi mdi-monitor-shimmer text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight font-sans">Daily Attendance Monitoring</h1>
            <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
              Track live check-ins, analyze departmental attendance health metrics, review automated exception logs, and inspect detailed employee Daily Time Records.
            </p>
          </div>
        </div>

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
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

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
