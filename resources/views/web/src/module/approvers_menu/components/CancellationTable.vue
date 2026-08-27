<template>
    <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl shadow-xs overflow-hidden transition-all">
        <!-- Table Toolbar -->
        <div class="p-4 border-b border-slate-100 dark:border-slate-700/80">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">Show</span>
                    <select
                        :value="entriesPerPage"
                        class="px-3 py-1.5 text-xs font-bold border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900/60 text-slate-700 dark:text-slate-200 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all outline-none cursor-pointer"
                        @change="$emit('update:entriesPerPage', Number(($event.target as HTMLSelectElement).value))"
                    >
                        <option :value="10">10</option>
                        <option :value="20">20</option>
                        <option :value="50">50</option>
                    </select>
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap">entries</span>
                </div>

                <!-- Search Box -->
                <div class="relative flex-1 max-w-sm">
                    <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input
                        :value="searchQuery"
                        type="text"
                        placeholder="Search employee, doc no, reason..."
                        class="w-full pl-10 pr-9 py-2 bg-slate-50/70 dark:bg-slate-900/40 border border-slate-200/70 dark:border-slate-700/70 rounded-xl text-xs sm:text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all outline-none"
                        @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1"
                        @click="$emit('update:searchQuery', '')"
                    >
                        <i class="mdi mdi-close-circle text-base"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Skeleton -->
        <TableSkeleton v-if="isLoading" :columns="7" :rows="4" />

        <!-- Table Container with Drag to Scroll -->
        <div
            v-else
            ref="tableContainer"
            class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
        >
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30">
                        <th v-for="col in columns" :key="col" class="px-5 py-3.5 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 whitespace-nowrap">
                            {{ col }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    <template v-if="items.length">
                        <tr
                            v-for="row in items"
                            :key="row.id"
                            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
                        >
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                {{ row.docnumber }}
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {{ row.employee }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-black uppercase tracking-wide border shadow-xs"
                                    :class="[typeMetaInfo(row.type).bg, typeMetaInfo(row.type).color, typeMetaInfo(row.type).border]"
                                >
                                    <i class="mdi text-xs leading-none" :class="typeMetaInfo(row.type).icon"></i>
                                    {{ row.type }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                {{ formatDate(row.cancel_date || row.date_filed) }}
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600 dark:text-slate-300 max-w-xs truncate">
                                {{ row.reason || '—' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <StatusBadge :status="statusValue(row)" />
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div v-if="Number(row.pending) === 1" class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-400 text-xs font-bold rounded-xl hover:bg-emerald-600 hover:text-white dark:hover:bg-emerald-600 transition-all active:scale-[0.97] cursor-pointer shadow-xs"
                                        @click="$emit('approve', row.id)"
                                    >
                                        <i class="mdi mdi-check text-sm leading-none"></i>
                                        Approve
                                    </button>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200/60 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-bold rounded-xl hover:bg-rose-600 hover:text-white dark:hover:bg-rose-600 transition-all active:scale-[0.97] cursor-pointer shadow-xs"
                                        @click="$emit('disapprove', row.id)"
                                    >
                                        <i class="mdi mdi-close text-sm leading-none"></i>
                                        Decline
                                    </button>
                                </div>
                                <span v-else class="text-xs text-slate-400 font-medium">—</span>
                            </td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td :colspan="columns.length" class="py-6 text-center">
                            <EmptyState
                                title="No Cancellation Requests"
                                description="No cancellation requests match your search or filter criteria."
                                icon="mdi-cancel"
                                sub-icon="mdi-file-search-outline"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div v-if="!isLoading && items.length && paginationData" class="px-5 border-t border-slate-100 dark:border-slate-700/80">
            <Pagination
                :data="paginationData"
                :current-page="currentPage"
                :total-pages="totalPages"
                @page-changed="$emit('page-changed', $event)"
            />
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { typeMeta, formatDate } from '../composables/useApprovers';
import StatusBadge from '@/src/components/StatusBadge.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import Pagination from '@/src/components/Pagination.vue';
import type { RawCancellationItem, PaginationData } from '../types/types.approvers_menu';

withDefaults(defineProps<{
    items?: RawCancellationItem[];
    isLoading?: boolean;
    searchQuery?: string;
    entriesPerPage?: number | string;
    currentPage?: number;
    totalPages?: number;
    paginationData?: PaginationData;
}>(), {
    items: () => [],
    isLoading: false,
    searchQuery: '',
    entriesPerPage: 10,
    currentPage: 1,
    totalPages: 1,
    paginationData: () => ({
        from: 0,
        to: 0,
        total: 0,
        currentPage: 1,
        totalPages: 1,
        perPage: 10,
    }),
});

defineEmits<{
    (e: 'update:searchQuery', val: string): void;
    (e: 'update:entriesPerPage', val: number): void;
    (e: 'approve', id: number): void;
    (e: 'disapprove', id: number): void;
    (e: 'page-changed', page: number): void;
}>();

const columns = ['Doc No.', 'Employee', 'Type', 'Cancel Date', 'Reason', 'Status', 'Actions'];

function typeMetaInfo(type?: string) {
    return typeMeta(type || 'Cancellation');
}

function statusValue(row: RawCancellationItem): string {
    const s = Number(row.status);
    if (s === 1) return 'Approved';
    if (s === 2) return 'Cancelled';
    return 'Pending';
}

// ── Drag-to-scroll implementation ───────────────────────────
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e: MouseEvent) => {
    if (e.button !== 0 || !tableContainer.value) return;
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;
    window.addEventListener('mousemove', onDrag);
    window.addEventListener('mouseup', stopDrag);
};

const onDrag = (e: MouseEvent) => {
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
    window.removeEventListener('mousemove', onDrag);
    window.removeEventListener('mouseup', stopDrag);
});
</script>
