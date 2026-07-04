<template>
  <div :class="[
    'relative overflow-hidden rounded-2xl p-6 md:p-8 shadow-lg text-white border transition-all duration-300',
    colorClasses.bg,
    colorClasses.border
  ]">
    <!-- Decorative shapes -->
    <div class="absolute top-0 right-0 -mt-16 -mr-16 w-56 h-56 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    <div :class="['absolute bottom-0 left-1/4 -mb-12 w-72 h-72 rounded-full blur-3xl pointer-events-none', colorClasses.glow]"></div>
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
          <p :class="['text-xs font-semibold uppercase tracking-wider', colorClasses.textTint]">{{ timeGreeting }}</p>
          <h2 class="text-xl md:text-2xl lg:text-3xl font-bold tracking-tight text-white mt-0.5">
            {{ computedTitle }}
          </h2>
          <div class="flex flex-wrap items-center gap-2 mt-3">
            <slot name="badges">
              <!-- Render default badges if slot is empty -->
              <span 
                v-for="(badge, index) in defaultBadges" 
                :key="index"
                :class="[
                  'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg backdrop-blur-sm text-xs font-medium border',
                  badge.type === 'amber' 
                    ? 'bg-amber-400/20 border-amber-300/30 text-amber-50 font-semibold' 
                    : `bg-white/10 border-white/15 text-${portalColor}-50`
                ]"
              >
                <!-- Notification alert pulse for warning badges -->
                <span v-if="badge.type === 'amber'" class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                
                <!-- Icon rendering -->
                <svg v-if="badge.icon === 'user'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <svg v-else-if="badge.icon === 'users'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <svg v-else-if="badge.icon === 'calendar'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <svg v-else-if="badge.icon === 'live'" class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-300 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-300"></span>
                </svg>
                
                {{ badge.label }}
              </span>
            </slot>
          </div>
        </div>
      </div>

      <!-- Right side: clock + next holiday/statistic -->
      <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-stretch gap-3 shrink-0">
        <!-- Live clock -->
        <div class="flex flex-col items-center justify-center py-3 px-5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner min-w-[180px]">
          <span :class="['text-[10px] font-bold uppercase tracking-widest', colorClasses.textTint]">Local Time</span>
          <span class="text-2xl md:text-3xl font-bold font-mono tracking-wide text-white mt-1 tabular-nums">
            {{ currentTime }}
          </span>
          <span :class="['text-[11px] font-medium mt-1', colorClasses.textTint]">{{ currentDate }}</span>
        </div>

        <!-- Next holiday / custom statistic card -->
        <slot name="right-card">
          <!-- Render default holiday card if holiday is provided -->
          <div
            v-if="holiday"
            class="flex items-center gap-3 py-3 px-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 min-w-[180px]"
          >
            <div class="w-10 h-10 rounded-lg bg-white/15 flex flex-col items-center justify-center shrink-0">
              <span :class="['text-[8px] font-bold uppercase leading-none', colorClasses.textTint]">{{ holiday.monthname || holiday.month }}</span>
              <span class="text-sm font-bold font-mono leading-none text-white mt-0.5">{{ holiday.day }}</span>
            </div>
            <div class="min-w-0">
              <p :class="['text-[10px] font-semibold uppercase tracking-wide', colorClasses.textTint]">Next Holiday</p>
              <p class="text-xs font-bold text-white truncate">{{ holiday.title }}</p>
              <p v-if="daysUntilHoliday !== null" :class="['text-[10px] mt-0.5', colorClasses.textTint]">
                {{ daysUntilHoliday === 0 ? 'Today!' : daysUntilHoliday === 1 ? 'Tomorrow' : `In ${daysUntilHoliday} days` }}
              </p>
            </div>
          </div>
          <!-- Otherwise render custom stat card if provided -->
          <div
            v-else-if="stat"
            class="flex items-center gap-3 py-3 px-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 min-w-[180px]"
          >
            <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
              <!-- Render default icons dynamically -->
              <svg v-if="stat.icon === 'users'" class="w-5 h-5 text-white/95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <svg v-else-if="stat.icon === 'briefcase'" class="w-5 h-5 text-white/95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <svg v-else-if="stat.icon === 'check'" class="w-5 h-5 text-white/95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg v-else class="w-5 h-5 text-white/95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="min-w-0">
              <p :class="['text-[10px] font-semibold uppercase tracking-wide', colorClasses.textTint]">{{ stat.title }}</p>
              <p class="text-xl font-bold text-white font-mono leading-none mt-0.5">{{ stat.value }}</p>
              <p v-if="stat.subtitle" :class="['text-[10px] mt-0.5', colorClasses.textTint]">{{ stat.subtitle }}</p>
            </div>
          </div>
        </slot>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  portal: {
    type: String,
    default: 'employee',
    validator: (v) => ['employee', 'manager', 'hr', 'timekeeping', 'payroll', 'admin'].includes(v)
  },
  user: {
    type: Object,
    default: () => ({})
  },
  title: {
    type: String,
    default: ''
  },
  defaultBadges: {
    type: Array,
    default: () => []
  },
  holiday: {
    type: Object,
    default: null
  },
  stat: {
    type: Object,
    default: null
  }
});

