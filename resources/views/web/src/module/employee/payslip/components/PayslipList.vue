<template>
    <div class="flex flex-col gap-6">

        <!-- YTD Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Gross Pay Card -->
            <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs hover:shadow-md hover:scale-[1.01] transition-all duration-200 group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 text-[#9C5A22] dark:text-[#E2A35A] flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-trending-up text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">YTD Gross Pay</p>
                        <p class="text-2xl font-black text-slate-900 dark:text-white tabular-nums font-mono tracking-tight mt-0.5">
                            ₱ {{ fmt(ytd.gross) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Total Deductions Card -->
            <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs hover:shadow-md hover:scale-[1.01] transition-all duration-200 group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-minus-circle-outline text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">YTD Deductions</p>
                        <p class="text-2xl font-black text-slate-900 dark:text-white tabular-nums font-mono tracking-tight mt-0.5">
                            ₱ {{ fmt(ytd.deductions) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Net Pay Card (Golden Chestnut Hero Accent) -->
            <div class="bg-gradient-to-br from-[#CB793A] via-[#B86829] to-[#9C5A22] rounded-2xl p-5 shadow-lg shadow-[#CB793A]/20 hover:scale-[1.01] transition-all duration-200 group relative overflow-hidden">
                <!-- Background Glow Decor -->
                <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md text-white flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                        <i class="mdi mdi-cash-check text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-black uppercase text-amber-100/90 tracking-wider">YTD Take-Home Net Pay</p>
                        <p class="text-2xl font-black text-white tabular-nums font-mono tracking-tight mt-0.5">
                            ₱ {{ fmt(ytd.net) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Loading Skeleton -->
        <TableSkeleton v-if="isLoading" :columns="6" :rows="5" />

        <!-- Period List Container -->
        <div v-else class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">

            <!-- Table Header Bar -->
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#CB793A]/10 text-[#9C5A22] dark:text-[#E2A35A] flex items-center justify-center shrink-0">
                        <i class="mdi mdi-calendar-clock text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900 dark:text-white tracking-wide uppercase">
                            Pay Periods &bull; {{ selectedYear }}
                        </h3>
                        <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                            Showing {{ periods.length }} statement {{ periods.length === 1 ? 'record' : 'records' }}
                        </p>
                    </div>
                </div>

                <div v-if="periods.length > 0" class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 flex items-center gap-1">
                        <i class="mdi mdi-[#9C5A22] text-[#9C5A22]"></i>
                        Click row for full breakdown
                    </span>
                </div>
            </div>

            <!-- Table Body with Drag-to-Scroll support -->
            <div
                ref="tableContainer"
                @mousedown="startDrag"
                class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar"
            >
                <table v-if="periods.length > 0" class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/40 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">
                            <th class="py-3 px-6">Pay Period Coverage</th>
                            <th class="py-3 px-4">Date Issued</th>
                            <th class="py-3 px-4 text-right">Gross Earnings</th>
                            <th class="py-3 px-4 text-right">Deductions</th>
                            <th class="py-3 px-4 text-right">Net Take-Home</th>
                            <th class="py-3 px-6 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                        <tr
                            v-for="period in periods"
                            :key="period.id"
                            @click="$emit('select', period)"
                            class="hover:bg-amber-500/5 dark:hover:bg-amber-500/10 transition-colors cursor-pointer group"
                        >
                            <!-- Period label + coverage -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 group-hover:bg-[#CB793A] group-hover:text-white transition-all flex items-center justify-center shrink-0 shadow-xs">
                                        <i class="mdi mdi-file-document-outline text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-slate-100 group-hover:text-[#9C5A22] dark:group-hover:text-[#E2A35A] transition-colors">
                                            {{ period.label }}
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                                            {{ period.coverage }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Date issued -->
                            <td class="py-4 px-4 text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ period.date_issued }}
                            </td>

                            <!-- Gross Pay -->
                            <td class="py-4 px-4 text-right text-xs font-bold text-slate-700 dark:text-slate-200 tabular-nums font-mono whitespace-nowrap">
                                ₱ {{ fmt(period.gross) }}
                            </td>

                            <!-- Deductions -->
                            <td class="py-4 px-4 text-right text-xs font-bold text-rose-600 dark:text-rose-400 tabular-nums font-mono whitespace-nowrap">
                                – ₱ {{ fmt(period.deductions) }}
                            </td>

                            <!-- Net Pay -->
                            <td class="py-4 px-4 text-right text-sm font-black text-emerald-600 dark:text-emerald-400 tabular-nums font-mono whitespace-nowrap">
                                ₱ {{ fmt(period.net) }}
                            </td>

                            <!-- Status Badge (Using Global StatusBadge component) -->
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                <StatusBadge :status="period.status" />
                            </td>

                            <!-- Action -->
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 group-hover:bg-[#9C5A22] text-slate-700 dark:text-slate-200 group-hover:text-white text-xs font-bold transition-all shadow-2xs"
                                >
                                    <span>View Statement</span>
                                    <i class="mdi mdi-chevron-right text-sm"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Global EmptyState Component -->
                <EmptyState
                    v-else
                    title="No Payslip Records Found"
                    :description="'There are no payslips matching your filter criteria for ' + selectedYear + '.'"
                    icon="mdi mdi-file-document-remove-outline"
                    subIcon="mdi mdi-filter-variant-remove"
                    :showAction="true"
                    actionText="Reset Filters"
                    actionIcon="mdi mdi-refresh"
                    @action="$emit('reset-filters')"
                />
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onBeforeUnmount } from 'vue';
import { fmt } from '../composables/usePayslip';

defineProps({
    periods:      { type: Array,   required: true },
    ytd:          { type: Object,  required: true },
    selectedYear: { type: String,  required: true },
    isLoading:    { type: Boolean, default: false },
});

defineEmits(['select', 'reset-filters']);

// Drag-to-scroll table functionality
const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e) => {
    // Only trigger drag on main mouse click and if scrollable
    if (e.button !== 0 || !tableContainer.value) return;
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;
    window.addEventListener('mousemove', onDrag);
    window.addEventListener('mouseup', stopDrag);
};

const onDrag = (e) => {
    if (!isDragging || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
    isDragging = false;
    window.removeEventListener('mousemove', onDrag);
    window.removeEventListener('mouseup', stopDrag);
};

onBeforeUnmount(() => {
    stopDrag();
});
</script>

