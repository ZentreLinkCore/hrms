<template>
    <div class="space-y-4">
        <!-- Desktop table -->
        <div class="hidden lg:block bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                <p class="text-sm text-slate-500">
                    Showing <span class="font-semibold text-slate-800 dark:text-white">{{ from }}-{{ to }}</span> of
                    <span class="font-semibold text-slate-800 dark:text-white">{{ total }}</span> reports
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse min-w-[960px]">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
                            <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">ID</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Incident</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Severity</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Reported</th>
                            <th class="px-5 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        <tr
                            v-for="item in incidents"
                            :key="item.id"
                            class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors cursor-pointer"
                            @click="$emit('select', item)"
                        >
                            <td class="px-5 py-4">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ item.id }}</code>
                            </td>
                            <td class="px-5 py-4 max-w-md">
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center shrink-0">
                                        <i :class="['mdi text-lg text-slate-500', categoryIcons[item.category] || 'mdi-clipboard-text-outline']"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors line-clamp-1">
                                            {{ item.title }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ item.category }} · {{ item.department }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                            <i class="mdi mdi-map-marker-outline text-sm"></i>{{ item.location }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span :class="['inline-flex px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider', severityStyles[item.severity]]">
                                    {{ item.severity }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span :class="['inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border', statusStyles[item.status]]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ formatStatus(item.status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                <p>{{ formatDate(item.reportedAt) }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ item.reportedBy }}</p>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button
                                    type="button"
                                    class="p-2 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-950/30 transition-all"
                                    @click.stop="$emit('select', item)"
                                >
                                    <i class="mdi mdi-chevron-right text-xl"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="!incidents.length">
                            <td colspan="6" class="px-5 py-16 text-center text-sm text-slate-500">No incidents match your filters.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile / tablet cards -->
        <div class="lg:hidden space-y-3">
            <article
                v-for="item in incidents"
                :key="item.id"
                class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm active:scale-[0.99] transition-transform cursor-pointer"
                @click="$emit('select', item)"
            >
                <div class="flex items-start justify-between gap-3 mb-3">
                    <code class="text-xs font-bold text-slate-500">{{ item.id }}</code>
                    <div class="flex gap-1.5">
                        <span :class="['px-2 py-0.5 rounded text-[10px] font-bold uppercase', severityStyles[item.severity]]">{{ item.severity }}</span>
                        <span :class="['px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border', statusStyles[item.status]]">{{ formatStatus(item.status) }}</span>
                    </div>
                </div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug mb-1">{{ item.title }}</h3>
                <p class="text-xs text-slate-500 mb-2">{{ item.category }} · {{ item.location }}</p>
                <p class="text-xs text-slate-400">{{ formatDate(item.reportedAt) }} · {{ item.reportedBy }}</p>
            </article>
            <div v-if="!incidents.length" class="text-center py-12 text-sm text-slate-500 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
                No incidents match your filters.
            </div>
        </div>
    </div>
</template>

<script setup>
import { CATEGORY_ICONS, SEVERITY_STYLES, STATUS_STYLES } from '../utils/incident_report.utils';

defineProps({
    incidents: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
    formatDate: { type: Function, required: true },
    formatStatus: { type: Function, required: true },
});

defineEmits(["select"]);

const categoryIcons = CATEGORY_ICONS;
const severityStyles = SEVERITY_STYLES;
const statusStyles = STATUS_STYLES;
</script>
