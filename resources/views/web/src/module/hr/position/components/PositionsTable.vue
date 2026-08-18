<template>
    <div class="bg-white dark:bg-slate-800/90 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
        <!-- Table Header Info Bar -->
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/75 dark:bg-slate-900/40 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-70"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Showing
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ from }}–{{ to }}</span>
                    of
                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ total }}</span>
                    positions
                </p>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-[0.16em] text-slate-400 dark:text-slate-500">
                <i class="mdi mdi-view-list text-sm text-emerald-600 dark:text-emerald-400"></i>
                Positions Directory
            </span>
        </div>

        <!-- Wide Table Container with Drag-to-Scroll Support -->
        <div
            ref="tableContainer"
            class="overflow-x-auto select-none cursor-grab active:cursor-grabbing"
            @mousedown="startDrag"
        >
            <table class="w-full min-w-[720px] border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="pl-6 pr-4 py-3.5 text-left">Position Title</th>
                        <th class="px-4 py-3.5 text-left">Business Unit</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="pl-4 pr-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70">
                    <tr
                        v-for="row in rows"
                        :key="row.posid"
                        class="group hover:bg-emerald-50/40 dark:hover:bg-emerald-950/15 transition-colors duration-150"
                    >
                        <!-- Position Name -->
                        <td class="pl-6 pr-4 py-3.5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <div class="w-9.5 h-9.5 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center shadow-xs shadow-emerald-600/25 shrink-0">
                                    <i class="mdi mdi-briefcase-outline text-white text-base"></i>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                    {{ row.position }}
                                </span>
                            </div>
                        </td>

                        <!-- Business Unit -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div
                                v-if="row.unitname"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 text-xs font-semibold text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60 shadow-2xs"
                            >
                                <i class="mdi mdi-domain text-emerald-600 dark:text-emerald-400 text-sm shrink-0"></i>
                                <span>{{ row.unitname }}</span>
                            </div>
                            <span v-else class="text-slate-400 dark:text-slate-600 text-xs font-mono">—</span>
                        </td>

                        <!-- Status Badge -->
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <StatusBadge :status="row.status === 1 ? 'active' : 'inactive'" />
                        </td>

                        <!-- Actions -->
                        <td class="pl-4 pr-6 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-all duration-150">
                                <button
                                    type="button"
                                    title="Edit Position"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 hover:text-emerald-600 dark:hover:text-emerald-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('edit', row)"
                                >
                                    <i class="mdi mdi-pencil-outline text-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    title="Delete Position"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/80 hover:border-rose-300 dark:hover:border-rose-700 transition-all shadow-2xs cursor-pointer active:scale-95"
                                    @click="$emit('delete', row.posid)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-if="!rows?.length">
                        <td colspan="4" class="p-0">
                            <EmptyState
                                title="No Positions Found"
                                description="No position records match your current search criteria. Try modifying your filter or add a new position."
                                icon="mdi mdi-briefcase-off-outline"
                                sub-icon="mdi mdi-magnify"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";

defineProps({
    rows: { type: Array, default: () => [] },
    from: { type: Number, default: 0 },
    to: { type: Number, default: 0 },
    total: { type: Number, default: 0 },
});

defineEmits(["edit", "delete"]);

const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
    if (!tableContainer.value) return;
    isDragging = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;
    window.addEventListener("mousemove", onDrag);
    window.addEventListener("mouseup", stopDrag);
}

function onDrag(e) {
    if (!isDragging || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
    isDragging = false;
    window.removeEventListener("mousemove", onDrag);
    window.removeEventListener("mouseup", stopDrag);
}
</script>
