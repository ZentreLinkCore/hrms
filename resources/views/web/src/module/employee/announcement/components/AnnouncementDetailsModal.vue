<template>
  <Modal 
    :show="show" 
    @update:show="$emit('update:show', $event)" 
    dialogClass="max-w-2xl"
  >
    <div v-if="announcement" class="flex flex-col h-full max-h-[85vh]">
      <!-- Header -->
      <div class="px-6 py-4.5 border-b border-slate-250/60 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/10">
        <div class="min-w-0">
          <div class="flex items-center gap-2 mb-1.5 flex-wrap">
            <!-- Category -->
            <span 
              class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider"
              :class="categoryClass"
            >
              {{ announcement.category }}
            </span>
            <!-- Importance -->
            <span 
              class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider"
              :class="importanceClass"
            >
              {{ announcement.importance }} Importance
            </span>
            <!-- Pinned status -->
            <span 
              v-if="announcement.pinned"
              class="px-2 py-0.5 rounded-lg bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 text-[9px] font-extrabold uppercase tracking-wider flex items-center gap-0.5"
            >
              <i class="mdi mdi-pin text-[10px] rotate-45"></i> Pinned
            </span>
          </div>
          <h2 class="text-sm font-black text-slate-900 dark:text-white leading-snug">
            {{ announcement.title }}
          </h2>
        </div>

        <button 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-850 shrink-0 ml-4 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Scrollable Body -->
      <div class="px-6 py-5 overflow-y-auto flex-1 text-slate-700 dark:text-slate-300">
        <!-- Author Profile Banner -->
        <div class="flex items-center justify-between gap-4 p-4 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-150 dark:border-slate-800/60 mb-5">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-module-employee/10 dark:bg-module-employee/20 flex items-center justify-center shrink-0 border border-module-employee/20 dark:border-module-employee/30 font-black text-module-employee-strong dark:text-module-employee-dark">
              {{ announcement.author.name.charAt(0) }}
            </div>
            <div class="leading-tight">
              <h4 class="text-xs font-black text-slate-800 dark:text-white">
                {{ announcement.author.name }}
              </h4>
              <p class="text-[10px] text-slate-400 dark:text-slate-500 font-bold mt-0.5">
                {{ announcement.author.role }}
              </p>
            </div>
          </div>
          <div class="text-right">
            <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500">Published Date</p>
            <p class="text-xs font-black text-slate-750 dark:text-slate-300 mt-0.5">
              {{ formatDate(announcement.published_at) }}
            </p>
          </div>
        </div>

        <!-- Rich Text content -->
        <div 
          class="prose-custom text-xs font-medium text-slate-750 dark:text-slate-300 leading-relaxed space-y-3"
          v-html="announcement.content"
        ></div>

        <!-- Attachments section -->
        <div 
          v-if="announcement.attachments && announcement.attachments.length > 0" 
          class="mt-6 pt-5 border-t border-slate-150 dark:border-slate-800"
        >
          <h4 class="text-[10px] font-black text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-3">
            Attachments ({{ announcement.attachments.length }})
          </h4>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div 
              v-for="file in announcement.attachments" 
              :key="file.name"
              class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm transition-all hover:shadow-md hover:border-module-employee/30 dark:hover:border-module-employee-dark/30"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <!-- File Icon based on extension -->
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" :class="getFileIconClass(file.name)">
                  <i class="mdi text-base font-bold" :class="getFileIcon(file.name)"></i>
                </div>
                <div class="min-w-0 leading-tight">
                  <p class="text-[10px] font-bold text-slate-750 dark:text-slate-250 truncate" :title="file.name">
                    {{ file.name }}
                  </p>
                  <p class="text-[9px] text-slate-400 dark:text-slate-500 font-bold mt-0.5">
                    {{ file.size }}
                  </p>
                </div>
              </div>

              <!-- Download Button -->
              <a 
                :href="file.url" 
                class="w-7 h-7 rounded-lg bg-slate-50 dark:bg-slate-800 text-slate-500 hover:text-module-employee-strong dark:hover:text-module-employee-dark hover:bg-module-employee/10 dark:hover:bg-module-employee/20 flex items-center justify-center transition-colors cursor-pointer border border-transparent dark:border-slate-700"
                title="Download Attachment"
                @click.stop
              >
                <i class="mdi mdi-download text-base"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="px-6 py-4 border-t border-slate-150 dark:border-slate-800 flex items-center justify-end bg-slate-50/50 dark:bg-slate-900/20">
        <button 
          @click="close"
          class="px-5 py-2 text-xs font-black text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl transition-all cursor-pointer bg-white dark:bg-slate-900"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  announcement: {
    type: Object,
    default: null
  }
});

const emit = defineEmits(["update:show"]);

function close() {
  emit("update:show", false);
}

// Category badge styles
const categoryClass = computed(() => {
  if (!props.announcement) return "";
  const c = props.announcement.category;
  if (c === "IT Alert") {
    return "bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-750";
  } else if (c === "Benefits") {
    return "bg-emerald-500/10 text-emerald-650 dark:text-emerald-400";
  } else if (c === "Company Policy") {
    return "bg-module-employee/10 text-module-employee-strong dark:text-module-employee-dark";
  } else if (c === "Events") {
    return "bg-orange-500/10 text-orange-655 dark:text-orange-400";
  }
  return "bg-blue-500/10 text-blue-650 dark:text-blue-400";
});

// Importance badge styles
const importanceClass = computed(() => {
  if (!props.announcement) return "";
  const imp = props.announcement.importance;
  if (imp === "Critical") {
    return "bg-red-500/10 text-red-650 dark:text-red-400 font-black";
  } else if (imp === "High") {
    return "bg-amber-500/10 text-amber-650 dark:text-amber-400 font-black";
  }
  return "bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-semibold";
});

// Format date
const formatDate = (dateStr) => {
  if (!dateStr) return "";
  try {
    const pubDate = new Date(dateStr);
    return pubDate.toLocaleDateString("en-US", {
      weekday: "long",
      month: "long",
      day: "numeric",
      year: "numeric"
    });
  } catch (err) {
    return dateStr;
  }
};

// File type helpers
const getFileIcon = (filename) => {
  const ext = filename.split(".").pop().toLowerCase();
  if (ext === "pdf") return "mdi-file-pdf-box text-red-500";
  if (ext === "xlsx" || ext === "xls" || ext === "csv") return "mdi-file-excel-box text-emerald-500";
  if (ext === "doc" || ext === "docx") return "mdi-file-word-box text-blue-500";
  if (["png", "jpg", "jpeg", "gif", "svg"].includes(ext)) return "mdi-file-image text-purple-500";
  return "mdi-file-document-outline text-slate-450";
};

const getFileIconClass = (filename) => {
  const ext = filename.split(".").pop().toLowerCase();
  if (ext === "pdf") return "bg-red-500/10";
  if (ext === "xlsx" || ext === "xls" || ext === "csv") return "bg-emerald-500/10";
  if (ext === "doc" || ext === "docx") return "bg-blue-500/10";
  if (["png", "jpg", "jpeg", "gif", "svg"].includes(ext)) return "bg-purple-500/10";
  return "bg-slate-100 dark:bg-slate-800";
};
</script>

<style>
.prose-custom p {
  margin-bottom: 0.75rem;
}
.prose-custom p:last-child {
  margin-bottom: 0;
}
.prose-custom ul {
  list-style-type: disc;
  padding-left: 1.25rem;
  margin-bottom: 0.75rem;
}
.prose-custom li {
  margin-bottom: 0.25rem;
}
</style>
