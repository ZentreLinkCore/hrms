<template>
  <div
    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 p-6 text-white shadow-lg border border-blue-500/30">
    <!-- Decorative background elements -->
    <div class="absolute -right-16 -top-16 w-48 h-48 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
    <div class="absolute -left-16 -bottom-16 w-36 h-36 rounded-full bg-indigo-500/20 blur-lg pointer-events-none"></div>

    <div class="relative flex flex-col items-center justify-center text-center space-y-4">
      <!-- Icon indicator -->
      <div
        class="w-12 h-12 rounded-full bg-white/15 flex items-center justify-center shadow-inner backdrop-blur-sm border border-white/20 animate-pulse">
        <i class="mdi mdi-clock-digital text-2xl text-white"></i>
      </div>

      <!-- Date -->
      <div class="text-sm font-semibold uppercase tracking-wider text-blue-100">
        {{ date || 'Loading Today\'s Date...' }}
      </div>

      <!-- Digital Clock display -->
      <div
        class="font-mono text-4xl md:text-5xl font-extrabold tracking-widest text-white drop-shadow-md bg-slate-950/20 px-6 py-3.5 rounded-2xl border border-white/10 backdrop-blur-md">
        <span v-if="time">
          {{ formattedTime.hours }}<span class="animate-pulse-colon inline-block px-0.5">:</span>{{
            formattedTime.minutes }}<span class="animate-pulse-colon inline-block px-0.5">:</span>{{ formattedTime.seconds
          }} <span class="text-xl md:text-2xl font-bold ml-1 text-blue-200">{{ formattedTime.ampm }}</span>
        </span>
        <span v-else class="text-lg tracking-normal font-sans font-medium text-blue-100">Initializing Terminal...</span>
      </div>

      <!-- Sub-label -->
      <div
        class="flex items-center gap-1.5 text-xs text-blue-100 font-medium bg-blue-800/40 px-3 py-1 rounded-full border border-blue-400/20">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
        <span>Terminal Active & Syncing (UTC+8)</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  time: {
    type: String,
    required: true
  },
  date: {
    type: String,
    required: true
  }
});

// Parse the clockTime string (e.g., "11:53:10 AM") into parts for styling
const formattedTime = computed(() => {
  if (!props.time) return { hours: "00", minutes: "00", seconds: "00", ampm: "" };

  try {
    const [timePart, ampm] = props.time.split(" ");
    const [hours, minutes, seconds] = timePart.split(":");
    return { hours, minutes, seconds, ampm };
  } catch (err) {
    console.error("Error formatting clock display:", err);
    return { hours: "00", minutes: "00", seconds: "00", ampm: "" };
  }
});
</script>

<style scoped>
@keyframes pulse-colon {

  0%,
  100% {
    opacity: 1;
  }

  50% {
    opacity: 0.3;
  }
}

.animate-pulse-colon {
  animation: pulse-colon 1.5s infinite;
}
</style>
