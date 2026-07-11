<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="incident"
                class="fixed inset-0 z-50 flex justify-end bg-slate-900/40 backdrop-blur-sm"
                @click.self="$emit('close')"
            >
                <transition
                    appear
                    enter-active-class="transition duration-250 ease-out"
                    enter-from-class="translate-x-full"
                    enter-to-class="translate-x-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="translate-x-0"
                    leave-to-class="translate-x-full"
                >
                    <aside
                        v-if="incident"
                        class="w-full sm:max-w-lg h-full bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-700 shadow-2xl flex flex-col overflow-hidden"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="incident-detail-title"
                    >
                        <div class="shrink-0 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <code class="text-xs font-bold text-slate-500">{{ incident.id }}</code>
                                    <h2 id="incident-detail-title" class="text-lg font-bold text-slate-900 dark:text-white mt-1 leading-snug">
                                        {{ incident.title }}
                                    </h2>
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        <span :class="['px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider', severityStyles[incident.severity]]">
                                            {{ incident.severity }}
                                        </span>
                                        <span :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border', statusStyles[incident.status]]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                            {{ formatStatus(incident.status) }}
                                        </span>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0"
                                    aria-label="Close"
                                    @click="$emit('close')"
                                >
                                    <i class="mdi mdi-close text-xl"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto p-5 space-y-6">
                            <section>
                                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Description</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ incident.description }}</p>
                            </section>

                            <section class="grid grid-cols-2 gap-4">
                                <div class="rounded-xl bg-slate-50 dark:bg-slate-800/50 p-3 border border-slate-100 dark:border-slate-700">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Category</p>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                        <i :class="['mdi text-slate-500', categoryIcons[incident.category] || 'mdi-clipboard-text-outline']"></i>
                                        {{ incident.category }}
                                    </p>
                                </div>
                                <div class="rounded-xl bg-slate-50 dark:bg-slate-800/50 p-3 border border-slate-100 dark:border-slate-700">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Department</p>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ incident.department }}</p>
                                </div>
                                <div class="col-span-2 rounded-xl bg-slate-50 dark:bg-slate-800/50 p-3 border border-slate-100 dark:border-slate-700">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Location</p>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white flex items-center gap-1.5">
                                        <i class="mdi mdi-map-marker-outline text-slate-500"></i>
                                        {{ incident.location }}
                                    </p>
                                </div>
                            </section>

                            <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Reported by</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ incident.reportedBy }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Assignee</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ incident.assignee }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Reported at</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ formatDate(incident.reportedAt) }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Last updated</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ formatDate(incident.updatedAt) }}</p>
                                </div>
                            </section>

                            <section v-if="incident.witnesses?.length">
                                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Witnesses</h3>
                                <ul class="space-y-1.5">
                                    <li
                                        v-for="(name, idx) in incident.witnesses"
                                        :key="idx"
                                        class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"
                                    >
                                        <i class="mdi mdi-account-outline text-slate-400"></i>
                                        {{ name }}
                                    </li>
                                </ul>
                            </section>

                            <section v-if="incident.actions?.length">
                                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Actions taken</h3>
                                <ul class="space-y-2">
                                    <li
                                        v-for="(action, idx) in incident.actions"
                                        :key="idx"
                                        class="flex items-start gap-2.5 text-sm text-slate-600 dark:text-slate-300"
                                    >
                                        <span class="w-5 h-5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                            <i class="mdi mdi-check text-xs"></i>
                                        </span>
                                        {{ action }}
                                    </li>
                                </ul>
                            </section>
                        </div>

                        <div class="shrink-0 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80">
                            <p class="text-xs text-slate-500 text-center">Static preview — changes are not saved.</p>
                        </div>
                    </aside>
                </transition>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
import { CATEGORY_ICONS, SEVERITY_STYLES, STATUS_STYLES } from '../utils/incident_report.utils';

defineProps({
    incident: { type: Object, default: null },
    formatDate: { type: Function, required: true },
    formatStatus: { type: Function, required: true },
});

defineEmits(["close"]);

const categoryIcons = CATEGORY_ICONS;
const severityStyles = SEVERITY_STYLES;
const statusStyles = STATUS_STYLES;
</script>
