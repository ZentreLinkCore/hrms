<template>
  <!-- GRID VIEW -->
  <div 
    v-if="viewMode === 'grid'"
    class="group relative flex flex-col justify-between p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-1 hover:border-module-employee/40 dark:hover:border-module-employee-dark/40 cursor-pointer overflow-hidden"
    @click="$emit('click')"
  >
    <!-- Card Border Highlight for Critical Importance -->
    <div 
      v-if="announcement.importance === 'Critical'"
      class="absolute top-0 left-0 right-0 h-1 bg-red-500 dark:bg-red-600"
    ></div>

    <!-- Header Actions / Badges -->
    <div>
      <div class="flex items-center justify-between gap-2 mb-3">
        <div class="flex flex-wrap items-center gap-1.5">
          <!-- Category Pill -->
          <span 
            class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider"
            :class="categoryClass"
          >
            {{ announcement.category }}
          </span>

          <!-- Importance Pill -->
          <span 
            class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider flex items-center gap-0.5"
            :class="importanceClass"
          >
            <span v-if="announcement.importance === 'Critical'" class="relative flex h-1.5 w-1.5 mr-0.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-red-500"></span>
            </span>
            {{ announcement.importance }}
          </span>
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
          <!-- Pinned Badge -->
          <span 
            v-if="announcement.pinned" 
            class="p-1 rounded-lg bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 text-xs flex items-center justify-center"
            title="Pinned Announcement"
          >
            <i class="mdi mdi-pin text-sm rotate-45"></i>
          </span>

          <!-- Unread Dot Indicator -->
          <span 
            v-if="!announcement.read" 
            class="w-2 h-2 rounded-full bg-module-employee dark:bg-module-employee-dark block shadow-xs" 
            title="Unread"
          ></span>
        </div>
      </div>

      <!-- Title & Summary -->
      <div>
        <h3 class="text-xs font-black text-slate-800 dark:text-white line-clamp-2 leading-snug group-hover:text-module-employee-strong dark:group-hover:text-module-employee-dark transition-colors">
          {{ announcement.title }}
        </h3>
        <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 line-clamp-3 mt-2 leading-relaxed">
          {{ announcement.summary }}
        </p>
      </div>
    </div>

    <!-- Footer metadata -->
    <div class="mt-5 pt-3.5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between gap-3">
      <!-- Author info -->
      <div class="flex items-center gap-2 min-w-0">
        <div class="w-8 h-8 rounded-full bg-module-employee/10 dark:bg-module-employee/20 flex items-center justify-center shrink-0 border border-module-employee/20 dark:border-module-employee/30 overflow-hidden">
          <span v-if="!announcement.author.avatar" class="font-black text-xs text-module-employee-strong dark:text-module-employee-dark">
            {{ announcement.author.name.charAt(0) }}
          </span>
          <img v-else :src="announcement.author.avatar" alt="Avatar" class="w-full h-full object-cover">
        </div>
        <div class="min-w-0 leading-tight">
          <p class="text-[10px] font-bold text-slate-700 dark:text-slate-300 truncate">
            {{ announcement.author.name }}
          </p>
          <p class="text-[9px] text-slate-400 dark:text-slate-500 truncate">
            {{ announcement.author.role }}
          </p>
        </div>
      </div>

      <!-- Date & Attachment Indicator -->
      <div class="shrink-0 flex items-center gap-2 text-right">
        <span 
          v-if="announcement.attachments && announcement.attachments.length > 0"
          class="text-slate-400 flex items-center gap-0.5 text-xs"
          :title="`${announcement.attachments.length} attachment(s)`"
        >
          <i class="mdi mdi-paperclip text-sm"></i>
          <span class="text-[10px] font-bold">{{ announcement.attachments.length }}</span>
        </span>
        <span class="text-[9px] font-bold text-slate-400 dark:text-slate-500">
          {{ formatDate(announcement.published_at) }}
        </span>
      </div>
    </div>
  </div>

  <!-- LIST VIEW (Dense Horizontal Row) -->
  <div 
    v-else
    class="group relative flex flex-col md:flex-row md:items-center justify-between p-4 bg-white dark:bg-slate-800 border-b border-slate-150/80 dark:border-slate-700/80 hover:bg-module-employee/5 dark:hover:bg-module-employee/10 transition-colors cursor-pointer"
    @click="$emit('click')"
  >
    <!-- Border highlight for critical item in List View -->
    <div 
      v-if="announcement.importance === 'Critical'"
      class="absolute left-0 top-0 bottom-0 w-1 bg-red-500 dark:bg-red-600"
    ></div>

    <!-- Left Portion: Main Info -->
    <div class="flex items-start gap-3 flex-1 min-w-0">
      <!-- Unread status dot -->
      <div class="pt-1.5 shrink-0 flex flex-col items-center gap-1.5">
        <span 
          class="w-2.5 h-2.5 rounded-full"
          :class="!announcement.read ? 'bg-module-employee dark:bg-module-employee-dark shadow-xs' : 'bg-transparent border border-slate-200 dark:border-slate-700'"
        ></span>
        <i v-if="announcement.pinned" class="mdi mdi-pin text-amber-600 dark:text-amber-400 text-xs rotate-45" title="Pinned"></i>
      </div>

      <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2 mb-1">
          <span 
            class="px-2 py-0.5 rounded-lg text-[8px] font-extrabold uppercase tracking-wider"
            :class="categoryClass"
          >
            {{ announcement.category }}
          </span>

          <span 
            class="px-2 py-0.5 rounded-lg text-[8px] font-extrabold uppercase tracking-wider"
            :class="importanceClass"
          >
            {{ announcement.importance }}
          </span>

          <span class="text-[9px] font-semibold text-slate-400 dark:text-slate-500 ml-1">
            {{ formatDate(announcement.published_at) }}
          </span>
        </div>

        <h3 class="text-xs font-black text-slate-800 dark:text-white line-clamp-1 leading-snug group-hover:text-module-employee-strong dark:group-hover:text-module-employee-dark transition-colors">
          {{ announcement.title }}
        </h3>
        <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5 leading-relaxed">
          {{ announcement.summary }}
        </p>
      </div>
    </div>

    <!-- Right Portion: Publisher & Attachments -->
    <div class="mt-3 md:mt-0 flex items-center justify-between md:justify-end gap-6 pl-5 md:pl-0">
      <!-- Attachments indicator -->
      <span 
        v-if="announcement.attachments && announcement.attachments.length > 0"
        class="text-slate-400 flex items-center gap-0.5 text-xs font-bold"
        :title="`${announcement.attachments.length} attachment(s)`"
      >
        <i class="mdi mdi-paperclip text-sm"></i>
        <span class="text-[10px]">{{ announcement.attachments.length }}</span>
      </span>

      <!-- Publisher user card -->
      <div class="flex items-center gap-2 shrink-0 text-left w-36">
        <div class="w-7 h-7 rounded-full bg-module-employee/10 dark:bg-module-employee/20 flex items-center justify-center shrink-0 border border-module-employee/20 dark:border-module-employee/30 overflow-hidden">
          <span v-if="!announcement.author.avatar" class="font-black text-[10px] text-module-employee-strong dark:text-module-employee-dark">
            {{ announcement.author.name.charAt(0) }}
          </span>
          <img v-else :src="announcement.author.avatar" alt="Avatar" class="w-full h-full object-cover">
        </div>
        <div class="min-w-0 leading-tight">
          <p class="text-[10px] font-bold text-slate-700 dark:text-slate-300 truncate">
            {{ announcement.author.name }}
          </p>
          <p class="text-[8px] text-slate-400 dark:text-slate-500 truncate">
            {{ announcement.author.role }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  announcement: {
    type: Object,
    required: true
  },
  viewMode: {
    type: String,
    default: "grid"
  }
});