const currentTime = ref('');
const currentDate = ref('');
let timer = null;

// Dynamic theme color selection
const portalColor = computed(() => {
  const map = {
    employee: 'amber',
    manager: 'red',
    hr: 'emerald',
    timekeeping: 'blue',
    payroll: 'cyan',
    admin: 'purple'
  };
  return map[props.portal] || 'amber';
});

// Color configuration for gradients & borders
const colorClasses = computed(() => {
  const map = {
    employee: {
      bg: 'bg-gradient-to-br from-amber-700 via-amber-600 to-orange-600',
      border: 'border-amber-500/20',
      glow: 'bg-amber-400/10',
      textTint: 'text-amber-100/75'
    },
    manager: {
      bg: 'bg-gradient-to-br from-red-700 via-red-600 to-rose-600',
      border: 'border-red-500/20',
      glow: 'bg-red-400/10',
      textTint: 'text-red-100/75'
    },
    hr: {
      bg: 'bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600',
      border: 'border-emerald-500/20',
      glow: 'bg-emerald-400/10',
      textTint: 'text-emerald-100/75'
    },
    timekeeping: {
      bg: 'bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600',
      border: 'border-blue-500/20',
      glow: 'bg-blue-400/10',
      textTint: 'text-blue-100/75'
    },
    payroll: {
      bg: 'bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-600',
      border: 'border-cyan-500/20',
      glow: 'bg-cyan-400/10',
      textTint: 'text-cyan-100/75'
    },
    admin: {
      bg: 'bg-gradient-to-br from-purple-750 via-purple-600 to-indigo-650',
      border: 'border-purple-500/20',
      glow: 'bg-purple-450/10',
      textTint: 'text-purple-100/75'
    }
  };
  return map[props.portal] || map.employee;
});

// Dynamic Greeting based on time
const timeGreeting = computed(() => {
  const hour = new Date().getHours();
  if (hour < 12) return 'Good morning';
  if (hour < 17) return 'Good afternoon';
  return 'Good evening';
});

// Compute welcome title
const computedTitle = computed(() => {
  if (props.title) return props.title;
  const defaults = {
    employee: `Welcome back, ${props.user?.fname || 'Employee'}!`,
    manager: `Welcome back, ${props.user?.fname || 'Manager'}!`,
    hr: `Welcome back, ${props.user?.fname || 'HR Officer'}!`,
    timekeeping: 'Roster & Attendance Control',
    payroll: `Welcome back, ${props.user?.fname || 'Payroll Officer'}!`,
    admin: `Welcome back, ${props.user?.fname || 'Administrator'}!`
  };
  return defaults[props.portal] || `Welcome back!`;
});

// Days until holiday countdown
const daysUntilHoliday = computed(() => {
  if (!props.holiday || !props.holiday.date) return null;
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const holidayDate = new Date(props.holiday.date);
  holidayDate.setHours(0, 0, 0, 0);
  const diffTime = holidayDate - today;
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
});

// Clock ticking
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
