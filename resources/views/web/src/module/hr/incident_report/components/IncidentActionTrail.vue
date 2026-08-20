<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                <i class="mdi mdi-timeline-clock-outline text-sm text-emerald-600 dark:text-emerald-400"></i>
                Action & Investigation Trail
            </h3>
            <span class="text-[11px] text-slate-400 font-mono">{{ actions.length }} recorded</span>
        </div>

        <!-- Timeline list -->
        <div v-if="actions.length" class="relative pl-6 space-y-4 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-700">
            <div
                v-for="item in sortedActions"
                :key="item.id || item.acted_at"
                class="relative group"
            >
                <!-- Dot marker -->
                <div class="absolute -left-6 top-1.5 w-5 h-5 rounded-full bg-white dark:bg-slate-900 border-2 border-emerald-500 flex items-center justify-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                </div>

                <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/80 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-bold text-slate-800 dark:text-white">{{ item.action }}</span>
                        <time class="text-[10px] text-slate-400 whitespace-nowrap">{{ formatTime(item.acted_at) }}</time>
                    </div>
                    <p v-if="item.notes" class="text-slate-600 dark:text-slate-300 mt-1 text-[11px] leading-relaxed">
                        {{ item.notes }}
                    </p>
                    <p v-if="item.acted_by_name" class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 flex items-center gap-1">
                        <i class="mdi mdi-account-check-outline text-xs"></i>
                        <span>By {{ item.acted_by_name }}</span>
                    </p>
                </div>
            </div>
        </div>
        <div v-else class="p-4 text-center text-xs text-slate-400 bg-slate-50/50 dark:bg-slate-800/40 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
            No action history recorded yet.
        </div>

        <!-- Add action form -->
        <form @submit.prevent="handleLogAction" class="pt-2 border-t border-slate-100 dark:border-slate-800">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">
                Log New Action / Note
            </label>
            <div class="space-y-2">
                <input
                    v-model="newActionTitle"
                    type="text"
                    required
                    placeholder="Action taken (e.g. Conducted witness interview, Replaced faulty valve)"
                    class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10"
                />
                <textarea
                    v-model="newActionNotes"
                    rows="2"
                    placeholder="Optional details or findings…"
                    class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10"
                ></textarea>
                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="isSubmitting || !newActionTitle.trim()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-lg bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white transition-all active:scale-95 cursor-pointer"
                    >
                        <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
                        <i v-else class="mdi mdi-plus-circle-outline"></i>
                        <span>{{ isSubmitting ? 'Logging…' : 'Log Action' }}</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import type { IncidentAction } from "../types/types.incident_report";

const props = defineProps({
    actions: {
        type: Array as () => IncidentAction[],
        default: () => [],
    },
    isSubmitting: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits<{
    (e: "log-action", payload: { action: string; notes?: string }): void;
}>();

const newActionTitle = ref("");
const newActionNotes = ref("");

const sortedActions = computed(() => {
    return [...props.actions].sort((a, b) => new Date(a.acted_at).getTime() - new Date(b.acted_at).getTime());
});

function formatTime(iso: string) {
    if (!iso) return "—";
    return new Date(iso).toLocaleString("en-PH", {
        month: "short",
        day: "numeric",
        year: "numeric",
        hour: "numeric",
        minute: "2-digit",
    });
}

function handleLogAction() {
    if (!newActionTitle.value.trim()) return;
    emit("log-action", {
        action: newActionTitle.value.trim(),
        notes: newActionNotes.value.trim() || undefined,
    });
    newActionTitle.value = "";
    newActionNotes.value = "";
}
</script>