defineEmits(["click"]);

// Category badge styles
const categoryClass = computed(() => {
  const c = props.announcement.category;
  if (c === "IT Alert") {
    return "bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-750";
  } else if (c === "Benefits") {
    return "bg-emerald-500/10 text-emerald-650 dark:text-emerald-400";
  } else if (c === "Company Policy") {
    return "bg-[#CB793A]/10 text-[#9C5A22] dark:text-[#E2A35A]";
  } else if (c === "Events") {
    return "bg-orange-500/10 text-orange-655 dark:text-orange-400";
  }
  return "bg-blue-500/10 text-blue-650 dark:text-blue-400";
});

// Importance badge styles
const importanceClass = computed(() => {
  const imp = props.announcement.importance;
  if (imp === "Critical") {
    return "bg-red-500/10 text-red-650 dark:text-red-400 font-extrabold";
  } else if (imp === "High") {
    return "bg-amber-500/10 text-amber-650 dark:text-amber-400 font-extrabold";
  }
  return "bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-semibold";
});

// Format publication date
const formatDate = (dateStr) => {
  if (!dateStr) return "";
  try {
    const pubDate = new Date(dateStr);
    const today = new Date();
    
    // Reset hours to compare dates
    const pubZero = new Date(pubDate.getFullYear(), pubDate.getMonth(), pubDate.getDate());
    const todayZero = new Date(today.getFullYear(), today.getMonth(), today.getDate());
    
    const diffTime = todayZero - pubZero;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) {
      return "Today";
    } else if (diffDays === 1) {
      return "Yesterday";
    } else if (diffDays < 7) {
      return `${diffDays} days ago`;
    }
    
    // Return standard format: Month Date, Year
    return pubDate.toLocaleDateString("en-US", {
      month: "short",
      day: "numeric",
      year: "numeric"
    });
  } catch (err) {
    return dateStr;
  }
};
</script>
