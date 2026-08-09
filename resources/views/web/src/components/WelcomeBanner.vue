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
        <!-- Avatar / Portal Icon Container -->
        <div class="w-16 h-16 md:w-[4.5rem] md:h-[4.5rem] rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 overflow-hidden flex items-center justify-center shrink-0 shadow-inner group">
          <img
            v-if="hasCustomProfile(user?.profile)"
            :src="getProfileImage(user?.profile)"
            alt="Profile Avatar"
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
          />
          <div
            v-else-if="user?.fullname"
            class="w-full h-full bg-gradient-to-br from-white/30 to-white/10 flex items-center justify-center text-white font-bold text-xl md:text-2xl uppercase"
          >
            {{ getInitials(user?.fullname) }}
          </div>
          <div
            v-else
            class="w-full h-full bg-gradient-to-br from-white/30 to-white/10 flex items-center justify-center text-white font-bold text-2xl md:text-3xl"
          >
            <i :class="portalIconClass"></i>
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
        </slot>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

export interface UserProps {
  fname?: string;
  lname?: string;
  fullname?: string;
  profile?: string | null;
  role?: string;
  emp_id?: string;
  empid?: string;
}

export interface BadgeItem {
  label: string;
  icon?: string;
  type?: 'default' | 'amber' | string;
}

export interface HolidayProps {
  title: string;
  date: string;
  month?: string;
  monthname?: string;
  day?: string | number;
}

export interface WelcomeBannerProps {
  user?: UserProps | null;
  portal?: 'employee' | 'manager' | 'hr' | 'timekeeping' | 'payroll' | 'admin' | string;
  title?: string;
  badges?: BadgeItem[];
  holiday?: HolidayProps | null;
}

const props = withDefaults(defineProps<WelcomeBannerProps>(), {
  user: null,
  portal: 'employee',
  title: '',
  badges: () => [],
  holiday: null
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const currentTime = ref('');
const currentDate = ref('');
let intervalId: ReturnType<typeof setInterval> | null = null;

// Portal color definitions
const portalColor = computed(() => {
  const map: Record<string, string> = {
    employee: 'orange',
    manager: 'red',
    hr: 'emerald',
    timekeeping: 'blue',
    payroll: 'cyan',
    admin: 'slate'
  };
  return map[props.portal] || 'blue';
});

// Gradient configurations matching professional modules
const colorClasses = computed(() => {
  const map: Record<string, { bg: string; border: string; glow: string; textTint: string }> = {
    employee: {
      /* Vivid Golden Chestnut — stays within the warm gold/chestnut family (no near-black
         stops) so the banner actually reads as gold, not brown/espresso. */
      bg: 'bg-gradient-to-br from-[#B5722F] via-[#CB793A] to-[#9C5A22]',
      border: 'border-[#E2A35A]/40',
      glow: 'bg-[#E2A35A]/25',
      textTint: 'text-[#FFF3E4]/90'
    },
    manager: {
      bg: 'bg-gradient-to-br from-red-700 via-red-600 to-rose-600',
      border: 'border-red-500/20',
      glow: 'bg-rose-500/20',
      textTint: 'text-red-100/90'
    },
    hr: {
      bg: 'bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600',
      border: 'border-emerald-500/20',
      glow: 'bg-teal-500/20',
      textTint: 'text-emerald-100/90'
    },
    timekeeping: {
      bg: 'bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600',
      border: 'border-blue-500/20',
      glow: 'bg-indigo-500/20',
      textTint: 'text-blue-50/90'
    },
    payroll: {
      bg: 'bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-600',
      border: 'border-cyan-500/20',
      glow: 'bg-teal-500/20',
      textTint: 'text-cyan-100/90'
    },
    admin: {
      bg: 'bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950',
      border: 'border-slate-700/50',
      glow: 'bg-indigo-500/20',
      textTint: 'text-slate-200/75'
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
  const defaults: Record<string, string> = {
    employee: `Welcome back, ${props.user?.fname || 'Employee'}!`,
    manager: `Welcome back, ${props.user?.fname || 'Manager'}!`,
    hr: `Welcome back, ${props.user?.fname || 'HR Officer'}!`,
    timekeeping: 'Roster & Attendance Control',
    payroll: `Welcome back, ${props.user?.fname || 'Payroll Officer'}!`,
    admin: `Welcome back, ${props.user?.fname || 'Administrator'}!`
  };
  return defaults[props.portal] || `Welcome back!`;
});

// Portal fallback icon for avatar container
const portalIconClass = computed(() => {
  const map: Record<string, string> = {
    timekeeping: 'mdi mdi-calendar-clock-outline',
    payroll: 'mdi mdi-calculator-variant-outline',
    employee: 'mdi mdi-account-outline',
    manager: 'mdi mdi-account-tie-outline',
    hr: 'mdi mdi-account-group-outline',
    admin: 'mdi mdi-shield-account-outline',
  };
  return map[props.portal] || 'mdi mdi-calendar-clock-outline';
});

// Days until holiday countdown
const daysUntilHoliday = computed(() => {
  if (!props.holiday || !props.holiday.date) return null;
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const holidayDate = new Date(props.holiday.date);
  holidayDate.setHours(0, 0, 0, 0);
  const diffTime = holidayDate.getTime() - today.getTime();
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
});

// Default badges fallback per portal
const defaultBadges = computed<BadgeItem[]>(() => {
  if (props.badges && props.badges.length > 0) return props.badges;

  const map: Record<string, BadgeItem[]> = {
    employee: [
      { label: 'Regular Employee', icon: 'user' },
      { label: 'Shift: 08:00 AM - 05:00 PM', icon: 'calendar' }
    ],
    manager: [
      { label: 'Department Head', icon: 'users' },
      { label: 'Pending Approvals: 3', icon: 'calendar', type: 'amber' }
    ],
    hr: [
      { label: 'HR Administrator', icon: 'users' },
      { label: 'Active Employees: 154', icon: 'user' }
    ],
    timekeeping: [
      { label: 'Live Operation', icon: 'live' },
      { label: 'Cutoff: Active', icon: 'calendar' }
    ],
    payroll: [
      { label: 'Payroll Manager', icon: 'users' },
      { label: 'Processing Mode', icon: 'live' }
    ],
    admin: [
      { label: 'System Admin', icon: 'user' },
      { label: 'System Health: 100%', icon: 'live' }
    ]
  };

  return map[props.portal] || map.employee;
});

// Clock ticking
const updateClock = () => {
  const now = new Date();
  currentTime.value = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
  currentDate.value = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
};

onMounted(() => {
  updateClock();
  intervalId = setInterval(updateClock, 1000);
});

onUnmounted(() => {
  if (intervalId) clearInterval(intervalId);
});
</script>
